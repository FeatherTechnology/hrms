const BranchChoices = new Choices('#branch_name', {
    removeItemButton: true,
    noChoicesText: 'No branches available',
    allowHTML: true,
    placeholder: true,
    placeholderValue: 'Select Branch Name',
    shouldSort: false
});

const DepartmentChoices = new Choices('#department_name', {
    removeItemButton: true,
    noChoicesText: 'No departments available',
    allowHTML: true,
    placeholder: true,
    placeholderValue: 'Select Department',
    shouldSort: false
});

$(document).ready(function () {

    $(document).on("click", "#add_group, #back_btn", function () {
        swapTableAndCreation();
        getCompanyName();
        clearFields();
    });

    $("#company_name").on("change", async function () {
        let company_id = $(this).val();
        if (company_id) {
            await Promise.all([
                getBranchNameDropdown({ company_id }),
                getDepartmentNameDropdown({ company_id })
            ]);
        } else {
            BranchChoices.clearStore();
            DepartmentChoices.clearStore();
        }
    });

    $("#pol_start_date").on("change", function () {
        let startDate = $(this).val();

        if (startDate) {
            let date = new Date(startDate + "T00:00:00");
            date.setFullYear(date.getFullYear() + 1);
            date.setDate(date.getDate() - 1);

            let year = date.getFullYear();
            let month = String(date.getMonth() + 1).padStart(2, '0');
            let day = String(date.getDate()).padStart(2, '0');

            $("#pol_end_date").val(`${year}-${month}-${day}`);
        } else {
            $("#pol_end_date").val("");
        }
    });



    // Calculate whenever values change
    $(document).on('input', '#premium_amount', function () {
        calculateInsuranceContribution();
    });

    $(document).on('input', '#emp_contribution', function () {
        calculateInsuranceContribution('emp');
    });

    $(document).on('input', '#employer_contribution', function () {
        calculateInsuranceContribution('employer');
    });

    $("#submit_group").click(function (event) {
        event.preventDefault();

        let company_name = $("#company_name").val();
        let branch_name = $("#branch_name").val() || [];
        let department = $("#department_name").val() || [];
        let insurance_company = $("#insurance_company").val();
        let insurance_name = $("#insurance_name").val();
        let insurance_type = $("#insurance_type").val();
        let coverage_type = $("#coverage_type").val();
        let policy_number = $("#policy_number").val();
        let premium_amount = parseFloat($("#premium_amount").val()) || 0;
        let emp_contribution = parseFloat($("#emp_contribution").val()) || 0;
        let employer_contribution = parseFloat($("#employer_contribution").val()) || 0;
        let sum_insured = $("#sum_insured").val();
        let pol_start_date = $("#pol_start_date").val();
        let pol_end_date = $("#pol_end_date").val();

        let data = [
            "company_name", "insurance_company", "insurance_name",
            "insurance_type", "coverage_type", "policy_number",
            "premium_amount", "emp_contribution", "employer_contribution",
            "sum_insured", "pol_start_date", "pol_end_date"
        ];

        let isValid = true;
        data.forEach(function (entry) {
            if (!validateField($("#" + entry).val(), entry)) {
                isValid = false;
            }
        });

        if (branch_name.length === 0 && department.length === 0) {
            Swal.fire("Warning", "Please select at least one Branch or Department.", "warning");
            return false;
        }

        if (!isValid) return;


        let total_contribution = emp_contribution + employer_contribution;

        if (emp_contribution < 0 || employer_contribution < 0) {
            Swal.fire({
                title: "Invalid Contribution",
                text: "Contribution values cannot be negative.",
                icon: "warning"
            });
            return;
        }

        if (Math.abs(total_contribution - premium_amount) > 0.01) {
            Swal.fire({
                title: "Invalid Contribution",
                text: "Employee Contribution and Employer Contribution together must equal the Premium Amount.",
                icon: "warning"
            });
            return;
        }


        let insuranceDetail = new FormData();

        insuranceDetail.append("company_name", company_name);
        insuranceDetail.append("branch_name", branch_name);
        insuranceDetail.append("department", department);
        insuranceDetail.append("insurance_company", insurance_company);
        insuranceDetail.append("insurance_name", insurance_name);
        insuranceDetail.append("insurance_type", insurance_type);
        insuranceDetail.append("coverage_type", coverage_type);
        insuranceDetail.append("policy_number", policy_number);
        insuranceDetail.append("premium_amount", premium_amount);
        insuranceDetail.append("emp_contribution", emp_contribution);
        insuranceDetail.append("employer_contribution", employer_contribution);
        insuranceDetail.append("sum_insured", sum_insured);
        insuranceDetail.append("pol_start_date", pol_start_date);
        insuranceDetail.append("pol_end_date", pol_end_date);

        $("#submit_group").prop("disabled", true);

        $.ajax({
            url: "api/group_insurance_files/submit_group_info.php",
            type: "POST",
            data: insuranceDetail,
            contentType: false,
            processData: false,
            dataType: "json",

            success: function (response) {
                if (response.result == 1) {
                    $("#group_insurance_id").val(response.last_id);

                    $(".insurance_info").show();
                    disableFunction()
                    swalSuccess("Success", "Group Insurance Added Successfully!");

                    loadStaffData();
                    getAgentInfoTable();
                } else {
                    swalError("Error", response.message || "Group Insurance Not Added!");
                    $("#submit_group").prop("disabled", false);
                }
            },

            error: function () {
                swalError("Error", "Something went wrong!");
                $("#submit_group").prop("disabled", false);
            }
        });
    });

    $(document).on("click", ".groupInsuranceEditBtn", function () {
        let id = $(this).attr("value");
        $("#group_insurance_id").val(id);
        swapTableAndCreation();
        editGroupInsuranceData(id);
    });

    $(document).on("click", ".groupInsuranceDeleteBtn", function () {
        var id = $(this).attr("value");
        swalConfirm(
            "Delete",
            "Do you want to Delete the Insurance Details?",
            getInsuranceDelete,
            id,
        );
        return;
    });

    $(document).on("click", ".view_staff_profile", function () {
        let id = $(this).data("staff-id");
        if (!id) return;

        $(".group_insurance_table_content, #group_insurance_content").hide();
        $("#staff_creation_content").show();
        editStaffProfile(id);
    });

    $(document).on("click", "#profile_back_btn", function () {
        $("#group_insurance_content").show();
        $("#staff_creation_content").hide();
    });

    $("#contact_number").change(function () {
        checkMobileNo($(this).val(), $(this).attr("id"));
    },
    );

    $("#mailid").on("change", function () {
        validateEmail($(this).val(), $(this).attr("id"));
    });
    /////Agent Modal////
    $("#submit_agent").click(function (event) {
        event.preventDefault();
        // Validation

        let group_insurance_id = $("#group_insurance_id").val();
        let agent_name = $("#agent_name").val();
        let ag_company = $("#ag_company").val();
        let ag_designation = $("#ag_designation").val();
        let contact_number = $("#contact_number").val();
        let mailid = $("#mailid").val();
        let ag_remark = $("#ag_remark").val();
        let agent_id = $("#agent_id").val();

        var data = ["agent_name", "ag_company", "ag_designation", "contact_number", "mailid", "ag_remark", "group_insurance_id"];

        var isValid = true;
        data.forEach(function (entry) {
            var fieldIsValid = validateField($("#" + entry).val(), entry);
            if (!fieldIsValid) {
                isValid = false;
            }
        });

        if (isValid) {
            $.post(
                "api/group_insurance_files/submit_agent_info.php",
                {
                    group_insurance_id,
                    agent_name,
                    ag_company,
                    ag_remark,
                    ag_designation,
                    contact_number,
                    mailid,
                    agent_id
                },
                function (response) {
                    if (response == 2) {
                        swalSuccess("Success", "Agent Info Added Successfully!");
                    } else if (response == 1) {
                        swalSuccess("Success", "Agent Info Updated Successfully!");
                    } else {
                        swalError("Error", "Error in Agent Info Table");
                    }
                    // Refresh the Agent table
                    getAgentTable();
                },
            );
        }
    });
    $(document).on("click", ".agentActionBtn", function () {
        var id = $(this).attr("value"); // Get value attribute
        $.post(
            "api/group_insurance_files/agent_creation_data.php",
            { id: id },
            function (response) {
                $("#agent_id").val(id);
                $("#agent_name").val(response[0].agent_name);
                $("#ag_company").val(response[0].ag_company);
                $("#ag_designation").val(response[0].ag_designation);
                $("#contact_number").val(response[0].contact_number);
                $("#mailid").val(response[0].mailid);
                $("#ag_remark").val(response[0].ag_remark);
            },
            "json",
        );
    });

    $(document).on("click", ".agentDeleteBtn", function () {
        var id = $(this).attr("value");
        swalConfirm(
            "Delete",
            "Do you want to Delete the Agent Details?",
            getAgentDelete,
            id,
        );
        return;
    });


    $("#submit_group_insurance").click(function (event) {
        event.preventDefault();

        let group_insurance_id = $("#group_insurance_id").val();
        let agentInfoRowCount = $("#agent_info_table").DataTable().rows().count();

        let staffDetail = new FormData();
        let staffData = [];
        let isNomineeValid = true;
        let missingNomineeStaff = [];

        $("#staff_info_table tbody tr[data-staff-id]").each(function () {

            let staff_id = $(this).data("staff-id");
            let staff_name = $(this).find("td:eq(1)").text().trim();
            let nominee_id = $(this).find(".nominee_select").val() || "";
            let premium_amount = parseFloat($(this).find("td:eq(10)").text()) || 0;

            if (!nominee_id) {
                isNomineeValid = false;
                missingNomineeStaff.push(staff_name);
                $(this).find(".nominee_select").addClass("is-invalid");
                return;
            }

            $(this).find(".nominee_select").removeClass("is-invalid");

            staffData.push({
                staff_id: staff_id,
                nominee_id: nominee_id,
                premium_amount: premium_amount
            });
        });

        if (!group_insurance_id) {
            swalError("Warning", "Group Insurance ID is missing!");
            return false;
        }

        if (staffData.length === 0) {
            swalError("Warning", "Please Fill Staff Info Table!");
            return false;
        }

        if (agentInfoRowCount === 0) {
            swalError("Warning", "Please Fill out Agent Info!");
            return false;
        }

        staffDetail.append("group_insurance_id", group_insurance_id);
        staffDetail.append("staff_data", JSON.stringify(staffData));

        swalConfirm(
            "Are you sure?",
            "Do you want to submit this Staff Information?",
            function () {

                $("#submit_group_insurance").prop("disabled", true);

                $.ajax({
                    url: "api/group_insurance_files/submit_staff_info.php",
                    type: "POST",
                    data: staffDetail,
                    contentType: false,
                    processData: false,
                    cache: false,
                    dataType: "json",

                    success: function (response) {
                        if (response.result == 1) {
                            swalSuccess("Success", "Staff Info Added Successfully!");
                            $("#group_insurance_id").val("");
                            swapTableAndCreation();
                            getGroupInsuranceTable()
                        } else {
                            swalError("Error", response.message || "Staff Info Not Added!");
                        }

                        $("#submit_group_insurance").prop("disabled", false);
                    },

                    error: function (xhr) {
                        console.error(xhr.responseText);
                        swalError("Error", "Something went wrong!");
                        $("#submit_group_insurance").prop("disabled", false);
                    }
                });
            }
        );
    });

    $("#marital_status").on("change", function () {
        toggleSpouseField();
    });

    $(document).on("click", ".add_insurance_staff", function () {

    let row = $(this).closest("tr");

    let staff_id = $(this).data("staff-id");
    let nominee_id = row.find(".nominee_select").val();

    let policy_start_date = row.find(".staff_policy_date").val();

    let premium_amount = parseFloat(row.find(".staff_premium_input").val()) || 0;

    let group_insurance_id = $("#group_insurance_id").val();

    // Validate nominee
    if (!nominee_id) {
        swalError("Warning", "Please select a nominee for this staff member.");
        return;
    }

    // Validate policy start date
    if (!policy_start_date) {
        swalError("Warning", "Please select the Policy Start Date.");
        row.find(".staff_policy_date").focus();
        return;
    }

    // Validate premium amount
    if (!row.find(".staff_premium_input").val() || premium_amount <= 0) {
        swalError("Warning", "Please enter a valid Premium Amount.");
        row.find(".staff_premium_input").focus();
        return;
    }

    $.ajax({
        url: "api/group_insurance_files/add_insurance_staff.php",
        type: "POST",
        data: {
            group_insurance_id: group_insurance_id,
            staff_id: staff_id,
            nominee_id: nominee_id,
            policy_start_date: policy_start_date,
            premium_amount: premium_amount
        },
        success: function (response) {

            response = $.trim(response);

            if (response == 1) {
                swalSuccess("Staff added successfully");
                editGroupInsuranceData(group_insurance_id);

            } else if (response == 3) {
                swalError("Staff is already included in this insurance.");
                editGroupInsuranceData(group_insurance_id);

            } else {
                swalError("Failed to add staff");
            }
        },
        error: function () {
            swalError("Error", "Unable to add staff!");
        }
    });

});

    // Document End
});
$(function () {
    getGroupInsuranceTable()
});

function getGroupInsuranceTable() {
    serverSideTable("#group_insurance_table", " ", "api/group_insurance_files/get_group_insurance_list.php", "Group Insurance List")
}
function swapTableAndCreation() {
    if ($(".group_insurance_table_content").is(":visible")) {
        $(".group_insurance_table_content").hide();
        $(".addgroupBtn").hide();
        $("#group_insurance_content").show();
        $(".backBtn").show();
    } else {
        $(".group_insurance_table_content").show();
        $(".addgroupBtn").show();
        $("#group_insurance_content").hide();
        $(".backBtn").hide();
        getGroupInsuranceTable();
    }
}
async function getCompanyName() {
    try {
        const response = await $.ajax({
            url: "api/attendance_files/get_company_list.php",
            type: "POST",
            dataType: "json"
        });

        let dropdown = $("#company_name");

        dropdown.empty();
        dropdown.append('<option value="">Select Company Name</option>');

        $.each(response, function (index, item) {
            dropdown.append(
                `<option value="${item.id}">${item.company_name}</option>`
            );
        });

    } catch (err) {
        console.error("Error loading company dropdown:", err);
    }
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

let StaffList = [];

async function loadStaffData(group_insurance_id = 0, savedStaffData = []) {

    let company_id = $("#company_name").val();
    let branch_id = $("#branch_name").val() || [];
    let dept_id = $("#department_name").val() || [];

    let policy_start_date = $("#pol_start_date").val();
    let policy_end_date = $("#pol_end_date").val();

    let master_premium_amount = parseFloat($("#premium_amount").val()) || 0;

    StaffList = [];

    if (!company_id) return;

    let includedStaff = {};

    if (group_insurance_id && savedStaffData.length > 0) {

        savedStaffData.forEach(function (staff) {
            includedStaff[staff.staff_id] = staff;
        });

    }

    let isEditMode = group_insurance_id > 0;
    try {

        const response = await $.ajax({
            url: "api/group_insurance_files/get_insurance_staff.php",
            type: "POST",
            dataType: "json",
            data: {
                company_id: company_id,
                branch_id: branch_id,
                dept_id: dept_id
            }
        });

        StaffList = response || [];

        let tbody = $("#staff_info_table tbody");

        tbody.empty();

        if (StaffList.length === 0) {

            tbody.append(`
                <tr>
                    <td colspan="13" class="text-center">No Staff Found</td>
                </tr>
            `);

            return;
        }

        let totalPremiumAmount = 0;
        let totalStaffCount = 0;

        StaffList.forEach(function (staff, index) {

            let savedStaff = includedStaff[staff.id] || null;

            // Nominee dropdown
            let nomineeOptions = `<option value="">Select Nominee</option>`;

            if (staff.family_members && staff.family_members.length > 0) {

                staff.family_members.forEach(function (family) {

                    nomineeOptions += `
                        <option value="${family.id}"
                            ${savedStaff && savedStaff.nominee_id == family.id ? 'selected' : ''}>
                            ${family.fam_name} (${family.fam_relationship})
                        </option>
                    `;

                });

            } else {

                nomineeOptions += `
                    <option value="" disabled>No Family Members Found</option>
                `;

            }

            let staffStatus = staff.status == 1 ? "Active" : "Inactive";

            // Existing employee: retain saved values
            // New employee: show individual inputs

            let rowPremium = savedStaff
                ? parseFloat(savedStaff.premium_amount) || 0
                : 0;

            let rowPolicyDate = savedStaff
                ? (savedStaff.policy_start_date || policy_start_date)
                : '';

            let policyDateColumn = "";
            let premiumColumn = "";

            if (savedStaff || !isEditMode) {

                // Already included employee
                policyDateColumn = formatDate(rowPolicyDate);

                if (!isEditMode && !savedStaff) {
                    rowPremium = master_premium_amount;
                    rowPolicyDate = policy_start_date;
                    policyDateColumn = formatDate(rowPolicyDate);
                }

                premiumColumn = rowPremium.toFixed(2);

            } else {

                // Employee not yet added: show date input
                policyDateColumn = `
                    <input type="date"
                        class="form-control staff_policy_date"
                        data-staff-id="${staff.id}"
                        min="${policy_start_date}"
                        max="${policy_end_date}"
                        value="">
                `;

                // Employee not yet added: show editable premium input
                premiumColumn = `
                    <input type="number"
                        class="form-control staff_premium_input"
                        data-staff-id="${staff.id}"
                        value=""
                        min="0"
                        step="0.01"
                        placeholder="Premium">
                `;

            }

            let action = "";

            if (!isEditMode) {

                action = "Included";

                totalPremiumAmount += rowPremium;
                totalStaffCount++;

            } else if (savedStaff) {

                action = "Included";

                totalPremiumAmount += rowPremium;
                totalStaffCount++;

            } else {

                action = `
                    <button type="button"
                        class="btn btn-sm btn-success add_insurance_staff"
                        data-staff-id="${staff.id}">
                        Add
                    </button>
                `;

            }

            let row = `
                <tr data-staff-id="${staff.id}"
                    data-included="${savedStaff ? 1 : (!isEditMode ? 1 : 0)}">

                    <td>${index + 1}</td>

                    <td>${staff.staff_name || ''}</td>

                    <td>${staff.branch_name || ''}</td>

                    <td>${staff.department_name || ''}</td>

                    <td>${staff.team_name || ''}</td>

                    <td>${formatDate(staff.joining_date)}</td>

                    <td class="policy_start_date">
                        ${policyDateColumn}
                    </td>

                    <td>${formatDate(staff.relieve_date)}</td>

                    <td>${staffStatus}</td>

                    <td>
                        <select class="form-control nominee_select"
                            data-staff-id="${staff.id}">
                            ${nomineeOptions}
                        </select>
                    </td>

                    <td class="premium_amount">
                        ${premiumColumn}
                    </td>

                    <td>
                        <button type="button"
                            class="btn btn-sm btn-info view_staff_profile"
                            data-staff-id="${staff.id}">
                            View
                        </button>
                    </td>

                    <td class="staff_action">
                        ${action}
                    </td>

                </tr>
            `;

            tbody.append(row);

        });

        // Total row
        tbody.append(`
            <tr class="font-weight-bold total_row">

                <td colspan="10" class="text-right">
                    <strong>Total (${totalStaffCount} Staff)</strong>
                </td>

                <td>
                    <strong>${totalPremiumAmount.toFixed(2)}</strong>
                </td>

                <td colspan="2"></td>

            </tr>
        `);

    } catch (error) {

        console.error("Error loading staff:", error);

        swalError("Error", "Unable to load staff details!");

    }

}

function disableFunction() {
    $("#company_name, #insurance_company, #insurance_name, #insurance_type, #coverage_type, #policy_number, #premium_amount, #emp_contribution, #employer_contribution, #sum_insured, #pol_start_date, #pol_end_date").prop("disabled", true);
    $("#submit_group").prop("disabled", true);
    // Disable multi-select fields
    BranchChoices.disable();
    DepartmentChoices.disable();
}

function formatDate(date) {
    if (!date) return "";
    let parts = date.split("-");
    return `${parts[2]}-${parts[1]}-${parts[0]}`;
}

async function getAgentInfoTable() {
    let group_insurance_id = $("#group_insurance_id").val();
    try {
        let response = await $.ajax({
            url: "api/group_insurance_files/agent_creation_list.php",
            type: "POST",
            data: { group_insurance_id: group_insurance_id },
            dataType: "json",
        });

        var columnMapping = [
            "sno",
            "agent_name",
            "ag_company",
            "ag_designation",
            "contact_number",
            "mailid",
            "ag_remark"
        ];
        appendDataToTable("#agent_info_table", response, columnMapping);
        setdtable("#agent_info_table", "Agent Info List", [[0, "asc"]]);
    } catch (error) {
        console.error("Agent Info Table Error:", error);
    }
}

function getAgentTable() {
    let group_insurance_id = $("#group_insurance_id").val();
    $.post(
        "api/group_insurance_files/agent_creation_list.php",
        { group_insurance_id: group_insurance_id },
        function (response) {
            var columnMapping = [
                "sno",
                "agent_name",
                "ag_company",
                "ag_designation",
                "contact_number",
                "mailid",
                "ag_remark",
                "action"
            ];
            appendDataToTable("#agent_creation_table", response, columnMapping);
            setdtable("#agent_creation_table", "Agent Info List", [[0, "asc"]]);
            $("#ag_form input").val("");
            $("#ag_form textarea").val("");
            $("#ag_form input").css("border", "1px solid #cecece");
            $("#ag_form textarea").css("border", "1px solid #cecece");
        },
        "json",
    );
}

function getAgentDelete(id) {
    let group_insurance_id = $("#group_insurance_id").val();
    $.post(
        "api/group_insurance_files/delete_agent_creation.php",
        { id, group_insurance_id },
        function (response) {
            if (response == "0") {
                swalError("Warning", "Have to maintain atleast one Agent Info");
            } else if (response == "1") {
                swalSuccess("Success", "Agent Info Deleted Successfully!");
                getAgentTable();
            } else {
                swalError("Warning", "Error occur While Delete Agent Info.");
            }
        },
        "json",
    );
}

async function editGroupInsuranceData(id) {
    try {
        const response = await $.post(
            "api/group_insurance_files/group_insurance_data.php",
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
        const ctcData = response.ctc || [];

        $("#group_insurance_id").val(data.id);
        await getCompanyName();
        $("#company_name").val(data.company_id);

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
        $("#insurance_company").val(data.insurance_company);
        $("#insurance_name").val(data.insurance_name);
        $("#insurance_type").val(data.insurance_type);
        $("#coverage_type").val(data.coverage_type);
        $("#policy_number").val(data.policy_number);
        $("#premium_amount").val(data.premium_amount);
        $("#emp_contribution").val(data.emp_contribution);
        $("#employer_contribution").val(data.employer_contribution);
        $("#sum_insured").val(data.sum_insured);
        $("#pol_start_date").val(data.pol_start_date);
        $("#pol_end_date").val(data.pol_end_date);
        $("#submit_group_insurance").prop("disabled", true);
        // Lock master details
        disableFunction();
        calculateInsuranceContribution();

        // Load agent information
        await getAgentInfoTable();

        // Load staff with Included/Add status
        await loadStaffData(id, ctcData);

    } catch (error) {
        console.error("Error in editGroupInsuranceData:", error);
    }
}


async function editStaffProfile(id) {
    try {
        const response = await $.post(
            "api/staff_creation/staff_profile_data.php",
            { id: id },
            null,
            "json"
        );

        if (!response || !response.staff) {
            console.error("No staff data returned.");
            return;
        }

        $("#staff_creation_content").show();
        $(".staff_content").show();
        $("#clear_staff").hide();

        const data = response.staff;

        $("#staff_profile_id").val(id);
        $("#staff_auto_id").val(data.staff_id);
        $("#company_name").val(data.company_id).trigger("change");

        $("#staff_name").val(data.staff_name);
        $("#address").val(data.address);

        await getStateList();
        $("#state").val(data.state);

        await getDistrictList(data.state);
        $("#place").val(data.place);
        $("#district").val(data.district);
        $("#pincode").val(data.pincode);
        $("#dob").val(data.dob);
        $("#age").val(data.age);
        $("#blood_group").val(data.blood_group);
        $("#gender").val(data.gender);
        $("#marital_status").val(data.marital_status).trigger("change");
        $("#spouse_name").val(data.spouse_name);
        $("#anniversary_date").val(data.anniversary_date);
        $("#joining_date").val(data.joining_date);
        $("#relieve_date").val(data.relieve_date);
        $("#notice_period").val(data.notice_period);
        $("#mobile2").val(data.mobile2);
        $("#whatsapp").val(data.whatsapp);
        $("#mobile1").val(data.mobile1);
        $("#staff_mailid").val(data.email);
        $("#instagram").val(data.instagram);
        $("#facebook").val(data.facebook);
        $("#acc_holder_name").val(data.acc_holder_name);
        $("#bank_name").val(data.bank_name);
        $("#acc_number").val(data.acc_number);
        $("#ifsc_code").val(data.ifsc_code);
        $("#bank_branch").val(data.bank_branch);

        let path = "uploads/staff_creation/staff_pic/";
        $("#per_pic").val(data.pic);
        $("#imgshow").attr("src", path + data.pic);

        await getDocumentInfoTable();
        await getFamilyInfoTable();
        await getQualificationInfoTable();
        await getExperienceInfoTable();
        // View-only mode
        $("#staff_creation :input").prop("disabled", true);
        $("#staff_creation button").prop("disabled", true);

    } catch (error) {
        console.error("Error in editStaffProfile:", error);
    }
}
async function getStateList() {
    try {
        const response = await $.ajax({
            url: "api/common_files/get_state_list.php",
            type: "POST",
            dataType: "json",
        });

        let appendStateOption = "<option value=''>Select State</option>";

        $.each(response, function (index, val) {
            appendStateOption += `
                <option value="${val.id}">
                    ${val.state_name}
                </option>
            `;
        });

        $("#state").empty().append(appendStateOption);
    } catch (error) {
        console.error("Error loading state list:", error);
    }
}

async function getDistrictList(state_id) {
    return new Promise((resolve, reject) => {
        $.post(
            "api/common_files/get_district_list.php",
            { state_id },
            function (response) {
                let appendDistrictOption = "";
                appendDistrictOption += "<option value=''>Select District</option>";
                $.each(response, function (index, val) {
                    appendDistrictOption +=
                        "<option value='" + val.id + "'>" + val.district_name + "</option>";
                });
                $("#district").empty().append(appendDistrictOption);
                resolve();
            },
            "json",
        );
    });
}

async function getFamilyInfoTable() {
    let staff_profile_id = $("#staff_profile_id").val();
    try {
        let response = await $.ajax({
            url: "api/staff_creation/family_creation_list.php",
            type: "POST",
            data: { staff_profile_id: staff_profile_id },
            dataType: "json",
        });

        var columnMapping = [
            "sno",
            "fam_name",
            "fam_relationship",
            "fam_dob",
            "fam_age",
            "fam_mem_sts",
            "fam_occupation",
            "fam_mobile",
        ];
        appendDataToTable("#fam_info_table", response, columnMapping);
        setdtable("#fam_info_table", "Family Info List", [[0, "asc"]]);
    } catch (error) {
        console.error("Family Info Table Error:", error);
    }
}

async function getQualificationInfoTable() {
    let staff_profile_id = $("#staff_profile_id").val();
    try {
        let response = await $.ajax({
            url: "api/staff_creation/qualification_creation_list.php",
            type: "POST",
            data: { staff_profile_id: staff_profile_id },
            dataType: "json",
        });

        var columnMapping = [
            "sno",
            "qualification",
            "degree",
            "specialization",
            "college",
            "university",
            "year_of_passing",
        ];
        appendDataToTable("#qual_info_table", response, columnMapping);
        setdtable("#qual_info_table", "Qualification Info List", [[0, "asc"]]);
    } catch (error) {
        console.error("Qualification Info Table Error:", error);
    }
}




async function getExperienceInfoTable() {
    let staff_profile_id = $("#staff_profile_id").val();
    try {
        let response = await $.ajax({
            url: "api/staff_creation/experience_creation_list.php",
            type: "POST",
            data: { staff_profile_id: staff_profile_id },
            dataType: "json",
        });

        var columnMapping = [
            "sno",
            "exp_type",
            "pre_company",
            "pre_designation",
            "work_experience",
            "last_salary",
            "reason_for_leaving",
        ];
        appendDataToTable("#exp_info_table", response, columnMapping);
        setdtable("#exp_info_table", "Experience Info List", [[0, "asc"]]);
        $(".experience").find("input").prop("readonly", false);
    } catch (error) {
        console.error("Experience Info Table Error:", error);
    }
}

async function getDocumentInfoTable() {
    let staff_profile_id = $("#staff_profile_id").val();

    if (staff_profile_id == "") return false;

    try {
        let response = await $.ajax({
            url: "api/staff_creation/document_list.php",
            type: "POST",
            data: { staff_profile_id: staff_profile_id },
            dataType: "json",
        });

        var columnMapping = [
            "sno",
            "doc_name",
            "doc_type",
            "upload",
            "created_date",
            "return_date",
        ];

        appendDataToTable("#doc_info_table", response, columnMapping);
        setdtable("#doc_info_table", "Document Info List", [[0, "asc"]]);
    } catch (error) {
        console.error("Document Table Error:", error);
    }
}

function toggleSpouseField() {
    if ($("#marital_status").val() == "1") {
        // Yes
        $(".spouse-div").show();
    } else {
        $(".spouse-div").hide();
        $("#spouse_name").val("");
    }
}


function getInsuranceDelete(id) {
    $.post(
        "api/group_insurance_files/delete_insurance_creation.php",
        { id },
        function (response) {
            if (response == "1") {
                swalSuccess("Success", "Group Insurance Info Deleted Successfully!");
                getGroupInsuranceTable()
            } else {
                swalError("Warning", "Error occur While Delete Insurance Info.");
            }
        },
        "json",
    );
}

function clearFields() {
    $("#group_insurance")[0].reset();
    $("#group_insurance_id").val('');
    $("#branch_name2").val('');
    $("#department_name2").val('');
    BranchChoices.removeActiveItems();
    BranchChoices.clearStore();
    DepartmentChoices.removeActiveItems();
    DepartmentChoices.clearStore();
    BranchChoices.enable();
    DepartmentChoices.enable();
    $("#staff_info_table tbody").empty();
    $(".insurance_info").hide();
    $("#company_name, #insurance_company, #insurance_name, #insurance_type, #coverage_type, #policy_number, #premium_amount, #emp_contribution, #employer_contribution, #sum_insured, #pol_start_date, #pol_end_date").prop("disabled", false);
    $("#submit_group").prop("disabled", false);
    $("#submit_group_insurance").prop("disabled", false);
    $('#emp_contribution_pct').text('[0%]');
    $('#employer_contribution_pct').text('[0%]');

}

// Optional: update [50%] dynamically if your script loads or changes the percentage
function setContributionPercentageDisplay(pct) {
    $(".contribution-pct-badge").text("[" + pct + "%]");
}


function calculateInsuranceContribution(changedField = '') {
    let premium_amount = parseFloat($('#premium_amount').val()) || 0;
    let emp_contribution = parseFloat($('#emp_contribution').val()) || 0;
    let employer_contribution = parseFloat($('#employer_contribution').val()) || 0;

    // Validate total contribution
    if (emp_contribution + employer_contribution > premium_amount) {
        if (changedField === 'emp') {
            $('#emp_contribution').val('');
            emp_contribution = 0;
        } else if (changedField === 'employer') {
            $('#employer_contribution').val('');
            employer_contribution = 0;
        } else {
            $('#emp_contribution, #employer_contribution').val('');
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

    $('#emp_contribution_pct').text('[' + emp_percentage.toFixed(2) + '%]');
    $('#employer_contribution_pct').text('[' + employer_percentage.toFixed(2) + '%]');

}