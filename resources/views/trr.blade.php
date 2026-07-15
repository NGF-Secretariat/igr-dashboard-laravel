@extends('layouts.app')

@section('title', "Total Recurrent Revenue (TRR) - NGF IGR Dashboard")

@section('content')
<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mb-2">Total Recurrent Revenue (TRR)</h1>
        <p class="text-sm text-slate-500">Analyze overall recurrent revenue (IGR + FAAC) and individual state self-sustainability indices.</p>
    </div>
    <div>
        <button onclick="window.print()" class="px-4 py-2 border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-semibold transition-all shadow-sm flex items-center gap-2">
            <i class="fa-solid fa-print"></i> Print Report
        </button>
    </div>
</div>

<!-- Filters Panel -->
<div class="glass-panel rounded-2xl p-6 mb-8 shadow-sm">
    <form method="GET" action="/trr" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
        <div>
            <label for="zone" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Geopolitical Zone</label>
            <select name="zone" id="zone" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                @foreach($zones as $zone)
                    <option value="{{ $zone->zoneId }}" {{ $selectedZoneId == $zone->zoneId ? 'selected' : '' }}>
                        {{ $zone->zoneName }}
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

<!-- Zone Summaries -->
@php
    $totalIgr = count($trrData) > 0 ? array_sum(array_column($trrData, 'igr')) : 0;
    $totalFaac = count($trrData) > 0 ? array_sum(array_column($trrData, 'faac')) : 0;
    $totalTrr = $totalIgr + $totalFaac;
    $avgSustainability = $totalTrr > 0 ? round(($totalIgr / $totalTrr) * 100, 2) : 0;
@endphp
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm text-center">
        <span class="block text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1">Zone Total IGR</span>
        <span class="block text-xl font-extrabold text-slate-900">₦{{ number_format($totalIgr, 2) }}</span>
    </div>
    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm text-center">
        <span class="block text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1">Zone Total FAAC</span>
        <span class="block text-xl font-extrabold text-slate-900">₦{{ number_format($totalFaac, 2) }}</span>
    </div>
    <div class="bg-white border border-emerald-150 rounded-2xl p-5 shadow-md text-center bg-emerald-50/20">
        <span class="block text-[10px] text-emerald-600 font-bold uppercase tracking-wider mb-1">Zone Total Recurrent Revenue</span>
        <span class="block text-xl font-extrabold text-emerald-800">₦{{ number_format($totalTrr, 2) }}</span>
    </div>
    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm text-center">
        <span class="block text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1">Zone Self-Sustainability</span>
        <span class="block text-xl font-extrabold text-slate-900">{{ $avgSustainability }}%</span>
    </div>
</div>

<!-- TRR Table Card -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
        <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider">{{ $selectedZoneName }} Zone Revenue Rankings ({{ $selectedYear }})</h3>
        <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-850">Sorted by TRR Descending</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/75 border-b border-slate-200 text-slate-650 text-xs font-bold uppercase tracking-wider">
                    <th class="py-4 px-6 text-center">Rank</th>
                    <th class="py-4 px-6">State</th>
                    <th class="py-4 px-6 text-right">Total IGR (A)</th>
                    <th class="py-4 px-6 text-right">Total FAAC (B)</th>
                    <th class="py-4 px-6 text-right bg-emerald-50/30 text-emerald-850">Total Rec. Revenue (A + B)</th>
                    <th class="py-4 px-6 text-center">Self-Sustainability (A / TRR)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-150 text-sm">
                @forelse($trrData as $index => $row)
                    <tr class="hover:bg-slate-50/30 transition-colors">
                        <td class="py-4 px-6 text-center font-bold text-slate-500">{{ $index + 1 }}</td>
                        <td class="py-4 px-6 font-semibold text-slate-900">
                            <a href="/trr-analysis?state={{ $row->state }}&year={{ $selectedYear }}" class="text-emerald-700 hover:text-emerald-600 hover:underline">
                                {{ $row->state }}
                            </a>
                        </td>
                        <td class="py-4 px-6 text-right font-medium text-slate-650">₦{{ number_format($row->igr, 2) }}</td>
                        <td class="py-4 px-6 text-right font-medium text-slate-650">₦{{ number_format($row->faac, 2) }}</td>
                        <td class="py-4 px-6 text-right font-bold bg-emerald-50/10 text-emerald-800">₦{{ number_format($row->trr, 2) }}</td>
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3 justify-center max-w-[200px] mx-auto">
                                <span class="w-10 text-right font-bold text-slate-800 text-xs">{{ $row->sustainability }}%</span>
                                <div class="w-24 bg-slate-100 rounded-full h-2 overflow-hidden">
                                    <div class="h-full rounded-full 
                                        @if($row->sustainability >= 50) bg-emerald-500
                                        @elseif($row->sustainability >= 25) bg-amber-500
                                        @else bg-rose-500
                                        @endif" 
                                        style="width: {{ min(100, max(0, $row->sustainability)) }}%">
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-400 font-medium">
                            No records found for this zone and year combination.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
