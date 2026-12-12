@extends('layouts.app')
@section('title', 'Тварини')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Тварини <span class="badge bg-success">{{ $animals->total() }}</span></h3>
    @can('edit')<a href="/animals/create" class="btn btn-success"><i class="bi bi-plus-lg"></i> Додати тварину</a>@endcan
</div>
<form class="row g-2 mb-3">
    <div class="col-md-3"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Пошук за кличкою"></div>
    <div class="col-md-3"><select name="taxon_id" class="form-select"><option value="">Усі види</option>
        @foreach($species as $s)<option value="{{ $s->id }}" @selected(request('taxon_id') == $s->id)>{{ $s->name }}</option>@endforeach</select></div>
    <div class="col-md-2"><select name="room_id" class="form-select"><option value="">Усі приміщення</option>
        @foreach($rooms as $r)<option value="{{ $r->id }}" @selected(request('room_id') == $r->id)>{{ $r->name }}</option>@endforeach</select></div>
    <div class="col-md-2"><select name="status" class="form-select">
        @foreach(\App\Models\Animal::STATUSES as $s)<option @selected(request('status', 'утримується') == $s)>{{ $s }}</option>@endforeach</select></div>
    <div class="col-md-2"><button class="btn btn-primary w-100"><i class="bi bi-search"></i> Знайти</button></div>
</form>
<table class="table table-bordered table-hover bg-white">
    <thead class="table-light"><tr><th>ID</th><th>Кличка</th><th>Вид</th><th>Приміщення</th><th>Стать</th><th>Дата народження</th><th>Вага, кг</th><th>Окрас</th><th>Статус</th>@can('edit')<th>Дії</th>@endcan</tr></thead>
    <tbody>
    @foreach($animals as $a)
        <tr>
            <td>{{ $a->id }}</td><td><a href="/animals/{{ $a->id }}">{{ $a->name }}</a></td><td>{{ $a->taxon->name }}</td>
            <td>{{ $a->room->name }}</td><td>{{ $a->sex }}</td><td>{{ $a->birth_date->format('d.m.Y') }}</td>
            <td>{{ $a->weight }}</td><td>{{ $a->color }}</td><td>{{ $a->status }}</td>
            @can('edit')<td class="text-nowrap"><a href="/animals/{{ $a->id }}/edit" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                <form action="/animals/{{ $a->id }}" method="POST" class="d-inline" onsubmit="return confirm('Видалити тварину?')">@csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button></form></td>@endcan
        </tr>
    @endforeach
    </tbody>
</table>
{{ $animals->links() }}
@endsection
