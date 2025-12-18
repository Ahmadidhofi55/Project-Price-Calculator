<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{ $project->project_code }}</title>
    <link rel="apple-touch-icon" sizes="57x57" href="/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="/apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="/apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="/apple-icon-76x76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="/apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="/apple-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="/apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="/apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-icon-180x180.png">
    <link rel="icon" type="image/png" sizes="192x192" href="/android-icon-192x192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="/favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/manifest.json">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            @page {
                margin: 0;
            }

            body {
                margin: 1.6cm;
                -webkit-print-color-adjust: exact;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body class="bg-gray-100 font-sans text-slate-800" onload="window.print()">

    {{-- KERTAS A4 WRAPPER --}}
    <div class="max-w-[21cm] mx-auto bg-white p-10 shadow-lg min-h-[29.7cm] relative">

        {{-- 1. HEADER --}}
        <div class="flex justify-between items-start border-b-2 border-slate-800 pb-8 mb-8">
            <div class="w-1/2">
                <div class="flex items-center gap-4 mb-4">
                    @if ($companyLogo)
                        <img src="{{ asset('storage/' . $companyLogo) }}" alt="{{ $companyName }}"
                            class="h-16 w-auto object-contain rounded-lg">
                    @endif
                    <h1
                        class="{{ $companyLogo ? 'text-2xl' : 'text-3xl' }} font-extrabold tracking-tight text-slate-900 uppercase">
                        {{ $companyName }}
                    </h1>
                </div>

                <div class="text-xs text-slate-500 mt-2 leading-relaxed">
                    {!! nl2br(e($companyAddress)) !!}<br>
                    {{ $companyEmail }} | {{ $companyPhone }}
                </div>
            </div>

            <div class="text-right w-1/2">
                <h2 class="text-4xl font-bold text-slate-200 uppercase">INVOICE</h2>
                <div class="mt-4">
                    <p class="text-xs font-bold text-slate-400 uppercase">Invoice No</p>
                    <p class="text-lg font-bold text-slate-800">{{ $project->project_code }}</p>
                </div>
                <div class="mt-2">
                    <p class="text-xs font-bold text-slate-400 uppercase">Date</p>
                    <p class="font-medium">{{ now()->format('d M Y') }}</p>
                </div>

                {{-- STATUS STAMP --}}
                @if ($project->payment_status == 'paid')
                    <div
                        class="mt-4 inline-block px-4 py-1 border-2 border-green-600 text-green-600 font-bold uppercase text-sm rounded transform -rotate-6">
                        PAID IN FULL
                    </div>
                @elseif($project->payment_status == 'partial')
                    <div
                        class="mt-4 inline-block px-4 py-1 border-2 border-amber-500 text-amber-500 font-bold uppercase text-sm rounded transform -rotate-6">
                        PARTIAL PAID
                    </div>
                @else
                    <div
                        class="mt-4 inline-block px-4 py-1 border-2 border-red-500 text-red-500 font-bold uppercase text-sm rounded transform -rotate-6">
                        UNPAID
                    </div>
                @endif
            </div>
        </div>

        {{-- 2. CLIENT INFO --}}
        <div class="mb-10">
            <p class="text-xs font-bold text-slate-400 uppercase mb-2">Bill To:</p>
            <h3 class="text-xl font-bold text-slate-800">{{ $project->client->name }}</h3>
            <p class="text-sm text-slate-500 mt-1">
                Client ID: {{ substr($project->client->id, 0, 8) }}
            </p>
            <p class="text-sm text-slate-500 font-medium mt-4">
                Project: {{ $project->title }}
            </p>
        </div>

        {{-- 3. TABLE ITEMS --}}
        <table class="w-full text-left mb-10">
            <thead>
                <tr class="bg-slate-100 text-slate-600 text-xs uppercase">
                    <th class="px-4 py-3 font-bold rounded-l-lg">Item Description</th>
                    <th class="px-4 py-3 font-bold text-right">Price</th>
                    <th class="px-4 py-3 font-bold text-center">Qty</th>
                    <th class="px-4 py-3 font-bold text-right rounded-r-lg">Total</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @foreach ($project->items as $item)
                    <tr class="border-b border-slate-100">
                        <td class="px-4 py-4">
                            <p class="font-bold text-slate-800">{{ $item->item_name }}</p>
                            @if ($item->notes)
                                <p class="text-xs text-slate-500 mt-1">{{ $item->notes }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-4 text-right">Rp {{ number_format($item->price_at_deal, 0, ',', '.') }}</td>
                        <td class="px-4 py-4 text-center">{{ $item->quantity }}</td>
                        <td class="px-4 py-4 text-right font-bold text-slate-800">Rp
                            {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- 4. TOTALS & BANK INFO --}}
        <div class="flex justify-between items-start">

            {{-- BANK ACCOUNT (Variabel dari Controller) --}}
            <div class="w-1/2 pr-10">
                @if ($bankAccount)
                    <div class="bg-slate-50 p-4 rounded-lg border border-slate-200">
                        <p class="text-xs font-bold text-slate-500 uppercase mb-1">Payment Method</p>
                        <p class="text-sm text-slate-700 whitespace-pre-line leading-relaxed font-medium">
                            {{ $bankAccount }}</p>
                    </div>
                @endif
            </div>

            {{-- TOTAL CALCULATION --}}
            <div class="w-1/2 space-y-3">
                <div class="flex justify-between text-sm text-slate-500">
                    <span>Subtotal</span>
                    <span class="font-medium">Rp {{ number_format($project->grand_total, 0, ',', '.') }}</span>
                </div>

                <div class="flex justify-between text-sm text-slate-500 border-b border-slate-200 pb-3">
                    <span>Amount Paid</span>
                    <span class="font-medium text-green-600">- Rp
                        {{ number_format($project->total_paid, 0, ',', '.') }}</span>
                </div>

                <div class="flex justify-between items-center pt-2">
                    <span class="text-lg font-bold text-slate-800">Balance Due</span>
                    <span class="text-2xl font-bold text-indigo-700">
                        Rp {{ number_format($project->grand_total - $project->total_paid, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- 5. FOOTER (Variabel dari Controller) --}}
        <div class="absolute bottom-10 left-10 right-10 border-t border-slate-100 pt-6 text-center">
            <p class="text-slate-500 text-sm font-medium">{{ $invoiceNote }}</p>
            <p class="text-slate-400 text-[10px] mt-1">Generated by System</p>
        </div>

    </div>

    <div class="no-print fixed top-5 left-5">
        <a href="{{ route('projects.show', $project->id) }}"
            class="bg-slate-800 text-white px-4 py-2 rounded shadow hover:bg-slate-700 flex items-center gap-2 transition">
            <span>&larr;</span> Back to Project
        </a>
    </div>

</body>

</html>
