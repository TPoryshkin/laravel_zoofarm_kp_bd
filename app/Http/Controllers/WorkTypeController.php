<?php

namespace App\Http\Controllers;

use App\Models\WorkType;
use Illuminate\Database\Eloquent\Model;

class WorkTypeController extends CrudController
{
    protected string $model = WorkType::class;
    protected string $route = 'work-types';
    protected string $title = 'Види робіт з догляду';
    protected string $itemTitle = 'Вид роботи';

    protected function columns(): array
    {
        return ['id' => 'ID', 'name' => 'Назва', 'description' => 'Опис', 'duration_min' => 'Тривалість, хв'];
    }

    protected function fields(): array
    {
        return [
            'name' => ['Назва', 'text'],
            'description' => ['Опис', 'text'],
            'duration_min' => ['Тривалість на одну тварину, хв', 'number'],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'name' => 'required|max:100|unique:work_type,name' . ($item ? ",{$item->id}" : ''),
            'description' => 'nullable|max:255',
            'duration_min' => 'required|integer|min:1|max:1440',
        ];
    }
}
