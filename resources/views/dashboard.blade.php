@extends('layout.app')

@section('title', 'Dashboard Panel')
@section('header_title')
    <div class="flex flex-col">
        <span class="font-bold text-slate-800">Dashboard Panel</span>
        <span class="text-xs text-slate-500 font-normal">Welcome back, {{ Auth::user()->name }} 👋</span>
    </div>
@endsection

@section('content')

    {{-- 1. SUMMARY CARDS (Kartu Statistik) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">

        {{-- CARD 1: TOTAL REVENUE (DINAMIS) --}}
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition duration-300 group">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Total Revenue (This Month)</p>
                    <h3 class="text-2xl font-bold text-slate-800">
                        Rp {{ number_format($stats['revenue'] ?? 0, 0, ',', '.') }}
                    </h3>
                </div>
                <div class="p-2 bg-indigo-50 rounded-lg text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition">
                    <i class="fa-solid fa-sack-dollar text-xl"></i>
                </div>
            </div>

            {{-- LOGIKA PERSENTASE --}}
            @php
                $growth = $stats['revenue_growth'] ?? 0;
                $isPositive = $growth >= 0;
                $colorClass = $isPositive ? 'text-green-600 bg-green-50' : 'text-red-600 bg-red-50';
                $iconClass = $isPositive ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down';
            @endphp

            <div class="mt-4 flex items-center text-xs">
                <span class="{{ $colorClass }} px-2 py-0.5 rounded font-bold mr-2">
                    <i class="fa-solid {{ $iconClass }}"></i>
                    {{ $isPositive ? '+' : '' }}{{ number_format($growth, 1) }}%
                </span>
                <span class="text-slate-400">vs last month</span>
            </div>
        </div>

        {{-- CARD 2: ACTIVE PROJECTS --}}
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition duration-300 group">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Active Projects</p>
                    <h3 class="text-2xl font-bold text-slate-800">{{ $stats['active_projects'] ?? 0 }}</h3>
                </div>
                <div class="p-2 bg-blue-50 rounded-lg text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition">
                    <i class="fa-solid fa-briefcase text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs">
                <span class="text-blue-600 bg-blue-50 px-2 py-0.5 rounded font-bold mr-2">
                    On Progress
                </span>
                <span class="text-slate-400">Currently running</span>
            </div>
        </div>

        {{-- CARD 3: TOTAL PROJECTS --}}
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition duration-300 group">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Total Projects</p>
                    <h3 class="text-2xl font-bold text-slate-800">{{ $stats['total_projects'] ?? 0 }}</h3>
                </div>
                <div class="p-2 bg-amber-50 rounded-lg text-amber-600 group-hover:bg-amber-600 group-hover:text-white transition">
                    <i class="fa-solid fa-folder-open text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs">
                <span class="text-amber-600 bg-amber-50 px-2 py-0.5 rounded font-bold mr-2">
                    All Time
                </span>
                <span class="text-slate-400">Recorded projects</span>
            </div>
        </div>

        {{-- CARD 4: TOTAL CLIENTS --}}
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition duration-300 group">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Total Clients</p>
                    <h3 class="text-2xl font-bold text-slate-800">{{ $stats['total_clients'] ?? 0 }}</h3>
                </div>
                <div class="p-2 bg-emerald-50 rounded-lg text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition">
                    <i class="fa-solid fa-users text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs">
                <span class="text-slate-500">Active customer database</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">

        {{-- TABLE SECTION --}}
        <div class="xl:col-span-2 flex flex-col gap-6">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                    <div>
                        <h3 class="font-bold text-slate-800 text-base">Recent Transactions</h3>
                        <p class="text-xs text-slate-500">5 most recent incoming payments</p>
                    </div>
                    <a href="{{ route('transactions.index') }}" class="text-xs font-bold text-indigo-600 hover:underline">View All</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider font-semibold text-[11px]">
                            <tr>
                                <th class="px-6 py-4">Date / Invoice</th>
                                <th class="px-6 py-4">Project & Client</th>
                                <th class="px-6 py-4 text-right">Amount</th>
                                <th class="px-6 py-4 text-center">Status</th>
                                <th class="px-6 py-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            {{-- Loop Data dari Controller --}}
                            @forelse($recentTransactions as $trx)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex flex-col">
                                        <span class="font-bold text-slate-800">{{ \Carbon\Carbon::parse($trx->transaction_date)->format('d M Y') }}</span>
                                        <span class="text-xs text-slate-400 font-mono">{{ $trx->invoice_number }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col">
                                        <span class="font-bold text-slate-700 truncate max-w-[150px]">{{ $trx->project->title ?? 'Unknown' }}</span>
                                        <span class="text-xs text-slate-500 flex items-center gap-1">
                                            <i class="fa-regular fa-user text-[10px]"></i> {{ $trx->project->client->name ?? '-' }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right font-medium text-emerald-600">
                                    + Rp {{ number_format($trx->amount, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @php
                                        $statusClass = match($trx->status) {
                                            'verified' => 'bg-emerald-100 text-emerald-600',
                                            'rejected' => 'bg-red-100 text-red-600',
                                            default => 'bg-amber-100 text-amber-600',
                                        };
                                    @endphp
                                    <span class="px-2.5 py-1 text-[10px] font-bold rounded-full {{ $statusClass }} uppercase tracking-wide">
                                        {{ $trx->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('transactions.show', $trx->id) }}" class="text-slate-400 hover:text-indigo-600 transition px-2">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-slate-400">
                                    <i class="fa-solid fa-money-bill-transfer text-2xl mb-2 opacity-50"></i>
                                    <p>No recent transactions found.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- SIDEBAR SHORTCUTS --}}
        <div class="flex flex-col gap-6">
            {{-- Quick Create Banner --}}
            <div class="bg-gradient-to-br from-indigo-900 to-blue-800 rounded-2xl shadow-xl p-6 text-white relative overflow-hidden">
                <div class="absolute -top-6 -right-6 w-32 h-32 bg-white opacity-10 rounded-full blur-2xl"></div>
                <div class="absolute bottom-0 left-0 w-20 h-20 bg-indigo-400 opacity-20 rounded-full blur-xl"></div>

                <h3 class="font-bold text-lg relative z-10">Quick Estimate</h3>
                <p class="text-indigo-100 text-sm mt-1 relative z-10 mb-6 opacity-90">
                    Create a new price quote for clients instantly.
                </p>

                <a href="{{ route('projects.create') }}" class="flex items-center justify-center w-full bg-white text-indigo-900 font-bold py-3 rounded-xl hover:bg-indigo-50 shadow-lg transition relative z-10 group">
                    <i class="fa-solid fa-plus mr-2 group-hover:rotate-90 transition"></i> Create Project
                </a>
            </div>

            {{-- Shortcut Menu --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <h4 class="text-sm font-bold text-slate-700 mb-4 uppercase tracking-wide">menu shortcut</h4>
                <div class="space-y-3">
                    {{-- Add Client --}}
                    <a href="{{ route('clients.create') }}" class="flex items-center justify-between p-3 rounded-xl bg-slate-50 hover:bg-slate-100 transition group cursor-pointer border border-transparent hover:border-slate-200">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center">
                                <i class="fa-solid fa-user-plus text-xs"></i>
                            </div>
                            <span class="text-sm font-medium text-slate-700">Create Client</span>
                        </div>
                        <i class="fa-solid fa-chevron-right text-xs text-slate-400 group-hover:text-slate-600"></i>
                    </a>
                    <a href="{{  route('services.create') }}" class="flex items-center justify-between p-3 rounded-xl bg-slate-50 hover:bg-slate-100 transition group cursor-pointer border border-transparent hover:border-slate-200">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center">
                                <i class="fa-solid fa-tag text-xs"></i>
                            </div>
                            <span class="text-sm font-medium text-slate-700">Add Service</span>
                        </div>
                        <i class="fa-solid fa-chevron-right text-xs text-slate-400 group-hover:text-slate-600"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
@endsection
