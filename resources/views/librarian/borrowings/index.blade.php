
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Borrowing Management
            </h2>

            <a href="{{ route('librarian.dashboard') }}"
               class="text-sm text-indigo-600 hover:text-indigo-800">
                Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-100 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-red-100 p-4 text-red-800">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white p-5 rounded-xl shadow">
                    <p class="text-sm text-gray-500">Total Requests</p>
                    <h3 class="text-2xl font-bold text-gray-800">
                        {{ $borrowings->total() }}
                    </h3>
                </div>

                <div class="bg-white p-5 rounded-xl shadow">
                    <p class="text-sm text-gray-500">Pending Requests</p>
                    <h3 class="text-2xl font-bold text-yellow-600">
                        {{ \App\Models\Borrowing::where('status', 'pending')->count() }}
                    </h3>
                </div>

                <div class="bg-white p-5 rounded-xl shadow">
                    <p class="text-sm text-gray-500">Approved Borrowings</p>
                    <h3 class="text-2xl font-bold text-green-600">
                        {{ \App\Models\Borrowing::where('status', 'approved')->count() }}
                    </h3>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <div class="p-6 border-b">
                    <h3 class="text-lg font-semibold text-gray-800">
                        All Borrowing Requests
                    </h3>
                    <p class="text-sm text-gray-500">
                        Review requests and manage book returns.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Member</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Book</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Borrowed</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Due Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($borrowings as $borrowing)
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900">
                                            {{ $borrowing->user->name ?? 'Unknown' }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ $borrowing->user->email ?? '' }}
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        {{ $borrowing->book->title ?? 'Book unavailable' }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $borrowing->borrowed_at?->format('d M Y') ?? 'Not yet borrowed' }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $borrowing->due_at?->format('d M Y') ?? 'Not assigned' }}
                                    </td>

                                    <td class="px-6 py-4">
                                        @if ($borrowing->status === 'pending')
                                            <span class="px-3 py-1 rounded-full text-xs bg-yellow-100 text-yellow-800">
                                                Pending
                                            </span>
                                        @elseif ($borrowing->status === 'approved')
                                            <span class="px-3 py-1 rounded-full text-xs bg-green-100 text-green-800">
                                                Approved
                                            </span>
                                        @elseif ($borrowing->status === 'rejected')
                                            <span class="px-3 py-1 rounded-full text-xs bg-red-100 text-red-800">
                                                Rejected
                                            </span>
                                        @elseif ($borrowing->status === 'returned')
                                            <span class="px-3 py-1 rounded-full text-xs bg-blue-100 text-blue-800">
                                                Returned
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full text-xs bg-gray-100 text-gray-800">
                                                {{ $borrowing->status }}
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-2">

                                            @if ($borrowing->status === 'pending')
                                                <form method="POST"
                                                      action="{{ route('librarian.borrowings.approve', $borrowing) }}">
                                                    @csrf
                                                    <button type="submit"
                                                        class="px-3 py-2 bg-green-600 text-white rounded-lg text-xs hover:bg-green-700">
                                                        Approve
                                                    </button>
                                                </form>

                                                <form method="POST"
                                                      action="{{ route('librarian.borrowings.reject', $borrowing) }}">
                                                    @csrf
                                                    <button type="submit"
                                                        class="px-3 py-2 bg-red-600 text-white rounded-lg text-xs hover:bg-red-700">
                                                        Reject
                                                    </button>
                                                </form>

                                            @elseif ($borrowing->status === 'approved')
                                                <form method="POST"
                                                      action="{{ route('librarian.borrowings.return', $borrowing) }}">
                                                    @csrf
                                                    <button type="submit"
                                                        class="px-3 py-2 bg-indigo-600 text-white rounded-lg text-xs hover:bg-indigo-700">
                                                        Mark Returned
                                                    </button>
                                                </form>

                                            @else
                                                <span class="text-xs text-gray-400">
                                                    No action available
                                                </span>
                                            @endif

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                        No borrowing requests found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4">
                    {{ $borrowings->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
