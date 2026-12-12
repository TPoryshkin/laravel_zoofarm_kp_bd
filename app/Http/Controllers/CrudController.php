<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * Базовий контролер для довідників з однаковою поведінкою CRUD.
 * Похідний клас описує модель, поля форми та правила перевірки.
 */
abstract class CrudController extends Controller
{
    /** @var class-string<Model> */
    protected string $model;
    protected string $route;      // префікс маршруту, напр. "rooms"
    protected string $title;      // заголовок списку
    protected string $itemTitle;  // назва одного запису (для форми)
    protected string $orderBy = 'id';

    /** Колонки таблиці списку: ключ => заголовок. */
    abstract protected function columns(): array;

    /** Поля форми: name => [label, type, options?]. */
    abstract protected function fields(): array;

    /** Правила валідації. */
    abstract protected function rules(?Model $item): array;

    public function index()
    {
        return view('crud.index', [
            'items' => $this->model::orderBy($this->orderBy)->paginate(15),
            'columns' => $this->columns(),
            'route' => $this->route,
            'title' => $this->title,
        ]);
    }

    public function create()
    {
        return view('crud.form', $this->formData(new $this->model));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(null));
        return $this->attempt(fn () => $this->model::create($data), $this->itemTitle . ' додано', '/' . $this->route);
    }

    public function edit(int $id)
    {
        return view('crud.form', $this->formData($this->model::findOrFail($id)));
    }

    public function update(Request $request, int $id)
    {
        $item = $this->model::findOrFail($id);
        $data = $request->validate($this->rules($item));
        return $this->attempt(fn () => $item->update($data), $this->itemTitle . ' оновлено', '/' . $this->route);
    }

    public function destroy(int $id)
    {
        return $this->attempt(fn () => $this->model::destroy($id), $this->itemTitle . ' видалено', '/' . $this->route);
    }

    private function formData(Model $item): array
    {
        return ['item' => $item, 'fields' => $this->fields(), 'route' => $this->route, 'title' => $this->itemTitle];
    }
}
