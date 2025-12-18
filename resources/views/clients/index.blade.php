@extends('layout.app')

@section('title', 'Client Database')
@section('header_title', 'Client Database')

@section('content')

    {{-- WRAPPER: Alpine Data for Delete Modal --}}
    <div x-data="{ deleteModalOpen: false, deleteAction: '' }">

        {{-- Alert Success --}}
        @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl relative" role="alert">
            <span class="block sm:inline font-medium"><i class="fa-solid fa-check-circle mr-2"></i> {{ session('success') }}</span>
        </div>
        @endif

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            {{-- Header Card --}}
            <div class="p-6 border-b border-slate-100 flex flex-col md:flex-row justify-between items-center gap-4 bg-slate-50/50">
                <div>
                    <h3 class="font-bold text-slate-800 text-lg">Client List</h3>
                    <p class="text-sm text-slate-500">Manage customer data and contact information.</p>
                </div>
                <a href="{{ route('clients.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl text-sm font-medium transition shadow-lg shadow-indigo-600/20 flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> Add New Client
                </a>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider font-semibold text-xs">
                        <tr>
                            <th class="px-6 py-4 w-10 text-center">#</th>
                            <th class="px-6 py-4">Client Name</th>
                            <th class="px-6 py-4">Contact (Email/Phone)</th>
                            <th class="px-6 py-4">Address</th>
                            <th class="px-6 py-4 text-center w-40">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($clients as $key => $client)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-6 py-4 text-center font-medium text-slate-400">
                                {{ $clients->firstItem() + $key }}
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('clients.show', $client->id) }}" class="font-bold text-slate-800 block text-base hover:text-indigo-600 transition">{{ $client->name }}</a>
                                <span class="text-xs text-slate-400">ID: {{ substr($client->id, 0, 8) }}...</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col gap-1">
                                    @if($client->email)
                                        <div class="flex items-center gap-2 text-slate-600">
                                            <i class="fa-regular fa-envelope text-xs w-4"></i> {{ $client->email }}
                                        </div>
                                    @endif
                                    @if($client->phone)
                                        <div class="flex items-center gap-2 text-slate-600">
                                            <i class="fa-solid fa-phone text-xs w-4"></i> {{ $client->phone }}
                                        </div>
                                    @endif
                                    @if(!$client->email && !$client->phone)
                                        <span class="text-slate-400 italic text-xs">No contact info</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 text-slate-500 max-w-xs truncate">
                                {{ $client->address ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    {{-- Show Button --}}
                                    <a href="{{ route('clients.show', $client->id) }}" class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition border border-blue-200" title="View Details">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>

                                    {{-- Edit Button --}}
                                    <a href="{{ route('clients.edit', $client->id) }}" class="p-2 bg-amber-50 text-amber-600 rounded-lg hover:bg-amber-100 transition border border-amber-200" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    {{-- Delete Button (Trigger Modal) --}}
                                    {{-- We pass the DELETE ROUTE to the Alpine Variable 'deleteAction' --}}
                                    <button @click="deleteModalOpen = true; deleteAction = '{{ route('clients.destroy', $client->id) }}'"
                                            class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition border border-red-200" title="Delete">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                                <div class="flex flex-col items-center justify-center">
                                    <i class="fa-solid fa-users-slash text-4xl mb-3 text-slate-300"></i>
                                    <p>No clients found.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="p-6 border-t border-slate-100 bg-slate-50/30">
                {{ $clients->links() }}
            </div>
        </div>

        {{-- ================= DELETE CONFIRMATION MODAL ================= --}}
        <div x-show="deleteModalOpen" x-cloak
             class="fixed inset-0 z-[999] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">

            <div @click.away="deleteModalOpen = false"
                 class="bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6 transform transition-all"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 scale-95 translate-y-4">

                <div class="text-center">
                    <div class="mx-auto flex items-center justify-center h-14 w-14 rounded-full bg-red-100 mb-4">
                        <i class="fa-solid fa-trash-can text-xl text-red-600"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Delete Client?</h3>
                    <p class="text-sm text-slate-500 mt-2">
                        Are you sure you want to delete this client? This action cannot be undone and might delete related projects.
                    </p>
                </div>

                <div class="mt-6 flex gap-3">
                    <button @click="deleteModalOpen = false"
                            class="w-full px-4 py-2.5 bg-white text-slate-700 border border-slate-300 rounded-xl hover:bg-slate-50 font-medium transition focus:ring-2 focus:ring-slate-200">
                        Cancel
                    </button>

                    {{-- The Actual Delete Form --}}
                    {{-- :action binds the form action to the Alpine variable --}}
                    <form method="POST" :action="deleteAction" class="w-full">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full px-4 py-2.5 bg-red-600 text-white rounded-xl hover:bg-red-700 font-medium transition shadow-lg shadow-red-600/30 focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                            Yes, Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div> {{-- End Alpine Data --}}

@endsection
