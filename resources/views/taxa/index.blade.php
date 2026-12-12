@extends('layouts.app')
@section('title', 'Класифікатор')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Класифікатор тварин <small class="text-muted fs-6">динамічна ієрархія: клас → ряд → родина → рід → вид</small></h3>
    @can('edit')<a href="/taxa/create" class="btn btn-success"><i class="bi bi-plus-lg"></i> Додати таксон</a>@endcan
</div>
<div class="card"><div class="card-body tree">
    <ul>@foreach($roots as $node) @include('taxa.node', ['node' => $node]) @endforeach</ul>
</div></div>
<p class="text-muted small mt-2">Зелене число — кількість тварин, що утримуються, у всьому піддереві (функція БД fn_taxon_animal_count).</p>
@endsection
