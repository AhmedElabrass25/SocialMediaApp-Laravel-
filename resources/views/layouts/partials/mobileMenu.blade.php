<div id="mobile-menu" class="hidden lg:hidden border-t border-gray-100 bg-white px-4 py-6 space-y-4 shadow-xl">
    <div class="md:hidden pb-4">
        <form action="{{route('search')}}" method="GET" class="relative">
            <input type="text" name="query" class="w-full pl-10 pr-4 py-3 bg-gray-100 border-none rounded-xl text-sm" placeholder="Search...">
            <svg class="absolute left-3 top-3.5 h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </form>
    </div>
    <a href="{{route('home')}}" class="block text-lg font-bold text-gray-900 px-4 py-2 hover:bg-indigo-50 rounded-xl transition">Home</a>
    <a href="{{route('posts.index')}}" class="block text-lg font-bold text-gray-900 px-4 py-2 hover:bg-indigo-50 rounded-xl transition">Posts</a>
    @auth
      <a href="{{route('DisplayMyProfile')}}" class="block text-lg font-bold text-gray-900 px-4 py-2 hover:bg-indigo-50 rounded-xl transition">My Profile</a>
      <a href="{{route('posts.saved')}}" class="block text-lg font-bold text-gray-900 px-4 py-2 hover:bg-indigo-50 rounded-xl transition">Saved Posts</a>
      <div class="pt-4 border-t border-gray-100">
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="w-full text-center bg-red-50 text-red-600 font-bold py-3 rounded-xl hover:bg-red-600 hover:text-white transition">Logout</button>
        </form>
      </div>
    @endauth
  </div>