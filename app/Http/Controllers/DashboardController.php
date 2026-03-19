<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $stats = [];

        if ($user->hasAnyRole(['super_admin', 'admin_rh', 'agent_rh', 'chef_rh'])) {
            $stats['total_requests'] = LeaveRequest::count();
            $stats['pending_requests'] = LeaveRequest::where('status', 'pending')->count();
            $stats['approved_requests'] = LeaveRequest::where('status', 'daf_approved')->orWhere('status', 'generated')->count();
            $stats['total_employees'] = Employee::where('active', true)->count();

            $recentRequests = LeaveRequest::with(['employee', 'leaveType'])
                ->latest()
                ->take(10)
                ->get();

            $requestsByType = LeaveRequest::with('leaveType')
                ->selectRaw('leave_type_id, count(*) as total')
                ->groupBy('leave_type_id')
                ->get();
        } elseif ($user->hasRole('chef_service')) {
            $pendingForChef = LeaveRequest::where('chef_id', $user->id)
                ->where('status', 'pending')
                ->with(['employee', 'leaveType'])
                ->latest()
                ->take(10)
                ->get();

            $stats['pending_my_validation'] = LeaveRequest::where('chef_id', $user->id)
                ->where('status', 'pending')
                ->count();

            $recentRequests = $pendingForChef;
            $requestsByType = collect();
        } elseif ($user->hasRole('chef_rh')) {
            $stats['pending_rh_validation'] = LeaveRequest::where('status', 'chef_approved')->count();
            $recentRequests = LeaveRequest::where('status', 'chef_approved')
                ->with(['employee', 'leaveType'])
                ->latest()
                ->take(10)
                ->get();
            $requestsByType = collect();
        } elseif ($user->hasRole('daf')) {
            $stats['pending_daf_validation'] = LeaveRequest::where('status', 'rh_chef_approved')->count();
            $recentRequests = LeaveRequest::where('status', 'rh_chef_approved')
                ->with(['employee', 'leaveType'])
                ->latest()
                ->take(10)
                ->get();
            $requestsByType = collect();
        } else {
            // Employee view
            $employee = $user->employee;
            if ($employee) {
                $recentRequests = LeaveRequest::where('employee_id', $employee->id)
                    ->with(['leaveType'])
                    ->latest()
                    ->take(10)
                    ->get();
                $stats['my_balance'] = $employee->remaining_leave_balance;
                $stats['my_requests'] = $recentRequests->count();
            } else {
                $recentRequests = collect();
            }
            $requestsByType = collect();
        }

        return view('dashboard.index', compact('stats', 'recentRequests', 'requestsByType'));
    }
}
