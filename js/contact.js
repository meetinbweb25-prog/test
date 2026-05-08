
function validateForm() {

  var companyEl = document.getElementById("company");
  var phoneEl = document.getElementById("phone");
  var emailEl = document.getElementById("email");
  // var messageEl = document.getElementById("message");

  var company = companyEl.value.trim();
  var phone = phoneEl.value.trim();
  var email = emailEl.value.trim();
  // var message = messageEl.value.trim();

  // Company
  if (company === "") {
    alert("Company name is required");
    companyEl.focus();
    return false;
  }

  // Email
  if (email === "") {
    alert("Email is required");
    emailEl.focus();
    return false;
  }

  var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!emailRegex.test(email)) {
    alert("Invalid email format");
    emailEl.focus();
    return false;
  }

  // Phone
  if (phone === "") {
    alert("Phone number is required");
    phoneEl.focus();
    return false;
  }

  if (!/^[0-9]{10}$/.test(phone)) {
    alert("Enter valid 10 digit phone number");
    phoneEl.focus();
    return false;
  }

  // Message
  // if (message === "") {
  //   alert("Message is required");
  //   messageEl.focus();
  //   return false;
  // }

  // CAPTCHA
  if (typeof grecaptcha === "undefined") {
    alert("Captcha not loaded. Please refresh.");
    return false;
  }

  var response = grecaptcha.getResponse();
  if (response.length === 0) {
    alert("Please complete the reCAPTCHA");
    return false;
  }

  return true;
}
