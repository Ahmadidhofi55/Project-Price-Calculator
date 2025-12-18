@extends('layout.app')
@section('title', 'Project Details')
@section('header_title', 'Project Details')

@section('content')
    {{-- ALPINE STATE: Manages Delete Modal & Payment Modal --}}
    <div x-data="{ deleteModalOpen: false, deleteAction: '', paymentModalOpen: false }">

        {{-- ALERTS --}}
        @if (session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center shadow-sm">
                <i class="fa-solid fa-check-circle mr-2"></i> {{ session('success') }}
            </div>
        @endif

        {{-- ERROR ALERT (Jika validasi gagal) --}}
        @if ($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- HEADER NAVIGATION --}}
        <div class="flex items-center justify-between mb-6">
            <a href="{{ route('projects.index') }}"
                class="text-slate-500 hover:text-indigo-600 font-medium text-sm transition">
                <i class="fa-solid fa-arrow-left mr-2"></i> Back to Projects
            </a>
            <div class="flex gap-2">
                <a href="{{ route('projects.edit', $project->id) }}"
                    class="bg-white border border-slate-300 text-slate-700 px-4 py-2 rounded-lg text-sm font-bold hover:bg-slate-50 transition">
                    <i class="fa-solid fa-pen-to-square mr-2"></i> Edit Project Info
                </a>
                <a href="{{ route('projects.invoice', $project->id) }}" target="_blank"
                    class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-600/20 inline-flex items-center">
                    <i class="fa-solid fa-print mr-2"></i> Print Invoice
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

            {{-- LEFT COLUMN: INFO & ITEMS --}}
            <div class="xl:col-span-2 space-y-6">

                {{-- 1. HEADER CARD (Project Info) --}}
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-4 opacity-10">
                        <i class="fa-solid fa-file-invoice text-8xl text-indigo-600"></i>
                    </div>

                    <div class="relative z-10">
                        <div class="flex items-center gap-3 mb-1">
                            {{-- Dynamic Status Badge --}}
                            @php
                                $statusColors = [
                                    'cart' => 'bg-slate-100 text-slate-600 border-slate-200',
                                    'deal' => 'bg-blue-100 text-blue-700 border-blue-200',
                                    'processing' => 'bg-indigo-100 text-indigo-700 border-indigo-200',
                                    'done' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                    'cancel' => 'bg-red-100 text-red-700 border-red-200',
                                ];
                            @endphp
                            <span
                                class="px-2 py-0.5 rounded text-[10px] font-bold uppercase border {{ $statusColors[$project->project_status] ?? 'bg-slate-100' }}">
                                {{ $project->project_status }}
                            </span>
                            <h2 class="text-2xl font-bold text-slate-800">{{ $project->title }}</h2>
                        </div>
                        <p class="text-sm text-slate-500 font-mono mb-4">{{ $project->project_code }}</p>

                        <div class="grid grid-cols-2 md:grid-cols-3 gap-6 text-sm border-t border-slate-100 pt-4">
                            <div>
                                <p class="text-xs text-slate-400 uppercase font-bold mb-1">Client</p>
                                <div class="flex items-center gap-2">
                                    <div
                                        class="w-6 h-6 rounded-full bg-slate-100 flex items-center justify-center text-xs font-bold text-slate-500">
                                        <i class="fa-solid fa-user"></i>
                                    </div>
                                    <span class="font-bold text-slate-700">{{ $project->client->name }}</span>
                                </div>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400 uppercase font-bold mb-1">Start Date</p>
                                <p class="font-medium text-slate-700">{{ $project->start_date?->format('d M Y') }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400 uppercase font-bold mb-1">Deadline</p>
                                <p
                                    class="font-medium {{ $project->deadline && $project->deadline < now() ? 'text-red-500' : 'text-slate-700' }}">
                                    {{ $project->deadline ? $project->deadline->format('d M Y') : '-' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 2. ITEMS TABLE --}}
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="p-4 border-b border-slate-100 bg-slate-50/30 flex justify-between items-center">
                        <h3 class="font-bold text-slate-700 text-sm">Project Items (Services)</h3>
                        <span class="text-xs text-slate-500">{{ $project->items->count() }} items</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-slate-600">
                            <thead class="bg-slate-50 text-slate-500 text-xs uppercase font-semibold">
                                <tr>
                                    <th class="px-6 py-3">Item Description</th>
                                    <th class="px-6 py-3 text-right">Price</th>
                                    <th class="px-6 py-3 text-center">Qty</th>
                                    <th class="px-6 py-3 text-right">Subtotal</th>
                                    <th class="px-6 py-3 text-center w-24">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($project->items as $item)
                                    <tr class="hover:bg-indigo-50/30 transition group">
                                        <td class="px-6 py-4">
                                            <p class="font-bold text-slate-700">{{ $item->item_name }}</p>
                                            @if ($item->notes)
                                                <p class="text-xs text-slate-400 mt-0.5"><i
                                                        class="fa-solid fa-note-sticky mr-1"></i> {{ $item->notes }}</p>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-right font-medium">Rp
                                            {{ number_format($item->price_at_deal, 0, ',', '.') }}</td>
                                        <td class="px-6 py-4 text-center">
                                            <span
                                                class="bg-slate-100 text-slate-600 px-2 py-1 rounded text-xs font-bold">{{ $item->quantity }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-right font-bold text-slate-800">Rp
                                            {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                        <td class="px-6 py-4 text-center">
                                            <div class="flex justify-center gap-2">
                                                <a href="{{ route('projects.items.edit', $item->id) }}"
                                                    class="text-amber-500 hover:text-amber-700 p-1" title="Edit Item">
                                                    <i class="fa-solid fa-pen"></i>
                                                </a>
                                                <button
                                                    @click="deleteModalOpen = true; deleteAction = '{{ route('projects.items.destroy', $item->id) }}'"
                                                    class="text-red-400 hover:text-red-600 p-1" title="Delete Item">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5"
                                            class="px-6 py-10 text-center text-slate-400 italic bg-slate-50/50">
                                            <i class="fa-solid fa-basket-shopping text-2xl mb-2 opacity-50"></i>
                                            <p>No items added yet. Add one below.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-slate-50 border-t border-slate-200">
                                <tr>
                                    <td colspan="3"
                                        class="px-6 py-4 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">
                                        Grand Total</td>
                                    <td class="px-6 py-4 text-right text-lg font-bold text-emerald-600">
                                        Rp {{ number_format($project->grand_total, 0, ',', '.') }}
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                {{-- 3. ADD ITEM FORM (INLINE) --}}
                <div
                    class="bg-slate-50 rounded-2xl border-2 border-dashed border-slate-300 p-6 hover:border-indigo-300 transition-colors">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="bg-indigo-600 text-white w-6 h-6 rounded-full flex items-center justify-center text-xs">
                            <i class="fa-solid fa-plus"></i>
                        </div>
                        <h4 class="font-bold text-slate-700">Add New Item</h4>
                    </div>

                    <form action="{{ route('projects.items.store', $project->id) }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                            <div class="md:col-span-4">
                                <label class="block text-xs font-bold text-slate-400 mb-1">Load Service (Optional)</label>
                                <select id="serviceSelect" name="service_id" onchange="fillService()"
                                    class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:ring-indigo-500 focus:border-indigo-500 bg-white">
                                    <option value="">-- Custom Item --</option>
                                    @if(isset($services))
                                        @foreach ($services as $svc)
                                            <option value="{{ $svc->id }}" data-name="{{ $svc->service_name }}"
                                                data-price="{{ $svc->base_price }}">
                                                {{ $svc->service_name }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="md:col-span-4">
                                <label class="block text-xs font-bold text-slate-400 mb-1">Item Name *</label>
                                <input type="text" name="item_name" id="item_name" required
                                    class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm"
                                    placeholder="e.g. Website Design">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-slate-400 mb-1">Price *</label>
                                <input type="number" name="price_at_deal" id="price_at_deal" required min="0"
                                    class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm" placeholder="0">
                            </div>
                            <div class="md:col-span-1">
                                <label class="block text-xs font-bold text-slate-400 mb-1">Qty *</label>
                                <input type="number" name="quantity" value="1" required min="1"
                                    class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm text-center">
                            </div>
                            <div class="md:col-span-1 flex items-end">
                                <button type="submit"
                                    class="w-full bg-indigo-600 text-white h-[38px] rounded-lg font-bold text-sm hover:bg-indigo-700 transition shadow-lg shadow-indigo-600/20">
                                    Add
                                </button>
                            </div>
                            <div class="md:col-span-12">
                                <input type="text" name="notes"
                                    class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm"
                                    placeholder="Optional notes for this item...">
                            </div>
                        </div>
                    </form>
                </div>

            </div>

            {{-- RIGHT COLUMN: FINANCIAL & HISTORY --}}
            <div class="xl:col-span-1 space-y-6">

                {{-- FINANCIAL SUMMARY CARD --}}
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden sticky top-6">
                    <div class="p-6 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="font-bold text-slate-800">Financial Overview</h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-slate-500">Subtotal</span>
                            <span class="font-medium text-slate-700">Rp
                                {{ number_format($project->grand_total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-slate-500">Total Paid</span>
                            <span class="font-bold text-green-600">- Rp
                                {{ number_format($project->total_paid, 0, ',', '.') }}</span>
                        </div>
                        <div class="pt-4 border-t border-slate-100 flex justify-between items-center">
                            <span class="font-bold text-slate-800 text-lg">Balance Due</span>
                            <span class="font-bold text-indigo-600 text-lg">
                                Rp {{ number_format($project->grand_total - $project->total_paid, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="bg-amber-50 text-amber-700 text-xs p-3 rounded-lg border border-amber-100 mt-2">
                            <i class="fa-solid fa-circle-info mr-1"></i> Payment Status:
                            <strong>{{ strtoupper($project->payment_status) }}</strong>
                        </div>
                    </div>
                    <div class="p-4 bg-slate-50 border-t border-slate-100 space-y-2">
                        <button @click="paymentModalOpen = true"
                            class="w-full py-2.5 bg-indigo-600 text-white font-bold rounded-xl text-sm hover:bg-indigo-700 transition shadow-lg shadow-indigo-600/20">
                            <i class="fa-solid fa-money-bill-wave mr-2"></i> Record Payment
                        </button>
                        <button
                            class="w-full py-2.5 bg-red-50 border border-red-100 text-red-600 font-bold rounded-xl text-sm hover:bg-red-100 transition"
                            @click="deleteModalOpen = true; deleteAction = '{{ route('projects.destroy', $project->id) }}'">
                            Delete Project
                        </button>
                    </div>
                </div>

                {{-- TRANSACTION HISTORY CARD (TABEL RIWAYAT TRANSAKSI) --}}
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="p-4 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="font-bold text-slate-700 text-sm">Payment History</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-slate-500">
                                <tr>
                                    <th class="px-4 py-2">Date</th>
                                    <th class="px-4 py-2">Method</th>
                                    <th class="px-4 py-2 text-right">Amount</th>
                                    <th class="px-4 py-2 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($project->transactions as $trx)
                                    <tr>
                                        <td class="px-4 py-3 text-slate-500">
                                            {{ \Carbon\Carbon::parse($trx->transaction_date)->format('d/m/y') }}
                                        </td>
                                        <td class="px-4 py-3 font-medium text-slate-700">
                                            {{ $trx->paymentMethod->bank_name ?? 'Unknown' }}
                                            <div class="text-[10px] text-slate-400 font-normal">
                                                {{ $trx->payment_type ?? '' }}</div>
                                        </td>
                                        <td class="px-4 py-3 text-right font-bold text-green-600">
                                            + Rp {{ number_format($trx->amount, 0, ',', '.') }}
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            @if($trx->status == 'verified')
                                                <i class="fa-solid fa-check-circle text-emerald-500" title="Verified"></i>
                                            @elseif($trx->status == 'rejected')
                                                <i class="fa-solid fa-circle-xmark text-red-500" title="Rejected"></i>
                                            @else
                                                <i class="fa-regular fa-clock text-amber-500" title="Pending"></i>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-6 text-center text-slate-400 italic">No payments
                                            recorded.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>

        {{-- MODAL 1: DELETE CONFIRMATION --}}
        <div x-show="deleteModalOpen" x-cloak
            class="fixed inset-0 z-[999] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
            <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6 text-center">
                <div class="mx-auto flex items-center justify-center h-14 w-14 rounded-full bg-red-100 mb-4"><i
                        class="fa-solid fa-trash-can text-xl text-red-600"></i></div>
                <h3 class="text-lg font-bold text-slate-900">Confirm Deletion</h3>
                <p class="text-sm text-slate-500 mt-2">Are you sure? This action cannot be undone.</p>
                <div class="mt-6 flex gap-3">
                    <button @click="deleteModalOpen = false"
                        class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 font-medium">Cancel</button>
                    <form method="POST" :action="deleteAction" class="w-full">
                        @csrf @method('DELETE')
                        <button type="submit"
                            class="w-full px-4 py-2.5 bg-red-600 text-white rounded-xl hover:bg-red-700 font-medium shadow-lg shadow-red-600/30">Delete</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- MODAL 2: RECORD PAYMENT (TRANSAKSI) --}}
        <div x-show="paymentModalOpen" x-cloak
            class="fixed inset-0 z-[999] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
            <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6" @click.away="paymentModalOpen = false">
                <div class="flex justify-between items-center mb-4 border-b border-slate-100 pb-4">
                    <h3 class="text-lg font-bold text-slate-800">Record New Payment</h3>
                    <button @click="paymentModalOpen = false" class="text-slate-400 hover:text-slate-600"><i
                            class="fa-solid fa-times"></i></button>
                </div>

                {{-- FORM Mengarah ke TransactionController - DENGAN MULTIPART --}}
                <form action="{{ route('projects.transactions.store', $project->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="space-y-4">
                        {{-- Date --}}
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Date</label>
                            <input type="date" name="transaction_date" value="{{ date('Y-m-d') }}" required
                                class="w-full px-4 py-2 rounded-xl border border-slate-300">
                        </div>

                        {{-- Payment Type --}}
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Payment Type</label>
                            <select name="payment_type" required
                                class="w-full px-4 py-2 rounded-xl border border-slate-300 bg-white">
                                <option value="Down Payment">Down Payment (DP)</option>
                                <option value="Installment">Installment (Cicilan/Termin)</option>
                                <option value="Full Payment">Full Payment (Pelunasan)</option>
                                <option value="Add-on">Add-on / Tambahan</option>
                            </select>
                        </div>

                        {{-- Amount --}}
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Amount (Rp)</label>
                            <input type="number" name="amount" required min="1"
                                class="w-full px-4 py-2 rounded-xl border border-slate-300 font-bold text-slate-700 focus:ring-indigo-500"
                                placeholder="e.g. 1000000">
                        </div>

                        {{-- Method (DINAMIS DARI DATABASE) --}}
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Payment Method</label>
                            <select name="payment_method_id" required
                                class="w-full px-4 py-2 rounded-xl border border-slate-300 bg-white">
                                <option value="">-- Select Method --</option>
                                @if (isset($paymentMethods))
                                    @foreach ($paymentMethods as $method)
                                        <option value="{{ $method->id }}">
                                            {{ $method->bank_name }}
                                            @if ($method->account_number)
                                                ({{ $method->account_number }})
                                            @endif
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        {{-- Proof Image (NEW) --}}
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Proof of Transfer (Optional)</label>
                            <input type="file" name="proof_image" accept="image/*" class="block w-full text-sm text-slate-500
                                file:mr-4 file:py-2 file:px-4
                                file:rounded-full file:border-0
                                file:text-sm file:font-semibold
                                file:bg-indigo-50 file:text-indigo-700
                                hover:file:bg-indigo-100 transition
                            ">
                            <p class="text-[10px] text-slate-400 mt-1">Max file size: 2MB (JPG, PNG)</p>
                        </div>

                        {{-- Description --}}
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Notes (Optional)</label>
                            <textarea name="description" rows="2" class="w-full px-4 py-2 rounded-xl border border-slate-300"
                                placeholder="e.g. DP Tahap 1"></textarea>
                        </div>
                    </div>

                    <div class="mt-6 flex gap-3">
                        <button type="button" @click="paymentModalOpen = false"
                            class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 font-medium">Cancel</button>
                        <button type="submit"
                            class="w-full px-4 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 font-bold shadow-lg shadow-indigo-600/20">Save
                            Payment</button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    {{-- SCRIPT: Auto Fill Service Data --}}
    <script>
        function fillService() {
            const select = document.getElementById('serviceSelect');
            const selected = select.options[select.selectedIndex];

            if (selected.value) {
                document.getElementById('item_name').value = selected.getAttribute('data-name');
                document.getElementById('price_at_deal').value = selected.getAttribute('data-price');
            } else {
                document.getElementById('item_name').value = '';
                document.getElementById('price_at_deal').value = '';
            }
        }
    </script>
@endsection
