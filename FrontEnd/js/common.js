// Funksione te perbashketa per te gjitha faqet e EduMarket

const API = "http://127.0.0.1:8000/presentation/Routes";

let currentUser = null;

// Shpalljet qe jane shfaqur ne faqe (per butonin "Shto ne shporte")
const shownListings = {};

// GET
async function getData(url) {
    const response = await fetch(url, {
        credentials: "include"
    });

    const result = await response.json();

    if (!response.ok || !result.success) {
        throw new Error(result.message || "Diçka shkoi keq");
    }

    return result.data;
}

// POST
async function postData(url, data = {}) {
    const response = await fetch(url, {
        method: "POST",
        credentials: "include",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify(data)
    });

    const result = await response.json();

    if (!response.ok || !result.success) {
        throw new Error(result.message || "Diçka shkoi keq");
    }

    return result.data;
}

// Thirret ne fillim te cdo faqeje
async function initPage() {
    document.getElementById("menuToggle").addEventListener("click", () => {
        document.getElementById("navMenu").classList.toggle("open");
    });

    updateCartCount();

    try {
        currentUser = await getData(`${API}/userRoutes.php?action=me`);
    } catch (error) {
        currentUser = null;
    }

    showUserArea();

    return currentUser;
}

function showUserArea() {
    const userArea = document.getElementById("userArea");

    if (!currentUser) {
        userArea.innerHTML = `<a href="Login.html">Kyçu</a> <a href="register.html">Regjistrohu</a>`;
        return;
    }

    const initials = currentUser.name.charAt(0) + currentUser.surname.charAt(0);

    userArea.innerHTML = `
        ${currentUser.role === "admin" ? '<a href="dashboard.html">Paneli</a>' : ""}
        <a href="messages.html">Mesazhet</a>
        <a href="profile.html" class="avatar" title="Profili im">${esc(initials)}</a>
    `;
}

// Nese faqja kerkon kyçje
function redirectToLogin() {
    window.location.href = "Login.html";
}

// SHPORTA (ruhet ne localStorage)
function getCart() {
    return JSON.parse(localStorage.getItem("cart") || "[]");
}

function saveCart(cart) {
    localStorage.setItem("cart", JSON.stringify(cart));
    updateCartCount();
}

function addToCart(listing) {
    const cart = getCart();

    if (currentUser && listing.user_id == currentUser.user_id) {
        return;
    }

    if (cart.some(item => item.listing_id == listing.listing_id)) {
        return;
    }

    cart.push({
        listing_id: listing.listing_id,
        title: listing.title,
        price: listing.price,
        seller_id: listing.user_id,
        seller: listing.user_name + " " + listing.user_surname,
        university: listing.university_name || "",
        condition: listing.material_condition
    });

    saveCart(cart);
}

function updateCartCount() {
    const cartCount = document.getElementById("cartCount");

    if (cartCount) {
        cartCount.textContent = getCart().length;
        cartCount.hidden = getCart().length === 0;
    }
}

// Klikimi i butonave "Shto ne shporte" ne kartela
document.addEventListener("click", event => {
    const button = event.target.closest(".add-to-cart");

    if (button) {
        addToCart(shownListings[button.dataset.id]);
    }
});

// NDIHMESE
function esc(text) {
    const div = document.createElement("div");
    div.textContent = text ?? "";
    return div.innerHTML;
}

function typeLabel(type) {
    const labels = { sale: "Shitje", free: "Falas", exchange: "Shkëmbim" };
    return labels[type] || type;
}

function statusLabel(status) {
    const labels = {
        active: "Aktive",
        reserved: "E rezervuar",
        closed: "E mbyllur",
        pending: "Në pritje",
        completed: "E përfunduar",
        cancelled: "E anuluar",
        accepted: "E pranuar",
        rejected: "E refuzuar"
    };
    return labels[status] || status;
}

function formatPrice(price) {
    return Number(price).toFixed(2) + " €";
}

function badgeText(listing) {
    if (listing.listing_type === "sale") {
        return "Shitje · " + formatPrice(listing.price);
    }
    return typeLabel(listing.listing_type);
}

// Foto e materialit ose nje kopertine e thjeshte me titull
function coverHtml(listing) {
    if (listing.image) {
        return `<img src="${listing.image}" alt="${esc(listing.title)}">`;
    }
    return `<div class="cover-placeholder">${esc(listing.title)}</div>`;
}

// Kartela e nje materiali (perdoret ne Ballina dhe Materialet)
function listingCard(listing) {
    shownListings[listing.listing_id] = listing;

    const link = `material.html?id=${listing.listing_id}`;
    let button = "";

    if (listing.listing_type === "sale") {
        button = `<button class="btn btn-outline add-to-cart" data-id="${listing.listing_id}">Shto në shportë</button>`;
    } else if (listing.listing_type === "exchange") {
        button = `<a class="btn btn-exchange" href="${link}">Kërko shkëmbim</a>`;
    } else {
        button = `<a class="btn btn-free" href="${link}">Kërko falas</a>`;
    }

    return `
        <article class="card">
            <a href="${link}" class="card-image">
                ${coverHtml(listing)}
                <span class="badge badge-${listing.listing_type}">${badgeText(listing)}</span>
            </a>
            <div class="card-body">
                <h3><a href="${link}">${esc(listing.title)}</a></h3>
                <p class="muted">${esc(listing.university_name || "Pa universitet")}${listing.faculty ? ", " + esc(listing.faculty) : ""}</p>
                <p class="muted">Gjendja: ${esc(listing.material_condition)}</p>
                <p class="seller">${esc(listing.user_name)} ${esc(listing.user_surname)}</p>
                ${button}
            </div>
        </article>
    `;
}

// Mbush nje <select> me universitete ose kategori
function fillSelect(select, items, idField, firstOption) {
    select.innerHTML = firstOption ? `<option value="">${firstOption}</option>` : "";

    items.forEach(item => {
        select.innerHTML += `<option value="${item[idField]}">${esc(item.name)}</option>`;
    });
}
