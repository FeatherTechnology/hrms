$(document).ready(function () {
  // Initially disable all editable sections
  disableAllSections();

  // Hide form initially
  $("#promotion_transfer_content").hide();
  $("#back_btn").hide();

  // Common Button Click
  $(".staff_status_btn").click(function () {
    // Show form
    $("#promotion_transfer_content").show();
    // Hide list
    $(".promotion_transfer_table_content").hide();
    $(".outer_search_card").hide();
    $(".outer_status_card").hide();
    // Show back button
    $("#back_btn").show();
    // Disable everything first
    disableAllSections();
  });

  $(".promo_status").click(async function () {
    await editStaffProfile();
    enablePromotionSection();
  });

  $(".trans_status").click(async function () {
    await editStaffProfile();
    enableTransferSection();
  });

  $(".inc_status").click(async function () {
    await editStaffProfile();
    enableIncrementSection();
  });

  // Back Button
  $("#back_btn").click(function () {
    $("#promotion_transfer_content").hide();

    $(".promotion_transfer_table_content").show();
    $(".outer_search_card").show();
    $(".outer_status_card").show();

    $("#back_btn").hide();

    disableAllSections();
    $("input[name='action_type']").prop("checked", false);
  });

  // Company Change
  $("#company_search").on("change", function () {
    let company_id = $(this).val();
    let branch_id = $("#branch_search").val();
    let dept_id = $("#department_search").val();
    let status = $("#status_search").val();
    if (company_id) {
      getBranchList(company_id, "#branch_search");
      getDepartmentList(company_id, "#department_search", "");
      getStaffList(company_id,branch_id, dept_id, status);
    } else {
      $("#branch_search")
        .empty()
        .append('<option value="">Select Branch Name</option>');
      $("#department_search")
        .empty()
        .append('<option value="">Select Department</option>');
         $("#staff_search").html('<option value="">Select Staff Name</option>');
    }
  });

  // BRanch Change
  $("#branch_search").on("change", function () {
    let company_id = $("#company_search").val();
    let branch_id = $("#branch_search").val();
    let dept_id = $("#department_search").val();
    let status = $("#status_search").val();
    getStaffList(company_id,branch_id, dept_id, status);
  });

  // Department Change
  $("#department_search").on("change", function () {
    let company_id = $("#company_search").val();
    let branch_id = $("#branch_search").val();
    let dept_id = $("#department_search").val();
    let status = $("#status_search").val();
    getStaffList(company_id,branch_id, dept_id, status);
  });

  // Status Change
  $("#status_search").on("change", function () {
    let company_id = $("#company_search").val();
    let branch_id = $("#branch_search").val();
    let dept_id = $("#department_search").val();
    let status = $("#status_search").val();

    getStaffList(company_id,branch_id, dept_id, status);
  });

 
$("#view_staff").on("click", function () {

    let company_id    = $("#company_search").val();
    let branch_id     = $("#branch_search").val();
    let department_id = $("#department_search").val();
    let status        = $("#status_search").val();
    let staff_id      = $("#staff_search").val();

    // Company is compulsory
    if (!company_id) {
        swalError("Warning", "Please Select Company!");
        return;
    }

    // Either Branch OR Department is compulsory
    // if (!branch_id && !department_id) {
    //     swalError("Warning", "Please Select Branch or Department!");
    //     return;
    // }

    // Status is compulsory
    if (!status) {
        swalError("Warning", "Please Select Status!");
        return;
    }

    // Staff is compulsory
    if (!staff_id) {
        swalError("Warning", "Please Select Staff Name!");
        return;
    }

    // Show/Hide status card
    if (status == "1") {
        $(".outer_status_card").show();
    } else {
        $(".outer_status_card").hide();
    }
    getStaffInfo();

    // Load staff table
    getStaffTable(company_id,status,department_id,staff_id,branch_id);
});


  // $("#designation").on("change", async function () {
  //   let selectedLevel = parseInt(
  //     $("#designation option:selected").data("level"),
  //   );
  //   let company_id = $("#company_name").val();
  //   // await getReportingPerson(company_id, selectedLevel);
  // });

  $(document).on("input", ".ctc_amount", function () {
    let totalCTC = parseFloat($("#total_ctc").val().replace(/,/g, "")) || 0;

    if (totalCTC <= 0) {
      swalError("Warning", "Please Enter Total CTC First");
      $(this).val("");
      return false;
    }

    let currentAmount = parseFloat($(this).val().replace(/,/g, "")) || 0;
    let category = $(this).closest("tr").find("td:eq(3)").text().trim();

    let percentage = 0;
    // Only Salary rows calculate %
    if (category == "Salary") {
      percentage = (currentAmount / totalCTC) * 100;
            $(this).closest("tr").find(".ctc_percentage").val(percentage.toFixed(2) + " %");
    } else {
      // Reimbursement no %
     $(this).closest("tr").find(".ctc_percentage").val("0 %");
    }

    calculateTotals($(this));
  });

  // $("#staff_type").on("change", function () {
  //   toggleReportingField();
  // });

  // $("#branch_admin").on("change", function () {
  //   toggleBranchField();
  // });

  $("#department").on("change", function () {
    let dept_id = $(this).val();
    if (dept_id) {
      getTeamList(dept_id, "");
    } else {
      $("#team").empty().append('<option value="">Select Team</option>');
    }
  });

  $("#submit_staff_data").click(async function (event) {
    event.preventDefault();
    let company_id = $("#company_search").val();
    let status = $("#status_search").val();
    let department_id = $("#department_search").val();
    let branch_id = $("#branch_search").val();
    let id = $("#staff_search").val();
    // Selected Status
    let occ_status = $(".staff_status_btn.active").data("value");
    // Common Fields
    let company_name = $("#company_name").val();
    let effective_date = $("#effective_date").val();
    let staff_id = $("#staff_auto_id").val();
    let staff_type = $("#staff_type").val();
    let data = ["company_name", "effective_date"];
    let occStatusText = "";
    // Promotion
    if (occ_status == 1) {
      occStatusText = "Promotion";
      data.push("designation");
      // if ($("#staff_type").val() != "1") {
      //   data.push("reporting_person");
      // }
    }
    // Transfer
    else if (occ_status == 2) {
      occStatusText = "Transfer";
      data.push("branch_name", "department", "team");
      // if ($("#branch_admin").val() == "1") {
      //   data.push("branch");
      // }
    }
    // Increment
    else if (occ_status == 3) {
      occStatusText = "Increment";
      data.push("total_ctc");
      data.push("pt_available");
      data.push("esi_available");
      data.push("pf_available");
    }

    //    GET CTC DETAILS
    let ctcDetails = [];
    if (occ_status == 3) {
      let totalCTC = parseFloat($("#total_ctc").val().replace(/,/g, "")) || 0;

      let tableTotalAmount = 0;
      let salaryTotalAmount = 0;

      let ctcRowCount = $("#ctc_info_table tbody tr").length;

      if (ctcRowCount == 0) {
        swalError("Warning", "Please Fill CTC Info Table!");
        return false;
      }

      $("#ctc_info_table tbody tr").each(function () {
        let amount =
          parseFloat($(this).find(".ctc_amount").val().replace(/,/g, "")) || 0;
        let category = $(this).find("td:eq(3)").text().trim();

        tableTotalAmount += amount;

        // Only Salary Components
        if (category == "Salary") {
          salaryTotalAmount += amount;
        }
      });

      // Salary components must equal Total CTC
      if (salaryTotalAmount != totalCTC) {
        swalError(
          "Warning",
          "Salary Components Total Must Be Equal to Total CTC!",
        );

        return false;
      }

      $("#ctc_info_table tbody tr").each(function () {
        let ctc_id = $(this).find(".ctc_id").val();
        let ctc_amount =
          $(this).find(".ctc_amount").val().replace(/,/g, "") || 0;
        let ctc_percentage = $(this).find(".ctc_percentage").val();
        ctcDetails.push({
          ctc_id: ctc_id,
          ctc_amount: ctc_amount,
          ctc_percentage: ctc_percentage,
        });
      });
    }
    let isValid = true;
    data.forEach(function (entry) {
      let fieldIsValid = validateField($("#" + entry).val(), entry);
      if (!fieldIsValid) {
        isValid = false;
      }
    });

    let branch_name = $("#branch_name").val();
    let department = $("#department").val();
    let team = $("#team").val();
    let designation = $("#designation").val();
    let pt_available = $("#pt_available").val();
    let esi_available = $("#esi_available").val();
    let pf_available = $("#pf_available").val();
    // let staff_pf_limit = $("#staff_pf_limit").val();

    // if (pf_available == 1 && (!staff_pf_limit || staff_pf_limit <= 0)) {
    //     swalError("Warning", "Please Enter Staff PF Limit!");
    //     $("#staff_pf_limit").focus();
    //     return false;
    // }
    let off_type = $("#off_type").val();
    let total_ctc = $("#total_ctc").val().replace(/,/g, "");
    let annual_ctc = parseFloat(total_ctc || 0) * 12;
    let staff_profile_id = $("#staff_profile_id").val();
    let total_ctc_amount = $("#total_ctc_amount").val();

    if (isValid) {
      let postData = {
        occ_status: occ_status,
        company_name: company_name,
        effective_date: effective_date,
        branch_name: branch_name,
        department: department,
        team: team,
        designation: designation,
        off_type: off_type,
        pt_available:pt_available,
        esi_available:esi_available,
        pf_available:pf_available,
        // staff_pf_limit: staff_pf_limit,
        total_ctc: total_ctc,
        annual_ctc: annual_ctc,
        staff_id: staff_id,
        staff_type: staff_type,
        staff_profile_id: staff_profile_id,
        total_ctc_amount: total_ctc_amount,
      };

      // Send CTC only for Increment
      if (occ_status == 3) {
        postData.ctcDetails = JSON.stringify(ctcDetails);
      }
      swalConfirm(
        "Are you sure?",
        `Do you want to submit this ${occStatusText}?`,
        async function () {
          $("#submit_staff_data").attr("disabled", true);

          try {
            const response = await $.post(
              "api/promotion_transfer/submit_staff_data.php",
              postData,
            );

            let result = JSON.parse(response);

            if (result.result == "1") {
              swalSuccess("Success", "Submitted Successfully!");

              getStaffTable(company_id, status, department_id, id,branch_id);

              $("#promotion_transfer_content").hide();
              $(".promotion_transfer_table_content").show();
              $(".outer_search_card").show();
              $(".outer_status_card").show();
              $("#back_btn").hide();
              $("input[name='action_type']").prop("checked", false);
            } else {
              swalError("Error", "Something Went Wrong");
            }
          } catch (error) {
            console.error(error);
            swalError("Error", "Ajax Error Occurred");
          } finally {
            $("#submit_staff_data").attr("disabled", false);
          }
        },
      );
    }
  });

  // Active Button Class
  $(".staff_status_btn").click(function () {
    $(".staff_status_btn").removeClass("active");

    $(this).addClass("active");
  });
  $(".ctc_chart").click(function () {

    let staff_id = $(this).attr("data-staff-id");
    getIncrementHistory(staff_id);
    
  });

  $("#total_ctc").on("input", function () {
    let monthly_ctc = parseFloat($(this).val()) || 0;

    let annual_ctc = monthly_ctc * 12;

    $("#annual_ctc").val(moneyFormatIndia(annual_ctc));
  });
}); // Document End

$(function () {
  getCompanyName("#company_search");
});

function getStaffTable(company_id, status, department_id, staff_id,branch_id) {

  let params = {
    company_id: company_id,
    status: status,
    department_id: department_id,
    staff_id: staff_id,
    branch_id:branch_id,
    screen :""
  };
  serverSideTable(
    "#promotion_transfer_table",
    params,
    "api/promotion_transfer/get_staff_list.php",
    "Staff List",
  );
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

async function getStaffList(company_id, branch_id,dept_id, status) {
  // Validation
  if (company_id == "" || status == "") {
    $("#staff_search").html('<option value="">Select Staff Name</option>');
    return false;
  }
  try {
    const response = await $.ajax({
      url: "api/staff_creation/company_mapped_staff.php",
      type: "POST",
      dataType: "json",
      data: {
        company_id: company_id,
        branch_id : branch_id,
        dept_id: dept_id,
        status: status,
      },
    });

    let option = '<option value="">Select Staff Name</option>';
    $.each(response, function (index, val) {
      option += ` <option value="${val.id}">   ${val.staff_name}  </option> `;
    });
    $("#staff_search").empty().append(option);
  } catch (error) {
    console.error(error);
  }
}

async function editStaffProfile() {
  let staff_id = $("#staff_search").val();

  try {
    const response = await $.post(
      "api/staff_creation/staff_profile_data.php",
      { id: staff_id },
      null,
      "json",
    );

    if (!response || response.length === 0) {
      console.error("No customer data returned.");
      return;
    }

    const data = response.staff;
    const ctcData = response.ctc;

    $("#staff_profile_id").val(data.id);

    $("#staff_auto_id").val(data.staff_id);

    await getCompanyName("#company_name");

    $("#company_name").val(data.company_id);
    $("#company_name").trigger("change");

    await getBranchList(data.company_id, "#branch_name,#branch");
    await getDepartmentList(data.company_id, "#department", data.department);
    await getDesignationList(data.company_id, data.designation);
    await getCTCInfoTable(data.company_id);
    setCTCTableReadonly(true);
    $("#designation").val(data.designation);
    // General Info
    $("#staff_name").val(data.staff_name);
    $("#staff_type").val(data.staff_type);
    $("#joining_date").val(data.joining_date);

    // Occupation Info
    $("#branch_name").val(data.branch_id);
    $("#department").val(data.department);
    $("#team").val(data.team);

    $("#pf_available").val(data.pf_available);
    $("#esi_available").val(data.esi_available);
    $("#pt_available").val(data.pt_available);

    // if (data.pf_available == 1) {
    //     $(".stf_pf_limit").show();
    //     $("#staff_pf_limit").val(data.staff_pf_limit);
    // } else {
    //     $(".stf_pf_limit").hide();
    //     $("#staff_pf_limit").val("");
    // }

    // let selectedLevel = parseInt(
    //   $("#designation option:selected").data("level"),
    // );
    // await getReportingPerson(data.company_id, selectedLevel);

    // $("#reporting_person").val(data.reporting_person);
    // $("#branch_admin").val(data.branch_admin);
    // $("#branch").val(data.branch);
    $("#staff_type").trigger("change");
    // $("#branch_admin").trigger("change");
    // Increment Info
    // $('#pf_available').val(data.pf_available);
    // $('#esi_available').val(data.esi_available);
    // $('#pt_available').val(data.pt_available);
    $("#total_ctc").val(moneyFormatIndia(data.total_ctc));
    $("#annual_ctc").val(moneyFormatIndia(data.annual_ctc));
    $("#ot_payment").val(data.ot_payment);
    $("#ot_per_day").val(data.ot_per_day);

    if (data.ot_payment == 1) {
      $(".ot_per_day_div").hide();
    } else {
      $(".ot_per_day_div").show();
    }
    await getTeamList(data.department, data.team);

    /* then set selected team */
    $("#team").val(data.team);
    let totalAmt = 0;
    let totalPer = 0;

     $.each(ctcData, function (index, row) {
      let amount = (row.ctc_amount || "").toString().replace(/,/g, "");

      $("#ctc_amount_" + row.ctc_id).val(moneyFormatIndia(amount));

      $("#ctc_percentage_" + row.ctc_id).val(
    row.ctc_percentage !== null && row.ctc_percentage !== ""
        ? parseFloat(row.ctc_percentage).toFixed(2) + " %"
        : ""
);

      totalAmt += parseFloat(amount || 0);
      totalPer += parseFloat(row.ctc_percentage || 0);
    });

    $("#total_ctc_amount").val(moneyFormatIndia(totalAmt));
    $("#total_ctc_percentage").val(totalPer.toFixed(2) + " %");

    // Disable readonly fields
    $("#company_name").prop("disabled", true);
    $("#staff_type").prop("disabled", true);
  } catch (error) {
    console.error("Error in editStaffProfile:", error);
  }
}

function getCTCInfoTable(company_id) {
  return $.ajax({
    url: "api/staff_creation/get_ctc_info.php",
    type: "POST",
    dataType: "json",
    data: { company_id: company_id },
    success: function (response) {
      let tr = "";

      response.forEach((row, index) => {
        tr += `
                    <tr>
                        <td>${index + 1}</td>

                        <td>
                            ${row.salary_component}
                            <input type="hidden" class="ctc_id" value="${row.id}">
                        </td>

                        <td>${row.component_classification}</td>

                        <td>
                            ${row.component_category}
                        </td>

                        <td>
                            <input type="text"
                                   class="form-control ctc_amount"
                                   id="ctc_amount_${row.id}"
                                   min="0">
                        </td>

                        <td>
                            <input type="text"
                                   class="form-control ctc_percentage"
                                   id="ctc_percentage_${row.id}"
                                   readonly>
                        </td>
                    </tr>
                `;
      });

      $("#ctc_info_table tbody").html(tr);
    },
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

    $("#team").empty().append(teamOption);
  } catch (error) {
    console.error("Error loading Team list:", error);
  }
}

// async function getReportingPerson(company_id, selectedLevel) {
//   try {
//     if (!selectedLevel) {
//       $("#reporting_person")
//         .empty()
//         .append('<option value="">Select Reporting Person</option>');

//       return;
//     }

//     const response = await $.ajax({
//       url: "api/staff_creation/get_reporting_person.php",
//       type: "POST",
//       dataType: "json",
//       data: {
//         company_id: company_id,
//         designation_level: selectedLevel,
//       },
//     });

//     let option = '<option value="">Select Reporting Person</option>';

//     $.each(response, function (index, value) {
//       option += `
//                 <option value="${value.id}"  data-type="${value.designation}">
//                     ${value.staff_name} (${value.designation})
//                 </option>
//             `;
//     });

//     $("#reporting_person").empty().append(option);
//   } catch (error) {
//     console.error("Error loading Reporting Person:", error);
//   }
// }
// function toggleBranchField() {
//   if ($("#branch_admin").val() == "1") {
//     // Yes
//     $(".branch_div").show();
//   } else {
//     $(".branch_div").hide();
//     $("#branch").val("");
//   }
// }

// function toggleReportingField() {
//   if ($("#staff_type").val() != "1") {
//     // Yes
//     $(".reporting_person_div").show();
//   } else {
//     $(".reporting_person_div").hide();
//     $("#reporting_person").val("");
//   }
// }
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

    $("#designation").empty().append(designationOption);
  } catch (error) {
    console.error("Error loading Designation list:", error);
  }
}

function calculateTotals(currentInput) {
  let totalAmount = 0;
  let totalPercentage = 0;

  let salaryAmount = 0;
  let salaryPercentage = 0;

  let enteredCTC = parseFloat($("#total_ctc").val().replace(/,/g, "")) || 0;

  $("#ctc_info_table tbody tr").each(function () {
    let amount =
      parseFloat($(this).find(".ctc_amount").val().replace(/,/g, "")) || 0;
    let percentage = parseFloat($(this).find(".ctc_percentage").val().replace("%", "")
    ) || 0;
    let category = $(this).find("td:eq(3)").text().trim();

    totalAmount += amount;
    totalPercentage += percentage;

    // // Only Salary validation
    if (category == "Salary") {
      salaryAmount += amount;
      salaryPercentage += percentage;
    }
  });

  totalPercentage = Math.round(totalPercentage * 100) / 100;

  if (totalPercentage > 100) {
    totalPercentage = 100;
  }

  $("#total_ctc_amount").val(totalAmount);

  let finalPercentage = enteredCTC > 0 ? (salaryAmount / enteredCTC) * 100 : 0;
  $("#total_ctc_percentage").val(finalPercentage.toFixed(2) + " %");

  // Salary should not exceed CTC
  if (salaryAmount > enteredCTC) {
    swalError("Warning", "Salary Components should not exceed Total CTC");

    currentInput.val("");
    currentInput.closest("tr").find(".ctc_percentage").val("");

    recalculateTotals();
    return false;
  }
  // Salary % should not exceed 100
  salaryPercentage = Math.min(
    enteredCTC > 0 ? (salaryAmount / enteredCTC) * 100 : 0,
    100,
  );
  if (salaryPercentage > 100) {
    swalError("Warning", "Salary Percentage should not exceed 100");

    currentInput.val("");
    currentInput.closest("tr").find(".ctc_percentage").val("");

    recalculateTotals();
    return false;
  }
}

function recalculateTotals() {
  let totalAmount = 0;
  let salaryAmount = 0;

  let enteredCTC = parseFloat($("#total_ctc").val().replace(/,/g, "")) || 0;

  $("#ctc_info_table tbody tr").each(function () {
    let amount =
      parseFloat($(this).find(".ctc_amount").val().replace(/,/g, "")) || 0;
    let category = $(this).find("td:eq(3)").text().trim();

    totalAmount += amount;

    if (category === "Salary") {
      salaryAmount += amount;
    }
  });

  $("#total_ctc_amount").val(totalAmount);

  let finalPercentage = enteredCTC > 0 ? (salaryAmount / enteredCTC) * 100 : 0;

  if (finalPercentage > 100) {
    finalPercentage = 100;
  }

  $("#total_ctc_percentage").val(finalPercentage.toFixed(2) + " %");
}

function disableAllSections() {
  // Transfer Fields - disable and keep value
  $("#branch_name").prop("disabled", true);
  $("#department").prop("disabled", true);
  $("#team").prop("disabled", true);
  $("#pf_available").prop("disabled", true);
  $("#esi_available").prop("disabled", true);
  $("#pt_available").prop("disabled", true);
  // $("#reporting_person").prop("disabled", true);
  // $("#branch_admin").prop("disabled", true);
  // $("#branch").prop("disabled", true);
  $("#effective_date").val("");

  // Promotion Fields - disable and keep value
  $("#designation").prop("disabled", true);

  // Increment Fields - disable and keep value
  // $('#pf_available').prop('disabled', true);
  // $('#esi_available').prop('disabled', true);
  // $('#pt_available').prop('disabled', true);
  $("#total_ctc").prop("disabled", true);
  $("#ot_payment").prop("disabled", true);
  $("#ot_per_day").prop("disabled", true);
  $(".ctc_amount").prop("readonly", true);
  $(".ctc_percentage").prop("readonly", true);

  $(".branch_div").hide();

  // Table Inputs
  $("#ctc_info_table").find("input, select").prop("disabled", true);
}

function enablePromotionSection() {
  // Enable ONLY designation, clear it for new selection
  setCTCTableReadonly(true);
  $("#designation").prop("disabled", false);
  // $("#reporting_person").prop("disabled", false);
}

function enableTransferSection() {
  // Enable ONLY transfer fields, clear them for new selection
  setCTCTableReadonly(true);
  $("#branch_name").prop("disabled", false);
  $("#branch").prop("disabled", false);
  $("#department").prop("disabled", false);
  $("#team").prop("disabled", false);
  // $("#branch_admin").prop("disabled", false);
  // $(".branch_div").hide();
}

function enableIncrementSection() {
  // Enable ONLY increment fields, clear them for new selection
  // $('#pf_available').prop('disabled', false);
  // $('#esi_available').prop('disabled', false);
  // $('#pt_available').prop('disabled', false);
  $("#total_ctc").prop("disabled", false);
  $("#pf_available").prop("disabled", false);
  $("#esi_available").prop("disabled", false);
  $("#pt_available").prop("disabled", false);
   $("#ot_payment").prop("disabled", false);
  $("#ot_per_day").prop("disabled", false);

  // Enable CTC Table
  $("#ctc_info_table").find("input, select").prop("disabled", false);
  $(".ctc_amount").prop("readonly", false);
}

function setCTCTableReadonly(isReadonly) {
  $("#ctc_info_table tbody .ctc_amount").prop("readonly", isReadonly);
  $("#ctc_info_table tbody .ctc_percentage").prop("readonly", true);
}

function getStaffInfo() {
  let id = $("#staff_search").val();

  $.post(
    "api/user_creation_files/getStaffInfo.php",
    { id: id },

    function (response) {
      if (response.length > 0) {
        $("#company_id").val(response[0].company_name);
        $("#staff_id").val(response[0].staff_id);
        $("#staff_name_id").val(response[0].staff_name);
        $("#stf_joining_date").val(response[0].joining_date.split("-").reverse().join("-"));
       $("#relieve_date").val(
    response[0].relieve_date
        ? response[0].relieve_date.split("-").reverse().join("-")
        : ""
);
        $(".ctc_chart").attr("data-staff-id", response[0].staff_profile_id);
      } else {
        $("#company_id,#staff_id,#staff_name_id,#stf_joining_date,#relieve_date").val('');

        swalError("Warning", "No Staff Info Found");
      }
    },
    "json",
  );
}


function getIncrementHistory(staff_profile_id) {
    $.ajax({
        url: "api/promotion_transfer/ctc_chart.php",
        type: "POST",
        dataType: "json",
        data: {
            staff_profile_id: staff_profile_id
        },

        success: function (response) {

            if (!response.success) {
                $("#increment_history_header").html(
                    "<th>Effective From</th><th>Duration</th><th>CTC Amount</th><th>Total CTC</th>"
                );

                $("#increment_history_table tbody").html(
                    '<tr><td colspan="100%">No increment history found</td></tr>'
                );
                return;
            }

            // Destroy existing DataTable
            if ($.fn.DataTable.isDataTable("#increment_history_table")) {
                $("#increment_history_table").DataTable().destroy();
            }

            // Build table header
            let header = "<th>Effective From</th>";
            header += "<th>Duration</th>";
            header += "<th>CTC Amount</th>";
            header += "<th>Total CTC</th>";

            response.columns.forEach(function (column) {
                header += "<th>" + column.title + "</th>";
            });

            $("#increment_history_header").html(header);

            // Build table rows
            let rows = "";

            response.data.forEach(function (record, index) {
                rows += "<tr>";

                let date = record.effective_from || "";
                let duration = "--";

                // Calculate duration from previous effective date
                if (index < response.data.length - 1) {

                    let currentDate = new Date(
                        record.effective_from + "T00:00:00"
                    );

                    let previousDate = new Date(
                        response.data[index + 1].effective_from + "T00:00:00"
                    );

                    let years = currentDate.getFullYear() -
                                previousDate.getFullYear();

                    let months = currentDate.getMonth() -
                                 previousDate.getMonth();

                    if (currentDate.getDate() < previousDate.getDate()) {
                        months--;
                    }

                    if (months < 0) {
                        years--;
                        months += 12;
                    }

                    duration = years + " Y " + months + " M";
                }

                // Format date DD-MM-YYYY
                if (date) {
                    let parts = date.split("-");

                    if (parts.length === 3) {
                        date = parts[2] + "-" + parts[1] + "-" + parts[0];
                    }
                }

                // Effective From
                rows += "<td>" + date + "</td>";

                // Duration
                rows += "<td>" + duration + "</td>";

                // CTC Amount
                rows += "<td>" + (record.ctc_amount ?? 0) + "</td>";

                // Total CTC
                rows += "<td>" + (record.total_ctc ?? 0) + "</td>";

                // Dynamic salary components
                response.columns.forEach(function (column) {
                    let amount = record[column.data] ?? 0;
                    rows += "<td>" + amount + "</td>";
                });

                rows += "</tr>";
            });

            $("#increment_history_table tbody").html(rows);

            // Initialize DataTable
            $("#increment_history_table").DataTable({
                ordering: false,
                searching: true,
                paging: true,
                pageLength: 10,
                responsive: true
            });
        },

        error: function (xhr) {
            console.error(xhr.responseText);
            swalError("Error", "Unable to load increment history");
        }
    });
}


