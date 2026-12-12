<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Model;

class EmployeeController extends CrudController
{
    protected string $model = Employee::class;
    protected string $route = 'employees';
    protected string $title = 'Працівники';
    protected string $itemTitle = 'Працівника';
    protected string $orderBy = 'full_name';

    protected function columns(): array
    {
        return ['id' => 'ID', 'full_name' => 'ПІБ', 'position' => 'Посада', 'phone' => 'Телефон', 'hire_date' => 'Дата прийому'];
    }

    protected function fields(): array
    {
        return [
            'full_name' => ['ПІБ', 'text'],
            'position' => ['Посада', 'text'],
            'phone' => ['Телефон', 'text'],
            'hire_date' => ['Дата прийому', 'date'],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'full_name' => 'required|max:100',
            'position' => 'required|max:50',
            'phone' => ['nullable', 'regex:/^\+?[0-9\- ()]{7,20}$/'],
            'hire_date' => 'required|date',
        ];
    }
}
