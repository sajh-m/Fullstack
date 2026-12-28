@extends('layout')

@section('title', 'Login')

@section('content')
  <section class="page-banner">
    <h2>Login</h2>
    <p>Log in to add, edit and delete courses.</p>
  </section>

  <div class="page-layout auth-page">
    <main>
      <section class="section">

        @if ($registered)
          <p class="notice ok" role="status">Account created. You can log in now.</p>
        @endif

        @if ($error !== '')
          <p class="error" role="alert">{{ $error }}</p>
        @endif

        <form class="crud-form" method="post">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" placeholder="Username" autocomplete="username" value="{{ $typedUsername }}">

          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Password" autocomplete="current-password">

          <div class="form-actions">
            <button class="btn btn-dark" type="submit">Login</button>
          </div>
        </form>

        <p class="auth-switch">No account yet? <a href="register.php">Register</a></p>

      </section>
    </main>
  </div>
@endsection
