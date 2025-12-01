// script.js - simple client side validation
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("regForm");
  form.addEventListener("submit", function (e) {
    const phone = document.getElementById("phone").value.trim();
    // phone numeric and 10 digits - change as per your local format
    if (!/^\d{10}$/.test(phone)) {
      alert("Phone number must be exactly 10 digits (numbers only).");
      e.preventDefault();
      return false;
    }
    // allow normal submit to PHP
  });
});
