// SHPORTA

document.addEventListener("DOMContentLoaded", async () => {
    await initPage();

    showCart();
    loadMyRequests();

    document.getElementById("orderButton").addEventListener("click", placeOrder);
});

function showCart() {
    const cart = getCart();
    const cartItems = document.getElementById("cartItems");

    let total = 0;
    cart.forEach(item => total += Number(item.price));

    document.getElementById("itemCount").textContent = cart.length;
    document.getElementById("subtotal").textContent = formatPrice(total);
    document.getElementById("total").textContent = formatPrice(total);
    document.getElementById("orderButton").disabled = cart.length === 0;

    if (cart.length === 0) {
        cartItems.innerHTML = `<p class="empty">Shporta është e zbrazët. <a href="materials.html?type=sale">Shiko materialet në shitje</a></p>`;
        return;
    }

    cartItems.innerHTML = cart.map(item => `
        <div class="cart-item">
            <div>
                <a href="material.html?id=${item.listing_id}"><strong>${esc(item.title)}</strong></a>
                <p class="muted">${esc(item.university)} · Shitës: ${esc(item.seller)} · Gjendja: ${esc(item.condition)}</p>
                <strong>${formatPrice(item.price)}</strong>
            </div>
            <button class="btn btn-danger btn-small" onclick="removeFromCart(${item.listing_id})">Hiq</button>
        </div>
    `).join("");
}

function removeFromCart(listingId) {
    saveCart(getCart().filter(item => item.listing_id != listingId));
    showCart();
}

async function placeOrder() {
    const errorMessage = document.getElementById("errorMessage");
    errorMessage.textContent = "";

    if (!currentUser) {
        redirectToLogin();
        return;
    }

    const cart = getCart();
    const note = document.getElementById("note").value.trim();

    try {
        await postData(`${API}/orderRoutes.php?action=create`, {
            listing_ids: cart.map(item => item.listing_id)
        });

        // Mesazhi opsional i dergohet secilit shites
        if (note) {
            const sellers = [...new Set(cart.map(item => item.seller_id))];

            for (const sellerId of sellers) {
                await postData(`${API}/messageRoutes.php?action=send`, {
                    receiver_id: sellerId,
                    content: "Porosi e re: " + note
                });
            }
        }

        saveCart([]);
        showCart();
        document.getElementById("note").value = "";
        document.getElementById("successMessage").innerHTML =
            `Porosia u dërgua! Mund ta ndiqni te <a href="profile.html#orders">Porositë e mia</a>.`;
    } catch (error) {
        errorMessage.textContent = error.message;
    }
}

async function loadMyRequests() {
    if (!currentUser) return;

    const myRequests = document.getElementById("myRequests");

    try {
        const requests = await getData(`${API}/exchangeRoutes.php?action=sent`);

        if (requests.length === 0) {
            myRequests.innerHTML = `<p class="empty">Nuk keni dërguar asnjë kërkesë. <a href="materials.html?type=exchange">Shiko materialet për shkëmbim</a></p>`;
            return;
        }

        myRequests.innerHTML = requests.map(request => `
            <div class="cart-item">
                <div>
                    <a href="material.html?id=${request.listing_id}"><strong>${esc(request.listing_title)}</strong></a>
                    <p class="muted">Ofruat: ${esc(request.offered_title)} · Pronari: ${esc(request.owner_name)} ${esc(request.owner_surname)} · ${request.request_date}</p>
                </div>
                <span class="status status-${request.status}">${statusLabel(request.status)}</span>
            </div>
        `).join("");
    } catch (error) {
        myRequests.innerHTML = `<p class="error">${esc(error.message)}</p>`;
    }
}
