@extends('layouts.app')
@section('title', 'Головна')
@section('content')
<h3 class="mb-3">Поточний стан господарства <small class="text-muted fs-6">на {{ now()->format('d.m.Y') }}</small></h3>
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card card-stat text-bg-success"><div class="card-body">
        <div>Тварин утримується</div><div class="display-6">{{ $totals->animals }}</div>
        <small>самців: {{ $totals->males }}, самиць: {{ $totals->females }}</small></div></div></div>
    <div class="col-md-3"><div class="card card-stat text-bg-primary"><div class="card-body">
        <div>Видів тварин</div><div class="display-6">{{ count($bySpecies) }}</div><small>у класифікаторі</small></div></div></div>
    <div class="col-md-3"><div class="card card-stat text-bg-secondary"><div class="card-body">
        <div>Приміщень</div><div class="display-6">{{ count($rooms) }}</div>
        <small>місткість: {{ array_sum(array_column($rooms, 'capacity')) }} голів</small></div></div></div>
    <div class="col-md-3"><div class="card card-stat {{ count($lowStock) ? 'text-bg-danger' : 'text-bg-light' }}"><div class="card-body">
        <div>Кормів закінчується</div><div class="display-6">{{ count($lowStock) }}</div><small>запас менше 7 днів</small></div></div></div>
</div>
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card"><div class="card-header"><i class="bi bi-heart-pulse"></i> Тварини за видами</div>
        <table class="table table-sm mb-0">
            @foreach($bySpecies as $s)<tr><td>{{ $s->name }}</td><td class="text-end fw-bold">{{ $s->cnt }}</td></tr>@endforeach
        </table></div>
        <div class="card mt-3"><div class="card-header"><i class="bi bi-building"></i> Заповненість приміщень</div>
        <div class="card-body">
            @foreach($rooms as $r)
                <div class="small d-flex justify-content-between"><span>{{ $r->name }}</span><span>{{ $r->animal_count }}/{{ $r->capacity }}</span></div>
                <div class="progress mb-2" style="height:8px"><div class="progress-bar {{ $r->fill_percent > 90 ? 'bg-danger' : 'bg-success' }}" style="width: {{ $r->fill_percent }}%"></div></div>
            @endforeach
        </div></div>
    </div>
    <div class="col-lg-8">
        <div class="card"><div class="card-header d-flex justify-content-between"><span><i class="bi bi-basket"></i> Поточні залишки кормів</span>
            <a href="/reports/purchases?days=7" class="btn btn-sm btn-outline-primary">Звіт про закупівлі</a></div>
        <table class="table table-sm table-hover mb-0">
            <thead><tr><th>Корм</th><th class="text-end">Залишок</th><th class="text-end">Потреба/добу</th><th class="text-end">Вистачить, днів</th></tr></thead>
            @foreach($feeds as $f)
                <tr class="{{ $f->days_left !== null && $f->days_left < 7 ? 'table-danger' : '' }}">
                    <td>{{ $f->name }}</td><td class="text-end">{{ $f->stock_qty }} {{ $f->unit }}</td>
                    <td class="text-end">{{ $f->daily_need }}</td><td class="text-end">{{ $f->days_left ?? '—' }}</td></tr>
            @endforeach
        </table></div>
    </div>
</div>
@endsection
