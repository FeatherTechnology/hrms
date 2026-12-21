<div class="row gutters">

    <style>
   
/* ==========================================================
   CHOICES INPUT
   ========================================================== */

.choices__inner input.choices__input {
    border: none !important;
    outline: none !important;
    background: transparent !important;
    box-shadow: none !important;
    margin-bottom: 0 !important;
}

.choices__inner input.choices__input:focus {
    border: none !important;
    outline: none !important;
    box-shadow: none !important;
}


/* ==========================================================
   MAIN HIERARCHY CHART
   ========================================================== */

.hierarchy-chart {
    width: 100%;
    padding: 20px 10px;
    text-align: center;
    overflow: visible;
    box-sizing: border-box;
}


/* ==========================================================
   NODE WRAPPER
   ========================================================== */

.hierarchy-node-wrapper {
    position: relative;

    display: flex;
    flex-direction: column;
    align-items: center;

    width: 100%;
    min-width: 0;

    margin: 0 auto;
    box-sizing: border-box;
}


/* ==========================================================
   STAFF NODE
   ========================================================== */

.hierarchy-node {
    width: 170px;
    min-width: 150px;
    max-width: 190px;

    padding: 8px 10px;

    background: #fff;
    border: 1px solid #ddd;
    border-radius: 6px;

    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);

    position: relative;
    z-index: 2;

    text-align: center;
    box-sizing: border-box;
}


/* Staff name */

.staff-name {
    font-size: 13px;
    font-weight: 750;
    color: #f26b35;
    overflow-wrap: anywhere;
}


/* Staff count */

.staff-count {
    color: #198754;
    font-weight: 1000;
    margin-left: 3px;
}


/* Designation */

.designation {
    margin-top: 3px;
    font-size: 11px;
    font-weight: 750;
    color: #374151;
}


/* Branch / Department / Team */

.staff-info {
    margin-top: 4px;
    font-size: 10px;
    color: #666;
    line-height: 1.3;
}


/* ==========================================================
   CHILDREN CONTAINER
   ========================================================== */

.hierarchy-children {

    display: flex;
    flex-direction: row;
    flex-wrap: wrap;

    justify-content: center;
    align-items: flex-start;
    align-content: flex-start;

    gap: 20px;

    position: relative;

    width: 100%;
    max-width: 100%;

    margin: 30px auto 0;

    box-sizing: border-box;
}


/* ==========================================================
   FIRST LEVEL REPORTING PERSONS
   Each manager gets an independent column.
   Automatically adjusts for 2, 3, 4 or more managers.
   ========================================================== */

#hierarchyChart > .hierarchy-node-wrapper >
.hierarchy-children {

    display: flex;
    flex-direction: row;
    flex-wrap: wrap;

    justify-content: center;
    align-items: flex-start;

    gap: 20px;

    width: 100%;
}


/* Individual manager column */

#hierarchyChart > .hierarchy-node-wrapper >
.hierarchy-children > .hierarchy-child {

    flex: 1 1 300px;

    width: auto;
    min-width: 0;

    max-width: 100%;

    padding-top: 0;

}


/* ==========================================================
   EMPLOYEES UNDER EACH REPORTING PERSON
   ========================================================== */

.hierarchy-child > .hierarchy-node-wrapper >
.hierarchy-children {

    display: grid;

    grid-template-columns: repeat(2, minmax(0, 1fr));

    gap: 8px;

    width: 100%;

    margin-top: 20px;

    align-items: start;
}


/* Individual staff card wrapper */

.hierarchy-child > .hierarchy-node-wrapper >
.hierarchy-children > .hierarchy-child {

    width: 100%;
    min-width: 0;

    padding: 0;

}


/* Employee card */

.hierarchy-child > .hierarchy-node-wrapper >
.hierarchy-children > .hierarchy-child >
.hierarchy-node-wrapper > .hierarchy-node {

    width: 100%;
    min-width: 0;
    max-width: none;

    padding: 6px 4px;

}


/* ==========================================================
   CONNECTOR LINES
   ========================================================== */

.hierarchy-children::before,
.hierarchy-child::before,
.hierarchy-child::after {

    display: none !important;

}


/* ==========================================================
   MODAL
   ========================================================== */

.hierarchy-modal-dialog {

    max-width: 98%;
    width: 98%;

    height: auto;

    margin: 2vh auto;

}

.hierarchy-modal-dialog .modal-content {

    height: auto;

}

.hierarchy-modal-dialog .modal-body {

    overflow: visible;
    padding: 15px;

}

#hierarchyChart {

    width: 100%;
    overflow: visible;
    text-align: center;

}


/* ==========================================================
   RESPONSIVE
   ========================================================== */

@media (max-width: 768px) {

    #hierarchyChart > .hierarchy-node-wrapper >
    .hierarchy-children {

        flex-direction: column;
        align-items: center;

    }

    #hierarchyChart > .hierarchy-node-wrapper >
    .hierarchy-children > .hierarchy-child {

        flex: 1 1 100%;
        width: 100%;

    }

    .hierarchy-child > .hierarchy-node-wrapper >
    .hierarchy-children {

        grid-template-columns: repeat(2, minmax(0, 1fr));

    }

    .hierarchy-modal-dialog {

        width: 100%;
        max-width: 100%;
        margin: 0;

    }

}

/* ==========================================
   REPORTING HIERARCHY CONNECTOR LINES
   ========================================== */

/* Parent to child connection */
.hierarchy-children {
    position: relative;
    margin-top: 30px;
    padding-top: 20px;
}

/* Vertical line from reporting person */
.hierarchy-children::before {
    content: "";
    position: absolute;
    top: -30px;
    left: 50%;
    width: 1px;
    height: 30px;
    background: #999;
    display: block !important;
}

/* Horizontal line connecting reporting persons */
.hierarchy-children::after {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 1px;
    background: #999;
    display: block !important;
}

/* Individual reporting person connector */
.hierarchy-child {
    position: relative;
    padding-top: 20px;
}

/* Vertical line above each reporting person */
.hierarchy-child::before {
    content: "";
    position: absolute;
    top: 0;
    left: 50%;
    width: 1px;
    height: 20px;
    background: #999;
    display: block !important;
}

/* Remove individual horizontal connectors */
.hierarchy-child::after {
    display: none !important;
}

/* Only one child: no horizontal line needed */
.hierarchy-children:has(> .hierarchy-child:only-child)::after {
    display: none !important;
}

    </style>

    <div class="col-12">

        <!--- Reporting Person Mapping List Start --->
        <div class="text-right addReportingPersonbtn">
            <button type="button" class="btn btn-primary addReportingPersonbtn" id="add_reporting_person"><span class="fa fa-plus"></span>&nbsp; Add Reporting Person</button>
        </div>
        <br>

        <div class="card reporting_person_table_content">
            <div class="card-body">
                <div class="col-12" style="overflow-x: auto;">
                    <table id="reporting_person_mapping_table" class="table custom-table dtable">
                        <thead>
                            <tr>
                                <th>S.NO</th>
                                <th>Company Name</th>
                                <th>User Type</th>
                                <th>Reporting Person</th>
                                <th>Designation</th>
                                <th>Reporting Staff</th>
                                <th>Hierarchy</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!--- Reporting Person Mapping List End --->

        <!--- Reporting Person Mapping --->

        <div id="reporting_person_content" style="display:none;">
            <div class="text-right backBtn">
                <button type="button" class="btn btn-primary backBtn" id="back_btn"><span class="icon-arrow-left"></span>&nbsp; Back </button>
            </div>
            <br>
            <form id="reporting_person_mapping" name="reporting_person_mapping" action="" method="post" enctype="multipart/form-data">
                <input type="hidden" id="reporting_person_id" value="">
                <div class="row gutters">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="card-title">General Info</div>
                            </div>
                            <div class="card-body">
                                <div class="row">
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
                                            <label for="user_type">User Type</label><span class="text-danger">*</span>
                                            <select class="form-control" id="user_type" name="user_type" tabindex="2">
                                                <option value="">Select User Type</option>
                                                <option value="1">Director</option>
                                                <option value="2">Staff</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12" id="director_div" style="display:none;">
                                        <div class="form-group">
                                            <label for="director_name">Director Name</label><span class="text-danger">*</span>
                                            <select class="form-control" id="director_name" name="director_name" tabindex="3">
                                                <option value="">Select Director Name</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12 staff_div">
                                        <div class="form-group">
                                            <label for="designation">Designation</label><span class="text-danger">*</span>
                                            <select class="form-control" id="designation" name="designation" tabindex="4">
                                                <option value="">Select Designation</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12 staff_div">
                                        <div class="form-group">
                                            <label for="reporting_person">Reporting Person</label><span class="text-danger">*</span>
                                            <select class="form-control" id="reporting_person" name="reporting_person" tabindex="5">
                                                <option value="">Select Reporting Person</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                                        <div class="form-group">
                                            <label for="reporting_staff">Reporting Staff</label><span class="text-danger">*</span>
                                            <input type="hidden" id="reporting_staff2">
                                            <select class="form-control" id="reporting_staff" name="reporting_staff[]" tabindex="6" multiple></select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-12 ">
                        <div class="text-right">
                            <button type="submit" name="submit_reporting_person_mapping" id="submit_reporting_person_mapping" class="btn btn-primary" value="Submit" tabindex="7"><span class="icon-check"></span>&nbsp;Submit</button>
                        </div>
                    </div>

                </div>
            </form>
        </div>
        <!----------------------------- CARD END  director CREATION FORM------------------------------>
    </div>
</div>

<div class="modal fade"
    id="hierarchyModal"
    tabindex="-1"
    role="dialog"
    aria-labelledby="hierarchyModalTitle"
    aria-hidden="true">

    <div class="modal-dialog hierarchy-modal-dialog" role="document">
        <div class="modal-content" style="background-color: white">
            <div class="modal-header">
                <h5 class="modal-title" id="hierarchyModalTitle">
                    Reporting Hierarchy
                </h5>
                <button type="button"
                    class="close"
                    data-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div id="hierarchyChart" class="hierarchy-chart"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button"
                    class="btn btn-secondary"
                    data-dismiss="modal">

                    Close
                </button>
            </div>
        </div>
    </div>
</div>