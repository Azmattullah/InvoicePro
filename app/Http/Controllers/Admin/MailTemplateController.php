<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MailTemplate;
use Illuminate\Http\Request;

class MailTemplateController extends Controller
{
    public function index()
    {
        $templates = MailTemplate::all();
        return view('admin.settings.mail_templates', compact('templates'));
    }

    public function edit(MailTemplate $template)
    {
        return view('admin.settings.mail_templates_edit', compact('template'));
    }

    public function update(Request $request, MailTemplate $template)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $template->update([
            'subject' => $request->subject,
            'content' => $request->content,
        ]);

        return redirect()->route('admin.mail-templates.index')->with('success', 'Email template updated successfully.');
    }
}
