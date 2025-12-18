@extends('layout.app')

@section('title', 'Add New Client')
@section('header_title', 'Add New Client')

@section('content')
    <div class="max-w-3xl mx-auto">

        <a href="{{ route('clients.index') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-indigo-600 mb-6 transition">
            <i class="fa-solid fa-arrow-left mr-2"></i> Back to Client List
        </a>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-100 bg-slate-50/50">
                <h3 class="font-bold text-slate-800 text-lg">Client Form</h3>
                <p class="text-sm text-slate-500">Enter the details for the new customer.</p>
            </div>

            <form action="{{ route('clients.store') }}" method="POST" class="p-6 md:p-8 space-y-6">
                @csrf

                {{-- Name --}}
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">Full Name / Company <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition shadow-sm placeholder-slate-400"
                           placeholder="e.g. Acme Corp or John Doe">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">Email Address</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                               class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition shadow-sm placeholder-slate-400"
                               placeholder="email@example.com">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Phone --}}
                    <div>
                        <label for="phone" class="block text-sm font-semibold text-slate-700 mb-2">Phone Number</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone') }}"
                               class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition shadow-sm placeholder-slate-400"
                               placeholder="e.g. +1 234 567 890">
                    </div>
                </div>

                {{-- Address --}}
                <div>
                    <label for="address" class="block text-sm font-semibold text-slate-700 mb-2">Full Address</label>
                    <textarea name="address" id="address" rows="3"
                              class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition shadow-sm placeholder-slate-400"
                              placeholder="Enter full office or home address...">{{ old('address') }}</textarea>
                </div>

                {{-- Buttons --}}
                <div class="pt-4 flex items-center gap-4">
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl font-bold transition shadow-lg shadow-indigo-600/20">
                        <i class="fa-solid fa-save mr-2"></i> Save Client
                    </button>
                    <a href="{{ route('clients.index') }}" class="bg-white text-slate-600 border border-slate-300 px-6 py-3 rounded-xl font-semibold hover:bg-slate-50 transition">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>
@endsection
