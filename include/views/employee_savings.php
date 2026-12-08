<div class="row gutters">
    <div class="col-12">
        <div class="col-12 text-right">
            <button class="btn btn-primary radio-card" id="add_savings"><span class="icon-add"></span> Add Savings</button>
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
                            <select class="form-control" id="branch_search" name="branch_search" tabindex="2">
                                <option value="">Select Branch Name</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col-12">
                        <div class="form-group">
                            <label for="department_search">Department</label><span class="text-danger">*</span>
                            <select class="form-control" id="department_search" name="department_search" tabindex="3">
                                <option value="">Select Department</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col-12">
                        <button type="button" class="btn btn-primary" id="view_staff" style="margin-top:20px;" tabindex="4">Search</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="card staff_savings_list_content">
            <div class="card-header">
                <div class="card-title">Staff Savings List</div>
            </div>
            <div class="card-body" style="overflow-x: auto;">
                <table id="staff_savings_list" class="table custom-table">
                    <thead>
                        <tr>
                            <th>S.NO</th>
                            <th>Company</th>
                            <th>Branch</th>
                            <th>Department</th>
                            <th>Team</th>
                            <th>Designation</th>
                            <th>Staff Name</th>
                            <th>Savings Start Date</th>
                            <th>Savings Amount</th>
                            <th>Principal Amount</th>
                            <th>Intrest Amount</th>
                            <th>Savings Chart</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>


        <div id="add_staff_savings_content" style="display:none">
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
                                    <div class="col-sm-4 col-md-4 col-lg-4">
                                        <div class="form-group">
                                            <label for="savings_amount">Savings Amount</label><span class="text-danger">*</span>
                                            <input type="text" class="form-control" id="savings_amount" name="savings_amount" tabindex="5">
                                        </div>
                                    </div>
                                    <div class="col-sm-4 col-md-4 col-lg-4">
                                        <div class="form-group">
                                            <label for="int_rate_per_annam">Interest Rate (Per Annam)</label><span class="text-danger">*</span>
                                            <input type="text" class="form-control"  id="int_rate_per_annam"  name="int_rate_per_annam"  tabindex="6"
                                                oninput="calculateMonthlyInterest(this.value)">
                                        </div>
                                    </div>

                                    <div class="col-sm-4 col-md-4 col-lg-4">
                                        <div class="form-group">
                                            <label for="int_rate_per_month">Interest Rate (Per Month)</label><span class="text-danger">*</span>
                                            <input type="text" class="form-control"  id="int_rate_per_month"  name="int_rate_per_month"  tabindex="7"  readonly>
                                        </div>
                                    </div>

                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="effective_month">Effective From</label><span class="text-danger">*</span>
                                            <input type="month" class="form-control" id="effective_month" name="effective_month" tabindex="8" min="<?php echo date('Y-m', strtotime('+1 month')); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-12 ">
                                        <div class="text-right">
                                            <button type="submit" name="submit_employee_savings" id="submit_employee_savings" class="btn btn-primary" value="Submit"><span class="icon-check" tabindex="9"></span>&nbsp;Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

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
                                            <label for="edit_company_name">Company Name</label><span class="text-danger">*</span>
                                            <input type="text" class="form-control" id="edit_company_name" name="edit_company_name" readonly>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="edit_branch_name">Branch Name</label><span class="text-danger">*</span>
                                            <input type="text" class="form-control" id="edit_branch_name" name="edit_branch_name" readonly>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="edit_department_name">Department Name</label><span class="text-danger">*</span>
                                            <input type="text" class="form-control" id="edit_department_name" name="edit_department_name" readonly>
                                        </div>
                                    </div>

                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="edit_staff_name">Staff Name</label><span class="text-danger">*</span>
                                            <input type="text" class="form-control" id="edit_staff_name" name="edit_staff_name" readonly>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 col-md-4 col-lg-4">
                                        <div class="form-group">
                                            <label for="edit_savings_amount">Savings Amount</label>
                                            <input type="text" class="form-control" id="edit_savings_amount" name="edit_savings_amount" readonly>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 col-md-4 col-lg-4">
                                        <div class="form-group">
                                            <label for="edit_int_rate_per_annam">Intrest Rate (Per Annam)</label>
                                            <input type="text" class="form-control" id="edit_int_rate_per_annam" name="edit_int_rate_per_annam" readonly>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 col-md-4 col-lg-4">
                                        <div class="form-group">
                                            <label for="edit_int_rate_per_month">Intrest Rate (Per Month)</label>
                                            <input type="text" class="form-control" id="edit_int_rate_per_month" name="edit_int_rate_per_month" readonly readonly>
                                        </div>
                                    </div>

                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="edit_effective_month">Effective From</label><span class="text-danger">*</span>
                                            <input type="month" class="form-control" id="edit_effective_month" name="edit_effective_month" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card effetive_month_content">
                    <div class="card-header" style="display: flex;justify-content:space-between;align-items:center">
                        <div class="card-title">Effective Month List</div>
                        <div>
                            <button type="button"  class="btn btn-primary modalBtnCss"  id="add_effective_month_btn"  data-toggle="modal"  data-target="#add_model_effective_month" onclick="getEffectiveMonthList('#model_effective_month_list')"> <span class="icon-add"></span> </button>
                        </div>
                    </div>
                    <div class="card-body" style="overflow-x: auto;">
                        <table id="effective_month_list" class="table custom-table">
                            <thead>
                                <tr>
                                    <th>S.NO</th>
                                    <th>Savings Amount</th>
                                    <th>Effective Month</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="add_model_effective_month" tabindex="1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg " role="document">
        <div class="modal-content" style="background-color: white">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Add Effective Month</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="getEffectiveMonthList('#effective_month_list');" tabindex="1">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="container-fluid">
                    <form id="department_form">
                        <div class="row">
                            <input type="hidden" name="model_effective_month_id" id='model_effective_month_id'>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="model_savings_amount">Savings Amount</label><span class="text-danger">*</span>
                                    <input class="form-control" name="model_savings_amount" id="model_savings_amount" tabindex="1" >
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                <div class="form-group">
                                    <label for="model_effective_month">Effective From</label><span class="text-danger">*</span>
                                    <input type="month" class="form-control" id="model_effective_month" name="model_effective_month" tabindex="1" min="<?php echo date('Y-m', strtotime('+1 month')); ?>">
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12" style="display: flex; justify-content: center; align-items: center;margin-top:19px">
                                <div class="form-group">
                                    <button type="submit" name="submit_employee_model_savings" id="submit_employee_model_savings" class="btn btn-primary" value="Submit"><span class="icon-check" tabindex="1"></span>&nbsp;Submit</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="row">
                    <div class="col-12 overflow-x-cls" style="margin-top:50px">
                        <table id="model_effective_month_list" class="table custom-table">
                            <thead>
                                <tr>
                                    <th width="10">S.No.</th>
                                    <th>Savings Amount</th>
                                    <th>Effective Month</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody> </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal" tabindex="1" onclick="getEffectiveMonthList('#effective_month_list')">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="savings_chart" tabindex="1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg " role="document">
        <div class="modal-content" style="background-color: white">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Savings Chart - <span id="savings_staff_name"></span> (<span id="savings_start_date"></span>)</h5>
                
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"  tabindex="1">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                
                <div class="row">
                    <div style="display:flex; justify-content:flex-end; width:100%; margin:15px;">
                        <button type="button" class="btn btn-primary btn-sm" id="print_savings_chart">
                            <i class="fa fa-print"></i> Print
                        </button>
                    </div>
                    <div class="col-12 overflow-x-cls" style="margin-top:10px">
                        <table id="savings_chary" class="table custom-table">
                            <thead>
                                <tr>
                                    <th width="10">S.No.</th>
                                    <th>Effective Month</th>
                                    <th>Savings Amount</th>
                                    <th>Principal Amount</th>
                                    <th>Intrest Amount</th>
                                    <th>Total Amount</th>
                                    <th>Withdrawal Amount</th>
                                    <th>Balance Amount</th> 
                                </tr>
                            </thead>
                            <tbody> </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal" tabindex="1" >Close</button>
            </div>
        </div>
    </div>
</div>