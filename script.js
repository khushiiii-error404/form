$(document).ready(function () {
  // Small jQuery check before the form is submitted.
  $("#registrationForm").on("submit", function (event) {
    const phone = $("#phone").val().trim();

    if (!/^[0-9]{10}$/.test(phone)) {
      event.preventDefault();
      alert("Please enter a valid 10-digit phone number.");
      $("#phone").focus();
      return;
    }

    // HTML required fields and email validation are also checked by the browser.
  });
});
