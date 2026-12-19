let messages = [];
let conversations = {};
let activeUserId = null;

document.addEventListener("DOMContentLoaded", async () => {
    const user = await initPage();

    if (!user) {
        redirectToLogin();
        return;
    }

    
    const to = new URLSearchParams(window.location.search).get("to");

    await loadMessages();

    if (to && to != currentUser.user_id) {
        await openConversation(to);
    }

    document.getElementById("chatForm").addEventListener("submit", sendMessage);
});


async function loadMessages() {
    try {
        messages = await getData(`${API}/messageRoutes.php?action=messages`);
    } catch (error) {
        document.getElementById("errorMessage").textContent = error.message;
        return;
    }

    conversations = {};

    messages.forEach(message => {
        const mine = message.sender_id == currentUser.user_id;
        const otherId = mine ? message.receiver_id : message.sender_id;
        const otherName = mine
            ? message.receiver_name + " " + message.receiver_surname
            : message.sender_name + " " + message.sender_surname;
        const otherRole = mine ? message.receiver_role : message.sender_role;


        conversations[otherId] = otherRole === "admin" ? "EduMarket" : otherName;
    });

    showConversationList();
}

function showConversationList() {
    const chatList = document.getElementById("chatList");
    const ids = Object.keys(conversations);

    if (ids.length === 0) {
        chatList.innerHTML = `<p class="empty" style="padding: 16px;">Nuk keni asnjë bisedë ende.</p>`;
        return;
    }

    chatList.innerHTML = "";

    ids.forEach(id => {
        const button = document.createElement("button");
        button.textContent = conversations[id];
        button.className = id == activeUserId ? "active" : "";
        button.addEventListener("click", () => openConversation(id));
        chatList.appendChild(button);
    });
}

async function openConversation(userId) {
    activeUserId = userId;

    
    if (!conversations[userId]) {
        try {
            const user = await getData(`${API}/messageRoutes.php?action=user&id=${userId}`);
            conversations[userId] = user.name + " " + user.surname;
        } catch (error) {
            document.getElementById("errorMessage").textContent = error.message;
            return;
        }
    }

    document.getElementById("chatHeader").textContent = conversations[userId];
    document.getElementById("chatForm").hidden = false;

    showConversationList();
    showMessages();
}

function showMessages() {
    const chatMessages = document.getElementById("chatMessages");

    const thread = messages.filter(message =>
        message.sender_id == activeUserId || message.receiver_id == activeUserId
    );

    if (thread.length === 0) {
        chatMessages.innerHTML = `<p class="empty">Shkruani mesazhin e parë.</p>`;
        return;
    }

    chatMessages.innerHTML = thread.map(message => `
        <div class="message ${message.sender_id == currentUser.user_id ? "mine" : ""}">
            <p class="message-text">${esc(message.content)}</p>
            <small>${message.sent_date} ${message.sent_time.substring(0, 5)}</small>
        </div>
    `).join("");

    chatMessages.scrollTop = chatMessages.scrollHeight;
}

async function sendMessage(event) {
    event.preventDefault();

    const input = document.getElementById("messageInput");

    try {
        await postData(`${API}/messageRoutes.php?action=send`, {
            receiver_id: activeUserId,
            content: input.value
        });

        input.value = "";
        await loadMessages();
        showMessages();
    } catch (error) {
        document.getElementById("errorMessage").textContent = error.message;
    }
}
