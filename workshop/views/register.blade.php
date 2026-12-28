@extends('layout')

@section('title', 'Register')

@section('content')
  <section class="page-banner">
    <h2>Register</h2>
    <p>Create an account to add and manage courses.</p>
  </section>

  <div class="page-layout auth-page">
    <main>
      <section class="section">

        @if ($error !== '')
          <p class="error" role="alert">{{ $error }}</p>
        @endif

        <form class="crud-form" method="post">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" placeholder="Username" autocomplete="username" value="{{ $typedUsername }}">

          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Password" autocomplete="new-password">

          <div class="form-actions">
            <button class="btn btn-dark" type="submit">Register</button>
          </div>
        </form>

        <p class="auth-switch">Already have an account? <a href="login.php">Login</a></p>

      </section>
    </main>
  </div>
@endsection
