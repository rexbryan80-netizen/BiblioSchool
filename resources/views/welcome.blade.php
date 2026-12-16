<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BiblioSchool — Your School Library</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-12px); }
        }
        .float { animation: float 4s ease-in-out infinite; }
        .float-delay { animation: float 4s ease-in-out infinite; animation-delay: 1s; }
        .float-delay-2 { animation: float 4s ease-in-out infinite; animation-delay: 2s; }
    </style>
</head>
<body class="bg-gradient-to-br from-indigo-50 via-white to-purple-50 min-h-screen">

    {{-- NAVBAR --}}
    <nav class="bg-white/80 backdrop-blur border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="{{ route('welcome') }}" class="text-xl font-bold text-indigo-700 flex items-center gap-2">
                <span class="text-2xl">📚</span> BiblioSchool
            </a>
            <div class="flex items-center gap-3 text-sm">
                <a href="{{ route('books.index') }}" class="text-gray-700 hover:text-indigo-700">Browse Books</a>
                <a href="{{ route('login') }}"
                   class="text-gray-700 hover:text-indigo-700 px-3 py-1.5">Login</a>
                <a href="{{ route('register') }}"
                   class="bg-indigo-600 text-white px-4 py-1.5 rounded-lg hover:bg-indigo-700 font-semibold">
                    Register
                </a>
            </div>
        </div>
    </nav>

    {{-- HERO --}}
    <section class="max-w-6xl mx-auto px-4 py-16 md:py-24 grid md:grid-cols-2 gap-10 items-center">
        <div>
            <span class="inline-block bg-indigo-100 text-indigo-700 text-xs font-semibold px-3 py-1 rounded-full mb-4">
                📖 Your school library, online
            </span>
            <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 leading-tight">
                Discover, borrow, and
                <span class="text-indigo-600">review books</span>
                with ease.
            </h1>
            <p class="mt-5 text-lg text-gray-600">
                BiblioSchool lets students browse the entire library catalogue, borrow
                books in a click, and share reviews — while librarians manage the
                collection effortlessly.
            </p>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('register') }}"
                   class="bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-indigo-700 shadow-lg shadow-indigo-200">
                    Get started — it's free
                </a>
                <a href="{{ route('books.index') }}"
                   class="bg-white text-indigo-700 border border-indigo-200 px-6 py-3 rounded-lg font-semibold hover:bg-indigo-50">
                    Browse the catalogue
                </a>
            </div>

            <p class="mt-6 text-sm text-gray-500">
                Already a member?
                <a href="{{ route('login') }}" class="text-indigo-600 font-semibold hover:underline">Sign in here →</a>
            </p>
        </div>

        {{-- Illustration: floating book cards --}}
        <div class="relative h-80 md:h-96">
            <div class="float absolute top-4 left-6 bg-white rounded-xl shadow-xl p-4 w-44 rotate-[-6deg]">
                <div class="h-24 bg-gradient-to-br from-indigo-400 to-purple-500 rounded-lg flex items-center justify-center text-4xl">📗</div>
                <p class="mt-2 font-semibold text-sm text-gray-800">The Great Gatsby</p>
                <p class="text-xs text-gray-500">F. Scott Fitzgerald</p>
                <p class="text-yellow-500 text-xs mt-1">★★★★★</p>
            </div>

            <div class="float-delay absolute top-20 right-4 bg-white rounded-xl shadow-xl p-4 w-44 rotate-[8deg]">
                <div class="h-24 bg-gradient-to-br from-pink-400 to-red-500 rounded-lg flex items-center justify-center text-4xl">📕</div>
                <p class="mt-2 font-semibold text-sm text-gray-800">To Kill a Mockingbird</p>
                <p class="text-xs text-gray-500">Harper Lee</p>
                <p class="text-yellow-500 text-xs mt-1">★★★★☆</p>
            </div>

            <div class="float-delay-2 absolute bottom-2 left-1/2 -translate-x-1/2 bg-white rounded-xl shadow-xl p-4 w-44 rotate-[-3deg]">
                <div class="h-24 bg-gradient-to-br from-emerald-400 to-teal-500 rounded-lg flex items-center justify-center text-4xl">📘</div>
                <p class="mt-2 font-semibold text-sm text-gray-800">1984</p>
                <p class="text-xs text-gray-500">George Orwell</p>
                <p class="text-yellow-500 text-xs mt-1">★★★★★</p>
            </div>
        </div>
    </section>

    {{-- FEATURES --}}
    <section class="bg-white border-y border-gray-100 py-16">
        <div class="max-w-6xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-gray-900">Everything a school library needs</h2>
            <p class="text-center text-gray-500 mt-2">Simple tools for students and librarians alike.</p>

            <div class="grid md:grid-cols-3 gap-6 mt-10">
                <div class="bg-indigo-50 rounded-2xl p-6 hover:shadow-lg transition">
                    <div class="w-12 h-12 bg-indigo-600 text-white rounded-xl flex items-center justify-center text-2xl mb-4">🔍</div>
                    <h3 class="font-bold text-lg text-gray-900">Browse & Search</h3>
                    <p class="text-gray-600 mt-2 text-sm">
                        Explore the full catalogue with search by title, author, or ISBN
                        and filter by category.
                    </p>
                </div>

                <div class="bg-purple-50 rounded-2xl p-6 hover:shadow-lg transition">
                    <div class="w-12 h-12 bg-purple-600 text-white rounded-xl flex items-center justify-center text-2xl mb-4">📥</div>
                    <h3 class="font-bold text-lg text-gray-900">Borrow Instantly</h3>
                    <p class="text-gray-600 mt-2 text-sm">
                        Reserve up to 5 books at a time with automatic 14-day due dates
                        and overdue tracking.
                    </p>
                </div>

                <div class="bg-pink-50 rounded-2xl p-6 hover:shadow-lg transition">
                    <div class="w-12 h-12 bg-pink-600 text-white rounded-xl flex items-center justify-center text-2xl mb-4">⭐</div>
                    <h3 class="font-bold text-lg text-gray-900">Rate & Review</h3>
                    <p class="text-gray-600 mt-2 text-sm">
                        Share honest reviews after reading — help classmates pick their
                        next great book.
                    </p>
                </div>

                <div class="bg-emerald-50 rounded-2xl p-6 hover:shadow-lg transition">
                    <div class="w-12 h-12 bg-emerald-600 text-white rounded-xl flex items-center justify-center text-2xl mb-4">🛠️</div>
                    <h3 class="font-bold text-lg text-gray-900">Librarian Tools</h3>
                    <p class="text-gray-600 mt-2 text-sm">
                        Add, edit, and remove books, track total and available copies
                        — all from a friendly dashboard.
                    </p>
                </div>

                <div class="bg-amber-50 rounded-2xl p-6 hover:shadow-lg transition">
                    <div class="w-12 h-12 bg-amber-500 text-white rounded-xl flex items-center justify-center text-2xl mb-4">📊</div>
                    <h3 class="font-bold text-lg text-gray-900">Personal Dashboard</h3>
                    <p class="text-gray-600 mt-2 text-sm">
                        See what you've borrowed, due dates, and overdue alerts at a
                        single glance.
                    </p>
                </div>

                <div class="bg-sky-50 rounded-2xl p-6 hover:shadow-lg transition">
                    <div class="w-12 h-12 bg-sky-600 text-white rounded-xl flex items-center justify-center text-2xl mb-4">🔒</div>
                    <h3 class="font-bold text-lg text-gray-900">Secure Accounts</h3>
                    <p class="text-gray-600 mt-2 text-sm">
                        Role-based access with separate permissions for students and
                        librarians.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- HOW IT WORKS --}}
    <section class="py-16">
        <div class="max-w-4xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-gray-900">How it works</h2>
            <p class="text-center text-gray-500 mt-2">Three simple steps to start borrowing.</p>

            <div class="mt-10 grid md:grid-cols-3 gap-6 text-center">
                <div>
                    <div class="mx-auto w-14 h-14 bg-indigo-600 text-white rounded-full flex items-center justify-center text-xl font-bold">1</div>
                    <h3 class="mt-3 font-bold text-gray-900">Create an account</h3>
                    <p class="text-sm text-gray-600 mt-1">Register in seconds with just your name and email.</p>
                </div>
                <div>
                    <div class="mx-auto w-14 h-14 bg-indigo-600 text-white rounded-full flex items-center justify-center text-xl font-bold">2</div>
                    <h3 class="mt-3 font-bold text-gray-900">Find a book</h3>
                    <p class="text-sm text-gray-600 mt-1">Search the catalogue and click "Borrow".</p>
                </div>
                <div>
                    <div class="mx-auto w-14 h-14 bg-indigo-600 text-white rounded-full flex items-center justify-center text-xl font-bold">3</div>
                    <h3 class="mt-3 font-bold text-gray-900">Read & review</h3>
                    <p class="text-sm text-gray-600 mt-1">Return within 14 days and share your rating.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="bg-indigo-700 text-white py-14">
        <div class="max-w-3xl mx-auto text-center px-4">
            <h2 class="text-3xl md:text-4xl font-bold">Ready to dive into your next book?</h2>
            <p class="mt-3 text-indigo-200">Join BiblioSchool today — no fees, no fuss.</p>
            <div class="mt-7 flex flex-wrap justify-center gap-3">
                <a href="{{ route('register') }}"
                   class="bg-white text-indigo-700 px-6 py-3 rounded-lg font-semibold hover:bg-indigo-50">
                    Create my account
                </a>
                <a href="{{ route('books.index') }}"
                   class="border border-white/40 text-white px-6 py-3 rounded-lg font-semibold hover:bg-white/10">
                    Explore books first
                </a>
            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="bg-gray-900 text-gray-400 text-sm py-8">
        <div class="max-w-6xl mx-auto px-4 flex flex-col md:flex-row items-center justify-between gap-3">
            <p>© {{ date('Y') }} BiblioSchool — School Library Management</p>
            <div class="flex gap-4">
                <a href="{{ route('books.index') }}" class="hover:text-white">Books</a>
                <a href="{{ route('login') }}" class="hover:text-white">Login</a>
                <a href="{{ route('register') }}" class="hover:text-white">Register</a>
            </div>
        </div>
    </footer>

</body>
</html>
