@extends('layouts.app')
@section('title', 'Edit Item')
@section('header_title', 'Edit Project Item')

@section('content')
<div class="max-w-xl mx-auto">
    <a href="{{ route('projects.show', $item->project_id) }}" class="inline-flex items-center text-sm text-slate-500 hover:text-indigo-600 mb-6 transition">
        <i class="fa-solid fa-arrow-left mr-2"></i> Back to Project
    </a>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 bg-slate-50/50">
            <h3 class="font-bold text-slate-800 text-lg">Edit: {{ $item->item_name }}</h3>
        </div>

        <form action="{{ route('projects.items.update', $item->id) }}" method="POST" class="p-6 space-y-4">
            @csrf @method('PUT')

            {{-- Service Link (Optional) --}}
            <div>
                <label class="block text-xs font-bold text-slate-400 mb-1">Linked Service</label>
                <select name="service_id" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white">
                    <option value="">-- Unlinked --</option>
                    @foreach($services as $svc)
                        <option value="{{ $svc->id }}" {{ $item->service_id == $svc->id ? 'selected' : '' }}>{{ $svc->service_name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-400 mb-1">Item Name</label>
                <input type="text" name="item_name" value="{{ old('item_name', $item->item_name) }}" required class="w-full px-3 py-2 rounded-lg border border-slate-300">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-400 mb-1">Price</label>
                    <input type="number" name="price_at_deal" value="{{ old('price_at_deal', $item->price_at_deal) }}" required min="0" class="w-full px-3 py-2 rounded-lg border border-slate-300">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 mb-1">Qty</label>
                    <input type="number" name="quantity" value="{{ old('quantity', $item->quantity) }}" required min="1" class="w-full px-3 py-2 rounded-lg border border-slate-300">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-400 mb-1">Notes</label>
                <input type="text" name="notes" value="{{ old('notes', $item->notes) }}" class="w-full px-3 py-2 rounded-lg border border-slate-300">
            </div>

            <div class="pt-4 flex gap-3">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2.5 rounded-xl font-bold hover:bg-indigo-700 w-full shadow-lg shadow-indigo-600/20">Update Item</button>
            </div>
        </form>
    </div>
</div>
@endsection
