let notificationSummary = [];
$(document).ready(function () {
  $.post(
    "api/base_api/getSessionData.php",
    function (response) {
      if (response != null) {
        $("#search_screens").click(function () {
          let search_input = $("#search_input_").val();

          if (search_input != "") {
            $.post(
              "api/base_api/getScreens.php",
              { search_input },
              function (response) {
                let append = "";

                $.each(response, function (index, val) {
                  if (val.display_name != undefined) {
                    append +=
                      "<li class='dropdown-contents'>" +
                      "<a href='" +
                      val.module_name +
                      "'>" +
                      val.display_name +
                      "</a></li>";
                  }
                });

                $("#search_ul").empty().append(append);
              },
              "json",
            );
          }
        });

        getPageHeaderName();
        getHeaderUserName();
        getBodyContentPage();
        getNotifications();
      } else {
        window.location.href = "index.php";
      }
    },
    "json",
  );

  $(document).on("mouseenter", ".notification-row", function (e) {
    let module = $(this).data("module");

    // Only show tooltip for Regularization
    if (module !== "Regularization") {
      $("#notificationTooltip").hide();
      return;
    }

    let filteredData = notificationSummary.filter(
      (item) => item.module == module,
    );

    let html = `
        <table class="notification-table">
            <thead>
                <tr>
                    <th>Request Type</th>
                    <th>Today</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
    `;

    if (filteredData.length) {
      $.each(filteredData, function (i, row) {
        html += `
                <tr>
                    <td>${row.request_type}</td>
                    <td class="text-center">${row.today_count}</td>
                    <td class="text-center">${row.total_count}</td>
                </tr>
            `;
      });
    } else {
      html += `
            <tr>
                <td colspan="3" style="text-align:center">
                    No Data Found
                </td>
            </tr>
        `;
    }

    html += `
            </tbody>
        </table>
    `;

    $("#notificationTooltip")
      .appendTo("body")
      .html(html)
      .css({
        display: "block",
        top: e.clientY + "px",
        left: e.clientX + 15 + "px",
      });
  });

  $(document).on("mouseleave", ".notification-row", function () {
    $("#notificationTooltip").hide();
  });
});

function getCurrentPage() {
  const urlParams = new URLSearchParams(window.location.search);

  return (
    urlParams.get("page") || localStorage.getItem("currentPage") || "home_page"
  );
}

function getPageHeaderName() {
  const current_page = getCurrentPage();

  $.post(
    "api/base_api/getPageHeaderName.php",
    {
      current_page: current_page,
    },
    function (response) {
      if (response.length != 0) {
        $("#pageHeaderName").text(" - " + response.sub_menu);
      }
    },
    "json",
  );
}


function getHeaderUserName() {
    $.post(
        "api/base_api/getHeaderUserName.php",
        function (response) {

            // Display username in all locations
            $(".show-username").html(response.user_name);

            // Update both profile images
            if (response.pic != '') {
                $(".header-user-pic").attr("src", "uploads/staff_creation/staff_pic/" + response.pic);
            } else {
                $(".header-user-pic").attr("src", "img/av1.png");
            }

        },
        "json"
    );
}



function getBodyContentPage() {
  const current_page = getCurrentPage();

  $.post(
    "api/base_api/getBodyContentPage.php",
    {
      current_page: current_page,
    },
    function (response) {
      $("#main-container").html(response);

      if ($("#main-container").find(".error").length > 0) {
        $("#pageHeaderName").text("");
      }

      $.post(
        "api/base_api/getCurrentJs.php",
        {
          current_page: current_page,
        },
        function (response) {
          if (response) {
            $("footer").append(
              $("<script>", {
                type: "text/javascript",
                src: response,
              }),
            );
          }
        },
      );
    },
  );
}

function getNotifications() {
  $.post(
    "api/base_api/getNotifications.php",
    function (response) {
      notificationSummary = response;

      let moduleTotals = {};

      // STEP 1: Group by module
      $.each(response, function (i, item) {
        if (!moduleTotals[item.module]) {
          moduleTotals[item.module] = {
            today: 0,
            total: 0,
          };
        }

        moduleTotals[item.module].today += parseInt(item.today_count) || 0;
        moduleTotals[item.module].total += parseInt(item.total_count) || 0;
      });

      // STEP 2: Build HTML
      let html = `
                <table class="notification-table">
                    <thead>
                        <tr>
                            <th style="width:50%">Type</th>
                            <th style="width:25%">Today</th>
                            <th style="width:25%">Total</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

      let totalNotification = 0;

      $.each(moduleTotals, function (module, data) {
        // Convert module name to display name
        let label = module;

        if (module === "Regularization") {
          label = "Regularization";
        } else if (module === "Feedback") {
          label = "My Feedback";
        } else if (module === "rating") {
          label = "Rating";
        } else if (module === "poll") {
          label = "Poll";
        }

        html += `
                    <tr class="notification-row" data-module="${module}">
                        <td>${label}</td>
                        <td class="text-center">${data.today}</td>
                        <td class="text-center">${data.total}</td>
                    </tr>
                `;

        totalNotification += data.total;
      });

      html += `
                    </tbody>
                </table>
            `;

      $(".header-notifications").html(html);

      // Total notification count
      $(".count-label").text(totalNotification);

      if (totalNotification == 0) {
        $(".count-label").hide();
      } else {
        $(".count-label").show();
      }
    },
    "json",
  );
}

// let notificationStaff = {};

// function loadNotificationStaff() {
//   $.post(
//     "api/base_api/getNotificationStaff.php",
//     function (response) {
//       notificationStaff = {};

//       $.each(response, function (i, item) {
//         if (!notificationStaff[item.req_type]) {
//           notificationStaff[item.req_type] = [];
//         }

//         notificationStaff[item.req_type].push({
//           staff_id: item.staff_id,
//           staff_name: item.staff_name,
//         });
//       });
//     },
//     "json",
//   );
// }
