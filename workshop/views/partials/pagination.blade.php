@if ($totalPages > 1)
  <nav class="pagination" aria-label="Course pages">
    @if ($pageNumber > 1)
      <a href="{{ pageUrl($pageNumber - 1, $search, $level) }}" rel="prev">&lsaquo; Prev</a>
    @endif
    @for ($i = 1; $i <= $totalPages; $i++)
      @if ($i === $pageNumber)
        <span class="current" aria-current="page">{{ $i }}</span>
      @else
        <a href="{{ pageUrl($i, $search, $level) }}">{{ $i }}</a>
      @endif
    @endfor
    @if ($pageNumber < $totalPages)
      <a href="{{ pageUrl($pageNumber + 1, $search, $level) }}" rel="next">Next &rsaquo;</a>
    @endif
    <span class="page-info">Page {{ $pageNumber }} of {{ $totalPages }}</span>
  </nav>
@endif
