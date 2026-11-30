<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-blue-700 leading-tight">
                {{ __('Critical Stock Items (Low Inventory)') }}
            </h2>
            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-bold text-xs text-gray-700 hover:bg-gray-50 shadow-sm transition">
                &larr; Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-t-4 border-red-600">
                <div class="p-6 border-b border-gray-200">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                        <h3 class="text-lg font-bold text-gray-900 flex items-center">
                            <span class="bg-red-100 text-red-600 p-1 rounded mr-2">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </span>
                            Critical Stock Items ({{ $criticalItems->total() }})
                        </h3>

                        <form action="{{ route('spareparts.critical') }}" method="GET" class="w-full sm:w-80 flex gap-2">
                            <div class="relative flex-grow">
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search part or location..."
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-700 focus:ring-blue-700 text-sm pl-9 py-2">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                </div>
                            </div>
                            <button type="submit" class="px-4 py-2 bg-blue-700 text-white rounded-md hover:bg-blue-800 text-sm font-bold shadow-sm">
                                Search
                            </button>
                        </form>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase">Part Info</th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase">Location</th>
                                    <th class="px-4 py-3 text-center text-xs font-bold text-gray-500 uppercase">Status</th>
                                    <th class="px-4 py-3 text-right text-xs font-bold text-gray-500 uppercase">Action</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($criticalItems as $item)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-4 py-3">
                                            <div class="text-sm font-bold text-gray-900">{{ $item->description }}</div>
                                            <div class="text-xs text-gray-500">{{ $item->part_number ?? '-' }}</div>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-500">{{ $item->rack_location }}</td>
                                        <td class="px-4 py-3 text-center">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                {{ $item->current_stock }} / {{ $item->min_stock }} {{ $item->unit }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            <a href="{{ route('transactions.gr.create') }}" class="text-blue-600 hover:text-blue-900 text-xs font-bold">Restock</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-8 text-center text-gray-500 text-sm">All stock levels are healthy!</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($criticalItems->hasPages())
                        <div class="mt-6">
                            {{ $criticalItems->links() }}
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
