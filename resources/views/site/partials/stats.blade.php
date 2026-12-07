@foreach (stats($group) as $stat)
  <div class="stat"><b>{{ $stat->value }}</b><span>{{ $stat->label }}</span></div>
@endforeach
