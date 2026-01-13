  <div class="hidden lg:flex items-center space-x-6">
        <a href="{{route('home')}}" class="text-sm font-semibold {{ request()->routeIs('home') ? 'text-indigo-600' : 'text-gray-600 hover:text-indigo-600' }} transition">Home</a>
        <a href="{{route('posts.index')}}" class="text-sm font-semibold {{ request()->routeIs('posts.index') ? 'text-indigo-600' : 'text-gray-600 hover:text-indigo-600' }} transition">Posts</a>
        @auth
        <a href="{{route('DisplayMyProfile')}}" class="text-sm font-semibold {{ request()->routeIs('DisplayMyProfile') ? 'text-indigo-600' : 'text-gray-600 hover:text-indigo-600' }} transition">Profile</a>
        <a href="{{route('posts.saved')}}" class="text-sm font-semibold {{ request()->routeIs('posts.saved') ? 'text-indigo-600' : 'text-gray-600 hover:text-indigo-600' }} transition">Saved Posts</a>
        @endauth
      </div>