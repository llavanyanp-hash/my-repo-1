document.addEventListener("DOMContentLoaded", function() {

    const form = document.getElementById("admissionForm");

    if (form) {
        form.addEventListener("submit", function(event) {

            if (!form.checkValidity()) {
                event.preventDefault();
                form.reportValidity();
            }

        });
    }

    console.log("Bright Future College Website Loaded");

});