<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\StaffLeave;
use App\Models\StaffLog;
use App\Models\Payroll;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $query = Staff::query();

        if ($request->filled('department')) $query->where('department', $request->department);
        if ($request->filled('active')) $query->where('active', $request->boolean('active'));
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('phone', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        $staff = $query->orderBy('name')->paginate(25);
        $departments = Staff::select('department')->distinct()->whereNotNull('department')->orderBy('department')->pluck('department');

        return view('staff.index', compact('staff', 'departments'));
    }

    public function create()
    {
        return view('staff.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'join_date' => 'nullable|date',
            'salary' => 'nullable|numeric|min:0',
        ]);

        $staff = Staff::create(array_merge(
            $request->only([
                'name', 'designation', 'department', 'phone', 'email', 'address',
                'join_date', 'salary', 'bank_account', 'bank_ifsc', 'pan', 'aadhar', 'user_id',
            ]),
            ['active' => true]
        ));

        return redirect()->route('staff.show', $staff)->with('success', 'Staff record created successfully.');
    }

    public function show(Staff $staff)
    {
        $staff->load('user');
        $leaves = $staff->leaves()->orderByDesc('from_date')->limit(20)->get();
        $payrolls = Payroll::where('staff_id', $staff->id)->orderByDesc('year')->orderByDesc('month')->limit(12)->get();

        return view('staff.show', compact('staff', 'leaves', 'payrolls'));
    }

    public function edit(Staff $staff)
    {
        return view('staff.edit', compact('staff'));
    }

    public function update(Request $request, Staff $staff)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'salary' => 'nullable|numeric|min:0',
        ]);

        $staff->update($request->only([
            'name', 'designation', 'department', 'phone', 'email', 'address',
            'join_date', 'leave_date', 'salary', 'bank_account', 'bank_ifsc',
            'pan', 'aadhar', 'active', 'user_id',
        ]));

        return redirect()->route('staff.show', $staff)->with('success', 'Staff record updated successfully.');
    }

    public function attendance(Request $request, Staff $staff)
    {
        $month = $request->month ?? now()->month;
        $year = $request->year ?? now()->year;

        $logs = StaffLog::where('staff_id', $staff->id)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->orderBy('date')
            ->get();

        return view('staff.attendance', compact('staff', 'logs', 'month', 'year'));
    }

    public function storeAttendance(Request $request, Staff $staff)
    {
        $request->validate([
            'date' => 'required|date',
            'time_in' => 'nullable|date_format:H:i',
            'time_out' => 'nullable|date_format:H:i',
            'status' => 'required|in:present,absent,half_day,leave',
        ]);

        StaffLog::updateOrCreate(
            ['staff_id' => $staff->id, 'date' => $request->date],
            $request->only(['time_in', 'time_out', 'status', 'notes'])
        );

        return back()->with('success', 'Attendance record saved.');
    }

    public function leaves(Request $request, Staff $staff)
    {
        $leaves = $staff->leaves()->orderByDesc('from_date')->paginate(20);

        return view('staff.leaves', compact('staff', 'leaves'));
    }

    public function storeLeave(Request $request, Staff $staff)
    {
        $request->validate([
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
            'leave_type' => 'required|string|max:50',
            'reason' => 'nullable|string|max:500',
        ]);

        $days = now()->parse($request->from_date)->diffInDays(now()->parse($request->to_date)) + 1;

        $staff->leaves()->create([
            'from_date' => $request->from_date,
            'to_date' => $request->to_date,
            'days' => $days,
            'leave_type' => $request->leave_type,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Leave request submitted.');
    }

    public function updateLeave(Request $request, Staff $staff, StaffLeave $leave)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $leave->update(['status' => $request->status]);

        return back()->with('success', 'Leave status updated.');
    }
}
