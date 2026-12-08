/* --- Department Multi Select --- */
const departmentInstances = {};

/* --- Initialize Department Choices --- */
function initializeDepartmentChoices(selector) {
  departmentInstances[selector] = new Choices(selector, {
    removeItemButton: true,
    placeholder: true,
    placeholderValue: "Select Department Name",
    itemSelectText: "",
    allowHTML: false,
    searchEnabled: false,
  });
}

/* --- Initialize all dropdowns --- */
initializeDepartmentChoices("#feedback_config_department_name");
initializeDepartmentChoices("#rating_department_name");
initializeDepartmentChoices("#poll_department_name");

/* --- Branch Multi Select --- */
const branchInstances = {};

/* --- Initialize Department Choices --- */
function initializeBranchChoices(selector) {
  branchInstances[selector] = new Choices(selector, {
    removeItemButton: true,
    placeholder: true,
    placeholderValue: "Select Branch Name",
    itemSelectText: "",
    allowHTML: false,
    searchEnabled: false,
  });
}

/* --- Initialize all dropdowns --- */
initializeBranchChoices("#feedback_config_branch_name");
initializeBranchChoices("#rating_branch_name");
initializeBranchChoices("#poll_branch_name");

$(document).ready(function () {
  getCompanyName();

  /* --- General Feedback Type Click --- */
  $("input[name=general_feedback_type]").click(function () {
    let general_feedback_type = $(this).val();
    if (general_feedback_type == "general") {
      $("#general_feedback_content").show();
      $("#scheduled_feedback_content").hide();
      $("#scheduled_feedback_configuration").hide();
      $("#scheduled_rating").hide();
      $("#scheduled_poll").hide();
      $("#general_feedback").trigger("reset");
    } else if (general_feedback_type == "scheduled") {
      $("#general_feedback_content").hide();
      $("#general_feedback_table_content").hide();
      $("#scheduled_feedback_content").show();
      $("#scheduled_feedback_creation").trigger("reset");
    }
  });

  $(document).on("click", ".description", function (e) {
    e.preventDefault();
    let description = $(this).data("description") || "";
    $("#description").val(description);
  });

  /* --- Initialize DateTime Validation --- */
  function initializeDateTimeValidation({ startSelector, endSelector }) {
    // Current date & time
    let now = new Date();

    // Format => YYYY-MM-DDTHH:MM
    let formattedNow =
      now.getFullYear() +
      "-" +
      String(now.getMonth() + 1).padStart(2, "0") +
      "-" +
      String(now.getDate()).padStart(2, "0") +
      "T" +
      String(now.getHours()).padStart(2, "0") +
      ":" +
      String(now.getMinutes()).padStart(2, "0");

    // Set minimum start datetime
    $(startSelector).attr("min", formattedNow);

    // Start date change event
    $(document).on("change", startSelector, function () {
      let startDate = $(this).val();

      let endDate = $(endSelector).val();

      // Clear invalid end date
      if (endDate && endDate < startDate) {
        $(endSelector).val("");
      }

      // Set min end date
      $(endSelector).attr("min", startDate);
    });
  }

  /* --- Initialize DateTime Validation For Feedback Configuration --- */
  initializeDateTimeValidation({
    startSelector: "#feedback_config_start_date",
    endSelector: "#feedback_config_end_date",
  });

  /* --- Initialize DateTime Validation For Ratings --- */
  initializeDateTimeValidation({
    startSelector: "#rating_start_date",
    endSelector: "#rating_end_date",
  });

  /* --- Initialize DateTime Validation Poll --- */
  initializeDateTimeValidation({
    startSelector: "#poll_start_date",
    endSelector: "#poll_end_date",
  });

  /* --- Feedback Configuration , Rating & Poll On Change & Click Events --- */
  $("#general_company_name").on("change", function () {
    let company_id = $("#general_company_name").val();

    getGeneralFeedbackTable(company_id);
    $("#general_feedback_table_content").show();

    $("#feedback_name").val("");
  });

  $("#feedback_config_company_name").on("change", function () {
    let company_id = $("#feedback_config_company_name").val();

    $("#feedback_config_department_name2").val("");
    $("#feedback_config_branch_name2").val("");

    getBranchNameDropdown({
      company_id: company_id,
      dropdownSelector: "#feedback_config_branch_name",
      hiddenInputSelector: "#feedback_config_branch_name2",
    });

    getDepartmentNameDropdown({
      company_id: company_id,
      dropdownSelector: "#feedback_config_department_name",
      hiddenInputSelector: "#feedback_config_department_name2",
    });

    resetQuestionTable({
      tbodySelector: "#feedback_question_body",
      inputClass: "feedback_question",
      inputName: "feedback_question",
      placeholder: "Enter Feedback Criteria",
    });
    clearFeedbackConfigurationFields();
    getFeedbackConfigurationTable(company_id);
  });

  $("#rating_company_name").on("change", function () {
    let company_id = $("#rating_company_name").val();

    $("#rating_department_name2").val("");
    $("#rating_branch_name2").val("");

    getBranchNameDropdown({
      company_id: company_id,
      dropdownSelector: "#rating_branch_name",
      hiddenInputSelector: "#rating_branch_name2",
    });
    getDepartmentNameDropdown({
      company_id: company_id,
      dropdownSelector: "#rating_department_name",
      hiddenInputSelector: "#rating_department_name2",
    });

    clearRatingFields();
    getRatingTable(company_id);
  });

  $("#poll_company_name").on("change", function () {
    let company_id = $("#poll_company_name").val();

    $("#poll_department_name2").val("");
    $("#poll_branch_name2").val("");

    getBranchNameDropdown({
      company_id: company_id,
      dropdownSelector: "#poll_branch_name",
      hiddenInputSelector: "#poll_branch_name2",
    });

    getDepartmentNameDropdown({
      company_id: company_id,
      dropdownSelector: "#poll_department_name",
      hiddenInputSelector: "#poll_department_name2",
    });

    resetQuestionTable({
      tbodySelector: "#poll_question_body",
      inputClass: "poll_option",
      inputName: "poll_option",
      placeholder: "Enter Poll Option",
    });
    clearPollFields();
    getPollTable(company_id);
  });

  $("#scheduled_feedback_search").on("click", function () {
    let scheduled_feedback_type = $("#scheduled_feedback_type").val();

    if (scheduled_feedback_type == "") {
      swalError("Warning", "Please select Scheduled Feedback Type.");
      return;
    }

    $("#feedback_config_company_name").val("");
    clearFeedbackConfigurationFields();
    $("#rating_company_name").val("");
    clearRatingFields();
    $("#poll_company_name").val("");
    clearPollFields();

    if ($.fn.DataTable.isDataTable("#feedback_configuration_table")) {
      $("#feedback_configuration_table").DataTable().clear().destroy();
    }

    if ($.fn.DataTable.isDataTable("#rating_table")) {
      $("#rating_table").DataTable().clear().destroy();
    }

    if ($.fn.DataTable.isDataTable("#poll_table")) {
      $("#poll_table").DataTable().clear().destroy();
    }

    resetQuestionTable({
      tbodySelector: "#feedback_question_body",
      inputClass: "feedback_question",
      inputName: "feedback_question",
      placeholder: "Enter Feedback Criteria",
    });

    resetQuestionTable({
      tbodySelector: "#poll_question_body",
      inputClass: "poll_option",
      inputName: "poll_option",
      placeholder: "Enter Poll Option",
    });

    if (scheduled_feedback_type == "1") {
      $("#scheduled_feedback_configuration").show();
      $("#scheduled_rating").hide();
      $("#scheduled_poll").hide();
    } else if (scheduled_feedback_type == "2") {
      $("#scheduled_feedback_configuration").hide();
      $("#scheduled_rating").show();
      $("#scheduled_poll").hide();
    } else if (scheduled_feedback_type == "3") {
      $("#scheduled_feedback_configuration").hide();
      $("#scheduled_rating").hide();
      $("#scheduled_poll").show();
    }
  });

  /* --- Submit General Feedback --- */
  $("#general_feedback_submit").click(function (event) {
    event.preventDefault();
    // Validation
    let general_feedback_id = $("#general_feedback_id").val();
    let company_id = $("#general_company_name").val();
    let feedback_name = $("#feedback_name").val();

    var data = ["general_company_name", "feedback_name"];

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
        "Do you want to submit this General Feedback?",
        function () {
          $.post(
            "api/general_feedback_files/submit_general_feedback.php",
            {
              general_feedback_id,
              company_id,
              feedback_name,
            },
            function (response) {
              if (response === "2") {
                swalSuccess("Success", "General Feedback Added Successfully!");
              } else if (response === "1") {
                swalSuccess(
                  "Success",
                  "General Feedback Updated Successfully!",
                );
              } else {
                swalError("Error", "Error Occurred!");
              }

              // IMPORTANT
              // Destroy old datatable before reload
              $("#general_feedback_table").DataTable().destroy();
              getGeneralFeedbackTable(company_id);
              clearFields();
            },
          );
        },
      );
    }
  });

  /* --- Edit General Feedback --- */
  $(document).on("click", ".generalFeedbackActionBtn", function () {
    var id = $(this).attr("value"); // Get value attribute
    $.post(
      "api/general_feedback_files/general_feedback_creation_data.php",
      { id: id },
      function (response) {
        $("#general_feedback_id").val(id);
        $("#feedback_name").val(response[0].feedback_name);
      },
      "json",
    );
  });

  /* --- Delete General Feedback --- */
  $(document).on("click", ".generalFeedbackDeleteBtn", function () {
    var id = $(this).attr("value");
    swalConfirm(
      "Delete",
      "Do you want to Delete the General Feedback?",
      getgeneralFeedbackDelete,
      id,
    );
    return;
  });

  /* --- Initialize Feedback Criteria Table --- */
  initializeQuestionTable({
    tbodySelector: "#feedback_question_body",
    inputClass: "feedback_question",
    inputName: "feedback_question",
    placeholder: "Enter Feedback Criteria",
    validationMessage: "Please enter feedback criteria",
  });

  /* --- Initialize Poll Option Table --- */
  initializeQuestionTable({
    tbodySelector: "#poll_question_body",
    inputClass: "poll_option",
    inputName: "poll_option",
    placeholder: "Enter Poll Option",
    validationMessage: "Please enter poll Option",
  });

  /* --- Initialize Question Table --- */
  function initializeQuestionTable({
    tbodySelector,
    inputClass,
    inputName,
    placeholder,
    validationMessage,
  }) {
    // Add Row
    $(document).on("click", `${tbodySelector} .add-question-row`, function () {
      let isValid = true;

      $(`${tbodySelector} .${inputClass}`).each(function () {
        if ($(this).val().trim() === "") {
          $(this).focus();

          swalError("Warning", validationMessage);

          isValid = false;

          return false;
        }
      });

      if (!isValid) {
        return;
      }

      let rowCount = $(`${tbodySelector} tr`).length + 1;

      let newRow = `
        <tr>

          <td>${rowCount}</td>

          <td>
            <input
              type="text"
              class="form-control ${inputClass}"
              name="${inputName}[]"
              placeholder="${placeholder}">
          </td>

          <td>

            <button
              type="button"
              class="btn btn-success add-question-row">
              Add
            </button>

            <button
              type="button"
              class="btn btn-danger remove-question-row">
              Delete
            </button>

          </td>

        </tr>
      `;

      $(tbodySelector).append(newRow);
    });

    // Remove Row
    $(document).on(
      "click",
      `${tbodySelector} .remove-question-row`,
      function () {
        if ($(`${tbodySelector} tr`).length > 1) {
          $(this).closest("tr").remove();

          $(`${tbodySelector} tr`).each(function (index) {
            $(this)
              .find("td:first")
              .text(index + 1);
          });
        }
      },
    );
  }

  /* --- Submit Feedback Configuration --- */
  $("#submit_feedback_configuration").click(function (event) {
    event.preventDefault();

    // Form Values
    let feedback_config_company_name = $("#feedback_config_company_name").val();
    let feedback_config_department_name = $(
      "#feedback_config_department_name",
    ).val();
    let feedback_config_department_name2 = $(
      "#feedback_config_department_name2",
    ).val();
    let feedback_config_branch_name2 = $("#feedback_config_branch_name2",).val();
    let feedback_config_branch_name = $("#feedback_config_branch_name",).val();
    let feedback_config_start_date = $("#feedback_config_start_date").val();
    let feedback_config_end_date = $("#feedback_config_end_date").val();
    let feedback_title = $("#feedback_title").val();
    let scheduled_feedback_type = $("#scheduled_feedback_type").val();
    let feedback_titles_id = $("#feedback_titles_id").val();

    // Get Dynamic Questions
    let feedback_questions = [];

    $(".feedback_question").each(function () {
      let question = $(this).val().trim();

      if (question != "") {
        feedback_questions.push(question);
      }
    });

    // Validation
    var data = [
      "feedback_config_company_name",
      "feedback_config_start_date",
      "feedback_config_end_date",
      "scheduled_feedback_type",
      "feedback_title",
    ];

    var isValid = true;

    data.forEach(function (entry) {
      var fieldIsValid = validateField($("#" + entry).val(), entry);

      if (!fieldIsValid) {
        isValid = false;
      }
    });

    let departmentInstance = departmentInstances["#feedback_config_department_name"];
    let branchInstance = branchInstances["#feedback_config_branch_name"];
    let feedbackDepartmentValid = departmentInstance.getValue(true).length > 0;
    let feedbackBranchValid = branchInstance.getValue(true).length > 0;
    // Validate both fields together
    if (!feedbackDepartmentValid && !feedbackBranchValid) {
      swalError("Warning", "Please select at least one Branch or Department!");
      return false;
    }

    // Question Validation
    if (feedback_questions.length == 0) {
      swalError("Warning", "Please enter at least one feedback criteria");

      return false;
    }

    if (isValid) {
      swalConfirm(
        "Are you sure?",
        "Do you want to submit this Feedback Configuration?",
        function () {
          $.post(
            "api/scheduled_feedback_files/submit_feedback_configuration.php",
            {
              feedback_config_company_name,
              feedback_config_branch_name,
              feedback_config_branch_name2,
              feedback_config_department_name,
              feedback_config_department_name2,
              feedback_config_start_date,
              feedback_config_end_date,
              feedback_title,
              feedback_titles_id,

              // Pass Array
              feedback_questions: feedback_questions,
            },

            function (response) {
              if (response === "2") {
                swalSuccess(
                  "Success",
                  "Feedback Configuration Added Successfully!",
                );
              } else if (response === "1") {
                swalSuccess(
                  "Success",
                  "Feedback Configuration Updated Successfully!",
                );
              } else {
                swalError("Error", "Error Occurred!");
              }

              $("#feedback_config_department_name2").val("");
              $("#feedback_config_branch_name2").val("");

              // Reset Dynamic Rows
              getFeedbackConfigurationTable(feedback_config_company_name);
              resetQuestionTable({
                tbodySelector: "#feedback_question_body",
                inputClass: "feedback_question",
                inputName: "feedback_question",
                placeholder: "Enter Feedback Criteria",
              });
              clearFeedbackConfigurationFields();
              getDepartmentNameDropdown({
                company_id: feedback_config_company_name,
                dropdownSelector: "#feedback_config_department_name",
                hiddenInputSelector: "#feedback_config_department_name2",
              });
              getBranchNameDropdown({
                company_id: feedback_config_company_name,
                dropdownSelector: "#feedback_config_branch_name",
                hiddenInputSelector: "#feedback_config_branch_name2",
              });
            },
          );
        },
      );
    }
  });

  /* --- Edit Feedback Configuration --- */
  $(document).on("click", ".FeedbackConfigurationActionBtn", async function () {
    let id = $(this).attr("value");

    try {
      const response = await $.ajax({
        url: "api/scheduled_feedback_files/feedback_configuration_creation_data.php",
        type: "POST",
        data: { id: id },
        dataType: "json",
      });

      await getCompanyName();

      // Master Data
      $("#feedback_titles_id").val(id);
      $("#feedback_config_company_name").val(response.company_id);
      $("#feedback_config_department_name2").val(response.department_ids);
      await getDepartmentNameDropdown({
        company_id: response.company_id,
        dropdownSelector: "#feedback_config_department_name",
        hiddenInputSelector: "#feedback_config_department_name2",
      });
      $("#feedback_config_branch_name2").val(response.branch_ids);
      await getBranchNameDropdown({
        company_id: response.company_id,
        dropdownSelector: "#feedback_config_branch_name",
        hiddenInputSelector: "#feedback_config_branch_name2",
      });
      $("#feedback_config_start_date").val(response.start_date_time);
      $("#feedback_config_end_date").val(response.end_date_time);
      $("#feedback_title").val(response.feedback_title);

      // Clear Old Rows
      $("#feedback_question_body").empty();

      // Append Questions
      $.each(response.feedback_questions, function (index, question) {
        let row = `
                <tr>
                    <td>${index + 1}</td>
                    <td>
                        <input type="text" class="form-control feedback_question" name="feedback_question[]" value="${question}">
                    </td>
                    <td>
                        <button type="button" class="btn btn-success add-question-row"> Add </button>
                        <button type="button" class="btn btn-danger remove-question-row"> Delete </button>
                    </td>
                </tr>
            `;

        $("#feedback_question_body").append(row);
      });
    } catch (error) {
      console.error("Failed to fetch feedback configuration data:", error);
    }
  });

  /* --- Delete Feedback Configuration --- */
  $(document).on("click", ".FeedbackConfigurationDeleteBtn", function () {
    var id = $(this).attr("value");
    swalConfirm(
      "Delete",
      "Do you want to Delete the Feedback Configuration?",
      getFeedbackConfigurationDelete,
      id,
    );
    return;
  });

  /* --- Submit Rating --- */
  $("#submit_rating").click(function (event) {
    event.preventDefault();
    // Validation
    let rating_titles_id = $("#rating_titles_id").val();
    let rating_company_name = $("#rating_company_name").val();
    let rating_department_name = $("#rating_department_name").val();
    let rating_department_name2 = $("#rating_department_name2").val();
    let rating_branch_name = $("#rating_branch_name").val();
    let rating_branch_name2 = $("#rating_branch_name2").val();
    let rating_start_date = $("#rating_start_date").val();
    let rating_end_date = $("#rating_end_date").val();
    let rating_title = $("#rating_title").val();
    let rating_description = $("#rating_description").val();
    let scheduled_feedback_type = $("#scheduled_feedback_type").val();

    var data = [
      "rating_company_name",
      "rating_start_date",
      "rating_end_date",
      "rating_title",
      "rating_description",
      "scheduled_feedback_type",
    ];

    var isValid = true;
    data.forEach(function (entry) {
      var fieldIsValid = validateField($("#" + entry).val(), entry);
      if (!fieldIsValid) {
        isValid = false;
      }
    });


    let departmentInstance = departmentInstances["#rating_department_name"];
    let branchInstance = branchInstances["#rating_branch_name"];
    let ratingDepartmentValid = departmentInstance.getValue(true).length > 0;
    let ratingBranchValid = branchInstance.getValue(true).length > 0;
    // Validate both fields together
    if (!ratingDepartmentValid && !ratingBranchValid) {
      swalError("Warning", "Please select at least one Branch or Department!");
      return false;
    }

    if (isValid) {
      swalConfirm(
        "Are you sure?",
        "Do you want to submit this Rating?",
        function () {
          $.post(
            "api/rating_files/submit_rating.php",
            {
              rating_titles_id,
              rating_company_name,
              rating_branch_name,
              rating_branch_name2,
              rating_department_name,
              rating_department_name2,
              rating_start_date,
              rating_end_date,
              rating_title,
              rating_description,
            },
            function (response) {
              if (response === "2") {
                swalSuccess("Success", "Rating Added Successfully!");
              } else if (response === "1") {
                swalSuccess("Success", "Rating Updated Successfully!");
              } else {
                swalError("Error", "Error Occurred!");
              }
              $("#rating_department_name2").val("");
              $("#rating_branch_name2").val("");
              // IMPORTANT
              // Destroy old datatable before reload
              $("#rating_table").DataTable().destroy();
              getRatingTable(rating_company_name);
              clearRatingFields();
              getDepartmentNameDropdown({
                company_id: rating_company_name,
                dropdownSelector: "#rating_department_name",
                hiddenInputSelector: "#rating_department_name2",
              });
              getBranchNameDropdown({
                company_id: rating_company_name,
                dropdownSelector: "#rating_branch_name",
                hiddenInputSelector: "#rating_branch_name2",
              });
            },
          );
        },
      );
    }
  });

  /* --- Edit Rating --- */
  $(document).on("click", ".ratingActionBtn", async function () {
    let id = $(this).attr("value");

    try {
      const response = await $.ajax({
        url: "api/rating_files/rating_creation_data.php",
        type: "POST",
        data: { id: id },
        dataType: "json",
      });

      await getCompanyName();

      // Master Data
      $("#rating_titles_id").val(id);
      $("#rating_company_name").val(response.company_id);
      $("#rating_department_name2").val(response.department_ids);
      await getDepartmentNameDropdown({
        company_id: response.company_id,
        dropdownSelector: "#rating_department_name",
        hiddenInputSelector: "#rating_department_name2",
      });
      $("#rating_branch_name2").val(response.branch_ids);
      await getBranchNameDropdown({
        company_id: response.company_id,
        dropdownSelector: "#rating_branch_name",
        hiddenInputSelector: "#rating_branch_name2",
      });
      $("#rating_start_date").val(response.start_date_time);
      $("#rating_end_date").val(response.end_date_time);
      $("#rating_title").val(response.rating_title);
      $("#rating_description").val(response.rating_description);
    } catch (error) {
      console.error("Failed to fetch feedback configuration data:", error);
    }
  });

  /* --- Delete Rating --- */
  $(document).on("click", ".ratingDeleteBtn", function () {
    var id = $(this).attr("value");
    swalConfirm(
      "Delete",
      "Do you want to Delete the Rating?",
      getRatingDelete,
      id,
    );
    return;
  });

  /* --- Submit Poll --- */
  $("#submit_poll").click(function (event) {
    event.preventDefault();

    // Form Values
    let poll_company_name = $("#poll_company_name").val();
    let poll_department_name = $("#poll_department_name").val();
    let poll_department_name2 = $("#poll_department_name2").val();
    let poll_branch_name = $("#poll_branch_name").val();
    let poll_branch_name2 = $("#poll_branch_name2").val();
    let poll_start_date = $("#poll_start_date").val();
    let poll_end_date = $("#poll_end_date").val();
    let poll_title = $("#poll_title").val();
    let poll_description = $("#poll_description").val();
    let selection_type = $("#selection_type").val();
    let scheduled_feedback_type = $("#scheduled_feedback_type").val();
    let poll_titles_id = $("#poll_titles_id").val();

    // Get Dynamic Questions
    let poll_options = [];

    $(".poll_option").each(function () {
      let option = $(this).val().trim();

      if (option != "") {
        poll_options.push(option);
      }
    });

    // Validation
    var data = [
      "poll_company_name",
      "poll_start_date",
      "poll_end_date",
      "poll_title",
      "poll_description",
      "selection_type",
      "scheduled_feedback_type",
    ];

    var isValid = true;

    data.forEach(function (entry) {
      var fieldIsValid = validateField($("#" + entry).val(), entry);

      if (!fieldIsValid) {
        isValid = false;
      }
    });


    let departmentInstance = departmentInstances["#poll_department_name"];
    let branchInstance = branchInstances["#poll_branch_name"];
    let pollDepartmentValid = departmentInstance.getValue(true).length > 0;
    let pollBranchValid = branchInstance.getValue(true).length > 0;
    // Validate both fields together
    if (!pollDepartmentValid && !pollBranchValid) {
      swalError("Warning", "Please select at least one Branch or Department!");
      return false;
    }

    // Question Validation
    if (poll_options.length < 2) {
      swalError("Warning", "Please enter at least two poll options!");
      return false;
    }

    if (isValid) {
      swalConfirm(
        "Are you sure?",
        "Do you want to submit this Poll?",
        function () {
          $.post(
            "api/poll_files/submit_poll.php",
            {
              poll_company_name,
              poll_branch_name,
              poll_branch_name2,
              poll_department_name,
              poll_department_name2,
              poll_start_date,
              poll_end_date,
              poll_title,
              poll_description,
              selection_type,
              poll_titles_id,

              // Pass Array
              poll_options: poll_options,
            },

            function (response) {
              if (response === "2") {
                swalSuccess("Success", "Poll Added Successfully!");
              } else if (response === "1") {
                swalSuccess("Success", "Poll Updated Successfully!");
              } else {
                swalError("Error", "Error Occurred!");
              }

              $("#poll_department_name2").val("");
              $("#poll_branch_name2").val("");

              // Reset Dynamic Rows
              getPollTable(poll_company_name);
              resetQuestionTable({
                tbodySelector: "#poll_question_body",
                inputClass: "poll_option",
                inputName: "poll_option",
                placeholder: "Enter Poll Option",
              });
              clearPollFields();
              getDepartmentNameDropdown({
                company_id: poll_company_name,
                dropdownSelector: "#poll_department_name",
                hiddenInputSelector: "#poll_department_name2",
              });
              getBranchNameDropdown({
                company_id: poll_company_name,
                dropdownSelector: "#poll_branch_name",
                hiddenInputSelector: "#poll_branch_name2",
              });
            },
          );
        },
      );
    }
  });

  /* --- Edit Poll --- */
  $(document).on("click", ".pollActionBtn", async function () {
    let id = $(this).attr("value");

    try {
      const response = await $.ajax({
        url: "api/poll_files/poll_creation_data.php",
        type: "POST",
        data: { id: id },
        dataType: "json",
      });

      await getCompanyName();

      // Master Data
      $("#poll_titles_id").val(id);
      $("#poll_company_name").val(response.company_id);
      $("#poll_department_name2").val(response.department_ids);
      await getDepartmentNameDropdown({
        company_id: response.company_id,
        dropdownSelector: "#poll_department_name",
        hiddenInputSelector: "#poll_department_name2",
      });
      $("#poll_branch_name2").val(response.branch_ids);
      await getBranchNameDropdown({
        company_id: response.company_id,
        dropdownSelector: "#poll_branch_name",
        hiddenInputSelector: "#poll_branch_name2",
      });
      $("#poll_start_date").val(response.start_date_time);
      $("#poll_end_date").val(response.end_date_time);
      $("#poll_title").val(response.poll_title);
      $("#poll_description").val(response.poll_description);
      $("#selection_type").val(response.selection_type);

      // Clear Old Rows
      $("#poll_question_body").empty();

      // Append Questions
      $.each(response.poll_options, function (index, option) {
        let row = `
                <tr>
                    <td>${index + 1}</td>
                    <td>
                        <input type="text" class="form-control poll_option" name="poll_option[]" value="${option}">
                    </td>
                    <td>
                        <button type="button" class="btn btn-success add-question-row"> Add </button>
                        <button type="button" class="btn btn-danger remove-question-row"> Delete </button>
                    </td>
                </tr>
            `;

        $("#poll_question_body").append(row);
      });
    } catch (error) {
      console.error("Failed to fetch feedback configuration data:", error);
    }
  });

  /* --- Delete Poll --- */
  $(document).on("click", ".pollDeleteBtn", function () {
    var id = $(this).attr("value");
    swalConfirm("Delete", "Do you want to Delete the Poll?", getPollDelete, id);
    return;
  });
});

/* --- Get Company Name --- */
async function getCompanyName() {
  return new Promise((resolve, reject) => {
    $.post(
      "api/attendance_files/get_company_list.php",
      {},

      function (response) {
        let dropdown = $(
          "#general_company_name, #feedback_config_company_name, #rating_company_name, #poll_company_name",
        );
        dropdown.empty();
        dropdown.append('<option value="">Select Company Name</option>');
        $.each(response, function (index, item) {
          dropdown.append(
            `<option value="${item.id}">${item.company_name}</option>`,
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

/* --- Get Department Name Dropdown --- */
async function getDepartmentNameDropdown({
  company_id,
  dropdownSelector,
  hiddenInputSelector,
}) {
  try {
    const selectedValue = $(hiddenInputSelector).val();

    const response = await $.ajax({
      url: "api/company_creation_files/get_department_name_dropdown.php",
      type: "POST",
      data: {
        company_id,
        screen: "feedback_screen",
      },
      dataType: "json",
    });

    const instance = departmentInstances[dropdownSelector];

    instance.clearStore();
    instance.removeActiveItems();

    const selectedIds = selectedValue ? selectedValue.split(",") : [];

    const items = response.map((val) => ({
      value: val.id,
      label: val.department_name,
      selected: selectedIds.includes(val.id.toString()),
      disabled: val.disabled && !selectedIds.includes(val.id.toString()),
    }));

    instance.setChoices(items, "value", "label", true);
  } catch (err) {
    console.error("Error loading department dropdown:", err);
  }
}
/* --- Get Department Name Dropdown --- */
async function getBranchNameDropdown({
  company_id,
  dropdownSelector,
  hiddenInputSelector,
}) {
  try {
    const selectedValue = $(hiddenInputSelector).val();

    const response = await $.ajax({
      url: "api/staff_creation/company_mapped_branches.php",
      type: "POST",
      data: {
        company_id,
      },
      dataType: "json",
    });

    const instance = branchInstances[dropdownSelector];
    console.log(instance)

    instance.clearStore();
    instance.removeActiveItems();

    const selectedIds = selectedValue ? selectedValue.split(",") : [];

    const items = response.map((val) => ({
      value: val.id,
      label: val.branch_name,
      selected: selectedIds.includes(val.id.toString()),
      disabled: val.disabled && !selectedIds.includes(val.id.toString()),
    }));

    instance.setChoices(items, "value", "label", true);
  } catch (err) {
    console.error("Error loading branch dropdown:", err);
  }
}
/* --- Get General Feedback Table --- */
function getGeneralFeedbackTable(company_id) {
  $.post(
    "api/general_feedback_files/general_feedback_creation_list.php",
    { company_id },
    function (response) {
      var columnMapping = ["sno", "feedback_name", "action"];
      appendDataToTable("#general_feedback_table", response, columnMapping);
      setdtable("#general_feedback_table", "General Feedback Creation List");
    },
    "json",
  );
}

/* --- Get General Feedback Delete Table --- */
function getgeneralFeedbackDelete(id) {
  let company_id = $("#general_company_name").val();

  $.post(
    "api/general_feedback_files/delete_general_feedback.php",
    { id },
    function (response) {
      if (response == "1") {
        swalSuccess("Success", "General Feedback Deleted Successfully!");
        getGeneralFeedbackTable(company_id);
        clearFields();
      } else if (response == "2") {
        swalError("Warning", "General Feedback already answered by Employee!");
      } else {
        swalError("Warning", "Error occur While Delete CTC Info.");
      }
    },
    "json",
  );
}

/* --- Clear General Feedback Input Fields --- */
function clearFields() {
  $("#feedback_name").val("");
  $("#general_feedback_id").val("");
}

/* --- Get Feedback Configuration Table --- */
function getFeedbackConfigurationTable(company_id) {
  $.post(
    "api/scheduled_feedback_files/feedback_configuration_creation_list.php",
    { company_id },
    function (response) {
      var columnMapping = [
        "sno",
        "feedback_title",
        "start_date_time",
        "end_date_time",
        "branch_name",
        "department_name",
        "action",
      ];
      appendDataToTable(
        "#feedback_configuration_table",
        response,
        columnMapping,
      );
      setdtable(
        "#feedback_configuration_table",
        "Feedback Configuration Creation List",
      );
    },
    "json",
  );
}

/* --- Delete Feedback Configuration Table --- */
function getFeedbackConfigurationDelete(id) {
  let company_id = $("#feedback_config_company_name").val();
  $.post(
    "api/scheduled_feedback_files/delete_feedback_configuration.php",
    { id },
    function (response) {
      if (response == "1") {
        swalSuccess("Success", "Feedback Configuration Delete Successfully!");
        getFeedbackConfigurationTable(company_id);
        clearFeedbackConfigurationFields();
      } else if (response == "2") {
        swalError(
          "Warning",
          "Scheduled Feedback already answered by Employee!",
        );
      } else {
        swalError("Warning", "Error occur While Delete Team Info.");
      }
    },
    "json",
  );
}

/* --- Clear Feedback Configuration Input Fields --- */
function clearFeedbackConfigurationFields() {
  const instance = departmentInstances["#feedback_config_department_name"];

  instance.clearChoices();
  instance.removeActiveItems();
  const instance1 = branchInstances["#feedback_config_branch_name"];
    instance1.removeActiveItems();
    instance1.clearChoices();

  $("#feedback_config_start_date").val("");
  $("#feedback_config_end_date").val("");
  $("#feedback_title").val("");
  $("#feedback_titles_id").val("");

  // Reset validation borders
  $("#scheduled_feedback_configuration input").css(
    "border",
    "1px solid #cecece",
  );
  $("#scheduled_feedback_configuration select").css(
    "border",
    "1px solid #cecece",
  );
  $("#scheduled_feedback_configuration textarea").css(
    "border",
    "1px solid #cecece",
  );
  $("#feedback_config_department_name")
    .closest(".choices")
    .find(".choices__inner")
    .css("border", "1px solid #cecece");
}

/* --- Get Rating Table --- */
function getRatingTable(company_id) {
  $.post(
    "api/rating_files/rating_creation_list.php",
    { company_id },
    function (response) {
      var columnMapping = [
        "sno",
        "rating_title",
        "start_date_time",
        "end_date_time",
        "branch_name",
        "department_name",
        "info",
        "action",
      ];
      appendDataToTable("#rating_table", response, columnMapping);
      setdtable("#rating_table", "Rating Creation List");
    },
    "json",
  );
}

/* --- Delete Rating Table --- */
function getRatingDelete(id) {
  let company_id = $("#rating_company_name").val();
  $.post(
    "api/rating_files/delete_rating.php",
    { id },
    function (response) {
      if (response == "1") {
        swalSuccess("Success", "Rating Delete Successfully!");
        getRatingTable(company_id);
        clearRatingFields();
      } else if (response == "2") {
        swalError("Warning", "Rating already answered by Employee!");
      } else {
        swalError("Warning", "Error occur While Delete Team Info.");
      }
    },
    "json",
  );
}

/* --- Clear Rating Input Fields --- */
function clearRatingFields() {
  const instance = departmentInstances["#rating_department_name"];

  instance.clearChoices();
  instance.removeActiveItems();
  const instance1 = branchInstances["#rating_branch_name"];

  instance1.clearChoices();
  instance1.removeActiveItems();

  $("#rating_start_date").val("");
  $("#rating_end_date").val("");
  $("#rating_title").val("");
  $("#rating_description").val("");
  $("#rating_titles_id").val("");

  // Reset validation borders
  $("#scheduled_rating input").css("border", "1px solid #cecece");
  $("#scheduled_rating select").css("border", "1px solid #cecece");
  $("#scheduled_rating textarea").css("border", "1px solid #cecece");
  $("#rating_department_name")
    .closest(".choices")
    .find(".choices__inner")
    .css("border", "1px solid #cecece");
}

/* --- Get Poll Table --- */
function getPollTable(company_id) {
  $.post(
    "api/poll_files/poll_creation_list.php",
    { company_id },
    function (response) {
      var columnMapping = [
        "sno",
        "poll_title",
        "start_date_time",
        "end_date_time",
        "branch_name",
        "department_name",
        "selection_type",
        "info",
        "action",
      ];
      appendDataToTable("#poll_table", response, columnMapping);
      setdtable("#poll_table", "Poll Creation List");
    },
    "json",
  );
}

/* --- Delete Poll Table --- */
function getPollDelete(id) {
  let company_id = $("#poll_company_name").val();
  $.post(
    "api/poll_files/delete_poll.php",
    { id },
    function (response) {
      if (response == "1") {
        swalSuccess("Success", "Poll Delete Successfully!");
        getPollTable(company_id);
        clearPollFields();
      } else if (response == "2") {
        swalError("Warning", "Poll already answered by Employee!");
      } else {
        swalError("Warning", "Error occur While Delete Team Info.");
      }
    },
    "json",
  );
}

/* --- Clear Poll Input Fields --- */
function clearPollFields() {
  const instance = departmentInstances["#poll_department_name"];

  instance.clearChoices();
  instance.removeActiveItems();
  const instance1 = branchInstances["#poll_branch_name"];
    instance1.removeActiveItems();
    instance1.clearChoices();


  $("#poll_start_date").val("");
  $("#poll_end_date").val("");
  $("#poll_title").val("");
  $("#poll_description").val("");
  $("#selection_type").val("");
  $("#poll_titles_id").val("");

  // Reset validation borders
  $("#scheduled_poll input").css("border", "1px solid #cecece");
  $("#scheduled_poll select").css("border", "1px solid #cecece");
  $("#scheduled_poll textarea").css("border", "1px solid #cecece");
  $("#poll_department_name")
    .closest(".choices")
    .find(".choices__inner")
    .css("border", "1px solid #cecece");
}

/* --- Reset Question & Option Table --- */
resetQuestionTable({
  tbodySelector: "#feedback_question_body",
  inputClass: "feedback_question",
  inputName: "feedback_question",
  placeholder: "Enter Feedback Criteria",
});

resetQuestionTable({
  tbodySelector: "#poll_question_body",
  inputClass: "poll_option",
  inputName: "poll_option",
  placeholder: "Enter Poll Option",
});

function resetQuestionTable({
  tbodySelector,
  inputClass,
  inputName,
  placeholder,
}) {
  $(tbodySelector).html(`
    <tr>

      <td>1</td>

      <td>
        <input
          type="text"
          class="form-control ${inputClass}"
          name="${inputName}[]"
          placeholder="${placeholder}">
      </td>

      <td>
        <button
          type="button"
          class="btn btn-success add-question-row">
          Add
        </button>

        <button
          type="button"
          class="btn btn-danger remove-question-row">
          Delete
        </button>
      </td>

    </tr>
  `);
}
