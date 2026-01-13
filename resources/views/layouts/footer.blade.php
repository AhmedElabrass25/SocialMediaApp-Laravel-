<footer class="bg-gray-900 text-gray-300">
    <div class="max-w-7xl mx-auto px-6 py-16 grid grid-cols-1 md:grid-cols-4 gap-12">
        
        <div class="col-span-1 md:col-span-1">
            <a href="{{route('home')}}" class="text-2xl font-black tracking-tighter text-white flex items-center gap-2 mb-6">
                <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                   <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                SocialMedia
            </a>
            <p class="text-sm leading-6 text-gray-400">
                A modern space for meaningful conversations and discovering what's happening in your world.
            </p>
            <div class="flex space-x-5 mt-6">
                <a href="#" class="text-gray-500 hover:text-white transition"><i class="fab fa-facebook text-xl"></i></a>
                <a href="#" class="text-gray-500 hover:text-white transition"><i class="fab fa-twitter text-xl"></i></a>
                <a href="#" class="text-gray-500 hover:text-white transition"><i class="fab fa-instagram text-xl"></i></a>
            </div>
        </div>

        <div>
            <h3 class="text-sm font-bold uppercase tracking-wider text-white mb-6">Platform</h3>
            <ul class="space-y-4 text-sm">
                <li><a href="{{route('home')}}" class="hover:text-indigo-400 transition">Home</a></li>
                <li><a href="{{route('posts.index')}}" class="hover:text-indigo-400 transition">Explore Posts</a></li>
                <li><a href="#" class="hover:text-indigo-400 transition">Community</a></li>
                <li><a href="#" class="hover:text-indigo-400 transition">Trending</a></li>
            </ul>
        </div>

        <div>
            <h3 class="text-sm font-bold uppercase tracking-wider text-white mb-6">Support</h3>
            <ul class="space-y-4 text-sm">
                <li><a href="#" class="hover:text-indigo-400 transition">Help Center</a></li>
                <li><a href="#" class="hover:text-indigo-400 transition">Privacy Policy</a></li>
                <li><a href="#" class="hover:text-indigo-400 transition">Terms of Service</a></li>
                <li><a href="#" class="hover:text-indigo-400 transition">Contact Us</a></li>
            </ul>
        </div>

        <div>
            <h3 class="text-sm font-bold uppercase tracking-wider text-white mb-6">Stay Updated</h3>
            <p class="text-sm text-gray-400 mb-4">Subscribe to get the latest updates.</p>
            <form class="flex flex-col space-y-2">
                <input type="email" placeholder="Enter your email" class="bg-gray-800 border-none rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-600 transition">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 rounded-xl text-sm transition">
                    Subscribe
                </button>
            </form>
        </div>
    </div>

    <div class="border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-6 py-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-xs text-gray-500 text-center">
                © 2026 SocialMedia. Built with ❤️ for everyone.
            </p>
            <div class="flex items-center gap-6">
                <span class="flex items-center gap-1 text-[10px] font-bold text-gray-600 uppercase">
                    <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                    System Status: Normal
                </span>
            </div>
        </div>
    </div>
</footer>