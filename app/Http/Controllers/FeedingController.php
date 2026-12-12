<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Feed;
use App\Models\Feeding;
use App\Models\Room;
use Illuminate\Http\Request;

class FeedingController extends Controller
{
    public function index(Request $request)
    {
        $q = Feeding::with('room', 'feed', 'employee')->orderByDesc('fed_at');
        if ($request->filled('room_id')) {
            $q->where('room_id', $request->room_id);
        }
        if ($request->filled('feed_id')) {
            $q->where('feed_id', $request->feed_id);
        }
        return view('feedings.index', [
            'feedings' => $q->paginate(20)->withQueryString(),
            'rooms' => Room::orderBy('id')->get(),
            'feeds' => Feed::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('feedings.form', [
            'rooms' => Room::orderBy('id')->get(),
            'feeds' => Feed::orderBy('name')->get(),
            'employees' => Employee::orderBy('full_name')->get(),
        ]);
    }

    /** Перевірка залишку і списання виконуються тригерами feeding_BI / feeding_AI. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'room_id' => 'required|exists:room,id',
            'feed_id' => 'required|exists:feed,id',
            'employee_id' => 'required|exists:employee,id',
            'fed_at' => 'required|date',
            'qty' => 'required|numeric|min:0.01|max:9999999',
        ]);
        return $this->attempt(fn () => Feeding::create($data), 'Видачу корму зареєстровано', '/feedings');
    }

    public function destroy(Feeding $feeding)
    {
        return $this->attempt(fn () => $feeding->delete(), 'Запис видалено, залишок відновлено', '/feedings');
    }
}
