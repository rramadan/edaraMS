<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();
        $notifications = Notification::where('employee_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        Notification::where('employee_id', $userId)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return view('notifications.index', compact('notifications'));
    }
}
