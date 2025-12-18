@extends('layout.app')
@section('title', 'Edit Project')
@section('header_title', 'Edit Project Info')

@section('content')
<div class="max-w-4xl mx-auto">
    <a href="{{ route('projects.show', $project->id) }}" class="inline-flex items-center text-sm text-slate-500 hover:text-indigo-600 mb-6 transition">
        <i class="fa-solid fa-arrow-left mr-2"></i> Back to Detail
    </a>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 bg-slate-50/50">
            <h3 class="font-bold text-slate-800 text-lg">Edit: {{ $project->title }}</h3>
        </div>

        <form action="{{ route('projects.update', $project->id) }}" method="POST" class="p-6 md:p-8 space-y-6">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Title --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Project Title *</label>
                    <input type="text" name="title" value="{{ old('title', $project->title) }}" required class="w-full px-4 py-3 rounded-xl border border-slate-300">
                </div>

                {{-- Client --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Client *</label>
                    <select name="client_id" required class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white">
                        <option value="">-- Select Client --</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ old('client_id', $project->client_id) == $client->id ? 'selected' : '' }}>{{ $client->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Statuses --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Project Status</label>
                    <select name="project_status" class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white">
                        <option value="cart" {{ $project->project_status == 'cart' ? 'selected' : '' }}>Cart</option>
                        <option value="deal" {{ $project->project_status == 'deal' ? 'selected' : '' }}>Deal</option>
                        <option value="processing" {{ $project->project_status == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="done" {{ $project->project_status == 'done' ? 'selected' : '' }}>Done</option>
                        <option value="cancel" {{ $project->project_status == 'cancel' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Payment Status</label>
                    <select name="payment_status" class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white">
                        <option value="unpaid" {{ $project->payment_status == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                        <option value="partial" {{ $project->payment_status == 'partial' ? 'selected' : '' }}>Partial</option>
                        <option value="paid" {{ $project->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                    </select>
                </div>

                {{-- Dates --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Start Date *</label>
                    <input type="date" name="start_date" value="{{ old('start_date', $project->start_date?->format('Y-m-d')) }}" required class="w-full px-4 py-3 rounded-xl border border-slate-300">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Deadline</label>
                    <input type="date" name="deadline" value="{{ old('deadline', $project->deadline?->format('Y-m-d')) }}" class="w-full px-4 py-3 rounded-xl border border-slate-300">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Description</label>
                <textarea name="description" rows="3" class="w-full px-4 py-3 rounded-xl border border-slate-300">{{ old('description', $project->description) }}</textarea>
            </div>

            <div class="pt-4 flex gap-4">
                <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-indigo-700 shadow-lg shadow-indigo-600/20 transition">Update Project</button>
                <a href="{{ route('projects.show', $project->id) }}" class="bg-white border border-slate-300 text-slate-600 px-6 py-3 rounded-xl font-bold hover:bg-slate-50 transition">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
