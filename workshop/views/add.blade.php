@extends('layout')

@section('title', 'Add course')

@section('content')
  <section class="page-banner">
    <h2>Add a course</h2>
    <p>Fill in the details below. Fields and the image are checked on the server before saving.</p>
  </section>

  <div class="page-layout form-page">
    <main>
      <section class="section">
        @include('partials.course-form')
      </section>
    </main>
  </div>
@endsection
