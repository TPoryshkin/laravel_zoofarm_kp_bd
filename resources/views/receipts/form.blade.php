@extends('layouts.app')
@section('title', 'Надходження корму')
@section('content')
<div class="row"><div class="col-lg-6">
<h3>Нове надходження корму</h3>
<form method="POST" action="/receipts" class="card card-body mt-3">@csrf
    @include('partials.field', ['name' => 'feed_id', 'label' => 'Корм', 'type' => 'select', 'options' => $feeds->pluck('name', 'id'), 'value' => null])
    @include('partials.field', ['name' => 'supplier_id', 'label' => 'Постачальник', 'type' => 'select', 'options' => $suppliers->pluck('name', 'id'), 'value' => null])
    @include('partials.field', ['name' => 'receipt_date', 'label' => 'Дата', 'type' => 'date', 'value' => now()->toDateString()])
    @include('partials.field', ['name' => 'qty', 'label' => 'Кількість', 'type' => 'number', 'value' => null])
    @include('partials.field', ['name' => 'price', 'label' => 'Ціна за одиницю, грн', 'type' => 'number', 'value' => null])
    <div><button class="btn btn-primary"><i class="bi bi-save"></i> Зберегти</button> <a href="/receipts" class="btn btn-secondary">Скасувати</a></div>
</form></div></div>
@endsection
