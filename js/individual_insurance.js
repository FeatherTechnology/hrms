const PolicyHolder = new Choices('#policy_holder', {
    removeItemButton: true,
    noChoicesText: 'No policy holders available',
    allowHTML: true,
    placeholder: true,
    placeholderValue: 'Select Policy Holder',
    shouldSort: false
});
$(document).ready(function () {
    $(document).on("click", "#add_insurance,#back_btn", function () {
        swapTableAndCreation();
        clearFields();
        getCompanyName("#company_name");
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

    $("#company_name").on("change", function () {
        let company_id = $(this).val();
        if (company_id) {
            getBranchList(company_id, "#branch_name,#branch");
            getDepartmentList(company_id, "#department", "");
        } else {
            $("#branch_name")
                .empty()
                .append('<option value="">Select Branch Name</option>');
            $("#department")
                .empty()
                .append('<option value="">Select Department</option>');
        }
        let branch_id = $("#branch_name").val();
        let dept_id = $("#department").val();
        getStaffList(company_id, branch_id, dept_id, "#staff_name");
    });

    $("#branch_search,#department_search").on("change", function () {
        let company_id = $("#company_search").val();
        let branch_id = $("#branch_search").val();
        let dept_id = $("#department_search").val();
        getStaffList(company_id, branch_id, dept_id, "#staff_search");
    });

    //  Change
    $("#branch_name,#department").on("change", function () {
        let company_id = $("#company_name").val();
        let branch_id = $("#branch_name").val();
        let dept_id = $("#department").val();
        getStaffList(company_id, branch_id, dept_id, "#staff_name");
    });

    $("#staff_name").on("change", function () {
        let staff_profile_id = $(this).val();
        getNomineeList(staff_profile_id);
        let coverage_type = $('#coverage_type').val();

        $('#policy_holder').empty().append('<option value="">Select Policy Holder</option>');

        if (staff_profile_id != '' && coverage_type != '') {
            loadPolicyHolder(staff_profile_id, coverage_type);
        }
    });


    $(document).on('change', '#coverage_type', function () {

        let coverage_type = $(this).val();
        let staff_profile_id = $('#staff_name').val();

        // Clear previous selections
        PolicyHolder.clearStore();

        if (coverage_type == '1') {

            // Individual - Single selection
            PolicyHolder.config.maxItemCount = 1;

            if (staff_profile_id != '') {
                loadPolicyHolder(staff_profile_id, coverage_type);
            }

        } else if (coverage_type == '2') {

            // Group - Multiple selection
            PolicyHolder.config.maxItemCount = -1;

            if (staff_profile_id != '') {
                loadPolicyHolder(staff_profile_id, coverage_type);
            }

        } else {
            PolicyHolder.clearStore();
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

    $(document).on('input', '#monthly_deduction', function () {

        let monthly_deduction = parseFloat($(this).val()) || 0;
        let total_deduction = parseFloat($('#total_deduction').val()) || 0;
        if (monthly_deduction > total_deduction) {
            swalError("Warning","Monthly Deduction cannot be greater than Total Deduction");
            $(this).val('');
        }
    });

    // Agent creation
    /////Agent Modal////
    $("#submit_agent").click(function (event) {
        event.preventDefault();
        // Validation

        let insurance_id = $("#insurance_id").val();
        let agent_name = $("#agent_name").val();
        let ag_company = $("#ag_company").val();
        let ag_designation = $("#ag_designation").val();
        let contact_number = $("#contact_number").val();
        let mailid = $("#mailid").val();
        let ag_remark = $("#ag_remark").val();
        let agent_id = $("#agent_id").val();

        var data = ["agent_name", "ag_company", "ag_designation", "contact_number", "mailid", "ag_remark", "insurance_id"];

        var isValid = true;
        data.forEach(function (entry) {
            var fieldIsValid = validateField($("#" + entry).val(), entry);
            if (!fieldIsValid) {
                isValid = false;
            }
        });

        if (isValid) {
            $.post(
                "api/individual_insurance_files/submit_individual_agent.php",
                {
                    insurance_id,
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
            "api/individual_insurance_files/individual_agent_creation_data.php",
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

    $("#submit_insurance").click(function (event) {
        event.preventDefault();

        let company_name = $("#company_name").val();
        let branch_name = $("#branch_name").val() || '';
        let department = $("#department").val() || '';
        let staff_name = $("#staff_name").val();
        let insurance_company = $("#insurance_company").val();
        let insurance_name = $("#insurance_name").val();
        let insurance_type = $("#insurance_type").val();
        let coverage_type = $("#coverage_type").val();
        let policy_holder = $("#policy_holder").val();
        let staff_nominee = $("#staff_nominee").val();
        let policy_number = $("#policy_number").val();
        let data = ["insurance_company", "insurance_name", "policy_holder", "staff_nominee", "staff_name",
            "insurance_type", "coverage_type", "policy_number"
        ];

        let isValid = true;
        data.forEach(function (entry) {
            if (!validateField($("#" + entry).val(), entry)) {
                isValid = false;
            }
        });

        if (company_name == '' && branch_name == '' && department == '') {
            Swal.fire("Warning", "Please select at least one Company, Branch or Department.", "warning");
            return false;
        }

        if (!isValid) return;

        let insuranceDetail = new FormData();

        insuranceDetail.append("company_name", company_name);
        insuranceDetail.append("branch_name", branch_name);
        insuranceDetail.append("department", department);
        insuranceDetail.append("insurance_company", insurance_company);
        insuranceDetail.append("insurance_name", insurance_name);
        insuranceDetail.append("insurance_type", insurance_type);
        insuranceDetail.append("coverage_type", coverage_type);
        insuranceDetail.append("policy_number", policy_number);
        insuranceDetail.append("policy_holder", policy_holder);
        insuranceDetail.append("staff_nominee", staff_nominee);
        insuranceDetail.append("staff_name", staff_name);

        $("#submit_insurance").prop("disabled", true);

        $.ajax({
            url: "api/individual_insurance_files/submit_individual_insurance_info.php",
            type: "POST",
            data: insuranceDetail,
            contentType: false,
            processData: false,
            dataType: "json",

            success: function (response) {
                if (response.result == 1) {
                    $("#insurance_id").val(response.last_id);
                    swalSuccess("Success", "Individual Insurance Added Successfully!");
                    $(".insurance_info").show();

                    getAgentInfoTable();
                    disableFunction()

                } else {
                    swalError("Error", response.message || "Individual Insurance Not Added!");
                    $("#submit_insurance").prop("disabled", false);
                }

            },

            error: function () {
                swalError("Error", "Something went wrong!");
                $("#submit_insurance").prop("disabled", false);
            }
        });
    });

    $("#submit_individual_insurance").click(function (event) {
        event.preventDefault();

        let premium_amount = parseFloat($("#premium_amount").val()) || 0;
        let emp_contribution = parseFloat($("#emp_contribution").val()) || 0;
        let employer_contribution = parseFloat($("#employer_contribution").val()) || 0;
        let sum_insured = $("#sum_insured").val();
        let pol_start_date = $("#pol_start_date").val();
        let pol_end_date = $("#pol_end_date").val();
        let total_deduction = $("#total_deduction").val();
        let monthly_deduction = $("#monthly_deduction").val();
        let deduction_start_month = $("#deduction_start_month").val();
        let company_id = $("#company_search").val();
        let branch_id = $("#branch_search").val();
        let department_id = $("#department_search").val();
        let staff_id = $("#staff_search").val();
        let insurance_id = $("#insurance_id").val();

        let data = [
            "premium_amount", "emp_contribution", "employer_contribution",
            "sum_insured", "pol_start_date", "pol_end_date", "total_deduction", "monthly_deduction", "deduction_start_month"
        ];

        let isValid = true;
        data.forEach(function (entry) {
            if (!validateField($("#" + entry).val(), entry)) {
                isValid = false;
            }
        });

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


        insuranceDetail.append("premium_amount", premium_amount);
        insuranceDetail.append("emp_contribution", emp_contribution);
        insuranceDetail.append("employer_contribution", employer_contribution);
        insuranceDetail.append("sum_insured", sum_insured);
        insuranceDetail.append("pol_start_date", pol_start_date);
        insuranceDetail.append("pol_end_date", pol_end_date);
        insuranceDetail.append("total_deduction", total_deduction);
        insuranceDetail.append("monthly_deduction", monthly_deduction);
        insuranceDetail.append("deduction_start_month", deduction_start_month);
        insuranceDetail.append("insurance_id", insurance_id);
        $("#submit_individual_insurance").prop("disabled", true);

        $.ajax({
            url: "api/individual_insurance_files/submit_individual_info.php",
            type: "POST",
            data: insuranceDetail,
            contentType: false,
            processData: false,
            dataType: "json",

            success: function (response) {
                if (response.result == 1) {
                    swalSuccess("Success", "Individual Insurance Added Successfully!");

                    swapTableAndCreation();
                } else {
                    swalError("Error", response.message || "Individual Insurance Not Added!");
                    $("#submit_individual_insurance").prop("disabled", false);
                }

                if (!company_id  && !staff_id) {
                    getIndividualInsuranceTable(company_id, branch_id, department_id, staff_id);                    
                }
            },

            error: function () {
                swalError("Error", "Something went wrong!");
                $("#submit_individual_insurance").prop("disabled", false);
            }
        });
    });

    $("#view_staff").on("click", function () {

        let company_id = $("#company_search").val();
        let branch_id = $("#branch_search").val();
        let department_id = $("#department_search").val();
        let staff_id = $("#staff_search").val();
        // Either Branch OR Department is compulsory
        if (!company_id && !branch_id && !department_id && !staff_id) {
            swalError("Warning", "Please Select  Company, Branch ,Department & Staff!");
            return;
        }

        getIndividualInsuranceTable(company_id, branch_id, department_id, staff_id);
    });

    $("#marital_status").on("change", function () {
        toggleSpouseField();
    });

    $(document).on("click", ".individualInsuranceDeleteBtn", function () {
        var id = $(this).attr("value");
        swalConfirm(
            "Delete",
            "Do you want to Delete the Insurance Details?",
            getInsuranceDelete,
            id,
        );
        return;
    });

    $(document).on("click", ".staff_profile_view", function () {
        let id = $(this).data("staff-id");
        if (!id) return;

        $(".staff_table_content,.outer_search_card, #insurance_creation_content,#add_insurance").hide();
        $("#staff_creation_content").show();
        editStaffProfile(id);
    });

    $(document).on("click", "#profile_back_btn", function () {
        $(".staff_table_content,.outer_search_card, #add_insurance").show();
        $("#staff_creation_content").hide();
    });

    $("#contact_number").change(function () {
        checkMobileNo($(this).val(), $(this).attr("id"));
    },
    );

    $("#mailid").on("change", function () {
        validateEmail($(this).val(), $(this).attr("id"));
    });

    $(document).on("click", ".individualInsuranceEditBtn", function () {
        let id = $(this).attr("value");
        $("#insurance_id").val(id);
        swapTableAndCreation();
        editIndividualInsuranceData(id);
    });


    // Document end
});

$(function () {
    getCompanyName("#company_search");
});


function getIndividualInsuranceTable(company_id, branch_id, department_id, staff_id) {
  
    let params = {
        company_id: company_id,
        branch_id: branch_id,
        department_id: department_id,
        staff_id: staff_id
    };
    serverSideTable("#staff_list", params, "api/individual_insurance_files/get_individual_insurance_list.php", "Individual Insurance List")
}

function swapTableAndCreation() {
    if ($(".staff_table_content").is(":visible")) {
        $(".staff_table_content").hide();
        $("#add_insurance").hide();
        $(".outer_search_card").hide();
        $("#insurance_creation_content").show();
        $("#back_btn").show();
    } else {
        $(".staff_table_content").show();
        $("#add_insurance").show();
        $(".outer_search_card").show();
        $("#insurance_creation_content").hide();
        $("#back_btn").hide();
    }
}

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

async function getAgentInfoTable() {
    let insurance_id = $("#insurance_id").val();
    try {
        let response = await $.ajax({
            url: "api/individual_insurance_files/individual_agent_creation_list.php",
            type: "POST",
            data: { insurance_id: insurance_id },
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
    let insurance_id = $("#insurance_id").val();
    $.post(
        "api/individual_insurance_files/individual_agent_creation_list.php",
        { insurance_id: insurance_id },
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
    let insurance_id = $("#insurance_id").val();
    $.post(
        "api/individual_insurance_files/delete_individual_agent_creation.php",
        { id, insurance_id },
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


async function loadPolicyHolder(staff_profile_id, coverage_type, selectedValues = []) {
    try {
        let staff_name = $('#staff_name option:selected').text().trim();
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

    // Total Deduction = Employee Contribution
    $('#total_deduction').val(emp_contribution.toFixed(2));
}

function disableFunction() {
    $("#company_name, #insurance_company, #insurance_name, #insurance_type, #coverage_type, #policy_number, #policy_holder,#staff_nominee").prop("disabled", true);
    $("#submit_insurance").prop("disabled", true);
    // Disable multi-select fields
    PolicyHolder.disable();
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

        await getCompanyName('#company_name');
        $("#company_name").val(data.company_id);

        await getBranchList(data.company_id, "#branch_name");
        $("#branch_name").val(data.branch_id);

        await getDepartmentList(data.company_id, "#department", data.department_id);
        $("#department").val(data.department_id);

        // Load staff list before selecting staff
        await getStaffList(
            data.company_id,
            data.branch_id,
            data.department_id,
            "#staff_name"
        );

        $("#staff_name").val(data.staff_id);

        // Set insurance details
        $("#insurance_company").val(data.insurance_company);
        $("#insurance_name").val(data.insurance_name);
        $("#insurance_type").val(data.insurance_type);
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

        $("#policy_number").val(data.policy_number);
        $("#premium_amount").val(data.premium_amount);
        $("#emp_contribution").val(data.emp_contribution);
        $("#employer_contribution").val(data.employer_contribution);
        $("#sum_insured").val(data.sum_insured);
        $("#pol_start_date").val(data.pol_start_date);
        $("#pol_end_date").val(data.pol_end_date);
        $("#total_deduction").val(data.total_deduction);
        $("#monthly_deduction").val(data.monthly_deduction);
        $("#deduction_start_month").val(data.deduction_start_month);

        // Disable submit buttons
        $("#submit_individual_insurance").prop("disabled", true);
        $("#submit_insurance").prop("disabled", true);

        // Lock master details
        $('#individual_insurance_form input, #individual_insurance_form select')
            .prop('disabled', true);

        PolicyHolder.disable();

        // Load agent information
        await getAgentInfoTable();
        calculateInsuranceContribution();

    } catch (error) {
        console.error("Error in editIndividualInsuranceData:", error);
    }
}

function clearFields() {
    $("#individual_insurance_form")[0].reset();
    $("#insurance_id").val('');
    PolicyHolder.removeActiveItems();
    PolicyHolder.clearStore();
    PolicyHolder.enable();
    $(".insurance_info").hide();
    $("#company_name,#branch_name,#department, #insurance_company, #insurance_name, #insurance_type, #coverage_type, #policy_number, #premium_amount, #emp_contribution, #employer_contribution, #sum_insured, #pol_start_date,#staff_nominee,#staff_name,#total_deduction,#monthly_deduction,#deduction_start_month").prop("disabled", false);
    $("#submit_individual_insurance").prop("disabled", false);
    $("#submit_insurance").prop("disabled", false);

    $('#emp_contribution_pct').text('[0%]');
    $('#employer_contribution_pct').text('[0%]');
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

        const data = response.staff;

        $("#staff_profile_id").val(id);
        $("#staff_auto_id").val(data.staff_id);
        $("#company_name").val(data.company_id).trigger("change");

        $("#stf_name").val(data.staff_name);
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
        "api/individual_insurance_files/delete_individual_insurance_creation.php",
        { id },
        function (response) {
            if (response == "1") {
                swalSuccess("Success", "Individual Insurance Info Deleted Successfully!");
                getIndividualInsuranceTable()
            } else {
                swalError("Warning", "Error occur While Delete Individual Insurance Info.");
            }
        },
        "json",
    );
}