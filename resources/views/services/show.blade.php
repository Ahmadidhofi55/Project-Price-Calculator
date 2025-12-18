@extends('layout.app')
@section('title', 'Service Details')
@section('header_title', 'Service Details')

@section('content')
<div x-data="{ deleteModalOpen: false }">
    <div class="max-w-2xl mx-auto">

        {{-- Navigation --}}
        <a href="{{ route('services.index') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-indigo-600 mb-6 transition">
            <i class="fa-solid fa-arrow-left mr-2"></i> Back to Services
        </a>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            {{-- Header --}}
            <div class="p-8 border-b border-slate-100 bg-slate-50/50 text-center">
                <div class="w-16 h-16 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-2xl mx-auto mb-4 shadow-sm border-4 border-white">
                    <i class="fa-solid fa-tag"></i>
                </div>
                <h2 class="text-2xl font-bold text-slate-800">{{ $service->service_name }}</h2>
                <div class="flex items-center justify-center gap-2 mt-2">
                    <span class="text-xs text-slate-400">ID: {{ substr($service->id, 0, 8) }}</span>
                    @if($service->is_active)
                        <span class="bg-green-100 text-green-700 text-[10px] font-bold px-2 py-0.5 rounded-full border border-green-200">Active</span>
                    @else
                        <span class="bg-slate-100 text-slate-500 text-[10px] font-bold px-2 py-0.5 rounded-full border border-slate-200">Inactive</span>
                    @endif
                </div>
            </div>

            {{-- Body --}}
            <div class="p-8 space-y-8">

                {{-- Pricing Section --}}
                <div class="grid grid-cols-2 gap-6 pb-8 border-b border-slate-100">
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Base Price</p>
                        <p class="text-3xl font-bold text-emerald-600">
                            Rp {{ number_format($service->base_price, 0, ',', '.') }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Category</p>
                        @if($service->category)
                            <a href="{{ route('categories.show', $service->category->id) }}" class="inline-flex items-center gap-2 px-3 py-1.5 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-bold border border-indigo-100 hover:bg-indigo-100 transition">
                                <i class="fa-solid fa-folder text-xs"></i> {{ $service->category->name }}
                            </a>
                        @else
                            <span class="text-slate-400 text-sm italic">Uncategorized</span>
                        @endif
                    </div>
                </div>

                {{-- Description --}}
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Description</p>
                    <div class="bg-slate-50 rounded-xl p-5 text-slate-600 text-sm leading-relaxed border border-slate-100">
                        {{ $service->description ?? 'No description provided for this service.' }}
                    </div>
                </div>

                {{-- Timestamps --}}
                <div class="flex items-center justify-between text-xs text-slate-400 pt-2">
                    <div class="flex items-center gap-2">
                        <i class="fa-regular fa-clock"></i> Created: {{ $service->created_at->format('d M Y') }}
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-pen-to-square"></i> Updated: {{ $service->updated_at->format('d M Y') }}
                    </div>
                </div>
            </div>

            {{-- Footer Actions --}}
            <div class="p-6 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                <button @click="deleteModalOpen = true" class="text-red-600 hover:text-red-700 text-sm font-medium transition flex items-center gap-2 px-4 py-2 hover:bg-red-50 rounded-lg">
                    <i class="fa-solid fa-trash"></i> Delete Service
                </button>

                <a href="{{ route('services.edit', $service->id) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-xl text-sm font-bold transition shadow-lg shadow-indigo-600/20 flex items-center gap-2">
                    <i class="fa-solid fa-pen-to-square"></i> Edit Details
                </a>
            </div>
        </div>
    </div>

    {{-- Delete Modal --}}
    <div x-show="deleteModalOpen" x-cloak class="fixed inset-0 z-[999] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6 text-center">
            <div class="mx-auto flex items-center justify-center h-14 w-14 rounded-full bg-red-100 mb-4">
                <i class="fa-solid fa-trash-can text-xl text-red-600"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900">Delete Service?</h3>
            <p class="text-sm text-slate-500 mt-2">
                Are you sure you want to delete <strong>{{ $service->service_name }}</strong>? This cannot be undone.
            </p>
            <div class="mt-6 flex gap-3">
                <button @click="deleteModalOpen = false" class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 font-medium">Cancel</button>

                <form method="POST" action="{{ route('services.destroy', $service->id) }}" class="w-full">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-full px-4 py-2.5 bg-red-600 text-white rounded-xl hover:bg-red-700 font-medium shadow-lg shadow-red-600/30">Yes, Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
