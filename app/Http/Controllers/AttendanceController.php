<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use Carbon\Carbon;
use Auth;
use App\Exports\DTRExport;
use Maatwebsite\Excel\Facades\Excel;

class AttendanceController extends Controller
{
    public function timeInOut()
{
    $user = auth()->user();
    $today = now()->toDateString();

    $attendance = Attendance::where('user_id', $user->id)
        ->where('date', $today)
        ->first();

    if (!$attendance) {

        Attendance::create([
            'user_id' => $user->id,
            'date' => $today,
            'time_in' => now()
        ]);

        return back()->with('success', 'Time In recorded.');
    }

    if ($attendance->time_in && !$attendance->time_out) {

        $attendance->update([
            'time_out' => now()
        ]);

        return back()->with('success', 'Time Out recorded.');
    }

    if ($attendance->time_out) {

        $worked = now()->diffInHours($attendance->time_in);

        return back()->with('warning', "You already timed out today. Current accumulated time: {$worked} hours.");
    }
}


public function dashboard()
{
    $attendance = \App\Models\Attendance::where('user_id', auth()->id())
        ->where('date', now()->toDateString())
        ->first();

    return view('dashboard', compact('attendance'));
}


public function continueWork()
{
    $user = auth()->user();
    $today = now()->toDateString();

    $attendance = Attendance::where('user_id', $user->id)
        ->where('date', $today)
        ->first();

    if ($attendance && $attendance->time_out) {
        $attendance->update([
            'time_out' => null
        ]);
    }

    return back()->with('success', 'Work session reopened.');
}
    public function myRecords()
{
    $records = Attendance::where('user_id', auth()->id())
        ->orderBy('date', 'desc')
        ->get();

    return view('attendance.records', compact('records'));
}


public function export()
{
    return Excel::download(new DTRExport, 'dtr-records.xlsx');
}


}
