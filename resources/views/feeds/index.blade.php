@extends('layouts.app')
@section('title', 'Корми')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Корми та поточні залишки</h3>
    @can('edit')<div><a href="/receipts/create" class="btn btn-outline-success"><i class="bi bi-box-arrow-in-down"></i> Надходження</a>
        <a href="/feeds/create" class="btn btn-success"><i class="bi bi-plus-lg"></i> Додати корм</a></div>@endcan
</div>
<table class="table table-bordered table-hover bg-white">
    <thead class="table-light"><tr><th>ID</th><th>Назва</th><th>Тип</th><th>Од.</th><th class="text-end">Ціна, грн</th><th class="text-end">Залишок</th><th class="text-end">Мін. запас</th><th class="text-end">Потреба/добу</th><th class="text-end">Вистачить, дн.</th>@can('edit')<th>Дії</th>@endcan</tr></thead>
    @foreach($feeds as $f)
        <tr class="{{ $f->days_left !== null && $f->days_left < 7 ? 'table-danger' : ($f->stock_qty < $f->min_stock ? 'table-warning' : '') }}">
            <td>{{ $f->id }}</td><td>{{ $f->name }}</td><td>{{ $f->feed_type }}</td><td>{{ $f->unit }}</td>
            <td class="text-end">{{ $f->price }}</td><td class="text-end fw-bold">{{ $f->stock_qty }}</td><td class="text-end">{{ $f->min_stock }}</td>
            <td class="text-end">{{ $f->daily_need }}</td><td class="text-end">{{ $f->days_left ?? '—' }}</td>
            @can('edit')<td class="text-nowrap"><a href="/feeds/{{ $f->id }}/edit" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                <form action="/feeds/{{ $f->id }}" method="POST" class="d-inline" onsubmit="return confirm('Видалити корм?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button></form></td>@endcan
        </tr>
    @endforeach
</table>
<p class="small text-muted">Залишок змінюється автоматично тригерами при надходженні та видачі корму.</p>
@endsection
