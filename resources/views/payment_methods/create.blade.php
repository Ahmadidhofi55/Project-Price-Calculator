@extends('layout.app')
@section('title', 'Add Payment Method')
@section('header_title', 'Add Payment Method')

@section('content')
<div class="max-w-2xl mx-auto">
    <a href="{{ route('payment-methods.index') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-indigo-600 mb-6 transition">
        <i class="fa-solid fa-arrow-left mr-2"></i> Back to List
    </a>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 bg-slate-50/50">
            <h3 class="font-bold text-slate-800 text-lg">New Method Details</h3>
        </div>

        <form action="{{ route('payment-methods.store') }}" method="POST" class="p-6 space-y-6">
            @csrf

            {{-- Bank Name --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Bank / Provider Name <span class="text-red-500">*</span></label>
                <input type="text" name="bank_name" value="{{ old('bank_name') }}" required class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-indigo-500" placeholder="e.g. BCA, Mandiri, PayPal">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Account Number --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Account Number</label>
                    <input type="text" name="account_number" value="{{ old('account_number') }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-indigo-500" placeholder="e.g. 1234567890">
                </div>
                {{-- Account Holder --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Account Holder Name</label>
                    <input type="text" name="account_holder" value="{{ old('account_holder') }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-indigo-500" placeholder="e.g. PT My Company">
                </div>
            </div>

            {{-- Instructions --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Instructions (Optional)</label>
                <textarea name="instructions" rows="3" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-indigo-500" placeholder="e.g. Please send proof of transfer to admin WhatsApp...">{{ old('instructions') }}</textarea>
            </div>

            {{-- Active Toggle --}}
            <div class="flex items-center gap-3 bg-slate-50 p-4 rounded-xl border border-slate-200">
                <input type="checkbox" name="is_active" id="is_active" value="1" checked class="w-5 h-5 text-indigo-600 rounded border-slate-300 focus:ring-indigo-500">
                <label for="is_active" class="text-sm font-semibold text-slate-700 cursor-pointer">Active / Enable this method</label>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-indigo-700 shadow-lg shadow-indigo-600/20 transition">
                    Save Method
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
