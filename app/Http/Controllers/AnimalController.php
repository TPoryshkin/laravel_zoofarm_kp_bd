<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\Employee;
use App\Models\Room;
use App\Models\Taxon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnimalController extends Controller
{
    public function index(Request $request)
    {
        $query = Animal::with('taxon', 'room')->orderBy('id');
        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }
        if ($request->filled('taxon_id')) {
            $query->where('taxon_id', $request->taxon_id);
        }
        if ($request->filled('room_id')) {
            $query->where('room_id', $request->room_id);
        }
        $query->where('status', $request->input('status', 'утримується'));
        $animals = $query->paginate(15)->withQueryString();
        return view('animals.index', [
            'animals' => $animals,
            'species' => Taxon::where('taxon_rank', 'вид')->orderBy('name')->get(),
            'rooms' => Room::orderBy('id')->get(),
        ]);
    }

    public function show(Animal $animal)
    {
        $card = DB::selectOne('SELECT * FROM v_animal_card WHERE id = ?', [$animal->id]);
        $animal->load('workLogs.workType', 'workLogs.employee');
        $schedule = DB::select("SELECT w.name, n.period_days, DATE(MAX(l.performed_at)) AS last_done,
                GREATEST(COALESCE(DATE(MAX(l.performed_at)) + INTERVAL n.period_days DAY, CURDATE()), CURDATE()) AS next_due
            FROM v_animal_work_norm n JOIN work_type w ON w.id = n.work_type_id
            LEFT JOIN work_log l ON l.animal_id = n.animal_id AND l.work_type_id = n.work_type_id
            WHERE n.animal_id = ? GROUP BY w.name, n.period_days ORDER BY next_due", [$animal->id]);
        $feeding = DB::select('SELECT f.name, f.unit, n.daily_qty FROM v_animal_feed_norm n
            JOIN feed f ON f.id = n.feed_id WHERE n.animal_id = ? ORDER BY f.name', [$animal->id]);
        return view('animals.show', compact('animal', 'card', 'schedule', 'feeding') + ['rooms' => Room::orderBy('id')->get(), 'employees' => Employee::orderBy('full_name')->get()]);
    }

    public function create()
    {
        return view('animals.form', $this->formData(new Animal(['status' => 'утримується', 'arrival_date' => now()->toDateString()])));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        return $this->attempt(fn () => Animal::create($data), 'Тварину «' . $data['name'] . '» додано', '/animals');
    }

    public function edit(Animal $animal)
    {
        return view('animals.form', $this->formData($animal));
    }

    public function update(Request $request, Animal $animal)
    {
        $data = $this->validated($request);
        return $this->attempt(fn () => $animal->update($data), 'Дані тварини «' . $data['name'] . '» оновлено', '/animals/' . $animal->id);
    }

    public function destroy(Animal $animal)
    {
        return $this->attempt(fn () => $animal->delete(), 'Тварину видалено', '/animals');
    }

    /** Переведення до іншого приміщення через збережену процедуру sp_move_animal. */
    public function move(Request $request, Animal $animal)
    {
        $data = $request->validate(['room_id' => 'required|exists:room,id', 'employee_id' => 'required|exists:employee,id']);
        return $this->attempt(fn () => DB::statement('CALL sp_move_animal(?, ?, ?)', [$animal->id, $data['room_id'], $data['employee_id']]),
            'Тварину переведено', '/animals/' . $animal->id);
    }

    private function formData(Animal $animal): array
    {
        return [
            'animal' => $animal,
            'species' => Taxon::where('taxon_rank', 'вид')->orderBy('name')->get(),
            'rooms' => Room::orderBy('id')->get(),
            'mothers' => Animal::where('sex', 'самиця')->where('id', '<>', $animal->id ?? 0)->orderBy('name')->get(['id', 'name']),
        ];
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|max:50',
            'taxon_id' => 'required|exists:taxon,id',
            'room_id' => 'required|exists:room,id',
            'mother_id' => 'nullable|exists:animal,id',
            'sex' => 'required|in:самець,самиця',
            'birth_date' => 'required|date|before_or_equal:today',
            'arrival_date' => 'required|date|after_or_equal:birth_date',
            'weight' => 'nullable|numeric|min:0.01|max:9999',
            'color' => 'nullable|max:50',
            'status' => 'required|in:' . implode(',', Animal::STATUSES),
            'notes' => 'nullable|max:255',
        ]);
    }
}
