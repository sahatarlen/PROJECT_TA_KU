<!DOCTYPE html>
<html lang="en">
<head>
  @include('Struktur.head')
</head>
<body>
  <main class="main">
    @yield('content')
  </main>

  <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>
