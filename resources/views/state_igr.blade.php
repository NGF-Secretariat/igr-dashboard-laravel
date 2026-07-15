@extends('layouts.app')

@section('title', "States' IGR - NGF IGR Dashboard")

@section('content')
<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mb-2">States' Internally Generated Revenue</h1>
        <p class="text-sm text-slate-500">Analyze monthly breakdown of internally generated revenues, taxpayer registry, and collections.</p>
    </div>
    <div>
        <button onclick="window.print()" class="px-4 py-2 border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-semibold transition-all shadow-sm flex items-center gap-2">
            <i class="fa-solid fa-print"></i> Print Report
        </button>
    </div>
</div>

<!-- Filters Panel -->
<div class="glass-panel rounded-2xl p-6 mb-8 shadow-sm">
    <form method="GET" action="/states-igr" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
        <div>
            <label for="state" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Select State</label>
            <select name="state" id="state" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                @foreach($states as $st)
                    <option value="{{ $st->stateName }}" {{ $selectedState == $st->stateName ? 'selected' : '' }}>
                        {{ $st->stateName }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="year" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Select Year</label>
            <select name="year" id="year" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                @foreach($years as $year)
                    <option value="{{ $year->year }}" {{ $selectedYear == $year->year ? 'selected' : '' }}>
                        {{ $year->year }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <button type="submit" class="w-full bg-emerald-700 hover:bg-emerald-600 text-white font-semibold py-2.5 px-4 rounded-xl shadow-md transition-all">
                <i class="fa-solid fa-magnifying-glass mr-1.5"></i> Display Data
            </button>
        </div>
    </form>
</div>

<!-- Overview Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
        <span class="block text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1">Total PAYE</span>
        <span class="block text-xl font-extrabold text-slate-900">₦{{ number_format($totals['paye'], 2) }}</span>
    </div>
    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
        <span class="block text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1">Total MDA Revenue</span>
        <span class="block text-xl font-extrabold text-slate-900">₦{{ number_format($totals['mda_revenue'], 2) }}</span>
    </div>
    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
        <span class="block text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1">Total Other Taxes</span>
        <span class="block text-xl font-extrabold text-slate-900">
            ₦{{ number_format($totals['tax_audit'] + $totals['wht'] + $totals['direct_assess'] + $totals['direct_informal'] + $totals['capital_gain'] + $totals['levies'], 2) }}
        </span>
    </div>
    <div class="bg-white border border-emerald-100 rounded-2xl p-5 shadow-md bg-emerald-50/20">
        <span class="block text-[10px] text-emerald-600 font-bold uppercase tracking-wider mb-1">Overall IGR Total</span>
        <span class="block text-xl font-extrabold text-emerald-800">₦{{ number_format($totals['overall_igr'], 2) }}</span>
    </div>
    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
        <span class="block text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1">Taxpayer Registry</span>
        <span class="block text-xl font-extrabold text-slate-900">{{ number_format($totals['taxpayer_reg']) }}</span>
    </div>
</div>

<!-- Monthly Breakdown Table Card -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
        <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Monthly Breakdown for {{ $selectedState }} ({{ $selectedYear }})</h3>
        <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-850">Local Currency (₦)</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[1200px]">
            <thead>
                <tr class="bg-slate-50/75 border-b border-slate-200 text-slate-650 text-xs font-bold uppercase tracking-wider">
                    <th class="py-4 px-4 pl-6">Month</th>
                    <th class="py-4 px-4 text-right">PAYE</th>
                    <th class="py-4 px-4 text-right">Tax Audit</th>
                    <th class="py-4 px-4 text-right">WHT</th>
                    <th class="py-4 px-4 text-right">Direct Assess.</th>
                    <th class="py-4 px-4 text-right">Direct Inf.</th>
                    <th class="py-4 px-4 text-right">Cap. Gains</th>
                    <th class="py-4 px-4 text-right">Levies</th>
                    <th class="py-4 px-4 text-right">MDA Revenue</th>
                    <th class="py-4 px-4 text-right bg-emerald-50/55 text-emerald-800">Total IGR</th>
                    <th class="py-4 px-4 text-center">Taxpayer Reg.</th>
                    <th class="py-4 px-4 pr-6 text-center">Monthly TIN</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-150 text-sm">
                @foreach($igrData as $monthName => $data)
                    <tr class="hover:bg-slate-50/30 transition-colors">
                        <td class="py-3.5 px-4 pl-6 font-semibold text-slate-900">{{ $monthName }}</td>
                        <td class="py-3.5 px-4 text-right font-medium text-slate-650">{{ number_format($data->paye, 2) }}</td>
                        <td class="py-3.5 px-4 text-right font-medium text-slate-650">{{ number_format($data->tax_audit, 2) }}</td>
                        <td class="py-3.5 px-4 text-right font-medium text-slate-650">{{ number_format($data->wht, 2) }}</td>
                        <td class="py-3.5 px-4 text-right font-medium text-slate-650">{{ number_format($data->direct_assess, 2) }}</td>
                        <td class="py-3.5 px-4 text-right font-medium text-slate-650">{{ number_format($data->direct_informal, 2) }}</td>
                        <td class="py-3.5 px-4 text-right font-medium text-slate-650">{{ number_format($data->capital_gain, 2) }}</td>
                        <td class="py-3.5 px-4 text-right font-medium text-slate-650">{{ number_format($data->levies, 2) }}</td>
                        <td class="py-3.5 px-4 text-right font-medium text-slate-650">{{ number_format($data->mda_revenue, 2) }}</td>
                        <td class="py-3.5 px-4 text-right font-bold bg-emerald-50/20 text-emerald-800">
                            ₦{{ number_format($data->paye + $data->tax_audit + $data->wht + $data->direct_assess + $data->direct_informal + $data->capital_gain + $data->levies + $data->mda_revenue, 2) }}
                        </td>
                        <td class="py-3.5 px-4 text-center text-slate-650">{{ number_format($data->taxpayer_reg) }}</td>
                        <td class="py-3.5 px-4 pr-6 text-center text-slate-650">{{ number_format($data->monthly_tin) }}</td>
                    </tr>
                @endforeach
                <!-- Totals Row -->
                <tr class="bg-slate-100/60 font-bold border-t-2 border-slate-300">
                    <td class="py-4 px-4 pl-6 text-slate-900 text-sm uppercase">Total</td>
                    <td class="py-4 px-4 text-right text-slate-900">₦{{ number_format($totals['paye'], 2) }}</td>
                    <td class="py-4 px-4 text-right text-slate-900">₦{{ number_format($totals['tax_audit'], 2) }}</td>
                    <td class="py-4 px-4 text-right text-slate-900">₦{{ number_format($totals['wht'], 2) }}</td>
                    <td class="py-4 px-4 text-right text-slate-900">₦{{ number_format($totals['direct_assess'], 2) }}</td>
                    <td class="py-4 px-4 text-right text-slate-900">₦{{ number_format($totals['direct_informal'], 2) }}</td>
                    <td class="py-4 px-4 text-right text-slate-900">₦{{ number_format($totals['capital_gain'], 2) }}</td>
                    <td class="py-4 px-4 text-right text-slate-900">₦{{ number_format($totals['levies'], 2) }}</td>
                    <td class="py-4 px-4 text-right text-slate-900">₦{{ number_format($totals['mda_revenue'], 2) }}</td>
                    <td class="py-4 px-4 text-right bg-emerald-100/50 text-emerald-900">₦{{ number_format($totals['overall_igr'], 2) }}</td>
                    <td class="py-4 px-4 text-center text-slate-900">{{ number_format($totals['taxpayer_reg']) }}</td>
                    <td class="py-4 px-4 pr-6 text-center text-slate-900">{{ number_format($totals['monthly_tin']) }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
