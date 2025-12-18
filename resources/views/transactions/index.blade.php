@extends('layout.app')
@section('title', 'Financial Transactions')
@section('header_title', 'Financial Transactions')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

    <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex flex-col md:flex-row justify-between md:items-center gap-4">
        <div>
            <h3 class="font-bold text-slate-800 text-lg">Transaction History</h3>
            <p class="text-sm text-slate-500">All incoming payments from projects.</p>
        </div>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50 text-slate-500 uppercase font-semibold text-xs">
                <tr>
                    <th class="px-6 py-4">Invoice / Date</th>
                    <th class="px-6 py-4">Project & Client</th>
                    <th class="px-6 py-4">Method</th>
                    <th class="px-6 py-4 text-center">Status</th>
                    <th class="px-6 py-4 text-right">Amount</th>
                    <th class="px-6 py-4 text-center">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($transactions as $trx)
                <tr class="hover:bg-slate-50/50 transition">
                    {{-- Invoice & Date --}}
                    <td class="px-6 py-4">
                        <span class="block font-mono font-bold text-indigo-600 text-xs mb-1">{{ $trx->invoice_number }}</span>
                        <span class="text-slate-500">{{ \Carbon\Carbon::parse($trx->transaction_date)->format('d M Y') }}</span>
                    </td>

                    {{-- Project Details --}}
                    <td class="px-6 py-4">
                        <a href="{{ route('projects.show', $trx->project_id) }}" class="font-bold text-slate-700 hover:text-indigo-600 transition block mb-0.5">
                            {{ $trx->project->title ?? 'Unknown Project' }}
                        </a>
                        <div class="flex items-center gap-1 text-xs text-slate-400">
                            <i class="fa-solid fa-user"></i> {{ $trx->project->client->name ?? '-' }}
                        </div>
                    </td>

                    {{-- Payment Method & Type --}}
                    <td class="px-6 py-4">
                        <p class="font-medium text-slate-700">{{ $trx->paymentMethod->bank_name ?? 'Unknown' }}</p>
                        <span class="text-xs text-slate-400 bg-slate-100 px-2 py-0.5 rounded">{{ $trx->payment_type }}</span>
                    </td>

                    {{-- Status Badge --}}
                    <td class="px-6 py-4 text-center">
                        @php
                            $statusClass = match($trx->status) {
                                'verified' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                'rejected' => 'bg-red-100 text-red-700 border-red-200',
                                default => 'bg-amber-100 text-amber-700 border-amber-200', // pending
                            };
                        @endphp
                        <span class="px-3 py-1 rounded-full text-xs font-bold border capitalize {{ $statusClass }}">
                            {{ $trx->status }}
                        </span>
                    </td>

                    {{-- Amount --}}
                    <td class="px-6 py-4 text-right">
                        <span class="font-bold text-emerald-600 text-base">+ Rp {{ number_format($trx->amount, 0, ',', '.') }}</span>
                    </td>

                    {{-- Action --}}
                    <td class="px-6 py-4 text-center">
                        <a href="{{ route('transactions.show', $trx->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-500 hover:text-indigo-600 hover:border-indigo-200 transition shadow-sm" title="View Details">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-slate-400 italic">
                        <div class="flex flex-col items-center">
                            <i class="fa-solid fa-receipt text-4xl mb-3 opacity-30"></i>
                            <p>No transactions recorded yet.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($transactions->hasPages())
    <div class="p-4 border-t border-slate-100">
        {{ $transactions->links() }}
    </div>
    @endif
</div>
@endsection
