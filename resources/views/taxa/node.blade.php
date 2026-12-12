<li>
    <span class="badge bg-secondary-subtle text-dark border">{{ $node->taxon_rank }}</span>
    <a href="/taxa/{{ $node->id }}" class="{{ $node->taxon_rank === 'вид' ? 'fw-bold' : '' }}">{{ $node->name }}</a>
    @if($node->latin_name)<i class="text-muted small">{{ $node->latin_name }}</i>@endif
    <span class="badge bg-success rounded-pill">{{ $counts[$node->id] ?? 0 }}</span>
    @can('edit')<a href="/taxa/create?parent_id={{ $node->id }}" class="small text-decoration-none ms-1" title="Додати дочірній"><i class="bi bi-plus-circle"></i></a>@endcan
    @if($node->children->count())
        <ul>@foreach($node->children as $child) @include('taxa.node', ['node' => $child]) @endforeach</ul>
    @endif
</li>
