@extends('layouts.app')
@section('title', 'Користувачі')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Користувачі системи</h3><a href="/users/create" class="btn btn-success"><i class="bi bi-person-plus"></i> Додати користувача</a>
</div>
<table class="table table-bordered bg-white">
    <thead class="table-light"><tr><th>ID</th><th>Ім'я</th><th>Email</th><th>Роль</th><th>Дії</th></tr></thead>
    @foreach($users as $u)
        <tr><td>{{ $u->id }}</td><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ \App\Models\User::ROLES[$u->role] }}</td>
            <td><a href="/users/{{ $u->id }}/edit" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i> Редагувати</a>
                <form action="/users/{{ $u->id }}" method="POST" class="d-inline" onsubmit="return confirm('Видалити користувача?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button></form></td></tr>
    @endforeach
</table>
@endsection
