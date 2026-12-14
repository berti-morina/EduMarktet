document.addEventListener("DOMContentLoaded", async () => {
    const user = await initPage();

    if (user) {
        document.getElementById("fullName").value = user.name + " " + user.surname;
        document.getElementById("email").value = user.email;
    } else {
        document.getElementById("loginNote").hidden = false;
        document.getElementById("loginNoteSpace").hidden = false;
    }

    document.getElementById("contactForm").addEventListener("submit", sendContact);

    document.getElementById("content").addEventListener("input", () => {
        document.getElementById("content").classList.remove("input-error");
        document.getElementById("error-content").textContent = "";
    });
});

function showContentError(message) {
    document.getElementById("error-content").textContent = message;
    document.getElementById("content").classList.add("input-error");
}

async function sendContact(event) {
    event.preventDefault();

    const errorMessage = document.getElementById("errorMessage");
    const successMessage = document.getElementById("successMessage");

    errorMessage.textContent = "";
    successMessage.textContent = "";

    if (!currentUser) {
        errorMessage.textContent = "Ju lutem kyçuni për të dërguar mesazh.";
        return;
    }

    const content = document.getElementById("content").value.trim();

    document.getElementById("error-content").textContent = "";
    document.getElementById("content").classList.remove("input-error");

    if (content === "") {
        showContentError("Shkruani mesazhin.");
        return;
    }

    if (content.length < 10) {
        showContentError("Mesazhi duhet të ketë të paktën 10 karaktere.");
        return;
    }

    if (content.length > 1000) {
        showContentError("Mesazhi mund të ketë më së shumti 1000 karaktere.");
        return;
    }

    if (!/[A-Za-zËëÇç]/.test(content)) {
        showContentError("Mesazhi duhet të përmbajë tekst, jo vetëm numra ose simbole.");
        return;
    }

    try {
        await postData(`${API}/messageRoutes.php?action=contact`, {
            reason: document.getElementById("reason").value,
            content: document.getElementById("content").value
        });

        document.getElementById("content").value = "";
        successMessage.textContent = "Mesazhi u dërgua! Përgjigjen do ta merrni te Mesazhet.";
    } catch (error) {
        errorMessage.textContent = error.message;
    }
}
