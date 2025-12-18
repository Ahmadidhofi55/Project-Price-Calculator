@extends('layout.auth')

@section('title', 'Login | Prject Calculator Price By Ornot Group')

@section('content')
    <div class="max-w-md w-full bg-white rounded-2xl shadow-2xl overflow-hidden border border-slate-100 transform transition-all hover:scale-[1.005]">
        <div class="bg-indigo-600 p-8 text-center relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-full bg-white/5 opacity-30 transform -skew-y-12 origin-bottom-left pointer-events-none"></div>

            <div class="relative z-10">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-white/20 mb-4 backdrop-blur-sm shadow-inner ring-1 ring-white/30">
                    <i class="fa-solid fa-file-invoice-dollar text-3xl text-white"></i>
                </div>
                <h2 class="text-2xl font-bold text-white tracking-tight font-sans">Project Calculator Price</h2>
                <p class="text-indigo-100 text-sm mt-2 font-medium">Calculate COGS, Margin & Create Invoice</p>
            </div>
        </div>
        <div class="p-8 pt-10">
            @if ($errors->any())
                <div class="mb-6 bg-rose-50 border-l-4 border-rose-500 p-4 rounded-r-lg flex items-start shadow-sm">
                    <div class="flex-shrink-0 pt-0.5">
                        <i class="fa-solid fa-triangle-exclamation text-rose-500"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-bold text-rose-800">Access Denied</h3>
                        <p class="text-xs text-rose-600 mt-1">{{ $errors->first() }}</p>
                    </div>
                </div>
            @endif

            <form action="{{ route('login.perform') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">Email Administrator</label>
                    <div class="relative group">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600 transition-colors">
                            <i class="fa-solid fa-user-tie"></i>
                        </span>
                        <input type="email" name="email" id="email" required autofocus
                            class="block w-full pl-11 pr-3 py-3 border border-slate-300 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all shadow-sm sm:text-sm"
                            placeholder="admin@kalkulator.com" value="{{ old('email') }}">
                    </div>
                </div>
                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">Password</label>
                    <div class="relative group">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600 transition-colors">
                            <i class="fa-solid fa-key"></i>
                        </span>
                        <input type="password" name="password" id="password" required
                            class="block w-full pl-11 pr-3 py-3 border border-slate-300 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all shadow-sm sm:text-sm"
                            placeholder="••••••••••••">
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox"
                            class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-slate-300 rounded cursor-pointer">
                        <label for="remember" class="ml-2 block text-sm text-slate-600 cursor-pointer select-none">
                            Remember Me
                        </label>
                    </div>
                </div>
                <button type="submit"
                    class="w-full flex justify-center items-center gap-3 py-3.5 px-4 border border-transparent rounded-xl shadow-lg shadow-indigo-200 text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all duration-200 transform hover:-translate-y-0.5">
                    <i class="fa-solid fa-calculator"></i>
                   Login
                </button>
            </form>
        </div>

        {{-- Footer --}}
        <div class="bg-slate-50 px-8 py-5 border-t border-slate-100 text-center">
            <p class="text-xs font-medium text-slate-400">
                &copy; {{ date('Y') }} Project Calculator  System. <br>
                <span class="text-slate-300">Secure Single Access Environment</span>
            </p>
        </div>
    </div>
@endsection
