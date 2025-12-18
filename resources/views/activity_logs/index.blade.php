@extends('layout.app')
@section('title', 'Activity Logs')
@section('header_title', 'System Activity Logs')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

    {{-- Header --}}
    <div class="p-6 border-b border-slate-100 bg-slate-50/50">
        <h3 class="font-bold text-slate-800 text-lg">Activity History</h3>
        <p class="text-sm text-slate-500">Track all user actions and system events.</p>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50 text-slate-500 uppercase font-semibold text-xs">
                <tr>
                    <th class="px-6 py-4">Date & Time</th>
                    <th class="px-6 py-4">User</th>
                    <th class="px-6 py-4">Action</th>
                    <th class="px-6 py-4">Subject (Module)</th>
                    <th class="px-6 py-4">IP Address</th>
                    <th class="px-6 py-4 text-center">Details</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($logs as $log)
                <tr class="hover:bg-slate-50/50 transition">

                    {{-- Date --}}
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex flex-col">
                            <span class="font-medium text-slate-700">{{ $log->created_at->format('d M Y') }}</span>
                            <span class="text-xs text-slate-400">{{ $log->created_at->format('H:i:s') }}</span>
                        </div>
                    </td>

                    {{-- User --}}
                    <td class="px-6 py-4">
                        @if($log->user)
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-indigo-100 flex items-center justify-center text-xs font-bold text-indigo-600">
                                    {{ substr($log->user->name, 0, 1) }}
                                </div>
                                <span class="font-bold text-slate-700">{{ $log->user->name }}</span>
                            </div>
                        @else
                            <span class="text-slate-400 italic">System / Deleted User</span>
                        @endif
                    </td>

                    {{-- Action --}}
                    <td class="px-6 py-4">
                        @php
                            $actionColor = match(strtolower($log->action)) {
                                'created', 'create' => 'text-emerald-600 bg-emerald-50 border-emerald-100',
                                'updated', 'update' => 'text-amber-600 bg-amber-50 border-amber-100',
                                'deleted', 'delete' => 'text-red-600 bg-red-50 border-red-100',
                                'login' => 'text-blue-600 bg-blue-50 border-blue-100',
                                default => 'text-slate-600 bg-slate-50 border-slate-100',
                            };
                        @endphp
                        <span class="px-2.5 py-1 rounded-md text-xs font-bold border {{ $actionColor }} uppercase">
                            {{ $log->action }}
                        </span>
                    </td>

                    {{-- Subject (Polymorphic) --}}
                    <td class="px-6 py-4">
                        @if($log->subject_type)
                            <span class="font-mono text-xs text-indigo-600 bg-indigo-50 px-2 py-1 rounded">
                                {{ class_basename($log->subject_type) }}
                                <span class="text-slate-400">#{{ substr($log->subject_id, 0, 5) }}</span>
                            </span>
                        @else
                            <span class="text-slate-400">-</span>
                        @endif
                    </td>

                    {{-- IP Address --}}
                    <td class="px-6 py-4 font-mono text-xs text-slate-500">
                        {{ $log->ip_address ?? '-' }}
                    </td>

                    {{-- Button --}}
                    <td class="px-6 py-4 text-center">
                        <a href="{{ route('activity-logs.show', $log->id) }}" class="text-slate-400 hover:text-indigo-600 transition">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-slate-400 italic">
                        <i class="fa-solid fa-history text-2xl mb-2 opacity-30"></i>
                        <p>No activity logs found.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($logs->hasPages())
    <div class="p-4 border-t border-slate-100">
        {{ $logs->links() }}
    </div>
    @endif
</div>
@endsection
