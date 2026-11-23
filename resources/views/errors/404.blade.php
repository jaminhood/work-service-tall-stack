<x-layouts::frontend :title="__('Page Not Found')">
    <div class="text-center px-6 max-w-md mx-auto">
        <!-- Visual Accent -->
        <div class="inline-flex p-4 bg-indigo-50 text-indigo-600 rounded-full mb-6">
            <svg xmlns="http://w3.org" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                class="w-12 h-12">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
            </svg>
        </div>

        <!-- Error Text -->
        <h1 class="text-8xl font-black text-indigo-600 mb-2 tracking-tight">404</h1>
        <h2 class="text-2xl font-bold text-slate-800 mb-4">Oops! Page not found</h2>
        <p class="text-slate-500 mb-8 leading-relaxed">
            The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.
        </p>

        <!-- Action Button -->
        <a href="{{ url('/') }}"
            class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-3 rounded-xl transition duration-200 shadow-md shadow-indigo-100">
            Return to Homepage
        </a>
    </div>
</x-layouts::frontend>
