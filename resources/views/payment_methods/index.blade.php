@extends('layout.app')
@section('title', 'Payment Methods')
@section('header_title', 'Payment Settings')

@section('content')
<div x-data="{ deleteModalOpen: false, deleteAction: '' }">

    @if(session('success'))
    <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center">
        <i class="fa-solid fa-check-circle mr-2"></i> {{ session('success') }}
    </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
            <div>
                <h3 class="font-bold text-slate-800 text-lg">Payment Methods</h3>
                <p class="text-sm text-slate-500">Manage bank accounts and payment instructions.</p>
            </div>
            <a href="{{ route('payment-methods.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl text-sm font-bold transition shadow-lg shadow-indigo-600/20 flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> Add New
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-500 uppercase font-semibold text-xs">
                    <tr>
                        <th class="px-6 py-4">Bank / Provider</th>
                        <th class="px-6 py-4">Account Number</th>
                        <th class="px-6 py-4">Holder Name</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($methods as $method)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="px-6 py-4 font-bold text-slate-800">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600">
                                    <i class="fa-solid fa-building-columns"></i>
                                </div>
                                {{ $method->bank_name }}
                            </div>
                        </td>
                        <td class="px-6 py-4 font-mono">{{ $method->account_number ?? '-' }}</td>
                        <td class="px-6 py-4">{{ $method->account_holder ?? '-' }}</td>
                        <td class="px-6 py-4 text-center">
                            @if($method->is_active)
                                <span class="bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded-full text-xs font-bold border border-emerald-200">Active</span>
                            @else
                                <span class="bg-slate-100 text-slate-500 px-2.5 py-1 rounded-full text-xs font-bold border border-slate-200">Inactive</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('payment-methods.edit', $method->id) }}" class="p-2 bg-amber-50 text-amber-600 rounded-lg hover:bg-amber-100 transition border border-amber-200">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <button @click="deleteModalOpen = true; deleteAction = '{{ route('payment-methods.destroy', $method->id) }}'" class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition border border-red-200">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-slate-400 italic">No payment methods found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- DELETE MODAL --}}
    <div x-show="deleteModalOpen" x-cloak class="fixed inset-0 z-[999] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6 text-center">
            <div class="mx-auto flex items-center justify-center h-14 w-14 rounded-full bg-red-100 mb-4"><i class="fa-solid fa-trash-can text-xl text-red-600"></i></div>
            <h3 class="text-lg font-bold text-slate-900">Delete Method?</h3>
            <p class="text-sm text-slate-500 mt-2">Are you sure? This action cannot be undone.</p>
            <div class="mt-6 flex gap-3">
                <button @click="deleteModalOpen = false" class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 font-medium">Cancel</button>
                <form method="POST" :action="deleteAction" class="w-full">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-full px-4 py-2.5 bg-red-600 text-white rounded-xl hover:bg-red-700 font-medium shadow-lg shadow-red-600/30">Delete</button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
