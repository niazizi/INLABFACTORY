<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ScheduleController extends Controller
{
    
public function index(Request $request)
{
    $day = (int) $request->query('day', 1);   // 1..5
    $schedules = Schedule::where('day', $day)
                 ->orderBy('start_time')
                 ->get();

    return view('admin.schedules.index', compact('schedules','day'));
}


    public function create(Request $request)
    {
        $day = (int) $request->query('day', 1);
        if ($day < 1 || $day > 5) $day = 1;
        return view('admin.schedules.create', compact('day'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'day'          => 'required|integer|min:1|max:5',
            'slot_label'   => 'nullable|string|max:100',
            'type'         => 'required|in:lesson,break',
            'start_time'   => 'required',
            'end_time'     => 'required',
            'teacher_name' => 'nullable|string|max:255',
            'subject'      => 'nullable|string|max:255',
            'photo'        => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('teachers', 'public');
            $data['photo_path'] = $path;
        }

        Schedule::create($data);

        return redirect()->route('schedules.index', ['day' => $data['day']])
            ->with('ok', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Schedule $schedule)
    {
        $day = $schedule->day;
        return view('admin.schedules.edit', compact('schedule', 'day'));
    }

    public function update(Request $request, Schedule $schedule)
    {
        $data = $request->validate([
            'day'          => 'required|integer|min:1|max:5',
            'slot_label'   => 'nullable|string|max:100',
            'type'         => 'required|in:lesson,break',
            'start_time'   => 'required',
            'end_time'     => 'required',
            'teacher_name' => 'nullable|string|max:255',
            'subject'      => 'nullable|string|max:255',
            'photo'        => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            if ($schedule->photo_path) {
                Storage::disk('public')->delete($schedule->photo_path);
            }
            $data['photo_path'] = $request->file('photo')->store('teachers', 'public');
        }

        $schedule->update($data);

        return redirect()->route('schedules.index', ['day' => $data['day']])
            ->with('ok', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule)
    {
        $day = $schedule->day;
        if ($schedule->photo_path) {
            Storage::disk('public')->delete($schedule->photo_path);
        }
        $schedule->delete();

        return redirect()->route('schedules.index', ['day' => $day])
            ->with('ok', 'Jadwal berhasil dihapus.');
    }
}
