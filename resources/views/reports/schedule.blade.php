@extends('layouts.app')
@section('title', 'Графік робіт')
@section('content')
<h3>Графік робіт по тваринах на {{ $periods[$days] }}</h3>
<form class="row g-2 mb-2"><input type="hidden" name="days" value="{{ $days }}">
    <div class="col-md-3"><select name="room_id" class="form-select" onchange="this.form.submit()"><option value="">Усі приміщення</option>
        @foreach($rooms as $r)<option value="{{ $r->id }}" @selected($roomId == $r->id)>{{ $r->name }}</option>@endforeach</select></div></form>
@include('reports.periods')
<table class="table table-sm table-bordered bg-white">
    <thead class="table-light"><tr><th>Дата</th><th>Тварина</th><th>Приміщення</th><th>Робота</th><th>Періодичність</th><th>Остання</th></tr></thead>
    @foreach($rows as $r)
        <tr class="{{ $r->overdue ? 'table-warning' : '' }}"><td>{{ \Carbon\Carbon::parse($r->next_due)->format('d.m.Y') }} @if($r->overdue)<span class="badge bg-warning text-dark">прострочено</span>@endif</td>
            <td><a href="/animals/{{ $r->animal_id }}">{{ $r->animal }}</a></td><td>{{ $r->room }}</td><td>{{ $r->work_type }}</td><td>{{ $r->period_days }} дн.</td>
            <td>{{ $r->last_done ? \Carbon\Carbon::parse($r->last_done)->format('d.m.Y') : '—' }}</td></tr>
    @endforeach
</table>
<p class="text-muted small">Показано перше виконання кожної роботи в періоді; записів: {{ count($rows) }}.</p>
@endsection
