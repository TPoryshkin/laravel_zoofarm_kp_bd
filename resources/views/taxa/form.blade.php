@extends('layouts.app')
@section('title', 'Таксон')
@section('content')
<div class="row"><div class="col-lg-6">
<h3>{{ $taxon->exists ? 'Редагувати таксон' : 'Новий таксон' }}</h3>
<form method="POST" action="/taxa{{ $taxon->exists ? '/'.$taxon->id : '' }}" class="card card-body mt-3">
    @csrf @if($taxon->exists) @method('PUT') @endif
    @include('partials.field', ['name' => 'parent_id', 'label' => 'Батьківський таксон', 'type' => 'select', 'nullable' => true,
        'options' => $parents->mapWithKeys(fn($p) => [$p->id => $p->name.' ('.$p->taxon_rank.')']), 'value' => $taxon->parent_id])
    @include('partials.field', ['name' => 'name', 'label' => 'Назва', 'type' => 'text', 'value' => $taxon->name])
    @include('partials.field', ['name' => 'latin_name', 'label' => 'Латинська назва', 'type' => 'text', 'value' => $taxon->latin_name])
    @include('partials.field', ['name' => 'taxon_rank', 'label' => 'Ранг', 'type' => 'select',
        'options' => array_combine(\App\Models\Taxon::RANKS, \App\Models\Taxon::RANKS), 'value' => $taxon->taxon_rank])
    @include('partials.field', ['name' => 'description', 'label' => 'Опис', 'type' => 'text', 'value' => $taxon->description])
    <div><button class="btn btn-primary"><i class="bi bi-save"></i> Зберегти</button> <a href="/taxa" class="btn btn-secondary">Скасувати</a></div>
</form></div></div>
@endsection
