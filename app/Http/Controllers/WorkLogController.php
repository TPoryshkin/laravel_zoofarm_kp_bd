<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\Employee;
use App\Models\WorkLog;
use App\Models\WorkType;
use Illuminate\Http\Request;

class WorkLogController extends Controller
{
    public function index(Request $request)
    {
        $q = WorkLog::with('animal.room', 'workType', 'employee')->orderByDesc('performed_at');
        if ($request->filled('work_type_id')) {
            $q->where('work_type_id', $request->work_type_id);
        }
        if ($request->filled('animal_id')) {
            $q->where('animal_id', $request->animal_id);
        }
        return view('worklogs.index', ['logs' => $q->paginate(20)->withQueryString(), 'workTypes' => WorkType::orderBy('name')->get()]);
    }

    public function create(Request $request)
    {
        return view('worklogs.form', [
            'animals' => Animal::where('status', 'утримується')->orderBy('name')->get(['id', 'name']),
            'workTypes' => WorkType::orderBy('name')->get(),
            'employees' => Employee::orderBy('full_name')->get(),
            'selectedAnimal' => $request->animal_id,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'animal_id' => 'required|exists:animal,id',
            'work_type_id' => 'required|exists:work_type,id',
            'employee_id' => 'required|exists:employee,id',
            'performed_at' => 'required|date|before_or_equal:now',
            'notes' => 'nullable|max:255',
        ]);
        return $this->attempt(fn () => WorkLog::create($data), 'Виконану роботу зареєстровано', '/work-logs');
    }

    public function destroy(WorkLog $workLog)
    {
        return $this->attempt(fn () => $workLog->delete(), 'Запис видалено', '/work-logs');
    }
}
