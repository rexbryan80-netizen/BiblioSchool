
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            My Borrowings
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">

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

        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    My Borrowing History
                </h1>
                <p class="mt-1 text-gray-600">
                    Track your borrowing requests and book returns.
                </p>
            </div>

            <a href="{{ route('books.index') }}"
               class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                Browse Books
            </a>
        </div>

        @if($borrowings->isEmpty())
            <div class="rounded-xl bg-white p-8 text-center shadow">
                <h2 class="text-lg font-semibold text-gray-700">
                    No borrowing records yet
                </h2>

                <p class="mt-2 text-gray-500">
                    Your borrowing requests will appear here.
                </p>

                <a href="{{ route('books.index') }}"
                   class="mt-5 inline-block rounded-lg bg-blue-600 px-5 py-2 text-white">
                    Browse Books
                </a>
            </div>
        @else
            <div class="overflow-x-auto rounded-xl bg-white shadow">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left">Book</th>
                            <th class="px-6 py-3 text-left">Requested / Borrowed</th>
                            <th class="px-6 py-3 text-left">Due Date</th>
                            <th class="px-6 py-3 text-left">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200">
                        @foreach($borrowings as $borrowing)
                            <tr>
                                <td class="px-6 py-4 font-medium">
                                    {{ $borrowing->book?->title ?? 'Book unavailable' }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $borrowing->borrowed_at?->format('d M Y') ?? 'Not yet borrowed' }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $borrowing->due_at?->format('d M Y') ?? 'Not assigned' }}
                                </td>

                                <td class="px-6 py-4">
                                    @if($borrowing->returned_at || $borrowing->status === 'returned')
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-700">
                                            Returned
                                        </span>

                                    @elseif($borrowing->status === 'rejected')
                                        <span class="rounded-full bg-red-100 px-3 py-1 text-sm font-semibold text-red-700">
                                            Rejected
                                        </span>

                                    @elseif($borrowing->status === 'pending')
                                        <span class="rounded-full bg-yellow-100 px-3 py-1 text-sm font-semibold text-yellow-700">
                                            Pending Approval
                                        </span>

                                    @elseif($borrowing->status === 'approved' && $borrowing->isOverdue())
                                        <span class="rounded-full bg-red-100 px-3 py-1 text-sm font-semibold text-red-700">
                                            Overdue
                                        </span>

                                    @elseif($borrowing->status === 'approved')
                                        <span class="rounded-full bg-blue-100 px-3 py-1 text-sm font-semibold text-blue-700">
                                            Approved / Active
                                        </span>

                                    @else
                                        <span class="rounded-full bg-gray-100 px-3 py-1 text-sm text-gray-700">
                                            {{ ucfirst($borrowing->status ?? 'Unknown') }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $borrowings->links() }}
            </div>
        @endif

    </div>
</x-app-layout>
