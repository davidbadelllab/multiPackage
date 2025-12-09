<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = Notification::query()
            ->when($request->type, function ($query, $type) {
                return $query->where('type', $type);
            })
            ->when($request->category, function ($query, $category) {
                return $query->where('category', $category);
            })
            ->when($request->status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->with(['company', 'branch', 'delivery', 'package'])
            ->latest()
            ->paginate(20);

        return Inertia::render('Notifications/Index', [
            'notifications' => $notifications,
            'filters' => $request->only(['type', 'category', 'status']),
        ]);
    }

    public function companyNotifications(Company $company)
    {
        $notifications = $company->notifications()
            ->with(['branch', 'delivery', 'package'])
            ->latest()
            ->paginate(20);

        return Inertia::render('Notifications/Company', [
            'company' => $company,
            'notifications' => $notifications,
        ]);
    }

    public function markAsRead(Request $request)
    {
        $validated = $request->validate([
            'notifications' => 'required|array',
            'notifications.*' => 'exists:notifications,id'
        ]);

        DB::table('notifications')
            ->whereIn('id', $validated['notifications'])
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back()->with('success', 'Notifications marked as read.');
    }

    public function markAllAsRead(Request $request)
    {

        DB::table('notifications')
            ->whereNull('read_at')
            ->when($request->company_id, function ($query) use ($request) {
                return $query->where('company_id', $request->company_id);
            })
            ->update(['read_at' => now()]);

        return back()->with('success', 'All notifications marked as read.');
    }

    public function destroy(Notification $notification)
    {
        $notification->delete();

        return back()->with('success', 'Notification deleted successfully.');
    }

    public function destroyAll(Request $request)
    {
        $query = Notification::query();

        if ($request->company_id) {
            $query->where('company_id', $request->company_id);
        }

        if ($request->read === 'true') {
            $query->whereNotNull('read_at');
        }

        $query->delete();

        return back()->with('success', 'Notifications deleted successfully.');
    }

    public function settings()
    {
        return Inertia::render('Notifications/Settings', [
            'settings' => Auth::user()->notification_settings,
        ]);
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'email_notifications' => 'boolean',
            'push_notifications' => 'boolean',
            'sms_notifications' => 'boolean',
            'notification_types' => 'array',
            'notification_types.*' => 'string|in:package_status,delivery_status,delivery_location,system_alert,customer_feedback',
        ]);

        DB::table('users')
            ->where('id', Auth::id())
            ->update(['notification_settings' => json_encode($validated)]);

        return back()->with('success', 'Notification settings updated successfully.');
    }

    public function apiIndex()
    {
        $notifications = Notification::query()
            ->with(['company', 'branch', 'delivery', 'package'])
            ->latest()
            ->limit(10)
            ->get();

        $unreadCount = Notification::whereNull('read_at')->count();

        return response()->json([
            'notifications' => $notifications,
            'unread_count' => $unreadCount,
        ]);
    }
}
