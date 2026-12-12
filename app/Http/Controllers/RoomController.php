<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Database\Eloquent\Model;

class RoomController extends CrudController
{
    protected string $model = Room::class;
    protected string $route = 'rooms';
    protected string $title = 'Приміщення';
    protected string $itemTitle = 'Приміщення';

    protected function columns(): array
    {
        return ['id' => 'ID', 'name' => 'Назва', 'room_type' => 'Тип', 'area' => 'Площа, м²',
            'capacity' => 'Місткість', 'animal_count' => 'Тварин зараз', 'description' => 'Опис'];
    }

    protected function fields(): array
    {
        return [
            'name' => ['Назва', 'text'],
            'room_type' => ['Тип приміщення', 'select', array_combine(Room::TYPES, Room::TYPES)],
            'area' => ['Площа, м²', 'number'],
            'capacity' => ['Місткість (голів)', 'number'],
            'description' => ['Опис', 'text'],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'name' => 'required|max:50|unique:room,name' . ($item ? ",{$item->id}" : ''),
            'room_type' => 'required|in:' . implode(',', Room::TYPES),
            'area' => 'required|numeric|min:0.1|max:99999',
            'capacity' => 'required|integer|min:1|max:65535',
            'description' => 'nullable|max:255',
        ];
    }
}
