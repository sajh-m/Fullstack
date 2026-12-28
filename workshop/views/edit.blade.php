@extends('layout')

@section('title', 'Edit course')

@section('content')
  <section class="page-banner">
    <h2>Edit course</h2>
    <p>Change the details and save. Leave the image empty to keep the current one.</p>
  </section>

  <div class="page-layout form-page">
    <main>
      <section class="section">
        @include('partials.course-form')
      </section>
    </main>
  </div>
@endsection
