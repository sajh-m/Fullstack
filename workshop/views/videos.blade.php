@extends('layout')

@section('title', 'Video Resources')

@section('content')
  <section class="page-banner">
    <h2>Video Resources</h2>
    <p>Every video linked to our courses. Search, or filter by course and channel. Videos open on YouTube.</p>
  </section>

  <div class="page-layout full">
    <main>
      <section class="section">

        <form class="filter" method="get" action="videos.php">
          <label for="q">Search</label>
          <input type="search" id="q" name="q" value="{{ $search }}" placeholder="e.g. flexbox">

          <label for="course">Course</label>
          <select id="course" name="course">
            <option value="">All courses</option>
            @foreach ($videoCourses as $c)
              <option value="{{ $c['course_id'] }}" @if ($course === (int) $c['course_id']) selected @endif>{{ $c['title'] }}</option>
            @endforeach
          </select>

          <button class="btn btn-dark" type="submit">Apply</button>
          @if ($filtered)
            <a href="videos.php">Clear</a>
          @endif
          <span class="filter-count">Showing {{ count($videos) }} of {{ $totalVideos }} videos</span>
        </form>

        <div class="video-list">
          @forelse ($videos as $video)
            @include('partials.video-card', ['video' => $video])
          @empty
            <p class="empty">No videos match your search.</p>
          @endforelse
        </div>

      </section>
    </main>
  </div>
@endsection
