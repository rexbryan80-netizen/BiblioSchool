
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Add New Book
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            <div class="rounded-xl bg-white p-8 shadow">

                <h1 class="mb-2 text-2xl font-bold text-gray-900">
                    Register a New Book
                </h1>

                <p class="mb-6 text-gray-600">
                    Enter the book information below.
                </p>

                @if($errors->any())
                    <div class="mb-6 rounded-lg bg-red-100 p-4 text-red-700">
                        <ul class="list-inside list-disc">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('books.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="title" class="mb-2 block font-medium">
                            Book Title
                        </label>

                        <input
                            type="text"
                            name="title"
                            id="title"
                            value="{{ old('title') }}"
                            maxlength="255"
                            required
                            class="w-full rounded-lg border-gray-300"
                        >
                    </div>

                    <div class="mb-4">
                        <label for="author" class="mb-2 block font-medium">
                            Author
                        </label>

                        <input
                            type="text"
                            name="author"
                            id="author"
                            value="{{ old('author') }}"
                            maxlength="150"
                            required
                            class="w-full rounded-lg border-gray-300"
                        >
                    </div>

                    <div class="mb-4">
                        <label for="isbn" class="mb-2 block font-medium">
                            ISBN
                        </label>

                        <input
                            type="text"
                            name="isbn"
                            id="isbn"
                            value="{{ old('isbn') }}"
                            maxlength="20"
                            required
                            class="w-full rounded-lg border-gray-300"
                        >
                    </div>

                    <div class="mb-4">
                        <label for="category" class="mb-2 block font-medium">
                            Category
                        </label>

                        <input
                            type="text"
                            name="category"
                            id="category"
                            value="{{ old('category') }}"
                            maxlength="100"
                            required
                            class="w-full rounded-lg border-gray-300"
                        >
                    </div>

                    <div class="mb-4">
                        <label for="description" class="mb-2 block font-medium">
                            Description
                        </label>

                        <textarea
                            name="description"
                            id="description"
                            rows="4"
                            maxlength="5000"
                            class="w-full rounded-lg border-gray-300"
                        >{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label for="total_copies" class="mb-2 block font-medium">
                            Total Copies
                        </label>

                        <input
                            type="number"
                            name="total_copies"
                            id="total_copies"
                            value="{{ old('total_copies', 1) }}"
                            min="1"
                            max="10000"
                            required
                            class="w-full rounded-lg border-gray-300"
                        >
                    </div>

                    <div class="mb-6">
                        <label for="available_copies" class="mb-2 block font-medium">
                            Available Copies
                        </label>

                        <input
                            type="number"
                            name="available_copies"
                            id="available_copies"
                            value="{{ old('available_copies', 1) }}"
                            min="0"
                            max="10000"
                            required
                            class="w-full rounded-lg border-gray-300"
                        >
                    </div>

                    <div class="flex items-center gap-4">
    <button
        type="submit"
        class="rounded-lg bg-blue-600 px-6 py-3 font-semibold text-white hover:bg-blue-700"
    >
        Save Book
    </button>

    <a
        href="{{ route('books.index') }}"
        class="text-gray-600 hover:underline"
    >
        Cancel
    </a>
</div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
