@extends('layout.app')
@section('title', 'Transaction Details')
@section('header_title', 'Transaction Details')

@section('content')
{{-- Tambahkan x-data untuk Modal --}}
<div class="max-w-5xl mx-auto" x-data="{ editModalOpen: false }">

    {{-- ALERTS --}}
    @if(session('success'))
    <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center shadow-sm">
        <i class="fa-solid fa-check-circle mr-2"></i> {{ session('success') }}
    </div>
    @endif

    {{-- Navigation --}}
    <div class="flex items-center justify-between mb-6">
        <a href="{{ route('transactions.index') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-indigo-600 transition">
            <i class="fa-solid fa-arrow-left mr-2"></i> Back to Transactions
        </a>

        <a href="{{ route('projects.show', $transaction->project_id) }}" class="text-sm font-bold text-indigo-600 hover:text-indigo-800 bg-indigo-50 px-4 py-2 rounded-lg transition">
            View Project <i class="fa-solid fa-arrow-right ml-1"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- LEFT COLUMN: DETAIL UTAMA --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

                {{-- Header Card --}}
                <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-start">
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Invoice Number</p>
                        <h2 class="text-2xl font-mono font-bold text-slate-800">{{ $transaction->invoice_number }}</h2>
                    </div>

                    {{-- Status Badge & Edit Button --}}
                    <div class="flex items-center gap-2">
                        @php
                            $statusColors = [
                                'verified' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                'rejected' => 'bg-red-100 text-red-700 border-red-200',
                                'pending' => 'bg-amber-100 text-amber-700 border-amber-200',
                            ];
                        @endphp
                        <span class="px-4 py-1.5 rounded-full text-sm font-bold border capitalize {{ $statusColors[$transaction->status] ?? 'bg-slate-100' }}">
                            {{ $transaction->status }}
                        </span>

                        {{-- Tombol Edit Status (Trigger Modal) --}}
                        <button @click="editModalOpen = true" class="p-1.5 text-slate-400 hover:text-indigo-600 transition" title="Edit Status">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </button>
                    </div>
                </div>

                <div class="p-8 space-y-8">

                    {{-- Money Amount --}}
                    <div class="text-center bg-emerald-50/50 border border-emerald-100 rounded-xl p-6">
                        <p class="text-sm text-emerald-600 font-medium mb-1">Total Amount Received</p>
                        <h1 class="text-4xl font-extrabold text-emerald-700">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</h1>
                    </div>

                    {{-- Data Grid --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                        <div>
                            <p class="text-xs text-slate-400 uppercase font-bold mb-1">Transaction Date</p>
                            <p class="text-slate-800 font-medium flex items-center gap-2">
                                <i class="fa-regular fa-calendar text-slate-400"></i>
                                {{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d F Y') }}
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400 uppercase font-bold mb-1">Payment Type</p>
                            <p class="text-slate-800 font-medium bg-slate-100 inline-block px-2 py-0.5 rounded text-sm">
                                {{ $transaction->payment_type }}
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400 uppercase font-bold mb-1">Payment Method</p>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-indigo-50 text-indigo-600 rounded flex items-center justify-center">
                                    <i class="fa-solid fa-building-columns text-xs"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-slate-700">{{ $transaction->paymentMethod->bank_name ?? '-' }}</p>
                                    @if(optional($transaction->paymentMethod)->account_number)
                                    <p class="text-xs text-slate-500">{{ $transaction->paymentMethod->account_number }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400 uppercase font-bold mb-1">Recorded At</p>
                            <p class="text-slate-500 text-sm">
                                {{ $transaction->created_at->format('d M Y, H:i') }}
                            </p>
                        </div>
                    </div>

                    {{-- Notes --}}
                    @if($transaction->notes)
                    <div class="border-t border-slate-100 pt-6">
                        <p class="text-xs text-slate-400 uppercase font-bold mb-2">Notes / Description</p>
                        <div class="bg-slate-50 p-4 rounded-lg text-sm text-slate-600 italic border border-slate-200 whitespace-pre-line">
                            {{ $transaction->notes }}
                        </div>
                    </div>
                    @endif

                </div>
            </div>
        </div>

        {{-- RIGHT COLUMN: BUKTI & INFO PROJECT --}}
        <div class="space-y-6">

            {{-- Project Info Card --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden p-6">
                <h4 class="font-bold text-slate-800 mb-4 border-b border-slate-100 pb-2">Project Info</h4>
                <div class="space-y-4">
                    <div>
                        <p class="text-xs text-slate-400 font-bold uppercase mb-1">Project Title</p>
                        <a href="{{ route('projects.show', $transaction->project_id) }}" class="font-bold text-indigo-600 hover:underline">
                            {{ $transaction->project->title }}
                        </a>
                        <p class="text-xs text-slate-500 mt-1">{{ $transaction->project->project_code }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 font-bold uppercase mb-1">Client</p>
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-full bg-slate-100 flex items-center justify-center text-xs text-slate-500">
                                <i class="fa-solid fa-user"></i>
                            </div>
                            <span class="text-sm font-medium text-slate-700">{{ $transaction->project->client->name }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Proof Image Card --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden p-6">
                <h4 class="font-bold text-slate-800 mb-4 border-b border-slate-100 pb-2">Proof of Transfer</h4>
                @if($transaction->proof_image)
                    <div class="rounded-xl overflow-hidden border border-slate-200 group relative">
                        <img src="{{ asset('storage/' . $transaction->proof_image) }}" alt="Proof" class="w-full h-auto object-cover">
                        <a href="{{ asset('storage/' . $transaction->proof_image) }}" target="_blank" class="absolute inset-0 bg-slate-900/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300">
                            <span class="text-white font-bold text-sm bg-black/50 px-3 py-1 rounded-full">
                                <i class="fa-solid fa-magnifying-glass-plus mr-1"></i> View Full
                            </span>
                        </a>
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center py-10 bg-slate-50 rounded-xl border-2 border-dashed border-slate-200 text-slate-400">
                        <i class="fa-regular fa-image text-3xl mb-2"></i>
                        <p class="text-xs">No proof image uploaded.</p>
                    </div>
                @endif
            </div>

        </div>
    </div>

    {{-- MODAL: EDIT STATUS --}}
    <div x-show="editModalOpen" x-cloak class="fixed inset-0 z-[999] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6" @click.away="editModalOpen = false">
            <div class="flex justify-between items-center mb-4 border-b border-slate-100 pb-4">
                <h3 class="text-lg font-bold text-slate-800">Edit Transaction Status</h3>
                <button @click="editModalOpen = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-times"></i></button>
            </div>

            <form action="{{ route('transactions.update', $transaction->id) }}" method="POST">
                @csrf @method('PUT')

                <div class="space-y-4">
                    {{-- Status Dropdown --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Status Verification</label>
                        <select name="status" class="w-full px-4 py-2 rounded-xl border border-slate-300 bg-white font-bold text-slate-700">
                            <option value="pending" {{ $transaction->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="verified" {{ $transaction->status == 'verified' ? 'selected' : '' }}>Verified (Approved)</option>
                            <option value="rejected" {{ $transaction->status == 'rejected' ? 'selected' : '' }}>Rejected (Decline)</option>
                        </select>
                    </div>

                    {{-- Notes --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Notes / Remarks</label>
                        <textarea name="notes" rows="4" class="w-full px-4 py-2 rounded-xl border border-slate-300" placeholder="e.g. Pembayaran diterima dengan baik.">{{ $transaction->notes }}</textarea>
                    </div>
                </div>

                <div class="mt-6 flex gap-3">
                    <button type="button" @click="editModalOpen = false" class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 font-medium">Cancel</button>
                    <button type="submit" class="w-full px-4 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 font-bold shadow-lg shadow-indigo-600/20">Update Status</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
