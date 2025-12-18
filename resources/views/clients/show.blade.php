@extends('layout.app')

@section('title', 'Client Details')
@section('header_title', 'Client Profile')

@section('content')
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- LEFT COLUMN: Client Info --}}
        <div class="xl:col-span-1">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden h-full">
                <div class="p-8 flex flex-col items-center text-center border-b border-slate-100 bg-slate-50/50">
                    <div class="h-24 w-24 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 mb-4 text-3xl font-bold border-4 border-white shadow-md">
                        {{ substr($client->name, 0, 1) }}
                    </div>
                    <h2 class="text-xl font-bold text-slate-800">{{ $client->name }}</h2>
                    <p class="text-sm text-slate-500 mt-1">Client ID: {{ substr($client->id, 0, 8) }}</p>

                    <div class="flex gap-2 mt-4">
                        <a href="{{ route('clients.edit', $client->id) }}" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                            Edit Profile
                        </a>
                        <form action="{{ route('clients.destroy', $client->id) }}" method="POST" onsubmit="return confirm('Delete this client?');">
                            @csrf
                            @method('DELETE')
                            <button class="px-4 py-2 bg-white border border-slate-200 text-red-600 text-sm font-medium rounded-lg hover:bg-red-50 transition">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>

                <div class="p-6 space-y-4">
                    <h4 class="text-sm font-bold text-slate-900 uppercase tracking-wide border-b border-slate-100 pb-2">Contact Info</h4>

                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center text-slate-500 shrink-0">
                            <i class="fa-regular fa-envelope"></i>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500">Email Address</p>
                            <p class="text-sm font-medium text-slate-800">{{ $client->email ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center text-slate-500 shrink-0">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500">Phone Number</p>
                            <p class="text-sm font-medium text-slate-800">{{ $client->phone ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center text-slate-500 shrink-0">
                            <i class="fa-solid fa-map-location-dot"></i>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500">Address</p>
                            <p class="text-sm font-medium text-slate-800">{{ $client->address ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center text-slate-500 shrink-0">
                            <i class="fa-regular fa-calendar"></i>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500">Joined Date</p>
                            <p class="text-sm font-medium text-slate-800">{{ $client->created_at->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT COLUMN: Project History --}}
        <div class="xl:col-span-2 space-y-6">

            {{-- Stats Row --}}
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
                    <p class="text-xs text-slate-500 font-bold uppercase">Total Projects</p>
                    <h3 class="text-2xl font-bold text-indigo-600 mt-1">{{ $client->projects->count() }}</h3>
                </div>
                <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
                    <p class="text-xs text-slate-500 font-bold uppercase">Active Projects</p>
                    <h3 class="text-2xl font-bold text-blue-600 mt-1">
                        {{ $client->projects->whereIn('project_status', ['processing', 'deal'])->count() }}
                    </h3>
                </div>
                <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
                    <p class="text-xs text-slate-500 font-bold uppercase">Total Value</p>
                    <h3 class="text-2xl font-bold text-green-600 mt-1">
                        Rp {{ number_format($client->projects->sum('grand_total'), 0, ',', '.') }}
                    </h3>
                </div>
            </div>

            {{-- Projects Table --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="font-bold text-slate-800">Project History</h3>
                    <a href="{{ route('projects.create') }}" class="text-xs font-medium bg-indigo-50 text-indigo-600 px-3 py-1.5 rounded-lg hover:bg-indigo-100 transition">
                        + New Project
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider font-semibold text-xs">
                            <tr>
                                <th class="px-6 py-4">Project Title</th>
                                <th class="px-6 py-4">Date</th>
                                <th class="px-6 py-4">Value</th>
                                <th class="px-6 py-4 text-center">Status</th>
                                <th class="px-6 py-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($client->projects as $project)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="px-6 py-4 font-medium text-slate-800">{{ $project->title }}</td>
                                <td class="px-6 py-4 text-slate-500">{{ $project->created_at->format('d M Y') }}</td>
                                <td class="px-6 py-4 font-medium">Rp {{ number_format($project->grand_total, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-2 py-1 rounded text-xs font-bold uppercase bg-slate-100 text-slate-600">
                                        {{ $project->project_status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('projects.show', $project->id) }}" class="text-indigo-600 hover:underline">View</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-slate-400 italic">
                                    No projects created for this client yet.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
@endsection
