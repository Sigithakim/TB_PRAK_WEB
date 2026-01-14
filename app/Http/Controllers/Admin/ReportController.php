<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        // Get all events for this admin
        $events = Event::where('admin_id', $user->id)->get();
        
        // Overall statistics
        $totalEvents = $events->count();
        $totalParticipants = Registration::whereIn('event_id', $events->pluck('id'))->count();
        $totalValidated = Ticket::whereHas('registration', function($q) use ($events) {
            $q->whereIn('event_id', $events->pluck('id'));
        })->whereNotNull('validated_at')->count();
        
        // Events by status
        $eventsByStatus = $events->groupBy('status')->map(function($group) {
            return $group->count();
        });
        
        // Monthly registration trend (last 6 months)
        $monthlyRegistrations = Registration::whereIn('event_id', $events->pluck('id'))
            ->where('created_at', '>=', now()->subMonths(6))
            ->select(DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'), DB::raw('count(*) as count'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();
        
        // Top events by participants
        $topEvents = Event::where('admin_id', $user->id)
            ->withCount('registrations')
            ->orderBy('registrations_count', 'desc')
            ->take(5)
            ->get();
        
        // Recent registrations
        $recentRegistrations = Registration::whereIn('event_id', $events->pluck('id'))
            ->with(['user', 'event'])
            ->latest()
            ->take(10)
            ->get();
        
        return view('admin.reports.index', compact(
            'totalEvents',
            'totalParticipants',
            'totalValidated',
            'eventsByStatus',
            'monthlyRegistrations',
            'topEvents',
            'recentRegistrations'
        ));
    }
}
