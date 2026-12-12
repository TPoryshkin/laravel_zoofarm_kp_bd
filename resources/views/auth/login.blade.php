@extends('layouts.app')
@section('title', 'Вхід')
@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h4 class="mb-1"><i class="bi bi-box-arrow-in-right"></i> Вхід до системи</h4>
                <p class="text-muted small">Облік тварин у звіроводському господарстві</p>
                <form method="POST" action="/login">
                    @csrf
                    <div class="mb-3"><label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus></div>
                    <div class="mb-3"><label class="form-label">Пароль</label>
                        <input type="password" name="password" class="form-control" required></div>
                    <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">Запам'ятати мене</label></div>
                    <button class="btn btn-success w-100">Увійти</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
