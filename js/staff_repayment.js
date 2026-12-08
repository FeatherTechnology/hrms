const BranchChoices = new Choices('#group_branch_name', {
    removeItemButton: true,
    noChoicesText: 'No branches available',
    allowHTML: true,
    placeholder: true,
    placeholderValue: 'Select Branch Name',
    shouldSort: false
});

const DepartmentChoices = new Choices('#group_department_name', {
    removeItemButton: true,
    noChoicesText: 'No departments available',
    allowHTML: true,
    placeholder: true,
    placeholderValue: 'Select Department',
    shouldSort: false
});

const PolicyHolder = new Choices('#indi_policy_holder', {
    removeItemButton: true,
    noChoicesText: 'No policy holders available',
    allowHTML: true,
    placeholder: true,
    placeholderValue: 'Select Policy Holder',
    shouldSort: false
});

$(document).ready(function () {


    $(document).on('click', '#view_staff', function () {

        let company_id = $('#company_search').val();
        let branch_id = $('#branch_search').val();
        let department_id = $('#department_search').val();
        let staff_id = $('#staff_search').val();
        let repayment_type = $('#repayment_search').val();

        if (!repayment_type) {
            swalError("Warning", "Please Select Repayment Type!");
            return;
        }

        if (!staff_id) {
            swalError("Warning", "Please Select Staff!");
            return;
        }

        if (!company_id && !branch_id && !department_id) {
            swalError("Warning", "Please Select at least one filter!");
            return;
        }

        // Hide all repayment tables and their DataTable wrappers
        $('.repayment_table').each(function () {
            $(this).hide();
            $(this).closest('.dataTables_wrapper').hide();
        });

        $('.staff_table_content').show();

        switch (repayment_type) {

            case '1':
                $('#staff_loan_table').show();
                getStaffLoanList(company_id, branch_id, department_id, staff_id);
                break;

            case '2':
                $('#staff_saving_table').show();
                getStaffSavingList(staff_id);
                break;

            case '3':
                $('#group_insurance_table').show();
                getGroupInsuranceList(staff_id);
                break;

            case '4':
                $('#individual_insurance_table').show();
                getIndividualInsuranceList(staff_id);
                break;

            case '5':
                $('#staff_penalty_table').show();
                getStaffPenaltyList(staff_id);
                break;

            default:
                swalError("Warning", "Invalid Repayment Type!");
                break;
        }
    });


    $("#company_search").on("change", function () {
        let company_id = $(this).val();
        if (company_id) {
            getBranchList(company_id, "#branch_search");
            getDepartmentList(company_id, "#department_search", "");
        } else {
            $("#branch_search")
                .empty()
                .append('<option value="">Select Branch Name</option>');
            $("#department_search")
                .empty()
                .append('<option value="">Select Department</option>');
        }
        let branch_id = $("#branch_search").val();
        let dept_id = $("#department_search").val();
        getStaffList(company_id, branch_id, dept_id, "#staff_search");
    });

    $("#branch_search,#department_search").on("change", function () {
        let company_id = $("#company_search").val();
        let branch_id = $("#branch_search").val();
        let dept_id = $("#department_search").val();
        getStaffList(company_id, branch_id, dept_id, "#staff_search");
    });

    $(document).on("click", ".staffLoanActionBtn", function () {
        let id = $(this).data("value");
        if (!id) {
            swalError("Warning", "Invalid Staff Loan ID!");
            return;
        }

        $(".staff_table_content, .outer_search_card, #insurance_creation_content,#group_insurance_content,#staff_savings_content,#staff_penalty_content").hide();
        $("#staff_loan_adv_content, #back_btn").show();
        // Load the selected loan details
        getStaffLoanDetails(id);
    });

    $(document).on("click", ".groupInsuranceEditBtn", function () {
        let id = $(this).attr("data-value");

        if (!id) {
            swalError("Warning", "Invalid Group Insurance ID!");
            return;
        }
        $(".staff_table_content, .outer_search_card, #insurance_creation_content,#group_insurance_content,#staff_savings_content,staff_penalty_content").hide();
        $("#group_insurance_content, #back_btn").show();
        getGroupInsuranceDeductionDetails(id);
    });

    $(document).on("click", ".individualInsuranceEditBtn", function () {

        let id = $(this).attr("data-id");
        let repayment_balance = $(this).attr("data-bal");

        if (!id) {
            swalError("Warning", "Invalid Individual Insurance ID!");
            return;
        }

        $(".staff_table_content, .outer_search_card, #group_insurance_content,#staff_savings_content,staff_penalty_content").hide();
        $("#insurance_creation_content, #back_btn").show();

        $("#indi_bal_amount").val(repayment_balance);

        editIndividualInsuranceData(id);
    });

    $(document).on("click", ".editSavingBtn", function () {

        let id = $(this).attr("data-id");

        if (!id) {
            swalError("Warning", "Invalid Saving ID!");
            return;
        }

        $(".staff_table_content, .outer_search_card, #group_insurance_content,#insurance_creation_content,#staff_penalty_content").hide();
        $("#staff_savings_content, #back_btn").show();

        editSavingsData(id);
    });

    $(document).on("click", ".editPenaltyBtn", function () {

        let id = $(this).attr("data-id");
        let repayment_balance = $(this).attr("data-bal");

        if (!id) {
            swalError("Warning", "Invalid Penalty ID!");
            return;
        }

        $(".staff_table_content, .outer_search_card, #group_insurance_content, #insurance_creation_content, #staff_savings_content").hide();

        $("#staff_penalty_content, #back_btn").show();

        editPenaltyData(id, repayment_balance);
    });

    $("#back_btn").click(function () {

        $(".staff_table_content,.outer_search_card").show();
        $("#staff_loan_adv_content, #back_btn, #insurance_creation_content,#group_insurance_content,#staff_savings_content,#staff_penalty_content").hide();
    });

    $("#submit_staff_loan").click(function (event) {
        event.preventDefault();
        let company_id = $('#company_search').val();
        let branch_id = $('#branch_search').val();
        let department_id = $('#department_search').val();
        let staff_id = $('#staff_search').val();
        let repayment_type = $('#repayment_search').val();
        let staff_loan_id = $("#staff_loan_id").val();
        let staff_profile_id = $("#loan_staff_name").val();
        let deduction_month = $("#loan_deduction_month").val();
        let deduction_amount = $("#loan_deduction_amount").val();
        let bal_amount = $("#loan_bal_amount").val();
        let type = $("#type").val();

        if (staff_loan_id !== "") {
            if (!deduction_month) {
                swalError("Validation", "Please select the deduction month.");
                return;
            }

            if (
                deduction_amount === "" ||
                isNaN(deduction_amount) ||
                Number(deduction_amount) < 0
            ) {
                swalError("Validation", "Please enter a valid deduction amount.");
                return;
            }
        }

        swalConfirm(
            "Are you sure?",
            staff_loan_id !== ""
                ? "Do you want to submit this deduction?"
                : type == "1"
                    ? "Do you want to submit Staff Loan?"
                    : "Do you want to submit Salary Advance?",
            function () {
                $.post(
                    "api/staff_repayment_files/submit_staff_loan_and_advance.php",
                    {
                        repayment_type: repayment_type,
                        staff_profile_id: staff_profile_id,
                        staff_loan_id: staff_loan_id,
                        type: type,
                        deduction_month: deduction_month,
                        deduction_amount: deduction_amount,
                        bal_amount: bal_amount
                    },
                    function (response) {
                        if (response == "1") {
                            swalSuccess(
                                "Success",
                                staff_loan_id !== ""
                                    ? "Deduction Added Successfully!"
                                    : "Staff Loan Updated Successfully!"
                            );
                        } else if (response == "3") {
                            swalError("Validation", "Deduction already exists for this month.");
                            return;
                        } else {
                            swalError("Error", "Error Occurred!");
                            return;
                        }
                        $('#staff_loan_id').val('');

                        $(".staff_table_content,.outer_search_card").show();
                        $("#staff_loan_adv_content, #back_btn, #insurance_creation_content,#group_insurance_content,#staff_savings_content,#staff_penalty_content").hide();
                        getStaffLoanList(company_id, branch_id, department_id, staff_id);
                    },
                    "json"
                );
            }
        );
    });

    $("#loan_deduction_amount, #group_deduction_amount, #indi_deduction_amount").on("input change", function () {
        var deduction_amount = Number($(this).val());
        var bal_amount = Number($("#bal_amount").val());

        if ($(this).val() !== "" && deduction_amount > bal_amount) {
            swalError("Validation", "Deduction amount cannot exceed the balance.");
            $(this).val("");
        }
    });

    $("#submit_group_insurance").click(function (event) {
        event.preventDefault();

        let staff_profile_id = $('#staff_search').val();
        let repayment_type = $('#repayment_search').val();
        let staff_grp_id = $("#group_insurance_id").val();
        let deduction_month = $("#group_deduction_month").val();
        let deduction_amount = $("#group_deduction_amount").val();
        let bal_amount = $("#group_bal_amount").val();

        if (!staff_grp_id) {
            swalError("Validation", "Please select Group Insurance.");
            return;
        }

        if (!deduction_month) {
            swalError("Validation", "Please select the deduction month.");
            return;
        }

        if (
            deduction_amount === "" ||
            isNaN(deduction_amount) ||
            Number(deduction_amount) <= 0
        ) {
            swalError("Validation", "Please enter a valid deduction amount.");
            return;
        }

        if (Number(deduction_amount) > Number(bal_amount)) {
            swalError("Validation", "Deduction amount cannot exceed the balance amount.");
            return;
        }

        swalConfirm(
            "Are you sure?",
            "Do you want to submit this deduction?",
            function () {

                $.ajax({
                    url: "api/staff_repayment_files/submit_staff_grp_insurance.php",
                    type: "POST",
                    data: {
                        repayment_type: repayment_type,
                        staff_profile_id: staff_profile_id,
                        staff_grp_id: staff_grp_id,
                        deduction_month: deduction_month,
                        deduction_amount: deduction_amount,
                        bal_amount: bal_amount
                    },
                    dataType: "json",

                    success: function (response) {

                        if (response == 1 || response == "1") {

                            swalSuccess(
                                "Success",
                                "Deduction Added Successfully!"
                            );

                            $('#group_insurance_id').val('');

                            $(".staff_table_content,.outer_search_card").show();
                            $("#staff_loan_adv_content, #back_btn, #insurance_creation_content,#group_insurance_content,#staff_savings_content,#staff_penalty_content").hide();

                            // Reload existing DataTable instead of initializing again
                            if ($.fn.DataTable.isDataTable("#group_insurance_table")) {

                                $('#group_insurance_table')
                                    .DataTable()
                                    .ajax.reload(null, false);

                            } else {

                                getGroupInsuranceList(staff_id);
                            }

                        } else if (response == 3 || response == "3") {

                            swalError(
                                "Validation",
                                "Deduction already exists for this month."
                            );

                        } else {

                            swalError("Error", "Error Occurred!");
                        }
                    },

                    error: function (xhr, status, error) {
                        console.error("AJAX Error:", error);
                        console.error("Response:", xhr.responseText);
                        swalError("Error", "Unable to submit deduction.");
                    }
                });
            }
        );
    });

    $("#submit_individual_insurance").click(function (event) {
        event.preventDefault();

        let staff_profile_id = $('#indi_staff_name').val();
        let repayment_type = $('#repayment_search').val();
        let staff_individual_id = $("#insurance_id").val();
        let deduction_month = $("#indi_deduction_month").val();
        let deduction_amount = $("#indi_deduction_amount").val();
        let bal_amount = $("#indi_bal_amount").val();

        if (!staff_individual_id) {
            swalError("Validation", "Please select Individual Insurance.");
            return;
        }

        if (!deduction_month) {
            swalError("Validation", "Please select the deduction month.");
            return;
        }

        if (
            deduction_amount === "" ||
            isNaN(deduction_amount) ||
            Number(deduction_amount) <= 0
        ) {
            swalError("Validation", "Please enter a valid deduction amount.");
            return;
        }

        if (Number(deduction_amount) > Number(bal_amount)) {
            swalError("Validation", "Deduction amount cannot exceed the balance amount.");
            return;
        }

        swalConfirm(
            "Are you sure?",
            "Do you want to submit this deduction?",
            function () {

                $.ajax({
                    url: "api/staff_repayment_files/submit_staff_indi_insurance.php",
                    type: "POST",
                    data: {
                        repayment_type: repayment_type,
                        staff_profile_id: staff_profile_id,
                        staff_individual_id: staff_individual_id,
                        deduction_month: deduction_month,
                        deduction_amount: deduction_amount,
                        bal_amount: bal_amount
                    },
                    dataType: "json",

                    success: function (response) {

                        if (response == 1 || response == "1") {

                            swalSuccess(
                                "Success",
                                "Deduction Added Successfully!"
                            );

                            $('#insurance_id').val('');

                            $(".staff_table_content,.outer_search_card").show();
                            $("#staff_loan_adv_content, #back_btn, #insurance_creation_content,#group_insurance_content,#staff_savings_content,#staff_penalty_content").hide();
                            // Reload existing DataTable instead of initializing again
                            if ($.fn.DataTable.isDataTable("#individual_insurance_table")) {

                                $('#individual_insurance_table')
                                    .DataTable()
                                    .ajax.reload(null, false);

                            } else {

                                getIndividualInsuranceList(staff_id);
                            }

                        } else if (response == 3 || response == "3") {

                            swalError(
                                "Validation",
                                "Deduction already exists for this month."
                            );

                        } else {

                            swalError("Error", "Error Occurred!");
                        }
                    },

                    error: function (xhr, status, error) {
                        console.error("AJAX Error:", error);
                        console.error("Response:", xhr.responseText);
                        swalError("Error", "Unable to submit deduction.");
                    }
                });
            }
        );
    });

    // savings

    $("#submit_employee_savings").click(function (event) {
        event.preventDefault();

        let staff_profile_id = $('#savings_staff_name').val();
        let repayment_type = $('#repayment_search').val();
        let staff_saving_id = $("#savings_id").val();

        // Deduction Card
        let deduction_month = $("#saving_deduction_month").val();
        let deduction_amount = $("#saving_deduction_amount").val();

        // Fund Card
        let fund_month = $("#fund_month").val();
        let fund_amount = $("#fund_amount").val();
        let fund_start_month = $("#fund_start_month").val();

        // Withdrawal Card
        let withdrawal_month = $("#withdrawal_month").val();
        let withdrawal_amount = $("#withdrawal_amount").val();

        /* Staff Validation */
        if (!staff_profile_id) {
            swalError("Validation", "Please select Staff Name.");
            return;
        }

        /* Check Whether Each Card Is Selected */
        let deductionSelected = deduction_month !== "" || deduction_amount !== "";

        let fundSelected = fund_month !== "" || fund_amount !== "" || fund_start_month !== "";

        let withdrawalSelected = withdrawal_month !== "" || withdrawal_amount !== "";

        /* At Least One Card Must Be Selected */
        if (!deductionSelected && !fundSelected && !withdrawalSelected) {
            swalError("Validation", "Please enter details in at least one card.");
            return;
        }

        /* =================================================
           DEDUCTION CARD VALIDATION
        ================================================= */

        if (deductionSelected) {

            if (!deduction_month) {
                swalError("Validation", "Please select the Deduction Month.");
                return;
            }

            if (
                deduction_amount === "" ||
                isNaN(deduction_amount) ||
                Number(deduction_amount) <= 0
            ) {
                swalError("Validation", "Please enter a valid Deduction Amount.");
                return;
            }

            if (Number(deduction_amount) > Number(bal_amount)) {
                swalError("Validation", "Deduction Amount cannot exceed the Balance Amount.");
                return;
            }
        }

        /* =================================================
           FUND CARD VALIDATION
        ================================================= */

        if (fundSelected) {

            if (!fund_month) {
                swalError("Validation", "Please select the Fund Month.");
                return;
            }

            if (!fund_start_month) {
                swalError("Validation", "Please select the Fund Start Month.");
                return;
            }

            if (
                fund_amount === "" ||
                isNaN(fund_amount) ||
                Number(fund_amount) <= 0
            ) {
                swalError("Validation", "Please enter a valid Fund Amount.");
                return;
            }
        }

        /* =================================================
           WITHDRAWAL CARD VALIDATION
        ================================================= */

        if (withdrawalSelected) {

            if (!withdrawal_month) {
                swalError("Validation", "Please select the Withdrawal Month.");
                return;
            }

            if (
                withdrawal_amount === "" ||
                isNaN(withdrawal_amount) ||
                Number(withdrawal_amount) <= 0
            ) {
                swalError("Validation", "Please enter a valid Withdrawal Amount.");
                return;
            }
        }

        /* =================================================
           SUBMIT
        ================================================= */

        swalConfirm(
            "Are you sure?",
            "Do you want to submit the selected savings transactions?",
            function () {

                $.ajax({
                    url: "api/staff_repayment_files/submit_staff_savings.php",
                    type: "POST",
                    data: {
                        repayment_type: repayment_type,
                        staff_profile_id: staff_profile_id,
                        staff_saving_id: staff_saving_id,

                        deduction_month: deduction_month,
                        deduction_amount: deduction_amount,

                        fund_month: fund_month,
                        fund_amount: fund_amount,
                        fund_start_month: fund_start_month,

                        withdrawal_month: withdrawal_month,
                        withdrawal_amount: withdrawal_amount,

                        deduction_selected: deductionSelected ? 1 : 0,
                        fund_selected: fundSelected ? 1 : 0,
                        withdrawal_selected: withdrawalSelected ? 1 : 0
                    },
                    dataType: "json",

                    success: function (response) {

                        if (response == 1 || response == "1") {

                            swalSuccess(
                                "Success",
                                "Savings Transaction Added Successfully!"
                            );

                            $('#savings_id').val('');

                            $(".staff_table_content,.outer_search_card").show();
                            $("#staff_loan_adv_content, #back_btn, #insurance_creation_content,#group_insurance_content,#staff_savings_content,#staff_penalty_content").hide();

                            if ($.fn.DataTable.isDataTable("#staff_saving_table")) {

                                $('#staff_saving_table')
                                    .DataTable()
                                    .ajax.reload(null, false);

                            } else {
                                getStaffSavingList(staff_profile_id);
                            }

                        } else if (response == 3 || response == "3") {

                            swalError(
                                "Validation",
                                "Deduction already exists for this month."
                            );

                        } else {

                            swalError("Error", "Error Occurred!");
                        }
                    },

                    error: function (xhr, status, error) {
                        console.error("AJAX Error:", error);
                        console.error("Response:", xhr.responseText);
                        swalError("Error", "Unable to submit savings transaction.");
                    }
                });
            }
        );
    });

    //Penalty

    $(document).on("click", "#submit_penalty", function (event) {
        event.preventDefault();

        let staff_profile_id = $('#penalty_staff_name').val();
        let repayment_type = 5;
        let staff_penalty_id = $("#penalty_id").val();
        let deduction_month = $("#penalty_deduction_month").val();
        let deduction_amount = $("#penalty_deduction_amount").val();
        let bal_amount = $("#penalty_bal_amount").val();

        if (!staff_penalty_id) {
            swalError("Validation", "Please select a penalty.");
            return;
        }

        if (!staff_profile_id) {
            swalError("Validation", "Please select a staff.");
            return;
        }

        if (!deduction_month) {
            swalError("Validation", "Please select the deduction month.");
            return;
        }

        if (
            deduction_amount === "" ||
            isNaN(deduction_amount) ||
            Number(deduction_amount) <= 0
        ) {
            swalError("Validation", "Please enter a valid deduction amount.");
            return;
        }

        if (Number(deduction_amount) > Number(bal_amount)) {
            swalError("Validation", "Deduction amount cannot exceed the balance amount.");
            return;
        }

        swalConfirm(
            "Are you sure?",
            "Do you want to submit this penalty deduction?",
            function () {

                $.ajax({
                    url: "api/staff_repayment_files/submit_staff_penalty.php",
                    type: "POST",
                    data: {
                        repayment_type: repayment_type,
                        staff_profile_id: staff_profile_id,
                        staff_penalty_id: staff_penalty_id,
                        deduction_month: deduction_month,
                        deduction_amount: deduction_amount,
                        bal_amount: bal_amount
                    },
                    dataType: "json",

                    success: function (response) {

                        if (response == 1) {

                            swalSuccess(
                                "Success",
                                "Penalty Deduction Added Successfully!"
                            );

                            $("#penalty_creation")[0].reset();
                            $("#penalty_id").val("");

                            $(".staff_table_content, .outer_search_card").show();

                            $("#staff_loan_adv_content, #back_btn, #insurance_creation_content, #group_insurance_content, #staff_savings_content, #staff_penalty_content").hide();

                            if ($.fn.DataTable.isDataTable("#staff_penalty_table")) {
                                $("#staff_penalty_table").DataTable().ajax.reload(null, false);
                            } else {
                                getStaffPenaltyList(staff_profile_id);
                            }

                        } else if (response == 3) {

                            swalError(
                                "Validation",
                                "Deduction already exists for this month."
                            );

                        } else if (response == 2) {

                            swalError(
                                "Validation",
                                "Deduction amount cannot exceed the current balance."
                            );

                        } else {

                            swalError("Error", "Error Occurred!");
                        }
                    },

                    error: function (xhr, status, error) {
                        console.error("AJAX Error:", error);
                        console.error("Response:", xhr.responseText);
                        swalError("Error", "Unable to submit deduction.");
                    }
                });
            }
        );
    });


    //Document ready function ends
});

$(function () {
    getCompanyName("#company_search");
});

async function getCompanyName(selector) {
    return new Promise((resolve, reject) => {
        $.post(
            "api/attendance_files/get_company_list.php",
            {},

            function (response) {
                let dropdown = $(selector);
                dropdown.empty();
                dropdown.append('<option value="">Select Company Name</option>');
                $.each(response, function (index, item) {
                    dropdown.append(
                        `<option value="${item.id}">${item.company_name}
                        </option>`,
                    );
                });

                resolve();
            },

            "json",
        ).fail(function (xhr, status, error) {
            reject(error);
        });
    });
}

async function getBranchList(company_id, selector) {
    try {
        const response = await $.ajax({
            url: "api/staff_creation/company_mapped_branches.php",
            data: { company_id: company_id },
            type: "POST",
            dataType: "json",
        });

        let appendBranchOption = '<option value="">Select Branch Name</option>';

        $.each(response, function (index, val) {
            appendBranchOption += `
                <option value="${val.id}">
                    ${val.branch_name}
                </option>
            `;
        });

        $(selector).empty().append(appendBranchOption);
    } catch (error) {
        console.error("Error loading branch list:", error);
    }
}

async function getDepartmentList(company_id, selector, selected_dept = "") {
    try {
        const response = await $.ajax({
            url: "api/staff_creation/company_mapped_department.php",
            type: "POST",
            dataType: "json",
            data: {
                company_id: company_id,
                selected_dept: selected_dept,
            },
        });

        let deptOption = '<option value="">Select Department</option>';

        $.each(response, function (index, val) {
            deptOption += `<option value="${val.id}">${val.department_name}</option>`;
        });

        $(selector).empty().append(deptOption);
    } catch (error) {
        console.error(error);
    }
}

async function getStaffList(company_id, branch_id, dept_id, selector) {
    // Validation
    try {
        const response = await $.ajax({
            url: "api/staff_creation/company_mapped_staff.php",
            type: "POST",
            dataType: "json",
            data: {
                company_id: company_id,
                branch_id: branch_id,
                dept_id: dept_id
            },
        });

        let option = '<option value="">Select Staff Name</option>';
        $.each(response, function (index, val) {
            option += ` <option value="${val.id}">   ${val.staff_name}  </option> `;
        });
        $(selector).empty().append(option);
    } catch (error) {
        console.error(error);
    }
}


function getStaffLoanList(company_id, branch_id, department_id, staff_id) {
    let params = {
        company_id: company_id,
        branch_id: branch_id,
        department_id: department_id,
        staff_id: staff_id
    };
    serverSideTable("#staff_loan_table", params, "api/staff_repayment_files/get_loan_advance_list.php", "Loan & Advance List")
}


async function getStaffLoanDetails(id) {
    try {
        const response = await $.ajax({
            url: "api/staff_loan_&_advance/getStaffDetails.php",
            data: { id: id },
            type: "POST",
            dataType: "json"
        });

        if (response && response.id) {
            let data = response;
            $("#staff_loan_id").val(data.id);
            //   $(".add_staff_loan,.staff_loan_table_content").hide();
            //   $("#staff_loan_content,.back_to_list,.deduction_card").show();

            // 1. Load companies, then set the value and disable
            await getCompanyName("#loan_company_name");
            $("#loan_company_name").val(String(data.company_id)).prop("disabled", true);

            // 2. Load branches using company_id, then set the value and disable
            await getBranchList(data.company_id, "#loan_branch_name");
            $("#loan_branch_name").val(String(data.branch_id)).prop("disabled", true);

            // 3. Load staff names, then set the value and call info
            if (typeof getStaffList === 'function') {
                await getStaffList(data.company_id, data.branch_id, '', "#loan_staff_name");
                $("#loan_staff_name").val(String(data.staff_id)).prop("disabled", true);
                getStaffInfo();
            }

            $("#type").val(data.type).trigger("change").prop("disabled", true);
            $("#loan_amount").val(data.loan_amount).prop("readonly", true);
            $("#int_rate").val(data.intrest_rate).prop("readonly", true);
            $("#due_period").val(data.due_period).prop("readonly", true);
            $("#total_intrest").val(data.total_intrest).prop("readonly", true);
            $("#due_amount").val(data.due_amount).prop("readonly", true);
            $("#loan_deduction_amount").val(data.due_amount);
            $("#loan_bal_amount").val(data.balance_amount);
            $("#due_start_date")
                .val(data.due_start_date ? data.due_start_date.substring(0, 7) : "")
                .prop("readonly", true);

            if (data.due_end_date) {
                let endDate = new Date(data.due_end_date);
                $("#due_end_date").val(
                    endDate.toLocaleDateString("en-US", {
                        month: "long",
                        year: "numeric"
                    })
                ).prop("readonly", true);
            } else {
                $("#due_end_date").val("").prop("readonly", true);
            }

            let currentMonth = new Date().toISOString().slice(0, 7);
            let dueStartMonth = data.due_start_date
                ? data.due_start_date.substring(0, 7)
                : currentMonth;
            let deductionMonth =
                dueStartMonth > currentMonth ? dueStartMonth : currentMonth;
            $("#loan_deduction_month")
                .val(deductionMonth)
                .attr("min", currentMonth)
                .attr("max", currentMonth);
        } else {
            swalError("Warning", "Staff Loan Details Not Found");
        }
    } catch (error) {
        console.error("Error fetching staff loan details:", error);
    }
}

function getStaffInfo() {
    let id = $("#loan_staff_name").val();

    $.post(
        "api/user_creation_files/getStaffInfo.php",
        { id: id },

        function (response) {
            if (response.length > 0) {
                $("#loan_staff_id").val(response[0].staff_id);
                $("#loan_department").val(response[0].department_name);
                $("#loan_team").val(response[0].team_name);
                $("#loan_designation").val(response[0].designation);
            } else {
                $("#loan_staff_id").val("");
                $("#loan_department").val("");
                $("#loan_team").val("");
                $("#loan_designation").val("");

                swalError("Warning", "No Staff Info Found");
            }
        },
        "json",
    );
}


// Group Insurance List

function getGroupInsuranceList(staff_id) {
    let params = {
        staff_id: staff_id
    };
    serverSideTable("#group_insurance_table", params, "api/staff_repayment_files/get_grp_insurance_list.php", "Group Insurance List")
}

async function getGroupInsuranceDeductionDetails(id) {
    let staff_id = $('#staff_search').val();
    try {
        const response = await $.post(
            "api/staff_repayment_files/get_grp_insurance_data.php",
            { id: id, staff_id: staff_id },
            null,
            "json"
        );

        if (!response || !response.staff || !response.staff.id) {
            console.error("No insurance data returned.");
            return;
        }

        $(".insurance_info").show();

        const data = response.staff;

        $("#group_insurance_id").val(data.id);
        await getCompanyName('#group_company_name');
        $("#group_company_name").val(data.company_id);

        // Convert comma-separated branch and department IDs into arrays
        let branchIds = data.branch_id
            ? String(data.branch_id).split(",").map(id => id.trim())
            : [];

        let departmentIds = data.department_id
            ? String(data.department_id).split(",").map(id => id.trim())
            : [];

        // Store selected IDs
        $("#branch_name2").val(branchIds.join(","));
        $("#department_name2").val(departmentIds.join(","));

        // Load dropdowns with selected IDs
        await getDepartmentNameDropdown({
            company_id: data.company_id,
            selected_ids: departmentIds
        });

        await getBranchNameDropdown({
            company_id: data.company_id,
            selected_ids: branchIds
        });

        // Set insurance details
        $("#group_insurance_company").val(data.insurance_company);
        $("#group_insurance_name").val(data.insurance_name);
        $("#group_insurance_type").val(data.insurance_type);
        $("#group_coverage_type").val(data.coverage_type);
        $("#group_policy_number").val(data.policy_number);
        $("#group_premium_amount").val(data.premium_amount);
        $("#group_emp_contribution").val(data.emp_contribution);
        $("#group_employer_contribution").val(data.employer_contribution);
        $("#group_sum_insured").val(data.sum_insured);
        $("#group_pol_start_date").val(data.pol_start_date);
        $("#group_pol_end_date").val(data.pol_end_date);
        $("#group_bal_amount").val(response.balance_amount);
        calculateInsuranceContribution('group');
        $("#group_company_name, #group_insurance_company, #group_insurance_name, #group_insurance_type, #group_coverage_type, #group_policy_number, #group_premium_amount, #group_emp_contribution, #group_employer_contribution, #group_sum_insured, #group_pol_start_date, #group_pol_end_date").prop("disabled", true);
        $("#group_deduction_month, #group_deduction_amount").val("");
        // Disable multi-select fields
        BranchChoices.disable();
        DepartmentChoices.disable();

    } catch (error) {
        console.error("Error in editGroupInsuranceData:", error);
    }
}

function calculateInsuranceContribution(type = 'group', changedField = '') {

    let premium_amount = parseFloat($(`#${type}_premium_amount`).val()) || 0;
    let emp_contribution = parseFloat($(`#${type}_emp_contribution`).val()) || 0;
    let employer_contribution = parseFloat($(`#${type}_employer_contribution`).val()) || 0;

    // Validate total contribution
    if (emp_contribution + employer_contribution > premium_amount) {

        if (changedField === 'emp') {
            $(`#${type}_emp_contribution`).val('');
            emp_contribution = 0;

        } else if (changedField === 'employer') {
            $(`#${type}_employer_contribution`).val('');
            employer_contribution = 0;

        } else {
            $(`#${type}_emp_contribution, #${type}_employer_contribution`).val('');
            emp_contribution = 0;
            employer_contribution = 0;
        }

        Swal.fire({
            title: "Invalid Contribution",
            text: "Employee and Employer Contributions together cannot exceed the Premium Amount.",
            icon: "warning"
        });
    }

    let emp_percentage = 0;
    let employer_percentage = 0;

    if (premium_amount > 0) {
        emp_percentage = (emp_contribution / premium_amount) * 100;
        employer_percentage = (employer_contribution / premium_amount) * 100;
    }

    $(`#${type}_emp_contribution_pct`).text('[' + emp_percentage.toFixed(2) + '%]');
    $(`#${type}_employer_contribution_pct`).text('[' + employer_percentage.toFixed(2) + '%]');
}

async function getDepartmentNameDropdown({ company_id }) {
    try {
        const selectedValue = $('#department_name2').val();

        const response = await $.ajax({
            url: "api/company_creation_files/get_department_name_dropdown.php",
            type: "POST",
            data: {
                company_id: company_id,
                screen: "feedback_screen"
            },
            dataType: "json"
        });

        DepartmentChoices.clearStore();

        const selectedIds = selectedValue ? selectedValue.split(",") : [];

        const items = response.map((val) => ({
            value: val.id.toString(),
            label: val.department_name,
            selected: selectedIds.includes(val.id.toString()),
            disabled: val.disabled && !selectedIds.includes(val.id.toString())
        }));

        DepartmentChoices.setChoices(items, "value", "label", true);

    } catch (err) {
        console.error("Error loading department dropdown:", err);
    }
}

async function getBranchNameDropdown({ company_id }) {
    try {
        const selectedValue = $('#branch_name2').val();

        const response = await $.ajax({
            url: "api/staff_creation/company_mapped_branches.php",
            type: "POST",
            data: {
                company_id: company_id
            },
            dataType: "json"
        });

        BranchChoices.clearStore();

        const selectedIds = selectedValue ? selectedValue.split(",") : [];

        const items = response.map((val) => ({
            value: val.id.toString(),
            label: val.branch_name,
            selected: selectedIds.includes(val.id.toString()),
            disabled: val.disabled && !selectedIds.includes(val.id.toString())
        }));

        BranchChoices.setChoices(items, "value", "label", true);

    } catch (err) {
        console.error("Error loading branch dropdown:", err);
    }
}
// Individual Insurance List

function getIndividualInsuranceList(staff_id) {
    let params = {
        staff_id: staff_id
    };
    serverSideTable("#individual_insurance_table", params, "api/staff_repayment_files/get_ind_insurance_list.php", "Individual Insurance List")
}

async function editIndividualInsuranceData(id) {
    try {
        const response = await $.post(
            "api/individual_insurance_files/individual_insurance_data.php",
            { id: id },
            null,
            "json"
        );

        if (!response || !response.staff || !response.staff.id) {
            console.error("No insurance data returned.");
            return;
        }

        $(".insurance_info").show();

        const data = response.staff;

        $("#insurance_id").val(data.id);

        await getCompanyName('#indi_company_name');
        $("#indi_company_name").val(data.company_id);

        await getBranchList(data.company_id, "#indi_branch_name");
        $("#indi_branch_name").val(data.branch_id);

        await getDepartmentList(data.company_id, "#indi_department", data.department_id);
        $("#indi_department").val(data.department_id);

        // Load staff list before selecting staff
        await getStaffList(
            data.company_id,
            data.branch_id,
            data.department_id,
            "#indi_staff_name"
        );

        $("#indi_staff_name").val(data.staff_id);

        // Set insurance details
        $("#indi_insurance_company").val(data.insurance_company);
        $("#indi_insurance_name").val(data.insurance_name);
        $("#indi_insurance_type").val(data.insurance_type);
        $("#coverage_type").val(data.coverage_type);

        // Load nominee list and select saved nominee
        await getNomineeList(data.staff_id);
        $("#staff_nominee").val(data.staff_nominee);

        // Convert saved policy holders into an array
        let selectedPolicyHolders = [];

        if (data.policy_holder) {
            selectedPolicyHolders = data.policy_holder
                .split(',')
                .map(value => value.trim())
                .filter(value => value !== '');

            // Support old records where staff ID was stored without prefix
            selectedPolicyHolders = selectedPolicyHolders.map(value => {
                if (/^\d+$/.test(value)) {
                    return 'staff_' + value;
                }
                return value;
            });
        }

        // Load policy holder options and select saved values
        await loadPolicyHolder(
            data.staff_id,
            data.coverage_type,
            selectedPolicyHolders
        );

        $("#indi_policy_number").val(data.policy_number);
        $("#indi_premium_amount").val(data.premium_amount);
        $("#indi_emp_contribution").val(data.emp_contribution);
        $("#indi_employer_contribution").val(data.employer_contribution);
        $("#indi_sum_insured").val(data.sum_insured);
        $("#indi_pol_start_date").val(data.pol_start_date);
        $("#indi_pol_end_date").val(data.pol_end_date);
        $("#total_deduction").val(data.total_deduction);
        $("#monthly_deduction").val(data.monthly_deduction);
        $("#deduction_start_month").val(data.deduction_start_month);

        // Disable submit buttons

        // Lock master details
        $('#individual_insurance_form input, #individual_insurance_form select')
            .prop('disabled', true);

        PolicyHolder.disable();


        calculateInsuranceContribution('indi');
        $("#indi_deduction_month, #indi_deduction_amount").val("").prop("disabled", false);
        $("#insurance_id").prop("disabled", false);

    } catch (error) {
        console.error("Error in editIndividualInsuranceData:", error);
    }
}
async function getNomineeList(staff_profile_id) {
    // Validation
    try {
        const response = await $.ajax({
            url: "api/individual_insurance_files/get_staff_nominees.php",
            type: "POST",
            dataType: "json",
            data: {
                staff_profile_id: staff_profile_id
            },
        });

        let option = '<option value="">Select Nominee</option>';
        $.each(response, function (index, val) {
            option += ` <option value="${val.id}">   ${val.fam_name}  </option> `;
        });
        $('#staff_nominee').empty().append(option);
    } catch (error) {
        console.error(error);
    }
}


async function loadPolicyHolder(staff_profile_id, coverage_type, selectedValues = []) {
    try {
        let staff_name = $('#indi_staff_name option:selected').text().trim();
        let options = [];

        if (coverage_type == '1') {
            options.push({
                value: 'staff_' + staff_profile_id,
                label: staff_name,
                selected: false
            });
        } else if (coverage_type == '2') {
            let response = await $.ajax({
                url: "api/individual_insurance_files/get_staff_nominees.php",
                type: "POST",
                dataType: "json",
                data: {
                    staff_profile_id: staff_profile_id
                }
            });

            options.push({
                value: 'staff_' + staff_profile_id,
                label: staff_name + ' (Staff)',
                selected: false
            });

            $.each(response, function (index, val) {
                options.push({
                    value: 'family_' + val.id,
                    label: val.fam_name + ' (Family)',
                    selected: false
                });
            });
        }

        // Recreate options
        PolicyHolder.clearChoices();
        PolicyHolder.removeActiveItems();

        PolicyHolder.setChoices(options, 'value', 'label', true);

        // Set saved values after loading choices
        if (selectedValues.length > 0) {
            PolicyHolder.setChoiceByValue(selectedValues);
        }

    } catch (error) {
        console.error('Policy Holder Error:', error);
    }
}

// Staff Saving List
function getStaffSavingList(staff_id) {
    let params = {
        staff_id: staff_id
    };
    serverSideTable("#staff_saving_table", params, "api/staff_repayment_files/get_savings_list.php", "Staff Savings List")
}

async function editSavingsData(id) {
    try {
        const response = await $.post(
            "api/employee_savings_file/savings_details.php",
            { id: id },
            null,
            "json"
        );

        if (!response || !response.employee || !response.employee.id) {
            console.error("No savings data returned.");
            return;
        }


        const data = response.employee;

        $("#savings_id").val(data.id);

        await getCompanyName('#savings_company_name');
        $("#savings_company_name").val(data.company_id);

        await getBranchList(data.company_id, "#savings_branch_name");
        $("#savings_branch_name").val(data.branch_id);

        await getDepartmentList(data.company_id, "#savings_department_name", data.department_id);
        $("#savings_department_name").val(data.department_id);

        // Load staff list before selecting staff
        await getStaffList(
            data.company_id,
            data.branch_id,
            data.department_id,
            "#savings_staff_name"
        );

        $("#savings_staff_name").val(data.staff_id);

        $("#savings_amount").val(data.current_savings_amount || "");
        $("#int_rate_per_annam").val(data.int_rate_per_annam || "");
        $("#int_rate_per_month").val(data.int_rate_per_month || "");

        // Effective Month
        $("#edit_effective_month").val(
            data.current_effective_month
                ? data.current_effective_month.substring(0, 7)
                : "",
        );
        $("#savings_company_name, #savings_branch_name, #savings_department_name,#savings_staff_name,#effective_month,#savings_amount,#int_rate_per_annam,#int_rate_per_month").prop("disabled", true);
        $("#saving_deduction_month,#saving_deduction_amount,#fund_month,#fund_amount,#fund_start_month,#withdrawal_month,#withdrawal_amount").val('');
    } catch (error) {
        console.error("Error in editSavingsData:", error);
    }
}


// Staff Penalty List
function getStaffPenaltyList(staff_id) {
    let params = { staff_id: staff_id };
    serverSideTable("#staff_penalty_table", params, "api/staff_repayment_files/get_penalty_list.php", "Staff Penalty List")
}



async function editPenaltyData(id, repayment_balance) {
    try {
        const response = await $.post(
            "api/staff_repayment_files/penalty_data.php",
            { id: id },
            null,
            "json"
        );

        if (!response || !response.staff || !response.staff.id) {
            console.error("No penalty data returned.");
            return;
        }

        const data = response.staff;

        // Reset form
        $("#penalty_creation")[0].reset();

        $("#penalty_id").val(data.id);

        // Load Company
        await getCompanyName("#penalty_company_name");
        $("#penalty_company_name").val(data.company_id).trigger("change");

        // Load Branch
        await getBranchList(data.company_id, "#penalty_branch_name");
        $("#penalty_branch_name").val(data.branch_id).trigger("change");

        // Load Department
        await getDepartmentList(
            data.company_id,
            "#penalty_department",
            data.department
        );

        $("#penalty_department").val(data.department).trigger("change");

        // Load Staff
        await getStaffList(
            data.company_id,
            data.branch_id,
            data.department,
            "#penalty_staff_name"
        );

        $("#penalty_staff_name").val(data.staff_id).trigger("change");

        // Penalty Details
        $("#penalty_type").val(data.penalty_type);
        $("#penalty_amount").val(data.penalty_amount);
        $("#deduct_from_salary").val(data.ded_frm_salary).trigger("change");

        let startMonth = "";

        if (data.ded_start_month && data.ded_start_month !== "0000-00-00") {
            startMonth = data.ded_start_month.substring(0, 7);
        }

        $("#ded_start_month").val(startMonth);
        $("#ded_amount").val(data.ded_amount);

        // Set balance AFTER resetting form
        $("#penalty_bal_amount").val(repayment_balance);

        // Lock master details
        $("#penalty_creation input, #penalty_creation select").prop("disabled", true);

        // Enable deduction fields
        $("#penalty_deduction_month, #penalty_deduction_amount")
            .val("")
            .prop("disabled", false);

        // Keep balance enabled and readonly
        $("#penalty_bal_amount").prop("disabled", false).prop("readonly", true);

        $("#penalty_id").prop("disabled", false);
        $("#submit_penalty").prop("disabled", false);

    } catch (error) {
        console.error("Error in editPenaltyData:", error);
    }
}