$(document).ready(function () {
  getPenaltyList();
  getPenaltyAccess();

  // add penalty
  $(document).on("click", "#add_penalty", function () {
    $("#add_penalty, .penalty_list_content").hide();
    $("#add_penalty_content, #back_btn").show();
    let penalty_access = $("#penalty_access").val();
    if (penalty_access == "1") {
      $(".ded_div").show();
    } else {
      $(".ded_div").hide();
    }

    getCompanyList("#company_name");
  });

  $(document).on("click", "#back_btn", function () {

    $("#add_penalty, .penalty_list_content").show();
    $("#add_penalty_content, #back_btn").hide();
 
    $("#add_penalty_content")
      .find("input:not([type='hidden']), textarea")
      .val("");
 
    $("#add_penalty_content")
      .find("select")
      .each(function () {
        $(this).val("").trigger("change");
      });
 
    $("#penalty_id").val("");
 
    $("#add_penalty_content").find("input, textarea").prop("readonly", false);
    $("#add_penalty_content").find("select").prop("disabled", false);

    if ($("#penalty_access").val() == "1") {
      $(".ded_div").show();
    } else {
      $(".ded_div").hide();
    }

    getPenaltyList();
  });

  // company on change
  $("#company_name").change(function () {
    let cmpy_id = $(this).val();
    getBranchList(cmpy_id, "#branch_name");
    getDepartmentList(cmpy_id, "#department_name");
    getStaffName(cmpy_id, "", "");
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

  $("#submit_penalty").click(function () {
    event.preventDefault();
    //Validation
    let company_name = $("#company_name").val();
    let staff_name = $("#staff_name").val();
    let penalty_type = $("#penalty_type").val();
    let penalty_amount = $("#penalty_amount").val();
    let ded_frm_salary = $("#ded_frm_salary").val();
    let ded_start_month = $("#ded_start_month").val();
    let ded_amount = $("#ded_amount").val();
    let penalty_access = $("#penalty_access").val();
    let penalty_id = $("#penalty_id").val();

    var data = ["company_name", "staff_name", "penalty_type", "penalty_amount"];
    if (penalty_access == 1) {
      data.push("ded_frm_salary", "ded_start_month", "ded_amount");
    }

    var isValid = true;
    data.forEach(function (entry) {
      var fieldIsValid = validateField($("#" + entry).val(), entry);
      if (!fieldIsValid) {
        isValid = false;
      }
    });

    if (isValid) {
      swalConfirm(
        "Are you sure?",
        "Do you want to submit this Penalty?",
        function () {
          $.post(
            "api/penalty_files/submit_penalty.php",
            {
              company_name,
              staff_name,
              penalty_type,
              penalty_amount,
              ded_frm_salary,
              ded_start_month,
              ded_amount,
              penalty_id,
            },
            function (response) {
              if (response == 1) {
                swalSuccess("Success", "Penalty Added Successfully!");
              } else if (response == 2) {
                swalSuccess("Success", "Penalty Updated Successfully!");
              } else {
                swalError("Error", "Unable to Save Penalty");
              }
              $("#back_btn").trigger("click");
            },
          );
        },
      );
    }
  });

  $(document).on("click", ".edit_penalty", function () {
    $("#add_penalty, .penalty_list_content").hide();
    $("#add_penalty_content, #back_btn").show();

    let penalty_access = $("#penalty_access").val();

    if (penalty_access == "1") {
      $(".ded_div").show();
    } else {
      $(".ded_div").hide();
    }

    const id = $(this).data("id");

    $.ajax({
      url: "api/penalty_files/get_edit_penalty.php",
      type: "POST",
      data: { id: id },
      dataType: "json",

      success: async function (response) {
        if (!response.status) {
          swalError(
            "Error",
            response.message || "Unable to fetch penalty details",
          );
          return;
        }

        const data = response.data;

        try {
          // Load company dropdown first
          await getCompanyList("#company_name");

          // Set selected company
          $("#company_name").val(data.company_id);

          // Load staff dropdown for the selected company
          await getStaffName(data.company_id, "", "", data.staff_id);

          // Set remaining values
          $("#penalty_id").val(data.id);
          $("#penalty_type").val(data.penalty_type);
          $("#penalty_amount").val(data.penalty_amount);
          $("#ded_frm_salary").val(data.ded_frm_salary);
          $("#ded_start_month").val(data.ded_start_month);
          $("#ded_amount").val(data.ded_amount);

          // Current month = Editable
          // Other months = Readonly
          const editable = Number(data.is_editable) === 1;

          $("#add_penalty_content")
            .find("input, textarea, select")
            .not("#penalty_id")
            .each(function () {
              if ($(this).is("select")) {
                $(this).prop("disabled", !editable);
              } else {
                $(this).prop("readonly", !editable);
              }
            });
        } catch (error) {
          console.error(error);
          swalError("Error", "Unable to load penalty details");
        }
      },

      error: function (xhr) {
        console.error(xhr.responseText);
        swalError("Error", "Unable to fetch penalty details");
      },
    });
  });

  $(document).on("click", ".delete_penalty", function () {
    const id = $(this).data("id");
    const month = $(this).data("ded_stat_month");

    if (month && month < new Date().toISOString().slice(0, 7) + "-01") {
      swalError("Alert", "Deduction has already started.");
      return;
    }

    swalConfirm(
      "Are you sure?",
      "Do you want to Delete This Record?",
      function () {
        $.ajax({
          url: "api/penalty_files/delete_penalty.php",
          type: "POST",
          data: { id: id },
          success: function (response) {
            if (String(response).trim() === "1") {
              swalSuccess("Success", "Penalty Deleted successfully.");
              getPenaltyList();
            } else {
              swalError("Error", "Failed to Delete This Record.");
            }
          },
          error: function () {
            swalError(
              "Error",
              "Something went wrong while deleting the penalty.",
            );
          },
        });
      },
    );
  });
  $(document).on('change', '#ded_amount', function () {

    const penalty_amount = parseFloat($('#penalty_amount').val()) || 0;
    const ded_amount = parseFloat($(this).val()) || 0;

    if (ded_amount > penalty_amount) {

        swalError("Alert", "Deduction Amount cannot be greater than Penalty Amount.");

        $(this).val('');
    }

});
});

// function_start
function getCompanyList(selector) {
  return $.post(
    "api/attendance_files/get_company_list.php",
    {},
    function (response) {
      $(selector).empty();
      $(selector).append("<option value=''>Select Company Name</option>");

      $.each(response, function (index, val) {
        $(selector).append(
          $("<option>", {
            value: val.id,
            text: val.company_name,
          }),
        );
      });
    },
    "json",
  );
}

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

async function getStaffName(
  company_id,
  branch_id,
  dep_id,
  selected_staff_id = "",
) {
  try {
    const response = await $.ajax({
      url: "api/penalty_files/get_staff_name.php",
      type: "POST",
      data: {
        company_id: company_id,
        branch_id: branch_id,
        dep_id: dep_id,
      },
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

    // Select staff only after options are loaded
    if (selected_staff_id != "") {
      dropdown.val(selected_staff_id);
    }
  } catch (error) {
    console.error(error);
    swalError("Error", "Unable to Fetch Staff Name");
  }
}

async function getPenaltyAccess() {
  try {
    const response = await $.ajax({
      url: "api/penalty_files/get_penalty_access.php",
      type: "POST",
      data: {},
      dataType: "json",
      cache: false,
    });

    if (response.length > 0) {
      $("#penalty_access").val(response[0].penalty_access);
    } else {
      $("#penalty_access").val("");
    }
  } catch (error) {
    console.error(error);
    swalError("Error", "Unable to Fetch Penalty Access");
  }
}

function getPenaltyList() {
  if ($.fn.DataTable.isDataTable("#penalty_list")) {
    $("#penalty_list").DataTable().destroy();
  }

  getUserAccess(function (downloadAccess) {
    let buttons = [];

    // Excel button
    if (Number(downloadAccess) === 1) {
      buttons.push({
        extend: "excelHtml5",
        title: "Penalty List",
        filename: "Penalty List",

        exportOptions: {
          columns: ":visible",
          stripHtml: true,
          stripNewlines: true,

          format: {
            body: function (data, row, column, node) {
              let text = $("<div>").html(data).text();
              return text.trim();
            },
          },
        },
      });
    }

    // Column Visibility button
    buttons.push({
      extend: "colvis",
      text: "Column visibility",
      collectionLayout: "fixed four-column",
    });

    // Remove old events
    $("#penalty_list").off("preXhr.dt xhr.dt error.dt draw.dt");

    // Loader
    $("#penalty_list").on("preXhr.dt", function () {
      showOverlay();
    });

    $("#penalty_list").on("xhr.dt", function () {
      hideOverlay();
    });

    $("#penalty_list").on("error.dt", function () {
      hideOverlay();
    });

    // Initialize DataTable
    $("#penalty_list").DataTable({
      order: [[0, "desc"]],
      processing: true,
      serverSide: true,
      serverMethod: "post",
      scrollX: true,
      scrollCollapse: true,
      fixedHeader: true,

      ajax: {
        url: "api/penalty_files/get_penalty_list.php",
        data: function (data) {},
      },

      dom: "lBfrtip",
      buttons: buttons,

      lengthMenu: [
        [10, 25, 50, -1],
        [10, 25, 50, "All"],
      ],

      drawCallback: function () {
        searchFunction("penalty_list");
        paginationFunction("penalty_list");
      },
    });
  });
}
