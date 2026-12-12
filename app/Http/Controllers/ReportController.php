<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Звіти формуються збереженими процедурами БД. */
class ReportController extends Controller
{
    private const PERIODS = [7 => 'наступний тиждень', 30 => 'наступний місяць'];

    public function purchases(Request $request)
    {
        $days = $this->days($request);
        $rows = DB::select('CALL sp_purchase_plan(?)', [$days]);
        return view('reports.purchases', ['rows' => $rows, 'days' => $days, 'periods' => self::PERIODS,
            'total' => array_sum(array_map(fn ($r) => $r->cost, $rows))]);
    }

    public function works(Request $request)
    {
        $days = $this->days($request);
        $rows = DB::select('CALL sp_work_plan(?)', [$days]);
        return view('reports.works', ['rows' => $rows, 'days' => $days, 'periods' => self::PERIODS]);
    }

    public function schedule(Request $request)
    {
        $days = $this->days($request);
        $roomId = $request->filled('room_id') ? (int) $request->room_id : null;
        $rows = DB::select('CALL sp_work_schedule(?, ?)', [$days, $roomId]);
        return view('reports.schedule', ['rows' => $rows, 'days' => $days, 'periods' => self::PERIODS,
            'rooms' => Room::orderBy('id')->get(), 'roomId' => $roomId]);
    }

    private function days(Request $request): int
    {
        $d = (int) $request->input('days', 7);
        return array_key_exists($d, self::PERIODS) ? $d : 7;
    }
}
