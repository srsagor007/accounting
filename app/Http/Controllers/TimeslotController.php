<?php

namespace App\Http\Controllers;

use App\Models\Timeslot;
use Exception;
use Illuminate\Http\Request;

class TimeslotController extends Controller
{
    public function __construct()
    {
        view()->share('main_menu', 'settings');
    }

    public function index()
    {
        view()->share('sub_menu', 'time slots');
        return view('settings.timeslots.index', [
            'timeslots' => Timeslot::all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'start_time'=> 'required|date_format:H:i',
            'end_time'=> 'required|date_format:H:i|after:start_time',
            'is_active'=> 'required|integer',
        ]);

        try {
            $conflict_slots_count = Timeslot::where(function ($query) use ($request) {
                $query->where('start_time', '<=', $request->start_time)
                    ->where('end_time', '>=', $request->start_time);
            })
            ->orWhere(function ($query) use ($request) {
                $query->where('start_time', '<=', $request->end_time)
                    ->where('end_time', '>=', $request->end_time);
            })
            ->count();

            if ($conflict_slots_count == 0) {
                Timeslot::create($data);
                return back()->withSuccess('Success! Timeslot created.');
            } else {
                throw new Exception('Timeslot not available');
            }
        } catch (Exception $e) {
            return back()->withError($e->getMessage());
        }
    }


    public function activate(Timeslot $timeslot)
    {
        try {
            $timeslot->is_active = 1;
            $timeslot->save();
            return back()->withSuccess('Timeslot activated successfully');
        } catch (Exception $e) {
            return back()->withError('Timeslot activation failed');
        }
    }

    public function deactivate(Timeslot $timeslot)
    {
        try {
            $timeslot->is_active = 0;
            $timeslot->save();
            return back()->withSuccess('Timeslot deactivated successfully');
        } catch (Exception $e) {
            return back()->withError('Timeslot deactivation failed');
        }
    }
}
