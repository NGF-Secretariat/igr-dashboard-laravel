@extends('layouts.app')

@section('title', "TRR Analytics - NGF IGR Dashboard")

@section('styles')
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
    google.charts.load('current', {'packages':['corechart', 'bar']});
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {
        var data = google.visualization.arrayToDataTable([
            ['Month', 'Internally Generated Revenue (IGR)', 'FAAC Allocation'],
            @foreach($analysisData as $row)
                ['{{ substr($row->month, 0, 3) }}', {{ $row->igr }}, {{ $row->faac }}],
            @endforeach
        ]);

        var options = {
            chart: {
                title: 'Monthly Revenue Comparison',
                subtitle: 'IGR vs FAAC Allocation for {{ $selectedState }} ({{ $selectedYear }})'
            },
            colors: ['#047857', '#0284c7'],
            bars: 'vertical',
            height: 400,
            vAxis: {format: 'short'},
            fontName: 'Outfit',
            legend: { position: 'top' },
            chartArea: { width: '85%', height: '70%' }
        };

        var chart = new google.charts.Bar(document.getElementById('revenue_chart'));
        chart.draw(data, google.charts.Bar.convertOptions(options));
    }

    // Redraw chart on window resize for responsiveness
    window.addEventListener('resize', drawChart);
</script>
@endsection

@section('content')
<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mb-2">Total Recurrent Revenue (TRR) Analytics</h1>
        <p class="text-sm text-slate-500">Visualize and compare statutory federation allocations (FAAC) against domestic tax capacity (IGR).</p>
    </div>
    <div>
        <button onclick="window.print()" class="px-4 py-2 border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-semibold transition-all shadow-sm flex items-center gap-2">
            <i class="fa-solid fa-print"></i> Print Report
        </button>
    </div>
</div>

<!-- Filters Panel -->
<div class="glass-panel rounded-2xl p-6 mb-8 shadow-sm">
    <form method="GET" action="/trr-analysis" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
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

<!-- Chart Panel -->
<div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm mb-8">
    <div id="revenue_chart" class="w-full" style="min-height: 400px;"></div>
</div>

<!-- Data Table Card -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
        <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Revenue Analysis Data: {{ $selectedState }} ({{ $selectedYear }})</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/75 border-b border-slate-200 text-slate-650 text-xs font-bold uppercase tracking-wider">
                    <th class="py-4 px-6">Month</th>
                    <th class="py-4 px-6 text-right">Internally Generated Revenue (IGR)</th>
                    <th class="py-4 px-6 text-right">FAAC Allocation</th>
                    <th class="py-4 px-6 text-right bg-emerald-50/30 text-emerald-850">Total Recurrent Revenue (TRR)</th>
                    <th class="py-4 px-6 text-center">Self-Sustainability Ratio</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-150 text-sm">
                @foreach($analysisData as $row)
                    @php 
                        $ratio = $row->total > 0 ? round(($row->igr / $row->total) * 100, 1) : 0; 
                    @endphp
                    <tr class="hover:bg-slate-50/30 transition-colors">
                        <td class="py-3.5 px-6 font-semibold text-slate-900">{{ $row->month }}</td>
                        <td class="py-3.5 px-6 text-right font-medium text-slate-650">₦{{ number_format($row->igr, 2) }}</td>
                        <td class="py-3.5 px-6 text-right font-medium text-slate-650">₦{{ number_format($row->faac, 2) }}</td>
                        <td class="py-3.5 px-6 text-right font-bold bg-emerald-50/10 text-emerald-800">₦{{ number_format($row->total, 2) }}</td>
                        <td class="py-3.5 px-6 text-center">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold 
                                @if($ratio >= 50) bg-emerald-100 text-emerald-800
                                @elseif($ratio >= 25) bg-amber-100 text-amber-800
                                @else bg-rose-100 text-rose-800
                                @endif">
                                {{ $ratio }}%
                            </span>
                        </td>
                    </tr>
                @endforeach

                <!-- Summary Row -->
                @php
                    $yearIgr = array_sum(array_column($analysisData, 'igr'));
                    $yearFaac = array_sum(array_column($analysisData, 'faac'));
                    $yearTrr = $yearIgr + $yearFaac;
                    $yearRatio = $yearTrr > 0 ? round(($yearIgr / $yearTrr) * 100, 1) : 0;
                @endphp
                <tr class="bg-slate-100/60 font-bold border-t-2 border-slate-300">
                    <td class="py-4 px-6 text-slate-900 uppercase">Year Total</td>
                    <td class="py-4 px-6 text-right text-slate-900">₦{{ number_format($yearIgr, 2) }}</td>
                    <td class="py-4 px-6 text-right text-slate-900">₦{{ number_format($yearFaac, 2) }}</td>
                    <td class="py-4 px-6 text-right bg-emerald-100/50 text-emerald-900">₦{{ number_format($yearTrr, 2) }}</td>
                    <td class="py-4 px-6 text-center text-slate-900">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-sm font-bold
                            @if($yearRatio >= 50) bg-emerald-200 text-emerald-950
                            @elseif($yearRatio >= 25) bg-amber-200 text-amber-950
                            @else bg-rose-200 text-rose-950
                            @endif">
                            {{ $yearRatio }}%
                        </span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
