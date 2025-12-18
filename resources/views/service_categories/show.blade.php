@extends('layout.app')
@section('title', 'Category Details')
@section('header_title', 'Category Details')

@section('content')
<div x-data="{ deleteModalOpen: false }">
    <div class="max-w-4xl mx-auto">

        {{-- Navigation --}}
        <a href="{{ route('categories.index') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-indigo-600 mb-6 transition">
            <i class="fa-solid fa-arrow-left mr-2"></i> Back to Categories
        </a>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            {{-- Left: Category Info --}}
            <div class="md:col-span-1">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="p-6 text-center border-b border-slate-100 bg-slate-50/50">
                        <div class="w-16 h-16 mx-auto bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center text-2xl mb-4 shadow-sm">
                            <i class="fa-solid fa-folder-open"></i>
                        </div>
                        <h2 class="text-xl font-bold text-slate-800">{{ $category->name }}</h2>
                        <p class="text-xs text-slate-400 mt-1">ID: {{ substr($category->id, 0, 8) }}</p>
                    </div>
                    <div class="p-6">
                        <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Description</h4>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            {{ $category->description ?? 'No description provided.' }}
                        </p>
                    </div>
                    <div class="p-4 bg-slate-50 border-t border-slate-100 flex flex-col gap-2">
                        <a href="{{ route('categories.edit', $category->id) }}" class="w-full py-2 bg-indigo-600 text-white rounded-xl text-sm font-bold text-center hover:bg-indigo-700 transition">
                            Edit Category
                        </a>
                        <button @click="deleteModalOpen = true" class="w-full py-2 bg-white border border-slate-300 text-red-600 rounded-xl text-sm font-bold text-center hover:bg-red-50 transition">
                            Delete
                        </button>
                    </div>
                </div>
            </div>

            {{-- Right: Related Services --}}
            <div class="md:col-span-2">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden h-full">
                    <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                        <h3 class="font-bold text-slate-800">Services in this Category</h3>
                        <span class="bg-indigo-100 text-indigo-700 text-xs font-bold px-2 py-1 rounded-full">
                            Total: {{ $category->services->count() }}
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-slate-600">
                            <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                                <tr>
                                    <th class="px-6 py-3">Service Name</th>
                                    <th class="px-6 py-3">Price</th>
                                    <th class="px-6 py-3 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($category->services as $service)
                                <tr class="hover:bg-slate-50/50 transition">
                                    <td class="px-6 py-3">
                                        <a href="{{ route('services.show', $service->id) }}" class="font-bold text-slate-800 hover:text-indigo-600">
                                            {{ $service->service_name }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-3 text-emerald-600 font-medium">
                                        Rp {{ number_format($service->base_price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-3 text-center">
                                        @if($service->is_active)
                                            <span class="text-green-600 text-xs font-bold bg-green-50 px-2 py-1 rounded">Active</span>
                                        @else
                                            <span class="text-slate-400 text-xs font-bold bg-slate-100 px-2 py-1 rounded">Inactive</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-8 text-center text-slate-400 italic">
                                        No services found in this category.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Delete Modal --}}
    <div x-show="deleteModalOpen" x-cloak class="fixed inset-0 z-[999] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6 text-center">
            <div class="mx-auto flex items-center justify-center h-14 w-14 rounded-full bg-red-100 mb-4">
                <i class="fa-solid fa-trash-can text-xl text-red-600"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900">Delete Category?</h3>
            <p class="text-sm text-slate-500 mt-2">Services in this category will become uncategorized.</p>
            <div class="mt-6 flex gap-3">
                <button @click="deleteModalOpen = false" class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 font-medium">Cancel</button>
                <form method="POST" action="{{ route('categories.destroy', $category->id) }}" class="w-full">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-full px-4 py-2.5 bg-red-600 text-white rounded-xl hover:bg-red-700 font-medium shadow-lg shadow-red-600/30">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
