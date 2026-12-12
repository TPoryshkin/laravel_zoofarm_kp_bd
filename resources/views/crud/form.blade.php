@extends('layouts.app')
@section('title', $title)
@section('content')
<div class="row"><div class="col-lg-6">
<h3>{{ $item->exists ? 'Редагувати' : 'Додати' }}: {{ mb_strtolower($title) }}</h3>
<form method="POST" action="/{{ $route }}{{ $item->exists ? '/'.$item->id : '' }}" class="card card-body mt-3">
    @csrf
    @if($item->exists) @method('PUT') @endif
    @foreach($fields as $name => $f)
        @include('partials.field', ['name' => $name, 'label' => $f[0], 'type' => $f[1], 'options' => $f[2] ?? [],
            'value' => $item->$name instanceof \Carbon\Carbon ? $item->$name->format('Y-m-d') : $item->$name])
    @endforeach
    <div><button class="btn btn-primary"><i class="bi bi-save"></i> Зберегти</button>
        <a href="/{{ $route }}" class="btn btn-secondary">Скасувати</a></div>
</form>
</div></div>
@endsection
