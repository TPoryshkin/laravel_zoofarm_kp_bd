<?php

namespace App\Http\Controllers;

use App\Models\Feed;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class FeedController extends CrudController
{
    protected string $model = Feed::class;
    protected string $route = 'feeds';
    protected string $title = 'Корми';
    protected string $itemTitle = 'Корм';

    /** Список кормів з поточними залишками та запасом у днях (представлення v_feed_stock). */
    public function index()
    {
        return view('feeds.index', ['feeds' => DB::select('SELECT * FROM v_feed_stock ORDER BY name')]);
    }

    protected function columns(): array
    {
        return [];
    }

    protected function fields(): array
    {
        return [
            'name' => ['Назва', 'text'],
            'feed_type' => ['Тип корму', 'select', array_combine(Feed::TYPES, Feed::TYPES)],
            'unit' => ['Одиниця виміру', 'select', array_combine(Feed::UNITS, Feed::UNITS)],
            'price' => ['Ціна за одиницю, грн', 'number'],
            'min_stock' => ['Мінімальний (страховий) запас', 'number'],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'name' => 'required|max:100|unique:feed,name' . ($item ? ",{$item->id}" : ''),
            'feed_type' => 'required|in:' . implode(',', Feed::TYPES),
            'unit' => 'required|in:' . implode(',', Feed::UNITS),
            'price' => 'required|numeric|min:0|max:999999',
            'min_stock' => 'required|numeric|min:0|max:99999999',
        ];
    }
}
