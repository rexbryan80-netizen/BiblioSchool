
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">
                BiblioSchool Book Catalogue
            </h2>

            @auth
                @if(auth()->user()->is_librarian)
                    <a href="{{ route('books.create') }}"
                       class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                        + Add New Book
                    </a>
                @endif
            @endauth
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 rounded-lg bg-green-100 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 rounded-lg bg-red-100 p-4 text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 rounded-lg bg-red-100 p-4 text-red-800">
                    <ul class="list-inside list-disc">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-900">
                    Explore Our Library
                </h1>
                <p class="mt-2 text-gray-600">
                    Discover books available at BiblioSchool.
                </p>
            </div>

            @if($books->count() > 0)
                <div class="overflow-x-auto rounded-xl bg-white shadow">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="p-4">Title</th>
                                <th class="p-4">Author</th>
                                <th class="p-4">ISBN</th>
                                <th class="p-4">Category</th>
                                <th class="p-4">Available Copies</th>

                                @auth
                                    <th class="p-4">Actions</th>
                                @endauth
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($books as $book)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="p-4 font-semibold text-gray-900">
                                        {{ $book->title }}
                                    </td>

                                    <td class="p-4">
                                        {{ $book->author }}
                                    </td>

                                    <td class="p-4">
                                        {{ $book->isbn }}
                                    </td>

                                    <td class="p-4">
                                        {{ $book->category }}
                                    </td>

                                    <td class="p-4">
                                        @if($book->available_copies > 0)
                                            <span class="font-semibold text-green-600">
                                                {{ $book->available_copies }} available
                                            </span>
                                        @else
                                            <span class="font-semibold text-red-600">
                                                Unavailable
                                            </span>
                                        @endif
                                    </td>

                                    @auth
                                        <td class="p-4">
                                            @if(auth()->user()->is_librarian)
                                                <a href="{{ route('books.edit', $book) }}"
                                                   class="text-blue-600 hover:underline">
                                                    Edit
                                                </a>
                                            @else
                                                @if($book->available_copies > 0)
                                                    <form method="POST"
                                                          action="{{ route('books.borrow', $book) }}">
                                                        @csrf
                                                        <button type="submit"
                                                                class="rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700">
                                                            Borrow Book
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="text-gray-500">
                                                        Not available
                                                    </span>
                                                @endif
                                            @endif
                                        </td>
                                    @endauth
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $books->links() }}
                </div>
            @else
                <div class="rounded-xl bg-white p-10 text-center shadow">
                    <h3 class="text-xl font-semibold text-gray-800">
                        No Books Available Yet
                    </h3>
                    <p class="mt-2 text-gray-600">
                        Our library catalogue is currently empty.
                    </p>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
