@extends('layouts.app')
@section('title', 'Доступ заборонено')
@section('content')
<div class="text-center mt-5">
    <div class="display-1 text-danger"><i class="bi bi-shield-lock"></i></div>
    <h2>403 — Доступ заборонено</h2>
    <p class="text-muted">Ваша роль не має права виконувати цю дію. Зверніться до адміністратора системи.</p>
    <a href="/" class="btn btn-primary">На головну</a>
</div>
@endsection
