@extends('layouts.app')
@section('title', 'Видача корму')
@section('content')
<div class="row"><div class="col-lg-6">
<h3>Видача корму в приміщення</h3>
<form method="POST" action="/feedings" class="card card-body mt-3">@csrf
    @include('partials.field', ['name' => 'room_id', 'label' => 'Приміщення', 'type' => 'select', 'options' => $rooms->pluck('name', 'id'), 'value' => null])
    @include('partials.field', ['name' => 'feed_id', 'label' => 'Корм', 'type' => 'select', 'options' => $feeds->mapWithKeys(fn($f) => [$f->id => $f->name.' (залишок '.$f->stock_qty.' '.$f->unit.')']), 'value' => null])
    @include('partials.field', ['name' => 'employee_id', 'label' => 'Працівник', 'type' => 'select', 'options' => $employees->pluck('full_name', 'id'), 'value' => null])
    @include('partials.field', ['name' => 'fed_at', 'label' => 'Дата і час', 'type' => 'datetime-local', 'value' => now()->format('Y-m-d\TH:i')])
    @include('partials.field', ['name' => 'qty', 'label' => 'Кількість', 'type' => 'number', 'value' => null])
    <div><button class="btn btn-primary"><i class="bi bi-save"></i> Зберегти</button> <a href="/feedings" class="btn btn-secondary">Скасувати</a></div>
</form></div></div>
@endsection
