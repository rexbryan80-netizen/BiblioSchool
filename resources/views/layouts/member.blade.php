
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>BiblioSchool | Member Portal</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-slate-100 text-slate-800">

@php
    $user = auth()->user();
@endphp

<div x-data="{ sidebarOpen: false }" class="min-h-screen">

    <!-- Mobile overlay -->
    <div x-show="sidebarOpen"
         @click="sidebarOpen = false"
         class="fixed inset-0 bg-slate-950/50 z-40 lg:hidden"
         style="display:none"></div>

    <!-- Sidebar -->
    <aside
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-50 w-72 bg-slate-950 text-white flex flex-col transition-transform duration-300 lg:translate-x-0">

        <div class="h-20 flex items-center gap-3 px-7 border-b border-white/10">
            <div class="w-11 h-11 rounded-xl bg-blue-600 flex items-center justify-center text-2xl font-black">
                B
            </div>
            <div>
                <h1 class="font-extrabold text-xl">BiblioSchool</h1>
                <p class="text-xs text-slate-400">Your Digital Library</p>
            </div>
        </div>

        <div class="px-5 py-7">
            <p class="text-xs font-bold tracking-widest text-slate-500 uppercase mb-4">
                Member Portal
            </p>

            <nav class="space-y-2">
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl bg-blue-600 text-white font-semibold">
                    <span>▦</span> Dashboard
                </a>

                <a href="{{ route('books.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white transition">
                    <span>▤</span> Book Catalogue
                </a>

                <a href="{{ route('borrowings.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white transition">
                    <span>▣</span> My Borrowings
                </a>

                <a href="{{ route('profile.edit') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white transition">
                    <span>♙</span> My Profile
                </a>
            </nav>
        </div>

        <div class="mt-auto p-5 border-t border-white/10">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center font-bold">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="font-bold text-sm truncate">{{ $user->name }}</p>
                    <p class="text-xs text-slate-400">Library Member</p>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full text-left px-4 py-3 rounded-xl text-red-300 hover:bg-red-500/10 transition">
                    ↪ Sign out
                </button>
            </form>
        </div>
    </aside>

    <!-- Main area -->
    <div class="lg:ml-72 min-h-screen">

        <!-- Top bar -->
        <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-5 md:px-8 sticky top-0 z-30">

            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = true"
                        class="lg:hidden text-2xl text-slate-600">
                    ☰
                </button>

                <div>
                    <h2 class="font-extrabold text-lg text-slate-900">Member Dashboard</h2>
                    <p class="text-xs text-slate-500">Your personal learning space</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="hidden sm:block text-right">
                    <p class="text-sm font-bold">{{ $user->name }}</p>
                    <p class="text-xs text-slate-500">Member account</p>
                </div>

                <div class="w-11 h-11 rounded-full bg-blue-100 text-blue-800 flex items-center justify-center font-extrabold">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            </div>
        </header>

        <main class="p-5 md:p-8 max-w-7xl mx-auto">
            @yield('content')
        </main>

        <footer class="px-5 md:px-8 py-6 border-t border-slate-200 text-center text-xs text-slate-500">
            © {{ date('Y') }} BiblioSchool. Your gateway to knowledge.
        </footer>

    </div>
</div>

</body>
</html>
