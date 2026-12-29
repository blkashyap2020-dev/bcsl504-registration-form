$(document).ready(function () {
  // 1. Auto-uppercase USN field while typing
  $("#usn").on("input", function () {
    $(this).val($(this).val().toUpperCase());
  });

  // 2. Keep phone input numeric (max 10 digits)
  $("#phone").on("input", function () {
    $(this).val($(this).val().replace(/\D/g, "").slice(0, 10));
  });

  // 3. Keep PIN code numeric (max 6 digits)
  $("#pincode").on("input", function () {
    $(this).val($(this).val().replace(/\D/g, "").slice(0, 6));
  });

  // 4. Live character counter for statement of interest
  function updateCharCount() {
    const len = $("#statement").val().length;
    $("#charCount").text(len + " / 300 characters");
  }
  updateCharCount();
  $("#statement").on("input", updateCharCount);

  // 5. Fill sample data helper (handy for live IA demo)
  $("#fillSampleBtn").on("click", function () {
    $("#fullName").val("B L Kashyapananda");
    $("#usn").val("4PM24CS021");
    $("#email").val("blkashyap2020@gmail.com");
    $("#phone").val("9019920483");
    $("#dob").val("2006-01-12");
    $('input[name="gender"][value="Male"]').prop("checked", true);
    $("#branch").val("Computer Science & Engineering");
    $("#semester").val("5th Semester");
    $("#track").val("Full-Stack Web Development");
    $('input[name="mode"][value="Hybrid"]').prop("checked", true);
    $('input[name="interests[]"]').prop("checked", false);
    $('input[name="interests[]"][value="HTML/CSS & JS"]').prop("checked", true);
    $('input[name="interests[]"][value="PHP & Backend"]').prop("checked", true);
    $('input[name="interests[]"][value="Databases & SQL"]').prop("checked", true);
    $("#address").val("1st Cross, Upper Hutha");
    $("#city").val("Bhadravathi");
    $("#state").val("Karnataka");
    $("#pincode").val("577301");
    $("#statement").val("Looking forward to building practical full-stack applications using PHP, JavaScript, and PostgreSQL.");
    $("#declaration").prop("checked", true);
    $(".field").removeClass("has-error");
    $("#formErrorSummary").slideUp(150);
    updateCharCount();
  });

  // 6. Clear errors on field change
  $(".form-control").on("input change", function () {
    $(this).closest(".field").removeClass("has-error");
  });

  $('input[name="gender"], input[name="mode"], input[name="interests[]"], #declaration').on("change", function () {
    $(this).closest(".field").removeClass("has-error");
  });

  // 7. Reset button confirmation & cleanup
  $("#registrationForm").on("reset", function () {
    setTimeout(function () {
      $(".field").removeClass("has-error");
      $("#formErrorSummary").slideUp(150);
      updateCharCount();
    }, 10);
  });

  // 8. Client-side jQuery validation before POSTing to submit.php
  $("#registrationForm").on("submit", function (e) {
    let valid = true;
    let firstError = null;

    function setError($field, condition) {
      if (condition) {
        $field.removeClass("has-error");
      } else {
        $field.addClass("has-error");
        valid = false;
        if (!firstError) {
          firstError = $field;
        }
      }
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const phoneRegex = /^[6-9]\d{9}$/;
    const usnRegex = /^[1-4][A-Z]{2}\d{2}[A-Z]{2}\d{3}$/;
    const pinRegex = /^\d{6}$/;

    setError($("#fullName").closest(".field"), $.trim($("#fullName").val()).length >= 3);
    setError($("#usn").closest(".field"), usnRegex.test($.trim($("#usn").val())));
    setError($("#email").closest(".field"), emailRegex.test($.trim($("#email").val())));
    setError($("#phone").closest(".field"), phoneRegex.test($.trim($("#phone").val())));
    setError($("#dob").closest(".field"), $.trim($("#dob").val()) !== "");
    setError($('input[name="gender"]').first().closest(".field"), $('input[name="gender"]:checked').length === 1);
    setError($("#branch").closest(".field"), $("#branch").val() !== "");
    setError($("#semester").closest(".field"), $("#semester").val() !== "");
    setError($("#track").closest(".field"), $("#track").val() !== "");
    setError($('input[name="mode"]').first().closest(".field"), $('input[name="mode"]:checked').length === 1);
    setError($('input[name="interests[]"]').first().closest(".field"), $('input[name="interests[]"]:checked').length >= 1);
    setError($("#address").closest(".field"), $.trim($("#address").val()).length >= 5);
    setError($("#city").closest(".field"), $.trim($("#city").val()).length >= 2);
    setError($("#state").closest(".field"), $.trim($("#state").val()) !== "");
    setError($("#pincode").closest(".field"), pinRegex.test($.trim($("#pincode").val())));
    setError($("#declaration").closest(".field"), $("#declaration").is(":checked"));

    if (!valid) {
      e.preventDefault();
      $("#formErrorSummary")
        .text("Please review and fix the highlighted fields before submitting your application.")
        .slideDown(200);
      if (firstError) {
        $("html, body").animate({ scrollTop: firstError.offset().top - 40 }, 300);
      }
    } else {
      $("#formErrorSummary").hide();
    }
  });
});
