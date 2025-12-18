@extends('layout.app')
@section('title', 'Company Settings')
@section('header_title', 'Application Settings')

@section('content')
<div class="max-w-4xl mx-auto">

    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center shadow-sm">
            <i class="fa-solid fa-check-circle mr-2"></i> {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="space-y-6">

            {{-- SECTION 1: BRANDING --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="font-bold text-slate-800 text-lg">Company Branding</h3>
                    <p class="text-sm text-slate-500">Logo and Name used in Invoices.</p>
                </div>
                <div class="p-6 space-y-6">
                    {{-- Logo --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Company Logo</label>
                        <div class="flex items-center gap-6">
                            <div class="w-24 h-24 rounded-lg border border-slate-200 p-2 bg-slate-50 flex items-center justify-center overflow-hidden">
                                @if(isset($settings['company_logo']))
                                    <img src="{{ asset('storage/' . $settings['company_logo']) }}" alt="Logo" class="w-full h-full object-contain">
                                @else
                                    <i class="fa-regular fa-image text-3xl text-slate-300"></i>
                                @endif
                            </div>
                            <div class="flex-1">
                                <input type="file" name="company_logo" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                                <p class="text-xs text-slate-400 mt-2">Recommended: 300x300px (PNG/JPG).</p>
                            </div>
                        </div>
                    </div>

                    {{-- Name --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Company Name</label>
                        <input type="text" name="company_name" value="{{ $settings['company_name'] ?? '' }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-indigo-500 focus:border-indigo-500" placeholder="e.g. My Creative Agency">
                    </div>
                </div>
            </div>

            {{-- SECTION 2: CONTACT INFO --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="font-bold text-slate-800 text-lg">Contact Information</h3>
                    <p class="text-sm text-slate-500">Displayed on the header of your documents.</p>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Email Address</label>
                        <input type="email" name="company_email" value="{{ $settings['company_email'] ?? '' }}" class="w-full px-4 py-3 rounded-xl border border-slate-300" placeholder="info@company.com">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Phone Number</label>
                        <input type="text" name="company_phone" value="{{ $settings['company_phone'] ?? '' }}" class="w-full px-4 py-3 rounded-xl border border-slate-300" placeholder="+62 812 3456 7890">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Office Address</label>
                        <textarea name="company_address" rows="3" class="w-full px-4 py-3 rounded-xl border border-slate-300" placeholder="Full street address...">{{ $settings['company_address'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            {{-- SECTION 3: INVOICE / FINANCIAL --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="font-bold text-slate-800 text-lg">Invoice Configuration</h3>
                </div>
                <div class="p-6 space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Bank Account Details</label>
                        <textarea name="bank_account" rows="2" class="w-full px-4 py-3 rounded-xl border border-slate-300" placeholder="BCA 1234567890 a.n PT My Company">{{ $settings['bank_account'] ?? '' }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Invoice Footer Note</label>
                        <input type="text" name="invoice_note" value="{{ $settings['invoice_note'] ?? '' }}" class="w-full px-4 py-3 rounded-xl border border-slate-300" placeholder="e.g. Thank you for your business!">
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-indigo-700 shadow-lg shadow-indigo-600/20 transition">
                    Save Changes
                </button>
            </div>

        </div>
    </form>
</div>
@endsection
