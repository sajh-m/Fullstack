<article class="course-card" id="course-{{ $course['course_id'] }}">
  <img src="{{ courseImage($course) }}" alt="{{ $course['alt_text'] }}">
  <div class="course-info">
    <span class="tag">{{ $course['level_name'] }}</span>
    <h3>{{ $course['title'] }}</h3>
    <p class="course-desc">{{ $course['description'] }}</p>
    <p class="course-meta">{{ formatDuration($course['length_weeks']) }} &middot; {{ $course['modules'] }} modules</p>
    <a class="btn btn-dark" href="{{ $course['link'] }}" target="_blank" rel="noopener">Start learning &rarr;</a>
    <div class="card-actions">
      <a href="edit.php?id={{ $course['course_id'] }}">Edit</a>
      <a class="danger" href="delete.php?id={{ $course['course_id'] }}">Delete</a>
    </div>
  </div>
</article>
