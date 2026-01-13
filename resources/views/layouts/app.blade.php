<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>@yield('title', 'My Laravel App')</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

  <!-- Scripts -->
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
  <div class="">
    @include('layouts.nav')
    <!-- Page Content -->
    <main class="max-w-7xl mx-auto px-4">
      @yield("content")
    </main>
    @include('layouts.footer')
  </div>
  <script>
    function markAsRead() {
      // 1. إخفاء الدائرة الحمراء (العداد) فوراً من الواجهة
      const badge = document.getElementById('notification-badge');
      if (badge) {
        badge.remove();
      }

      // 2. إرسال طلب للخلفية لتحديث قاعدة البيانات
      fetch('{{ route("notifications.markAsRead") }}', {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'Accept': 'application/json',
          },
          body: JSON.stringify({})
        })
        .then(response => response.json())
        .then(data => {
          console.log('Notifications marked as read');
        })
        .catch(error => console.error('Error:', error));
    }
  </script>
</body>

</html>