<div class="row gutters">
    <div class="col-12">
        <div class="col-12 text-right">
            <button class="btn btn-primary radio-card" id="add_gifts"><span class="icon-add"></span> Add Gifts</button>
            <button class="btn btn-primary" id="back_btn" style="display: none;"><span class="icon-arrow-left"></span> Back</button>
        </div></br>
        <div class="card gift_list_content">
            <div class="card-header">
                <div class="card-title">Staff Savings List</div>
            </div>
            <div class="card-body" style="overflow-x: auto;">
                <table id="gift_list" class="table custom-table">
                    <thead>
                        <tr>
                            <th>S.NO</th>
                            <th>Company</th>
                            <th>Branch</th>
                            <th>Department</th>
                            <th>Gift Month</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>

        <div id="add_gift_content" style="display: none;">
            <form id="gift_creation" name="gift_creation" method="post" enctype="multipart/form-data">
                <input type="hidden" id="gift_if" value="">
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
                                    <div class="col-sm-4 col-md-4 col-lg-4">
                                        <div class="form-group">
                                            <label for="multi_branch">Branch</label><span class="text-danger">*</span>
                                            <input type="hidden" id="multi_branch_name2">
                                            <select class="form-control" id="multi_branch" name="multi_branch[]" tabindex="15" multiple></select>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 col-md-4 col-lg-4">
                                        <div class="form-group">
                                            <label for="multi_department">Department</label><span class="text-danger">*</span>
                                            <input type="hidden" id="multi_department_name2">
                                            <select class="form-control" id="multi_department" name="multi_department[]" tabindex="16" multiple></select>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="gift_month">Gift Month</label><span class="text-danger">*</span>
                                            <input type="month" class="form-control" id="gift_month" name="gift_month" tabindex="4">
                                        </div>
                                    </div>
                                    <div class="col-md-12 ">
                                        <div class="text-right">
                                            <button type="submit" name="view_Staff_list" id="view_Staff_list" class="btn btn-primary" value="View"><span class="icon-check" tabindex="9"></span>&nbsp;View</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card staff_list_content" style="display: none;">
                    <div class="card-header" style="display: flex;justify-content:space-between;align-items:center">
                        <div class="card-title">Staff List</div>
                    </div>
                    <div class="card-body" style="overflow-x: auto;">
                        <table id="staff_list" class="table custom-table">
                            <thead>
                                <tr>
                                    <th>S.NO</th>
                                    <th>Company</th>
                                    <th>Branch</th>
                                    <th>Department</th>
                                    <th>Team</th>
                                    <th>Designation</th>
                                    <th>Staff Name</th>
                                    <th>Joining Date</th>
                                    <th>Travel With Company</th>
                                    <th>Gift Item</th>
                                    <th>Value</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                        <div class="col-md-12 " style="margin-top: 10px;">
                        <div class="text-right">
                            <button type="submit" name="submit_staff_gifts" id="submit_staff_gifts" class="btn btn-primary" value="Submit"><span class="icon-check" tabindex="9"></span>&nbsp;Submit</button>
                        </div>
                    </div>
                    </div>
                    
                </div>
            </form>
        </div>

    </div>
</div>