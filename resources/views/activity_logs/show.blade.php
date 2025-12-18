@extends('layout.app')
@section('title', 'Log Details')
@section('header_title', 'Activity Log Details')

@section('content')
<div class="max-w-4xl mx-auto">

    <a href="{{ route('activity-logs.index') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-indigo-600 mb-6 transition">
        <i class="fa-solid fa-arrow-left mr-2"></i> Back to Logs
    </a>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        {{-- Header --}}
        <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-start">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Log ID</p>
                <h3 class="font-mono text-slate-800 text-sm">{{ $log->id }}</h3>
            </div>
            <span class="px-3 py-1 bg-slate-800 text-white rounded-lg text-xs font-bold uppercase">
                {{ $log->action }}
            </span>
        </div>

        <div class="p-8 space-y-8">

            {{-- 1. Actor Information --}}
            <div>
                <h4 class="font-bold text-slate-800 mb-4 border-b border-slate-100 pb-2 flex items-center gap-2">
                    <i class="fa-solid fa-user-shield text-indigo-600"></i> Actor Information
                </h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-xs text-slate-400 font-bold uppercase mb-1">User Name</p>
                        <p class="font-medium text-slate-700">{{ $log->user->name ?? 'System / Deleted User' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 font-bold uppercase mb-1">Email Address</p>
                        <p class="text-slate-600">{{ $log->user->email ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 font-bold uppercase mb-1">IP Address</p>
                        <p class="font-mono text-slate-600 bg-slate-50 inline-block px-2 py-1 rounded border border-slate-200">{{ $log->ip_address ?? 'Unknown' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 font-bold uppercase mb-1">User Agent</p>
                        <p class="text-xs text-slate-500 break-all">{{ $log->user_agent ?? '-' }}</p>
                    </div>
                </div>
            </div>

            {{-- 2. Subject Information --}}
            @if($log->subject_type)
            <div>
                <h4 class="font-bold text-slate-800 mb-4 border-b border-slate-100 pb-2 flex items-center gap-2">
                    <i class="fa-solid fa-cube text-indigo-600"></i> Subject Information
                </h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-xs text-slate-400 font-bold uppercase mb-1">Model Type</p>
                        <p class="font-mono text-indigo-600 font-medium">{{ $log->subject_type }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 font-bold uppercase mb-1">Subject ID</p>
                        <p class="font-mono text-slate-600">{{ $log->subject_id }}</p>
                    </div>
                </div>

                {{-- If Description exists, show it --}}
                @if($log->description)
                <div class="mt-4">
                    <p class="text-xs text-slate-400 font-bold uppercase mb-1">Description / Changes</p>
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 text-sm text-slate-600 font-mono whitespace-pre-wrap">
                        {{ $log->description }}
                    </div>
                </div>
                @endif
            </div>
            @endif

            {{-- 3. Timestamp --}}
            <div>
                <h4 class="font-bold text-slate-800 mb-4 border-b border-slate-100 pb-2 flex items-center gap-2">
                    <i class="fa-regular fa-clock text-indigo-600"></i> Timestamp
                </h4>
                <div class="flex gap-8">
                    <div>
                        <p class="text-xs text-slate-400 font-bold uppercase mb-1">Occurred At</p>
                        <p class="text-slate-700">{{ $log->created_at->format('l, d F Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 font-bold uppercase mb-1">Time</p>
                        <p class="text-slate-700">{{ $log->created_at->format('H:i:s') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 font-bold uppercase mb-1">Relative</p>
                        <p class="text-slate-700">{{ $log->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
