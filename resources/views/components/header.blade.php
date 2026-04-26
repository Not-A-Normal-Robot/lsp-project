<header>
    <x-navbar />
    @if (session('status'))
    <div class="bg-green-100 text-green-900 border-y p-2 flex flex-row gap-2">
        <svg class="w-5 h-5 text-green-600 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <span class="grow">{{ session('status') }}</span>
    </div>
    @endif
</header>