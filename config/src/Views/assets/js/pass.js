var password = document.getElementById("password");
var confirmation = document.getElementById("confirmation");
var passwordStatus = document.getElementById("password-status");

function validation_password() {
    if (!password || !confirmation) {
        return;
    }

    if (password.value !== confirmation.value) {
        confirmation.setCustomValidity("Passwords do not match.");
    } else {
        confirmation.setCustomValidity("");
    }
}

function forcedVerification() {
    if (!password || !passwordStatus) {
        return;
    }

    var passwordValue = password.value;
    var hasNumber = /[0-9]/.test(passwordValue);
    var hasLetter = /[a-zA-Z]/.test(passwordValue);
    var hasSpecialCharacter = /[~!@#$%^&*\-_+=?><]/.test(passwordValue);

    if (passwordValue.length < 6) {
        passwordStatus.textContent = "Weak: enter at least 6 characters.";
        passwordStatus.style.color = "red";
    } else if (hasNumber && hasLetter && hasSpecialCharacter) {
        passwordStatus.textContent = "Strong";
        passwordStatus.style.color = "green";
    } else {
        passwordStatus.textContent = "Medium: include a number, a letter, and a special character.";
        passwordStatus.style.color = "orange";
    }
}

if (password && confirmation) {
    password.addEventListener("input", validation_password);
    confirmation.addEventListener("input", validation_password);
}

if (password) {
    password.addEventListener("input", forcedVerification);
}
