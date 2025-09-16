<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('House Holds') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <!-- 🔍 Search -->
                    <form method="GET" action="{{ route('households.index') }}" class="flex space-x-2 mb-4">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Search households..." class="px-3 py-2 border rounded-lg w-64">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Search
                        </button>
                    </form>

                    <!-- 🗂 Bulk Action Toolbar (hidden by default) -->
                    <div id="bulk-toolbar" class="hidden mb-4">
                        <form method="POST" action="{{ route('households.bulkPrint') }}" target="_blank"
                            id="bulkForm">
                            @csrf
                            <div id="bulk-ids-container"></div>

                            <button type="submit"
                                class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700"
                                onclick="return confirm('Print selected households?')">
                                🖨️ Bulk Print
                            </button>
                        </form>
                    </div>

                    <!-- 📋 Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse border border-gray-200 text-sm">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="p-2 border">
                                        <input type="checkbox" id="select-all">
                                    </th>
                                    <th class="p-2 border whitespace-nowrap">Household number</th>
                                    <th class="p-2 border whitespace-nowrap">Head</th>
                                    <th class="p-2 border whitespace-nowrap">Purok</th>
                                    <th class="p-2 border whitespace-nowrap">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($households as $household)
                                    <tr class="text-center">
                                        <td class="p-2 border">
                                            <input type="checkbox" class="row-checkbox" value="{{ $household->id }}">
                                        </td>
                                        <td class="p-2 border whitespace-nowrap">{{ $household->household_no }}</td>
                                        <td class="p-2 border whitespace-nowrap">{{ $household->household_head }}</td>
                                        <td class="p-2 border whitespace-nowrap">{{ $household->purok }}</td>
                                        <td class="p-2 border whitespace-nowrap">
                                            <a href="{{ route('households.show', $household) }}"
                                                class="text-blue-600 hover:underline">
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="p-4 text-center text-gray-500">
                                            No households found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $households->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const selectAll = document.getElementById('select-all');
        const rowCheckboxes = document.querySelectorAll('.row-checkbox');
        const bulkToolbar = document.getElementById('bulk-toolbar');
        const bulkIds = document.getElementById('bulk-ids');

        // Toggle all checkboxes
        selectAll.addEventListener('click', (e) => {
            rowCheckboxes.forEach(cb => cb.checked = e.target.checked);
            toggleBulkToolbar();
        });

        // Toggle when any row checkbox changes
        rowCheckboxes.forEach(cb => {
            cb.addEventListener('change', toggleBulkToolbar);
        });

        function toggleBulkToolbar() {
            const selected = Array.from(rowCheckboxes)
                .filter(cb => cb.checked)
                .map(cb => cb.value);

            const container = document.getElementById('bulk-ids-container');
            container.innerHTML = ''; // clear old inputs

            if (selected.length > 0) {
                bulkToolbar.classList.remove('hidden');
                selected.forEach(id => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'ids[]'; // ✅ array format
                    input.value = id;
                    container.appendChild(input);
                });
            } else {
                bulkToolbar.classList.add('hidden');
            }
        }
    </script>
</x-app-layout>
