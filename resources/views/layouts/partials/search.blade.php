<div class="hidden md:flex flex-1 max-w-md mx-4">
        <form action="{{route('search')}}" method="GET" class="w-full relative group">
          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400 group-focus-within:text-indigo-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
          </div>
          <input type="text" name="query" required
          value="{{ request('query') }}"
                 class="block w-full pl-10 pr-3 py-2.5 bg-gray-100 border-transparent rounded-2xl leading-5 placeholder-gray-500 focus:outline-none focus:bg-white focus:ring-2 focus:ring-indigo-600 focus:border-transparent transition-all duration-300 sm:text-sm" 
                 placeholder="Search for people or posts...">
        </form>
</div>