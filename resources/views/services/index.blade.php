@extends('layout.app')
@section('title', 'Service List')
@section('header_title', 'Service List')

@section('content')
    <div x-data="{ deleteModalOpen: false, deleteAction: '' }">

        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl relative flex items-center">
                <i class="fa-solid fa-check-circle mr-2"></i> {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            {{-- Header --}}
            <div class="p-6 border-b border-slate-100 flex flex-col md:flex-row justify-between items-center gap-4 bg-slate-50/50">
                <div>
                    <h3 class="font-bold text-slate-800 text-lg">Master Service Data</h3>
                    <p class="text-sm text-slate-500">Manage your prices and service catalog.</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('categories.index') }}" class="bg-white border border-slate-300 text-slate-600 px-4 py-2.5 rounded-xl text-sm font-medium hover:bg-slate-50 transition">
                        <i class="fa-solid fa-tags mr-2"></i> Manage Categories
                    </a>
                    <a href="{{ route('services.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl text-sm font-medium transition shadow-lg shadow-indigo-600/20 flex items-center gap-2">
                        <i class="fa-solid fa-plus"></i> Add Service
                    </a>
                </div>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider font-semibold text-xs">
                        <tr>
                            <th class="px-6 py-4 w-10 text-center">#</th>
                            <th class="px-6 py-4">Service Name</th>
                            <th class="px-6 py-4">Category</th>
                            <th class="px-6 py-4">Base Price</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-center w-32">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($services as $key => $service)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-6 py-4 text-center font-medium text-slate-400">
                                {{ $services->firstItem() + $key }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-slate-800 block text-base">{{ $service->service_name }}</span>
                                <span class="text-xs text-slate-400 truncate max-w-[250px] block">{{ $service->description ?? '-' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                @if($service->category)
                                    <span class="px-2 py-1 bg-indigo-50 text-indigo-700 rounded text-xs font-bold border border-indigo-100">
                                        {{ $service->category->name }}
                                    </span>
                                @else
                                    <span class="text-slate-400 italic text-xs">Uncategorized</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-bold text-emerald-600">
                                Rp {{ number_format($service->base_price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($service->is_active)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-green-100 text-green-700 border border-green-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-600"></span> Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Inactive
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                     <a href="{{ route('services.show', $service->id) }}"class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition border border-blue-200" title="View Details">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="{{ route('services.edit', $service->id) }}" class="p-2 bg-amber-50 text-amber-600 rounded-lg hover:bg-amber-100 transition border border-amber-200">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <button @click="deleteModalOpen = true; deleteAction = '{{ route('services.destroy', $service->id) }}'" class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition border border-red-200">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                <div class="flex flex-col items-center justify-center">
                                    <i class="fa-solid fa-box-open text-4xl mb-3 text-slate-300"></i>
                                    <p>No services found.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-6 border-t border-slate-100 bg-slate-50/30">
                {{ $services->links() }}
            </div>
        </div>

        {{-- Delete Modal --}}
        <div x-show="deleteModalOpen" x-cloak class="fixed inset-0 z-[999] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
            <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6 text-center">
                <div class="mx-auto flex items-center justify-center h-14 w-14 rounded-full bg-red-100 mb-4">
                    <i class="fa-solid fa-trash-can text-xl text-red-600"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Delete Service?</h3>
                <p class="text-sm text-slate-500 mt-2">Are you sure you want to delete this service? This action cannot be undone.</p>
                <div class="mt-6 flex gap-3">
                    <button @click="deleteModalOpen = false" class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 font-medium">Cancel</button>
                    <form method="POST" :action="deleteAction" class="w-full">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full px-4 py-2.5 bg-red-600 text-white rounded-xl hover:bg-red-700 font-medium shadow-lg shadow-red-600/30">Yes, Delete</button>
                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection
