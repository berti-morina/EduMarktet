const API_URL = "http://127.0.0.1:8000/presentation/Routes/userRoutes.php";
const MESSAGES_URL = "http://127.0.0.1:8000/presentation/Routes/messageRoutes.php";

const studentsTable = document.getElementById("studentsTable");
const studentCount = document.getElementById("studentCount");
const editSection = document.getElementById("editSection");
const editForm = document.getElementById("editForm");
const errorMessage = document.getElementById("errorMessage");
const successMessage = document.getElementById("successMessage");
const contactTable = document.getElementById("contactTable");
const contactCount = document.getElementById("contactCount");
const replySection = document.getElementById("replySection");
const replyForm = document.getElementById("replyForm");

let students = [];
let contactMessages = [];
let replyOriginal = "";

document.addEventListener("DOMContentLoaded", () => {
    checkSession();
    loadStudents();
    loadContactMessages();

    document.getElementById("logoutButton").addEventListener("click", logout);
    document.getElementById("cancelEdit").addEventListener("click", cancelEdit);
    document.getElementById("cancelReply").addEventListener("click", cancelReply);

    editForm.addEventListener("submit", updateStudent);
    replyForm.addEventListener("submit", sendReply);
});

async function checkSession() {
    try {
        const response = await fetch(`${API_URL}?action=me`, {
            credentials: "include"
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            window.location.href = "login.html";
            return false;
        }

        if (result.data.role !== "admin") {
            errorMessage.textContent = "Admin access required";
            studentsTable.innerHTML = `
                <tr>
                    <td colspan="6">Admin access required</td>
                </tr>
            `;
            return false;
        }

        return true;

    } catch (error) {
        window.location.href = "login.html";
        return false;
    }
}


async function loadStudents() {
    try {
        const response = await fetch(`${API_URL}?action=users`, {
            method: "GET",
            credentials: "include"
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Could not load students");
        }

        students = result.data.filter(user => user.role === "student");

        displayStudents();

    } catch (error) {
        errorMessage.textContent = error.message;
        studentsTable.innerHTML = `
            <tr>
                <td colspan="6">${error.message}</td>
            </tr>
        `;
    }
}


function displayStudents() {
    studentsTable.innerHTML = "";

    studentCount.textContent = `${students.length} students`;

    if (students.length === 0) {
        studentsTable.innerHTML = `
            <tr>
                <td colspan="6">No students found.</td>
            </tr>
        `;
        return;
    }

    students.forEach(student => {
        const row = document.createElement("tr");

        const values = [
            student.user_id,
            student.name,
            student.surname,
            student.email,
            student.telephone_number
        ];

        values.forEach(value => {
            const cell = document.createElement("td");
            cell.textContent = value ?? "";
            row.appendChild(cell);
        });

        const actions = document.createElement("td");

        const editButton = document.createElement("button");
        editButton.textContent = "Edit";
        editButton.className = "edit-button";
        editButton.addEventListener("click", () => editStudent(student.user_id));

        const deleteButton = document.createElement("button");
        deleteButton.textContent = "Delete";
        deleteButton.className = "delete-button";
        deleteButton.addEventListener("click", () => deleteStudent(student.user_id));

        actions.append(editButton, deleteButton);
        row.appendChild(actions);

        studentsTable.appendChild(row);
    });
}


function editStudent(id) {
    const student = students.find(user => user.user_id == id);

    if (!student) return;

    document.getElementById("editId").value = student.user_id;
    document.getElementById("editName").value = student.name;
    document.getElementById("editSurname").value = student.surname;
    document.getElementById("editEmail").value = student.email;
    document.getElementById("editTelephone").value = student.telephone_number;

    editSection.hidden = false;
    editSection.scrollIntoView({ behavior: "smooth" });
}


async function updateStudent(event) {
    event.preventDefault();

    errorMessage.textContent = "";
    successMessage.textContent = "";

    const id = document.getElementById("editId").value;

    const data = {
        name: document.getElementById("editName").value,
        surname: document.getElementById("editSurname").value,
        email: document.getElementById("editEmail").value,
        telephone_number: document.getElementById("editTelephone").value,
    };

    try {
        const response = await fetch(
            `${API_URL}?action=updateUser&id=${id}`,
            {
                method: "POST",
                credentials: "include",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify(data)
            }
        );

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Could not update student");
        }

        editSection.hidden = true;
        editForm.reset();

        successMessage.textContent = "Student updated successfully!";

        await loadStudents();

    } catch (error) {
        errorMessage.textContent = error.message;
    }
}


async function deleteStudent(id) {
    errorMessage.textContent = "";
    successMessage.textContent = "";

    try {
        const response = await fetch(
            `${API_URL}?action=deleteUser&id=${id}`,
            {
                method: "POST",
                credentials: "include"
            }
        );

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Could not delete student");
        }

        successMessage.textContent = "Student deleted successfully!";

        if (document.getElementById("editId").value == id) {
            editSection.hidden = true;
        }

        await loadStudents();

    } catch (error) {
        errorMessage.textContent = error.message;
    }
}


function cancelEdit() {
    editSection.hidden = true;
    editForm.reset();
}


async function logout() {
    try {
        const response = await fetch(`${API_URL}?action=logout`, {
            method: "POST",
            credentials: "include"
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Logout failed");
        }

        window.location.href = "login.html";

    } catch (error) {
        errorMessage.textContent = error.message;
    }
}


async function loadContactMessages() {
    try {
        const response = await fetch(`${MESSAGES_URL}?action=contactMessages`, {
            method: "GET",
            credentials: "include"
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Could not load messages");
        }

        contactMessages = result.data;

        displayContactMessages();

    } catch (error) {
        contactTable.innerHTML = `
            <tr>
                <td colspan="5">${error.message}</td>
            </tr>
        `;
    }
}


function displayContactMessages() {
    contactTable.innerHTML = "";

    contactCount.textContent = `${contactMessages.length} mesazhe`;

    if (contactMessages.length === 0) {
        contactTable.innerHTML = `
            <tr>
                <td colspan="5">Nuk ka mesazhe.</td>
            </tr>
        `;
        return;
    }

    contactMessages.forEach(message => {
        const row = document.createElement("tr");

        const values = [
            message.sent_date + " " + message.sent_time.substring(0, 5),
            message.sender_name + " " + message.sender_surname,
            message.sender_email,
            message.content
        ];

        values.forEach(value => {
            const cell = document.createElement("td");
            cell.textContent = value ?? "";
            row.appendChild(cell);
        });

        const actions = document.createElement("td");

        const replyButton = document.createElement("button");
        replyButton.textContent = "Përgjigju";
        replyButton.className = "edit-button";
        replyButton.addEventListener("click", () => replyContact(message.message_id));

        actions.appendChild(replyButton);
        row.appendChild(actions);

        contactTable.appendChild(row);
    });
}


function replyContact(id) {
    const message = contactMessages.find(item => item.message_id == id);

    if (!message) return;

    document.getElementById("replyTo").value = message.sender_id;
    replyOriginal = message.content;
    document.getElementById("replyLabel").textContent =
        `Përgjigja për ${message.sender_name} ${message.sender_surname}`;
    document.getElementById("replyContent").value = "";

    replySection.hidden = false;
    replySection.scrollIntoView({ behavior: "smooth" });
}


async function sendReply(event) {
    event.preventDefault();

    errorMessage.textContent = "";
    successMessage.textContent = "";

    const data = {
        receiver_id: document.getElementById("replyTo").value,
        
        content: "Përgjigje për mesazhin tuaj:\n\"" + replyOriginal + "\"\n\n" +
            document.getElementById("replyContent").value
    };

    try {
        const response = await fetch(
            `${MESSAGES_URL}?action=send`,
            {
                method: "POST",
                credentials: "include",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify(data)
            }
        );

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Could not send reply");
        }

        replySection.hidden = true;
        replyForm.reset();

        successMessage.textContent = "Përgjigja u dërgua!";

        await loadContactMessages();

    } catch (error) {
        errorMessage.textContent = error.message;
    }
}


function cancelReply() {
    replySection.hidden = true;
    replyForm.reset();
}