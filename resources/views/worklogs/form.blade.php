@extends('layouts.app')
@section('title', 'Запис роботи')
@section('content')
<div class="row"><div class="col-lg-6">
<h3>Записати виконану роботу</h3>
<form method="POST" action="/work-logs" class="card card-body mt-3">@csrf
    @include('partials.field', ['name' => 'animal_id', 'label' => 'Тварина', 'type' => 'select', 'options' => $animals->mapWithKeys(fn($a) => [$a->id => $a->name]), 'value' => $selectedAnimal])
    @include('partials.field', ['name' => 'work_type_id', 'label' => 'Вид роботи', 'type' => 'select', 'options' => $workTypes->pluck('name', 'id'), 'value' => null])
    @include('partials.field', ['name' => 'employee_id', 'label' => 'Виконавець', 'type' => 'select', 'options' => $employees->pluck('full_name', 'id'), 'value' => null])
    @include('partials.field', ['name' => 'performed_at', 'label' => 'Дата і час', 'type' => 'datetime-local', 'value' => now()->format('Y-m-d\TH:i')])
    @include('partials.field', ['name' => 'notes', 'label' => 'Примітка', 'type' => 'text', 'value' => null])
    <div><button class="btn btn-primary"><i class="bi bi-save"></i> Зберегти</button> <a href="/work-logs" class="btn btn-secondary">Скасувати</a></div>
</form></div></div>
@endsection
