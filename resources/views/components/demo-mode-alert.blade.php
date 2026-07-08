@if(session('demo_mode'))
    <div class="fixed top-16 right-6 z-40 max-w-md">
        <div class="rounded-lg border border-amber-400/30 bg-amber-50 p-4 shadow-lg">
            <div class="flex gap-3">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-amber-900">Demo Mode</h3>
                    <p class="mt-1 text-xs text-amber-800">You can view all features, but changes are disabled. No data will be saved.</p>
                </div>
            </div>
        </div>
    </div>
@endif

@if(session('demo_warning'))
    <div class="fixed top-16 right-6 z-40 max-w-md">
        <div class="rounded-lg border border-red-400/30 bg-red-50 p-4 shadow-lg animate-pulse">
            <div class="flex gap-3">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M13.477 14.89A6 6 0 0112 15H8a6 6 0 01-1.477-11.89C6.518 2.940 8.18 2 10 2s3.482.94 4.477 3.11zM8 4a.5.5 0 100 1 .5.5 0 000-1zm4 0a.5.5 0 100 1 .5.5 0 000-1zM9 9a1 1 0 11-2 0 1 1 0 012 0z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-red-900">Changes Blocked</h3>
                    <p class="mt-1 text-xs text-red-800">{{ session('demo_warning') }}</p>
                </div>
            </div>
        </div>
    </div>
@endif
