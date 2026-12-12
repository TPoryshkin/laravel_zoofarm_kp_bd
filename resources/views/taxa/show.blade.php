@extends('layouts.app')
@section('title', $taxon->name)
@section('content')
<nav class="small text-muted mb-2">{{ $taxon->path }}</nav>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>{{ $taxon->name }} <i class="fs-5 text-muted">{{ $taxon->latin_name }}</i> <span class="badge bg-secondary">{{ $taxon->taxon_rank }}</span></h3>
    @can('edit')<div>
        <a href="/taxa/{{ $taxon->id }}/edit" class="btn btn-warning"><i class="bi bi-pencil"></i> Редагувати</a>
        <form action="/taxa/{{ $taxon->id }}" method="POST" class="d-inline" onsubmit="return confirm('Видалити таксон?')">@csrf @method('DELETE')
            <button class="btn btn-danger"><i class="bi bi-trash"></i></button></form>
    </div>@endcan
</div>
@if($taxon->description)<p>{{ $taxon->description }}</p>@endif
<div class="row g-3">
    <div class="col-lg-6">
        <div class="card"><div class="card-header">Норми годування, задані для цього таксона</div>
        <table class="table table-sm mb-0">
            @forelse($taxon->feedNorms as $n)
                <tr><td>{{ $n->feed->name }}</td><td>{{ $n->daily_qty }} {{ $n->feed->unit }}/добу</td>
                @can('edit')<td class="text-end"><form method="POST" action="/taxa/{{ $taxon->id }}/feed-norms/{{ $n->feed_id }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-x"></i></button></form></td>@endcan</tr>
            @empty <tr><td class="text-muted">Немає власних норм — діють норми батьківських таксонів</td></tr> @endforelse
        </table>
        @can('edit')
        <form method="POST" action="/taxa/{{ $taxon->id }}/feed-norms" class="card-footer row g-2">@csrf
            <div class="col-6"><select name="feed_id" class="form-select form-select-sm">@foreach($feeds as $f)<option value="{{ $f->id }}">{{ $f->name }}</option>@endforeach</select></div>
            <div class="col-3"><input name="daily_qty" type="number" step="0.001" class="form-control form-control-sm" placeholder="на добу"></div>
            <div class="col-3"><button class="btn btn-sm btn-success w-100">Зберегти</button></div>
        </form>@endcan
        </div>
        <div class="card mt-3"><div class="card-header">Ефективний раціон (з урахуванням успадкування)</div>
        <table class="table table-sm mb-0"><thead><tr><th>Корм</th><th>На 1 тварину/добу</th><th>Задано на рівні</th></tr></thead>
            @foreach($effectiveFeed as $e)<tr><td>{{ $e->name }}</td><td>{{ $e->daily_qty }} {{ $e->unit }}</td><td>{{ $e->source }}</td></tr>@endforeach
        </table></div>
    </div>
    <div class="col-lg-6">
        <div class="card"><div class="card-header">Регламент робіт, заданий для цього таксона</div>
        <table class="table table-sm mb-0">
            @forelse($taxon->workNorms as $n)
                <tr><td>{{ $n->workType->name }}</td><td>кожні {{ $n->period_days }} дн.</td>
                @can('edit')<td class="text-end"><form method="POST" action="/taxa/{{ $taxon->id }}/work-norms/{{ $n->work_type_id }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-x"></i></button></form></td>@endcan</tr>
            @empty <tr><td class="text-muted">Немає власних робіт — діють регламенти батьківських таксонів</td></tr> @endforelse
        </table>
        @can('edit')
        <form method="POST" action="/taxa/{{ $taxon->id }}/work-norms" class="card-footer row g-2">@csrf
            <div class="col-6"><select name="work_type_id" class="form-select form-select-sm">@foreach($workTypes as $w)<option value="{{ $w->id }}">{{ $w->name }}</option>@endforeach</select></div>
            <div class="col-3"><input name="period_days" type="number" class="form-control form-control-sm" placeholder="період, дн"></div>
            <div class="col-3"><button class="btn btn-sm btn-success w-100">Зберегти</button></div>
        </form>@endcan
        </div>
        <div class="card mt-3"><div class="card-header">Ефективний регламент робіт</div>
        <table class="table table-sm mb-0"><thead><tr><th>Робота</th><th>Періодичність</th><th>Задано на рівні</th></tr></thead>
            @foreach($effectiveWork as $e)<tr><td>{{ $e->name }}</td><td>кожні {{ $e->period_days }} дн.</td><td>{{ $e->source }}</td></tr>@endforeach
        </table></div>
    </div>
</div>
@if($taxon->children->count())
<h5 class="mt-4">Дочірні таксони</h5>
<ul>@foreach($taxon->children as $c)<li><a href="/taxa/{{ $c->id }}">{{ $c->name }}</a> ({{ $c->taxon_rank }})</li>@endforeach</ul>
@endif
@endsection
