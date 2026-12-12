<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totals = DB::selectOne("SELECT COUNT(*) AS animals,
                SUM(sex = 'самець') AS males, SUM(sex = 'самиця') AS females
            FROM animal WHERE status = 'утримується'");
        $bySpecies = DB::select("SELECT t.name, COUNT(*) AS cnt FROM animal a
            JOIN taxon t ON t.id = a.taxon_id WHERE a.status = 'утримується'
            GROUP BY t.name ORDER BY cnt DESC");
        $rooms = DB::select('SELECT * FROM v_room_occupancy ORDER BY id');
        $feeds = DB::select('SELECT * FROM v_feed_stock ORDER BY days_left IS NULL, days_left');
        $lowStock = array_filter($feeds, fn ($f) => $f->days_left !== null && ($f->days_left < 7 || $f->stock_qty < $f->min_stock));

        return view('dashboard', compact('totals', 'bySpecies', 'rooms', 'feeds', 'lowStock'));
    }
}
