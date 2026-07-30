<?php

namespace App\Policies;

use App\Models\User;
use App\Models\RecurringInvoice;
use Illuminate\Auth\Access\HandlesAuthorization;

class RecurringInvoicePolicy
{
    use HandlesAuthorization;

    public function view(User $user, RecurringInvoice $recurringInvoice)
    {
        return $user->id == $recurringInvoice->user_id;
    }

    public function update(User $user, RecurringInvoice $recurringInvoice)
    {
        return $user->id == $recurringInvoice->user_id;
    }

    public function delete(User $user, RecurringInvoice $recurringInvoice)
    {
        return $user->id == $recurringInvoice->user_id;
    }
}
