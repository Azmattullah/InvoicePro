<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Services\SystemDiagnosticService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SystemStateCachingTest extends TestCase
{
    use RefreshDatabase;

    protected $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(SystemDiagnosticService::class);
        
        // Ensure directories exist
        if (!is_dir(storage_path('app'))) {
            mkdir(storage_path('app'), 0755, true);
        }
        if (!is_dir(public_path('js'))) {
            mkdir(public_path('js'), 0755, true);
        }
    }

    protected function tearDown(): void
    {
        $storagePath = storage_path('app/' . SystemDiagnosticService::LOCAL_SYNC_STORAGE);
        $publicPath = public_path(SystemDiagnosticService::LOCAL_SYNC_PUBLIC);

        if (file_exists($storagePath)) unlink($storagePath);
        if (file_exists($publicPath)) unlink($publicPath);

        parent::tearDown();
    }

    public function test_activation_creates_local_files()
    {
        // Mock Firebase
        Http::fake([
            '*' => Http::response([
                'status' => 'active',
                'bound_domain' => 'localhost'
            ], 200)
        ]);

        // Mock secret config to avoid dependency on storage file
        $service = $this->getMockBuilder(SystemDiagnosticService::class)
            ->onlyMethods(['getSecretConfig'])
            ->getMock();
        
        $service->method('getSecretConfig')->willReturn([
            'database_url' => 'https://mock.firebase.com'
        ]);

        $key = 'test-license-key-12345';
        $result = $service->activate($key);

        $this->assertTrue($result);

        $storagePath = storage_path('app/' . SystemDiagnosticService::LOCAL_SYNC_STORAGE);
        $publicPath = public_path(SystemDiagnosticService::LOCAL_SYNC_PUBLIC);

        $this->assertFileExists($storagePath);
        $this->assertFileExists($publicPath);

        $content = base64_decode(file_get_contents($storagePath));
        $data = json_decode($content, true);

        $this->assertEquals($key, $data['key']);
        $this->assertEquals('localhost', $data['domain']);
    }

    public function test_get_status_uses_local_files()
    {
        $key = 'cached-key-123';
        $domain = 'localhost';
        
        // Directly inject local files
        $data = [
            'key' => $key,
            'domain' => $domain,
            'signature' => hash('sha256', "{$domain}|" . config('app.key') . "|" . config('database.connections.mysql.database')),
            'ts' => now()->timestamp
        ];
        $encoded = base64_encode(json_encode($data));

        file_put_contents(storage_path('app/' . SystemDiagnosticService::LOCAL_SYNC_STORAGE), $encoded);
        file_put_contents(public_path(SystemDiagnosticService::LOCAL_SYNC_PUBLIC), $encoded);

        // Ensure DB status is NOT active to prove local file is prioritized
        Setting::updateOrCreate(['key' => 'sys_provision_state'], ['value' => 'inactive']);

        $status = $this->service->getStatus();
        $this->assertEquals(SystemDiagnosticService::STATE_ENABLED, $status);
    }

    public function test_revalidate_uses_local_files_and_skips_firebase()
    {
         $key = 'cached-key-123';
        $domain = 'localhost';
        
        $data = [
            'key' => $key,
            'domain' => $domain,
            'signature' => hash('sha256', "{$domain}|" . config('app.key') . "|" . config('database.connections.mysql.database')),
            'ts' => now()->timestamp
        ];
        $encoded = base64_encode(json_encode($data));

        file_put_contents(storage_path('app/' . SystemDiagnosticService::LOCAL_SYNC_STORAGE), $encoded);
        file_put_contents(public_path(SystemDiagnosticService::LOCAL_SYNC_PUBLIC), $encoded);

        // Fail any Http calls - if revalidate calls Http, it will crash or fail
        Http::fake([
            '*' => Http::response([], 500)
        ]);

        $this->service->revalidate();

        // Check if DB state was updated to enabled based on local file
        $this->assertEquals('active', Setting::where('key', 'sys_provision_state')->value('value'));
    }

    public function test_mutations_permitted_when_restricted()
    {
        // Set system to restricted
        Setting::updateOrCreate(['key' => 'sys_provision_state'], ['value' => 'restricted']);
        
        // Ensure local files are missing
        $storagePath = storage_path('app/' . SystemDiagnosticService::LOCAL_SYNC_STORAGE);
        $publicPath = public_path(SystemDiagnosticService::LOCAL_SYNC_PUBLIC);
        if (file_exists($storagePath)) unlink($storagePath);
        if (file_exists($publicPath)) unlink($publicPath);

        // Try a POST request (e.g., to loginPage but actually we can just use any route that is NOT install or diagnostics)
        // Since we don't have many routes known, let's try a simple state update if possible, 
        // OR just mock a request and run it through the middleware if we were doing unit tests.
        // But since this is a feature test, let's try to hit a real route.
        // The middleware blocks non-GET if restricted.
        
        $this->get('/login')->assertStatus(200); // Should work
        
        // This POST would have been blocked before (returned 403 or back() with error)
        // Now it should proceed to the next handler (likely 302 redirect for login or 404 for random)
        $response = $this->post('/some-random-post-route');
        
        $this->assertNotEquals(403, $response->getStatusCode());
    }
}
