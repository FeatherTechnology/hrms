const multi_branch = new Choices("#multi_branch", {
    removeItemButton: true,
    placeholder: true,
    placeholderValue: "Select Branch Name",
    itemSelectText: "",
    allowHTML: false,
    searchEnabled: false,
});

const multi_department = new Choices("#multi_department", {
    removeItemButton: true,
    placeholder: true,
    placeholderValue: "Select Department Name",
    itemSelectText: "",
    allowHTML: false,
    searchEnabled: false,
});

// ==========================================
// STORE ENTERED GIFT DETAILS
// ==========================================

let staffGiftData = {};

// View Mode
let viewOnlyMode = false;


// ==========================================
// DOCUMENT READY
// ==========================================

$(document).ready(function () {

    // Load Company List for Search
    getGiftList();


    // ======================================
    // ADD GIFTS BUTTON
    // ======================================

    $(document).on("click", "#add_gifts", function () {

        viewOnlyMode = false;

        $("#add_gifts, .gift_list_content, .staff_list_content").hide();

        $("#add_gift_content, #back_btn").show();

        // Restore normal editing
        $("#company_name").prop("disabled", false);
        $("#gift_month").prop("readonly", false);

        multi_branch.enable();
        multi_department.enable();

        $("#view_Staff_list, #submit_staff_gifts").show();

        // Clear previous gift entries
        staffGiftData = {};

        // Clear Branch Multiselect
        multi_branch.removeActiveItems();
        multi_branch.clearChoices();

        // Clear Department Multiselect
        multi_department.removeActiveItems();
        multi_department.clearChoices();

        $("#multi_branch_name2").val("");
        $("#multi_department_name2").val("");

        // Clear other inputs
        $("#company_name").val("");
        $("#gift_month").val("");

        // Load Company List
        getCompanyList("#company_name");

    });


    // ======================================
    // VIEW BUTTON
    // ======================================

    $(document).on("click", ".view_btn", async function () {

    let id = $(this).attr("data-id");

    let company_id = $(this).attr("data-company_id")
        || $(this).attr("data-company-id");

    let branch_ids = $(this).attr("data-branch_ids")
        || $(this).attr("data-branch-ids")
        || "";

    let department_ids = $(this).attr("data-department_ids")
        || $(this).attr("data-department-ids")
        || "";

    let gift_month = $(this).attr("data-gift_month")
        || $(this).attr("data-gift-month")
        || "";


    console.log("VIEW BUTTON DATA:", {
        id,
        company_id,
        branch_ids,
        department_ids,
        gift_month
    });


    if (!company_id) {
        swalError("Error", "Company ID is missing in View button.");
        return;
    }


    viewOnlyMode = true;

    staffGiftData = {};


    $("#add_gifts, .gift_list_content").hide();

    $("#add_gift_content, #back_btn, .staff_list_content").show();

    $("#view_Staff_list, #submit_staff_gifts").hide();


    // Convert saved IDs into arrays
    let selectedBranchIds = branch_ids
        .split(",")
        .map(id => id.trim())
        .filter(id => id !== "");

    let selectedDepartmentIds = department_ids
        .split(",")
        .map(id => id.trim())
        .filter(id => id !== "");


    // Load company dropdown first
    await getCompanyList("#company_name");

    $("#company_name")
        .val(String(company_id))
        .prop("disabled", true);


    // Store saved IDs
    $("#multi_branch_name2").val(branch_ids);

    $("#multi_department_name2").val(department_ids);


    // Load branches and select saved branches
    await getBranchName(company_id, selectedBranchIds);

    // Load departments and select saved departments
    await getDepartmentName(company_id, selectedDepartmentIds);


    // Disable dropdowns in View Mode
    multi_branch.disable();

    multi_department.disable();


    // Set gift month
    $("#gift_month")
        .val(gift_month.substring(0, 7))
        .prop("readonly", true);


    // Load staff list
    getStaffList(
        company_id,
        selectedBranchIds,
        selectedDepartmentIds,
        gift_month.substring(0, 7),
        id,
        true
    );

});


$(document).on("click", ".delete_btn", function () {
  let id = $(this).data("id");

  swalConfirm(
    "Are you sure?",
    "Do you want to Delete this Gift Details?",
    function () {
      $.ajax({
        url: "api/staff_gifts_files/delete_gift.php",
        type: "POST",
        data: { id: id },
        success: function (response) {
          if (String(response).trim() === "1") {
            swalSuccess("Success", "Gift Details Deleted successfully.");
             getGiftList();
          }else {
            swalError("Error", "Failed to Delete.");
          }
        },
        error: function () {
          swalError("Error", "Something went wrong while removing feedback.");
        }
      });
    }
  );
});



    // ======================================
    // BACK BUTTON
    // ======================================

    $(document).on("click", "#back_btn", function (event) {

        event.preventDefault();

        viewOnlyMode = false;

        $("#add_gifts, .gift_list_content").show();

        $("#add_gift_content, #back_btn").hide();


        // Enable all fields
        $("#company_name").prop("disabled", false);

        $("#gift_month").prop("readonly", false);

        multi_branch.enable();

        multi_department.enable();


        // Restore buttons
        $("#view_Staff_list, #submit_staff_gifts").show();

        $(".staff_list_content").hide();


        // Reload Gift List
        getGiftList();

    });


    // ======================================
    // COMPANY CHANGE
    // ======================================

    $("#company_name").on("change", function () {

        let company_id = $(this).val();

        $('.staff_list_content').hide();

        // Clear previous entries when company changes
        staffGiftData = {};

        multi_branch.removeActiveItems();

        multi_department.removeActiveItems();

        $("#multi_branch_name2").val("");

        $("#multi_department_name2").val("");

        getBranchName(company_id);

        getDepartmentName(company_id);

    });


    // ======================================
    // BRANCH / DEPARTMENT CHANGE
    // ======================================

    $("#multi_branch,#multi_department").on("change", function () {

        $('.staff_list_content').hide();

    });


    // ======================================
    // VIEW STAFF LIST BUTTON
    // ======================================

    $(document).on("click", "#view_Staff_list", function (event) {

        event.preventDefault();

        let company_id = $("#company_name").val();

        let branch_id = $("#multi_branch").val();

        let department_id = $("#multi_department").val();

        let gift_month = $("#gift_month").val();


        // Company Validation
        if (!company_id) {

            swalError("Warning", "Please Select Company Name");

            return;

        }


        // Gift Month Validation
        if (!gift_month) {

            swalError("Warning", "Please Select Gift Month");

            return;

        }


        // Branch or Department Validation
        let hasBranch = branch_id && branch_id.length > 0;

        let hasDepartment = department_id && department_id.length > 0;


        if (!hasBranch && !hasDepartment) {

            swalError("Warning", "Please Select At Least One Branch or Department");

            return;

        }


        // Clear old staff entries when loading a new selection
        staffGiftData = {};


        $(".staff_list_content").show();


        // Load Staff List
        getStaffList(  company_id,  branch_id, department_id,  gift_month);

    });


    // ======================================
    // GIFT ITEMS INPUT
    // ======================================

    $(document).on("input", ".gift_items", function () {

        if (viewOnlyMode) return;

        let staff_id = $(this).data("staff-id");


        if (!staffGiftData[staff_id]) {

            staffGiftData[staff_id] = {

                gift_items: "",

                gift_value: ""

            };

        }


        staffGiftData[staff_id].gift_items = $(this).val();

    });


    // ======================================
    // GIFT VALUE INPUT
    // ======================================

    $(document).on("input", ".gift_value", function () {

        if (viewOnlyMode) return;

        let staff_id = $(this).data("staff-id");


        if (!staffGiftData[staff_id]) {

            staffGiftData[staff_id] = {

                gift_items: "",

                gift_value: ""

            };

        }


        staffGiftData[staff_id].gift_value = $(this).val();

    });


    // ======================================
    // DATATABLE DRAW EVENT
    // ======================================

    $(document).on("draw.dt", "#staff_list", function () {


        // Restore Gift Items
        $("#staff_list .gift_items").each(function () {

            let staff_id = $(this).data("staff-id");


            if (staffGiftData[staff_id]) {

                $(this).val(staffGiftData[staff_id].gift_items);

            }


            // View Mode - Read Only
            $(this).prop("readonly", viewOnlyMode);

        });


        // Restore Gift Value
        $("#staff_list .gift_value").each(function () {

            let staff_id = $(this).data("staff-id");


            if (staffGiftData[staff_id]) {

                $(this).val(staffGiftData[staff_id].gift_value);

            }


            // View Mode - Read Only
            $(this).prop("readonly", viewOnlyMode);

        });

    });


    // ======================================
    // SUBMIT STAFF GIFTS
    // ======================================

    $(document).on("click", "#submit_staff_gifts", function (e) {

        e.preventDefault();


        // Prevent submission in View Mode
        if (viewOnlyMode) {

            return;

        }


        let company_id = $("#company_name").val();

        let branch_id = $("#multi_branch").val();

        let department_id = $("#multi_department").val();

        let gift_month = $("#gift_month").val();


        if (!gift_month) {

            swalError("Warning", "Please Select Gift Month");

            return;

        }


        let gifts = [];

        let validationError = "";


        $("#staff_list tbody tr").each(function () {

            let gift_items = $.trim(
                $(this).find(".gift_items").val() || ""
            );


            let gift_value = $.trim(
                $(this).find(".gift_value").val() || ""
            );


            let staff_id = $(this)
                .find(".gift_items")
                .data("staff-id");


            // Check both fields
            if (gift_items === "" || gift_value === "") {

                validationError =
                    "Please fill Gift Items and Gift Value for all staff.";

                return false;

            }


            // Validate Gift Value
            if (
                !Number.isFinite(Number(gift_value)) ||
                Number(gift_value) < 0
            ) {

                validationError = "Please enter a valid Gift Value.";

                return false;

            }


            // Prepare staff gift details
            gifts.push({

                staff_profile_id: staff_id,

                gift_items: gift_items,

                gift_value: gift_value

            });

        });


        if (validationError !== "") {

            swalError("Warning", validationError);

            return;

        }


        // Check staff records
        if (gifts.length === 0) {

            swalError("Warning", "No staff records found.");

            return;

        }


        $("#submit_staff_gifts").prop("disabled", true);


        $.ajax({

            url: "api/staff_gifts_files/submit_staff_gifts.php",

            type: "POST",

            dataType: "json",

            data: {

                gift_month: gift_month,

                company_id: company_id,

                department_id: department_id,

                branch_id: branch_id,

                gifts: JSON.stringify(gifts)

            },


            success: function (response) {

                if (response.status === "success") {

                    swalSuccess("Success", response.message);


                    // Clear stored gift data
                    staffGiftData = {};


                    // Reload staff list
                    getStaffList(
                        company_id,
                        branch_id,
                        department_id,
                        gift_month
                    );

                } else {

                    swalError("Error", response.message);

                }

            },


            error: function (xhr) {

                console.error(xhr.responseText);

                swalError(
                    "Error",
                    "Unable to save staff gifts."
                );

            },


            complete: function () {

                $("#submit_staff_gifts").prop("disabled", false);

            }

        });

    });

});


// ==========================================
// GET COMPANY LIST
// ==========================================

function getCompanyList(selector) {

    return $.post(
        "api/attendance_files/get_company_list.php",
        {},
        function (response) {

            $(selector).empty();

            $(selector).append(
                "<option value=''>Select Company Name</option>"
            );


            $.each(response, function (index, val) {

                $(selector).append(
                    $("<option>", {

                        value: val.id,

                        text: val.company_name

                    })
                );

            });

        },
        "json"
    );

}


// ==========================================
// GET BRANCH NAME
// ==========================================

async function getBranchName(company_id, selectedIds = null) {

    const multi_branch_name2 = $("#multi_branch_name2").val();

    try {

        const response = await $.ajax({

            url: "api/staff_creation/company_mapped_branches.php",

            type: "POST",

            data: {
                company_id: company_id
            },

            dataType: "json"

        });


        multi_branch.clearChoices();

        multi_branch.removeActiveItems();


        if (selectedIds === null) {

            selectedIds = multi_branch_name2
                ? multi_branch_name2.split(",")
                : [];

        }


        selectedIds = selectedIds.map(id => String(id).trim());


        const items = response.map((val) => ({

            value: String(val.id),

            label: val.branch_name,

            selected: selectedIds.includes(String(val.id)),

            disabled:
                val.disabled &&
                !selectedIds.includes(String(val.id))

        }));


        multi_branch.setChoices(
            items,
            "value",
            "label",
            true
        );


        // Explicitly select saved branch IDs
        selectedIds.forEach(function (id) {

            multi_branch.setChoiceByValue(String(id));

        });


        console.log("BRANCH SELECTED:", selectedIds);

    } catch (err) {

        console.error("Error loading branch dropdown:", err);

    }

}


// ==========================================
// GET DEPARTMENT NAME
// ==========================================

async function getDepartmentName(company_id, selectedIds = null) {

    const multi_department_name2 =
        $("#multi_department_name2").val();

    try {

        const response = await $.ajax({

            url: "api/staff_creation/company_mapped_department.php",

            type: "POST",

            data: {
                company_id: company_id
            },

            dataType: "json"

        });


        multi_department.clearChoices();

        multi_department.removeActiveItems();


        if (selectedIds === null) {

            selectedIds = multi_department_name2
                ? multi_department_name2.split(",")
                : [];

        }


        selectedIds = selectedIds.map(id => String(id).trim());


        const items = response.map((val) => ({

            value: String(val.id),

            label: val.department_name,

            selected: selectedIds.includes(String(val.id)),

            disabled:
                val.disabled &&
                !selectedIds.includes(String(val.id))

        }));


        multi_department.setChoices(
            items,
            "value",
            "label",
            true
        );


        // Explicitly select saved department IDs
        selectedIds.forEach(function (id) {

            multi_department.setChoiceByValue(String(id));

        });


        console.log("DEPARTMENT SELECTED:", selectedIds);

    } catch (err) {

        console.error("Error loading department dropdown:", err);

    }

}


// ==========================================
// GET STAFF LIST
// ==========================================

function getStaffList( company_id,  branch_id,  department_id,  gift_month,  gift_id = "", view_only = false) {

    let params = {

        company_id: company_id,

        branch_id: branch_id,

        department_id: department_id,

        gift_month: gift_month,

        gift_id: gift_id,

        view_only: view_only

    };


    serverSideTable(
        "#staff_list",
        params,
        "api/staff_gifts_files/staff_gifts_list.php",
        "Staff_Gift_List"
    );

}


// ==========================================
// GET COMPANY GIFTS LIST
// ==========================================

function getGiftList() {

    $.post(

        "api/staff_gifts_files/company_gifts_list.php",

        {},

        function (response) {

            var columnMapping = [

                "sno",

                "company_name",

                "branch",

                "department",

                "gift_month",

                "action",

            ];


            appendDataToTable(
                "#gift_list",
                response,
                columnMapping
            );


            setdtable(
                "#gift_list",
                "Company Gifts List",
                [[0, "asc"]]
            );

        },

        "json"

    );

}
