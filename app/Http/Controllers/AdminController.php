<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\User;

class AdminController extends Controller
{

    private function checkAdmin()
    {
        if(auth()->user()->role !== 'admin'){
            abort(403, 'Unauthorized');
        }
    }

public function dashboard()
{
    $pending = User::where('status','pending')->count();
    $employees = User::where('role','employee')->count();

    $today = now()->toDateString();

    $present = Attendance::whereDate('date', $today)
        ->whereNotNull('time_in')
        ->count();

    $late = Attendance::whereDate('date', $today)
        ->whereTime('time_in', '>', config('attendance.late_after'))
        ->count();

    /* ---------------- Weekly Attendance Chart ---------------- */

    $week = collect(range(0,6))->map(function($i){
        return now()->startOfWeek()->addDays($i)->format('Y-m-d');
    });

    $weekLabels = $week->map(function($date){
        return \Carbon\Carbon::parse($date)->format('D');
    });

    $weeklyPresent = $week->map(function($date){
        return Attendance::whereDate('date',$date)
            ->whereNotNull('time_in')
            ->count();
    });

    /* ---------------- Currently Working Employees ---------------- */

    $currentWorkers = Attendance::with('user')
        ->whereDate('date',$today)
        ->whereNotNull('time_in')
        ->whereNull('time_out')
        ->latest()
        ->get()
        ->unique('user_id');

    /* ---------------- Late Employees ---------------- */

    $lateEmployees = Attendance::with('user')
        ->whereDate('date',$today)
        ->whereTime('time_in','>',config('attendance.late_after'))
        ->get();

    /* ---------------- Employee Status ---------------- */

    $employeeStatus = User::where('role','employee')
        ->where('status','approved')
        ->get()
        ->map(function($user){

            $attendance = Attendance::where('user_id',$user->id)
                ->whereDate('date', now()->toDateString())
                ->latest()
                ->first();

            if(!$attendance){
                $status = 'Absent';
            }
            elseif($attendance->time_in && !$attendance->time_out){
                $status = 'Working';
            }
            elseif($attendance->time_out){
                $status = 'Finished';
            }
            else{
                $status = 'Unknown';
            }

            return [
                'name' => $user->name,
                'status' => $status,
                'time_in' => $attendance->time_in ?? null
            ];
        });

    /* ---------------- Recent Activity ---------------- */

    $recentAttendance = Attendance::with('user')
        ->whereDate('date',$today)
        ->latest()
        ->take(10)
        ->get();

    /* ---------------- Attendance Leaderboard ---------------- */

    $leaderboard = User::where('role','employee')
        ->where('status','approved')
        ->get()
        ->map(function($user){

            $records = Attendance::where('user_id',$user->id)
                ->whereMonth('date', now()->month)
                ->get();

            $presentDays = $records->whereNotNull('time_in')->count();
            $totalDays = now()->day;

            $rate = $totalDays > 0
                ? round(($presentDays / $totalDays) * 100)
                : 0;

            return [
                'name' => $user->name,
                'rate' => $rate
            ];

        })
        ->sortByDesc('rate')
        ->take(5)
        ->values();

    return view('admin.dashboard', [
        'pending' => $pending,
        'employees' => $employees,
        'present' => $present,
        'late' => $late,
        'weeklyPresent' => $weeklyPresent,
        'weeklyLabels' => $weekLabels,
        'currentWorkers' => $currentWorkers,
        'employeeStatus' => $employeeStatus,
        'lateEmployees' => $lateEmployees,
        'recentAttendance' => $recentAttendance,
        'leaderboard' => $leaderboard,
    ]);
}

    public function pendingUsers()
    {
        $this->checkAdmin();

        $users = User::where('status','pending')->get();

        return view('admin.pending-users', compact('users'));
    }

    public function approve($id)
    {
        $this->checkAdmin();

        $user = User::findOrFail($id);

        $user->status = 'approved';
        $user->save();

        return back()->with('success','User approved successfully.');
    }


public function activityFeed()
{
    $activities = Attendance::with('user')
        ->whereDate('date', now()->toDateString())
        ->latest()
        ->take(10)
        ->get()
        ->map(function($a){

            return [
                'name' => $a->user->name,
                'action' => $a->time_out ? 'clocked out' : 'clocked in',
                'time' => $a->time_out ?? $a->time_in
            ];

        });

    return response()->json($activities);
}

    public function employees()
{
    $this->checkAdmin();

    $employees = \App\Models\User::where('role','employee')
        ->where('status','approved')
        ->select('id','name','email','role')
        ->orderBy('name')
        ->get();

    return view('admin.employees', compact('employees'));
}

public function employeeProfile($id)
{
    $this->checkAdmin();

    $user = \App\Models\User::findOrFail($id);

    $monthStart = now()->startOfMonth();
    $monthEnd = now()->endOfMonth();

    $records = \App\Models\Attendance::where('user_id', $id)
        ->whereBetween('date', [$monthStart, $monthEnd])
        ->orderBy('date','desc')
        ->get();

$daysInMonth = now()->daysInMonth;

$calendar = [];

for ($day = 1; $day <= $daysInMonth; $day++) {

    $date = now()->startOfMonth()->addDays($day - 1);

    $attendance = $records->firstWhere('date', $date->toDateString());

    $status = 'absent';

    if($attendance){
        if($attendance->time_in > config('attendance.late_after')){
            $status = 'late';
        }else{
            $status = 'present';
        }
    }

    if($date->isWeekend()){
        $status = 'weekend';
    }

    $calendar[] = [
        'day' => $day,
        'status' => $status
    ];
}


    $present = $records->whereNotNull('time_in')->count();

    $late = $records->filter(function($r){
        return $r->time_in && $r->time_in > config('attendance.late_after');
    })->count();

    $absent = now()->day - $present;
    $startDay = now()->startOfMonth()->dayOfWeek;

    return view('admin.employee-profile', [
        'user' => $user,
        'records' => $records,
        'present' => $present,
        'late' => $late,
        'absent' => $absent,
        'calendar' => $calendar,
        'startDay' => $startDay,

    ]);

}


}
