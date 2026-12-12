@extends('layouts.app')
@section('title', 'Видача кормів')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Видача кормів (годування)</h3>
    @can('edit')<a href="/feedings/create" class="btn btn-success"><i class="bi bi-plus-lg"></i> Зареєструвати видачу</a>@endcan
</div>
<form class="row g-2 mb-3">
    <div class="col-md-3"><select name="room_id" class="form-select"><option value="">Усі приміщення</option>@foreach($rooms as $r)<option value="{{ $r->id }}" @selected(request('room_id') == $r->id)>{{ $r->name }}</option>@endforeach</select></div>
    <div class="col-md-3"><select name="feed_id" class="form-select"><option value="">Усі корми</option>@foreach($feeds as $f)<option value="{{ $f->id }}" @selected(request('feed_id') == $f->id)>{{ $f->name }}</option>@endforeach</select></div>
    <div class="col-md-2"><button class="btn btn-primary w-100">Фільтр</button></div>
</form>
<table class="table table-bordered table-hover bg-white">
    <thead class="table-light"><tr><th>№</th><th>Дата і час</th><th>Приміщення</th><th>Корм</th><th class="text-end">Кількість</th><th>Видав</th>@can('edit')<th></th>@endcan</tr></thead>
    @foreach($feedings as $f)
        <tr><td>{{ $f->id }}</td><td>{{ $f->fed_at->format('d.m.Y H:i') }}</td><td>{{ $f->room->name }}</td><td>{{ $f->feed->name }}</td>
            <td class="text-end">{{ $f->qty }} {{ $f->feed->unit }}</td><td>{{ $f->employee->full_name }}</td>
            @can('edit')<td><form action="/feedings/{{ $f->id }}" method="POST" onsubmit="return confirm('Видалити?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td>@endcan</tr>
    @endforeach
</table>
{{ $feedings->links() }}
@endsection
