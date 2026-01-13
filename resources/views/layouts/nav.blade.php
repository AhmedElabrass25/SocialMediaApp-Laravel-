<nav class="bg-white/80 backdrop-blur-md shadow-sm sticky top-0 z-50 border-b border-gray-100">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center h-20 gap-4">

      @include('layouts.partials.logo')

      @include('layouts.partials.search')

      @include('layouts.partials.menu')
      {{-- Right Side Nav (Name&Avatar and Notifications and Logout Button) --}}
      @include('layouts.partials.rightSideNav')

    </div>
  </div>
  {{-- Mobile Menu --}}
  @include('layouts.partials.mobileMenu')
</nav>

<script>
  // Mobile Menu Toggle
  const btn = document.getElementById('menu-btn');
  const menu = document.getElementById('mobile-menu');
  if (btn) {
    btn.addEventListener('click', () => {
      menu.classList.toggle('hidden');
    });
  }
</script>