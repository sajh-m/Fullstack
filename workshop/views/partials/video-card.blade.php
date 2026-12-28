<a class="video-card" href="https://www.youtube.com/watch?v={{ $video['youtube_id'] }}" target="_blank" rel="noopener">
  <span class="thumb">
    <img src="https://img.youtube.com/vi/{{ $video['youtube_id'] }}/hqdefault.jpg" alt="" loading="lazy">
    <span class="play" aria-hidden="true"></span>
    <span class="duration">{{ formatMinutes($video['length_minutes']) }}</span>
  </span>
  <span class="video-body">
    <span class="tag">{{ $video['course_title'] }}</span>
    <h3>{{ $video['title'] }}</h3>
    <span class="video-meta">{{ $video['channel_name'] }} &middot; <strong>Watch on YouTube &nearr;</strong></span>
  </span>
</a>
