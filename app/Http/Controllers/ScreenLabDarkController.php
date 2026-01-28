<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Schedule;
use Carbon\Carbon;

class ScreenLabDarkController extends Controller
{
    public function index()
    {
        $now = Carbon::now('Asia/Jakarta');

        // Hari 1 = Senin ... 5 = Jumat
        $weekday = $now->dayOfWeekIso; 
        if ($weekday > 5) {
            $weekday = null; // Sabtu/Minggu, tidak ada jadwal
        }

        // Ambil jadwal hari ini
        $lessons = $weekday
            ? Schedule::where('day',$weekday)
                ->where('type','lesson')
                ->orderBy('start_time')
                ->get()
            : collect(); // kalau weekend buat collection kosong

        // Tentukan pelajaran yang sedang berlangsung
        $current = null;
        if ($weekday && $lessons->count() > 0) {
            foreach ($lessons as $slot) {
                $start = Carbon::parse($slot->start_time, 'Asia/Jakarta');
                $end   = Carbon::parse($slot->end_time, 'Asia/Jakarta');

                if ($now->betweenIncluded($start, $end)) {
                    $current = $slot;
                    break;
                }
            }
        }

        // Kirim semua variabel ke view
        return view('screen_lab_dark.index', [
            'now'      => $now,
            'lessons'  => $lessons,
            'current'  => $current,
        ]);
    }
}
