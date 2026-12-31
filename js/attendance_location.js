const assignedBranchChoices = new Choices("#assigned_branches", {
  removeItemButton: true,
  noChoicesText: "No branches available",
  allowHTML: true,
});

$(document).ready(function () {
  /* --- Location Access On Change & Click Events --- */
  $("#company_name").on("change", function () {
    let company_id = $("#company_name").val();
    getBranchName(company_id);
    getDepartmentName(company_id);
  });

  $("#search_location,#close_staff_location_change").on("click", function () {
    let company_id = $("#company_name").val();
    let branch_id = $("#branch_name_one").val();
    let department_id = $("#department_name_one").val();
    if (company_id === "" && branch_id === "" && department_id === "") {
      swalError("Warning", "Please select at least one fields.");
      return;
    }
    getLocationAccessTable(company_id, branch_id, department_id);
  });

  /* --- Edit Location Access --- */
  $(document).on("click", ".locationActionBtn", function () {
    let staff_profile_id = $(this).data("staff_prof_id");
    editStaffProfile(staff_profile_id);
  });

  /* --- Submit Staff Location --- */
  $("#submit_staff_location").click(function (event) {
    event.preventDefault();

    let occ_id = $("#occ_id").val();
    let off_type = $("#off_type").val();

    let selected_branches = $("#assigned_branches").val() || [];
    let assigned_branches = selected_branches.join(",");

    var data = ["occ_id", "off_type"];
    var isValid = true;

    data.forEach(function (entry) {
      var fieldIsValid = validateField($("#" + entry).val(), entry);

      if (!fieldIsValid) {
        isValid = false;
      }
    });

    // Validate assigned branches only when off_type is 3
    if (off_type == "3" && selected_branches.length === 0) {
      validateField("", "assigned_branches");
      isValid = false;
    }

    if (isValid) {
      $.post(
        "api/Attendance_location_files/submit_location_change.php",
        {
          occ_id,
          off_type,
          assigned_branches,
        },
        function (response) {
          if (response == 1) {
            swalSuccess("Success", "Location Updated Successfully!");
            $("#close_staff_location_change").click();
          } else {
            swalError("Error", "Error Occurs!");
          }
        },
      );
    }
  });

  $("#off_type").on("change", function () {
    toggleMultipleBrnchField();
  });
});

/* --- On Load --- */
$(function () {
  getCompanyName();
});

/* --- Get Company Name --- */
function getCompanyName() {
  $.ajax({
    url: "api/attendance_files/get_company_list.php",
    type: "POST",
    data: {},
    dataType: "json",
    cache: false,
    success: function (response) {
      let dropdown = $("#company_name");

      dropdown.empty(); // clear existing

      dropdown.append('<option value="">Select Company Name</option>');

      // assuming response is array of objects
      $.each(response, function (index, item) {
        dropdown.append(
          `<option value="${item.id}">${item.company_name}</option>`,
        );
      });
    },
    error: function (xhr, status, error) {
      swalError("Error", status + error);
    },
  });
}

/* --- Get Branch Name --- */
async function getBranchName(company_id) {
  try {
    const response = await $.ajax({
      url: "api/attendance_location_files/getBranchName.php",
      type: "POST",
      data: { company_id },
      dataType: "json",
      cache: false,
    });

    // No excludeBranch → append only to branch_name_one
    $("#branch_name_one")
      .empty()
      .append('<option value="">Select Branch Name</option>');

    $.each(response, function (index, item) {
      $("#branch_name_one").append(
        `<option value="${item.id}">${item.branch_name}</option>`,
      );
    });
  } catch (error) {
    swalError("Error", error.statusText || error);
  }
}

/* --- Get Department Name --- */
async function getDepartmentName(company_name) {
  return new Promise((resolve, reject) => {
    $.post(
      "api/team_creation_files/getDepartmentName.php",
      { company_name: company_name },

      function (response) {
        let dropdown = $("#department_name_one");
        dropdown.empty();
        dropdown.append('<option value="">Select Department Name</option>');
        $.each(response, function (index, item) {
          dropdown.append(
            `<option value="${item.id}">${item.department_name}</option>`,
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

/* --- Get Location Access Outer List Table --- */
function getLocationAccessTable(company_id, branch_id, department_id) {
  serverSideTable(
    "#location_creation_table",
    {
      company_id: company_id,
      branch_id: branch_id,
      department_id: department_id,
    },
    "api/attendance_location_files/attendance_location_list.php",
    "Location Access List",
  );
}

async function editStaffProfile(id) {
  try {
    const response = await $.post(
      "api/staff_creation/staff_profile_data.php",
      { id: id },
      null,
      "json",
    );

    if (!response || response.length === 0) {
      console.error("No customer data returned.");
      return;
    }
    const data = response.staff;

    $("#occ_id").val(data.occ_id);
    $("#company").val(data.company_name); 
    $("#branch_name").val(data.branch_name);
    $("#department").val(data.department_name);
    $("#designation").val(data.designation);
    $("#team_name").val(data.team_name);
    $("#staffName").val(data.staff_name);
    $("#off_type").val(data.off_type);

    $("#branch_name2").val(data.assigned_branches || "");

    $("#off_type").trigger("change");

    if (data.off_type == "3") {
      $(".assigned_branches_div").show();
      await getUnderBranchDropdown();
    } else {
      $(".assigned_branches_div").hide();
      assignedBranchChoices.removeActiveItems();
    }
  } catch (error) {
    console.error("Error in editStaffProfile:", error);
  }
}

function getUnderBranchDropdown() {
  let branch_id = $("#branch_name").val();
  let company_id = $("#company_name").val();
  let branch_name2 = $("#branch_name2").val() || "";

  return $.post(
    "api/staff_creation/company_mapped_branches.php",
    {
      company_id: company_id,
      branch_id: branch_id,
    },
    function (response) {
      assignedBranchChoices.clearStore();

      $.each(response, function (index, val) {
        let selected = "";

        if (branch_name2.includes(val.id.toString())) {
          selected = true;
        }

        assignedBranchChoices.setChoices(
          [
            {
              value: val.id,
              label: val.branch_name,
              selected: selected,
            },
          ],
          "value",
          "label",
          false,
        );
      });
    },
    "json",
  );
}

function toggleMultipleBrnchField() {
  if ($("#off_type").val() == "3") {
    // Yes
    $(".assigned_branches_div").show();
    getUnderBranchDropdown();
  } else {
    $(".assigned_branches_div").hide();
    assignedBranchChoices.removeActiveItems();
  }
}
