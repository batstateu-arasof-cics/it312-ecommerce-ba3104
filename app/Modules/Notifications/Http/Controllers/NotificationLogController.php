<?php

namespace App\Modules\Notifications\Http\Controllers;

use App\Contracts\NotificationServiceInterface;
use App\Http\Controllers\Controller;
use App\Modules\Notifications\Models\NotificationLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationLogController extends Controller
{
    public function index(Request $request): View
    {
        $logs = NotificationLog::with('user')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('template'), fn ($q) => $q->where('template', $request->input('template')))
            ->latest()->paginate(20)->withQueryString();

        return view('notifications::admin.index', compact('logs'));
    }

    public function resend(NotificationLog $notificationLog, NotificationServiceInterface $notifications): RedirectResponse
    {
        abort_unless($notificationLog->status === 'failed', 404);
        abort_if(! $notificationLog->user, 404, 'The original recipient no longer exists.');

        $notifications->send($notificationLog->user, $notificationLog->template, $notificationLog->data ?? []);

        return back()->with('success', 'The notification was submitted again. Check the newest log entry for its result.');
    }
}
