@extends('layout')

@section('title', 'Home')

@section('content')
  <section class="hero" id="home">
    <div class="hero-text">
      <h2>Learn <span class="hl">smarter</span>, not harder.</h2>
      <p>Courses, video lessons and study resources designed to help every student succeed. Pick a course and start today.</p>
      <a class="btn" href="courses.php">Browse Courses</a>
      <a class="btn btn-outline" href="videos.php">Watch &amp; Learn</a>
    </div>
    <figure class="hero-figure">
      <img src="images/hero.svg" alt="An open book illustration with the slogan learn, build, grow">
      <figcaption>Learning begins with curiosity: open a book, open your mind.</figcaption>
    </figure>
  </section>

  <div class="page-layout">
    <main>

      <section id="courses" class="section">
        <div class="section-head">
          <h2>Featured Courses</h2>
          <a class="btn btn-dark" href="courses.php">Courses &rarr;</a>
        </div>
        <p>Scroll or swipe sideways. Click a course to see everything about it.</p>

        <div class="slider-track" tabindex="0" aria-label="Course slider">
          @forelse ($courses as $course)
            @include('partials.course-slide', ['course' => $course])
          @empty
            <p class="empty">No courses have been added yet.</p>
          @endforelse
        </div>
      </section>

      <section id="video-resources" class="section">
        <div class="section-head">
          <h2>Video Resources</h2>
          <a class="btn btn-dark" href="videos.php">Video Resources &rarr;</a>
        </div>
        <p>Scroll or swipe sideways. Click a video to watch it on YouTube.</p>

        <div class="slider-track" tabindex="0" aria-label="Video slider">
          @forelse ($videos as $video)
            @include('partials.video-card', ['video' => $video])
          @empty
            <p class="empty">No videos have been added yet.</p>
          @endforelse
        </div>
      </section>

    </main>

    <aside class="sidebar">
      <section class="widget">
        <h2>Announcements</h2>
        @forelse ($announcements as $note)
          <article>
            <h3>{{ $note['title'] }}</h3>
            <p>{{ $note['message'] }}</p>
          </article>
        @empty
          <p>No announcements right now.</p>
        @endforelse
      </section>

      <section class="widget">
        <h2>Quick Links</h2>
        <ul>
          <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs</a></li>
          <li><a href="https://www.w3schools.com/" target="_blank" rel="noopener">W3Schools</a></li>
          <li><a href="https://validator.w3.org/" target="_blank" rel="noopener">HTML Validator</a></li>
        </ul>
      </section>
    </aside>
  </div>

  <section class="finale" id="thanks">
    <div class="finale-head">
      <h2>Thank you for visiting</h2>
      <p>We are glad you stopped by TechPool. Here is a short thank-you, and a look at what we are building next.</p>
    </div>

    <div class="finale-grid">
      <article class="finale-card">
        <h3>A thank-you from TechPool</h3>
        <figure>
          <video controls preload="metadata" poster="images/poster-thank-you-techpool.jpg" width="960" height="540">
            <source src="media/thank-you-techpool.mp4" type="video/mp4">
            Your browser does not support the video element.
          </video>
          <figcaption>A 10-second thank-you with a jingle. Keep learning, keep building.</figcaption>
        </figure>
      </article>

      <article class="finale-card">
        <span class="status">In progress</span>
        <h3>Ongoing project: TechPool AI Podcast</h3>

        <p class="audio-label">Audio only version</p>
        <audio controls preload="metadata">
          <source src="media/techpool-podcast.mp3" type="audio/mpeg">
          Your browser does not support the audio element.
        </audio>
        <figure>
          <figcaption>Episode 1: Three habits for learning web development.</figcaption>
        </figure>
        <ul class="roadmap">
          <li>Episode 1: Trial</li>
          <li>Episode 1: Full audio in progress</li>
          <li>Next: Full episode with video</li>
        </ul>
      </article>
    </div>
  </section>
@endsection
