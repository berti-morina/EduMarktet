document.addEventListener("DOMContentLoaded", async () => {
    const user = await initPage();

    if (!user) {
        redirectToLogin();
        return;
    }

    document.getElementById("welcome").textContent = `Mirë se erdhe, ${user.name}!`;

    document.querySelectorAll("#tabs button").forEach(button => {
        button.addEventListener("click", () => openTab(button.dataset.tab));
    });

    document.getElementById("profileForm").addEventListener("submit", saveProfile);
    document.getElementById("logoutButton").addEventListener("click", logout);

    fillProfile();

    openTab(window.location.hash.substring(1) || "info");

    window.addEventListener("hashchange", () => openTab(window.location.hash.substring(1)));
});

function openTab(tab) {
    if (!document.getElementById("tab-" + tab)) {
        tab = "info";
    }

    document.querySelectorAll(".tab").forEach(section => section.hidden = true);
    document.getElementById("tab-" + tab).hidden = false;

    document.querySelectorAll("#tabs button").forEach(button => {
        button.classList.toggle("active", button.dataset.tab === tab);
    });

    window.history.replaceState(null, "", "#" + tab);

    document.getElementById("errorMessage").textContent = "";

    if (tab === "listings") loadListings();
    if (tab === "orders") loadOrders();
    if (tab === "sales") loadSales();
    if (tab === "exchanges") loadExchanges();
}

function showError(error) {
    document.getElementById("errorMessage").textContent = error.message;
}

function showSuccess(text) {
    document.getElementById("successMessage").textContent = text;
    setTimeout(() => document.getElementById("successMessage").textContent = "", 3000);
}


async function fillProfile() {
    document.getElementById("name").value = currentUser.name;
    document.getElementById("surname").value = currentUser.surname;
    document.getElementById("email").value = currentUser.email;
    document.getElementById("telephone").value = currentUser.telephone_number;

    try {
        const universities = await getData(`${API}/universityRoutes.php?action=universities`);
        const mine = await getData(`${API}/universityRoutes.php?action=mine`);

        fillSelect(document.getElementById("university1"), universities, "university_id", "Asnjë");
        fillSelect(document.getElementById("university2"), universities, "university_id", "Asnjë");

        if (mine[0]) document.getElementById("university1").value = mine[0].university_id;
        if (mine[1]) document.getElementById("university2").value = mine[1].university_id;
    } catch (error) {
        showError(error);
    }
}

async function saveProfile(event) {
    event.preventDefault();

    const universityIds = [
        document.getElementById("university1").value,
        document.getElementById("university2").value
    ].filter(id => id !== "");

    try {
        currentUser = await postData(`${API}/userRoutes.php?action=updateMe`, {
            name: document.getElementById("name").value,
            surname: document.getElementById("surname").value,
            email: document.getElementById("email").value,
            telephone_number: document.getElementById("telephone").value,
            password: document.getElementById("password").value
        });

        await postData(`${API}/universityRoutes.php?action=setMine`, {
            university_ids: universityIds
        });

        document.getElementById("password").value = "";
        showUserArea();
        showSuccess("Të dhënat u ruajtën!");
    } catch (error) {
        showError(error);
    }
}

async function logout() {
    try {
        await postData(`${API}/userRoutes.php?action=logout`);
        window.location.href = "home.html";
    } catch (error) {
        showError(error);
    }
}


async function loadListings() {
    const table = document.getElementById("listingsTable");

    try {
        const listings = await getData(`${API}/listingRoutes.php?action=myListings`);

        if (listings.length === 0) {
            table.innerHTML = `<tr><td colspan="6">Nuk keni asnjë shpallje. <a href="publish.html">Publiko një material</a></td></tr>`;
            return;
        }

        table.innerHTML = listings.map(listing => `
            <tr>
                <td><a href="material.html?id=${listing.listing_id}">${esc(listing.title)}</a></td>
                <td>${typeLabel(listing.listing_type)}</td>
                <td>${listing.listing_type === "sale" ? formatPrice(listing.price) : "-"}</td>
                <td>${listing.published_at}</td>
                <td><span class="status status-${listing.status}">${statusLabel(listing.status)}</span></td>
                <td>
                    ${listing.status === "active"
                        ? `<button class="btn btn-danger btn-small" onclick="closeListing(${listing.listing_id})">Mbyll</button>`
                        : "-"}
                </td>
            </tr>
        `).join("");
    } catch (error) {
        showError(error);
    }
}

async function closeListing(id) {
    try {
        await postData(`${API}/listingRoutes.php?action=close&id=${id}`);
        showSuccess("Shpallja u mbyll.");
        loadListings();
    } catch (error) {
        showError(error);
    }
}

function orderItems(order) {
    return "<ul>" + order.items.map(item =>
        `<li>${esc(item.title)} - ${formatPrice(item.price_at_moment)}</li>`
    ).join("") + "</ul>";
}

async function loadOrders() {
    const list = document.getElementById("ordersList");

    try {
        const orders = await getData(`${API}/orderRoutes.php?action=myOrders`);

        if (orders.length === 0) {
            list.innerHTML = `<p class="empty">Nuk keni bërë asnjë porosi. <a href="materials.html?type=sale">Shiko materialet</a></p>`;
            return;
        }

        list.innerHTML = orders.map(order => {
            const seller = order.items[0];

            return `
                <div class="order">
                    <div class="order-head">
                        <strong>Porosia #${order.order_id} · ${formatPrice(order.total_price)}</strong>
                        <span class="status status-${order.status}">${statusLabel(order.status)}</span>
                    </div>
                    <p class="muted">${order.created_at} · Shitësi: ${esc(seller.seller_name)} ${esc(seller.seller_surname)}</p>
                    ${orderItems(order)}
                    <a class="btn btn-outline btn-small" href="messages.html?to=${seller.seller_id}">Mesazh shitësit</a>
                    ${order.status === "pending"
                        ? `<button class="btn btn-danger btn-small" onclick="changeOrder(${order.order_id}, 'cancel')">Anulo</button>`
                        : ""}
                </div>
            `;
        }).join("");
    } catch (error) {
        showError(error);
    }
}

async function loadSales() {
    const list = document.getElementById("salesList");

    try {
        const orders = await getData(`${API}/orderRoutes.php?action=sales`);

        if (orders.length === 0) {
            list.innerHTML = `<p class="empty">Ende nuk keni marrë porosi.</p>`;
            return;
        }

        list.innerHTML = orders.map(order => `
            <div class="order">
                <div class="order-head">
                    <strong>Porosia #${order.order_id} · ${formatPrice(order.total_price)}</strong>
                    <span class="status status-${order.status}">${statusLabel(order.status)}</span>
                </div>
                <p class="muted">
                    ${order.created_at} · Blerësi: ${esc(order.buyer_name)} ${esc(order.buyer_surname)}
                    · ${esc(order.buyer_email)} · ${esc(order.buyer_phone)}
                </p>
                ${orderItems(order)}
                <a class="btn btn-outline btn-small" href="messages.html?to=${order.user_id}">Mesazh blerësit</a>
                ${order.status === "pending" ? `
                    <button class="btn btn-free btn-small" onclick="changeOrder(${order.order_id}, 'complete')">Përfundo (u dorëzua)</button>
                    <button class="btn btn-danger btn-small" onclick="changeOrder(${order.order_id}, 'cancel')">Anulo</button>
                ` : ""}
            </div>
        `).join("");
    } catch (error) {
        showError(error);
    }
}

async function changeOrder(id, action) {
    try {
        await postData(`${API}/orderRoutes.php?action=${action}&id=${id}`);
        showSuccess("Porosia u përditësua.");
        loadOrders();
        loadSales();
    } catch (error) {
        showError(error);
    }
}

async function loadExchanges() {
    const receivedList = document.getElementById("receivedList");
    const sentList = document.getElementById("sentList");

    try {
        const received = await getData(`${API}/exchangeRoutes.php?action=received`);
        const sent = await getData(`${API}/exchangeRoutes.php?action=sent`);

        receivedList.innerHTML = received.length === 0
            ? `<p class="empty">Nuk keni marrë kërkesa.</p>`
            : received.map(request => `
                <div class="order">
                    <div class="order-head">
                        <strong>${esc(request.listing_title)}</strong>
                        <span class="status status-${request.status}">${statusLabel(request.status)}</span>
                    </div>
                    <p class="muted">${request.request_date} · Nga: ${esc(request.user_name)} ${esc(request.user_surname)} (${esc(request.user_email)})</p>
                    <p>Ofron: <strong>${esc(request.offered_title)}</strong> (${esc(request.offered_condition)})</p>
                    <p class="muted">${esc(request.description)}</p>
                    <br>
                    <a class="btn btn-outline btn-small" href="messages.html?to=${request.user_id}">Mesazh</a>
                    ${request.status === "pending" ? `
                        <button class="btn btn-free btn-small" onclick="answerRequest(${request.request_id}, 'accept')">Prano</button>
                        <button class="btn btn-danger btn-small" onclick="answerRequest(${request.request_id}, 'reject')">Refuzo</button>
                    ` : ""}
                </div>
            `).join("");

        sentList.innerHTML = sent.length === 0
            ? `<p class="empty">Nuk keni dërguar kërkesa.</p>`
            : sent.map(request => `
                <div class="order">
                    <div class="order-head">
                        <a href="material.html?id=${request.listing_id}"><strong>${esc(request.listing_title)}</strong></a>
                        <span class="status status-${request.status}">${statusLabel(request.status)}</span>
                    </div>
                    <p class="muted">${request.request_date} · Pronari: ${esc(request.owner_name)} ${esc(request.owner_surname)} · Ofruat: ${esc(request.offered_title)}</p>
                </div>
            `).join("");
    } catch (error) {
        showError(error);
    }
}

async function answerRequest(id, action) {
    try {
        await postData(`${API}/exchangeRoutes.php?action=${action}&id=${id}`);
        showSuccess(action === "accept" ? "Kërkesa u pranua!" : "Kërkesa u refuzua.");
        loadExchanges();
    } catch (error) {
        showError(error);
    }
}