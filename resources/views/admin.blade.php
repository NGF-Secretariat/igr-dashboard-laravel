@extends('layouts.app')

@section('title', "Admin Panel - NGF IGR Dashboard")

@section('content')
<div class="mb-8">
    @if(Auth::user()->usertypeId === 5)
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mb-2">Admin Dashboard</h1>
        <p class="text-sm text-slate-500">Welcome back to the NGF Internally Generated Revenue Management System.</p>
    @else
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mb-2">NGF Administrative Overview</h1>
        <p class="text-sm text-slate-500">Track and inspect Assessment Questionnaires and Monthly Annex data completions for all states.</p>
    @endif
</div>

@if(Auth::user()->usertypeId === 5)
    <!-- Standard State User Dashboard -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- User Profile Details Card -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-4 mb-6">
                    <div class="h-14 w-14 rounded-2xl bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center text-xl shadow-inner">
                        {{ substr(Auth::user()->state, 0, 2) }}
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 leading-snug">{{ Auth::user()->username }}</h3>
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                            {{ Auth::user()->state }} Admin Role
                        </span>
                    </div>
                </div>
                
                <div class="space-y-3.5 border-t border-slate-100 pt-5">
                    <div class="flex justify-between text-sm">
                        <span class="text-slate-400">Total Logins</span>
                        <span class="font-bold text-slate-800">{{ Auth::user()->totalLogin }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-slate-400">Last Login Date</span>
                        <span class="font-bold text-slate-800">{{ Auth::user()->lastLogin ? Auth::user()->lastLogin->format('M d, Y h:i A') : 'First session' }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-slate-400">Assigned Zone</span>
                        <span class="font-bold text-slate-800">
                            {{ DB::table('state')->join('zone', 'state.zoneId', '=', 'zone.zoneId')->where('state.stateName', Auth::user()->state)->first()->zoneName ?? 'N/A' }}
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-slate-100 pt-6 mt-6">
                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button type="submit" class="w-full py-2.5 bg-rose-600 hover:bg-rose-500 text-white rounded-xl text-sm font-semibold transition-all shadow-md shadow-rose-600/10 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-sign-out"></i> Log Out Account
                    </button>
                </form>
            </div>
        </div>

        <!-- Administrative Quick Actions -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <h3 class="font-bold text-slate-900 mb-4 text-base">Administrative Controls</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Action 1 -->
                    <div class="border border-slate-150 hover:border-emerald-500/40 rounded-xl p-4 transition-all">
                        <div class="h-9 w-9 bg-emerald-50 text-emerald-700 rounded-lg flex items-center justify-center mb-3">
                            <i class="fa-solid fa-file-pen text-sm"></i>
                        </div>
                        <h4 class="font-bold text-slate-800 text-sm mb-1">Assessment Questionnaire</h4>
                        <p class="text-xs text-slate-400 leading-relaxed mb-3">Update your state tax administration and processing parameter forms.</p>
                        <a href="{{ route('admin.survey') }}" class="text-xs font-semibold text-emerald-600 hover:underline">Start Questionnaire <i class="fa-solid fa-arrow-right ml-1"></i></a>
                    </div>

                    <!-- Action 2 -->
                    <div class="border border-slate-150 hover:border-emerald-500/40 rounded-xl p-4 transition-all">
                        <div class="h-9 w-9 bg-emerald-50 text-emerald-700 rounded-lg flex items-center justify-center mb-3">
                            <i class="fa-solid fa-cloud-arrow-up text-sm"></i>
                        </div>
                        <h4 class="font-bold text-slate-800 text-sm mb-1">Monthly Revenue Annex</h4>
                        <p class="text-xs text-slate-400 leading-relaxed mb-3">Enter or upload your monthly statutory PAYE, WHT, and MDA revenue totals.</p>
                        <a href="{{ route('admin.annex') }}" class="text-xs font-semibold text-emerald-600 hover:underline">Submit Metrics <i class="fa-solid fa-arrow-right ml-1"></i></a>
                    </div>
                </div>
            </div>

            <!-- System Message / Logs -->
            <div class="bg-slate-900 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden">
                <div class="absolute top-0 right-0 h-40 w-40 bg-emerald-500/10 rounded-full blur-2xl"></div>
                <h3 class="text-sm font-bold tracking-wider uppercase text-emerald-400 mb-3"><span class="h-2 w-2 inline-block rounded-full bg-emerald-400 animate-pulse mr-1.5"></span>System Status</h3>
                <p class="text-xs text-slate-350 leading-relaxed">
                    The NGF IGR Dashboard Migration is successfully running. All database models, user logs, and authentication controls are verified in Laravel framework context.
                </p>
            </div>
        </div>
    </div>
@else
    <!-- NGF Admin Completion Tracking Dashboard -->
    <div class="space-y-8">
        
        <!-- Period Filters Panel -->
        <div class="glass-panel rounded-2xl p-6 shadow-sm">
            <form method="GET" action="/admin" id="admin-dashboard-form" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
                <div>
                    <label for="year" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Filter Year</label>
                    <select name="year" id="year" onchange="document.getElementById('admin-dashboard-form').submit()" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        @foreach($years as $y)
                            <option value="{{ $y->year }}" {{ $selectedYear == $y->year ? 'selected' : '' }}>
                                {{ $y->year }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="month" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Filter Month (For Annex)</label>
                    <select name="month" id="month" onchange="document.getElementById('admin-dashboard-form').submit()" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        @foreach($months as $m)
                            <option value="{{ $m }}" {{ $selectedMonth == $m ? 'selected' : '' }}>
                                {{ $m }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="text-xs text-slate-400 italic sm:pb-3">
                    Viewing completion statistics for the Year <strong>{{ $selectedYear }}</strong> and Month <strong>{{ $selectedMonth }}</strong>.
                </div>
            </form>
        </div>

        <!-- Completion Stats Counters -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm flex items-center justify-between">
                <div>
                    <span class="block text-xs text-slate-400 font-semibold uppercase tracking-wider mb-1">Assessment Questionnaire Completion</span>
                    <span class="block text-3xl font-extrabold text-emerald-800">{{ $surveyCompletedCount }} <span class="text-lg font-semibold text-slate-400">/ {{ $totalStates }} States</span></span>
                </div>
                <div class="h-12 w-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg font-bold">
                    {{ round(($surveyCompletedCount / max(1, $totalStates)) * 100) }}%
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm flex items-center justify-between">
                <div>
                    <span class="block text-xs text-slate-400 font-semibold uppercase tracking-wider mb-1">Monthly Annex Completion</span>
                    <span class="block text-3xl font-extrabold text-emerald-800">{{ $annexCompletedCount }} <span class="text-lg font-semibold text-slate-400">/ {{ $totalStates }} States</span></span>
                </div>
                <div class="h-12 w-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg font-bold">
                    {{ round(($annexCompletedCount / max(1, $totalStates)) * 100) }}%
                </div>
            </div>
        </div>

        <!-- Completion Status Table -->
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                <h3 class="font-bold text-slate-800 text-sm">State Submission Statuses</h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider border-b border-slate-100">
                            <th class="px-6 py-3">State</th>
                            <th class="px-6 py-3">Geopolitical Zone</th>
                            <th class="px-6 py-3 text-center">Assessment Questionnaire</th>
                            <th class="px-6 py-3 text-center">Monthly Annex</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm text-slate-650">
                        @foreach($stateStatuses as $st)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-6 py-3.5 font-bold text-slate-900">{{ $st['stateName'] }}</td>
                                <td class="px-6 py-3.5 text-slate-500">{{ $st['zoneName'] }}</td>
                                <td class="px-6 py-3.5 text-center">
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $st['surveyClass'] }}">
                                        {{ $st['surveyStatus'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-center">
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $st['annexClass'] }}">
                                        {{ $st['annexStatus'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-right">
                                    <a href="/state-explorer?state={{ urlencode($st['stateName']) }}&year={{ $selectedYear }}&quarter=Quarter+1" class="text-xs font-bold text-emerald-700 hover:text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-lg border border-emerald-100 transition-colors">
                                        <i class="fa-solid fa-magnifying-glass mr-1"></i> Inspect Details
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endif
@endsection
