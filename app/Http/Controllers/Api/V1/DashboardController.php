<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\Announcement;
use App\Models\PayrollPeriod;
use App\Models\SalaryComponent;
use App\Models\EmployeeSalaryComponent;
use App\Support\ApiResponse;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function summary()
    {
        $today = Carbon::today();
        
        // Metrics
        $totalEmployees = Employee::count();
        $activeEmployees = Employee::whereIn('employment_status', ['permanent', 'contract', 'probation'])->count();
        $departmentsCount = Department::count();
        $leavePending = LeaveRequest::where('status', 'pending')->count();
        $birthdaysThisMonth = Employee::whereMonth('birth_date', $today->month)->count();

        // Employee Trend (last 6 months)
        $employeeTrend = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $count = Employee::where('joined_date', '<=', $month->endOfMonth())->count();
            $employeeTrend[] = [
                'label' => $month->translatedFormat('M Y'),
                'value' => $count
            ];
        }

        // Department Chart
        $departments = Department::withCount('employees')->having('employees_count', '>', 0)->get()->map(function ($dept) use ($totalEmployees) {
            return [
                'label' => $dept->name,
                'count' => $dept->employees_count,
                'percent' => $totalEmployees > 0 ? round(($dept->employees_count / $totalEmployees) * 100, 1) : 0,
            ];
        });

        // Attendance Summary Today
        $present = Attendance::whereDate('attendance_date', $today)->where('status', 'present')->count();
        $late = Attendance::whereDate('attendance_date', $today)->where('status', 'late')->count();
        $leave = Attendance::whereDate('attendance_date', $today)->where('status', 'leave')->count();
        $absent = $activeEmployees - ($present + $late + $leave);

        $attendanceSummary = [
            'present' => $present,
            'late' => $late,
            'leave' => $leave,
            'absent' => $absent > 0 ? $absent : 0,
        ];

        // Recent Leave Requests
        $recentLeaveRequests = LeaveRequest::with(['employee', 'leaveType'])
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get()
            ->map(function ($req) {
                return [
                    'name' => $req->employee ? $req->employee->full_name : 'Unknown',
                    'role' => 'Karyawan', // Simplify or get from position
                    'type' => $req->leaveType ? $req->leaveType->name : 'Cuti',
                    'date' => Carbon::parse($req->start_date)->translatedFormat('d M Y') . ' - ' . Carbon::parse($req->end_date)->translatedFormat('d M Y'),
                    'status' => $req->status,
                    'avatar' => $req->employee ? substr($req->employee->full_name, 0, 1) : '?',
                ];
            });

        // Announcements
        $announcements = Announcement::orderBy('created_at', 'desc')
            ->take(3)
            ->get()
            ->map(function ($ann) {
                return [
                    'title' => $ann->title,
                    'date' => Carbon::parse($ann->created_at)->translatedFormat('d M Y'),
                    'priority' => ucfirst($ann->priority),
                    'type' => $ann->priority == 'urgent' ? 'urgent' : 'info'
                ];
            });

        // Payroll Summary (Estimasi bulan ini)
        // A simple mockup: count active employees * some average base salary, or just return sum from salary components.
        // For dynamic but simple:
        $baseTotal = EmployeeSalaryComponent::whereHas('salaryComponent', function($q) {
            $q->where('type', 'earning');
        })->sum('amount') ?? 0;
        
        $deductionTotal = EmployeeSalaryComponent::whereHas('salaryComponent', function($q) {
            $q->where('type', 'deduction');
        })->sum('amount') ?? 0;

        // If no data, provide dummy numbers based on employee count
        if ($baseTotal == 0) {
            $baseTotal = $activeEmployees * 5000000;
            $allowanceTotal = $activeEmployees * 1500000;
            $deductionTotal = $activeEmployees * 200000;
        } else {
            $allowanceTotal = $baseTotal * 0.3; // mock
        }

        $payrollSummary = [
            'period' => 'Estimasi ' . $today->translatedFormat('F Y'),
            'total' => $baseTotal + $allowanceTotal - $deductionTotal,
            'base' => $baseTotal,
            'allowance' => $allowanceTotal,
            'deduction' => $deductionTotal,
            'trend' => '+2.4%'
        ];

        return ApiResponse::success([
            'metrics' => [
                'total_employees' => $totalEmployees,
                'active_employees' => $activeEmployees,
                'departments_count' => $departmentsCount,
                'leave_pending' => $leavePending,
                'birthdays_this_month' => $birthdaysThisMonth,
            ],
            'employee_trend' => $employeeTrend,
            'departments' => $departments,
            'attendance' => $attendanceSummary,
            'recent_leaves' => $recentLeaveRequests,
            'announcements' => $announcements,
            'payroll' => $payrollSummary
        ]);
    }
}
