<div class="row gutters">
    <div class="col-12">
        <div class="col-12 text-right">
            <button class="btn btn-primary" id="back_btn" style="display: none;"><span class="icon-arrow-left"></span> Back</button>
        </div></br>

        <div class="card outer_search_card">
            <div class="card-header">
                <div class="card-title"> Search Info </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                        <div class="form-group">
                            <label for="company_search">Company Name</label><span class="text-danger">*</span>
                            <select class="form-control" id="company_search" name="company_search" tabindex="1">
                                <option value="">Select Company Name</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                        <div class="form-group">
                            <label for="branch_search">Branch Name</label><span class="text-danger">*</span>
                            <select class="form-control" id="branch_search" name="branch_search" tabindex="1">
                                <option value="">Select Branch Name</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                        <div class="form-group">
                            <label for="department_search">Department</label><span class="text-danger">*</span>
                            <select class="form-control" id="department_search" name="department_search" tabindex="1">
                                <option value="">Select Department</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                        <div class="form-group">
                            <label for="staff_search">Staff</label><span class="text-danger">*</span>
                            <select class="form-control" id="staff_search" name="staff_search" tabindex="1">
                                <option value="">Select Staff</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                        <div class="form-group">
                            <label for="repayment_search">Repayment</label><span class="text-danger">*</span>
                            <select class="form-control" id="repayment_search" name="repayment_search" tabindex="1">
                                <option value="">Select Repayment</option>
                                <option value="1">Loan/Advance</option>
                                <option value="2">Savings</option>
                                <option value="3">Group Insurance</option>
                                <option value="4">Individual Insurance</option>
                                <option value="5">Penalty</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                        <button type="button" class="btn btn-primary" id="view_staff" style="margin-top:20px;">Search</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="card staff_table_content" style="display: none;">
            <div class="card-header">
                <div class="card-title">Staff List</div>
            </div>
            <!-- Center Radio Buttons -->
            <div class="card-body" style="overflow-x: auto;">
                <table id="staff_loan_table" class="table custom-table repayment_table" style="display:none;">
                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>Company Name</th>
                            <th>Branch </th>
                            <th>Department</th>
                            <th>Staff Name</th>
                            <th>Loan Amount</th>
                            <th>Intrest Rate</th>
                            <th>Due Period</th>
                            <th>Total Intrest</th>
                            <th>Due Amount</th>
                            <th>Due Start Date</th>
                            <th>Due End Date</th>
                            <th>Balance Amount</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody> </tbody>
                </table>
                <table id="staff_saving_table" class="table custom-table repayment_table" style="display:none;">
                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>Company Name</th>
                            <th>Branch</th>
                            <th>Department</th>
                            <th>Team Name</th>
                            <th>Staff Name</th>
                            <th>Savings Amount</th>
                            <th>Effective Month</th>
                            <th>Principal Amount</th>
                            <th>Intrest Amount</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody> </tbody>
                </table>
                <table id="group_insurance_table" class="table custom-table dtable repayment_table" style="display:none;">
                    <thead>
                        <tr>
                            <th>S.NO</th>
                            <th>Company Name</th>
                            <th>Staff Name</th>
                            <th>Insurance Company</th>
                            <th>Insurance Name</th>
                            <th>Insurance Type</th>
                            <th>Policy Number</th>
                            <th>Policy Start Date</th>
                            <th>Policy Expired Date</th>
                            <th>Balance Amount</th>
                            <th>Policy Status</th>
                            <th>Repayment Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
                <table id="individual_insurance_table" class="table custom-table repayment_table" style="display:none;">
                    <thead>
                        <tr>
                            <th>S.NO</th>
                            <th>Staff Name</th>
                            <th>Insurance Company</th>
                            <th>Insurance Name</th>
                            <th>Insurance Type</th>
                            <th>Coverage Type</th>
                            <th>Policy Holder</th>
                            <th>Policy Start Date</th>
                            <th>Policy Expired Date</th>
                            <th>Premium Amount</th>
                            <th>Employe Contribution</th>
                            <th>Employer Contribution</th>
                            <th>Repayment Balance</th>
                            <th>Policy Status</th>
                            <th>Repayment Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
                <table id="staff_penalty_table" class="table custom-table repayment_table" style="display:none;">
                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>Company Name</th>
                            <th>Staff Name</th>
                            <th>Branch</th>
                            <th>Department</th>
                            <th>Team</th>
                            <th>Designation</th>
                            <th>Penalty Type</th>
                            <th>Penalty Amount</th>
                            <th>Deduct From Salary</th>
                            <th>Deduct Start Month</th>
                            <th>Balance</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody> </tbody>
                </table>
            </div>
        </div>
        <!----------------------------- CARD START LOAN & Advance CREATION FORM ------------------------------>
        <div id="staff_loan_adv_content" style="display: none;">
            <form id="staff_loan_form" name="staff_loan_form" method="post" enctype="multipart/form-data">
                <input type="hidden" id="staff_loan_id" value="">
                <!-- Row start -->
                <div class="row gutters">
                    <div class="col-12">
                        <div class="card user_info_card">
                            <div class="card-header">
                                <h5 class="card-title">User Info</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">

                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12 user_div">
                                        <div class="form-group">
                                            <label for="loan_company_name">Company Name</label><span class="text-danger">*</span>
                                            <select class="form-control" id="loan_company_name" name="loan_company_name" tabindex="1">
                                                <option value="">Select Company Name</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="loan_branch_name">Branch Name</label><span class="text-danger">*</span>
                                            <select class="form-control" id="loan_branch_name" name="loan_branch_name" tabindex="39">
                                                <option value="">Select Branch Name</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12 user_div">
                                        <div class="form-group">
                                            <label for="loan_staff_name">Staff Name</label><span class="text-danger">*</span>
                                            <select class="form-control" id="loan_staff_name" name="loan_staff_name" tabindex="2">
                                                <option value="">Select Staff Name</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 col-md-4 col-lg-4 user_div">
                                        <div class="form-group">
                                            <label for="loan_staff_id">Staff ID</label>
                                            <input type="text" class="form-control" id="loan_staff_id" name="loan_staff_id" tabindex="3" readonly>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 col-md-4 col-lg-4 user_div">
                                        <div class="form-group">
                                            <label for="loan_department">Department</label>
                                            <input type="text" class="form-control" id="loan_department" name="loan_department" tabindex="5" readonly>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 col-md-4 col-lg-4 user_div">
                                        <div class="form-group">
                                            <label for="loan_team">Team</label>
                                            <input type="text" class="form-control" id="loan_team" name="loan_team" tabindex="6" readonly>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 col-md-4 col-lg-4 user_div">
                                        <div class="form-group">
                                            <label for="loan_designation">Designation</label>
                                            <input type="text" class="form-control" id="loan_designation" name="loan_designation" tabindex="7" readonly>
                                        </div>
                                    </div>

                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12 user_div">
                                        <div class="form-group">
                                            <label for="type">Type</label><span class="text-danger">*</span>
                                            <select class="form-control" id="type" name="type" tabindex="8">
                                                <option value="">Select Type</option>
                                                <option value="1">Loan</option>
                                                <option value="2">Salary Advance</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card loan_calculation_card">
                            <div class="card-header">
                                <h5 class="card-title">Loan Calculation</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="loan_amount" id="amount_label">Loan Amount</label><span class="text-danger">*</span>
                                            <input type="number" class="form-control" id="loan_amount" name="loan_amount" tabindex="8" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="int_rate">Intrest Rate</label> <span class="text-danger">*</span> <span class="text-danger"> ( 0% - 5% )</span>

                                            <input type="text" class="form-control" id="int_rate" name="int_rate" tabindex="9" oninput="if(parseFloat(this.value) > 5) this.value=''; this.value=this.value.replace(/[^0-9.]/g,'');">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="due_period">Due Period</label><span class="text-danger">*</span><span class="text-danger"> ( 0 - 12 )</span>
                                            <input type="number" class="form-control" id="due_period" name="due_period" tabindex="10" min="1" max="12" oninput="if(this.value < 1 || this.value > 12) this.value='';">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="total_intrest">Total Intrest</label><span class="text-danger">*</span>
                                            <input type="text" class="form-control" id="total_intrest" name="total_intrest" tabindex="11" readonly>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="due_amount">Due Amount</label><span class="text-danger">*</span>
                                            <input type="text" class="form-control" id="due_amount" name="due_amount" tabindex="12" readonly>
                                        </div>
                                    </div>

                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="due_start_date">Due Start Date</label><span class="text-danger">*</span>
                                            <input type="month" class="form-control" id="due_start_date" name="due_start_date" tabindex="13" min="<?php echo date('Y-m'); ?>">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="due_end_date">Due End Date</label>

                                            <input type="text"
                                                class="form-control"
                                                id="due_end_date"
                                                name="due_end_date" tabindex="14"
                                                readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card deduction_card">
                            <div class="card-header">
                                <h5 class="card-title">Deduction</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="loan_deduction_month">Month</label>
                                            <span class="text-danger">*</span>
                                            <input type="month" class="form-control" id="loan_deduction_month" name="loan_deduction_month" tabindex="7" min="<?php echo date('Y-m'); ?>">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="loan_bal_amount">Balance Amount</label><span class="text-danger">*</span>
                                            <input type="number" class="form-control" id="loan_bal_amount" name="loan_bal_amount" tabindex="7" readonly oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="loan_deduction_amount">Amount</label><span class="text-danger">*</span>
                                            <input type="number" class="form-control" id="loan_deduction_amount" name="loan_deduction_amount" tabindex="7" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="col-12 mt-3 text-right submit_card">
                            <button name="submit_staff_loan" id="submit_staff_loan" class="btn btn-primary" tabindex="15"><span class="icon-check"></span>&nbsp;Submit</button>
                            <button type="reset" class="btn btn-outline-secondary" id="reset_btn" tabindex="16">Clear</button>
                        </div>

                    </div>
                </div>
            </form>
        </div>
        <!----------------------------- CARD END LOAN & Advance CREATION FORM------------------------------>
        <!--- Group Insurance --->

        <div id="group_insurance_content" style="display:none;">
            <form id="group_insurance" name="group_insurance" action="" method="post" enctype="multipart/form-data">
                <input type="hidden" id="group_insurance_id" value="">
                <div class="row gutters">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="card-title">Insurance Details</div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="group_company_name">Company Name</label><span class="text-danger">*</span>
                                            <select type="text" class="form-control" id="group_company_name" name="group_company_name" tabindex="1" disabled>
                                                <option value="">Select Company Name</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="group_branch_name">Branch Name</label><span class="text-danger">*</span>
                                            <input type="hidden" id="group_branch_name2">
                                            <select class="form-control" id="group_branch_name" name="group_branch_name" tabindex="2" multiple>
                                                <option value="">Select Branch Name</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="group_department_name">Department</label><span class="text-danger">*</span>
                                            <input type="hidden" id="group_department_name2">
                                            <select class="form-control" id="group_department_name" name="group_department_name" tabindex="3" multiple>
                                                <option value="">Select Department</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="group_insurance_company">Insurance Company</label><span class="text-danger">*</span>
                                            <input type="text" class="form-control" id="group_insurance_company" name="group_insurance_company" placeholder="Enter Insurance Company" tabindex="4">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="group_insurance_name">Insurance Name</label><span class="text-danger">*</span>
                                            <input type="text" class="form-control" id="group_insurance_name" name="group_insurance_name" placeholder="Enter Insurance Name" tabindex="5">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="group_insurance_type">Insurance Type</label><span class="text-danger">*</span>
                                            <input type="text" class="form-control" id="group_insurance_type" name="group_insurance_type" placeholder="Enter Insurance Type" tabindex="6">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="group_coverage_type">Coverage Type</label><span class="text-danger">*</span>
                                            <input type="text" class="form-control" id="group_coverage_type" name="group_coverage_type" value="Individual" readonly tabindex="6">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="group_policy_number">Policy Number</label><span class="text-danger">*</span>
                                            <input type="text" class="form-control" id="group_policy_number" name="group_policy_number" placeholder="Enter Policy Number" tabindex="7">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card mt-3">
                            <div class="card-header">
                                <h5 class="card-title">Premium Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <!-- Fields -->
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="group_premium_amount">Premium Amount</label><span class="text-danger">*</span>
                                            <input type="number" class="form-control" id="group_premium_amount" name="group_premium_amount" placeholder="Enter Premium Amount" tabindex="9">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="group_emp_contribution">Employee Contribution (with Percentage)</label><span class="text-danger">*</span>
                                            <div class="input-group">
                                                <input type="number" class="form-control" id="group_emp_contribution" name="group_emp_contribution" placeholder="Enter Employee Contibution" tabindex="10">
                                                <div class="input-group-append">
                                                    <span class="input-group-text" id="group_emp_contribution_pct">[0%]</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="group_employer_contribution">Employer Contribution (with Percentage)</label><span class="text-danger">*</span>
                                            <div class="input-group">
                                                <input type="number" class="form-control" id="group_employer_contribution" name="group_employer_contribution" placeholder="Enter Employer Contribution" tabindex="11">
                                                <div class="input-group-append">
                                                    <span class="input-group-text" id="group_employer_contribution_pct">[0%]</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="group_sum_insured">Sum Insured(per emp)</label><span class="text-danger">*</span>
                                            <input type="number" class="form-control" id="group_sum_insured" name="group_sum_insured" placeholder="Enter Sum Insured" tabindex="12">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="group_pol_start_date">Policy Start Date</label><span class="text-danger">*</span>
                                            <input type="date" class="form-control" id="group_pol_start_date" name="group_pol_start_date" placeholder="Enter Policy Start Date" tabindex="13">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="group_pol_end_date">Policy End Date</label><span class="text-danger">*</span>
                                            <input type="date" class="form-control" id="group_pol_end_date" name="group_pol_end_date" placeholder="Enter Policy End Date" readonly tabindex="14">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Deduction</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="group_deduction_month">Month</label>
                                            <span class="text-danger">*</span>
                                            <input type="month" class="form-control" id="group_deduction_month" name="group_deduction_month" tabindex="7" min="<?php echo date('Y-m'); ?>">
                                        </div>
                                    </div>

                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="group_bal_amount">Balance Amount</label><span class="text-danger">*</span>
                                            <input type="number" class="form-control" id="group_bal_amount" name="group_bal_amount" tabindex="7" readonly oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="group_deduction_amount">Amount</label><span class="text-danger">*</span>
                                            <input type="number" class="form-control" id="group_deduction_amount" name="group_deduction_amount" tabindex="7" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-12 insurance_info" style="display: none;">
                        <div class="text-right">

                            <button type="submit" name="submit_group_insurance" id="submit_group_insurance" class="btn btn-primary" value="Submit" tabindex="15"><span class="icon-check"></span>&nbsp;Submit</button>
                        </div>
                    </div>

                </div>
            </form>
        </div>
        <!--- Group Insurance End -->

        <!--Insurance Creation Start-->
        <div id="insurance_creation_content" style="display: none;">
            <form id="individual_insurance_form" name="individual_insurance_form" action="" method="post" enctype="multipart/form-data">
                <input type="hidden" id="insurance_id">
                <div class="row gutters">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="card-title">Insurance Info</div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <!-- Fields -->
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="indi_company_name">Company Name</label><span class="text-danger">*</span>
                                            <select class="form-control" id="indi_company_name" name="indi_company_name" tabindex="1">
                                                <option value="">Select Company Name</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="indi_branch_name">Branch Name</label><span class="text-danger">*</span>
                                            <select class="form-control" id="indi_branch_name" name="indi_branch_name" tabindex="2">
                                                <option value="">Select Branch Name</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="indi_department">Department</label><span class="text-danger">*</span>
                                            <select class="form-control" id="indi_department" name="indi_department" tabindex="3">
                                                <option value="">Select Department</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="indi_staff_name">Staff Name</label><span class="text-danger">*</span>
                                            <select class="form-control" id="indi_staff_name" name="indi_staff_name" tabindex="4">
                                                <option value="">Select Staff Name</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="indi_insurance_company">Insurance Company</label><span class="text-danger">*</span>
                                            <input type="text" class="form-control" id="indi_insurance_company" name="indi_insurance_company" placeholder="Enter Insurance Company" tabindex="4">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="indi_insurance_name">Insurance Name</label><span class="text-danger">*</span>
                                            <input type="text" class="form-control" id="indi_insurance_name" name="indi_insurance_name" placeholder="Enter Insurance Name" tabindex="5">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="indi_insurance_type">Insurance Type</label><span class="text-danger">*</span>
                                            <input type="text" class="form-control" id="indi_insurance_type" name="indi_insurance_type" placeholder="Enter Insurance Type" tabindex="6">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="coverage_type">Coverage Type</label><span class="text-danger">*</span>
                                            <select class="form-control" id="coverage_type" name="coverage_type" tabindex="7">
                                                <option value="">Select Coverage Type</option>
                                                <option value="1">Individual</option>
                                                <option value="2">Group</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="indi_policy_holder">Policy Holder</label><span class="text-danger">*</span>
                                            <select class="form-control" id="indi_policy_holder" name="indi_policy_holder" multiple tabindex="7">
                                                <option value="">Select Policy Holder</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="staff_nominee">Nominee</label><span class="text-danger">*</span>
                                            <select class="form-control" id="staff_nominee" name="staff_nominee" tabindex="8">
                                                <option value="">Select Nominee</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="indi_policy_number">Policy Number</label><span class="text-danger">*</span>
                                            <input type="text" class="form-control" id="indi_policy_number" name="indi_policy_number" placeholder="Enter Policy Number" tabindex="9">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card mt-3 insurance_info" style="display: none;">
                            <div class="card-header">
                                <h5 class="card-title">Premium Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <!-- Fields -->
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="indi_premium_amount">Premium Amount</label><span class="text-danger">*</span>
                                            <input type="number" class="form-control" id="indi_premium_amount" name="indi_premium_amount" placeholder="Enter Premium Amount" tabindex="9">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="indi_emp_contribution">Employee Contribution (with Percentage)</label><span class="text-danger">*</span>
                                            <div class="input-group">
                                                <input type="number" class="form-control" id="indi_emp_contribution" name="indi_emp_contribution" placeholder="Enter Employee Contibution" tabindex="10">
                                                <div class="input-group-append">
                                                    <span class="input-group-text" id="indi_emp_contribution_pct">[0%]</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="indi_employer_contribution">Employer Contribution (with Percentage)</label><span class="text-danger">*</span>
                                            <div class="input-group">
                                                <input type="number" class="form-control" id="indi_employer_contribution" name="indi_employer_contribution" placeholder="Enter Employer Contribution" tabindex="11">
                                                <div class="input-group-append">
                                                    <span class="input-group-text" id="indi_employer_contribution_pct">[0%]</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="indi_sum_insured">Sum Insured(per emp)</label><span class="text-danger">*</span>
                                            <input type="number" class="form-control" id="indi_sum_insured" name="indi_sum_insured" placeholder="Enter Sum Insured" tabindex="12">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="indi_pol_start_date">Policy Start Date</label><span class="text-danger">*</span>
                                            <input type="date" class="form-control" id="indi_pol_start_date" name="indi_pol_start_date" placeholder="Enter Policy Start Date" tabindex="13">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="indi_pol_end_date">Policy End Date</label><span class="text-danger">*</span>
                                            <input type="date" class="form-control" id="indi_pol_end_date" name="indi_pol_end_date" placeholder="Enter Policy End Date" readonly tabindex="14">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="total_deduction">Total Deduction</label><span class="text-danger">*</span>
                                            <input type="number" class="form-control" id="total_deduction" name="total_deduction" placeholder="Enter Total Deduction" readonly tabindex="9">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="monthly_deduction">Monthly Deduction</label><span class="text-danger">*</span>
                                            <input type="number" class="form-control" id="monthly_deduction" name="monthly_deduction" placeholder="Enter Monthly Deduction" tabindex="9">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="deduction_start_month">Deduction Start Month</label><span class="text-danger">*</span>
                                            <input type="month" class="form-control" id="deduction_start_month" name="deduction_start_month" placeholder="Enter Deduction Start Month" tabindex="9">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Deduction</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="indi_deduction_month">Month</label>
                                            <span class="text-danger">*</span>
                                            <input type="month" class="form-control" id="indi_deduction_month" name="indi_deduction_month" tabindex="7" min="<?php echo date('Y-m'); ?>">
                                        </div>
                                    </div>

                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="indi_bal_amount">Balance Amount</label><span class="text-danger">*</span>
                                            <input type="number" class="form-control" id="indi_bal_amount" name="indi_bal_amount" tabindex="7" readonly oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="indi_deduction_amount">Amount</label><span class="text-danger">*</span>
                                            <input type="number" class="form-control" id="indi_deduction_amount" name="indi_deduction_amount" tabindex="7" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 insurance_info" style="display: none;">
                            <div class="text-right">

                                <button type="submit" name="submit_individual_insurance" id="submit_individual_insurance" class="btn btn-primary" value="Submit" tabindex="53"><span class="icon-check"></span>&nbsp;Submit</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

    </div>
</div>
<!----------------------------- CARD END  STAFF CREATION FORM------------------------------>
<!---Savings Creation Start-->
<div id="staff_savings_content" style="display:none">
    <form id="savings_creation" name="savings_creation" method="post" enctype="multipart/form-data">
        <input type="hidden" id="savings_id" value="">
        <!-- Row start -->
        <div class="row gutters">
            <div class="col-12">
                <div class="card user_info_card">
                    <div class="card-header">
                        <h5 class="card-title">User Info</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">

                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12 user_div">
                                <div class="form-group">
                                    <label for="savings_company_name">Company Name</label><span class="text-danger">*</span>
                                    <select class="form-control" id="savings_company_name" name="savings_company_name" tabindex="1">
                                        <option value="">Select Company Name</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="savings_branch_name">Branch Name</label>
                                    <select class="form-control" id="savings_branch_name" name="savings_branch_name" tabindex="2">
                                        <option value="">Select Branch Name</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="savings_department_name">Department Name</label>
                                    <select class="form-control" id="savings_department_name" name="savings_department_name"
                                        tabindex="3">
                                        <option value="">Select Department Name</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="savings_staff_name">Staff Name</label><span class="text-danger">*</span>
                                    <select class="form-control" id="savings_staff_name" name="savings_staff_name" tabindex="4">
                                        <option value="">Select Staff Name</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-4 col-lg-4">
                                <div class="form-group">
                                    <label for="savings_amount">Savings Amount</label><span class="text-danger">*</span>
                                    <input type="text" class="form-control" id="savings_amount" name="savings_amount"
                                        tabindex="5">
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-4 col-lg-4">
                                <div class="form-group">
                                    <label for="int_rate_per_annam">Interest Rate (Per Annum)</label><span
                                        class="text-danger">*</span>
                                    <input type="text" class="form-control" id="int_rate_per_annam"
                                        name="int_rate_per_annam" tabindex="6">
                                </div>
                            </div>

                            <div class="col-sm-4 col-md-4 col-lg-4">
                                <div class="form-group">
                                    <label for="int_rate_per_month">Interest Rate (Per Month)</label><span
                                        class="text-danger">*</span>
                                    <input type="text" class="form-control" id="int_rate_per_month"
                                        name="int_rate_per_month" tabindex="7" readonly>
                                </div>
                            </div>

                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="effective_month">Effective From</label><span
                                        class="text-danger">*</span>
                                    <input type="month" class="form-control" id="effective_month" name="effective_month"
                                        tabindex="8" min="<?php echo date('Y-m', strtotime('+1 month')); ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Deduction</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="saving_deduction_month">Month</label>
                                    <span class="text-danger">*</span>
                                    <input type="month" class="form-control" id="saving_deduction_month" name="saving_deduction_month" tabindex="7" min="<?php echo date('Y-m'); ?>" max="<?php echo date('Y-m'); ?>">
                                </div>
                            </div>

                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="saving_deduction_amount">Amount</label><span class="text-danger">*</span>
                                    <input type="number" class="form-control" id="saving_deduction_amount" name="saving_deduction_amount" tabindex="7" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Add Fund</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="fund_month">Month</label>
                                    <span class="text-danger">*</span>
                                    <input type="month" class="form-control" id="fund_month" name="fund_month" tabindex="7" min="<?php echo date('Y-m'); ?>" max="<?php echo date('Y-m'); ?>">
                                </div>
                            </div>

                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="fund_amount">Deposit Amount</label><span class="text-danger">*</span>
                                    <input type="number" class="form-control" id="fund_amount" name="fund_amount" tabindex="7" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="fund_start_month">Month</label>
                                    <span class="text-danger">*</span>
                                    <input type="month" class="form-control" id="fund_start_month" name="fund_start_month" tabindex="7" min="<?php echo date('Y-m'); ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Withdrawal</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="withdrawal_month">Month</label>
                                    <span class="text-danger">*</span>
                                    <input type="month" class="form-control" id="withdrawal_month" name="withdrawal_month" min="<?php echo date('Y-m'); ?>" max="<?php echo date('Y-m'); ?>">
                                </div>
                            </div>

                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="withdrawal_amount">Withdrawal Amount</label><span class="text-danger">*</span>
                                    <input type="number" class="form-control" id="withdrawal_amount" name="withdrawal_amount" tabindex="7" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 ">
                    <div class="text-right">
                        <button type="submit" name="submit_employee_savings" id="submit_employee_savings"
                            class="btn btn-primary" value="Submit"><span class="icon-check"
                                tabindex="9"></span>&nbsp;Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
<!--Save Creation End-->

<!---Penalty Creation Start-->
<div id="staff_penalty_content" style="display:none">
    <form id="penalty_creation" name="penalty_creation" method="post" enctype="multipart/form-data">
        <input type="hidden" id="penalty_id" value="">
        <!-- Row start -->
        <div class="row gutters">
            <div class="col-12">
                <div class="card user_info_card">
                    <div class="card-header">
                        <h5 class="card-title">User Info</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">

                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12 user_div">
                                <div class="form-group">
                                    <label for="penalty_company_name">Company Name</label><span class="text-danger">*</span>
                                    <select class="form-control" id="penalty_company_name" name="penalty_company_name" tabindex="1">
                                        <option value="">Select Company Name</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="penalty_branch_name">Branch Name</label>
                                    <select class="form-control" id="penalty_branch_name" name="penalty_branch_name" tabindex="2">
                                        <option value="">Select Branch Name</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="penalty_department">Department Name</label>
                                    <select class="form-control" id="penalty_department" name="penalty_department"
                                        tabindex="3">
                                        <option value="">Select Department Name</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="penalty_staff_name">Staff Name</label><span class="text-danger">*</span>
                                    <select class="form-control" id="penalty_staff_name" name="penalty_staff_name" tabindex="4">
                                        <option value="">Select Staff Name</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-4 col-lg-4">
                                <div class="form-group">
                                    <label for="penalty_type">Penalty Type</label><span class="text-danger">*</span>
                                    <input type="text" class="form-control" id="penalty_type" name="penalty_type"
                                        tabindex="5">
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-4 col-lg-4">
                                <div class="form-group">
                                    <label for="penalty_amount">Penalty Amount</label><span
                                        class="text-danger">*</span>
                                    <input type="text" class="form-control" id="penalty_amount"
                                        name="penalty_amount" tabindex="6">
                                </div>
                            </div>

                             <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="deduct_from_salary">Deduct From Salary</label><span class="text-danger">*</span>
                                    <select class="form-control" id="deduct_from_salary" name="deduct_from_salary" tabindex="4">
                                        <option value="">Select Deduct From Salary</option>
                                        <option value="1">Yes</option>
                                        <option value="2">No</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="ded_start_month">Deduction Start Month</label><span
                                        class="text-danger">*</span>
                                    <input type="month" class="form-control" id="ded_start_month" name="ded_start_month"
                                        tabindex="8" min="<?php echo date('Y-m', strtotime('+1 month')); ?>">
                                </div>
                            </div>

                            <div class="col-sm-4 col-md-4 col-lg-4">
                                <div class="form-group">
                                    <label for="ded_amount">Deduction Amount</label><span
                                        class="text-danger">*</span>
                                    <input type="text" class="form-control" id="ded_amount"
                                        name="ded_amount" tabindex="7" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Deduction</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="penalty_deduction_month">Month</label>
                                    <span class="text-danger">*</span>
                                    <input type="month" class="form-control" id="penalty_deduction_month" name="penalty_deduction_month" tabindex="7" min="<?php echo date('Y-m'); ?>" max="<?php echo date('Y-m'); ?>">
                                </div>
                            </div>

                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="penalty_bal_amount">Balance</label><span class="text-danger">*</span>
                                    <input type="number" class="form-control" id="penalty_bal_amount" name="penalty_bal_amount" tabindex="7" readonly oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="penalty_deduction_amount">Amount</label><span class="text-danger">*</span>
                                    <input type="number" class="form-control" id="penalty_deduction_amount" name="penalty_deduction_amount" tabindex="7" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 ">
                    <div class="text-right">
                        <button type="submit" name="submit_penalty" id="submit_penalty"
                            class="btn btn-primary" value="Submit"><span class="icon-check"
                                tabindex="9"></span>&nbsp;Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
<!--Penalty Creation End-->