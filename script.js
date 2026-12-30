/* Online Student Registration - client-side validation with jQuery
   Bhaskar C H (4GH24CS021) */
$(document).ready(function () {
  $("#regForm").on("submit", function (e) {
    var name  = $("#name").val().trim();
    var usn   = $("#usn").val().trim().toUpperCase();
    var dob   = $("#dob").val();
    var gender = $("input[name='gender']:checked").val();
    var email = $("#email").val().trim();
    var mobile = $("#mobile").val().trim();
    var dept  = $("#department").val();
    var sem   = $("#semester").val();
    var year  = $("#year").val();
    var addr  = $("#address").val().trim();
    var terms = $("#terms").is(":checked");
    var errors = [];

    if (!name) errors.push("Full name is required.");
    if (!/^[0-9][A-Z]{2}[0-9]{2}[A-Z]{2}[0-9]{3}$/.test(usn))
      errors.push("Enter a valid USN (e.g. 4GH24CS021).");
    if (!dob || new Date(dob) > new Date())
      errors.push("Enter a valid date of birth.");
    if (!gender) errors.push("Select your gender.");
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email))
      errors.push("Enter a valid email address.");
    if (!/^[6-9][0-9]{9}$/.test(mobile))
      errors.push("Enter a valid 10-digit Indian mobile number.");
    if (!dept) errors.push("Select your department.");
    if (!sem)  errors.push("Select your semester.");
    if (!year) errors.push("Select the academic year.");
    if (!addr) errors.push("Address is required.");
    if (!terms) errors.push("Please confirm that the information is correct.");

    var $msg = $("#formMsg");
    if (errors.length) {
      e.preventDefault();   // stop submission; PHP re-checks on the server
      $msg.removeClass("success").addClass("error")
          .html("<strong>Please correct the following:</strong><ul><li>" +
                errors.join("</li><li>") + "</li></ul>")
          .show();
      $("html, body").animate({ scrollTop: $msg.offset().top - 20 }, 400);
    } else {
      if (!confirm("Submit registration for " + name + " (" + usn + ")?")) {
        e.preventDefault();
      }
    }
  });

  /* Live feedback: highlight invalid fields while typing */
  $("#mobile").on("input", function () {
    this.value = this.value.replace(/[^0-9]/g, "").slice(0, 10);
  });
  $("#usn").on("input", function () {
    this.value = this.value.toUpperCase();
  });
});
