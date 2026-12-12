@extends('layouts.app')
@section('title', 'Звіт про закупівлі')
@section('content')
<h3>Звіт про необхідні закупівлі кормів на {{ $periods[$days] }}</h3>
<p class="text-muted">Період: {{ now()->format('d.m.Y') }} – {{ now()->addDays($days - 1)->format('d.m.Y') }} ({{ $days }} дн.). Потреба розраховується за нормами годування з урахуванням ієрархії класифікатора (процедура sp_purchase_plan).</p>
@include('reports.periods')
<table class="table table-bordered bg-white">
    <thead class="table-light"><tr><th>Корм</th><th>Од.</th><th class="text-end">Потреба/добу</th><th class="text-end">Потреба на період</th><th class="text-end">Залишок</th><th class="text-end">Страховий запас</th><th class="text-end">Закупити</th><th class="text-end">Орієнтовна вартість, грн</th></tr></thead>
    @foreach($rows as $r)
        <tr><td>{{ $r->feed }}</td><td>{{ $r->unit }}</td><td class="text-end">{{ $r->daily_need }}</td><td class="text-end">{{ $r->period_need }}</td>
            <td class="text-end">{{ $r->stock_qty }}</td><td class="text-end">{{ $r->min_stock }}</td><td class="text-end fw-bold">{{ $r->to_buy }}</td><td class="text-end">{{ number_format($r->cost, 2, ',', ' ') }}</td></tr>
    @endforeach
    <tfoot><tr class="table-light fw-bold"><td colspan="7">Разом</td><td class="text-end">{{ number_format($total, 2, ',', ' ') }}</td></tr></tfoot>
</table>
@endsection
