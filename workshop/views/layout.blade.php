<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="TechPool - a student learning resource platform with courses and video resources.">
  <link rel="icon" type="image/svg+xml" href="images/favicon.svg">
  <title>@yield('title') | TechPool</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  @include('partials.header')

  @yield('content')

  @include('partials.footer')

</body>
</html>
