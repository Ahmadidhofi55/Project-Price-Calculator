@extends('layout.app')
@section('title', 'Add Service')
@section('header_title', 'Add New Service')

@section('content')
<div class="max-w-3xl mx-auto">
    <a href="{{ route('services.index') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-indigo-600 mb-6 transition">
        <i class="fa-solid fa-arrow-left mr-2"></i> Back to List
    </a>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 bg-slate-50/50">
            <h3 class="font-bold text-slate-800 text-lg">Service Information</h3>
            <p class="text-sm text-slate-500">Enter pricing details and service category.</p>
        </div>

        <form action="{{ route('services.store') }}" method="POST" class="p-6 space-y-6">
            @csrf

            {{-- Service Name --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Service Name <span class="text-red-500">*</span></label>
                <input type="text" name="service_name" value="{{ old('service_name') }}" required
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-indigo-500 focus:border-indigo-500 placeholder-slate-400"
                       placeholder="e.g. Website Company Profile">
                @error('service_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Category --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Category</label>
                    <select name="service_category_id" class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">-- Select Category --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('service_category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-[10px] text-slate-400 mt-1">Leave empty if uncategorized.</p>
                </div>

                {{-- Base Price --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Base Price (Rp) <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute left-4 top-3 text-slate-500">Rp</span>
                        <input type="number" name="base_price" value="{{ old('base_price') }}" required min="0"
                               class="w-full pl-12 pr-4 py-3 rounded-xl border border-slate-300 focus:ring-indigo-500 focus:border-indigo-500"
                               placeholder="0">
                    </div>
                    @error('base_price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Description --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Description (Optional)</label>
                <textarea name="description" rows="3" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-indigo-500 focus:border-indigo-500 placeholder-slate-400" placeholder="Details of what this service includes...">{{ old('description') }}</textarea>
            </div>

            {{-- Active Status --}}
            <div class="bg-slate-50 p-4 rounded-xl border border-slate-100 flex items-center gap-3">
                <input type="checkbox" name="is_active" id="is_active" value="1" checked
                       class="w-5 h-5 text-indigo-600 rounded border-slate-300 focus:ring-indigo-500 cursor-pointer">
                <div>
                    <label for="is_active" class="text-sm font-bold text-slate-700 cursor-pointer">Active Status</label>
                    <p class="text-xs text-slate-500">Service will be available when creating projects/invoices.</p>
                </div>
            </div>

            <div class="pt-4 flex gap-4">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-indigo-700 shadow-lg shadow-indigo-600/20 transition">Save Service</button>
                <a href="{{ route('services.index') }}" class="bg-white border border-slate-300 text-slate-600 px-6 py-3 rounded-xl font-bold hover:bg-slate-50 transition">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
