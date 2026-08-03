@extends('layouts.app')

@section('title', 'Assessment Questionnaire - NGF IGR Dashboard')

@section('content')

@if(!$showForm)
    <!-- Year Selection Landing Card -->
    <div class="max-w-xl mx-auto mt-12">
        <div class="glass-panel rounded-2xl p-8 shadow-md">
            <div class="flex items-center gap-3 mb-6">
                <div class="h-12 w-12 bg-emerald-50 text-emerald-700 rounded-xl flex items-center justify-center shadow-inner">
                    <i class="fa-solid fa-file-pen text-xl"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Assessment Questionnaire</h2>
                    <p class="text-xs text-slate-400">Start a new yearly submission or edit an existing response.</p>
                </div>
            </div>

            <form method="GET" action="/admin/survey" class="space-y-6">
                <div>
                    <label for="year" class="block text-sm font-bold text-slate-700 mb-2">Which year are you filling for?*</label>
                    <select name="year" id="year" required class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        <option value="">-- Select Year --</option>
                        @foreach($years as $y)
                            <option value="{{ $y->year }}">{{ $y->year }}</option>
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
    <!-- Full Tabbed Form -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mb-2">Assessment Questionnaire ({{ $selectedYear }})</h1>
            <p class="text-sm text-slate-500">Complete your state's assessment questionnaire</p>
        </div>
        <div class="flex gap-2 self-start">
            <a href="{{ route('admin.survey') }}" class="px-4 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-semibold rounded-xl text-xs transition-all flex items-center gap-1.5">
                <i class="fa-solid fa-rotate-left"></i> Change Year / New Submission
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

    @if(($survey && $survey->completed == 1) || ($survey1 && $survey1->completed == 1))
        <div class="bg-amber-50 border border-amber-200 text-amber-800 rounded-2xl p-4 mb-8 text-sm flex items-center gap-3">
            <i class="fa-solid fa-lock text-amber-600 text-lg"></i>
            <div>
                <strong class="block mb-0.5">Finalized Response</strong>
                This survey response entry is finalized for {{ $selectedYear }}. You can view the data but cannot make any further modifications.
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.survey.save') }}">
        @csrf
        <input type="hidden" name="year" value="{{ $selectedYear }}">
        <input type="hidden" name="quarter" value="All Quarter">

        <!-- Tabs Control -->
        <div class="border-b border-slate-200 mb-6 flex flex-wrap gap-2" id="tabs">
            <button type="button" onclick="switchTab('admin')" class="px-5 py-3 border-b-2 font-bold text-sm transition-all focus:outline-none border-emerald-600 text-emerald-700 active-tab-btn" id="btn-admin">
                1. Tax Administration
            </button>
            <button type="button" onclick="switchTab('procedures')" class="px-5 py-3 border-b-2 font-bold text-sm text-slate-500 hover:text-slate-700 transition-all focus:outline-none border-transparent" id="btn-procedures">
                2. Tax Procedures
            </button>
            <button type="button" onclick="switchTab('processing')" class="px-5 py-3 border-b-2 font-bold text-sm text-slate-500 hover:text-slate-700 transition-all focus:outline-none border-transparent" id="btn-processing">
                3. Tax Processing
            </button>
            <button type="button" onclick="switchTab('enforcement')" class="px-5 py-3 border-b-2 font-bold text-sm text-slate-500 hover:text-slate-700 transition-all focus:outline-none border-transparent" id="btn-enforcement">
                4. Tax Enforcement
            </button>
        </div>

        <!-- Disabled field overlay setting helper -->
        @php
            $isDisabled = ($survey && $survey->completed == 1) || ($survey1 && $survey1->completed == 1) ? 'disabled' : '';
        @endphp

        <!-- Tabs Content Panels -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 mb-8" id="tabContent">
            
            <!-- Tab 1: Tax Administration -->
            <div id="panel-admin" class="space-y-8">
                
                <!-- Section: Organisational and Institutional Arrangements -->
                <div>
                    <h3 class="text-lg font-bold text-slate-800 border-b border-slate-100 pb-3 mb-6"><i class="fa-solid fa-shield-halved mr-2 text-emerald-600"></i> Organisational and Institutional Arrangements</h3>
                    
                    <div class="space-y-6">
                        <!-- Question 1 -->
                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-150 space-y-4">
                            <label class="block text-sm font-bold text-slate-700">1. What is the composition of the Board of the SIRS?</label>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <span class="block text-xs font-bold text-slate-650">Top management of the SIRS only?*</span>
                                    <div class="flex gap-4">
                                        <label class="flex items-center gap-2 text-sm text-slate-600">
                                            <input type="radio" name="sbirs_mship_top" value="Yes" {{ $survey->sbirs_mship_top == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                        </label>
                                        <label class="flex items-center gap-2 text-sm text-slate-600">
                                            <input type="radio" name="sbirs_mship_top" value="No" {{ $survey->sbirs_mship_top == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="space-y-2">
                                    <span class="block text-xs font-bold text-slate-650">Top management of SIRS plus non-SIRS members?*</span>
                                    <div class="flex gap-4">
                                        <label class="flex items-center gap-2 text-sm text-slate-600">
                                            <input type="radio" name="sbirs_mship_toplus" value="Yes" {{ $survey->sbirs_mship_toplus == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                        </label>
                                        <label class="flex items-center gap-2 text-sm text-slate-600">
                                            <input type="radio" name="sbirs_mship_toplus" value="No" {{ $survey->sbirs_mship_toplus == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Grid for Questions 2 to 7 -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Question 2 -->
                            <div class="space-y-2">
                                <label for="sbirs_meet" class="block text-sm font-bold text-slate-700">2. The Board of the SIRS meets:*</label>
                                <select name="sbirs_meet" id="sbirs_meet" required {{ $isDisabled }} class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                    <option value="">-- Select Option --</option>
                                    <option value="Weekly" {{ $survey->sbirs_meet == 'Weekly' ? 'selected' : '' }}>Weekly</option>
                                    <option value="Monthly" {{ $survey->sbirs_meet == 'Monthly' ? 'selected' : '' }}>Monthly</option>
                                    <option value="Quarterly" {{ $survey->sbirs_meet == 'Quarterly' ? 'selected' : '' }}>Quarterly</option>
                                    <option value="Ad hoc" {{ $survey->sbirs_meet == 'Ad hoc' ? 'selected' : '' }}>Ad hoc</option>
                                    <option value="Never" {{ $survey->sbirs_meet == 'Never' ? 'selected' : '' }}>Never</option>
                                </select>
                            </div>

                            <!-- Question 3a -->
                            <div class="space-y-2">
                                <label for="sbirs_policy" class="block text-sm font-bold text-slate-700">3a. The Board/SIRS issues policy and regulatory guidance:*</label>
                                <select name="sbirs_policy" id="sbirs_policy" required {{ $isDisabled }} class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                    <option value="">-- Select Option --</option>
                                    <option value="Regularly" {{ $survey->sbirs_policy == 'Regularly' ? 'selected' : '' }}>Regularly</option>
                                    <option value="Ad hoc" {{ $survey->sbirs_policy == 'Ad hoc' ? 'selected' : '' }}>Ad hoc</option>
                                    <option value="Never" {{ $survey->sbirs_policy == 'Never' ? 'selected' : '' }}>Never</option>
                                </select>
                            </div>

                            <!-- Question 3b -->
                            <div class="space-y-2 md:col-span-2 bg-slate-50 p-4 rounded-xl border border-slate-150">
                                <label class="block text-sm font-bold text-slate-700 mb-2">3b. What is the nature of the policy/regulatory guidance? (tick as apply):*</label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <label class="flex items-center gap-2 text-xs text-slate-600">
                                        <input type="checkbox" name="nature_por" value="Tax policy changes" {{ $survey->nature_por == 'Tax policy changes' ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Tax policy changes
                                    </label>
                                    <label class="flex items-center gap-2 text-xs text-slate-600">
                                        <input type="checkbox" name="nature_por1" value="Tax guidance for staff" {{ $survey->nature_por1 == 'Tax guidance for staff' ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Tax guidance for staff
                                    </label>
                                    <label class="flex items-center gap-2 text-xs text-slate-600">
                                        <input type="checkbox" name="nature_por2" value="Tax guidance for public" {{ $survey->nature_por2 == 'Tax guidance for public' ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Tax guidance for public
                                    </label>
                                    <label class="flex items-center gap-2 text-xs text-slate-600">
                                        <input type="checkbox" name="nature_por3" value="Non-tax staff guidance (HR policy)" {{ $survey->nature_por3 == 'Non-tax staff guidance (HR policy)' ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Non-tax staff guidance (HR policy)
                                    </label>
                                    <div class="flex flex-col gap-1 sm:col-span-2">
                                        <label class="flex items-center gap-2 text-xs text-slate-600">
                                            <input type="checkbox" name="nature_por4" value="Other" {{ $survey->nature_por4 ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Other (Specify Below)
                                        </label>
                                        <input type="text" name="nature_por4_val" value="{{ $survey->nature_por4 }}" placeholder="Specify others..." class="bg-white border border-slate-200 rounded-lg px-2.5 py-1 text-xs focus:outline-none focus:ring-1 focus:ring-emerald-500" {{ $isDisabled }}>
                                    </div>
                                </div>
                            </div>

                            <!-- Question 4 -->
                            <div class="space-y-2">
                                <label for="sbirs_gov" class="block text-sm font-bold text-slate-700">4. The Board/SIRS reports to the Governor:*</label>
                                <select name="sbirs_gov" id="sbirs_gov" required {{ $isDisabled }} class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                    <option value="">-- Select Option --</option>
                                    <option value="Weekly" {{ $survey->sbirs_gov == 'Weekly' ? 'selected' : '' }}>Weekly</option>
                                    <option value="Monthly" {{ $survey->sbirs_gov == 'Monthly' ? 'selected' : '' }}>Monthly</option>
                                    <option value="Quarterly" {{ $survey->sbirs_gov == 'Quarterly' ? 'selected' : '' }}>Quarterly</option>
                                    <option value="Annually" {{ $survey->sbirs_gov == 'Annually' ? 'selected' : '' }}>Annually</option>
                                    <option value="Never" {{ $survey->sbirs_gov == 'Never' ? 'selected' : '' }}>Never</option>
                                </select>
                            </div>

                            <!-- Question 5 -->
                            <div class="space-y-2">
                                <label for="sbirs_scf" class="block text-sm font-bold text-slate-700">5. The Board/SIRS reports to the State Commissioner of Finance*</label>
                                <select name="sbirs_scf" id="sbirs_scf" required {{ $isDisabled }} class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                    <option value="">-- Select Option --</option>
                                    <option value="Weekly" {{ $survey->sbirs_scf == 'Weekly' ? 'selected' : '' }}>Weekly</option>
                                    <option value="Monthly" {{ $survey->sbirs_scf == 'Monthly' ? 'selected' : '' }}>Monthly</option>
                                    <option value="Quarterly" {{ $survey->sbirs_scf == 'Quarterly' ? 'selected' : '' }}>Quarterly</option>
                                    <option value="Annually" {{ $survey->sbirs_scf == 'Annually' ? 'selected' : '' }}>Annually</option>
                                    <option value="Never" {{ $survey->sbirs_scf == 'Never' ? 'selected' : '' }}>Never</option>
                                </select>
                            </div>

                            <!-- Question 6 -->
                            <div class="space-y-2">
                                <label for="sbirs_sha" class="block text-sm font-bold text-slate-700">6. The Board/SIRS reports to the State House of Assembly:*</label>
                                <select name="sbirs_sha" id="sbirs_sha" required {{ $isDisabled }} class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                    <option value="">-- Select Option --</option>
                                    <option value="Weekly" {{ $survey->sbirs_sha == 'Weekly' ? 'selected' : '' }}>Weekly</option>
                                    <option value="Monthly" {{ $survey->sbirs_sha == 'Monthly' ? 'selected' : '' }}>Monthly</option>
                                    <option value="Quarterly" {{ $survey->sbirs_sha == 'Quarterly' ? 'selected' : '' }}>Quarterly</option>
                                    <option value="Annually" {{ $survey->sbirs_sha == 'Annually' ? 'selected' : '' }}>Annually</option>
                                    <option value="Ad hoc" {{ $survey->sbirs_sha == 'Ad hoc' ? 'selected' : '' }}>Ad hoc</option>
                                    <option value="Never" {{ $survey->sbirs_sha == 'Never' ? 'selected' : '' }}>Never</option>
                                </select>
                            </div>

                            <!-- Question 7 -->
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-700">7. The Executive Chairman of the SIRS has a relevant professional qualification and/or experience.*</label>
                                <div class="flex gap-4 py-2">
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="sbirs_chair" value="Yes" {{ $survey->sbirs_chair == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="sbirs_chair" value="No" {{ $survey->sbirs_chair == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section: Availability and Sufficiency of SIRS Budget -->
                <div>
                    <h3 class="text-lg font-bold text-slate-800 border-b border-slate-100 pb-3 mb-6"><i class="fa-solid fa-money-bill-wave mr-2 text-emerald-600"></i> Availability and Sufficiency of SIRS Budget</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Question 8 -->
                        <div class="space-y-2 md:col-span-2">
                            <label for="sbirs_is" class="block text-sm font-bold text-slate-700">8. The SIRS is:*</label>
                            <select name="sbirs_is" id="sbirs_is" required {{ $isDisabled }} class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                <option value="">-- Select Option --</option>
                                <option value="Autonomous (full implementation of a law)" {{ $survey->sbirs_is == 'Autonomous (full implementation of a law)' ? 'selected' : '' }}>Autonomous (full implementation of a law)</option>
                                <option value="Semi-autonomous (partial implementation of a law)" {{ $survey->sbirs_is == 'Semi-autonomous (partial implementation of a law)' ? 'selected' : '' }}>Semi-autonomous (partial implementation of a law)</option>
                                <option value="A department or agency (no law in place)" {{ $survey->sbirs_is == 'A department or agency (no law in place)' ? 'selected' : '' }}>A department or agency (no law in place)</option>
                            </select>
                        </div>

                        <!-- Question 9a -->
                        <div class="space-y-2 md:col-span-2">
                            <label for="sbirs_fund" class="block text-sm font-bold text-slate-700">9a. The SIRS is funded:*</label>
                            <select name="sbirs_fund" id="sbirs_fund" required {{ $isDisabled }} class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                <option value="">-- Select Option --</option>
                                <option value="With a percentage of collection" {{ $survey->sbirs_fund == 'With a percentage of collection' ? 'selected' : '' }}>With a percentage of collection</option>
                                <option value="By appropriation in the state budget" {{ $survey->sbirs_fund == 'By appropriation in the state budget' ? 'selected' : '' }}>By appropriation in the state budget</option>
                                <option value="With a fixed sum from collection" {{ $survey->sbirs_fund == 'With a fixed sum from collection' ? 'selected' : '' }}>With a fixed sum from collection</option>
                                <option value="With a combination of income from collection while salaries are covered by the civil service" {{ $survey->sbirs_fund == 'With a combination of income from collection while salaries are covered by the civil service' ? 'selected' : '' }}>With a combination of income from collection while salaries are covered by the civil service</option>
                            </select>
                        </div>

                        <!-- Question 9b -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-700">9b. The funding covers operating costs:*</label>
                            <div class="flex gap-4 py-2">
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="sbirs_cost" value="Yes" {{ $survey->sbirs_cost == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                </label>
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="sbirs_cost" value="Partially" {{ $survey->sbirs_cost == 'Partially' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Partially
                                </label>
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="sbirs_cost" value="No" {{ $survey->sbirs_cost == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                </label>
                            </div>
                        </div>

                        <!-- Question 10 -->
                        <div class="space-y-2">
                            <label for="cap_cost_cov" class="block text-sm font-bold text-slate-700">10. How are capital costs covered?*</label>
                            <select name="cap_cost_cov" id="cap_cost_cov" required {{ $isDisabled }} class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                <option value="">-- Select Option --</option>
                                <option value="Regular funding from budget/cost of collection?" {{ $survey->cap_cost_cov == 'Regular funding from budget/cost of collection?' ? 'selected' : '' }}>Regular funding from budget/cost of collection?</option>
                                <option value="Special funding by State government?" {{ $survey->cap_cost_cov == 'Special funding by State government?' ? 'selected' : '' }}>Special funding by State government?</option>
                                <option value="Development partners?" {{ $survey->cap_cost_cov == 'Development partners?' ? 'selected' : '' }}>Development partners?</option>
                                <option value="None" {{ $survey->cap_cost_cov == 'None' ? 'selected' : '' }}>None</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Section: Salary Incentives, SIRS Staffs' Skills and Training Levels -->
                <div>
                    <h3 class="text-lg font-bold text-slate-800 border-b border-slate-100 pb-3 mb-6"><i class="fa-solid fa-graduation-cap mr-2 text-emerald-600"></i> Salary Incentives, SIRS Staffs' Skills and Training Levels</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Question 11a -->
                        <div class="space-y-2">
                            <label for="sbirs_emp" class="block text-sm font-bold text-slate-700">11a. What is the number of the SIRS employees?*</label>
                            <select name="sbirs_emp" id="sbirs_emp" required {{ $isDisabled }} class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                <option value="">-- Select Option --</option>
                                <option value="1000+" {{ $survey->sbirs_emp == '1000+' ? 'selected' : '' }}>1000+</option>
                                <option value="600 - 1000" {{ $survey->sbirs_emp == '600 - 1000' ? 'selected' : '' }}>600 - 1000</option>
                                <option value="400 - 600" {{ $survey->sbirs_emp == '400 - 600' ? 'selected' : '' }}>400 - 600</option>
                                <option value="200 - 400" {{ $survey->sbirs_emp == '200 - 400' ? 'selected' : '' }}>200 - 400</option>
                                <option value="100 - 200" {{ $survey->sbirs_emp == '100 - 200' ? 'selected' : '' }}>100 - 200</option>
                            </select>
                        </div>

                        <!-- Question 11b -->
                        <div class="space-y-2">
                            <label for="core_tax" class="block text-sm font-bold text-slate-700">11b. How many of the staff are in core tax roles?</label>
                            <input type="number" name="core_tax" id="core_tax" value="{{ $survey->core_tax }}" {{ $isDisabled }} placeholder="Integer number" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>

                        <!-- Question 11c -->
                        <div class="space-y-2">
                            <label for="support_role" class="block text-sm font-bold text-slate-700">11c. How many are in support roles (i.e.. non-tax)?</label>
                            <input type="number" name="support_role" id="support_role" value="{{ $survey->support_role }}" {{ $isDisabled }} placeholder="Integer number" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>

                        <!-- Question 11d -->
                        <div class="space-y-2">
                            <label for="tax_staff" class="block text-sm font-bold text-slate-700">11d. Number of staff with professional tax qualification (certified by FIRS, JTB, CITN etc):*</label>
                            <select name="tax_staff" id="tax_staff" required {{ $isDisabled }} class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                <option value="">-- Select Option --</option>
                                <option value="1 to 10" {{ $survey->tax_staff == '1 to 10' ? 'selected' : '' }}>1 to 10</option>
                                <option value="11 to 25" {{ $survey->tax_staff == '11 to 25' ? 'selected' : '' }}>11 to 25</option>
                                <option value="26 to 50" {{ $survey->tax_staff == '26 to 50' ? 'selected' : '' }}>26 to 50</option>
                                <option value="51 to 100" {{ $survey->tax_staff == '51 to 100' ? 'selected' : '' }}>51 to 100</option>
                                <option value="100+" {{ $survey->tax_staff == '100+' ? 'selected' : '' }}>100+</option>
                            </select>
                        </div>

                        <!-- Question 12 -->
                        <div class="space-y-2">
                            <label for="capacity_building" class="block text-sm font-bold text-slate-700">12. Has the SIRS undertaken any capacity building programme facilitated by experts?*</label>
                            <select name="capacity_building" id="capacity_building" required {{ $isDisabled }} class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                <option value="">-- Select Option --</option>
                                <option value="In the last 6months" {{ $survey->capacity_building == 'In the last 6months' ? 'selected' : '' }}>In the last 6months</option>
                                <option value="In the last year" {{ $survey->capacity_building == 'In the last year' ? 'selected' : '' }}>In the last year</option>
                                <option value="More than 1 year ago" {{ $survey->capacity_building == 'More than 1 year ago' ? 'selected' : '' }}>More than 1 year ago</option>
                                <option value="Never" {{ $survey->capacity_building == 'Never' ? 'selected' : '' }}>Never</option>
                            </select>
                        </div>

                        <!-- Question 13 -->
                        <div class="space-y-2">
                            <label for="attended_training" class="block text-sm font-bold text-slate-700">13. When was the last JTB Inspector of Taxes training conducted for the SIRS technical staff?*</label>
                            <select name="attended_training" id="attended_training" required {{ $isDisabled }} class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                <option value="">-- Select Option --</option>
                                <option value="Last year" {{ $survey->attended_training == 'Last year' ? 'selected' : '' }}>Last year</option>
                                <option value="Last 2 years" {{ $survey->attended_training == 'Last 2 years' ? 'selected' : '' }}>Last 2 years</option>
                                <option value="Last 5 years" {{ $survey->attended_training == 'Last 5 years' ? 'selected' : '' }}>Last 5 years</option>
                            </select>
                        </div>

                        <!-- Question 14a -->
                        <div class="space-y-2">
                            <label for="trainin_program" class="block text-sm font-bold text-slate-700">14a. Is there a training programme for all staff or only technical staff?*</label>
                            <select name="trainin_program" id="trainin_program" required {{ $isDisabled }} class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                <option value="">-- Select Option --</option>
                                <option value="All staff" {{ $survey->trainin_program == 'All staff' ? 'selected' : '' }}>All staff</option>
                                <option value="Technical staff only" {{ $survey->trainin_program == 'Technical staff only' ? 'selected' : '' }}>Technical staff only</option>
                                <option value="Ad-hoc" {{ $survey->trainin_program == 'Ad-hoc' ? 'selected' : '' }}>Ad-hoc</option>
                            </select>
                        </div>

                        <!-- Question 15 -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-700">15. Does the SIRS have a separate salary/incentive structure from the civil service?*</label>
                            <div class="flex gap-4 py-2">
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="sal_structure" value="Yes" {{ $survey->sal_structure == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                </label>
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="sal_structure" value="No" {{ $survey->sal_structure == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                </label>
                            </div>
                        </div>

                        <!-- Question 16a -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-700">16a. Does the SIRS conduct performance appraisals?*</label>
                            <div class="flex gap-4 py-2">
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="perform_app" value="Yes" {{ $survey->perform_app == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                </label>
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="perform_app" value="No" {{ $survey->perform_app == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                </label>
                            </div>
                        </div>

                        <!-- Question 17 -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-700">17. Does the SIRS have any performance pay scheme(s)?*</label>
                            <div class="flex gap-4 py-2">
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="pay_scheme" value="Yes" {{ $survey->pay_scheme == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                </label>
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="pay_scheme" value="No" {{ $survey->pay_scheme == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                </label>
                            </div>
                        </div>

                        <!-- Question 18a -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-700">18a. Does the SIRS have any contracted staff on a special salary scale?*</label>
                            <div class="flex gap-4 py-2">
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="contract_staff" value="Yes" {{ $survey->contract_staff == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                </label>
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="contract_staff" value="No" {{ $survey->contract_staff == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                </label>
                            </div>
                        </div>

                        <!-- Question 19 -->
                        <div class="space-y-2">
                            <label for="num_political" class="block text-sm font-bold text-slate-700">19. How many of the SIRS staff are political appointees?*</label>
                            <input type="number" name="num_political" id="num_political" value="{{ $survey->num_political }}" required {{ $isDisabled }} placeholder="Integer number" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>

                        <!-- Question 20a -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-700">20a. Does the SIRS have ad hoc or temporary staff?*</label>
                            <div class="flex gap-4 py-2">
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="ad_hoc" value="Yes" {{ $survey->ad_hoc == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                </label>
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="ad_hoc" value="No" {{ $survey->ad_hoc == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section: SIRS Outreach in Districts (Number of Tax Offices) -->
                <div>
                    <h3 class="text-lg font-bold text-slate-800 border-b border-slate-100 pb-3 mb-6"><i class="fa-solid fa-map-location-dot mr-2 text-emerald-600"></i> SIRS Outreach in Districts (Number of Tax Offices)</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Question 21 -->
                        <div class="space-y-2">
                            <label for="num_offices" class="block text-sm font-bold text-slate-700">21. How many field offices does the SIRS have?*</label>
                            <input type="number" name="num_offices" id="num_offices" value="{{ $survey->num_offices }}" required {{ $isDisabled }} placeholder="Integer number" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>

                        <!-- Question 22 -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-700">22. Does the SIRS have a field office in each local government?*</label>
                            <div class="flex gap-4 py-2">
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="zone_num" value="Yes" {{ $survey->zone_num == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                </label>
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="zone_num" value="No" {{ $survey->zone_num == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                </label>
                            </div>
                        </div>

                        <!-- Question 23a -->
                        <div class="space-y-4 md:col-span-2 bg-slate-50 p-4 rounded-xl border border-slate-150">
                            <label class="block text-sm font-bold text-slate-700">23a. How many field offices have the following: (please insert numbers that apply)*</label>
                            <span class="block text-xs text-rose-600 font-semibold mb-2">Note: The sum of i, ii, and iii should be equal to the number of field offices in the State, as stated in question 21.</span>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div class="space-y-1">
                                    <label for="full_ict" class="block text-xs font-bold text-slate-650">23a(i). Full ICT capability</label>
                                    <input type="number" name="full_ict" id="full_ict" value="{{ $survey->full_ict }}" required {{ $isDisabled }} placeholder="Integer number" class="w-full bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:ring-1 focus:ring-emerald-500">
                                </div>
                                <div class="space-y-1">
                                    <label for="partial_ict" class="block text-xs font-bold text-slate-650">23a(ii). Partial ICT capability</label>
                                    <input type="number" name="partial_ict" id="partial_ict" value="{{ $survey->partial_ict }}" required {{ $isDisabled }} placeholder="Integer number" class="w-full bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:ring-1 focus:ring-emerald-500">
                                </div>
                                <div class="space-y-1">
                                    <label for="no_ict" class="block text-xs font-bold text-slate-650">23a(iii). No ICT capability</label>
                                    <input type="number" name="no_ict" id="no_ict" value="{{ $survey->no_ict }}" required {{ $isDisabled }} placeholder="Integer number" class="w-full bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:ring-1 focus:ring-emerald-500">
                                </div>
                            </div>
                        </div>

                        <!-- Question 23b -->
                        <div class="space-y-2">
                            <label for="tech_staff" class="block text-sm font-bold text-slate-700">23b. How many field offices have technically trained staff?</label>
                            <input type="number" name="tech_staff" id="tech_staff" value="{{ $survey->tech_staff }}" {{ $isDisabled }} placeholder="Integer number" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>

                        <!-- Question 23c -->
                        <div class="space-y-2">
                            <label for="internet" class="block text-sm font-bold text-slate-700">23c. How many field offices have internet connection?</label>
                            <input type="number" name="internet" id="internet" value="{{ $survey->internet }}" {{ $isDisabled }} placeholder="Integer number" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>

                        <!-- Question 24a -->
                        <div class="space-y-2 md:col-span-2 bg-slate-50 p-4 rounded-xl border border-slate-150">
                            <label class="block text-sm font-bold text-slate-700 mb-2">24a. What is the frequency for field offices to submit reports: (tick as apply)*</label>
                            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                                <label class="flex items-center gap-2 text-xs text-slate-600">
                                    <input type="checkbox" name="field_report" value="Weekly" {{ $survey->field_report == 'Weekly' ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Weekly
                                </label>
                                <label class="flex items-center gap-2 text-xs text-slate-600">
                                    <input type="checkbox" name="field_report1" value="Monthly" {{ $survey->field_report1 == 'Monthly' ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Monthly
                                </label>
                                <label class="flex items-center gap-2 text-xs text-slate-600">
                                    <input type="checkbox" name="field_report2" value="Quarterly" {{ $survey->field_report2 == 'Quarterly' ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Quarterly
                                </label>
                                <label class="flex items-center gap-2 text-xs text-slate-600">
                                    <input type="checkbox" name="field_report3" value="Ad hoc" {{ $survey->field_report3 == 'Ad hoc' ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Ad hoc
                                </label>
                                <label class="flex items-center gap-2 text-xs text-slate-600">
                                    <input type="checkbox" name="field_report4" value="Never" {{ $survey->field_report4 == 'Never' ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Never
                                </label>
                            </div>
                        </div>

                        <!-- Question 24b -->
                        <div class="space-y-2">
                            <label for="report_method" class="block text-sm font-bold text-slate-700">24b. How are the reports submitted?</label>
                            <select name="report_method" id="report_method" {{ $isDisabled }} class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                <option value="">-- Select Option --</option>
                                <option value="Electronically" {{ $survey->report_method == 'Electronically' ? 'selected' : '' }}>Electronically</option>
                                <option value="Paper" {{ $survey->report_method == 'Paper' ? 'selected' : '' }}>Paper</option>
                                <option value="Both" {{ $survey->report_method == 'Both' ? 'selected' : '' }}>Both</option>
                            </select>
                        </div>

                        <!-- Question 24c -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-700">24c. Has any process been altered due to reports submitted in the last year?</label>
                            <div class="flex gap-4 py-2">
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="alter_target" value="Yes" {{ $survey->alter_target == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} class="text-emerald-600 focus:ring-emerald-500"> Yes
                                </label>
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="alter_target" value="No" {{ $survey->alter_target == 'No' ? 'checked' : '' }} {{ $isDisabled }} class="text-emerald-600 focus:ring-emerald-500"> No
                                </label>
                            </div>
                        </div>

                        <!-- Question 25 -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-700">25. Is there a standard format for most reports?</label>
                            <div class="flex gap-4 py-2">
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="standardrpt_format" value="Yes" {{ $survey->standardrpt_format == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} class="text-emerald-600 focus:ring-emerald-500"> Yes
                                </label>
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="standardrpt_format" value="No" {{ $survey->standardrpt_format == 'No' ? 'checked' : '' }} {{ $isDisabled }} class="text-emerald-600 focus:ring-emerald-500"> No
                                </label>
                            </div>
                        </div>

                        <!-- Question 26a -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-700">26a. Does the SIRS own a functional and up-to-date website?</label>
                            <div class="flex gap-4 py-2">
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="function_website" value="Yes" {{ $survey->function_website == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} class="text-emerald-600 focus:ring-emerald-500"> Yes
                                </label>
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="function_website" value="No" {{ $survey->function_website == 'No' ? 'checked' : '' }} {{ $isDisabled }} class="text-emerald-600 focus:ring-emerald-500"> No
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Tab 2: Tax Procedures -->
            <div id="panel-procedures" class="space-y-8 hidden">
                
                <!-- Explainer Card -->
                <div class="bg-gradient-to-r from-emerald-50 to-teal-50 border-l-4 border-emerald-500 p-5 rounded-xl">
                    <h4 class="text-sm font-bold text-emerald-800 mb-1">Tax Procedures (Registration, Filing, Assessment and Payment)</h4>
                    <p class="text-xs text-emerald-700 leading-relaxed font-medium">
                        These procedures and processes are at the core of any tax administration. Taxpayers need to be enumerated and registered; they need to file returns (with a self-assessment) and they need to pay their taxes either self-assessed or assessed by the SBIRS (best of judgement assessments).
                    </p>
                </div>
                
                <!-- Section: Taxpayer Registration & Guidance -->
                <div>
                    <h3 class="text-lg font-bold text-slate-800 border-b border-slate-100 pb-3 mb-6"><i class="fa-solid fa-list-check mr-2 text-emerald-600"></i> Taxpayer Registration & Guidance</h3>
                    
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Question 27 -->
                            <div class="space-y-2">
                                <label for="num_reg_taxpayer" class="block text-sm font-bold text-slate-700">27. What is the number of registered taxpayers under TIN?</label>
                                <input type="number" name="num_reg_taxpayer" id="num_reg_taxpayer" value="{{ $survey1->num_reg_taxpayer }}" {{ $isDisabled }} placeholder="Enter integer number" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            </div>

                            <!-- Question 28 -->
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-700">28. Is the state's TIN record fully captured on the national JTB database?*</label>
                                <div class="flex gap-4 py-2">
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="tin_captured" value="Yes" {{ $survey1->tin_captured == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="tin_captured" value="No" {{ $survey1->tin_captured == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="tin_captured" value="Partially" {{ $survey1->tin_captured == 'Partially' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Partially
                                    </label>
                                </div>
                            </div>

                            <!-- Question 29 -->
                            <div class="space-y-2">
                                <label for="tin_often_updated" class="block text-sm font-bold text-slate-700">29. How often are TINs issued by the SIRS updated on the national database?*</label>
                                <select name="tin_often_updated" id="tin_often_updated" required {{ $isDisabled }} class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                    <option value="">-- Select Option --</option>
                                    <option value="Daily" {{ $survey1->tin_often_updated == 'Daily' ? 'selected' : '' }}>Daily</option>
                                    <option value="Monthly" {{ $survey1->tin_often_updated == 'Monthly' ? 'selected' : '' }}>Monthly</option>
                                    <option value="Quarterly" {{ $survey1->tin_often_updated == 'Quarterly' ? 'selected' : '' }}>Quarterly</option>
                                    <option value="Annually" {{ $survey1->tin_often_updated == 'Annually' ? 'selected' : '' }}>Annually</option>
                                </select>
                            </div>
                        </div>

                        <!-- Question 30 -->
                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-150 space-y-4">
                            <label class="block text-sm font-bold text-slate-700">30. How is the TIN database used in the administration of tax in the State?*</label>
                            
                            <div class="space-y-4">
                                <div class="flex justify-between items-center border-b border-slate-200/60 pb-2">
                                    <span class="text-xs font-bold text-slate-650">Used in making assessments in the absence of a self-assessment?*</span>
                                    <div class="flex gap-4">
                                        <label class="flex items-center gap-2 text-xs text-slate-600">
                                            <input type="radio" name="make_assess" value="Yes" {{ $survey1->make_assess == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                        </label>
                                        <label class="flex items-center gap-2 text-xs text-slate-600">
                                            <input type="radio" name="make_assess" value="No" {{ $survey1->make_assess == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="flex justify-between items-center border-b border-slate-200/60 pb-2">
                                    <span class="text-xs font-bold text-slate-650">Used in taxpayer engagement strategies to identify target groups?*</span>
                                    <div class="flex gap-4">
                                        <label class="flex items-center gap-2 text-xs text-slate-600">
                                            <input type="radio" name="taxpayer_engage" value="Yes" {{ $survey1->taxpayer_engage == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                        </label>
                                        <label class="flex items-center gap-2 text-xs text-slate-600">
                                            <input type="radio" name="taxpayer_engage" value="No" {{ $survey1->taxpayer_engage == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                        </label>
                                    </div>
                                </div>

                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-bold text-slate-650">Used in target setting and planning?*</span>
                                    <div class="flex gap-4">
                                        <label class="flex items-center gap-2 text-xs text-slate-600">
                                            <input type="radio" name="target_setting" value="Yes" {{ $survey1->target_setting == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                        </label>
                                        <label class="flex items-center gap-2 text-xs text-slate-600">
                                            <input type="radio" name="target_setting" value="No" {{ $survey1->target_setting == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Question 31 -->
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-700">31. Do all government employees at State MDA and LGA level have TINs?*</label>
                                <div class="flex gap-4 py-2">
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="have_tin" value="Yes" {{ $survey1->have_tin == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="have_tin" value="No" {{ $survey1->have_tin == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                </div>
                            </div>

                            <!-- Question 32 -->
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-700">32. Does the SIRS issue a registration pack with basic guidance to new taxpayers at the point of registration?* <span class="text-xs font-normal text-slate-500">(This should be a document that gives the taxpayer basic information such as rights, obligations, filing and payment due dates.)</span></label>
                                <div class="flex gap-4 py-2">
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="reg_pack" value="Yes" {{ $survey1->reg_pack == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="reg_pack" value="No" {{ $survey1->reg_pack == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                </div>
                            </div>

                            <!-- Question 33a -->
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-700">33a. Does the SIRS use a new and simplified tax return? <span class="text-xs font-normal text-slate-500">(This should not be the print of the return form that refers to allowances etc that are no longer applicable.)</span></label>
                                <div class="flex gap-4 py-2">
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="new_tax" value="Yes" {{ $survey1->new_tax == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="new_tax" value="No" {{ $survey1->new_tax == 'No' ? 'checked' : '' }} {{ $isDisabled }} class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                </div>
                            </div>

                            <!-- Question 33c -->
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-700">33c. Is the form standardised, well laid out and legible?*</label>
                                <div class="flex gap-4 py-2">
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="standard_form" value="Yes" {{ $survey1->standard_form == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="standard_form" value="No" {{ $survey1->standard_form == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                </div>
                            </div>

                            <!-- Question 34a -->
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-700">34a. Are these tax returns freely and publicly available?*</label>
                                <div class="flex gap-4 py-2">
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="avail_public" value="Yes" {{ $survey1->avail_public == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="avail_public" value="No" {{ $survey1->avail_public == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                </div>
                            </div>

                            <!-- Question 34b -->
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-700">34b. Are they given out as part of the TIN registration pack?* <span class="text-xs font-normal text-slate-500">(If yes, we would like to see a copy of the pack and staff guidance.)</span></label>
                                <div class="flex gap-4 py-2">
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="pack_content" value="Yes" {{ $survey1->pack_content == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="pack_content" value="No" {{ $survey1->pack_content == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Question 34c -->
                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-150 space-y-2">
                            <label class="block text-sm font-bold text-slate-700 mb-2">34c. Are they available on request? (Tick all that apply)*</label>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                <label class="flex items-center gap-2 text-xs text-slate-600">
                                    <input type="checkbox" name="avail_req" value="Field offices" {{ $survey1->avail_req == 'Field offices' ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Field offices
                                </label>
                                <label class="flex items-center gap-2 text-xs text-slate-600">
                                    <input type="checkbox" name="avail_req1" value="Head office" {{ $survey1->avail_req1 == 'Head office' ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Head office
                                </label>
                                <label class="flex items-center gap-2 text-xs text-slate-600">
                                    <input type="checkbox" name="avail_req2" value="Mobile information points" {{ $survey1->avail_req2 == 'Mobile information points' ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Mobile information points
                                </label>
                                <label class="flex items-center gap-2 text-xs text-slate-600">
                                    <input type="checkbox" name="avail_req3" value="Sensitisation events" {{ $survey1->avail_req3 == 'Sensitisation events' ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Sensitisation events
                                </label>
                                <label class="flex items-center gap-2 text-xs text-slate-600">
                                    <input type="checkbox" name="avail_req4" value="Help desks" {{ $survey1->avail_req4 == 'Help desks' ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Help desks
                                </label>
                                <label class="flex items-center gap-2 text-xs text-slate-600">
                                    <input type="checkbox" name="avail_req5" value="Online" {{ $survey1->avail_req5 == 'Online' ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Online
                                </label>
                                <div class="flex flex-col gap-1 sm:col-span-2">
                                    <label class="flex items-center gap-2 text-xs text-slate-600">
                                        <input type="checkbox" name="avail_req6" value="Other" {{ $survey1->avail_req6 ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Other (Specify Below)
                                    </label>
                                    <input type="text" name="avail_req6_val" value="{{ $survey1->avail_req6 }}" placeholder="Specify other request locations..." class="bg-white border border-slate-200 rounded-lg px-2.5 py-1 text-xs focus:outline-none focus:ring-1 focus:ring-emerald-500" {{ $isDisabled }}>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Question 35a -->
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-700">35a. Is there clear guidance to completing tax returns?*</label>
                                <div class="flex gap-4 py-2">
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="guidance" value="Yes" {{ $survey1->guidance == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="guidance" value="No" {{ $survey1->guidance == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                </div>
                            </div>

                            <!-- Question 36 -->
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-700">36. Are they available online?*</label>
                                <div class="flex gap-4 py-2">
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="avail_online" value="Yes" {{ $survey1->avail_online == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="avail_online" value="No" {{ $survey1->avail_online == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section: Efficiency of tax assessment method -->
                <div>
                    <h3 class="text-lg font-bold text-slate-800 border-b border-slate-100 pb-3 mb-6"><i class="fa-solid fa-scale-balanced mr-2 text-emerald-600"></i> Efficiency of tax assessment method (best of judgement by tax officers versus self-assessment)</h3>
                    
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Question 37 -->
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-700">37. Are assessments almost always issued by the SIRS?*</label>
                                <div class="flex gap-4 py-2">
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="sbirs_assessment" value="Yes" {{ $survey1->sbirs_assessment == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="sbirs_assessment" value="No" {{ $survey1->sbirs_assessment == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                </div>
                            </div>

                            <!-- Question 38 -->
                            <div class="space-y-2">
                                <label for="self_assessment" class="block text-sm font-bold text-slate-700">38. How does self-assessment operate in practice in the State?*</label>
                                <select name="self_assessment" id="self_assessment" required {{ $isDisabled }} class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                    <option value="">-- Select Option --</option>
                                    <option value="Most of the time" {{ $survey1->self_assessment == 'Most of the time' ? 'selected' : '' }}>Most of the time</option>
                                    <option value="Sometimes" {{ $survey1->self_assessment == 'Sometimes' ? 'selected' : '' }}>Sometimes</option>
                                    <option value="Rarely" {{ $survey1->self_assessment == 'Rarely' ? 'selected' : '' }}>Rarely</option>
                                    <option value="Never" {{ $survey1->self_assessment == 'Never' ? 'selected' : '' }}>Never</option>
                                </select>
                            </div>
                        </div>

                        <!-- Question 39 -->
                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-150 space-y-2">
                            <label class="block text-sm font-bold text-slate-700 mb-2">39. Do you get self-assessment returns covering the following taxes? (Please tick as apply)*</label>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                <label class="flex items-center gap-2 text-xs text-slate-600">
                                    <input type="checkbox" name="self_assesscover" value="Personal Income Tax" {{ $survey1->self_assesscover == 'Personal Income Tax' ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Personal Income Tax
                                </label>
                                <label class="flex items-center gap-2 text-xs text-slate-600">
                                    <input type="checkbox" name="self_assesscover1" value="Capital Gains Tax" {{ $survey1->self_assesscover1 == 'Capital Gains Tax' ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Capital Gains Tax
                                </label>
                                <label class="flex items-center gap-2 text-xs text-slate-600">
                                    <input type="checkbox" name="self_assesscover2" value="Sales Tax" {{ $survey1->self_assesscover2 == 'Sales Tax' ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Sales Tax
                                </label>
                                <div class="flex flex-col gap-1">
                                    <label class="flex items-center gap-2 text-xs text-slate-600">
                                        <input type="checkbox" name="self_assesscover3" value="Others" {{ $survey1->self_assesscover3 ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Others (Specify Below)
                                    </label>
                                    <input type="text" name="self_assesscover3_val" value="{{ $survey1->self_assesscover3 }}" placeholder="Specify other taxes..." class="bg-white border border-slate-200 rounded-lg px-2.5 py-1 text-xs focus:outline-none focus:ring-1 focus:ring-emerald-500" {{ $isDisabled }}>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Question 40 -->
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-700">40. Do you have any desk guidance for staff making objective Best of Judgement (BoJ) assessments?*</label>
                                <div class="flex gap-4 py-2">
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="desk_guide" value="Yes" {{ $survey1->desk_guide == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="desk_guide" value="No" {{ $survey1->desk_guide == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                </div>
                            </div>

                            <!-- Question 41 -->
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-700">41. Are the taxpayers' rights to object to an SIRS best of judgement assessment clearly communicated?*</label>
                                <div class="flex gap-4 py-2">
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="object_right" value="Yes" {{ $survey1->object_right == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="object_right" value="No" {{ $survey1->object_right == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                </div>
                            </div>

                            <!-- Question 42a -->
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-700">42a. Do you have a documented Objection to Assessments Process?*</label>
                                <div class="flex gap-4 py-2">
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="doc_appeal" value="Yes" {{ $survey1->doc_appeal == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="doc_appeal" value="No" {{ $survey1->doc_appeal == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                </div>
                            </div>

                            <!-- Question 43 -->
                            <div class="space-y-2">
                                <label for="referred" class="block text-sm font-bold text-slate-700">43. In the last year, how many objections have been referred to the Tax Appeal Tribunal that covers your state in the last year?*</label>
                                <select name="referred" id="referred" required {{ $isDisabled }} class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                    <option value="">-- Select Option --</option>
                                    <option value="0 -10 Objections" {{ $survey1->referred == '0 -10 Objections' ? 'selected' : '' }}>0 -10 Objections</option>
                                    <option value="10 – 20 Objections" {{ $survey1->referred == '10 – 20 Objections' ? 'selected' : '' }}>10 – 20 Objections</option>
                                    <option value="20 – 50 Objections" {{ $survey1->referred == '20 – 50 Objections' ? 'selected' : '' }}>20 – 50 Objections</option>
                                    <option value="50+ Objections" {{ $survey1->referred == '50+ Objections' ? 'selected' : '' }}>50+ Objections</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab 3: Tax Processing -->
            <div id="panel-processing" class="space-y-8 hidden">
                
                <!-- Explainer Card -->
                <div class="bg-gradient-to-r from-emerald-50 to-teal-50 border-l-4 border-emerald-500 p-5 rounded-xl">
                    <h4 class="text-sm font-bold text-emerald-800 mb-1">Tax Processing (Manual Versus Automated)</h4>
                    <p class="text-xs text-emerald-700 leading-relaxed font-medium">
                        Automation of tax processing represents a major shift from manual systems, improving accuracy, auditability, speed of processing, and reducing opportunities for leakage and corruption across all tax offices.
                    </p>
                </div>

                <h3 class="text-lg font-bold text-slate-800 border-b border-slate-100 pb-3 mb-6"><i class="fa-solid fa-server mr-2 text-emerald-600"></i> Collection Channels & Audits</h3>
                
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Question 44a -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-700">44a. Is there a central platform for collection of taxes in the state?*</label>
                            <div class="flex gap-4 py-2">
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="central_platform" value="Yes" {{ $survey2->central_platform == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                </label>
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="central_platform" value="No" {{ $survey2->central_platform == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                </label>
                            </div>
                        </div>

                        <!-- Question 45 -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-700">45. Is the platform automated?*</label>
                            <div class="flex gap-4 py-2">
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="auto_platform" value="Yes" {{ $survey2->auto_platform == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                </label>
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="auto_platform" value="No" {{ $survey2->auto_platform == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Question 46 -->
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-150 space-y-4">
                        <label class="block text-sm font-bold text-slate-700">46. Does it provide management and accounting information?*</label>
                        
                        <div class="space-y-4">
                            <div class="flex justify-between items-center border-b border-slate-200/60 pb-2">
                                <span class="text-xs font-bold text-slate-650">Online:</span>
                                <div class="flex gap-4">
                                    <label class="flex items-center gap-2 text-xs text-slate-600">
                                        <input type="radio" name="online_acc" value="Yes" {{ $survey2->online_acc == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-xs text-slate-600">
                                        <input type="radio" name="online_acc" value="No" {{ $survey2->online_acc == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                </div>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-xs font-bold text-slate-650">In real time:</span>
                                <div class="flex gap-4">
                                    <label class="flex items-center gap-2 text-xs text-slate-600">
                                        <input type="radio" name="realtime_acc" value="Yes" {{ $survey2->realtime_acc == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-xs text-slate-600">
                                        <input type="radio" name="realtime_acc" value="No" {{ $survey2->realtime_acc == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Question 47a -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-700">47a. Does the SIRS use agents/tax consultants to collect taxes/levies on their behalf?*</label>
                            <div class="flex gap-4 py-2">
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="use_consultant" value="Yes" {{ $survey2->use_consultant == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                </label>
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="use_consultant" value="No" {{ $survey2->use_consultant == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                </label>
                            </div>
                        </div>

                        <!-- Question 48a -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-700">48a. Does any MDA collect taxes/levies/charges on behalf of the SIRS?*</label>
                            <div class="flex gap-4 py-2">
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="govt_dept" value="Yes" {{ $survey2->govt_dept == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                </label>
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="govt_dept" value="No" {{ $survey2->govt_dept == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                </label>
                            </div>
                        </div>

                        <!-- Question 49a -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-700">49a. Does the SIRS collect any revenue on behalf of the Local Government?*</label>
                            <div class="flex gap-4 py-2">
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="sbircollect_lg" value="Yes" {{ $survey2->sbircollect_lg == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                </label>
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="sbircollect_lg" value="No" {{ $survey2->sbircollect_lg == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                </label>
                            </div>
                        </div>

                        <!-- Question 50 -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-700">50. Does the SIRS collect all MDA revenues?*</label>
                            <div class="flex gap-4 py-2">
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="sbircollect_mda" value="Yes" {{ $survey2->sbircollect_mda == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                </label>
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="sbircollect_mda" value="No" {{ $survey2->sbircollect_mda == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Question 51a -->
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-150 space-y-4">
                        <label class="block text-sm font-bold text-slate-700">51a. What is the accounting mechanism?*</label>
                        
                        <div class="flex justify-between items-center">
                            <span class="text-xs font-bold text-slate-650">Is the payment of all taxes and levies direct to a nominated government account held in a bank in All cases?</span>
                            <div class="flex gap-4">
                                <label class="flex items-center gap-2 text-xs text-slate-600">
                                    <input type="radio" name="all_cases" value="Yes" {{ $survey2->all_cases == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                </label>
                                <label class="flex items-center gap-2 text-xs text-slate-600">
                                    <input type="radio" name="all_cases" value="No" {{ $survey2->all_cases == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Question 52a & 53a -->
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-150 space-y-4">
                        <label class="block text-sm font-bold text-slate-700">52a &amp; 53a. Checks and balances for audit purposes*</label>
                        
                        <div class="space-y-4">
                            <div class="flex justify-between items-center border-b border-slate-200/60 pb-2">
                                <span class="text-xs font-bold text-slate-650">52a. Does the State Internal Audit unit audit the payments of taxes and levies collected?*</span>
                                <div class="flex gap-4">
                                    <label class="flex items-center gap-2 text-xs text-slate-600">
                                        <input type="radio" name="payment_audit" value="Yes" {{ $survey2->payment_audit == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-xs text-slate-600">
                                        <input type="radio" name="payment_audit" value="No" {{ $survey2->payment_audit == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                </div>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-xs font-bold text-slate-650">53a. Does the State conduct external audits for payments collected in respect of taxes and levies?*</span>
                                <div class="flex gap-4">
                                    <label class="flex items-center gap-2 text-xs text-slate-600">
                                        <input type="radio" name="conext_audit" value="Yes" {{ $survey2->conext_audit == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-xs text-slate-600">
                                        <input type="radio" name="conext_audit" value="No" {{ $survey2->conext_audit == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Question 54 -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-700">54. Is there a revenue accounting department in the SIRS?*</label>
                            <div class="flex gap-4 py-2">
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="rev_dept" value="Yes" {{ $survey2->rev_dept == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                </label>
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="rev_dept" value="No" {{ $survey2->rev_dept == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                </label>
                            </div>
                        </div>

                        <!-- Question 55 -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-700">55. Is the revenue accounting department different from the assessment and tax collection department?*</label>
                            <div class="flex gap-4 py-2">
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="revdept_diff" value="Yes" {{ $survey2->revdept_diff == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                </label>
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="radio" name="revdept_diff" value="No" {{ $survey2->revdept_diff == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab 4: Tax Enforcement -->
            <div id="panel-enforcement" class="space-y-8 hidden">
                
                <!-- Section: Tax Enforcement -->
                <div>
                    <h3 class="text-lg font-bold text-slate-800 border-b border-slate-100 pb-3 mb-6"><i class="fa-solid fa-gavel mr-2 text-emerald-600"></i> Tax Enforcement</h3>
                    
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Question 56a -->
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-700">56a. Has the State conducted taxpayer tax audits?*</label>
                                <div class="flex gap-4 py-2">
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="taxpayer_audit" value="Yes" {{ $survey3->taxpayer_audit == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="taxpayer_audit" value="No" {{ $survey3->taxpayer_audit == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                </div>
                            </div>

                            <!-- Question 57 -->
                            <div class="space-y-2">
                                <label for="trained_auditor" class="block text-sm font-bold text-slate-700">57. How many trained audit staff does the SIRS have?*</label>
                                <select name="trained_auditor" id="trained_auditor" required {{ $isDisabled }} class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                    <option value="">-- Select Option --</option>
                                    <option value="0 - 2" {{ $survey3->trained_auditor == '0 - 2' ? 'selected' : '' }}>0 - 2</option>
                                    <option value="3 - 5" {{ $survey3->trained_auditor == '3 - 5' ? 'selected' : '' }}>3 - 5</option>
                                    <option value="more than 5" {{ $survey3->trained_auditor == 'more than 5' ? 'selected' : '' }}>more than 5</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section: High Net Worth Individuals (HNWI) -->
                <div>
                    <h3 class="text-lg font-bold text-slate-800 border-b border-slate-100 pb-3 mb-6"><i class="fa-solid fa-users-gear mr-2 text-emerald-600"></i> High Net Worth Individuals (HNWI)</h3>
                    
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Question 58 -->
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-700">58. Is there a special unit for HNWI?*</label>
                                <div class="flex gap-4 py-2">
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="hnwi_unit" value="Yes" {{ $survey3->hnwi_unit == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="hnwi_unit" value="No" {{ $survey3->hnwi_unit == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                </div>
                            </div>

                            <!-- Question 59a -->
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-700">59a. Does the SIRS have a HNWI unit ?*</label>
                                <div class="flex gap-4 py-2">
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="vaids_unit" value="Yes" {{ $survey3->vaids_unit == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="vaids_unit" value="No" {{ $survey3->vaids_unit == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                </div>
                            </div>

                            <!-- Question 60 -->
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-700">60. Are the HNWIs identified in the database?*</label>
                                <div class="flex gap-4 py-2">
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="hnwi_id" value="Yes" {{ $survey3->hnwi_id == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="hnwi_id" value="No" {{ $survey3->hnwi_id == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                </div>
                            </div>

                            <!-- Question 61 -->
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-700">61. Have actions been taken to assess and/or recover taxes from HNWI?*</label>
                                <div class="flex gap-4 py-2">
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="hnwi_action" value="Yes" {{ $survey3->hnwi_action == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="hnwi_action" value="No" {{ $survey3->hnwi_action == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section: Other inter-agency cooperation -->
                <div>
                    <h3 class="text-lg font-bold text-slate-800 border-b border-slate-100 pb-3 mb-6"><i class="fa-solid fa-handshake mr-2 text-emerald-600"></i> Other inter-agency cooperation</h3>
                    
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Question 62a -->
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-700">62a. Does the SIRS lead or support the computation of the State’s IGR revenue forecast in the annual budget process?*</label>
                                <div class="flex gap-4 py-2">
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="sirs_lead" value="Yes" {{ $survey3->sirs_lead == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="sirs_lead" value="No" {{ $survey3->sirs_lead == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                </div>
                            </div>

                            <!-- Question 62 -->
                            <div class="space-y-2">
                                <label for="agency_coop" class="block text-sm font-bold text-slate-700">62. What is the level of inter-agency cooperation in tax collection and reporting?*</label>
                                <select name="agency_coop" id="agency_coop" required {{ $isDisabled }} class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                    <option value="">-- Select Option --</option>
                                    <option value="Full" {{ $survey3->agency_coop == 'Full' ? 'selected' : '' }}>Full</option>
                                    <option value="Partial" {{ $survey3->agency_coop == 'Partial' ? 'selected' : '' }}>Partial</option>
                                </select>
                            </div>

                            <!-- Question 63 -->
                            <div class="space-y-2 md:col-span-2">
                                <label class="block text-sm font-bold text-slate-700">63. Does the SIRS make the presentation of TIN and Tax Clearance Certificate (TCC) mandatory for processing Driver's licences and number plates?</label>
                                <div class="flex gap-4 py-2">
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="tin_tcc" value="Yes" {{ $survey3->tin_tcc == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="tin_tcc" value="No" {{ $survey3->tin_tcc == 'No' ? 'checked' : '' }} {{ $isDisabled }} class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section: Tax Debt Enforcement -->
                <div>
                    <h3 class="text-lg font-bold text-slate-800 border-b border-slate-100 pb-3 mb-6"><i class="fa-solid fa-file-invoice-dollar mr-2 text-emerald-600"></i> Tax Debt Enforcement</h3>
                    
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Question 64 -->
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-700">64. Does the SIRS have a tax debt enforcement department?*</label>
                                <div class="flex gap-4 py-2">
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="debt_enforce" value="Yes" {{ $survey3->debt_enforce == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="debt_enforce" value="No" {{ $survey3->debt_enforce == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                </div>
                            </div>

                            <!-- Question 65 -->
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-700">65. Are agents or consultants involved in collecting the outstanding taxes?*</label>
                                <div class="flex gap-4 py-2">
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="agent_involve" value="Yes" {{ $survey3->agent_involve == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="agent_involve" value="No" {{ $survey3->agent_involve == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                </div>
                            </div>

                            <!-- Question 66a -->
                            <div class="space-y-2 md:col-span-2">
                                <label class="block text-sm font-bold text-slate-700">66a. Has the SIRS conducted any tax enforcement action either through the courts or by distrain action in the last one year?*</label>
                                <div class="flex gap-4 py-2">
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="court_enforce" value="Yes" {{ $survey3->court_enforce == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="court_enforce" value="No" {{ $survey3->court_enforce == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section: Tax Awareness Campaigns -->
                <div>
                    <h3 class="text-lg font-bold text-slate-800 border-b border-slate-100 pb-3 mb-6"><i class="fa-solid fa-bullhorn mr-2 text-emerald-600"></i> Tax Awareness Campaigns</h3>
                    
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Question 67 -->
                            <div class="space-y-2 md:col-span-2">
                                <label class="block text-sm font-bold text-slate-700">67. Are taxpayers aware of the taxes they have to pay, the rates and the procedures for making a return and self-assessment?*</label>
                                <div class="flex gap-4 py-2">
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="taxpayer_aware" value="Yes" {{ $survey3->taxpayer_aware == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="taxpayer_aware" value="No" {{ $survey3->taxpayer_aware == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="taxpayer_aware" value="Partially" {{ $survey3->taxpayer_aware == 'Partially' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Partially
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Question 68 -->
                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-150 space-y-2">
                            <label class="block text-sm font-bold text-slate-700 mb-2">68. Which of the following tax education programmes or channels has the SIRS used in the last 12 months? (Tick all that apply)*</label>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                <label class="flex items-center gap-2 text-xs text-slate-600">
                                    <input type="checkbox" name="tax_edu" value="Newspapers" {{ $survey3->tax_edu == 'Newspapers' ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Newspapers
                                </label>
                                <label class="flex items-center gap-2 text-xs text-slate-600">
                                    <input type="checkbox" name="tax_edu1" value="Radio jingles" {{ $survey3->tax_edu1 == 'Radio jingles' ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Radio jingles
                                </label>
                                <label class="flex items-center gap-2 text-xs text-slate-600">
                                    <input type="checkbox" name="tax_edu2" value="TV programmes" {{ $survey3->tax_edu2 == 'TV programmes' ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> TV programmes
                                </label>
                                <label class="flex items-center gap-2 text-xs text-slate-600">
                                    <input type="checkbox" name="tax_edu3" value="Road shows" {{ $survey3->tax_edu3 == 'Road shows' ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Road shows
                                </label>
                                <label class="flex items-center gap-2 text-xs text-slate-600">
                                    <input type="checkbox" name="tax_edu4" value="Workshops" {{ $survey3->tax_edu4 == 'Workshops' ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Workshops
                                </label>
                                <div class="flex flex-col gap-1 sm:col-span-3">
                                    <label class="flex items-center gap-2 text-xs text-slate-600">
                                        <input type="checkbox" name="tax_edu5" value="Other" {{ $survey3->tax_edu5 ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Other, please specify
                                    </label>
                                    <input type="text" name="other_taxedu" value="{{ $survey3->other_taxedu }}" placeholder="Specify other channels..." class="bg-white border border-slate-200 rounded-lg px-2.5 py-1 text-xs focus:outline-none focus:ring-1 focus:ring-emerald-500" {{ $isDisabled }}>
                                </div>
                            </div>
                        </div>

                        <!-- Question 69 -->
                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-150 space-y-4">
                            <label class="block text-sm font-bold text-slate-700">69. Does the SIRS evaluate the effectiveness of these channels by increase in:*</label>
                            
                            <div class="space-y-4">
                                <div class="flex justify-between items-center border-b border-slate-200/60 pb-2">
                                    <span class="text-xs font-bold text-slate-655 font-semibold">IGR?</span>
                                    <div class="flex gap-4">
                                        <label class="flex items-center gap-2 text-xs text-slate-600">
                                            <input type="radio" name="igr_effect" value="Yes" {{ $survey3->igr_effect == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                        </label>
                                        <label class="flex items-center gap-2 text-xs text-slate-600">
                                            <input type="radio" name="igr_effect" value="No" {{ $survey3->igr_effect == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                        </label>
                                    </div>
                                </div>

                                <div class="flex justify-between items-center border-b border-slate-200/60 pb-2">
                                    <span class="text-xs font-bold text-slate-655 font-semibold">TIN Registration?</span>
                                    <div class="flex gap-4">
                                        <label class="flex items-center gap-2 text-xs text-slate-600">
                                            <input type="radio" name="tin_effect" value="Yes" {{ $survey3->tin_effect == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                        </label>
                                        <label class="flex items-center gap-2 text-xs text-slate-600">
                                            <input type="radio" name="tin_effect" value="No" {{ $survey3->tin_effect == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                        </label>
                                    </div>
                                </div>

                                <div class="flex justify-between items-center border-b border-slate-200/60 pb-2">
                                    <span class="text-xs font-bold text-slate-655 font-semibold">Tax Appeal Tribunal (TAT Cases)?</span>
                                    <div class="flex gap-4">
                                        <label class="flex items-center gap-2 text-xs text-slate-600">
                                            <input type="radio" name="tat_effect" value="Yes" {{ $survey3->tat_effect == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                        </label>
                                        <label class="flex items-center gap-2 text-xs text-slate-600">
                                            <input type="radio" name="tat_effect" value="No" {{ $survey3->tat_effect == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                        </label>
                                    </div>
                                </div>

                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-bold text-slate-655 font-semibold">Complaints?</span>
                                    <div class="flex gap-4">
                                        <label class="flex items-center gap-2 text-xs text-slate-600">
                                            <input type="radio" name="complaint_effect" value="Yes" {{ $survey3->complaint_effect == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                        </label>
                                        <label class="flex items-center gap-2 text-xs text-slate-600">
                                            <input type="radio" name="complaint_effect" value="No" {{ $survey3->complaint_effect == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section: Complaints -->
                <div>
                    <h3 class="text-lg font-bold text-slate-800 border-b border-slate-100 pb-3 mb-6"><i class="fa-solid fa-comments mr-2 text-emerald-600"></i> Complaints</h3>
                    
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Question 70a -->
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-700">70a. Does the SIRS have a service charter?*</label>
                                <div class="flex gap-4 py-2">
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="servicom" value="Yes" {{ $survey3->servicom == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="servicom" value="No" {{ $survey3->servicom == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                </div>
                            </div>

                            <!-- Question 71 -->
                            <div class="space-y-2">
                                <label for="complaint_num" class="block text-sm font-bold text-slate-700">71. Number of complaints handled in the last 6 months* <span class="text-xs font-normal text-slate-500">(Please note that complaints do not include objections to assessments. Here they are complaints related to the working environment, such as staff behaviour etc.)</span></label>
                                <select name="complaint_num" id="complaint_num" required {{ $isDisabled }} class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                    <option value="">-- Select Option --</option>
                                    <option value="&lt; 20" {{ $survey3->complaint_num == '< 20' ? 'selected' : '' }}>&lt; 20</option>
                                    <option value="20 - 50" {{ $survey3->complaint_num == '20 - 50' ? 'selected' : '' }}>20 - 50</option>
                                    <option value="50+" {{ $survey3->complaint_num == '50+' ? 'selected' : '' }}>50+</option>
                                </select>
                            </div>

                            <!-- Question 72 -->
                            <div class="space-y-2">
                                <label for="process_num" class="block text-sm font-bold text-slate-700">72. Number of process changes as a result of complaints in the last six months* <span class="text-xs font-normal text-slate-500">(Please note this does not include changes to assessments as a result of objections. They refer to internal processes only.)</span></label>
                                <select name="process_num" id="process_num" required {{ $isDisabled }} class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                    <option value="">-- Select Option --</option>
                                    <option value="0" {{ $survey3->process_num == '0' ? 'selected' : '' }}>0</option>
                                    <option value="1" {{ $survey3->process_num == '1' ? 'selected' : '' }}>1</option>
                                    <option value="2" {{ $survey3->process_num == '2' ? 'selected' : '' }}>2</option>
                                    <option value="3+" {{ $survey3->process_num == '3+' ? 'selected' : '' }}>3+</option>
                                </select>
                            </div>

                            <!-- Question 73 -->
                            <div class="space-y-2">
                                <label for="process_timetcc" class="block text-sm font-bold text-slate-700">73. How long does it take to process TCCs?*</label>
                                <select name="process_timetcc" id="process_timetcc" required {{ $isDisabled }} class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                    <option value="">-- Select Option --</option>
                                    <option value="Same day" {{ $survey3->process_timetcc == 'Same day' ? 'selected' : '' }}>Same day</option>
                                    <option value="Within 1 week" {{ $survey3->process_timetcc == 'Within 1 week' ? 'selected' : '' }}>Within 1 week</option>
                                    <option value="Within 2 weeks" {{ $survey3->process_timetcc == 'Within 2 weeks' ? 'selected' : '' }}>Within 2 weeks</option>
                                    <option value="Over 3 weeks" {{ $survey3->process_timetcc == 'Over 3 weeks' ? 'selected' : '' }}>Over 3 weeks</option>
                                </select>
                            </div>

                            <!-- Question 74 -->
                            <div class="space-y-2">
                                <label for="taxpayer_favor" class="block text-sm font-bold text-slate-700">74. In the last 12 months, what is the total number of complaints resolved in the taxpayer's favour?*</label>
                                <input type="number" name="taxpayer_favor" id="taxpayer_favor" value="{{ $survey3->taxpayer_favor }}" {{ $isDisabled }} placeholder="Enter integer number" required class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            </div>

                            <!-- Question 75 -->
                            <div class="space-y-2">
                                <label for="sbirs_favor" class="block text-sm font-bold text-slate-700">75. In the last 12 months, what is the total number of complaints resolved in the SIRS's favour?* <span class="text-xs font-normal text-slate-500">(Please note that complaints do not include objections to assessments which have been dealt with elsewhere)</span></label>
                                <input type="number" name="sbirs_favor" id="sbirs_favor" value="{{ $survey3->sbirs_favor }}" {{ $isDisabled }} placeholder="Enter integer number" required class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section: Tax Harmonisation -->
                <div>
                    <h3 class="text-lg font-bold text-slate-800 border-b border-slate-100 pb-3 mb-6"><i class="fa-solid fa-code mr-2 text-emerald-600"></i> Tax Harmonisation</h3>
                    
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Question 76a -->
                            <div class="space-y-2 md:col-span-2">
                                <label class="block text-sm font-bold text-slate-700">76a. Does the state have a consolidated revenue code?*</label>
                                <div class="flex gap-4 py-2">
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="sjtb_functioning" value="Yes" {{ $survey3->sjtb_functioning == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="sjtb_functioning" value="No" {{ $survey3->sjtb_functioning == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section: User Charges for Public Services -->
                <div>
                    <h3 class="text-lg font-bold text-slate-800 border-b border-slate-100 pb-3 mb-6"><i class="fa-solid fa-receipt mr-2 text-emerald-600"></i> User Charges for Public Services</h3>
                    
                    <div class="space-y-6">
                        <!-- Question 77 -->
                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-150 space-y-2">
                            <label class="block text-sm font-bold text-slate-700 mb-2">77. Does the State have charges for utilities? (tick as apply)*</label>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                <label class="flex items-center gap-2 text-xs text-slate-600">
                                    <input type="checkbox" name="utility_charges" value="Water" {{ $survey3->utility_charges == 'Water' ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Water
                                </label>
                                <label class="flex items-center gap-2 text-xs text-slate-600">
                                    <input type="checkbox" name="utility_charges1" value="Electricity" {{ $survey3->utility_charges1 == 'Electricity' ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Electricity
                                </label>
                                <label class="flex items-center gap-2 text-xs text-slate-600">
                                    <input type="checkbox" name="utility_charges2" value="Sanitation" {{ $survey3->utility_charges2 == 'Sanitation' ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Sanitation
                                </label>
                                <label class="flex items-center gap-2 text-xs text-slate-600">
                                    <input type="checkbox" name="utility_charges3" value="Markets" {{ $survey3->utility_charges3 == 'Markets' ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Markets
                                </label>
                                <label class="flex items-center gap-2 text-xs text-slate-600">
                                    <input type="checkbox" name="utility_charges4" value="Transportation" {{ $survey3->utility_charges4 == 'Transportation' ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Transportation
                                </label>
                                <label class="flex items-center gap-2 text-xs text-slate-600">
                                    <input type="checkbox" name="utility_charges5" value="Public transport" {{ $survey3->utility_charges5 == 'Public transport' ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Public transport
                                </label>
                                <div class="flex flex-col gap-1 sm:col-span-2">
                                    <label class="flex items-center gap-2 text-xs text-slate-600">
                                        <input type="checkbox" name="utility_charges6" value="Other" {{ $survey3->utility_charges6 ? 'checked' : '' }} {{ $isDisabled }} class="rounded text-emerald-600 focus:ring-emerald-500"> Other, please specify
                                    </label>
                                    <input type="text" name="other_charges" value="{{ $survey3->other_charges }}" placeholder="Specify other utilities..." class="bg-white border border-slate-200 rounded-lg px-2.5 py-1 text-xs focus:outline-none focus:ring-1 focus:ring-emerald-500" {{ $isDisabled }}>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Question 78 -->
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-700">78. Does the State have charges for education?*</label>
                                <div class="flex gap-4 py-2">
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="edu_charges" value="Yes" {{ $survey3->edu_charges == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="edu_charges" value="No" {{ $survey3->edu_charges == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                </div>
                            </div>

                            <!-- Question 79 -->
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-700">79. Does the State have charges for health?*</label>
                                <div class="flex gap-4 py-2">
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="health_charges" value="Yes" {{ $survey3->health_charges == 'Yes' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> Yes
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-slate-600">
                                        <input type="radio" name="health_charges" value="No" {{ $survey3->health_charges == 'No' ? 'checked' : '' }} {{ $isDisabled }} required class="text-emerald-600 focus:ring-emerald-500"> No
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Question 80 -->
                        <div class="space-y-2">
                            <label for="comment" class="block text-sm font-bold text-slate-700">80. Please add any comments on how to improve this questionnaire.*</label>
                            <textarea name="comment" id="comment" rows="4" {{ $isDisabled }} placeholder="Your feedback..." class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ $survey3->comment }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Section: Contact Details (Question 81) -->
                <div class="border-t border-slate-100 pt-6 mt-6">
                    <h3 class="text-sm font-bold text-slate-800 mb-4"><i class="fa-solid fa-address-card mr-2 text-emerald-600"></i> 81. Add contact details of individual completing this form*</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label for="cd_name" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider">Name: <span class="font-normal text-slate-400 capitalize">(Enter Full Name)</span></label>
                            <input type="text" name="cd_name" id="cd_name" value="{{ $survey3->cd_name }}" {{ $isDisabled }} required class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>
                        <div class="space-y-1">
                            <label for="cd_designation" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider">Designation: <span class="font-normal text-slate-400 capitalize">(Your Position)</span></label>
                            <input type="text" name="cd_designation" id="cd_designation" value="{{ $survey3->cd_designation }}" {{ $isDisabled }} required class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>
                        <div class="space-y-1">
                            <label for="cd_mobile" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider">Phone Number: <span class="font-normal text-slate-400 capitalize">(Your Valid Contact Phone Number)</span></label>
                            <input type="text" name="cd_mobile" id="cd_mobile" value="{{ $survey3->cd_mobile }}" {{ $isDisabled }} required class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>
                        <div class="space-y-1">
                            <label for="cd_email" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider">Email: <span class="font-normal text-slate-400 capitalize">(Your Valid Email Address)</span></label>
                            <input type="email" name="cd_email" id="cd_email" value="{{ $survey3->cd_email }}" {{ $isDisabled }} required class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>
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
                        <span class="block text-slate-800 font-bold">Mark This Form Entry As Finalized</span>
                        Note: You will not be able to edit the form entry if you check this box
                    </label>
                </div>
                
                <button type="submit" class="px-6 py-3 bg-emerald-700 hover:bg-emerald-600 text-white font-bold rounded-xl shadow-md transition-all self-stretch sm:self-auto flex items-center justify-center gap-2">
                    <i class="fa-solid fa-cloud-arrow-up"></i> Save Survey Response
                </button>
            </div>
        @else
            <div class="glass-panel rounded-2xl p-6 mb-8 shadow-sm text-center text-sm text-slate-400">
                <i class="fa-solid fa-lock mr-1"></i> Submissions are closed for this finalized quarter.
            </div>
        @endif
    </form>
@endif
@endsection

@section('scripts')
<script>
    function switchTab(tabId) {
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
