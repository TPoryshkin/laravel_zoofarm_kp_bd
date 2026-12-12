@extends('layouts.app')
@section('title', 'Надходження кормів')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Надходження (закупівлі) кормів</h3>
    @can('edit')<a href="/receipts/create" class="btn btn-success"><i class="bi bi-plus-lg"></i> Зареєструвати надходження</a>@endcan
</div>
<form class="row g-2 mb-3"><div class="col-md-4"><select name="feed_id" class="form-select" onchange="this.form.submit()"><option value="">Усі корми</option>
    @foreach($feeds as $f)<option value="{{ $f->id }}" @selected(request('feed_id') == $f->id)>{{ $f->name }}</option>@endforeach</select></div></form>
<table class="table table-bordered table-hover bg-white">
    <thead class="table-light"><tr><th>№</th><th>Дата</th><th>Корм</th><th>Постачальник</th><th class="text-end">Кількість</th><th class="text-end">Ціна</th><th class="text-end">Сума, грн</th>@can('edit')<th></th>@endcan</tr></thead>
    @foreach($receipts as $r)
        <tr><td>{{ $r->id }}</td><td>{{ $r->receipt_date->format('d.m.Y') }}</td><td>{{ $r->feed->name }}</td><td>{{ $r->supplier->name }}</td>
            <td class="text-end">{{ $r->qty }} {{ $r->feed->unit }}</td><td class="text-end">{{ $r->price }}</td><td class="text-end fw-bold">{{ number_format($r->total_sum, 2, ',', ' ') }}</td>
            @can('edit')<td><form action="/receipts/{{ $r->id }}" method="POST" onsubmit="return confirm('Видалити?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td>@endcan</tr>
    @endforeach
</table>
{{ $receipts->links() }}
@endsection
