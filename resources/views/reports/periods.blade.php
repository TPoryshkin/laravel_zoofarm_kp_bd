<div class="btn-group mb-3">
    @foreach($periods as $d => $label)
        <a href="?days={{ $d }}{{ isset($roomId) && $roomId ? '&room_id='.$roomId : '' }}" class="btn btn-outline-primary {{ $days == $d ? 'active' : '' }}">{{ ucfirst($label) }}</a>
    @endforeach
    <button onclick="window.print()" class="btn btn-outline-secondary"><i class="bi bi-printer"></i> Друк</button>
</div>
