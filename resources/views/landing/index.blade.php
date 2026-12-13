<x-layouts.app title="Kuajar">
    <header class="border-b border-base-200 bg-base-100 sticky top-0 z-50">
        <div class="navbar max-w-6xl mx-auto px-4">
            <div class="navbar-start">
                <a href="#" class="text-xl font-bold tracking-tight flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-primary inline-block"></span>
                    ClassSpace
                </a>
            </div>

            <!-- Desktop Auth Buttons -->
            <div class="navbar-end hidden sm:flex gap-2">
                <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Sign in</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Sign up</a>
            </div>

            <!-- Mobile Dropdown -->
            <div class="navbar-end sm:hidden">
                <div class="dropdown dropdown-end">
                    <div tabindex="0" role="button" class="btn btn-ghost btn-square btn-sm" aria-label="Menu">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </div>
                    <ul tabindex="0"
                        class="menu menu-sm dropdown-content mt-3 z-1 p-2 shadow bg-base-100 border border-base-200 rounded-box w-40 gap-1">
                        <li><a href="{{ route('login') }}">Sign in</a></li>
                        <li><a href="{{ route('register') }}" class="bg-primary text-primary-content font-medium">Sign up</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Hero Section -->
        <main class="flex-1 flex items-center">
            <section class="max-w-3xl mx-auto px-4 py-20 text-center">
                <h1 class="text-4xl sm:text-5xl font-bold tracking-tight mb-4">
                    Simple classroom management for teachers and students.
                </h1>
                <p class="text-base-content/70 text-lg max-w-xl mx-auto mb-8">
                    Organize classes, share materials, track attendance, and manage assignments in one clean workspace.
                </p>
                <div class="flex flex-wrap justify-center gap-3">
                    <a href="{{ route('register') }}" class="btn btn-primary px-6">Get Started</a>
                    <a href="{{ route('login') }}" class="btn btn-outline px-6">Sign in</a>
                </div>

                <!-- Minimal Feature Highlights -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mt-16 text-left">
                    <div class="p-5 rounded-box border border-base-200 bg-base-100">
                        <h2 class="font-semibold mb-1">Organized Classes</h2>
                        <p class="text-sm text-base-content/70">Create class rooms and invite students with a single
                            code.</p>
                    </div>
                    <div class="p-5 rounded-box border border-base-200 bg-base-100">
                        <h2 class="font-semibold mb-1">Assignments & Tasks</h2>
                        <p class="text-sm text-base-content/70">Post lessons, collect submissions, and keep deadlines
                            clear.</p>
                    </div>
                    <div class="p-5 rounded-box border border-base-200 bg-base-100">
                        <h2 class="font-semibold mb-1">Progress Tracking</h2>
                        <p class="text-sm text-base-content/70">Monitor attendance and student scores without
                            spreadsheets.</p>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="border-t border-base-200 py-6 text-center text-sm text-base-content/60">
            &copy; 2026 ClassSpace. Built for learning.
        </footer>
</x-layouts.app>