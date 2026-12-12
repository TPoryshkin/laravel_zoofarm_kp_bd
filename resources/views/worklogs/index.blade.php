@extends('layouts.app')
@section('title', 'Журнал робіт')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Журнал виконаних робіт з догляду</h3>
    @can('edit')<a href="/work-logs/create" class="btn btn-success"><i class="bi bi-plus-lg"></i> Записати роботу</a>@endcan
</div>
<form class="row g-2 mb-3"><div class="col-md-4"><select name="work_type_id" class="form-select" onchange="this.form.submit()"><option value="">Усі види робіт</option>
    @foreach($workTypes as $w)<option value="{{ $w->id }}" @selected(request('work_type_id') == $w->id)>{{ $w->name }}</option>@endforeach</select></div></form>
<table class="table table-bordered table-hover bg-white">
    <thead class="table-light"><tr><th>№</th><th>Дата і час</th><th>Тварина</th><th>Приміщення</th><th>Робота</th><th>Виконавець</th><th>Примітка</th>@can('edit')<th></th>@endcan</tr></thead>
    @foreach($logs as $l)
        <tr><td>{{ $l->id }}</td><td>{{ $l->performed_at->format('d.m.Y H:i') }}</td><td><a href="/animals/{{ $l->animal_id }}">{{ $l->animal->name }}</a></td>
            <td>{{ $l->animal->room->name }}</td><td>{{ $l->workType->name }}</td><td>{{ $l->employee->full_name }}</td><td>{{ $l->notes }}</td>
            @can('edit')<td><form action="/work-logs/{{ $l->id }}" method="POST" onsubmit="return confirm('Видалити?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td>@endcan</tr>
    @endforeach
</table>
{{ $logs->links() }}
@endsection
