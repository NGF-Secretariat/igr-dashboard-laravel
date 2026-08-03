<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\NgfYear;
use App\Models\Quarter;
use App\Models\Survey;
use App\Models\Survey1;
use App\Models\Survey2;
use App\Models\Survey3;
use App\Models\Annex;

class SurveyController extends Controller
{
    /**
     * Display the admin panel (role-based dashboard).
     */
    public function adminDashboard(Request $request)
    {
        $user = Auth::user();

        // If State User, show standard dashboard
        if ($user->usertypeId === 5) {
            return view('admin');
        }

        // If NGF Admin / Super Admin, show Completion Overview dashboard
        $years = NgfYear::orderBy('year', 'desc')->get();
        $months = [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];

        $selectedYear = $request->input('year', '2017');
        $selectedMonth = $request->input('month', 'January');

        // Fetch all states and their zones
        $statesList = DB::table('state')
            ->leftJoin('zone', 'state.zoneId', '=', 'zone.zoneId')
            ->get();

        // Fetch all surveys for selected year (quarter is always 'All Quarter')
        $surveys = DB::table('survey')
            ->where('year', $selectedYear)
            ->where('quarter', 'All Quarter')
            ->get()
            ->keyBy('mysession');

        // Fetch all monthly annex entries for selected year & month
        $annexes = DB::table('annex')
            ->where('year', $selectedYear)
            ->where('month', $selectedMonth)
            ->get()
            ->keyBy('state');

        $stateStatuses = [];
        $surveyCompletedCount = 0;
        $annexCompletedCount = 0;

        foreach ($statesList as $st) {
            // Check survey status (keys can be '$stateName State Officer' or just '$stateName')
            $officerKey = $st->stateName . ' State Officer';
            $stateKey = $st->stateName;
            
            $surveyRecord = $surveys->get($officerKey) ?? $surveys->get($stateKey);

            if (!$surveyRecord) {
                $surveyStatus = 'Not Started';
                $surveyClass = 'bg-slate-100 text-slate-600 border-slate-200';
            } elseif ($surveyRecord->completed == 1) {
                $surveyStatus = 'Finalized';
                $surveyClass = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                $surveyCompletedCount++;
            } else {
                $surveyStatus = 'In Progress';
                $surveyClass = 'bg-amber-50 text-amber-700 border-amber-200';
            }

            // Check annex status (key is '$stateName')
            $annexRecord = $annexes->get($stateKey);

            if (!$annexRecord) {
                $annexStatus = 'Not Started';
                $annexClass = 'bg-slate-100 text-slate-600 border-slate-200';
            } elseif ($annexRecord->completed == 1) {
                $annexStatus = 'Finalized';
                $annexClass = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                $annexCompletedCount++;
            } else {
                $annexStatus = 'In Progress';
                $annexClass = 'bg-amber-50 text-amber-700 border-amber-200';
            }

            $stateStatuses[] = [
                'stateName' => $st->stateName,
                'zoneName' => $st->zoneName ?? 'N/A',
                'surveyStatus' => $surveyStatus,
                'surveyClass' => $surveyClass,
                'annexStatus' => $annexStatus,
                'annexClass' => $annexClass,
            ];
        }

        $totalStates = $statesList->count();

        return view('admin', compact(
            'years', 'months', 'selectedYear', 'selectedMonth',
            'stateStatuses', 'surveyCompletedCount', 'annexCompletedCount', 'totalStates'
        ));
    }

    /**
     * Display the survey page.
     */
    public function showSurvey(Request $request)
    {
        $years = NgfYear::orderBy('year', 'desc')->get();

        // If year parameter is missing, show selection landing page
        if (!$request->has('year')) {
            $showForm = false;
            return view('admin.survey', compact('years', 'showForm'));
        }

        $showForm = true;
        $selectedYear = $request->input('year');
        $selectedQuarter = 'All Quarter'; // Survey is yearly

        $mysession = Auth::user()->username;

        $survey = Survey::where('mysession', $mysession)
            ->where('year', $selectedYear)
            ->where('quarter', $selectedQuarter)
            ->first() ?? new Survey();

        $survey1 = Survey1::where('mysession', $mysession)
            ->where('year', $selectedYear)
            ->where('quarter', $selectedQuarter)
            ->first() ?? new Survey1();

        $survey2 = Survey2::where('mysession', $mysession)
            ->where('year', $selectedYear)
            ->where('quarter', $selectedQuarter)
            ->first() ?? new Survey2();

        $survey3 = Survey3::where('mysession', $mysession)
            ->where('year', $selectedYear)
            ->where('quarter', $selectedQuarter)
            ->first() ?? new Survey3();

        return view('admin.survey', compact(
            'years', 'selectedYear', 'showForm',
            'survey', 'survey1', 'survey2', 'survey3'
        ));
    }

    /**
     * Save the survey page.
     */
    public function saveSurvey(Request $request)
    {
        $mysession = Auth::user()->username;
        $year = $request->input('year');
        $quarter = 'All Quarter'; // Survey is yearly

        // Check if already finalized
        $existing = Survey::where('mysession', $mysession)
            ->where('year', $year)
            ->where('quarter', $quarter)
            ->first();

        if ($existing && $existing->completed == 1) {
            return back()->with('error', 'This survey has been finalized and cannot be edited.');
        }

        // Custom validation constraints from legacy system
        $numOffices = (int)$request->input('num_offices', 0);
        $fullIct = (int)$request->input('full_ict', 0);
        $partialIct = (int)$request->input('partial_ict', 0);
        $noIct = (int)$request->input('no_ict', 0);
        $techStaff = (int)$request->input('tech_staff', 0);
        $internet = (int)$request->input('internet', 0);

        if ($numOffices > 0 || $fullIct > 0 || $partialIct > 0 || $noIct > 0) {
            if ($numOffices !== ($fullIct + $partialIct + $noIct)) {
                return back()->withInput()->with('error', 'The sum of Full ICT, Partial ICT, and No ICT offices must equal the total number of field offices (' . $numOffices . ').');
            }
            if ($techStaff > $numOffices) {
                return back()->withInput()->with('error', 'The number of offices with technical staff cannot exceed the total number of field offices.');
            }
            if ($internet > $numOffices) {
                return back()->withInput()->with('error', 'The number of offices with internet connectivity cannot exceed the total number of field offices.');
            }
        }

        // Common keys for matching existing records
        $keys = [
            'mysession' => $mysession,
            'year' => $year,
            'quarter' => $quarter,
        ];

        $completed = $request->input('completed', '0');

        // Gather fields for part 1 (Survey)
        $surveyFields = $request->only([
            'sbirs_mship_top', 'sbirs_mship_toplus', 'ext_rep', 'ext_govt', 'ext_other', 
            'sbirs_meet', 'sbirs_policy', 'nature_por', 'nature_por1', 'nature_por2', 
            'nature_por3', 'nature_por4', 'sbirs_gov', 'sbirs_scf', 'sbirs_sha', 
            'sbirs_chair', 'sbirs_is', 'sbirs_fund', 'sbirs_cost', 'cap_cost_cov', 
            'sbirs_emp', 'core_tax', 'support_role', 'tax_staff', 'capacity_building', 
            'attended_training', 'trainin_program', 'min_training', 'sal_structure', 
            'perform_app', 'how_often', 'pay_scheme', 'contract_staff', 'num_contract', 
            'num_political', 'ad_hoc', 'num_adhoc', 'task', 'num_offices', 'zone_num', 
            'full_ict', 'partial_ict', 'no_ict', 'tech_staff', 'internet', 'field_report', 
            'field_report1', 'field_report2', 'field_report3', 'field_report4', 
            'report_method', 'alter_target', 'standardrpt_format', 'function_website', 
            'tax_guide', 'tax_ret_form', 'tax_calc', 'tax_reg_pack', 'field_off_add', 
            'contact_help', 'comment'
        ]);
        $surveyFields['completed'] = $completed;

        // Gather fields for part 2 (Survey1)
        $survey1Fields = $request->only([
            'tin_captured', 'reg_pack', 'new_tax', 'num_page', 'standard_form', 
            'paper_size', 'avail_public', 'pack_content', 'avail_req', 'avail_req1', 
            'avail_req2', 'avail_req3', 'avail_req4', 'avail_req5', 'avail_req6', 
            'guidance', 'avail_online', 'sbirs_assessment', 'self_assessment', 
            'self_assesscover', 'self_assesscover1', 'self_assesscover2', 'self_assesscover3', 
            'desk_guide', 'object_right', 'doc_appeal', 'referred', 'num_reg_taxpayer', 
            'tin_often_updated', 'make_assess', 'taxpayer_engage', 'target_setting', 
            'pit_rates', 'validity', 'have_tin'
        ]);
        $survey1Fields['completed'] = $completed;

        // Gather fields for part 3 (Survey2)
        $survey2Fields = $request->only([
            'central_platform', 'platform_work', 'auto_platform', 'online_acc', 
            'realtime_acc', 'use_consultant', 'tax_agent', 'exclu_agent', 'levy_collect', 
            'levy_collect1', 'levy_collect2', 'levy_collect3', 'levy_collect4', 
            'levy_collect5', 'levy_collect6', 'other_tax', 'govt_dept', 'govtdept_levy', 
            'sbircollect_lg', 'sbircollectlg_levy', 'collate_mda_levies', 'collate_lga_levies', 
            'collect_by_agent', 'sbircollect_mda', 'sbircollectmda_levy', 'all_cases', 
            'state_mechanism', 'payment_audit', 'a2013_audit', 'a2014_audit', 'a2015_audit', 
            'conext_audit', 'a2013_extaudit', 'a2014_extaudit', 'a2015_extaudit', 'rev_dept', 
            'revdept_diff'
        ]);
        $survey2Fields['completed'] = $completed;

        // Gather fields for part 4 (Survey3)
        $survey3Fields = $request->only([
            'last_conducted', 'working_cases', 'concluded_cases', 'taxpayer_audit', 
            'hnwi_unit', 'hnwi_id', 'hnwi_action', 'sirs_lead', 'agency_coop', 'tin_tcc', 
            'debt_enforce', 'agent_involve', 'court_enforce', 'action_num', 'taxpayer_aware', 
            'tax_edu', 'tax_edu1', 'tax_edu2', 'tax_edu3', 'tax_edu4', 'tax_edu5', 
            'other_taxedu', 'igr_effect', 'tin_effect', 'tat_effect', 'complaint_effect', 
            'servicom', 'yes_servicom', 'complaint_num', 'no_servicom', 'process_num', 
            'process_timetcc', 'taxpayer_favor', 'sbirs_favor', 'sjtb_functioning', 
            'num_timemet', 'utility_charges', 'utility_charges1', 'utility_charges2', 
            'utility_charges3', 'utility_charges4', 'utility_charges5', 'utility_charges6', 
            'other_charges', 'edu_charges', 'health_charges', 'comment', 'trained_auditor', 
            'vaids_unit', 'vaid_staff', 'case_handled', 'cd_name', 'cd_designation', 
            'cd_mobile', 'cd_email'
        ]);
        $survey3Fields['completed'] = $completed;

        // Persist records
        Survey::updateOrCreate($keys, $surveyFields);
        Survey1::updateOrCreate($keys, $survey1Fields);
        Survey2::updateOrCreate($keys, $survey2Fields);
        Survey3::updateOrCreate($keys, $survey3Fields);

        $msg = $completed == 1 ? 'Survey response finalized successfully!' : 'Survey response saved successfully!';
        return back()->with('success', $msg);
    }

    /**
     * Display the annex page.
     */
    public function showAnnex(Request $request)
    {
        $years = NgfYear::orderBy('year', 'desc')->get();
        $months = [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];

        // If year or month parameters are missing, show selection landing page
        if (!$request->has('year') || !$request->has('month')) {
            $showForm = false;
            return view('admin.annex', compact('years', 'months', 'showForm'));
        }

        $showForm = true;
        $selectedYear = $request->input('year');
        $selectedMonth = $request->input('month');

        $mysession = Auth::user()->username;

        $annex = Annex::where('mysession', $mysession)
            ->where('year', $selectedYear)
            ->where('month', $selectedMonth)
            ->first() ?? new Annex();

        return view('admin.annex', compact('years', 'months', 'selectedYear', 'selectedMonth', 'annex', 'showForm'));
    }

    /**
     * Save the annex page.
     */
    public function saveAnnex(Request $request)
    {
        $mysession = Auth::user()->username;
        $state = Auth::user()->state;
        $year = $request->input('year');
        $month = $request->input('month');

        // Check if finalized
        $existing = Annex::where('mysession', $mysession)
            ->where('year', $year)
            ->where('month', $month)
            ->first();

        if ($existing && $existing->completed == 1) {
            return back()->with('error', 'This monthly data has been finalized and cannot be edited.');
        }

        $keys = [
            'mysession' => $mysession,
            'year' => $year,
            'month' => $month,
        ];

        $fields = $request->only([
            'paye', 'tax_audit', 'wht', 'direct_assess', 'direct_informal', 
            'capital_gain', 'mda_revenue', 'levies', 'taxpayer_reg', 'monthly_tin', 
            'num_levies', 'num_education', 'num_appeal', 'num_cases', 'num_hinwi', 
            'num_license'
        ]);

        $fields['state'] = $state;
        $fields['completed'] = $request->input('completed', '0');

        Annex::updateOrCreate($keys, $fields);

        $msg = $fields['completed'] == 1 ? 'Monthly data finalized successfully!' : 'Monthly data saved successfully!';
        return back()->with('success', $msg);
    }
}
