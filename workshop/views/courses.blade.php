@extends('layout')

@section('title', 'Courses')

@section('content')
  <section class="page-banner">
    <h2>All Courses</h2>
    <p>Browse every course. Search by name or filter by level.</p>
  </section>

  <div class="page-layout">
    <main>
      <section class="section">

        <form class="filter" method="get" action="courses.php">
          <label for="q">Search</label>
          <input type="search" id="q" name="q" value="{{ $search }}" placeholder="e.g. CSS">

          <label for="level">Level</label>
          <select name="level" id="level">
            <option value="">All levels</option>
            @foreach ($levelNames as $name)
              <option value="{{ $name }}" @if ($level === $name) selected @endif>{{ $name }}</option>
            @endforeach
          </select>

          <button class="btn btn-dark" type="submit">Search</button>
          @if ($search !== '' || $level !== '')
            <a href="courses.php">Reset</a>
          @endif
          <span class="filter-count">Showing {{ count($courses) }} of {{ $totalRecords }} courses</span>
        </form>

        <div class="course-list">
          @forelse ($courses as $course)
            @include('partials.course-card', ['course' => $course])
          @empty
            <p class="empty">No courses match your search.</p>
          @endforelse
        </div>

        @include('partials.pagination')

      </section>
    </main>

    <aside class="sidebar">
      <section class="widget">
        <h2>Time to complete</h2>
        <ul class="time-list">
          @forelse ($courses as $course)
            <li>
              <a href="#course-{{ $course['course_id'] }}">{{ $course['title'] }}</a>
              <span>{{ formatDuration($course['length_weeks']) }}</span>
            </li>
          @empty
            <li>No courses to add up.</li>
          @endforelse
        </ul>
        @if (count($courses) > 0)
          <p class="total">Total: {{ formatDuration($matchingWeeks) }}</p>
          @if ($totalPages > 1)
            <p class="note">The total covers all {{ $totalRecords }} matching courses, not only this page.</p>
          @endif
          @if ($totalRecords !== $totalCourses)
            <p class="note">All courses together: {{ formatDuration($allWeeks) }}.</p>
          @endif
        @endif
      </section>
    </aside>
  </div>
@endsection
