@extends('layouts.app')
@section('title', 'Тварина')
@section('content')
<h3>{{ $animal->exists ? 'Редагувати тварину' : 'Нова тварина' }}</h3>
<form method="POST" action="/animals{{ $animal->exists ? '/'.$animal->id : '' }}" class="card card-body mt-3">
    @csrf @if($animal->exists) @method('PUT') @endif
    <div class="row">
        <div class="col-md-4">
            @include('partials.field', ['name' => 'name', 'label' => 'Кличка', 'type' => 'text', 'value' => $animal->name])
            @include('partials.field', ['name' => 'taxon_id', 'label' => 'Вид', 'type' => 'select', 'options' => $species->pluck('name', 'id'), 'value' => $animal->taxon_id])
            @include('partials.field', ['name' => 'room_id', 'label' => 'Приміщення', 'type' => 'select', 'options' => $rooms->pluck('name', 'id'), 'value' => $animal->room_id])
            @include('partials.field', ['name' => 'mother_id', 'label' => 'Мати', 'type' => 'select', 'nullable' => true, 'options' => $mothers->pluck('name', 'id'), 'value' => $animal->mother_id])
        </div>
        <div class="col-md-4">
            @include('partials.field', ['name' => 'sex', 'label' => 'Стать', 'type' => 'select', 'options' => ['самець' => 'самець', 'самиця' => 'самиця'], 'value' => $animal->sex])
            @include('partials.field', ['name' => 'birth_date', 'label' => 'Дата народження', 'type' => 'date', 'value' => optional($animal->birth_date)->format('Y-m-d')])
            @include('partials.field', ['name' => 'arrival_date', 'label' => 'Дата надходження', 'type' => 'date', 'value' => $animal->arrival_date instanceof \Carbon\Carbon ? $animal->arrival_date->format('Y-m-d') : $animal->arrival_date])
            @include('partials.field', ['name' => 'status', 'label' => 'Статус', 'type' => 'select', 'options' => array_combine(\App\Models\Animal::STATUSES, \App\Models\Animal::STATUSES), 'value' => $animal->status])
        </div>
        <div class="col-md-4">
            @include('partials.field', ['name' => 'weight', 'label' => 'Вага, кг', 'type' => 'number', 'value' => $animal->weight])
            @include('partials.field', ['name' => 'color', 'label' => 'Окрас', 'type' => 'text', 'value' => $animal->color])
            @include('partials.field', ['name' => 'notes', 'label' => 'Примітки', 'type' => 'text', 'value' => $animal->notes])
        </div>
    </div>
    <div><button class="btn btn-primary"><i class="bi bi-save"></i> Зберегти</button> <a href="/animals" class="btn btn-secondary">Скасувати</a></div>
</form>
@endsection
