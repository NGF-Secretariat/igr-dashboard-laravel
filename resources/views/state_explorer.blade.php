@extends('layouts.app')

@section('title', 'State Explorer - NGF IGR Dashboard')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mb-2">State Explorer</h1>
    <p class="text-sm text-slate-500">Inspect survey responses and tax administrative parameters for a specific state.</p>
</div>

<!-- Filters Panel -->
<div class="glass-panel rounded-2xl p-6 mb-8 shadow-sm">
    <form method="GET" action="/state-explorer" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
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
            <label for="year" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Year</label>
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
                <i class="fa-solid fa-magnifying-glass mr-1.5"></i> Inspect State
            </button>
        </div>
    </form>
</div>

<!-- Overview Stats Grid -->
<div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm text-center">
        <span class="block text-xs text-slate-400 font-semibold uppercase tracking-wider mb-1">Overall Rank Score</span>
        <span class="block text-3xl font-extrabold text-emerald-800">{{ $scores['overall'] }}%</span>
    </div>
    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm text-center">
        <span class="block text-xs text-slate-400 font-semibold uppercase tracking-wider mb-1">Tax Administration</span>
        <span class="block text-2xl font-bold text-slate-800">{{ $scores['admin'] }}%</span>
    </div>
    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm text-center">
        <span class="block text-xs text-slate-400 font-semibold uppercase tracking-wider mb-1">Tax Procedures</span>
        <span class="block text-2xl font-bold text-slate-800">{{ $scores['procedure'] }}%</span>
    </div>
    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm text-center">
        <span class="block text-xs text-slate-400 font-semibold uppercase tracking-wider mb-1">Tax Processing</span>
        <span class="block text-2xl font-bold text-slate-800">{{ $scores['processing'] }}%</span>
    </div>
    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm text-center">
        <span class="block text-xs text-slate-400 font-semibold uppercase tracking-wider mb-1">Tax Enforcement</span>
        <span class="block text-2xl font-bold text-slate-800">{{ $scores['enforcement'] }}%</span>
    </div>
</div>

<!-- Tabs Control -->
<div class="border-b border-slate-200 mb-6 flex flex-wrap gap-2" id="tabs">
    <button onclick="switchTab('admin')" class="px-5 py-3 border-b-2 font-bold text-sm transition-all focus:outline-none border-emerald-600 text-emerald-700 active-tab-btn" id="btn-admin">
        1. Tax Administration
    </button>
    <button onclick="switchTab('procedures')" class="px-5 py-3 border-b-2 font-bold text-sm text-slate-500 hover:text-slate-700 transition-all focus:outline-none border-transparent" id="btn-procedures">
        2. Tax Procedures
    </button>
    <button onclick="switchTab('processing')" class="px-5 py-3 border-b-2 font-bold text-sm text-slate-500 hover:text-slate-700 transition-all focus:outline-none border-transparent" id="btn-processing">
        3. Tax Processing
    </button>
    <button onclick="switchTab('enforcement')" class="px-5 py-3 border-b-2 font-bold text-sm text-slate-500 hover:text-slate-700 transition-all focus:outline-none border-transparent" id="btn-enforcement">
        4. Tax Enforcement
    </button>
</div>

<!-- Tabs Content Panels -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 mb-8" id="tabContent">
    
    <!-- Tab 1: Tax Administration -->
    <div id="panel-admin" class="space-y-6">
        <h3 class="text-lg font-bold text-slate-800 border-b border-slate-100 pb-3"><i class="fa-solid fa-shield-halved mr-2 text-emerald-600"></i> Tax Administration</h3>
        
        @if($survey)
            <div class="grid grid-cols-1 gap-y-4 max-w-4xl">
                <div class="flex justify-between items-center border-b border-slate-150 py-3 text-sm">
                    <span class="text-slate-600 font-semibold">Organisational and Institutional Arrangements</span>
                    <span class="font-bold text-emerald-800 bg-emerald-50 px-3 py-1 rounded-lg border border-emerald-100 text-base">{{ $scores['admin_org'] }}%</span>
                </div>
                <div class="flex justify-between items-center border-b border-slate-150 py-3 text-sm">
                    <span class="text-slate-600 font-semibold">Availability and Sufficiency of IRS Budget</span>
                    <span class="font-bold text-emerald-800 bg-emerald-50 px-3 py-1 rounded-lg border border-emerald-100 text-base">{{ $scores['admin_budget'] }}%</span>
                </div>
                <div class="flex justify-between items-center border-b border-slate-150 py-3 text-sm">
                    <span class="text-slate-600 font-semibold">Salary Incentives, IRS Staff Skills and Training Levels</span>
                    <span class="font-bold text-emerald-800 bg-emerald-50 px-3 py-1 rounded-lg border border-emerald-100 text-base">{{ $scores['admin_staff'] }}%</span>
                </div>
                <div class="flex justify-between items-center border-b border-slate-150 py-3 text-sm">
                    <span class="text-slate-600 font-semibold">SBIRS Outreach in Districts (No of Tax Offices)</span>
                    <span class="font-bold text-emerald-800 bg-emerald-50 px-3 py-1 rounded-lg border border-emerald-100 text-base">{{ $scores['admin_outreach'] }}%</span>
                </div>
            </div>
            @if($survey->comment)
                <div class="bg-slate-50 rounded-xl p-4 mt-6 border border-slate-150">
                    <span class="block text-xs font-bold text-slate-400 uppercase mb-2">Remarks / Comments</span>
                    <p class="text-xs text-slate-600 italic">{{ $survey->comment }}</p>
                </div>
            @endif
        @else
            <p class="text-sm text-slate-400 py-6 text-center">No survey response submitted for Tax Administration.</p>
        @endif
    </div>

    <!-- Tab 2: Tax Procedures -->
    <div id="panel-procedures" class="space-y-6 hidden">
        <h3 class="text-lg font-bold text-slate-800 border-b border-slate-100 pb-3"><i class="fa-solid fa-list-check mr-2 text-emerald-600"></i> Tax Procedures (Registration, Filling, Assessment and Payment)</h3>
        @if($survey1)
            <div class="grid grid-cols-1 gap-y-4 max-w-4xl">
                <div class="flex justify-between items-center border-b border-slate-150 py-3 text-sm">
                    <span class="text-slate-600 font-semibold">Tax registration using Unified Tax Identification Number (TIN)</span>
                    <span class="font-bold text-emerald-800 bg-emerald-50 px-3 py-1 rounded-lg border border-emerald-100 text-base">{{ $scores['proc_reg_tin'] }}%</span>
                </div>
                <div class="flex justify-between items-center border-b border-slate-150 py-3 text-sm">
                    <span class="text-slate-600 font-semibold">Efficiency of Tax Collection Method (BoJ by Tax Officers v Self- assessment)</span>
                    <span class="font-bold text-emerald-800 bg-emerald-50 px-3 py-1 rounded-lg border border-emerald-100 text-base">{{ $scores['proc_efficiency'] }}%</span>
                </div>
            </div>
        @else
            <p class="text-sm text-slate-400 py-6 text-center">No survey response submitted for Tax Procedures.</p>
        @endif
    </div>

    <!-- Tab 3: Tax Processing -->
    <div id="panel-processing" class="space-y-6 hidden">
        <h3 class="text-lg font-bold text-slate-800 border-b border-slate-100 pb-3"><i class="fa-solid fa-server mr-2 text-emerald-600"></i> Tax Processing (Manual v Automated)</h3>
        @if($survey2)
            <div class="grid grid-cols-1 gap-y-4 max-w-4xl">
                <div class="flex justify-between items-center border-b border-slate-150 py-3 text-sm">
                    <span class="text-slate-600 font-semibold">Tax payment (cash paid to tax officers versus Bank and electronic payment)</span>
                    <span class="font-bold text-emerald-800 bg-emerald-50 px-3 py-1 rounded-lg border border-emerald-100 text-base">{{ $scores['processing'] }}%</span>
                </div>
            </div>
        @else
            <p class="text-sm text-slate-400 py-6 text-center">No survey response submitted for Tax Processing.</p>
        @endif
    </div>

    <!-- Tab 4: Tax Enforcement -->
    <div id="panel-enforcement" class="space-y-6 hidden">
        <h3 class="text-lg font-bold text-slate-800 border-b border-slate-100 pb-3"><i class="fa-solid fa-gavel mr-2 text-emerald-600"></i> Enforcement Actions & Compliance</h3>
        @if($survey3)
            <div class="grid grid-cols-1 gap-y-4 max-w-4xl">
                <div class="flex justify-between items-center border-b border-slate-150 py-3 text-sm">
                    <span class="text-slate-600 font-semibold">Capacity for Taxpayer Audits</span>
                    <span class="font-bold text-emerald-800 bg-emerald-50 px-3 py-1 rounded-lg border border-emerald-100 text-base">{{ $scores['enforce_audit'] }}%</span>
                </div>
                <div class="flex justify-between items-center border-b border-slate-150 py-3 text-sm">
                    <span class="text-slate-600 font-semibold">Tax Awareness</span>
                    <span class="font-bold text-emerald-800 bg-emerald-50 px-3 py-1 rounded-lg border border-emerald-100 text-base">{{ $scores['enforce_awareness'] }}%</span>
                </div>
                <div class="flex justify-between items-center border-b border-slate-150 py-3 text-sm">
                    <span class="text-slate-600 font-semibold">Complaints</span>
                    <span class="font-bold text-emerald-800 bg-emerald-50 px-3 py-1 rounded-lg border border-emerald-100 text-base">{{ $scores['enforce_complaints'] }}%</span>
                </div>
                <div class="flex justify-between items-center border-b border-slate-150 py-3 text-sm">
                    <span class="text-slate-600 font-semibold">Double Taxation</span>
                    <span class="font-bold text-emerald-800 bg-emerald-50 px-3 py-1 rounded-lg border border-emerald-100 text-base">{{ $scores['enforce_double_tax'] }}%</span>
                </div>
            </div>
            
            <div class="border-t border-slate-100 pt-6 mt-6">
                <h4 class="text-sm font-bold text-slate-700 mb-4"><i class="fa-solid fa-address-card mr-2"></i> Coordinator Details</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                        <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Full Name</span>
                        <span class="font-bold text-slate-800">{{ $survey3->cd_name ?: 'N/A' }}</span>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                        <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Designation</span>
                        <span class="font-bold text-slate-800">{{ $survey3->cd_designation ?: 'N/A' }}</span>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                        <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Phone Number</span>
                        <span class="font-bold text-slate-800">{{ $survey3->cd_mobile ?: 'N/A' }}</span>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                        <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Email Address</span>
                        <span class="font-bold text-slate-800">{{ $survey3->cd_email ?: 'N/A' }}</span>
                    </div>
                </div>
            </div>
        @else
            <p class="text-sm text-slate-400 py-6 text-center">No survey response submitted for Tax Enforcement.</p>
        @endif
    </div>

</div>
@endsection

@section('scripts')
<script>
    function switchTab(tabId) {
        // Get all buttons and panels
        const panels = ['admin', 'procedures', 'processing', 'enforcement'];
        
        panels.forEach(p => {
            const panel = document.getElementById('panel-' + p);
            const btn = document.getElementById('btn-' + p);
            
            if (p === tabId) {
                panel.classList.remove('hidden');
                btn.className = "px-5 py-3 border-b-2 font-bold text-sm transition-all focus:outline-none border-emerald-600 text-emerald-700 active-tab-btn";
            } else {
                panel.classList.add('hidden');
                btn.className = "px-5 py-3 border-b-2 font-bold text-sm text-slate-500 hover:text-slate-700 transition-all focus:outline-none border-transparent";
            }
        });
    }
</script>
@endsection
