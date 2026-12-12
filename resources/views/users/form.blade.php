@extends('layouts.app')
@section('title', 'Користувач')
@section('content')
<div class="row"><div class="col-lg-5">
<h3>{{ $user->exists ? 'Редагувати користувача' : 'Новий користувач' }}</h3>
<form method="POST" action="/users{{ $user->exists ? '/'.$user->id : '' }}" class="card card-body mt-3">@csrf @if($user->exists) @method('PUT') @endif
    @include('partials.field', ['name' => 'name', 'label' => "Ім'я", 'type' => 'text', 'value' => $user->name])
    @include('partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'value' => $user->email])
    @include('partials.field', ['name' => 'password', 'label' => $user->exists ? 'Новий пароль (не обов\'язково)' : 'Пароль', 'type' => 'password', 'value' => ''])
    @include('partials.field', ['name' => 'role', 'label' => 'Роль', 'type' => 'select', 'options' => \App\Models\User::ROLES, 'value' => $user->role])
    <div><button class="btn btn-primary"><i class="bi bi-save"></i> Зберегти</button> <a href="/users" class="btn btn-secondary">Скасувати</a></div>
</form></div></div>
@endsection
