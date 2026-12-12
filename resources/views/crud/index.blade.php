@extends('layouts.app')
@section('title', $title)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>{{ $title }}</h3>
    @can('edit')<a href="/{{ $route }}/create" class="btn btn-success"><i class="bi bi-plus-lg"></i> Додати</a>@endcan
</div>
<table class="table table-bordered table-hover bg-white">
    <thead class="table-light"><tr>
        @foreach($columns as $c => $label)<th>{{ $label }}</th>@endforeach
        @can('edit')<th style="width:200px">Дії</th>@endcan
    </tr></thead>
    <tbody>
    @foreach($items as $item)
        <tr>
            @foreach($columns as $c => $label)
                <td>{{ $item->$c instanceof \Carbon\Carbon ? $item->$c->format('d.m.Y') : $item->$c }}</td>
            @endforeach
            @can('edit')
            <td class="text-nowrap">
                <a href="/{{ $route }}/{{ $item->id }}/edit" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i> Редагувати</a>
                <form action="/{{ $route }}/{{ $item->id }}" method="POST" class="d-inline" onsubmit="return confirm('Видалити запис?')">
                    @csrf @method('DELETE')<button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                </form>
            </td>
            @endcan
        </tr>
    @endforeach
    </tbody>
</table>
{{ $items->links() }}
@endsection
