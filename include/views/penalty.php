<div class="row gutters">
    <div class="col-12">
        <div class="col-12 text-right">
            <button class="btn btn-primary radio-card" id="add_penalty"><span class="icon-add"></span> Add Penalty</button>
            <button class="btn btn-primary" id="back_btn" style="display: none;"><span class="icon-arrow-left"></span>Back</button>
        </div></br>
        <div class="card penalty_list_content">
            <div class="card-header">
                <div class="card-title">Staff Penalty List</div>
            </div>
            <div class="card-body">
                <table id="penalty_list" class="table custom-table">
                    <thead>
                        <tr>
                            <th>S.NO</th>
                            <th>Company</th>
                            <th>Branch</th>
                            <th>Department</th>
                            <th>Team</th>
                            <th>Designation</th>
                            <th>Staff Name</th>
                            <th>Penalty Type</th>
                            <th>Penalty Amount</th>
                            <th>Deduct from Salary</th>
                            <th>Deduct Start Month</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>

        <div id="add_penalty_content" style="display:none">
            <form id="penalty_creation" name="penalty_creation" method="post" enctype="multipart/form-data">
                <input type="hidden" id="penalty_id" value="">
                <input type="hidden" id="penalty_access" value="">
                <div class="row gutters edit_content">
                    <div class="col-12">
                        <div class="card user_info_card">
                            <div class="card-header">
                                <h5 class="card-title">User Info</h5>
                            </div>
                            <div class="card-body">

                                <div class="row">
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12 user_div">
                                        <div class="form-group">
                                            <label for="company_name">Company Name</label><span class="text-danger">*</span>
                                            <select class="form-control" id="company_name" name="company_name" tabindex="1">
                                                <option value="">Select Company Name</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="branch_name">Branch Name</label>
                                            <select class="form-control" id="branch_name" name="branch_name" tabindex="2">
                                                <option value="">Select Branch Name</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="department_name">Department Name</label>
                                            <select class="form-control" id="department_name" name="department_name" tabindex="3">
                                                <option value="">Select Department Name</option>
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
                                            <label for="penalty_type">Penalty Type </label><span class="text-danger">*</span>
                                            <input type="text" class="form-control" id="penalty_type" name="penalty_type" tabindex="5">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="penalty_amount">Penalty Amount </label><span class="text-danger">*</span>
                                            <input type="number" class="form-control" id="penalty_amount" name="penalty_amount" tabindex="6">
                                        </div>
                                    </div>

                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12 ded_div" style="display: none;">
                                        <div class="form-group">
                                            <label for="ded_frm_salary">Deduct from salary </label><span class="text-danger">*</span>
                                            <select class="form-control" id="ded_frm_salary" name="ded_frm_salary" tabindex="7">
                                                <option value="0">Select Salary Deduction</option>
                                                <option value="1">Yes</option>
                                                <option value="2">No</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12 ded_div" style="display: none;">
                                        <div class="form-group">
                                            <label for="ded_start_month">Deduction Start Month</label><span class="text-danger">*</span>
                                            <input type="month" class="form-control" id="ded_start_month" name="ded_start_month" tabindex="8" min="<?php echo date('Y-m', strtotime('+1 month')); ?>">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12 ded_div" style="display: none;">
                                        <div class="form-group">
                                            <label for="ded_amount">Deduction Amount</label><span class="text-danger">*</span>
                                            <input type="number" class="form-control" id="ded_amount" name="ded_amount" tabindex="9">
                                        </div>
                                    </div>
                                    <div class="col-md-12 ">
                                        <div class="text-right">
                                            <button type="submit" name="submit_penalty" id="submit_penalty" class="btn btn-primary" value="Submit"><span class="icon-check" tabindex="10"></span>&nbsp;Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </form>
        </div>

    </div>
</div>