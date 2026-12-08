<!--CTC Creation Start-->
<div id="bonus_content">
    <div class="col-12 text-right">
        <button class="btn btn-primary radio-card" id="add_bonus"><span class="icon-add"></span> Add Bonus</button>
        <button class="btn btn-primary" id="back_btn" style="display: none;"><span class="icon-arrow-left"></span> Back</button>
    </div></br>
    <input type="hidden" id="bonus_id">
    <div class="row gutters">
        <div class="col-12">
            <div class="card employee_bonus_content">
                <div class="card-header">
                    <div class="card-title">Bonus Info</div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col-12">
                            <div class="form-group">
                                <label for="company_name">Company Name</label><span class="text-danger">*</span>
                                <select class="form-control" id="company_name" name="company_name" tabindex="1">
                                    <option value="">Select Company Name</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col-12">
                            <div class="form-group">
                                <label for="cmpy_bonus_name">Bonus Name</label><span class="text-danger">*</span>
                                <select class="form-control" id="cmpy_bonus_name" name="cmpy_bonus_name" tabindex="1">
                                    <option value="">Select Bonus Name</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3" style="display: flex; align-items: center;">
                            <button type="button" name="view_btn" id="view_btn" class="btn btn-primary" tabindex="2"></span>&nbsp;View</button>
                        </div>
                    </div>
                </div>
            </div>


            <div class="card" id="bonus_settings" style="display: none;">
                <div class="card-header">
                    <div class="card-title">Bonus Info</div>
                </div>

                <div class="card-body">
                    <form id="bonus_settings_form">
                        <div class="row">
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="cmpny_name">Company Name</label><span class="text-danger">*</span>
                                    <select class="form-control" id="cmpny_name" name="cmpny_name" tabindex="1">
                                        <option value="">Select Company Name</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="bonus_name">Bonus Name</label><span class="text-danger">*</span>
                                    <input type="text" class="form-control" id="bonus_name" name="bonus_name" placeholder="Enter Bonus Name" tabindex="2">
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="from_month">From Month</label><span class="text-danger">*</span>
                                    <input type="month" class="form-control" id="from_month" name="from_month" tabindex="3">
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="to_month">To Month</label><span class="text-danger">*</span>
                                    <input type="month" class="form-control" id="to_month" name="to_month" tabindex="4">
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="bonus_percentage">Bonus Percentage</label><span class="text-danger">*</span>
                                    <input type="number" class="form-control" id="bonus_percentage" name="bonus_percentage" placeholder="Enter Bonus Percentage" tabindex="5">
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="probation_period">Probation Period</label><span class="text-danger">*</span>
                                    <input type="number" class="form-control" id="probation_period" name="probation_period" placeholder="Enter Probation Period" tabindex="6">
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12 edit_ctc_div">
                                <div class="form-group">
                                    <label for="staff_status">Staff Status</label><span class="text-danger">*</span>
                                    <select class="form-control" name="staff_status" id="staff_status" tabindex="7">
                                        <option value="">Select Status</option>
                                        <option value="0">All</option>
                                        <option value="1">Active</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3" style="display: flex; align-items: center;">
                                <button type="submit" name="view_bonus" id="view_bonus" class="btn btn-primary" value="View" tabindex="10"> &nbsp;View</button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
            <div class="card outer_search_card" style="display: none;">
                <div class="card-header">
                    <div class="card-title"> Search Info </div>
                </div>
                <div class="card-body">
                    <div class="row">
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
                                <label for="team_search">Team Name</label><span class="text-danger">*</span>
                                <select class="form-control" id="team_search" name="team_search" tabindex="1">
                                    <option value="">Select Team</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col-12">
                            <div class="form-group">
                                <label for="designation_search">Designation</label><span class="text-danger">*</span>
                                <select class="form-control" id="designation_search" name="designation_search" tabindex="1">
                                    <option value="">Select Designation</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 d-flex justify-content-end">
                            <button type="button" class="btn btn-primary" id="view_staff" style="margin-top:20px;">Search</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card" id="bonus_table" style="display:none;">
                <div class="card-header">
                    <div class="card-title">Bonus Info</div>
                </div>
                <div class="card-body" style="overflow-x: auto;">
                    <div class="table-responsive">
                        <table id="bonus_creation_table" class="table custom-table">
                            <thead id="bonus_table_head"></thead>
                            <tbody id="bonus_table_body"></tbody>
                            <tfoot id="bonus_table_foot"></tfoot>
                        </table>
                    </div>
                    <div class="text-right mt-3">
                        <button type="button" class="btn btn-primary" id="submit_bonus">Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>