@extends('layouts.app')
@section('title', 'План робіт')
@section('content')
<h3>Роботи з догляду, які слід виконати на {{ $periods[$days] }}</h3>
<p class="text-muted">Період: {{ now()->format('d.m.Y') }} – {{ now()->addDays($days - 1)->format('d.m.Y') }}. Розрахунок за регламентами робіт таксонів і журналом виконаних робіт (процедура sp_work_plan).</p>
@include('reports.periods')
<table class="table table-bordered bg-white">
    <thead class="table-light"><tr><th>Вид роботи</th><th>Приміщення</th><th class="text-end">Тварин</th><th class="text-end">Кількість робіт</th><th class="text-end">Трудомісткість, год</th></tr></thead>
    @php $prev = null; @endphp
    @foreach($rows as $r)
        <tr><td>{{ $r->work_type !== $prev ? $r->work_type : '' }}</td><td>{{ $r->room }}</td><td class="text-end">{{ $r->animals }}</td><td class="text-end">{{ $r->jobs }}</td><td class="text-end">{{ $r->hours }}</td></tr>
        @php $prev = $r->work_type; @endphp
    @endforeach
    <tfoot><tr class="table-light fw-bold"><td colspan="3">Разом</td><td class="text-end">{{ array_sum(array_column($rows, 'jobs')) }}</td><td class="text-end">{{ array_sum(array_column($rows, 'hours')) }}</td></tr></tfoot>
</table>
@endsection
