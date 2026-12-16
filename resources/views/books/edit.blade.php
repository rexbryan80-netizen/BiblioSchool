<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Edit Book
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-xl bg-white p-6 shadow">

                <h1 class="mb-6 text-2xl font-bold">
                    Update Book Details
                </h1>

                @if($errors->any())
                    <div class="mb-6 rounded-lg bg-red-100 p-4 text-red-800">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('books.update', $book) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="mb-2 block font-semibold">Title</label>
                        <input type="text" name="title"
                               value="{{ old('title', $book->title) }}"
                               class="w-full rounded-lg border-gray-300" required>
                    </div>

                    <div class="mb-4">
                        <label class="mb-2 block font-semibold">Author</label>
                        <input type="text" name="author"
                               value="{{ old('author', $book->author) }}"
                               class="w-full rounded-lg border-gray-300" required>
                    </div>

                    <div class="mb-4">
                        <label class="mb-2 block font-semibold">ISBN</label>
                        <input type="text" name="isbn"
                               value="{{ old('isbn', $book->isbn) }}"
                               class="w-full rounded-lg border-gray-300" required>
                    </div>

                    <div class="mb-4">
                        <label class="mb-2 block font-semibold">Category</label>
                        <input type="text" name="category"
                               value="{{ old('category', $book->category) }}"
                               class="w-full rounded-lg border-gray-300" required>
                    </div>

                    <div class="mb-4">
                        <label class="mb-2 block font-semibold">Description</label>
                        <textarea name="description" rows="4"
                                  class="w-full rounded-lg border-gray-300">{{ old('description', $book->description) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="mb-2 block font-semibold">Total Copies</label>
                        <input type="number" name="total_copies"
                               value="{{ old('total_copies', $book->total_copies) }}"
                               min="1" class="w-full rounded-lg border-gray-300" required>
                    </div>

                    <div class="mb-6">
                        <label class="mb-2 block font-semibold">Available Copies</label>
                        <input type="number" name="available_copies"
                               value="{{ old('available_copies', $book->available_copies) }}"
                               min="0" class="w-full rounded-lg border-gray-300" required>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                                class="rounded-lg bg-blue-600 px-5 py-2 text-white hover:bg-blue-700">
                            Save Changes
                        </button>

                        <a href="{{ route('books.index') }}"
                           class="rounded-lg bg-gray-200 px-5 py-2">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>