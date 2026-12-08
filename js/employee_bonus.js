$(document).ready(function () {

    $("#add_bonus,#back_btn").click(async function () {
        swapTableAndCreation();
        resetBonusSettingsForm();
        clearBonusForm()
        await getCompanyName("#cmpny_name");
    });

    $(document).on("click", "#view_btn", function () {
        let company_id = $("#company_name").val();
        let bonus_id = $("#cmpy_bonus_name").val();

        if (company_id && bonus_id) {
            $(".outer_search_card").show();
            $("#bonus_settings").show();

            $("#bonus_table").hide();

            getBranchList(company_id, "#branch_search");
            getDepartmentList(company_id, "#department_search", "");
            getDesignationList(company_id, "");

            $("#branch_search").val("");
            $("#department_search").val("");
            $("#team_search").val("");
            $("#designation_search").val("");

            loadSavedBonus(company_id, bonus_id);
        } else {
            $(".outer_search_card").hide();
            $("#bonus_table").hide();
             $("#bonus_settings").hide();
            swalError("Warning", "Please Select All the Fields");
        }
    });


    $(document).on("click", "#view_staff", function () {

        let company_id = $("#company_name").val();
        let bonus_id = $("#cmpy_bonus_name").val();

        if (!company_id || !bonus_id) {
            swalError("Warning", "Please Select Company and Bonus Name");
            return;
        }

        loadSavedBonus(company_id, bonus_id);
    });


    $("#company_name").on("change", function () {
        let cmpny_name = $(this).val();

        if (cmpny_name) {
            getBonusName(cmpny_name);
        } else {
            $("#cmpy_bonus_name").empty().append('<option value="">Select Bonus Name</option>');
        }
    });

    $("#department_search").on("change", function () {
        let dept_id = $(this).val();
        if (dept_id) {
            getTeamList(dept_id, "");
        } else {
            $("#team_search").empty().append('<option value="">Select Team</option>');
        }
    });

    $(document).on("input", ".approved_bonus_input", function () {

        let totalApprovedBonus = 0;

        $(".approved_bonus_input").each(function () {
            totalApprovedBonus += Number($(this).val()) || 0;
        });

        $("#total_approved_bonus_footer").text(totalApprovedBonus.toFixed(2));
    });



    $("#submit_bonus").on("click", function () {

        // Validate required form fields
        var data = ["cmpny_name", "bonus_name", "from_month", "to_month", "bonus_percentage", "probation_period", "staff_status"];
        var isFormValid = true;

        data.forEach(function (entry) {
            var fieldIsValid = validateField($("#" + entry).val(), entry);

            if (!fieldIsValid) {
                isFormValid = false;
            }
        });

        if (!isFormValid) {
            return;
        }

        if (bonusStaffData.length === 0) {
            Swal.fire("Warning", "No staff records available", "warning");
            return;
        }

        let approvedData = [];
        let isValid = true;

        $(".approved_bonus_input").each(function () {

            let staffId = $(this).data("staff-id");
            let inputValue = $(this).val();

            if (inputValue === "" || inputValue === null || inputValue === undefined) {
                isValid = false;
                $(this).addClass("is-invalid");
                return false;
            }

            let approvedBonus = Number(inputValue);

            if (isNaN(approvedBonus) || approvedBonus < 0) {
                isValid = false;
                $(this).addClass("is-invalid");
                return false;
            }

            $(this).removeClass("is-invalid");

            let staff = bonusStaffData.find(function (item) {
                return Number(item.id) === Number(staffId);
            });

            if (staff) {
                approvedData.push({
                    staff_profile_id: staff.id,
                    total_earned: staff.total_earned,
                    earned_bonus: staff.earned_bonus,
                    approved_bonus: approvedBonus
                });
            }
        });

        if (!isValid) {
            Swal.fire(
                "Warning",
                "Please enter an approved bonus for every employee. Enter 0 if no bonus is approved.",
                "warning"
            );
            return;
        }

        let totalEarnedBonus = approvedData.reduce(function (sum, item) {
            return sum + Number(item.earned_bonus || 0);
        }, 0);

        let totalApprovedBonus = approvedData.reduce(function (sum, item) {
            return sum + Number(item.approved_bonus || 0);
        }, 0);

        let payload = {
            company_id: $("#cmpny_name").val(),
            bonus_name: $("#bonus_name").val().trim(),
            from_month: $("#from_month").val(),
            to_month: $("#to_month").val(),
            bonus_percentage: $("#bonus_percentage").val(),
            probation_period: $("#probation_period").val(),
            staff_status: $("#staff_status").val(),
            staff: approvedData
        };

        Swal.fire({
            title: "Confirm Bonus Submission",
            html: `
            <div style="text-align:center; font-size:16px; line-height:1.8;">
                <p><strong>Total Earned Bonus:</strong> ${moneyFormatIndia(Number(totalEarnedBonus).toFixed(2))}</p>
                <p><strong>Total Approved Bonus:</strong> ${moneyFormatIndia(Number(totalApprovedBonus).toFixed(2))}</p>
                <p style="margin-top:15px;">Do you want to submit these bonus details?</p>
            </div>
        `,
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Submit",
            cancelButtonText: "Cancel",
            confirmButtonColor: "#7066e0",
            cancelButtonColor: "#6c757d",
            width: "500px"
        }).then(function (response) {

            if (!response.isConfirmed) return;

            $.ajax({
                url: "api/bonus_files/submit_bonus.php",
                type: "POST",
                data: {
                    bonus_data: JSON.stringify(payload)
                },
                dataType: "json",
                success: function (response) {
                    if (response.status === "success") {
                        Swal.fire("Success", response.message, "success");
                        swapTableAndCreation()
                    } else {
                        Swal.fire("Error", response.message, "error");
                    }
                },
                error: function () {
                    Swal.fire("Error", "Unable to save bonus details", "error");
                }
            });
        });
    });




    // Document End
})

$(function () {
    getCompanyName("#company_name");
});

function swapTableAndCreation() {
    if ($(".employee_bonus_content").is(":visible")) {
        $(".employee_bonus_content").hide();
        $("#bonus_settings").show();
        $("#add_bonus").hide();
        $(".outer_search_card").hide();
        $("#bonus_table").hide();
        $("#back_btn").show();
    } else {
        $("#bonus_settings").hide();
        $("#add_bonus").show();
        $(".outer_search_card").hide();
        $("#bonus_table").hide();
        $(".employee_bonus_content").show();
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


function formatBonusMonth(month) {
    if (!month) return "";

    let parts = month.split("-");
    let year = parts[0];
    let monthIndex = parseInt(parts[1], 10) - 1;

    let monthName = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

    return monthName[monthIndex] + " " + year;
}

async function getBonusName(company_id) {
    return new Promise((resolve, reject) => {
        $.post(
            "api/bonus_files/get_bonus_name.php",
            { company_id: company_id },
            function (response) {
                let dropdown = $('#cmpy_bonus_name');
                dropdown.empty();
                dropdown.append('<option value="">Select Bonus Name</option>');

                $.each(response, function (index, item) {
                    let fromMonth = formatBonusMonth(item.from_month);
                    let toMonth = formatBonusMonth(item.to_month);

                    dropdown.append(
                        `<option value="${item.id}">${item.bonus_name} (${fromMonth} - ${toMonth})</option>`
                    );
                });

                resolve();
            },
            "json"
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
async function getDesignationList(company_id, selected_designation = "") {
    try {
        const response = await $.ajax({
            url: "api/staff_creation/company_mapped_designation.php",
            type: "POST",
            dataType: "json",
            data: {
                company_id: company_id,
                selected_designation: selected_designation,
            },
        });

        let designationOption = '<option value="">Select Designation</option>';

        $.each(response, function (index, val) {
            designationOption += `
                <option 
                    value="${val.id}"
                    data-level="${val.designation_level}">
                    ${val.designation}
                </option>
            `;
        });

        $("#designation_search").empty().append(designationOption);
    } catch (error) {
        console.error("Error loading Designation list:", error);
    }
}

async function getTeamList(dep_id, selected_team = "") {
    let company_id = $("#company_name").val();

    try {
        const response = await $.ajax({
            url: "api/staff_creation/company_mapped_team.php",
            type: "POST",
            dataType: "json",
            data: {
                dep_id: dep_id,
                company_id: company_id,
                selected_team: selected_team,
            },
        });

        let teamOption = '<option value="">Select Team</option>';

        $.each(response, function (index, val) {
            teamOption += `
                <option value="${val.id}">
                    ${val.team_name}
                </option>
            `;
        });

        $("#team_search").empty().append(teamOption);
    } catch (error) {
        console.error("Error loading Team list:", error);
    }
}

let bonusStaffData = [];
let bonusMonths = [];

$("#bonus_settings_form").on("submit", function (e) {
    e.preventDefault();

    let company_id = $("#cmpny_name").val();
    let bonus_name = $("#bonus_name").val().trim();
    let from_month = $("#from_month").val();
    let to_month = $("#to_month").val();
    let bonus_percentage = $("#bonus_percentage").val();
    let probation_period = $("#probation_period").val();
    let staff_status = $("#staff_status").val();

    var data = ["cmpny_name", "bonus_name", "from_month", "to_month", "bonus_percentage", "probation_period", "staff_status"];
    var isValid = true;
    data.forEach(function (entry) {
        var fieldIsValid = validateField($("#" + entry).val(), entry);
        if (!fieldIsValid) {
            isValid = false;
        }
    });


    if (from_month > to_month) {
        Swal.fire("Warning", "From Month should not be greater than To Month", "warning");
        return;
    }
    if (isValid) {
        $.ajax({
            url: "api/bonus_files/get_bonus_staff.php",
            type: "POST",
            dataType: "json",
            data: {
                company_id: company_id,
                from_month: from_month,
                to_month: to_month,
                bonus_percentage: bonus_percentage,
                probation_period: probation_period,
                staff_status: staff_status
            },
            success: function (response) {
                bonusMonths = response.months || [];
                bonusStaffData = response.staff || [];

                generateBonusTable();

                $("#bonus_table").show();
            },
            error: function () {
                Swal.fire("Error", "Unable to fetch bonus details", "error");
            }
        });
    }
});

function formatBonusDate(date) {
    if (!date || date === "0000-00-00") return "-";

    let parts = date.split("-");
    if (parts.length !== 3) return date;

    return parts[2] + "-" + parts[1] + "-" + parts[0];
}

function formatBonusMonth(month) {
    let parts = month.split("-");
    let date = new Date(Number(parts[0]), Number(parts[1]) - 1, 1);

    return date.toLocaleString("en-US", {
        month: "short",
        year: "numeric"
    });
}

function escapeBonusHtml(value) {
    return $("<div>").text(value ?? "").html();
}

function generateBonusTable() {
     if ($.fn.DataTable.isDataTable("#bonus_creation_table")) {
        $("#bonus_creation_table").DataTable().destroy();
    }

    let head = `
        <tr>
            <th>S.No</th>
            <th>Staff Name</th>
            <th>Branch</th>
            <th>Department</th>
            <th>Team</th>
            <th>Designation</th>
            <th>Joining Date</th>
    `;

    bonusMonths.forEach(function (month) {
        head += `<th>${formatBonusMonth(month)}</th>`;
    });

    head += `
            <th>Total Earned</th>
            <th>Earned Bonus</th>
            <th>Approved Bonus</th>
        </tr>
    `;

    $("#bonus_table_head").html(head);

    let body = "";
    let totalEarnedFooter = 0;
    let totalEarnedBonusFooter = 0;
    let totalApprovedBonusFooter = 0;

    $.each(bonusStaffData, function (index, staff) {

        let occupation = staff.occupation || {};
        let branch = occupation.branch_name ?? "-";
        let department = occupation.department_name ?? "-";
        let team = occupation.team_name ?? "-";
        let designation = occupation.designation_name ?? "-";

        let rowTotalEarned = 0;
        let rowEarnedBonus = 0;

        body += `
            <tr data-staff-id="${staff.id}">
                <td>${index + 1}</td>
                <td>${escapeBonusHtml(staff.staff_name)}</td>
                <td>${escapeBonusHtml(branch)}</td>
                <td>${escapeBonusHtml(department)}</td>
                <td>${escapeBonusHtml(team)}</td>
                <td>${escapeBonusHtml(designation)}</td>
                <td>${formatBonusDate(staff.joining_date)}</td>
        `;

        bonusMonths.forEach(function (month) {

            let monthData = staff.monthly_data[month] || {
                earning: 0,
                bonus: 0
            };

            let earning = Number(monthData.earning || 0);
            let bonus = Number(monthData.bonus || 0);

            rowTotalEarned += earning;
            rowEarnedBonus += bonus;

            body += `
                <td class="text-right">
                    ${earning.toFixed(2)}
                </td>
            `;
        });

        totalEarnedFooter += rowTotalEarned;
        totalEarnedBonusFooter += rowEarnedBonus;

        body += `
            <td class="text-right staff_total_earned">
                ${rowTotalEarned.toFixed(2)}
            </td>
            <td class="text-right staff_earned_bonus">
                ${rowEarnedBonus.toFixed(2)}
            </td>
            <td>
                <input type="number"
                    class="form-control approved_bonus_input text-right"
                    data-staff-id="${staff.id}"
                    value="0"
                    min="0"
                    step="0.01">
            </td>
        </tr>
        `;
    });

    $("#bonus_table_body").html(body);

    let foot = `
        <tr>
            <th colspan="${7 + bonusMonths.length}" class="text-right">
                Total
            </th>
            <th id="total_earned_footer" class="text-right">
                ${totalEarnedFooter.toFixed(2)}
            </th>
            <th id="total_earned_bonus_footer" class="text-right">
                ${totalEarnedBonusFooter.toFixed(2)}
            </th>
            <th id="total_approved_bonus_footer" class="text-right">
                ${totalApprovedBonusFooter.toFixed(2)}
            </th>
        </tr>
    `;

    $("#bonus_table_foot").html(foot);
    $("#submit_bonus").show();
}

function clearBonusForm() {
    $("#bonus_settings_form input").not(".choices__input").css("border", "1px solid #cecece");
    $("#bonus_settings_form select").css("border", "1px solid #cecece");
    $("#bonus_settings_form").find("input").val("");
    $("#bonus_settings_form").find("select").val("");
    $("#company_name, #cmpy_bonus_name").val("");

}

function loadSavedBonus(company_id, bonus_id) {
    $.ajax({
        url: "api/bonus_files/get_saved_bonus_details.php",
        type: "POST",
        dataType: "json",
        data: {
            company_id: company_id,
            bonus_id: bonus_id,
            branch_id: $("#branch_search").val(),
            department_id: $("#department_search").val(),
            team_id: $("#team_search").val(),
            designation_id: $("#designation_search").val()
        },
        success: function (response) {
            if (response.status === "success") {
                if (response.bonus) {
                    let bonus = response.bonus;

                    getCompanyName("#cmpny_name")
                        .then(function () {
                            $("#cmpny_name").val(String(bonus.company_id)).trigger("change");

                            $("#bonus_name").val(bonus.bonus_name);
                            $("#from_month").val(bonus.from_month);
                            $("#to_month").val(bonus.to_month);
                            $("#bonus_percentage").val(bonus.bonus_percentage);
                            $("#probation_period").val(bonus.probation_period);
                            $("#staff_status").val(bonus.staff_status);

                            $("#cmpny_name, #bonus_name, #from_month, #to_month, #bonus_percentage, #probation_period, #staff_status")
                                .prop("disabled", true);

                            $("#view_bonus").hide();
                        })
                        .catch(function (error) {
                            console.error("Company dropdown error:", error);
                            Swal.fire("Error", "Unable to load company name", "error");
                        });
                }

                bonusStaffData = response.staff || [];
                bonusMonths = response.months || [];

                generateSavedBonusTable();
                $("#bonus_table").show();
            } else {
                bonusStaffData = [];
                $("#bonus_table").hide();
                Swal.fire("Warning", response.message, "warning");
            }
        },
        error: function (xhr) {
            console.error(xhr.responseText);
            Swal.fire("Error", "Unable to fetch saved bonus details", "error");
        }
    });
}


function generateSavedBonusTable() {

    if ($.fn.DataTable.isDataTable("#bonus_creation_table")) {
        $("#bonus_creation_table").DataTable().destroy();
    }

    let head = `
        <tr>
            <th>S.No</th>
            <th>Staff Name</th>
            <th>Branch</th>
            <th>Department</th>
            <th>Team</th>
            <th>Designation</th>
            <th>Joining Date</th>
    `;

    bonusMonths.forEach(function (month) {
        head += `<th>${formatBonusMonth(month)}</th>`;
    });

    head += `
            <th>Total Earned</th>
            <th>Earned Bonus</th>
            <th>Approved Bonus</th>
        </tr>
    `;

    $("#bonus_table_head").html(head);

    let body = "";
    let totalEarned = 0;
    let totalEarnedBonus = 0;
    let totalApprovedBonus = 0;

    $.each(bonusStaffData, function (index, staff) {

        totalEarned += Number(staff.total_earned || 0);
        totalEarnedBonus += Number(staff.earned_bonus || 0);
        totalApprovedBonus += Number(staff.approved_bonus || 0);

        body += `
            <tr>
                <td>${index + 1}</td>
                <td>${escapeBonusHtml(staff.staff_name)}</td>
                <td>${escapeBonusHtml(staff.branch_name || "-")}</td>
                <td>${escapeBonusHtml(staff.department_name || "-")}</td>
                <td>${escapeBonusHtml(staff.team_name || "-")}</td>
                <td>${escapeBonusHtml(staff.designation_name || "-")}</td>
                <td>${formatBonusDate(staff.joining_date)}</td>
        `;

        bonusMonths.forEach(function (month) {
            let monthData = staff.monthly_data && staff.monthly_data[month]
                ? staff.monthly_data[month]
                : { earning: 0, bonus: 0 };

            body += `
                <td class="text-right">
                    ${Number(monthData.earning || 0).toFixed(2)}
                </td>
            `;
        });

        body += `
                <td class="text-right">${Number(staff.total_earned || 0).toFixed(2)}</td>
                <td class="text-right">${Number(staff.earned_bonus || 0).toFixed(2)}</td>
                <td class="text-right">${Number(staff.approved_bonus || 0).toFixed(2)}</td>
            </tr>
        `;
    });

    $("#bonus_table_body").html(body);

    let foot = `
        <tr>
            <th colspan="${7 + bonusMonths.length}" class="text-right">Total</th>
            <th class="text-right">${moneyFormatIndia(Number(totalEarned).toFixed(2))}</th>
            <th class="text-right">${moneyFormatIndia(Number(totalEarnedBonus).toFixed(2))}</th>
            <th class="text-right">${moneyFormatIndia(Number(totalApprovedBonus).toFixed(2))}</th>
        </tr>
    `;

    $("#bonus_table_foot").html(foot);

    $("#submit_bonus").hide();

    // Initialize DataTable with Excel export
    setdtable(
        "#bonus_creation_table",
        "Bonus Details",
        []
    );
}
function resetBonusSettingsForm() {
    $("#bonus_settings_form")[0].reset();

    $("#cmpny_name, #bonus_name, #from_month, #to_month, #bonus_percentage, #probation_period, #staff_status")
        .prop("disabled", false);

    $("#view_bonus").show();
}