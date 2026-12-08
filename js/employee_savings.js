$(document).ready(function () {
  // Add Savings
  $(document).on("click", "#add_savings", function () {
    $(
      "#add_savings, .outer_search_card, .staff_savings_list_content, .edit_content, .effetive_month_content",
    ).hide();
    $("#add_staff_savings_content, #back_btn").show();
    $("#savings_creation .user_info_card").first().show();
    getCompanyList("#company_name");
  });

  // edit Savings to increase and decrease the savings amount
  $(document).on("click", ".edit_savings", async function () {
    let savings_id = $(this).data("id");
    $("#add_savings, .outer_search_card, .staff_savings_list_content").hide();

    $("#add_staff_savings_content").show();
    $("#back_btn, .edit_content, .effetive_month_content").show();

    $("#savings_creation").find(".user_info_card").first().hide();

    editSavings(savings_id);
  });

  // to remove savings amount
  $(document).on("click", ".savingsDeleteBtn", function () {
    var id = $(this).data("id");
    swalConfirm(
      "Delete",
      "Do you want to Delete this Savings amount ?",
      deleteSavingsAmount,
      id,
    );
    return;
  });

  // edit savings amount
  $(document).on("click", ".savingsEditBtn", async function () {
    let eff_mon_id = $(this).data("id");
    console.log("ddd", eff_mon_id);
    let savings_amount = $(this).data("savings_amount");
    let effective_month = $(this).data("effective_month");
    $("#model_effective_month_id").val(eff_mon_id);
    $("#model_savings_amount").val(savings_amount);
    $("#model_effective_month").val(effective_month);
  });

  $(document).on("click", "#back_btn", function () {
    $(
      "#add_staff_savings_content, #back_btn, .edit_content, .effetive_month_content",
    ).hide();
    $("#add_savings, .outer_search_card, .staff_savings_list_content").show();
    $("#savings_creation .user_info_card").first().show();

    $(
      "#company_name, #branch_name, #department_name, #staff_name, #savings_amount, #int_rate_per_annam, #int_rate_per_month, #effective_month",
    ).val("");

    $(
      "#edit_company_name, #edit_branch_name, #edit_department_name, #edit_staff_name, #edit_savings_amount, #edit_int_rate_per_annam, #edit_int_rate_per_month, #edit_effective_month",
    ).val("");

    $("#savings_id").val("");

    let company_id = $("#company_search").val();
    let branch_id = $("#branch_search").val();
    let department_id = $("#department_search").val();

    if (company_id != "" && (branch_id != "" || department_id != "")) {
      getStaffTable(company_id, branch_id, department_id);
    }
  });

  // company on change
  $("#company_name").change(function () {
    let cmpy_id = $(this).val();
    getBranchList(cmpy_id, "#branch_name");
    getDepartmentList(cmpy_id, "#department_name");
    getStaffName(cmpy_id, "", "");
  });

  // outer list search
  $("#company_search").change(function () {
    let cmpy_id = $(this).val();
    getBranchList(cmpy_id, "#branch_search");
    getDepartmentList(cmpy_id, "#department_search");
  });

  // branch on change
  $("#branch_name").change(function () {
    let company_id = $("#company_name").val();
    let dep_id = $("#department_name").val();
    let branch_id = $(this).val();
    if (company_id != "") {
      getStaffName(company_id, branch_id, dep_id);
    }
  });

  // department on change
  $("#department_name").change(function () {
    let company_id = $("#company_name").val();
    let branch_id = $("#branch_name").val();
    let dep_id = $(this).val();
    if (company_id != "") {
      getStaffName(company_id, branch_id, dep_id);
    }
  });

  // submit savings
  $("#submit_employee_savings").click(function (event) {
    event.preventDefault();
    let company_name = $("#company_name").val();
    let staff_name = $("#staff_name").val();
    let savings_amount = $("#savings_amount").val();
    let int_rate_per_annam = $("#int_rate_per_annam").val();
    let int_rate_per_month = $("#int_rate_per_month").val();
    let effective_month = $("#effective_month").val();
    
    var data = [
      "company_name",
      "staff_name",
      "savings_amount",
      "int_rate_per_annam",
      "int_rate_per_month",
      "effective_month",
    ];

    var isValid = true;
    data.forEach(function (entry) {
      var fieldIsValid = validateField($("#" + entry).val(), entry);
      if (!fieldIsValid) {
        isValid = false;
      }
    });

    if (isValid) {
      $.post(
        "api/employee_savings_file/submit_staff_savings.php",
        {
          company_name,
          staff_name,
          savings_amount,
          int_rate_per_annam,
          int_rate_per_month,
          effective_month,
        },
        function (response) {
          if (response === "1") {
            swalSuccess("Success", "Savings Added Successfully!");
            $(
              "#company_name,#branch_name,#department_name,#staff_name,#savings_amount,#int_rate_per_annam,#int_rate_per_month,#effective_month",
            ).val("");
            $("#back_btn").trigger("click");
          } else {
            swalError("Error", "Error Occurred!");
          }
        },
      );
    }
  });

  // submit increase or decrease savings amount
  $("#submit_employee_model_savings").click(function (event) {
    event.preventDefault();
    // Validation
    let model_savings_amount = $("#model_savings_amount").val(); // Remove spaces from department_code
    let model_effective_month = $("#model_effective_month").val();
    let savings_id = $("#savings_id").val();
    let effective_month_id = $("#model_effective_month_id").val();

    var data = ["model_savings_amount", "model_effective_month"];

    var isValid = true;
    data.forEach(function (entry) {
      var fieldIsValid = validateField($("#" + entry).val(), entry);
      if (!fieldIsValid) {
        isValid = false;
      }
    });

    if (isValid) {
      $.post(
        "api/employee_savings_file/submit_savings_month.php",
        {
          model_savings_amount,
          model_effective_month,
          savings_id,
          effective_month_id,
        },
        function (response) {
          if (response === "1") {
            swalSuccess("Success", "Savings Added Successfully!");
            $("#model_savings_amount,#model_effective_month").val("");
            getEffectiveMonthList("#model_effective_month_list");
          } else if (response === "2") {
            swalSuccess("Success", "Savings Updated Successfully!");
            $(
              "#model_savings_amount,#model_effective_month,#model_effective_month_id",
            ).val("");
            getEffectiveMonthList("#model_effective_month_list");
          } else if (response == "3") {
            swalError("Warning", "Effective month already exists");
          } else {
            swalError("Error", "Error Occurred!");
          }
        },
      );
    }
  });

  // Radio Change
  $("#view_staff").on("click", function () {
    let company_id = $("#company_search").val();
    let branch_id = $("#branch_search").val();
    let department_id = $("#department_search").val();

    // Company is compulsory
    if (!company_id) {
      swalError("Warning", "Please Select Company!");
      return;
    }

    // Either Branch OR Department is compulsory
    if (!branch_id && !department_id) {
      swalError("Warning", "Please Select Branch or Department!");
      return;
    }

    getStaffTable(company_id, branch_id, department_id);
  });

  // View Savings Chart
  $(document).on("click", ".savings_chart", function () {
    let savings_id = $(this).data("id");
    let staff_name = $(this).data("name");
    let start_date = $(this).data("start_date");

    $("#savings_staff_name").text(staff_name);
    $("#savings_start_date").text(start_date);

    $("#savings_chary tbody").empty();

    $.ajax({
      url: "api/employee_savings_file/get_savings_chart.php",
      type: "POST",
      data: { savings_id: savings_id },
      dataType: "json",

      success: function (response) {
        if (response.status === "error") {
          swalError("Error", response.message);
          return;
        }

        let records = response.records || [];

        if (records.length === 0) {
          $("#savings_chary tbody").html(`
                      <tr>
                          <td colspan="8" class="text-center">
                              No Savings Records Found
                          </td>
                      </tr>
                  `);
          return;
        }

        let tableRows = "";

        records.forEach(function (row) {
          tableRows += `
                      <tr>
                          <td>${row.sno}</td>
                          <td>${row.display_month}</td>
                          <td>${parseFloat(row.monthly_savings).toFixed(2)}</td>
                          <td>${parseFloat(row.principal_amount).toFixed(2)}</td>
                          <td>${parseFloat(row.total_interest).toFixed(2)}</td>
                          <td>${parseFloat(row.total_amount).toFixed(2)}</td>
                          <td>${parseFloat(row.withdrawal_amount).toFixed(2)}</td>
                          <td>${parseFloat(row.balance_amount).toFixed(2)}</td>
                      </tr>
                  `;
        });

        $("#savings_chary tbody").html(tableRows);
      },

      error: function (xhr, status, error) {
        console.error(xhr.responseText);

        swalError("Error", "Unable to load Savings Chart");
      },
    });
  });

  // Print Savings Chart
  $(document).on("click", "#print_savings_chart", function () {
    let staff_name = $("#savings_staff_name").text();
    let start_date = $("#savings_start_date").text();

    let table = document.getElementById("savings_chary").cloneNode(true);

    let printWindow = window.open("", "_blank");

    if (!printWindow) {
      swalError("Error", "Please allow pop-ups to print the savings chart");
      return;
    }

    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Savings Chart - ${staff_name}</title>

            <style>
                body {
                    font-family: Arial, sans-serif;
                    padding: 20px;
                    color: #000;
                }

                h2 {
                    text-align: center;
                    margin-bottom: 10px;
                }

                .staff-info {
                    text-align: center;
                    margin-bottom: 20px;
                    font-size: 15px;
                }

                table {
                    width: 100%;
                    border-collapse: collapse;
                }

                table, th, td {
                    border: 1px solid #000;
                }

                th, td {
                    padding: 8px;
                    text-align: center;
                    font-size: 12px;
                }

                th {
                    background-color: #f2f2f2;
                }

                @media print {
                    body {
                        margin: 10mm;
                    }

                    table {
                        width: 100%;
                    }

                    tr {
                        page-break-inside: avoid;
                    }
                }
            </style>
        </head>
        <body>

            <h2>Savings Chart</h2>

            <div class="staff-info">
                <strong>Staff Name:</strong> ${staff_name}
                &nbsp;&nbsp;&nbsp;
                <strong>Start Date:</strong> ${start_date}
            </div>

            ${table.outerHTML}

        </body>
        </html>
    `);

    printWindow.document.close();

    printWindow.onload = function () {
      printWindow.focus();
      printWindow.print();
    };
  });
}); //document end

/* --- On Load --- */
$(function () {
  getCompanyList("#company_search");
});

// to get company list
function getCompanyList(selector) {
  $.post(
    "api/attendance_files/get_company_list.php",
    {},
    function (response) {
      $(selector).empty();
      $(selector).append("<option value=''>Select Company Name</option>");

      $.each(response, function (index, val) {
        $(selector).append(
          "<option value='" +
            val["id"] +
            "'>" +
            val["company_name"] +
            "</option>",
        );
      });
    },
    "json",
  );
}

// to get the branch list
function getBranchList(cmpy_id, selector) {
  $.post(
    "api/attendance_files/get_branch_list.php",
    { cmpy_id },
    function (response) {
      $(selector).empty();
      $(selector).append("<option value=''>Select Branch Name</option>");

      $.each(response, function (index, val) {
        $(selector).append(
          "<option value='" +
            val["id"] +
            "'>" +
            val["branch_name"] +
            "</option>",
        );
      });
    },
    "json",
  );
}

async function getDepartmentList(company_id, selector) {
  try {
    const response = await $.ajax({
      url: "api/staff_creation/company_mapped_department.php",
      type: "POST",
      dataType: "json",
      data: {
        company_id: company_id,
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

async function getStaffName(company_id, branch_id, dep_id) {
  try {
    const response = await $.ajax({
      url: "api/employee_savings_file/get_staff_name.php",
      type: "POST",
      data: { company_id, branch_id, dep_id },
      dataType: "json",
      cache: false,
    });

    let dropdown = $("#staff_name");

    dropdown.empty();

    dropdown.append('<option value="">Select Staff Name</option>');

    $.each(response, function (index, item) {
      dropdown.append(`
                <option value="${item.id}">
                    ${item.staff_name}
                </option>
            `);
    });
  } catch (error) {
    console.error(error);

    swalError("Error", "Unable to Fetch Staff Name");
  }
}

function calculateMonthlyInterest(value) {
  value = value.replace(/[^0-9.]/g, "").replace(/(\..*)\./g, "$1");

  if (value.includes(".")) {
    let parts = value.split(".");
    value = parts[0] + "." + parts[1].substring(0, 2);
  }

  document.getElementById("int_rate_per_annam").value = value;

  if (value !== "" && value !== ".") {
    let monthlyRate = parseFloat(value) / 12;

    document.getElementById("int_rate_per_month").value =
      monthlyRate.toFixed(2);
  } else {
    document.getElementById("int_rate_per_month").value = "";
  }
}

function getStaffTable(company_id, branch_id, department_id) {
  let params = {
    company_id: company_id,
    branch_id: branch_id,
    department_id: department_id,
  };
  serverSideTable(
    "#staff_savings_list",
    params,
    "api/employee_savings_file/get_staff_savings_list.php",
    " Staff Savings List",
  );
}

async function editSavings(id) {
  try {
    const response = await $.post(
      "api/employee_savings_file/savings_details.php",
      { id: id },
      null,
      "json",
    );

    if (!response || !response.employee || !response.employee.id) {
      console.error("No employee savings data returned.");
      swalError("Unable to fetch employee savings details");
      return;
    }

    const data = response.employee;

    // Store Savings ID
    $("#savings_id").val(data.id);

    // Company, Branch, Department & Staff
    $("#edit_company_name").val(data.company_name || "");
    $("#edit_branch_name").val(data.branch_name || "");
    $("#edit_department_name").val(data.department_name || "");
    $("#edit_staff_name").val(data.staff_name || "");

    // Savings Details
    $("#edit_savings_amount").val(data.current_savings_amount || "");
    $("#edit_int_rate_per_annam").val(data.int_rate_per_annam || "");
    $("#edit_int_rate_per_month").val(data.int_rate_per_month || "");

    // Effective Month
    $("#edit_effective_month").val(
      data.current_effective_month
        ? data.current_effective_month.substring(0, 7)
        : "",
    );

    // Show Edit Content
    $(
      "#add_savings, .outer_search_card, .staff_savings_list_content, #add_staff_savings_content",
    ).hide();

    $("#add_staff_savings_content").show();
    $("#back_btn, .edit_content, .effetive_month_content").show();

    // Hide Add Savings form
    $("#savings_creation .user_info_card").first().hide();

    // Load Effective Month List
    getEffectiveMonthList("#effective_month_list");
  } catch (error) {
    console.error("Error in Edit Employee Savings:", error);
    swalError("Something went wrong while fetching savings details");
  }
}

// Load Effective Month List
async function getEffectiveMonthList(selector) {
  let id = $("#savings_id").val();
  $(
    "#model_effective_month_id,#model_savings_amount,#model_effective_month",
  ).val("");

  try {
    const response = await $.ajax({
      type: "POST",
      url: "api/employee_savings_file/get_effective_month_list.php",
      data: {
        savings_id: id,
      },
      dataType: "json",
    });

    let tbody = "";

    // Current month (YYYY-MM)
    let currentMonth = new Date().toISOString().substring(0, 7);

    if (response.length > 0) {
      response.forEach((row, index) => {
        let effectiveMonth = row.effective_month
          ? row.effective_month.substring(0, 7)
          : "";

        let formattedMonth = effectiveMonth
          ? new Date(effectiveMonth + "-01").toLocaleString("en-US", {
              month: "short",
              year: "numeric",
            })
          : "";

        tbody += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${row.savings_amount}</td>
                        <td>${formattedMonth}</td>
                `;

        // Action column only for model_effective_month_list
        if (selector === "#model_effective_month_list") {
          if (effectiveMonth >= currentMonth) {
            // Current month and future month: enable actions
            tbody += `
                            <td>
                                <span class="icon-border_color savingsEditBtn"
                                      data-id="${row.id}" data-savings_amount ="${row.savings_amount}" data-effective_month="${row.effective_month.substring(0, 7)}"
                                      style="cursor:pointer;"></span>
                                &nbsp;&nbsp;&nbsp;
                                <span class="icon-delete savingsDeleteBtn"
                                      data-id="${row.id}"
                                      style="cursor:pointer;"></span>
                            </td>
                        `;
          } else {
            // Previous month: disable actions
            tbody += `
                            <td>
                                <span class="icon-border_color" style="color:#ccc; cursor:not-allowed;"></span>
                                &nbsp;&nbsp;&nbsp;
                                <span class="icon-delete" style="color:#ccc; cursor:not-allowed;"></span>
                            </td>
                        `;
          }
        }

        tbody += `</tr>`;
      });
    } else {
      let colspan = selector === "#model_effective_month_list" ? 4 : 3;

      tbody = `
                <tr>
                    <td colspan="${colspan}" class="text-center">No Records Found</td>
                </tr>
            `;
    }

    $(selector + " tbody").html(tbody);
  } catch (error) {
    console.error("Error loading effective month list:", error);
    swalError("Unable to load effective month list");
  }
}

function deleteSavingsAmount(id) {
  $.post(
    "api/employee_savings_file/delete_savings_amount.php",
    { id },
    function (response) {
      if (response == "1") {
        swalSuccess("Success", "Savings Amount Deleted Successfully!");
        getEffectiveMonthList("#model_effective_month_list");
      } else {
        swalError("Warning", "Error occur While Delete Holiday Info.");
      }
    },
    "json",
  );
}
