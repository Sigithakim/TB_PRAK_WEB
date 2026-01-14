<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $adminId = $user->id;
        
        $totalEvents = Event::where('admin_id', $adminId)->count();
        $totalParticipants = Registration::whereHas('event', function($query) use ($adminId) {
            $query->where('admin_id', $adminId);
        })->count();
        
        $recentEvents = Event::where('admin_id', $adminId)
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('totalEvents', 'totalParticipants', 'recentEvents'));
    }
}
