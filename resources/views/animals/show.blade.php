@extends('layouts.app')
@section('title', $animal->name)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-heart-pulse"></i> {{ $card->name }} <span class="badge bg-{{ $card->status === 'утримується' ? 'success' : 'secondary' }}">{{ $card->status }}</span></h3>
    @can('edit')<div><a href="/work-logs/create?animal_id={{ $animal->id }}" class="btn btn-outline-success"><i class="bi bi-clipboard-plus"></i> Записати роботу</a>
        <a href="/animals/{{ $animal->id }}/edit" class="btn btn-warning"><i class="bi bi-pencil"></i> Редагувати</a></div>@endcan
</div>
<div class="row g-3">
    <div class="col-lg-5">
        <div class="card"><div class="card-header">Картка тварини (представлення v_animal_card)</div>
        <table class="table table-sm mb-0">
            <tr><th>Вид</th><td>{{ $card->species }} <i class="text-muted">{{ $card->latin_name }}</i></td></tr>
            <tr><th>Класифікація</th><td class="small">{{ $card->classification }}</td></tr>
            <tr><th>Приміщення</th><td>{{ $card->room }}</td></tr>
            <tr><th>Стать</th><td>{{ $card->sex }}</td></tr>
            <tr><th>Дата народження</th><td>{{ \Carbon\Carbon::parse($card->birth_date)->format('d.m.Y') }} ({{ $card->age_months }} міс.)</td></tr>
            <tr><th>Вага</th><td>{{ $card->weight }} кг</td></tr>
            <tr><th>Окрас</th><td>{{ $card->color }}</td></tr>
            <tr><th>Мати</th><td>{{ $card->mother ?? '—' }}</td></tr>
            <tr><th>Примітки</th><td>{{ $animal->notes ?? '—' }}</td></tr>
        </table></div>
        <div class="card mt-3"><div class="card-header">Добовий раціон</div>
        <table class="table table-sm mb-0">@foreach($feeding as $f)<tr><td>{{ $f->name }}</td><td class="text-end">{{ $f->daily_qty }} {{ $f->unit }}</td></tr>@endforeach</table></div>
        @can('edit')
        <form method="POST" action="/animals/{{ $animal->id }}/move" class="card mt-3">@csrf
            <div class="card-header">Перевести в інше приміщення (процедура sp_move_animal)</div>
            <div class="card-body row g-2">
                <div class="col-5"><select name="room_id" class="form-select">@foreach($rooms as $r)<option value="{{ $r->id }}" @selected($r->id == $animal->room_id)>{{ $r->name }}</option>@endforeach</select></div>
                <div class="col-4"><select name="employee_id" class="form-select">@foreach($employees as $e)<option value="{{ $e->id }}">{{ $e->full_name }}</option>@endforeach</select></div>
                <div class="col-3"><button class="btn btn-primary w-100">Перевести</button></div>
            </div>
        </form>@endcan
    </div>
    <div class="col-lg-7">
        <div class="card"><div class="card-header">Графік робіт з догляду</div>
        <table class="table table-sm mb-0"><thead><tr><th>Робота</th><th>Період</th><th>Остання</th><th>Наступна</th></tr></thead>
            @foreach($schedule as $s)<tr><td>{{ $s->name }}</td><td>{{ $s->period_days }} дн.</td>
                <td>{{ $s->last_done ? \Carbon\Carbon::parse($s->last_done)->format('d.m.Y') : '—' }}</td>
                <td>{{ \Carbon\Carbon::parse($s->next_due)->format('d.m.Y') }}</td></tr>@endforeach
        </table></div>
        <div class="card mt-3"><div class="card-header">Останні виконані роботи</div>
        <table class="table table-sm mb-0"><thead><tr><th>Дата</th><th>Робота</th><th>Виконавець</th><th>Примітка</th></tr></thead>
            @foreach($animal->workLogs->take(12) as $l)<tr><td>{{ $l->performed_at->format('d.m.Y H:i') }}</td><td>{{ $l->workType->name }}</td><td>{{ $l->employee->full_name }}</td><td>{{ $l->notes }}</td></tr>@endforeach
        </table></div>
    </div>
</div>
@endsection
