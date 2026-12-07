const detailsButtons = document.querySelectorAll(".details-button");

for (const button of detailsButtons) {
    button.hidden = false;
    button.addEventListener("click", function () {
        const details = document.getElementById(button.getAttribute("aria-controls"));
        details.hidden = !details.hidden;
        button.setAttribute("aria-expanded", String(!details.hidden));
        button.textContent = details.hidden ? "Quick details" : "Hide details";
    });
}

const slideImage = document.querySelector("#slide-image");

if (slideImage) {
    const photos = [
        "images/stadium-01-king-salman.jpg",
        "images/stadium-03-prince-mohammed.jpg",
        "images/stadium-13-aramco.jpg"
    ];
    const captions = [
        "King Salman International Stadium",
        "Prince Mohammed bin Salman Stadium",
        "Aramco Stadium"
    ];
    let slide = 0;

    function showSlide() {
        slideImage.src = photos[slide];
        slideImage.alt = captions[slide];
        document.querySelector("#slide-caption").textContent = captions[slide];
    }

    document.querySelector("#slide-controls").hidden = false;
    document.querySelector("#next-slide").addEventListener("click", function () {
        slide = (slide + 1) % photos.length;
        showSlide();
    });
    document.querySelector("#previous-slide").addEventListener("click", function () {
        slide = (slide + photos.length - 1) % photos.length;
        showSlide();
    });
}

const accountForm = document.querySelector("#account-form");

if (accountForm) {
    accountForm.noValidate = true;
    accountForm.addEventListener("submit", function (event) {
        const email = document.querySelector("#email");
        const password = document.querySelector("#password");
        const message = document.querySelector("#form-message");
        message.textContent = "";

        if (email.value.trim() === "" || password.value.trim() === "") {
            event.preventDefault();
            message.textContent = "Enter your email and password.";
            if (email.value.trim() === "") {
                email.focus();
            } else {
                password.focus();
            }
        } else if (email.validity.typeMismatch) {
            event.preventDefault();
            message.textContent = "Enter a valid email address.";
            email.focus();
        } else if (!accountForm.checkValidity()) {
            event.preventDefault();
            accountForm.reportValidity();
        }
    });
}
