const API_URL = "http://127.0.0.1:8000/presentation/Routes/userRoutes.php";
const registerForm = document.getElementById("registerForm");
const loginForm = document.getElementById("loginForm");
const errorMessage = document.getElementById("errorMessage");
const menuToggle = document.getElementById("menuToggle");
const navMenu = document.getElementById("navMenu");

const NAME_REGEX = /^[A-Za-zËëÇç]{3,}$/;                                 
const EMAIL_REGEX = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;                      
const PHONE_REGEX = /^\+?\d{7,15}$/;                                        
const PASSWORD_REGEX = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;  

function showFieldError(id, message) {
    const input = document.getElementById(id);
    const span = document.getElementById("error-" + id);

    if (span) span.textContent = message;
    if (input) input.classList.add("input-error");
}

function clearFieldErrors(form) {
    form.querySelectorAll(".field-error").forEach(span => span.textContent = "");
    form.querySelectorAll(".input-error").forEach(input => input.classList.remove("input-error"));
}

document.querySelectorAll("#registerForm input, #loginForm input").forEach(input => {
    input.addEventListener("input", () => {
        input.classList.remove("input-error");

        const span = document.getElementById("error-" + input.id);
        if (span) span.textContent = "";
    });
});

async function readResponse(response) {
    try {
        return await response.json();
    } catch {
        return {};
    }
}

if (registerForm) {
    registerForm.addEventListener("submit", async function (event) {
        event.preventDefault();

        errorMessage.textContent = "";

        const name = document.getElementById("name").value.trim();
        const surname = document.getElementById("surname").value.trim();
        const email = document.getElementById("email").value.trim();
        const telephone_number = document.getElementById("telephone_number").value.trim();
        const password = document.getElementById("password").value;
        const confirm_password = document.getElementById("confirm_password").value;

        clearFieldErrors(registerForm);
        let valid = true;

        if (name === "") {
            showFieldError("name", "Emri është i detyrueshëm.");
            valid = false;
        } else if (!NAME_REGEX.test(name)) {
            showFieldError("name", "Emri duhet të ketë të paktën 3 shkronja (vetëm shkronja).");
            valid = false;
        }

        if (surname === "") {
            showFieldError("surname", "Mbiemri është i detyrueshëm.");
            valid = false;
        } else if (!NAME_REGEX.test(surname)) {
            showFieldError("surname", "Mbiemri duhet të ketë të paktën 3 shkronja (vetëm shkronja).");
            valid = false;
        }

        if (email === "") {
            showFieldError("email", "Email-i është i detyrueshëm.");
            valid = false;
        } else if (!EMAIL_REGEX.test(email)) {
            showFieldError("email", "Ju lutem shkruani një email valid (p.sh. emri@gmail.com).");
            valid = false;
        }

        if (telephone_number === "") {
            showFieldError("telephone_number", "Numri i telefonit është i detyrueshëm.");
            valid = false;
        } else if (!PHONE_REGEX.test(telephone_number.replace(/\s/g, ""))) {
            showFieldError("telephone_number", "Numri i telefonit duhet të ketë 7 deri në 15 shifra.");
            valid = false;
        }

        if (password === "") {
            showFieldError("password", "Fjalëkalimi është i detyrueshëm.");
            valid = false;
        } else if (!PASSWORD_REGEX.test(password)) {
            showFieldError("password", "Të paktën 8 karaktere, një shkronjë e vogël, një e madhe, një numër dhe një simbol.");
            valid = false;
        }

        if (confirm_password === "") {
            showFieldError("confirm_password", "Konfirmoni fjalëkalimin.");
            valid = false;
        } else if (password !== confirm_password) {
            showFieldError("confirm_password", "Fjalëkalimet nuk përputhen.");
            valid = false;
        }

        if (!valid) {
            return;
        }

        if (password !== confirm_password) {
            errorMessage.textContent = "Passwords do not match";
            return;
        }

        try {
            const response = await fetch(`${API_URL}?action=register`, {
                method: "POST",
                credentials: "include",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    name,
                    surname,
                    email,
                    telephone_number,
                    password
                })
            });

            const result = await readResponse(response);

            if (!response.ok) {
                throw new Error(result.message || "Registration failed");
            }

            window.location.href = "Login.html?registered=1";

        } catch (error) {
            errorMessage.textContent = error.message === "Failed to fetch"
                ? "Cannot connect to the server"
                : error.message;
        }
    });
}

if (loginForm) {
    if (new URLSearchParams(window.location.search).get("registered")) {
        document.getElementById("successMessage").textContent = "Accounti u krijua me sukses! Tani mund të kyçeni.";
    }

    loginForm.addEventListener("submit", async function (event) {
        event.preventDefault();

        errorMessage.textContent = "";

        const email = document.getElementById("email").value.trim();
        const password = document.getElementById("password").value;

        clearFieldErrors(loginForm);
        let valid = true;

        if (email === "") {
            showFieldError("email", "Email-i është i detyrueshëm.");
            valid = false;
        } else if (!EMAIL_REGEX.test(email)) {
            showFieldError("email", "Ju lutem shkruani një email valid (p.sh. emri@gmail.com).");
            valid = false;
        }

        if (password.trim() === "") {
            showFieldError("password", "Fjalëkalimi është i detyrueshëm.");
            valid = false;
        }

        if (!valid) {
            return;
        }

        try {
            const response = await fetch(`${API_URL}?action=login`, {
                method: "POST",
                credentials: "include",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    email,
                    password
                })
            });

            const result = await readResponse(response);

            if (!response.ok) {
                throw new Error(result.message || "Login failed");
            }

            if (result.data && result.data.role === "admin") {
                window.location.href = "dashboard.html";
            } else {
                window.location.href = "home.html";
            }

        } catch (error) {
            errorMessage.textContent = error.message === "Failed to fetch"
                ? "Cannot connect to the server"
                : error.message;
        }
    });
}

if (menuToggle && navMenu) {
    menuToggle.addEventListener("click", function () {
        navMenu.classList.toggle("show");
    });
}