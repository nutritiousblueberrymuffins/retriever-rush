// Author: Tony Nguyen - JS validation + Ajax for Registration & Login use case
"use strict";

var emailPattern = /^[A-Za-z0-9._%+-]+@umbc\.edu$/i;

window.onload = function () {
    var loginForm = document.getElementById("login-form");
    var signupForm = document.getElementById("signup-form");

    if (loginForm) {
        loginForm.onsubmit = validateLogin;
    }
    if (signupForm) {
        signupForm.onsubmit = validateSignup;
        document.getElementById("email").onblur = checkEmail;
    }
};

// JavaScript validation: login form
function validateLogin() {
    var email = document.getElementById("email").value.trim();
    var password = document.getElementById("password").value;
    var ok = true;

    document.getElementById("email-error").innerHTML = "";
    document.getElementById("password-error").innerHTML = "";

    if (!emailPattern.test(email)) {
        document.getElementById("email-error").innerHTML = "Enter a valid @umbc.edu email.";
        ok = false;
    }
    if (password === "") {
        document.getElementById("password-error").innerHTML = "Enter your password.";
        ok = false;
    }
    return ok;
}

// JavaScript validation: sign-up form
function validateSignup() {
    var name = document.getElementById("name").value.trim();
    var email = document.getElementById("email").value.trim();
    var password = document.getElementById("password").value;
    var ok = true;

    document.getElementById("name-error").innerHTML = "";
    document.getElementById("email-error").innerHTML = "";
    document.getElementById("password-error").innerHTML = "";

    if (!/^[A-Za-z][A-Za-z '-]+$/.test(name)) {
        document.getElementById("name-error").innerHTML = "Enter your full name (letters only).";
        ok = false;
    }
    if (!emailPattern.test(email)) {
        document.getElementById("email-error").innerHTML = "Enter a valid @umbc.edu email.";
        ok = false;
    }
    if (password.length < 8) {
        document.getElementById("password-error").innerHTML = "Password must be at least 8 characters.";
        ok = false;
    }
    return ok;
}

// Ajax: when the user leaves the email box, check if that email is already registered
function checkEmail() {
    var email = document.getElementById("email").value.trim();
    var status = document.getElementById("email-status");

    if (!emailPattern.test(email)) {
        status.innerHTML = "";
        return;
    }

    var request = new XMLHttpRequest();
    request.onreadystatechange = function () {
        if (request.readyState === 4 && request.status === 200) {
            if (request.responseText.trim() === "taken") {
                status.innerHTML = "This email is already registered.";
            } else {
                status.innerHTML = "Email is available.";
            }
        }
    };
    request.open("GET", "check_email.php?email=" + encodeURIComponent(email), true);
    request.send();
}
