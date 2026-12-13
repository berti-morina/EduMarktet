const listingId = new URLSearchParams(window.location.search).get("id");
let listing = null;

document.addEventListener("DOMContentLoaded", async () => {
    await initPage();

    if (!listingId) {
        document.getElementById("errorMessage").textContent = "Materiali nuk u gjet.";
        return;
    }

    loadListing();

    document.getElementById("exchangeForm").addEventListener("submit", sendExchangeRequest);
});

async function loadListing() {
    try {
        listing = await getData(`${API}/listingRoutes.php?action=listing&id=${listingId}`);
        showListing();
    } catch (error) {
        document.getElementById("errorMessage").textContent = error.message;
    }
}

function showListing() {
    document.title = listing.title + " - EduMarket";
    document.getElementById("detail").hidden = false;

    document.getElementById("detailImage").innerHTML = coverHtml(listing);

    const badge = document.getElementById("detailBadge");
    badge.textContent = typeLabel(listing.listing_type);
    badge.className = "badge badge-" + listing.listing_type;

    document.getElementById("detailTitle").textContent = listing.title;
    document.getElementById("detailDescription").textContent = listing.description;
    document.getElementById("infoCategory").textContent = listing.category_name || "-";
    document.getElementById("infoUniversity").textContent = listing.university_name || "-";
    document.getElementById("infoFaculty").textContent = listing.faculty || "-";
    document.getElementById("infoType").textContent = listing.material_type;
    document.getElementById("infoCondition").textContent = listing.material_condition;
    document.getElementById("infoDate").textContent = listing.published_at;
    document.getElementById("infoSeller").textContent = listing.user_name + " " + listing.user_surname;

    const extraLabel = document.getElementById("extraLabel");
    const extraValue = document.getElementById("extraValue");

    if (listing.listing_type === "sale") {
        const price = document.getElementById("detailPrice");
        price.textContent = formatPrice(listing.price);
        price.hidden = false;
        document.getElementById("rowExtra").hidden = true;
    } else if (listing.listing_type === "exchange") {
        extraLabel.textContent = "Kërkon në shkëmbim";
        extraValue.textContent = listing.wanted_material;
    } else {
        extraLabel.textContent = "Mënyra e marrjes";
        extraValue.textContent = listing.pickup_method;
    }

    showActions();
}

function showActions() {
    const actionBox = document.getElementById("actionBox");
    const isOwner = currentUser && currentUser.user_id == listing.user_id;

    if (listing.status !== "active") {
        actionBox.innerHTML = `<p class="note">Ky material nuk është më në dispozicion (${statusLabel(listing.status)}).</p>`;
        return;
    }

    if (isOwner) {
        actionBox.innerHTML = `
            <p class="note">Kjo është shpallja juaj.</p><br>
            <button class="btn btn-danger" id="closeButton">Mbyll shpalljen</button>
        `;
        document.getElementById("closeButton").addEventListener("click", closeListing);
        return;
    }

    const messageButton = `<a class="btn btn-outline" href="messages.html?to=${listing.user_id}">Dërgo mesazh</a>`;

    if (listing.listing_type === "sale") {
        actionBox.innerHTML = `
            <button class="btn btn-primary add-to-cart" data-id="${listing.listing_id}">Shto në shportë</button>
            ${messageButton}
        `;
        shownListings[listing.listing_id] = listing;
    } else if (listing.listing_type === "exchange") {
        actionBox.innerHTML = messageButton;
        document.getElementById("exchangeForm").hidden = !currentUser;

        if (!currentUser) {
            actionBox.innerHTML += `<p class="note">Për të dërguar kërkesë për shkëmbim, <a href="Login.html">kyçuni</a>.</p>`;
        }
    } else {
        actionBox.innerHTML = `
            <button class="btn btn-free" id="freeButton">Kërko falas</button>
            ${messageButton}
        `;
        document.getElementById("freeButton").addEventListener("click", requestFree);
    }
}

async function requestFree() {
    if (!currentUser) {
        redirectToLogin();
        return;
    }

    try {
        await postData(`${API}/messageRoutes.php?action=send`, {
            receiver_id: listing.user_id,
            content: `Përshëndetje! Jam i interesuar për materialin falas "${listing.title}". Kur mund të takohemi?`
        });

        window.location.href = `messages.html?to=${listing.user_id}`;
    } catch (error) {
        document.getElementById("errorMessage").textContent = error.message;
    }
}

async function sendExchangeRequest(event) {
    event.preventDefault();

    try {
        await postData(`${API}/exchangeRoutes.php?action=create`, {
            listing_id: listing.listing_id,
            offered_title: document.getElementById("offeredTitle").value,
            offered_condition: document.getElementById("offeredCondition").value,
            description: document.getElementById("exchangeDescription").value
        });

        document.getElementById("exchangeForm").hidden = true;
        document.getElementById("successMessage").innerHTML =
            `Kërkesa u dërgua! Mund ta ndiqni te <a href="profile.html#exchanges">Profili im</a>.`;
    } catch (error) {
        document.getElementById("errorMessage").textContent = error.message;
    }
}

async function closeListing() {
    if (!confirm("A jeni të sigurt që doni ta mbyllni këtë shpallje?")) return;

    try {
        await postData(`${API}/listingRoutes.php?action=close&id=${listing.listing_id}`);
        loadListing();
    } catch (error) {
        document.getElementById("errorMessage").textContent = error.message;
    }
}
