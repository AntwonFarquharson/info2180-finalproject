document.addEventListener("DOMContentLoaded", function () {

    let content = document.getElementById("content");
    let website = document.getElementById("website");
    let loginForm = document.getElementById("login-form");

    // Load a page without refreshing the browser
    async function loadPage(page) {

        try {

            let response = await fetch(page);

            if (response.status === 401) {
                window.location.href = "index.php";
                return;
            }

            let data = await response.text();

            content.innerHTML = data;

        } catch (error) {

            content.textContent = "Unable to load page.";

        }

    }

    // Send form information using AJAX
    async function sendForm(url, formData) {

        let token = document.getElementById("token").value;

        formData.append("token", token);

        let response = await fetch(url, {
            method: "POST",
            body: formData
        });

        let message = await response.text();

        if (!response.ok) {
            throw new Error(message);
        }

        return message;

    }

    // Login
    if (loginForm) {

        loginForm.addEventListener("submit", async function (event) {

            event.preventDefault();

            let formData = new FormData(loginForm);

            let message = document.getElementById("login-message");

            try {

                let role = await sendForm("login.php", formData);

                document.getElementById("login-section").style.display = "none";

                website.style.display = "flex";

                if (role.trim() === "Admin") {

                    document.getElementById("users-link").style.display = "block";

                }

                loadPage("dashboard.php");

            } catch (error) {

                message.textContent = error.message;

            }

        });

    } else {

        // Load dashboard if the user is already logged in
        loadPage("dashboard.php");

    }

    // Handle navigation links
    website.addEventListener("click", async function (event) {

        let link = event.target.closest("a");

        if (!link) {
            return;
        }

        event.preventDefault();

        let page = link.getAttribute("href");

        // Logout
        if (page === "logout.php") {

            try {

                await sendForm("logout.php", new FormData());

                window.location.href = "index.php";

            } catch (error) {

                alert(error.message);

            }

        } else {

            loadPage(page);

        }

    });

    // Handle forms inside the main content area
    content.addEventListener("submit", async function (event) {

        event.preventDefault();

        let form = event.target;

        let formData = new FormData(form);

        let url = form.getAttribute("action");

        let button = form.querySelector("button[type='submit']");

        let message = form.querySelector(".message");

        button.disabled = true;

        try {

            let result = await sendForm(url, formData);

            // Adding a new user
            if (form.id === "add-user-form") {

                alert(result);

                loadPage("users.php");

            }

            // Adding a new contact
            else if (form.id === "add-contact-form") {

                alert(result);

                loadPage("dashboard.php");

            }

            // Adding a note
            else if (form.id === "add-note-form") {

                let id = formData.get("contact_id");

                loadPage("contact_details.php?id=" + id);

            }

            // Assigning or switching a contact
            else if (form.classList.contains("update-form")) {

                let id = formData.get("id");

                loadPage("contact_details.php?id=" + id);

            }

        } catch (error) {

            if (message) {

                message.textContent = error.message;

                message.classList.add("error");

            } else {

                alert(error.message);

            }

        } finally {

            button.disabled = false;

        }

    });

});