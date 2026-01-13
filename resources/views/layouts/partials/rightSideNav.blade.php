<div class="flex items-center gap-3">

  @guest
  <div class="hidden md:flex items-center gap-4">
    <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-700 hover:text-indigo-600 transition">Log in</a>
    <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-6 py-2.5 rounded-full text-sm font-bold hover:bg-indigo-700 shadow-lg shadow-indigo-100 transition">Get Started</a>
  </div>
  @endguest

  @auth
  {{-- display user avatar  and name --}}
  <a href="{{route('DisplayMyProfile')}}">
    <div class="hidden md:flex items-center gap-2">
      <img src="{{ asset('storage/' . Auth::user()->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name)) }}" class="h-10 w-10 rounded-full border border-gray-100 object-cover" alt="Avatar">
      <div class="hidden md:block">
        <p class="text-gray-600 text-sm font-semibold leading-6">
          {{ Auth::user()->name }}
        </p>
      </div>
    </div>
  </a>
  {{-- Notification Bell --}}
  <button class="md:hidden p-2.5 rounded-xl bg-gray-50 text-gray-500 hover:text-indigo-600 transition-colors">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
    </svg>
  </button>
  {{-- Notification Dropdown --}}
  <div class="relative" x-data="{ open: false }">
    <button @click="open = !open; markAsRead()" class="p-2.5 rounded-xl bg-gray-50 text-gray-500 hover:bg-indigo-50 hover:text-indigo-600 transition-all duration-200 relative group">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
      </svg>
      @if(auth()->user()->unreadNotifications->count() > 0)
      <span id="notification-badge" class="absolute top-2 right-2.5 block h-2.5 w-2.5 rounded-full bg-red-500 ring-2 ring-white"></span>
      @endif
    </button>

    <div x-show="open" @click.away="open = false" x-transition class="absolute -right-[33px] mt-4 w-80 bg-white rounded-2xl shadow-2xl border border-gray-100 z-50 overflow-hidden ring-1 ring-black ring-opacity-5">
      <div class="p-4 border-b border-gray-50 flex justify-between items-center bg-gray-50/50">
        <h3 class="font-bold text-gray-900 text-sm">Notifications</h3>
        <span class="text-[10px] bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full font-bold">New</span>
      </div>
      <div class="max-h-96 overflow-y-auto">
        @forelse(auth()->user()->notifications->take(10) as $notification)
        @php
        $userName = $notification->data['user_name'] ?? 'Someone';
        $message = $notification->data['message'] ?? 'interacted with your post';
        $initial = strtoupper(substr($userName, 0, 1));
        $avatar = $notification->data['user_avatar'] ?? asset('images/default-avatar.png');
        @endphp
        <div class="p-4 border-b border-gray-50 hover:bg-indigo-50/30 transition flex gap-3 {{ $notification->read_at ? 'opacity-50' : '' }}">
          <div class="h-10 w-10 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-500 flex items-center justify-center shrink-0 text-white text-xs font-bold shadow-sm">
            <img src="{{asset('storage/' . $avatar)}}" alt="Avatar" class="h-10 w-10 rounded-full object-cover">
          </div>
          <div class="flex-1">
            <p class="text-xs text-gray-800 leading-snug">
              <span class="font-bold text-gray-900">
                {{ $userName }}</span>
              {{ $message }}
            </p>
            <span class="text-[10px] text-gray-400 mt-1 flex items-center gap-1 font-medium">
              <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
              {{ $notification->created_at->diffForHumans() }}
            </span>
          </div>
        </div>
        @empty
        <div class="p-10 text-center text-gray-400 text-sm italic">No notifications yet</div>
        @endforelse
      </div>
    </div>
  </div>
  {{-- LOGOUT Button --}}
  <form method="POST" action="{{ route('logout') }}" class="hidden md:block">
    @csrf
    <button type="submit" class="p-2.5 rounded-xl bg-red-50 text-red-600 hover:bg-red-600 hover:text-white transition-all duration-200 group" title="Logout">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
      </svg>
    </button>
  </form>

  <button id="menu-btn" class="lg:hidden p-2.5 rounded-xl bg-gray-50 text-gray-600 hover:bg-indigo-50 transition-colors">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
    </svg>
  </button>
  @endauth

</div>