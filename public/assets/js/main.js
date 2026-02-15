/* Handles the email sign up form */

document.getElementById("signupForm").addEventListener("submit", function (e) {
    e.preventDefault();

    const form = this;
    const emailInput = document.getElementById("emailInput");

    if (!emailInput.checkValidity()) {
        form.classList.add("was-validated");
        return;
    }

    const modal = new bootstrap.Modal(document.getElementById('successModal'));
    modal.show();

    form.reset();
    form.classList.remove("was-validated");
});

