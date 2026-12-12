<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Database\Eloquent\Model;

class SupplierController extends CrudController
{
    protected string $model = Supplier::class;
    protected string $route = 'suppliers';
    protected string $title = 'Постачальники кормів';
    protected string $itemTitle = 'Постачальника';
    protected string $orderBy = 'name';

    protected function columns(): array
    {
        return ['id' => 'ID', 'name' => 'Назва', 'phone' => 'Телефон', 'address' => 'Адреса'];
    }

    protected function fields(): array
    {
        return [
            'name' => ['Назва', 'text'],
            'phone' => ['Телефон', 'text'],
            'address' => ['Адреса', 'text'],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'name' => 'required|max:100|unique:supplier,name' . ($item ? ",{$item->id}" : ''),
            'phone' => ['nullable', 'regex:/^\+?[0-9\- ()]{7,20}$/'],
            'address' => 'nullable|max:255',
        ];
    }
}
