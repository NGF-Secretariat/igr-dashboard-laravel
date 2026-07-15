@extends('layouts.app')

@section('title', "Federation Allocation (FAAC) - NGF IGR Dashboard")

@section('content')
<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mb-2">Federation Account Allocation (FAAC)</h1>
        <p class="text-sm text-slate-500">Monitor monthly statutory distributions shared by the Federation Account Allocation Committee.</p>
    </div>
    <div>
        <button onclick="window.print()" class="px-4 py-2 border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-semibold transition-all shadow-sm flex items-center gap-2">
            <i class="fa-solid fa-print"></i> Print Report
        </button>
    </div>
</div>

<!-- Filters Panel -->
<div class="glass-panel rounded-2xl p-6 mb-8 shadow-sm">
    <form method="GET" action="/faac" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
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

<!-- Monthly FAAC Table Card -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
        <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider">{{ $selectedZoneName }} Zone FAAC Breakdown for {{ $selectedYear }}</h3>
        <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-850">Local Currency (₦)</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[1400px]">
            <thead>
                <tr class="bg-slate-50/75 border-b border-slate-200 text-slate-650 text-xs font-bold uppercase tracking-wider">
                    <th class="py-4 px-4 pl-6">State</th>
                    @foreach($months as $m)
                        <th class="py-4 px-4 text-right">{{ ucfirst($m) }}</th>
                    @endforeach
                    <th class="py-4 px-4 pr-6 text-right bg-emerald-50/55 text-emerald-850">Total FAAC</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-150 text-sm">
                @forelse($faacData as $stateData)
                    <tr class="hover:bg-slate-50/30 transition-colors">
                        <td class="py-3.5 px-4 pl-6 font-semibold text-slate-900">{{ $stateData->state }}</td>
                        @foreach($months as $m)
                            <td class="py-3.5 px-4 text-right font-medium text-slate-650">
                                {{ number_format($stateData->$m, 2) }}
                            </td>
                        @endforeach
                        <td class="py-3.5 px-4 pr-6 text-right font-bold bg-emerald-50/20 text-emerald-800">
                            ₦{{ number_format($stateData->totalSum, 2) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="14" class="py-8 text-center text-slate-400 font-medium">
                            No FAAC records found for this zone and year combination.
                        </td>
                    </tr>
                @endforelse
                
                @if(count($faacData) > 0)
                    <!-- Summary Totals Row -->
                    <tr class="bg-slate-100/60 font-bold border-t-2 border-slate-300">
                        <td class="py-4 px-4 pl-6 text-slate-900 text-sm uppercase">Total Zone</td>
                        @php $zoneOverall = 0; @endphp
                        @foreach($months as $m)
                            @php 
                                $monthSum = array_sum(array_column((array)$faacData, $m)); 
                                $zoneOverall += $monthSum;
                            @endphp
                            <td class="py-4 px-4 text-right text-slate-900">
                                ₦{{ number_format($monthSum, 2) }}
                            </td>
                        @endforeach
                        <td class="py-4 px-4 pr-6 text-right bg-emerald-100/50 text-emerald-900">
                            ₦{{ number_format($zoneOverall, 2) }}
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
