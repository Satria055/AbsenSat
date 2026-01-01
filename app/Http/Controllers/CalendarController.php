<?php

namespace App\Http\Controllers;

use App\Models\CalendarEvent;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        // PERBAIKAN: Cek jika request Ajax ATAU memiliki parameter type=json
        if ($request->ajax() || $request->input('type') === 'json') {
            
            $events = CalendarEvent::all()->map(function($e) {
                return [
                    'id' => $e->id,
                    'title' => $e->title,
                    'start' => $e->start_date,
                    'end'   => $e->end_date ? date('Y-m-d', strtotime($e->end_date . ' +1 day')) : $e->start_date,
                    'backgroundColor' => $e->background_color,
                    'borderColor' => $e->background_color,
                    'allDay' => true,
                    // Properti custom ditaruh di extendedProps
                    'extendedProps' => [
                        'category' => $e->category,
                        'is_holiday' => $e->is_holiday
                    ]
                ];
            });

            return response()->json($events);
        }

        return view('calendar.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'start_date' => 'required|date',
            'category' => 'required'
        ]);

        $color = '#3788d8'; 
        $isHoliday = false;

        if ($request->category == 'libur') {
            $color = '#dc3545';
            $isHoliday = true;
        } elseif ($request->category == 'ujian') {
            $color = '#ffc107';
        }

        CalendarEvent::create([
            'title' => $request->title,
            'start_date' => $request->start_date,
            // PERBAIKAN: Gunakan operator ternary untuk ubah string kosong jadi NULL
            'end_date' => $request->end_date ?: null, 
            'category' => $request->category,
            'background_color' => $color,
            'is_holiday' => $isHoliday
        ]);

        return response()->json(['status' => 'success']);
    }

    public function destroy($id)
    {
        CalendarEvent::findOrFail($id)->delete();
        return response()->json(['status' => 'success']);
    }
}