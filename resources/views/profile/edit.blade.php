@extends('layout.app')
@section('title', 'Edit Profile')
@section('header_title', 'Account Settings')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center shadow-sm">
        <i class="fa-solid fa-check-circle mr-2"></i> {{ session('success') }}
    </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 bg-slate-50/50">
            <h3 class="font-bold text-slate-800 text-lg">Profile Information</h3>
        </div>
        <form action="{{ route('profile.update', $user->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf @method('PATCH')

            <div x-data="{ photoName: null, photoPreview: null }" class="flex flex-col md:flex-row gap-6 items-center md:items-start">
                <div class="shrink-0 relative group">
                    <div x-show="! photoPreview" class="h-24 w-24 rounded-full bg-slate-200 flex items-center justify-center text-2xl font-bold text-slate-500 overflow-hidden border-4 border-white shadow-md">
                        @if($user->avatar)
                            <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                        @else
                            {{ substr($user->name, 0, 1) }}
                        @endif
                    </div>
                    <div x-show="photoPreview" style="display: none;">
                        <span class="block rounded-full w-24 h-24 bg-cover bg-no-repeat bg-center border-4 border-white shadow-md"
                              :style="'background-image: url(\'' + photoPreview + '\');'">
                        </span>
                    </div>
                    <input type="file" name="avatar" class="hidden" x-ref="photo"
                           x-on:change="
                                    photoName = $refs.photo.files[0].name;
                                    const reader = new FileReader();
                                    reader.onload = (e) => { photoPreview = e.target.result; };
                                    reader.readAsDataURL($refs.photo.files[0]);
                           " />
                    <button type="button" x-on:click.prevent="$refs.photo.click()"
                            class="absolute bottom-0 right-0 bg-white border border-slate-200 p-1.5 rounded-full shadow-sm text-slate-600 hover:text-indigo-600 transition">
                        <i class="fa-solid fa-camera"></i>
                    </button>
                </div>

                <div class="flex-1 w-full space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Full Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-3 rounded-xl border border-slate-300">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Email Address</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-4 py-3 rounded-xl border border-slate-300">
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2.5 rounded-xl font-bold hover:bg-indigo-700 shadow-lg shadow-indigo-600/20">Save Profile</button>
            </div>
        </form>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 bg-slate-50/50">
            <h3 class="font-bold text-slate-800 text-lg">Update Password</h3>
        </div>
        <form action="{{ route('profile.password', $user->id) }}" method="POST" class="p-6 space-y-6">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Current Password</label>
                <input type="password" name="current_password" required class="w-full px-4 py-3 rounded-xl border border-slate-300">
                @error('current_password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">New Password</label>
                    <input type="password" name="password" required class="w-full px-4 py-3 rounded-xl border border-slate-300">
                    @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Confirm Password</label>
                    <input type="password" name="password_confirmation" required class="w-full px-4 py-3 rounded-xl border border-slate-300">
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="bg-slate-800 text-white px-6 py-2.5 rounded-xl font-bold hover:bg-slate-700 shadow-lg shadow-slate-800/20">Change Password</button>
            </div>
        </form>
    </div>

</div>
@endsection
