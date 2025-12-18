@extends('layout.app')
@section('title', 'Edit Category')
@section('header_title', 'Edit Category')

@section('content')
<div class="max-w-2xl mx-auto">
    <a href="{{ route('categories.index') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-indigo-600 mb-6 transition">
        <i class="fa-solid fa-arrow-left mr-2"></i> Back to List
    </a>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 bg-slate-50/50">
            <h3 class="font-bold text-slate-800 text-lg">Edit: {{ $category->name }}</h3>
        </div>

        <form action="{{ route('categories.update', $category->id) }}" method="POST" class="p-6 space-y-6">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Category Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-indigo-500 focus:border-indigo-500">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Description</label>
                <textarea name="description" rows="3" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-indigo-500 focus:border-indigo-500">{{ old('description', $category->description) }}</textarea>
            </div>
            <div class="pt-2 flex gap-3">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-indigo-700 shadow-lg shadow-indigo-600/20">Update Category</button>
                <a href="{{ route('categories.index') }}" class="bg-white border border-slate-300 text-slate-600 px-6 py-3 rounded-xl font-bold hover:bg-slate-50">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
