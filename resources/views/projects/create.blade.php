@extends('layout.app')
@section('title', 'New Project')
@section('header_title', 'Create New Project')

@section('content')
<div class="max-w-4xl mx-auto">
    <a href="{{ route('projects.index') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-indigo-600 mb-6 transition">
        <i class="fa-solid fa-arrow-left mr-2"></i> Back to List
    </a>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 bg-slate-50/50">
            <h3 class="font-bold text-slate-800 text-lg">Project Information</h3>
            <p class="text-sm text-slate-500">Fill in the project details. You can add items in the next step.</p>
        </div>

        <form action="{{ route('projects.store') }}" method="POST" class="p-6 md:p-8 space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Title --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Project Title <span class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title') }}" required class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-indigo-500 focus:border-indigo-500" placeholder="e.g. Website Development for PT ABC">
                    @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Client --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Client <span class="text-red-500">*</span></label>
                    <select name="client_id" required class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white">
                        <option value="">-- Select Client --</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>{{ $client->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Status --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Initial Status</label>
                    <select name="project_status" class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white">
                        <option value="cart">Cart (Draft)</option>
                        <option value="deal">Deal (Approved)</option>
                        <option value="processing">Processing</option>
                        <option value="done">Done</option>
                    </select>
                </div>

                {{-- Dates --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Start Date *</label>
                    <input type="date" name="start_date" value="{{ old('start_date', date('Y-m-d')) }}" required class="w-full px-4 py-3 rounded-xl border border-slate-300">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Deadline</label>
                    <input type="date" name="deadline" value="{{ old('deadline') }}" class="w-full px-4 py-3 rounded-xl border border-slate-300">
                </div>
            </div>

            {{-- Description --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Description</label>
                <textarea name="description" rows="3" class="w-full px-4 py-3 rounded-xl border border-slate-300" placeholder="Scope of work...">{{ old('description') }}</textarea>
            </div>

            <div class="pt-4 flex gap-4">
                <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-indigo-700 shadow-lg shadow-indigo-600/20 transition">Create & Next</button>
                <a href="{{ route('projects.index') }}" class="bg-white border border-slate-300 text-slate-600 px-6 py-3 rounded-xl font-bold hover:bg-slate-50 transition">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
