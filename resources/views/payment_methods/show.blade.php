@extends('layout.app')
@section('title', 'Payment Method Details')
@section('header_title', 'Payment Method Details')

@section('content')
<div class="max-w-3xl mx-auto">

    {{-- Back Button --}}
    <a href="{{ route('payment-methods.index') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-indigo-600 mb-6 transition">
        <i class="fa-solid fa-arrow-left mr-2"></i> Back to List
    </a>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        {{-- Header Card --}}
        <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-start">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-indigo-600 shadow-sm">
                    <i class="fa-solid fa-building-columns text-xl"></i>
                </div>
                <div>
                    <h3 class="font-bold text-slate-800 text-xl">{{ $method->bank_name }}</h3>
                    <p class="text-sm text-slate-500">ID: {{ substr($method->id, 0, 8) }}...</p>
                </div>
            </div>

            {{-- Status Badge --}}
            @if($method->is_active)
                <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full text-xs font-bold border border-emerald-200 flex items-center gap-1">
                    <i class="fa-solid fa-check-circle"></i> Active
                </span>
            @else
                <span class="bg-slate-100 text-slate-500 px-3 py-1 rounded-full text-xs font-bold border border-slate-200 flex items-center gap-1">
                    <i class="fa-solid fa-ban"></i> Inactive
                </span>
            @endif
        </div>

        {{-- Body Content --}}
        <div class="p-8 space-y-8">

            {{-- Account Details Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Account Number</p>
                    <p class="text-xl font-mono font-bold text-slate-800 tracking-wide">
                        {{ $method->account_number ?? '-' }}
                        <button onclick="navigator.clipboard.writeText('{{ $method->account_number }}')" class="ml-2 text-slate-400 hover:text-indigo-600 text-sm" title="Copy">
                            <i class="fa-regular fa-copy"></i>
                        </button>
                    </p>
                </div>

                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Account Holder</p>
                    <p class="text-lg font-medium text-slate-800">
                        {{ $method->account_holder ?? '-' }}
                    </p>
                </div>
            </div>

            {{-- Divider --}}
            <hr class="border-slate-100">

            {{-- Instructions --}}
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Payment Instructions</p>
                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 text-sm text-slate-600 leading-relaxed whitespace-pre-line">
                    {{ $method->instructions ?: 'No specific instructions provided.' }}
                </div>
            </div>

            {{-- Timestamps --}}
            <div class="flex gap-6 text-xs text-slate-400 pt-4">
                <span>Created: {{ $method->created_at->format('d M Y, H:i') }}</span>
                <span>Last Updated: {{ $method->updated_at->format('d M Y, H:i') }}</span>
            </div>
        </div>

        {{-- Action Footer --}}
        <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-3">
            {{-- Edit Button --}}
            <a href="{{ route('payment-methods.edit', $method->id) }}" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 font-bold rounded-lg text-sm hover:bg-slate-50 transition shadow-sm">
                <i class="fa-solid fa-pen-to-square mr-2"></i> Edit
            </a>

            {{-- Delete Button --}}
            <form action="{{ route('payment-methods.destroy', $method->id) }}" method="POST" onsubmit="return confirm('Delete this payment method?');">
                @csrf @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-600 text-white font-bold rounded-lg text-sm hover:bg-red-700 transition shadow-lg shadow-red-600/20">
                    <i class="fa-solid fa-trash mr-2"></i> Delete
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
