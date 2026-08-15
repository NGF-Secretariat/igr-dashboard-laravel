# NGF IGR Dashboard Refactoring - Changes Log

This document lists the step-by-step changes made to the codebase to refactor the State Explorer, Group Explorer, and Monthly Revenue modules.

---

## 1. Renaming "Monthly Revenue Annex" to "Monthly Revenue"
To keep naming consistent across the application, the word **"Annex"** was removed from the Monthly Revenue pages and controls.

* **Admin Dashboard ([admin.blade.php](file:///Users/hbassi/Downloads/igrdashboard/resources/views/admin.blade.php#L82))**:
  * Renamed the card heading from `Monthly Revenue Annex` to `Monthly Revenue`.
* **Revenue Submission Page ([admin/annex.blade.php](file:///Users/hbassi/Downloads/igrdashboard/resources/views/admin/annex.blade.php))**:
  * **Page Title**: Changed `@section('title', 'Monthly Revenue Annex - NGF IGR Dashboard')` to `@section('title', 'Monthly Revenue - NGF IGR Dashboard')`.
  * **Landing Card**: Renamed the card heading to `Monthly Revenue`.
  * **Submission Form**: Renamed the title block to `Monthly Revenue (Month Year)`.

---

## 2. Removing Quarter Filter from Explorers
To simplify the dashboard view, the **Quarter** filter dropdown was removed from both the State and Group Explorer pages.

* **State Explorer View ([state_explorer.blade.php](file:///Users/hbassi/Downloads/igrdashboard/resources/views/state_explorer.blade.php#L10-L40))**:
  * Removed the HTML select block for `<select name="quarter" ...>`.
  * Changed the filter container class from `sm:grid-cols-4` to `sm:grid-cols-3` so the remaining dropdowns (State, Year, and the submit button) align perfectly.
* **Group Explorer View ([group_explorer.blade.php](file:///Users/hbassi/Downloads/igrdashboard/resources/views/group_explorer.blade.php))**:
  * Removed the select block for `<select name="quarter" ...>`.
  * Changed the container grid class from `sm:grid-cols-4` to `sm:grid-cols-3`.
  * Cleaned up the comparison subtitle to only show the year (omitting the quarter text).
  * Removed the `quarter` parameter from the list links that navigate to the State Explorer.

---

## 3. Adding "National" option to Group Explorer Zone Filter
Added a **National** option to the Geopolitical Zone dropdown, allowing the dashboard to display ranking comparisons across all states in the country instead of filtering by a specific zone.

* **Controller Logic ([DashboardController.php](file:///Users/hbassi/Downloads/igrdashboard/app/Http/Controllers/DashboardController.php#L261-L315))**:
  * Defaulted the selected zone to `'national'` when loading the page without query parameters.
  * If the selected zone is `'national'`, the controller queries all states (`State::all()`) instead of filtering by `zoneId`.
  * Set up a dummy Zone object `(object) ['zoneId' => 'national', 'zoneName' => 'National']` so that the frontend safely prints `"National Zone Rankings"` without causing DB errors.
* **Dropdown View ([group_explorer.blade.php](file:///Users/hbassi/Downloads/igrdashboard/resources/views/group_explorer.blade.php#L16-L23))**:
  * In the Geopolitical Zone select tag, added the `National` option and a disabled placeholder option `---select zone ---`.

---

## 4. Reorganizing Tabs & Sub-Scores on the State Explorer Page
Instead of printing the raw "Yes/No/Numeric" database fields for each questionnaire answer, the overall score of each tab was split into specific sub-score categories.

### A. Controller Calculations (`DashboardController.php`)
Modified `calculateScores` to group questionnaire columns and calculate separate percentage sub-scores:
* **Tax Administration sub-scores**:
  * `admin_org`: Organisational and Institutional Arrangements (8 fields).
  * `admin_budget`: Availability and Sufficiency of IRS Budget (2 fields).
  * `admin_staff`: Salary Incentives, IRS Staff Skills and Training Levels (4 fields).
  * `admin_outreach`: SBIRS Outreach in Districts (9 fields).
* **Tax Procedures sub-scores**:
  * `proc_reg_tin`: Tax registration using Unified TIN (12 fields).
  * `proc_efficiency`: Efficiency of Tax Collection Method (7 fields).
* **Tax Enforcement sub-scores**:
  * `enforce_audit`: Capacity for Taxpayer Audits (11 fields).
  * `enforce_awareness`: Tax Awareness (2 fields).
  * `enforce_complaints`: Complaints (1 field).
  * `enforce_double_tax`: Double Taxation (1 field).

### B. State Explorer Page View (`state_explorer.blade.php`)
Replaced the individual grid parameters inside each tab panel with clean single-column percentage layouts:

* **Tab 1: Tax Administration**:
  * Renamed heading from `Tax Administration & Infrastructure` to `Tax Administration`.
  * Displayed 4 sub-scores:
    * *Organisational and Institutional Arrangements* (`admin_org`)
    * *Availability and Sufficiency of IRS Budget* (`admin_budget`)
    * *Salary Incentives, IRS Staff Skills and Training Levels* (`admin_staff`)
    * *SBIRS Outreach in Districts (No of Tax Offices)* (`admin_outreach`)
* **Tab 2: Tax Procedures**:
  * Renamed heading to `Tax Procedures (Registration, Filling, Assessment and Payment)`.
  * Displayed 2 sub-scores:
    * *Tax registration using Unified Tax Identification Number (TIN)* (`proc_reg_tin`)
    * *Efficiency of Tax Collection Method (BoJ by Tax Officers v Self-assessment)* (`proc_efficiency`)
* **Tab 3: Tax Processing**:
  * Left the button tab name at the top as `3. Tax Processing`.
  * Renamed the inside panel header to `Tax Processing (Manual v Automated)`.
  * Displayed 1 sub-score:
    * *Tax payment (cash paid to tax officers versus Bank and electronic payment)* (`processing`)
* **Tab 4: Tax Enforcement**:
  * Displayed 4 sub-scores:
    * *Capacity for Taxpayer Audits* (`enforce_audit`)
    * *Tax Awareness* (`enforce_awareness`)
    * *Complaints* (`enforce_complaints`)
    * *Double Taxation* (`enforce_double_tax`)
