<div class="row gutters">
    <script type="text/javascript" src="https://unpkg.com/vis-timeline@latest/standalone/umd/vis-timeline-graph2d.min.js"></script>
    <link href="https://unpkg.com/vis-timeline@latest/styles/vis-timeline-graph2d.min.css" rel="stylesheet" type="text/css" />
    <style>
        /* This creates the dark vertical border next to the names */
        .vis-panel.vis-left {
            border-right: 2px solid #000000 !important;
        }

        /* This creates the dark horizontal border above the times */
        .vis-panel.vis-bottom {
            border-top: 2px solid #000000 !important;
        }

        /* Style the inner grid lines like an Excel sheet */
        .vis-time-axis .vis-grid.vis-minor {
            border-left: 1px solid #e5e5e5;
        }

        /* Remove vertical grid lines from the timeline background */
        .vis-time-axis .vis-grid.vis-minor,
        .vis-time-axis .vis-grid.vis-major {
            border-left: none !important;
            border-right: none !important;
        }

        /* Ensure horizontal lines between groups remain visible */
        .vis-itemset .vis-background .vis-group {
            border-bottom: 1px solid #e5e5e5;
            /* You can adjust the color/thickness */
        }

        /* Add space above and below the time labels */
        .vis-time-axis .vis-text {
            padding-top: 20px !important;
        }

        /* Center the staff names vertically and horizontally */
        .vis-labelset .vis-label {
            display: flex !important;
            align-items: center !important;
            /* Centers vertically */
            justify-content: center !important;
            /* Centers horizontally */
        }

        /* Remove default padding so the text doesn't look slightly off-center */
        .vis-labelset .vis-label .vis-inner {
            padding: 10px !important;
            text-align: center !important;
        }

        /* Decrease chart width and center it horizontally */
        #timeline_chart {
            width: 80% !important;
            /* Adjust this number (e.g., 70%, 900px) */
            margin: 0 auto !important;
            /* This is the magic rule that centers it */
        }

        .attendance-chart-modal {
            width: 75%;
            max-width: 1500px;
        }

        .attendance-chart-modal {
            max-width: 1000px;
            width: 95%;
        }

        .attendance-chart-header {
            background: linear-gradient(135deg, #1d5c99, #2878c7);
            color: #fff;
        }

        .attendance-chart-header .close {
            color: #fff;
            opacity: 1;
        }

        .attendance-chart-month {
            text-align: center;
            font-size: 17px;
            font-weight: 600;
            color: #245b91;
            margin-bottom: 20px;
        }

        .attendance-summary-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 25px;
        }

        .attendance-summary-card {
            padding: 15px 18px;
            border-radius: 10px;
            border: 1px solid #dee5ed;
            background: #f8fafc;
        }

        .attendance-summary-card .summary-label {
            font-size: 14px;
            font-weight: 600;
            color: #586779;
        }

        .attendance-summary-card .summary-value {
            font-size: 26px;
            font-weight: 700;
            margin-top: 5px;
            color: #26384a;
        }

        .attendance-summary-card .summary-percentage {
            font-size: 13px;
            margin-top: 3px;
            color: #667788;
        }

        .attendance-summary-card.calendar {
            background: #eaf3ff;
            border-color: #b8d5f7;
        }

        .attendance-summary-card.present {
            background: #e8f8ee;
            border-color: #b4e5c6;
        }

        .attendance-summary-card.weekoff {
            background: #f1ebff;
            border-color: #d4c1f7;
        }

        .attendance-summary-card.holiday {
            background: #fff3e6;
            border-color: #ffd2a6;
        }

        .attendance-summary-card.lop {
            background: #ffecef;
            border-color: #f5c0cc;
        }

        .attendance-summary-card.payable {
            background: #e5f7f3;
            border-color: #a9e2d5;
        }

        .attendance-summary-card.paidleave {
            background: #e5f5f8;
            border-color: #b5e0e8;
        }

        .attendance-chart-container {
            padding: 20px;
            border: 1px solid #e1e7ef;
            border-radius: 12px;
            background: #fff;
        }

        .attendance-chart-title {
            font-weight: 700;
            color: #2d4968;
            margin-bottom: 20px;
        }

        .attendance-chart-graph {
            position: relative;
            height: 320px;
        }

        #custom_chart_legend {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 15px;
            font-size: 13px;
        }

        @media(max-width: 768px) {
            .attendance-summary-cards {
                grid-template-columns: repeat(2, 1fr);
            }

            .attendance-chart-graph {
                height: 300px;
            }

            .attendance-chart-modal {
                width: 100%;
                margin: 10px;
            }
        }
    </style>
    <div class="col-12">
        <div class="regularization_list">
            <div class="toggle-container col-12" style="display: flex;justify-content:right;align-items:center">
                <button class="btn btn-primary add_reg"><span class="icon-add"></span> Apply</button>
            </div> <br> <br>
            <div class="radio-container" style="margin-top:20px;">
                <div class="selector">
                    <div class="selector-item" id="request_div">
                        <input type="radio" id="pending" name="regularization_type" class="selector-item_radio" value="Request">
                        <label for="pending" class="selector-item_label">My Requests</label>
                    </div>
                    <div class="selector-item" id="approval_div">
                        <input type="radio" id="approved" name="regularization_type" class="selector-item_radio" value="Approval">
                        <label for="approved" class="selector-item_label">My Approvals</label>
                    </div>
                </div>
            </div>
            <br> <br>

            <div class="card">
                <div class="card-body">
                    <div id="regularization_table_div" class="table-divs">
                        <table id="regularization_table" class="table custom-table">
                            <thead>
                                <th>S.No</th>
                                <th>Staff ID</th>
                                <th>Staff Name</th>
                                <th>Company</th>
                                <th>Branch</th>
                                <th>Department</th>
                                <th>Team</th>
                                <th>Designation</th>
                                <th>Request Date</th>
                                <th>Request Type</th>
                                <th>Leave Period</th>
                                <th>From Date</th>
                                <th>To Date</th>
                                <th>No. of Days/Hrs</th>
                                <th>Status</th>
                                <th>Remarks</th>
                                <th>Action</th>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- request div start-->
        <div class="staff_info_div" style="display: none;">
            <div class="toggle-container col-12" style="display: flex;justify-content:right;align-items:center;margin:10px">
                <button type="button" class="btn btn-primary" id="back_btn" style="display: none;"><span class="icon-arrow-left"></span>&nbsp; Back </button>
            </div>
            <div class="card">

                <div class="card-header">
                    <h5 class="card-title">Staff Info</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Fields -->
                        <input type="hidden" name="stf_prf_id" id="stf_prf_id" value="" />
                        <input type="hidden" name="cmpy_id" id="cmpy_id" value="" />
                        <input type="hidden" name="branch_id" id="branch_id" value="" />
                        <input type="hidden" name="dep_id" id="dep_id" value="" />
                        <input type="hidden" name="des_id" id="des_id" value="" />
                        <input type="hidden" name="team_id" id="team_id" value="" />
                        <input type="hidden" name="hidden_id" id="hidden_id" value="" />
                        <input type="hidden" name="staff_type" id="staff_type" value="" />
                        <input type="hidden" name="permission_type" id="permission_type" value="" />

                        <div class="col-md-4 col-sm-6">
                            <div class="form-group">
                                <label for="staff_id">Staff ID</label>
                                <input type="text" class="form-control" id="staff_id" name="staff_id" placeholder="Company Name" tabindex="1" readonly>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <div class="form-group">
                                <label for="staff_name">Staff Name</label>
                                <input type="text" class="form-control" id="staff_name" name="staff_name" placeholder="Staff Name" tabindex="2" readonly>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <div class="form-group">
                                <label for="cmpy_name">Company Name</label>

                                <input type="text" class="form-control" id="cmpy_name" name="cmpy_name" placeholder="Company Name" tabindex="3" readonly>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <div class="form-group">
                                <label for="branch_name">Branch Name</label>

                                <input type="text" class="form-control" id="branch_name" name="branch_name" placeholder="Branch_name" tabindex="4" readonly>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <div class="form-group">
                                <label for="department">Department</label>
                                <input type="text" class="form-control" id="department" name="department" placeholder="Department" tabindex="5" readonly>

                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <div class="form-group">
                                <label for="designation">Designation</label>
                                <input type="text" class="form-control" id="designation" name="designation" placeholder="Designation" tabindex="6" readonly>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <div class="form-group">
                                <label for="team">Team</label>
                                <input type="text" class="form-control" id="team" name="team" placeholder="Team" tabindex="7" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="card req_div">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Request Details</h5>
                    <div class="d-flex">
                        <button type="button"
                            class="btn btn-sm btn-info attendance_chart mr-2 me-2"
                            id="approval_attendance_chart"
                            style="display: none;">
                            Attendance Chart
                        </button>
                        <button type="button"
                            class="btn btn-sm btn-info att_details_chart"
                            id="approval_attendance_details"
                            style="display: none;">
                            Attendance Details
                        </button>
                    </div>
                </div>

                <div class="card-body">
                    <form id="request_form">
                        <div class="row">
                            <input type="hidden" name="leave_type_id" id="leave_type_id" value="" />
                            <input type="hidden" name="total_min" id="total_min" value="" />
                            <input type="hidden" name="ot_pay" id="ot_pay" value="" />


                            <!-- Fields -->
                            <div class="col-md-4 col-sm-6">
                                <div class="form-group">
                                    <label for="req_type">Request Type</label><span class="text-danger">*</span>
                                    <select class="form-control" id="req_type" name="req_type" tabindex="8">
                                        <option value="">Select Request Type</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12 ot_pay_div" style="display: none;">
                                <div class="form-group">
                                    <label for="ot_payment">OT Payment</label><span class="text-danger">*</span>
                                    <select class="form-control" id="ot_payment" name="ot_payment" tabindex="8" disabled>
                                        <option value="">Select OT Payment</option>
                                        <option value="1">CTC Based</option>
                                        <option value="2">Fixed Amount</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 ot_req" style="display: none;">
                                <div class="form-group">
                                    <label for="current_month_ot_count">Current Month OT Count</label><span class="text-danger">*</span>
                                    <input type="text" class="form-control" id="current_month_ot_count" name="current_month_ot_count" tabindex="10" readonly>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 shift_time" style="display: none;">
                                <div class="form-group">
                                    <label for="shift_start">Shift Start</label><span class="text-danger">*</span>
                                    <input type="text" class="form-control" id="shift_start" name="shift_start" readonly>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 shift_time" style="display: none;">
                                <div class="form-group">
                                    <label for="shift_end">Shift End</label><span class="text-danger">*</span>
                                    <input type="text" class="form-control" id="shift_end" name="shift_end" readonly>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 leveType" style="display: none;">
                                <div class="form-group">
                                    <label for="leave_type">Leave Type</label><span class="text-danger">*</span>
                                    <select class="form-control" id="leave_type" name="leave_type" tabindex="9">
                                        <option value="">Select Leve Type</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 bal_req" style="display: none;">
                                <div class="form-group">
                                    <label for="ave_balance">Available Balance </label><span class="text-danger">*</span>
                                    <input type="text" class="form-control" id="ave_balance" name="ave_balance" placeholder="Available Balance" tabindex="10" readonly>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 Lev_per" style="display: none;">
                                <div class="form-group">
                                    <label for="leave_period">Leave Period</label><span class="text-danger">*</span>
                                    <select class="form-control" id="leave_period" name="leave_period" tabindex="9">
                                        <option value="">Select Leve Period</option>
                                        <option value="1">First Half</option>
                                        <option value="2">Second Half</option>
                                        <option value="3">Full Day</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="form-group">
                                    <label for="from_date">From Date</label><span class="text-danger">*</span>
                                    <input type="datetime-local" class="form-control" id="from_date" name="from_date" placeholder="Enter From Date" tabindex="12">
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="form-group">
                                    <label for="to_date">To Date</label><span class="text-danger">*</span>
                                    <input type="datetime-local" class="form-control" id="to_date" name="to_date" placeholder="Enter To Date" tabindex="13">
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12 leave_day_div" style="display: none;">
                                <div class="form-group">
                                    <label for="leave_days">Days</label>
                                    <input type="text" class="form-control" id="leave_days" name="leave_days" readonly>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="form-group">
                                    <label for="total_days">Total Days/Hrs</label><span class="text-danger">*</span>
                                    <div id="total_days" class="form-control" style="height: 35px;background-color: #d3d2d2;"></div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 leave_count_div" style="display: none;">
                                <div class="form-group">
                                    <label for="cur_month_lop_count">Current Month LOP Count</label><span class="text-danger">*</span>
                                    <input type="text" class="form-control" id="cur_month_lop_count" name="cur_month_lop_count" tabindex="10" readonly>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 bal_req" style="display: none;">
                                <div class="form-group">
                                    <label for="balance_req">Remaining Balance</label><span class="text-danger">*</span>
                                    <input type="text" class="form-control" id="balance_req" name="balance_req" placeholder="Balance Request" tabindex="10" readonly>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="form-group">
                                    <label for="req_date">Request Date</label><span class="text-danger">*</span>
                                    <input type="text" class="form-control" id="req_date" name="req_date" placeholder="Request Date" tabindex="11" readonly>
                                </div>
                            </div>

                            <div class="col-md-4 col-sm-6">
                                <div class="form-group">
                                    <label for="purpose">Purpose</label><span class="text-danger">*</span>
                                    <textarea type="textarea" class="form-control" id="purpose" name="purpose" placeholder="Enter Purpose" tabindex="15"></textarea>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12 doc_upload_div" style="display: none;">
                                <div class="form-group">
                                    <label for="upload">Upload</label>
                                    <input type="file" class="form-control" id="upload" name="upload" tabindex="1">
                                    <input type="hidden" id="doc_upload">
                                    <div id="uploaded_document_link" class="mt-2"></div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- request div end -->

            <!-- approval div -->
            <div class="approval_div" style="display: none;">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Approval</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Fields -->
                            <div class="col-md-4 col-sm-6">
                                <div class="form-group">
                                    <label for="approval_type">Approval</label><span class="text-danger">*</span>
                                    <select class="form-control" id="approval_type" name="approval_type" tabindex="16">
                                        <option value="0">Select Approval Type</option>
                                        <option value="1" id="approval_with_benefits">Approved With Benefits</option>
                                        <option value="3" id="approval_without_benefits">Approved Without Benefits</option>
                                        <option value="2">Cancel</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="form-group">
                                    <label for="remarks">Remarks</label><span class="text-danger">*</span>
                                    <textarea type="textarea" class="form-control" id="remarks" name="remarks" placeholder="Enter Remarks" tabindex="20"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- approval div end -->
            <div class="col-md-12 ">
                <div class="text-right">
                    <button type="submit" name="submit_regularization" id="submit_regularization" class="btn btn-primary" value="Submit" tabindex="21">Submit</button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal for Personal Info   -->
<div class="modal fade" id="remarksModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document" style="height: 90vh;width:300vh;">
        <div class="modal-content" style="background-color: white">
            <div class="modal-header">
                <!-- <h5 id="remarksTitle"> Remarks Status</h5> -->

                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="container-fluid row" id="remarksDiv" style="display: flex;justify-content:center;align-items:center">
                    <div class="col-12">
                        <div class="form-group">
                            <h5><b>Remarks</b></h5>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group" style="display: flex;justify-content:center;align-items:center">
                            <textarea class="form-control" name="sts_remarks" id="sts_remarks" placeholder="Remarks" readonly></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal" tabindex="1">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="attendanceChartModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered attendance-chart-modal">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Attendance Chart</h5>

                <button type="button"
                    class="close"
                    onclick="$('#attendanceChartModal').modal('hide');">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div id="custom_chart_legend" style="display: flex; justify-content: center; gap: 25px; margin-top: 20px; flex-wrap: wrap; font-size: 14px; 
                font-weight: 500; margin-bottom: 30px;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div style="width: 20px; height: 20px; background-color: #4CAF50; border-radius: 3px;"></div>
                        <span>Working Hours</span>
                    </div>

                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div style="width: 20px; height: 20px; background-color: #2196F3; border-radius: 3px;"></div>
                        <span>OT Hours</span>
                    </div>

                    <!-- Advance Attendance -->
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div style="width: 20px; height: 20px; background-color: #b1570a; border-radius: 3px;"></div>
                        <span>Advance Attendance / Late Exit</span>
                    </div>

                    <!-- Later Entry -->
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div style="width: 20px; height: 20px; background-color: #ff7034; border-radius: 3px;"></div>
                        <span>Later Entry </span>
                    </div>

                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div style="width: 20px; height: 20px; background-color: #FF9800; border-radius: 3px;"></div>
                        <span>Permission Hours</span>
                    </div>

                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div style="width: 20px; height: 20px; background-color: #9C27B0; border-radius: 3px;"></div>
                        <span>Grace Time</span>
                    </div>

                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div style="width: 20px; height: 20px; background-color: #686868; border-radius: 3px;"></div>
                        <span>Paid Leave</span>
                    </div>

                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div style="width: 20px; height: 20px; background-color: #9E9E9E; border-radius: 3px;"></div>
                        <span>Week Off</span>
                    </div>

                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div style="width: 20px; height: 20px; background-color: #ff0000; border-radius: 3px;"></div>
                        <span>LOP</span>
                    </div>
                </div>
                <div id="timeline_chart"></div>
            </div>

            <div class="modal-footer">
                <button type="button"
                    class="btn btn-secondary"
                    onclick="$('#attendanceChartModal').modal('hide');">
                    Close
                </button>
            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="attDetailsChartModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered attendance-chart-modal">
        <div class="modal-content">
            <div class="modal-header attendance-chart-header">
                <h5 class="modal-title"><i class="fa fa-chart-bar"></i> Attendance & Payable Days</h5>
                <button type="button" class="close text-white" onclick="$('#attDetailsChartModal').modal('hide');">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="attendance-chart-month" id="attendance_chart_month"></div>
                <div class="attendance-summary-cards">
                    <div class="attendance-summary-card calendar">
                        <div class="summary-label">Calendar Days</div>
                        <div class="summary-value" id="chart_calendar_days">0</div>
                        <div class="summary-percentage">100%</div>
                    </div>
                    <div class="attendance-summary-card present">
                        <div class="summary-label">Present</div>
                        <div class="summary-value" id="chart_present_days">0</div>
                        <div class="summary-percentage" id="chart_present_percent">0%</div>
                    </div>
                    <div class="attendance-summary-card weekoff">
                        <div class="summary-label">Week Off</div>
                        <div class="summary-value" id="chart_weekoff_days">0</div>
                        <div class="summary-percentage" id="chart_weekoff_percent">0%</div>
                    </div>
                    <div class="attendance-summary-card holiday">
                        <div class="summary-label">Holiday</div>
                        <div class="summary-value" id="chart_holiday_days">0</div>
                        <div class="summary-percentage" id="chart_holiday_percent">0%</div>
                    </div>
                    <div class="attendance-summary-card paidleave">
                        <div class="summary-label">Paid Leave</div>
                        <div class="summary-value" id="chart_paid_leave_days">0</div>
                        <div class="summary-percentage" id="chart_paid_leave_percent">0%</div>
                    </div>
                    <div class="attendance-summary-card lop">
                        <div class="summary-label">LOP</div>
                        <div class="summary-value" id="chart_lop_days">0</div>
                        <div class="summary-percentage" id="chart_lop_percent">0%</div>
                    </div>
                    <div class="attendance-summary-card payable">
                        <div class="summary-label">Payable Days</div>
                        <div class="summary-value" id="chart_payable_days">0</div>
                        <div class="summary-percentage" id="chart_payable_percent">0%</div>
                    </div>
                </div>
                <div class="attendance-chart-container">
                    <h6 class="attendance-chart-title">Days Distribution</h6>
                    <div id="custom_chart_legend"></div>
                    <div class="attendance-chart-graph">
                        <canvas id="att_details_chart"></canvas>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="$('#attDetailsChartModal').modal('hide');">Close</button>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>