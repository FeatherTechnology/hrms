<div class="row gutters">
    <div class="col-12">
        <div class="col-12 text-right">
            <button class="btn btn-primary radio-card" id="add_insurance"><span class="icon-add"></span> Add</button>
            <button class="btn btn-primary" id="back_btn" style="display: none;"><span class="icon-arrow-left"></span> Back</button>
        </div></br>

        <div class="card outer_search_card">
            <div class="card-header">
                <div class="card-title"> Search Info </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col-12">
                        <div class="form-group">
                            <label for="company_search">Company Name</label><span class="text-danger">*</span>
                            <select class="form-control" id="company_search" name="company_search" tabindex="1">
                                <option value="">Select Company Name</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col-12">
                        <div class="form-group">
                            <label for="branch_search">Branch Name</label><span class="text-danger">*</span>
                            <select class="form-control" id="branch_search" name="branch_search" tabindex="1">
                                <option value="">Select Branch Name</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col-12">
                        <div class="form-group">
                            <label for="department_search">Department</label><span class="text-danger">*</span>
                            <select class="form-control" id="department_search" name="department_search" tabindex="1">
                                <option value="">Select Department</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col-12">
                        <div class="form-group">
                            <label for="staff_search">Staff</label><span class="text-danger">*</span>
                            <select class="form-control" id="staff_search" name="staff_search" tabindex="1">
                                <option value="">Select Staff</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-12 d-flex justify-content-end">
                        <button type="button" class="btn btn-primary" id="view_staff" style="margin-top:20px;">Search</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="card staff_table_content">
            <div class="card-header">
                <div class="card-title">Staff List</div>
            </div>
            <!-- Center Radio Buttons -->
            <div class="card-body" style="overflow-x: auto;">
                <table id="staff_list" class="table custom-table">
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
                            <th>Staff Profile</th>
                            <th>Policy Status</th>
                            <th>Repayment Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>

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
                                            <label for="company_name">Company Name</label><span class="text-danger">*</span>
                                            <select class="form-control" id="company_name" name="company_name" tabindex="1">
                                                <option value="">Select Company Name</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="branch_name">Branch Name</label><span class="text-danger">*</span>
                                            <select class="form-control" id="branch_name" name="branch_name" tabindex="2">
                                                <option value="">Select Branch Name</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="department">Department</label><span class="text-danger">*</span>
                                            <select class="form-control" id="department" name="department" tabindex="3">
                                                <option value="">Select Department</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="staff_name">Staff Name</label><span class="text-danger">*</span>
                                            <select class="form-control" id="staff_name" name="staff_name" tabindex="4">
                                                <option value="">Select Staff Name</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="insurance_company">Insurance Company</label><span class="text-danger">*</span>
                                            <input type="text" class="form-control" id="insurance_company" name="insurance_company" placeholder="Enter Insurance Company" tabindex="4">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="insurance_name">Insurance Name</label><span class="text-danger">*</span>
                                            <input type="text" class="form-control" id="insurance_name" name="insurance_name" placeholder="Enter Insurance Name" tabindex="5">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="insurance_type">Insurance Type</label><span class="text-danger">*</span>
                                            <input type="text" class="form-control" id="insurance_type" name="insurance_type" placeholder="Enter Insurance Type" tabindex="6">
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
                                            <label for="policy_holder">Policy Holder</label><span class="text-danger">*</span>
                                            <select class="form-control" id="policy_holder" name="policy_holder" multiple tabindex="7">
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
                                            <label for="policy_number">Policy Number</label><span class="text-danger">*</span>
                                            <input type="text" class="form-control" id="policy_number" name="policy_number" placeholder="Enter Policy Number" tabindex="9">
                                        </div>
                                    </div>
                                    <div class="col-md-12 ">
                                        <div class="text-right">
                                            <button type="submit" name="submit_insurance" id="submit_insurance" class="btn btn-primary" value="Submit"><span class="icon-check" tabindex="22"></span>&nbsp;Next</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card insurance_info" style="display: none;">
                            <div class="card-header">
                                <div class="card-title">Agent/Broker Information <span class="text-danger">*</span>
                                    <button type="button" class="btn btn-primary" id="add_agent" name="add_agent" data-toggle="modal" data-target="#add_agent_info_modal" onclick="getAgentTable()" style="padding: 5px 35px; float: right;" tabindex='8'><span class="icon-add"></span></button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" style="overflow-x: auto;">
                                        <div class="form-group">
                                            <table id="agent_info_table" class="table custom-table">
                                                <thead>
                                                    <tr>
                                                        <th width="20">S.NO</th>
                                                        <th>Agent Name</th>
                                                        <th>Company Name</th>
                                                        <th>Designation</th>
                                                        <th>Contact Number</th>
                                                        <th>Mail ID</th>
                                                        <th>Remarks</th>
                                                    </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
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
                                            <label for="premium_amount">Premium Amount</label><span class="text-danger">*</span>
                                            <input type="number" class="form-control" id="premium_amount" name="premium_amount" placeholder="Enter Premium Amount" tabindex="9">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="emp_contribution">Employee Contribution (with Percentage)</label><span class="text-danger">*</span>
                                            <div class="input-group">
                                                <input type="number" class="form-control" id="emp_contribution" name="emp_contribution" placeholder="Enter Employee Contibution" tabindex="10">
                                                <div class="input-group-append">
                                                    <span class="input-group-text" id="emp_contribution_pct">[0%]</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="employer_contribution">Employer Contribution (with Percentage)</label><span class="text-danger">*</span>
                                            <div class="input-group">
                                                <input type="number" class="form-control" id="employer_contribution" name="employer_contribution" placeholder="Enter Employer Contribution" tabindex="11">
                                                <div class="input-group-append">
                                                    <span class="input-group-text" id="employer_contribution_pct">[0%]</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="sum_insured">Sum Insured(per emp)</label><span class="text-danger">*</span>
                                            <input type="number" class="form-control" id="sum_insured" name="sum_insured" placeholder="Enter Sum Insured" tabindex="12">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="pol_start_date">Policy Start Date</label><span class="text-danger">*</span>
                                            <input type="date" class="form-control"  id="pol_start_date" name="pol_start_date"
                                                min="<?php echo date('Y-m-01'); ?>"
                                                placeholder="Enter Policy Start Date"
                                                tabindex="13">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="pol_end_date">Policy End Date</label><span class="text-danger">*</span>
                                            <input type="date" class="form-control" id="pol_end_date" name="pol_end_date" placeholder="Enter Policy End Date" readonly tabindex="14">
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
                                            <input type="month" class="form-control" id="deduction_start_month" name="deduction_start_month" placeholder="Enter Deduction Start Month"   min="<?php echo date('Y-m'); ?>" tabindex="9">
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
        </div>
        </form>
    </div>
</div>
<!----------------------------- CARD END  STAFF CREATION FORM------------------------------>

</div>
<!--Agent Info Modal-->
<div class="modal fade" id="add_agent_info_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg " role="document">
        <div class="modal-content" style="background-color: white">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Add Agent/Broker Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="getAgentInfoTable()" tabindex="1">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="container-fluid">
                    <form id="ag_form">
                        <div class="row">
                            <input type="hidden" name="agent_id" id='agent_id'>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="agent_name">Agent Name</label><span class="text-danger">*</span>
                                    <input class="form-control" name="agent_name" id="agent_name" tabindex="1" placeholder="Enter Agent Name">
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="ag_company">Company Name</label><span class="text-danger">*</span>
                                    <input class="form-control" name="ag_company" id="ag_company" tabindex="1" placeholder="Enter Company Name">
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="ag_designation">Designation</label><span class="text-danger">*</span>
                                    <input class="form-control" name="ag_designation" id="ag_designation" tabindex="1" placeholder="Enter Designation">
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="contact_number">Contact Number</label><span class="text-danger">*</span>
                                    <input type="number" class="form-control" name="contact_number" id="contact_number" tabindex="1" onKeyPress="if(this.value.length==10) return false;" placeholder="Enter Contact Number">
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="mailid">Mail ID</label><span class="text-danger">*</span>
                                    <input type="email" class="form-control" id="mailid" name="mailid" placeholder="Enter Mail ID" tabindex="1">
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12 experience">
                                <div class="form-group">
                                    <label for="ag_remark">Remarks</label><span class="text-danger">*</span>
                                    <textarea type="textarea" class="form-control" id="ag_remark" name="ag_remark" placeholder="Enter Remark" tabindex="1"></textarea>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="" style="visibility:hidden"></label><br>
                                    <button name="submit_agent" id="submit_agent" class="btn btn-primary" tabindex="1"><span class="icon-check"></span>&nbsp;Submit</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="row">
                    <div class="col-12 overflow-x-cls">
                        <table id="agent_creation_table" class="custom-table">
                            <thead>
                                <tr>
                                    <th width="10">S.No.</th>
                                    <th>Agent Name</th>
                                    <th>Comapny Name</th>
                                    <th>Designation</th>
                                    <th>Contact Number</th>
                                    <th>Mail ID</th>
                                    <th>Remarks</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody> </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal" tabindex="1" onclick="getAgentInfoTable()">Close</button>
            </div>
        </div>
    </div>
</div>
<!--Agent Modal End-->

<div id="staff_creation_content" style="display: none;">
    <div class="text-right">
        <button type="button" class="btn btn-primary" id="profile_back_btn"><span class="icon-arrow-left"></span>&nbsp; Back </button>
    </div>
    <br>
    <form id="staff_creation" name="staff_creation" action="" method="post" enctype="multipart/form-data">
        <input type="hidden" id="staff_profile_id">
        <input type="hidden" id="esi_wage_limit">
        <input type="hidden" id="staff_sts">
        <div class="row gutters">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">General Info</div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-8">
                                <div class="row">
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="staff_auto_id">Staff ID</label><span class="text-danger">*</span>
                                            <input type="text" class="form-control" name="staff_auto_id" id="staff_auto_id" tabindex="1" placeholder="Enter Staff ID" readonly>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="stf_name">Staff Name</label><span class="text-danger">*</span>
                                            <input type="text" class="form-control personal_info_disble" id="stf_name" name="stf_name" placeholder="Enter Staff Name" tabindex="2">
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="gender">Gender</label><span class="text-danger">*</span>
                                            <select class="form-control personal_info_disble" id="gender" name="gender" tabindex="3">
                                                <option value="">Select Gender</option>
                                                <option value="1">Male</option>
                                                <option value="2">Female</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="dob">DOB</label>
                                            <input type="date" class="form-control personal_info_disble" id="dob" name="dob" placeholder="Date of Birth" tabindex="4">
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="age"> Age</label>
                                            <input type="number" class="form-control  personal_info_disble" id="age" name="age" readonly placeholder="Age" tabindex="5">
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="blood_group">Blood Group</label>
                                            <input type="text" class="form-control personal_info_disble" id="blood_group" name="blood_group" placeholder="Enter Blood Group" tabindex="6">
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="address">Address</label><span class="text-danger">*</span>
                                            <input type="text" class="form-control personal_info_disble" id="address" name="address" placeholder="Enter Address" tabindex="7">
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="state">State</label><span class="text-danger">*</span>
                                            <select class="form-control personal_info_disble" id="state" name="state" tabindex="8">
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="district">District</label><span class="text-danger">*</span>
                                            <select class="form-control personal_info_disble" id="district" name="district" tabindex="9">
                                                <option value="">Select District</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="place">Place</label><span class="text-danger">*</span>
                                            <input type="text" class="form-control personal_info_disble" id="place" name="place" placeholder="Enter Place" tabindex="10">
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="pincode">Pincode</label><span class="text-danger">*</span>
                                            <input type="number" class="form-control personal_info_disble" id="pincode" name="pincode" placeholder="Enter Pincode" onKeyPress="if(this.value.length==6) return false;" tabindex="11">
                                        </div>
                                    </div>

                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="marital_status">Marital Status</label><span class="text-danger">*</span>
                                            <select class="form-control personal_info_disble" id="marital_status" name="marital_status" tabindex="12">
                                                <option value="">Select Marital Status</option>
                                                <option value="1">Yes</option>
                                                <option value="2">No</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12 spouse-div" style="display: none;">
                                        <div class="form-group">
                                            <label for="spouse_name">Spouse Name</label><span class="text-danger">*</span>
                                            <input type="text" class="form-control personal_info_disble" id="spouse_name" name="spouse_name" placeholder="Enter Spouse Name" tabindex="13">
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12 spouse-div" style="display: none;">
                                        <div class="form-group">
                                            <label for="anniversary_date">Anniversary Date</label><span class="text-danger">*</span>
                                            <input type="date" class="form-control personal_info_disble" id="anniversary_date" name="anniversary_date" placeholder="Anniversary Date" tabindex="14">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="row">
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="pic"> Photo</label><span class="text-danger">*</span><br>
                                            <img id='imgshow' class="img_show" src='img\avatar.png' />
                                            <input type="file" class="form-control personal_info_disble" id="pic" name="pic" tabindex="15">
                                            <input type="hidden" id="per_pic">
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card mt-3">
                    <div class="card-header">
                        <h5 class="card-title">Communication Info</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Fields -->
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="staff_mailid">Mail ID</label><span class="text-danger">*</span>
                                    <input type="email" class="form-control personal_info_disble" id="staff_mailid" name="staff_mailid" placeholder="Enter Mail ID" tabindex="16">
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="mobile1"> Mobile Number 1</label><span class="text-danger">*</span>
                                    <input type="number" class="form-control personal_info_disble" id="mobile1" name="mobile1" placeholder="Enter Mobile Number 1" onKeyPress="if(this.value.length==10) return false;" tabindex="17">
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="mobile2"> Mobile Number 2</label>
                                    <input type="number" class="form-control personal_info_disble" id="mobile2" name="mobile2" placeholder="Enter Mobile Number 2" onKeyPress="if(this.value.length==10) return false;" tabindex="18">
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="whatsapp"> Whatsapp Number</label>
                                    <input type="number" class="form-control personal_info_disble" id="whatsapp" name="whatsapp" placeholder="Enter Whatsapp Number" onKeyPress="if(this.value.length==10) return false;" tabindex="19">
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="instagram">Instagram ID</label>
                                    <input type="text" class="form-control personal_info_disble" id="instagram" name="instagram" placeholder="Enter instagram ID" tabindex="20">
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="facebook">Facebook ID</label>
                                    <input type="text" class="form-control personal_info_disble" id="facebook" name="facebook" placeholder="Enter Facebook ID" tabindex="21">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="staff_content" style="display:none;">

                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Family Info <span class="text-danger">*</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" style="overflow-x: auto;">
                                    <div class="form-group">
                                        <table id="fam_info_table" class="table custom-table">
                                            <thead>
                                                <tr>
                                                    <th width="20">S.NO</th>
                                                    <th>Name</th>
                                                    <th>Relationship</th>
                                                    <th>DOB</th>
                                                    <th>Age</th>
                                                    <th>Family Member Status</th>
                                                    <th>Occupation</th>
                                                    <th>Mobile No</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Qualification Info <span class="text-danger">*</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" style="overflow-x: auto;">
                                    <div class="form-group">
                                        <table id="qual_info_table" class="table custom-table">
                                            <thead>
                                                <tr>
                                                    <th width="20">S.NO</th>
                                                    <th>Qualification</th>
                                                    <th>Course/Degree</th>
                                                    <th>Specialization</th>
                                                    <th>College/Institution</th>
                                                    <th>University/Board</th>
                                                    <th>Year of Passing</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Experience Info <span class="text-danger">*</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" style="overflow-x: auto;">
                                    <div class="form-group">
                                        <table id="exp_info_table" class="table custom-table">
                                            <thead>
                                                <tr>
                                                    <th width="20">S.NO</th>
                                                    <th>Experience Type</th>
                                                    <th>Previous Company</th>
                                                    <th>Designation</th>
                                                    <th>Work Experience</th>
                                                    <th>Last Salary</th>
                                                    <th>Reasoned for Leaving</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card mt-3">
                        <div class="card-header">
                            <h5 class="card-title">Bank Info</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <!-- Fields -->
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                    <div class="form-group">
                                        <label for="acc_holder_name">Account Holder Name</label><span class="text-danger">*</span>
                                        <input type="text" class="form-control" id="acc_holder_name" name="acc_holder_name" placeholder="Enter Account Holder Name" tabindex="26">
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                    <div class="form-group">
                                        <label for="bank_name"> Bank Name</label><span class="text-danger">*</span>
                                        <input type="text" class="form-control" id="bank_name" name="bank_name" placeholder="Enter Bank Name" tabindex="27">
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                    <div class="form-group">
                                        <label for="acc_number"> Account Number </label><span class="text-danger">*</span>
                                        <input type="number" class="form-control" id="acc_number" name="acc_number" placeholder="Enter Account Number" tabindex="28">
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                    <div class="form-group">
                                        <label for="ifsc_code"> IFSC Code</label><span class="text-danger">*</span>
                                        <input type="text" class="form-control" id="ifsc_code" name="ifsc_code" placeholder="Enter IFSC Code" tabindex="29">
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                    <div class="form-group">
                                        <label for="bank_branch">Branch</label><span class="text-danger">*</span>
                                        <input type="text" class="form-control" id="bank_branch" name="bank_branch" placeholder="Enter Branch" tabindex="30">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" style="overflow-x: auto;">
                                    <div class="form-group">
                                        <table id="doc_info_table" class="table custom-table">
                                            <thead>
                                                <tr>
                                                    <th width="20">S.NO</th>
                                                    <th>Document Name</th>
                                                    <th>Document Type</th>
                                                    <th>Document Upload</th>
                                                    <th>Submitted Date</th>
                                                    <th>Returned Date</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-header">
                            <h5 class="card-title">Joining Info</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                    <div class="form-group">
                                        <label for="joining_date">Joining Date</label><span class="text-danger">*</span>
                                        <input type="date" class="form-control" id="joining_date" name="joining_date" placeholder="Joining Date" tabindex="32">
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                    <div class="form-group">
                                        <label for="relieve_date">Relieve Date</label>
                                        <input type="date" class="form-control" id="relieve_date" name="relieve_date" placeholder="Relieve Date" tabindex="33" readonly>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                    <div class="form-group">
                                        <label for="notice_period">Notice Period(month)</label><span class="text-danger">*</span>
                                        <input type="number" class="form-control" id="notice_period" name="notice_period" placeholder="Notice Period" tabindex="34">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>