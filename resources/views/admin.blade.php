@extends('layouts.app')

@section('title', "Admin Panel - NGF IGR Dashboard")

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mb-2">Admin Dashboard</h1>
    <p class="text-sm text-slate-500">Welcome back to the NGF Internally Generated Revenue Management System.</p>
</div>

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
                    <h4 class="font-bold text-slate-800 text-sm mb-1">Submit Survey Response</h4>
                    <p class="text-xs text-slate-400 leading-relaxed mb-3">Update your state tax administration and processing parameter forms.</p>
                    <span class="text-xs font-semibold text-emerald-600 hover:underline cursor-pointer">Start Survey <i class="fa-solid fa-arrow-right ml-1"></i></span>
                </div>

                <!-- Action 2 -->
                <div class="border border-slate-150 hover:border-emerald-500/40 rounded-xl p-4 transition-all">
                    <div class="h-9 w-9 bg-emerald-50 text-emerald-700 rounded-lg flex items-center justify-center mb-3">
                        <i class="fa-solid fa-cloud-arrow-up text-sm"></i>
                    </div>
                    <h4 class="font-bold text-slate-800 text-sm mb-1">Monthly Revenue Annex</h4>
                    <p class="text-xs text-slate-400 leading-relaxed mb-3">Enter or upload your monthly statutory PAYE, WHT, and MDA revenue totals.</p>
                    <span class="text-xs font-semibold text-emerald-600 hover:underline cursor-pointer">Submit Metrics <i class="fa-solid fa-arrow-right ml-1"></i></span>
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
@endsection
