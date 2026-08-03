@extends('layouts.app')

@section('title', 'Monthly Revenue Annex - NGF IGR Dashboard')

@section('content')

@if(!$showForm)
    <!-- Month/Year Selection Landing Card -->
    <div class="max-w-xl mx-auto mt-12">
        <div class="glass-panel rounded-2xl p-8 shadow-md">
            <div class="flex items-center gap-3 mb-6">
                <div class="h-12 w-12 bg-emerald-50 text-emerald-700 rounded-xl flex items-center justify-center shadow-inner">
                    <i class="fa-solid fa-cloud-arrow-up text-xl"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Monthly Revenue Annex</h2>
                    <p class="text-xs text-slate-400">Start a new monthly revenue metrics submission or edit an existing response.</p>
                </div>
            </div>

            <form method="GET" action="/admin/annex" class="space-y-5">
                <div>
                    <label for="year" class="block text-sm font-bold text-slate-700 mb-2">Which year are you filling for?*</label>
                    <select name="year" id="year" required class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        <option value="">-- Select Year --</option>
                        @foreach($years as $y)
                            <option value="{{ $y->year }}">{{ $y->year }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="month" class="block text-sm font-bold text-slate-700 mb-2">Which month are you filling for?*</label>
                    <select name="month" id="month" required class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        <option value="">-- Select Month --</option>
                        @foreach($months as $m)
                            <option value="{{ $m }}">{{ $m }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-3 pt-4">
                    <a href="/admin" class="w-1/3 text-center px-4 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl text-sm transition-all">
                        Cancel
                    </a>
                    <button type="submit" class="w-2/3 px-4 py-3 bg-emerald-700 hover:bg-emerald-600 text-white font-bold rounded-xl text-sm shadow-md shadow-emerald-700/10 transition-all flex items-center justify-center gap-2">
                        <i class="fa-solid fa-arrow-right"></i> Start Submission
                    </button>
                </div>
            </form>
        </div>
    </div>
@else
    <!-- Full Form View -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mb-2">Monthly Revenue Annex ({{ $selectedMonth }} {{ $selectedYear }})</h1>
            <p class="text-sm text-slate-500">Provide monthly statutory, PAYE, WHT, and MDA revenue metrics for your state.</p>
        </div>
        <div class="flex gap-2 self-start">
            <a href="{{ route('admin.annex') }}" class="px-4 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-semibold rounded-xl text-xs transition-all flex items-center gap-1.5">
                <i class="fa-solid fa-rotate-left"></i> Change Period / New Submission
            </a>
            <a href="/admin" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl text-xs transition-all flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-left"></i> Back to Admin Panel
            </a>
        </div>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl p-4 mb-8 text-sm flex items-center gap-3">
            <i class="fa-solid fa-circle-check text-emerald-600 text-lg"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl p-4 mb-8 text-sm flex items-center gap-3">
            <i class="fa-solid fa-circle-xmark text-rose-600 text-lg"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($annex && $annex->completed == 1)
        <div class="bg-amber-50 border border-amber-200 text-amber-800 rounded-2xl p-4 mb-8 text-sm flex items-center gap-3">
            <i class="fa-solid fa-lock text-amber-600 text-lg"></i>
            <div>
                <strong class="block mb-0.5">Finalized Monthly Data</strong>
                This monthly data entry is finalized for {{ $selectedMonth }} of {{ $selectedYear }}. You can view the data but cannot make any further modifications.
            </div>
        </div>
    @endif

    @php
        $isDisabled = $annex && $annex->completed == 1 ? 'disabled' : '';
    @endphp

    <form method="POST" action="{{ route('admin.annex.save') }}">
        @csrf
        <input type="hidden" name="year" value="{{ $selectedYear }}">
        <input type="hidden" name="month" value="{{ $selectedMonth }}">

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 mb-8 space-y-8">
            
            <!-- Part 1: Revenue Metrics -->
            <div>
                <h3 class="text-lg font-bold text-slate-800 border-b border-slate-100 pb-3 mb-6"><i class="fa-solid fa-money-bill-trend-up mr-2 text-emerald-600"></i> Revenue Figures (₦)</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <div class="space-y-2">
                        <label for="paye" class="block text-sm font-bold text-slate-700">PAYE Revenue</label>
                        <input type="number" step="any" name="paye" id="paye" value="{{ $annex->paye }}" {{ $isDisabled }} placeholder="Enter amount without commas" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <div class="space-y-2">
                        <label for="tax_audit" class="block text-sm font-bold text-slate-700">Tax Audit / Back Duty</label>
                        <input type="number" step="any" name="tax_audit" id="tax_audit" value="{{ $annex->tax_audit }}" {{ $isDisabled }} placeholder="Enter amount without commas" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <div class="space-y-2">
                        <label for="wht" class="block text-sm font-bold text-slate-700">WHT (Withholding Tax - All)</label>
                        <input type="number" step="any" name="wht" id="wht" value="{{ $annex->wht }}" {{ $isDisabled }} placeholder="Enter amount without commas" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <div class="space-y-2">
                        <label for="direct_assess" class="block text-sm font-bold text-slate-700">Direct Assessment (Formal Sector)</label>
                        <input type="number" step="any" name="direct_assess" id="direct_assess" value="{{ $annex->direct_assess }}" {{ $isDisabled }} placeholder="Enter amount without commas" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <div class="space-y-2">
                        <label for="direct_informal" class="block text-sm font-bold text-slate-700">Direct Assessment (Informal Sector)</label>
                        <input type="number" step="any" name="direct_informal" id="direct_informal" value="{{ $annex->direct_informal }}" {{ $isDisabled }} placeholder="Enter amount without commas" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <div class="space-y-2">
                        <label for="capital_gain" class="block text-sm font-bold text-slate-700">Capital Gains Tax</label>
                        <input type="number" step="any" name="capital_gain" id="capital_gain" value="{{ $annex->capital_gain }}" {{ $isDisabled }} placeholder="Enter amount without commas" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <div class="space-y-2">
                        <label for="mda_revenue" class="block text-sm font-bold text-slate-700">MDA (Ministries, Departments & Agencies) Revenues</label>
                        <input type="number" step="any" name="mda_revenue" id="mda_revenue" value="{{ $annex->mda_revenue }}" {{ $isDisabled }} placeholder="Enter amount without commas" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <div class="space-y-2">
                        <label for="levies" class="block text-sm font-bold text-slate-700">Other Taxes / Levies / Charges</label>
                        <input type="number" step="any" name="levies" id="levies" value="{{ $annex->levies }}" {{ $isDisabled }} placeholder="Enter amount without commas" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>
            </div>

            <!-- Part 2: Quantity Metrics / Activities -->
            <div>
                <h3 class="text-lg font-bold text-slate-800 border-b border-slate-100 pb-3 mb-6"><i class="fa-solid fa-list-check mr-2 text-emerald-600"></i> Count / Volume Metrics</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <div class="space-y-2">
                        <label for="taxpayer_reg" class="block text-sm font-bold text-slate-700">Taxpayer Registration (No. of TINs per JTB)</label>
                        <input type="number" name="taxpayer_reg" id="taxpayer_reg" value="{{ $annex->taxpayer_reg }}" {{ $isDisabled }} placeholder="e.g. 1500" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <div class="space-y-2">
                        <label for="monthly_tin" class="block text-sm font-bold text-slate-700">New Monthly TINs registered</label>
                        <input type="number" name="monthly_tin" id="monthly_tin" value="{{ $annex->monthly_tin }}" {{ $isDisabled }} placeholder="e.g. 500" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <div class="space-y-2">
                        <label for="num_levies" class="block text-sm font-bold text-slate-700">No. of Taxes/Levies Instruments amended/passed/signed</label>
                        <input type="number" name="num_levies" id="num_levies" value="{{ $annex->num_levies }}" {{ $isDisabled }} placeholder="e.g. 2" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <div class="space-y-2">
                        <label for="num_education" class="block text-sm font-bold text-slate-700">Number of Tax Education Activities</label>
                        <input type="number" name="num_education" id="num_education" value="{{ $annex->num_education }}" {{ $isDisabled }} placeholder="e.g. 10" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <div class="space-y-2">
                        <label for="num_appeal" class="block text-sm font-bold text-slate-700">Number of Tax Appeal Tribunal (TAT) cases</label>
                        <input type="number" name="num_appeal" id="num_appeal" value="{{ $annex->num_appeal }}" {{ $isDisabled }} placeholder="e.g. 5" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <div class="space-y-2">
                        <label for="num_cases" class="block text-sm font-bold text-slate-700">Number of Tax Debt cases in Court</label>
                        <input type="number" name="num_cases" id="num_cases" value="{{ $annex->num_cases }}" {{ $isDisabled }} placeholder="e.g. 12" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <div class="space-y-2">
                        <label for="num_hinwi" class="block text-sm font-bold text-slate-700">Number of HNWI Taxpayers</label>
                        <input type="number" name="num_hinwi" id="num_hinwi" value="{{ $annex->num_hinwi }}" {{ $isDisabled }} placeholder="e.g. 80" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <div class="space-y-2">
                        <label for="num_license" class="block text-sm font-bold text-slate-700">Number of Motor Vehicle Licenses Issued</label>
                        <input type="number" name="num_license" id="num_license" value="{{ $annex->num_license }}" {{ $isDisabled }} placeholder="e.g. 2400" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>
            </div>

        </div>

        <!-- Bottom Action Controls -->
        @if(empty($isDisabled))
            <div class="glass-panel rounded-2xl p-6 mb-8 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-start gap-3">
                    <input type="checkbox" name="completed" id="completed" value="1" class="mt-1 h-4 w-4 rounded text-emerald-600 focus:ring-emerald-500">
                    <label for="completed" class="text-sm text-slate-600 font-medium">
                        <span class="block text-slate-800 font-bold">Mark this monthly metrics entry as finalized</span>
                        Note: Once finalized, you will not be able to edit or submit updates to this period's annex data again.
                    </label>
                </div>
                
                <button type="submit" class="px-6 py-3 bg-emerald-700 hover:bg-emerald-600 text-white font-bold rounded-xl shadow-md transition-all self-stretch sm:self-auto flex items-center justify-center gap-2">
                    <i class="fa-solid fa-cloud-arrow-up"></i> Save Monthly Metrics
                </button>
            </div>
        @else
            <div class="glass-panel rounded-2xl p-6 mb-8 shadow-sm text-center text-sm text-slate-400">
                <i class="fa-solid fa-lock mr-1"></i> Submissions are closed for this finalized month.
            </div>
        @endif
    </form>
@endif
@endsection
