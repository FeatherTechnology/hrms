<div class="row gutters">
    <div class="col-12">
        <div class="location_search">
            <!--- General Info Card --->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">General Info</div>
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
                                <label for="branch_name_one">Branch Name</label><span class="text-danger">*</span>
                                <select class="form-control" id="branch_name_one" name="branch_name_one" tabindex="2">
                                    <option value="">Select Branch Name</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col-12">
                            <div class="form-group">
                                <label for="department_name_one">Department Name</label><span class="text-danger">*</span>
                                <select class="form-control" id="department_name_one" name="department_name_one" tabindex="3">
                                    <option value="">Select Department Name</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3" style="display: flex; align-items: center;">
                            <button type="button" name="search_location" id="search_location" class="btn btn-primary" tabindex="4"></span>&nbsp;Search</button>
                        </div>
                    </div>
                </div>
            </div>
            <!--- Location Access Table --->
            <div class="card location_table_content">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12" style="overflow-x: auto;">
                            <table id="location_creation_table" class="table custom-table">
                                <thead>
                                    <tr>
                                        <th>S.No.</th>
                                        <th>Staff ID</th>
                                        <th>Staff Name</th>
                                        <th>Designation</th>
                                        <th>Team Name</th>
                                        <th>Department Name</th>
                                        <th>Default Branch</th>
                                        <th>Company Name</th>
                                        <th>Office Type</th>
                                        <th>Assigned Branch</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody> </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
       

<div class="modal fade" id="edit_staff_attendance_location" tabindex="1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg " role="document">
        <div class="modal-content" style="background-color: white">
            <div class="modal-header">
                <h5 class="card-title">Occupation Info</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="close_staff_location_change" tabindex="1">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="container-fluid">
                    <form id="department_form">
                        <div class="row">
                            <input type="hidden" name="occ_id" id='occ_id'>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="staffName"> Staff Name </label>
                                    <input type="text" class="form-control" id="staffName" name="staffName" readonly tabindex="1">
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="designation">Designation</label><span class="text-danger">*</span>
                                    <input type="text" class="form-control" id="designation" name="designation" readonly tabindex="1">
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="team_name">Team Name</label><span class="text-danger">*</span>
                                    <input type="text" class="form-control" id="team_name" name="team_name" readonly tabindex="1">
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="department">Department Name</label><span class="text-danger">*</span>
                                    <input type="text" class="form-control" id="department" name="department" readonly tabindex="1">
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="branch_name">Branch Name</label><span class="text-danger">*</span>
                                    <input type="text" class="form-control" id="branch_name" name="branch_name" readonly tabindex="1">
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="company">Company Name</label><span class="text-danger">*</span>
                                    <input type="text" class="form-control" id="company" name="company" readonly tabindex="1">
                                </div>
                            </div>
                            
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="off_type">Attendance Location </label><span class="text-danger">*</span>
                                    <select class="form-control" id="off_type" name="off_type" tabindex="1">
                                        <option value="">Select Attendance Location</option>
                                        <option value="1">Branch</option>
                                        <option value="2">AnyWhere</option>
                                        <option value="3">Multiple Branch</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12 assigned_branches_div" style="display: none;">
                                <div class="form-group">
                                    <label for="assigned_branches">Assign Branch</label>&nbsp;<span class="text-danger">*</span>
                                    <input type="hidden" id="branch_name2">
                                    <select class="" id="assigned_branches" name="assigned_branches" tabindex='1' multiple>
                                        <option value=''>Select Branch name</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12" style="display: flex; justify-content: center; align-items: center;margin-top:19px">
                                <div class="form-group">
                                    <button type="submit" name="submit_staff_location" id="submit_staff_location" class="btn btn-primary" value="Submit"><span class="icon-check" tabindex="1"></span>&nbsp;Submit</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal" tabindex="1" id="close_staff_location_change">Close</button>
            </div>
        </div>
    </div>
</div>