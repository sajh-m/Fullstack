@extends('layout')

@section('title', 'Delete course')

@section('content')
  <section class="page-banner">
    <h2>Delete course</h2>
    <p>This cannot be undone.</p>
  </section>

  <div class="page-layout form-page">
    <main>
      <section class="section">
        @if ($error !== '')
          <p class="error" role="alert">{{ $error }}</p>
        @endif

        <p>Are you sure you want to delete <strong>{{ $course['title'] }}</strong>?</p>

        <form class="crud-form" method="post">
          <div class="form-actions">
            <button class="btn btn-danger" type="submit">Yes, delete</button>
            <a href="courses.php">Cancel</a>
          </div>
        </form>
      </section>
    </main>
  </div>
@endsection
