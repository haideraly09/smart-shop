<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Staff</h2>
            <a href="{{ route('admin.staff.create') }}"
               class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm">+ Naya Staff</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">Naam</th>
                            <th class="py-2">Email</th>
                            <th class="py-2">Sales</th>
                            <th class="py-2">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($staff as $member)
                            <tr class="border-b">
                                <td class="py-2">{{ $member->name }}</td>
                                <td class="py-2">{{ $member->email }}</td>
                                <td class="py-2">{{ $member->sales_count }}</td>
                                <td class="py-2">
                                    <div class="flex gap-3">
                                        <a href="{{ route('admin.staff.edit', $member) }}" class="text-blue-600">Edit</a>
                                        <form method="POST" action="{{ route('admin.staff.destroy', $member) }}"
                                              onsubmit="return confirm('Pakka delete karna hai?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-red-600">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-4 text-center text-gray-500">Abhi koi staff nahi hai.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">{{ $staff->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>