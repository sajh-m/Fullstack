<a class="slide" href="courses.php?focus={{ $course['course_id'] }}">
  <img src="{{ courseImage($course) }}" alt="{{ $course['alt_text'] }}">
  <div class="slide-body">
    <span class="tag">{{ $course['level_name'] }}</span>
    <h3>{{ $course['title'] }}</h3>
    <span class="slide-cta">View course &rarr;</span>
  </div>
</a>
