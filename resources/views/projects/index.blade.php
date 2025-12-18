@extends('layout.app')
@section('title', 'Projects')
@section('header_title', 'Projects & Quotes')

@section('content')
<div x-data="{ deleteModalOpen: false, deleteAction: '' }">

    {{-- Alert --}}
    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl relative flex items-center">
            <i class="fa-solid fa-check-circle mr-2"></i> {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        {{-- Header --}}
        <div class="p-6 border-b border-slate-100 flex flex-col md:flex-row justify-between items-center gap-4 bg-slate-50/50">
            <div>
                <h3 class="font-bold text-slate-800 text-lg">Project List</h3>
                <p class="text-sm text-slate-500">Manage estimates, invoices, and active jobs.</p>
            </div>
            <a href="{{ route('projects.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl text-sm font-medium transition shadow-lg shadow-indigo-600/20 flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> New Project
            </a>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider font-semibold text-xs">
                    <tr>
                        <th class="px-6 py-4 w-10 text-center">#</th>
                        <th class="px-6 py-4">Project Title</th>
                        <th class="px-6 py-4">Client</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-center">Payment</th>
                        <th class="px-6 py-4 text-right">Grand Total</th>
                        <th class="px-6 py-4 text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($projects as $key => $project)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="px-6 py-4 text-center font-medium text-slate-400">{{ $projects->firstItem() + $key }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('projects.show', $project->id) }}" class="font-bold text-slate-800 block text-base hover:text-indigo-600 transition">{{ $project->title }}</a>
                            <span class="text-xs text-slate-400 font-mono">{{ $project->project_code }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-medium text-slate-700">{{ $project->client->name ?? 'Unknown' }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @php
                                $statusClass = match($project->project_status) {
                                    'cart' => 'bg-slate-100 text-slate-500 border-slate-200',
                                    'deal' => 'bg-blue-100 text-blue-700 border-blue-200',
                                    'processing' => 'bg-indigo-100 text-indigo-700 border-indigo-200',
                                    'done' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                    'cancel' => 'bg-red-100 text-red-700 border-red-200',
                                    default => 'bg-slate-100 text-slate-500'
                                };
                            @endphp
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase border {{ $statusClass }}">
                                {{ $project->project_status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($project->payment_status == 'paid')
                                <span class="text-green-600 font-bold text-xs"><i class="fa-solid fa-check mr-1"></i> Paid</span>
                            @elseif($project->payment_status == 'partial')
                                <span class="text-amber-600 font-bold text-xs">Partial</span>
                            @else
                                <span class="text-slate-400 text-xs">Unpaid</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right font-bold text-emerald-600">
                            Rp {{ number_format($project->grand_total, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('projects.show', $project->id) }}" class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition border border-blue-200" title="View Details">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="{{ route('projects.edit', $project->id) }}" class="p-2 bg-amber-50 text-amber-600 rounded-lg hover:bg-amber-100 transition border border-amber-200" title="Edit Info">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <button @click="deleteModalOpen = true; deleteAction = '{{ route('projects.destroy', $project->id) }}'" class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition border border-red-200" title="Delete">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fa-solid fa-folder-open text-4xl mb-3 text-slate-300"></i>
                                <p>No projects found.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-6 border-t border-slate-100 bg-slate-50/30">
            {{ $projects->links() }}
        </div>
    </div>

    {{-- Delete Modal --}}
    <div x-show="deleteModalOpen" x-cloak class="fixed inset-0 z-[999] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6 text-center">
            <div class="mx-auto flex items-center justify-center h-14 w-14 rounded-full bg-red-100 mb-4"><i class="fa-solid fa-trash-can text-xl text-red-600"></i></div>
            <h3 class="text-lg font-bold text-slate-900">Delete Project?</h3>
            <p class="text-sm text-slate-500 mt-2">This will remove the project and all its items permanently.</p>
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
