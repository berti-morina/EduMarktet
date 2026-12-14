document.addEventListener("DOMContentLoaded", async () => {
    const user = await initPage();

    if (!user) {
        redirectToLogin();
        return;
    }

    if (user.role !== "admin") {
        document.getElementById("errorMessage").textContent = "Kërkohet qasje si admin.";
        document.getElementById("tabs").hidden = true;
        document.querySelectorAll(".tab").forEach(tab => tab.hidden = true);
        return;
    }

    document.querySelectorAll("#tabs button").forEach(button => {
        button.addEventListener("click", () => openTab(button.dataset.tab));
    });

    document.getElementById("categoryForm").addEventListener("submit", addCategory);
    document.getElementById("universityForm").addEventListener("submit", addUniversity);

    loadCategories();
    loadUniversities();
    loadListings();
});

function openTab(tab) {
    document.querySelectorAll(".tab").forEach(section => section.hidden = true);
    document.getElementById("tab-" + tab).hidden = false;

    document.querySelectorAll("#tabs button").forEach(button => {
        button.classList.toggle("active", button.dataset.tab === tab);
    });
}

function showMessage(text, isError) {
    document.getElementById("errorMessage").textContent = isError ? text : "";
    document.getElementById("successMessage").textContent = isError ? "" : text;
}



let categoriesList = [];

async function loadCategories() {
    try {
        const categories = await getData(`${API}/categoryRoutes.php?action=categories`);
        categoriesList = categories;

        document.getElementById("categoriesTable").innerHTML = categories.map(category => `
            <tr>
                <td>${category.category_id}</td>
                <td>${esc(category.name)}</td>
                <td>${esc(category.description)}</td>
                <td>
                    <button class="btn btn-outline btn-small" onclick="editCategory(${category.category_id})">Edito</button>
                    <button class="btn btn-danger btn-small" onclick="deleteItem('categoryRoutes', ${category.category_id})">Fshij</button>
                </td>
            </tr>
        `).join("");
    } catch (error) {
        showMessage(error.message, true);
    }
}

async function addCategory(event) {
    event.preventDefault();

    try {
        const categoryId = document.getElementById("categoryId").value;
        const action = categoryId ? `update&id=${categoryId}` : "create";

        await postData(`${API}/categoryRoutes.php?action=${action}`, {
            name: document.getElementById("categoryName").value,
            description: document.getElementById("categoryDescription").value
        });

        event.target.reset();
        document.getElementById("categoryId").value = "";
        document.getElementById("categorySubmit").textContent = "Shto kategori";
        showMessage(categoryId ? "Kategoria u ndryshua!" : "Kategoria u shtua!");
        loadCategories();
    } catch (error) {
        showMessage(error.message, true);
    }
}


function editCategory(id) {
    const category = categoriesList.find(item => item.category_id == id);

    document.getElementById("categoryId").value = category.category_id;
    document.getElementById("categoryName").value = category.name;
    document.getElementById("categoryDescription").value = category.description || "";
    document.getElementById("categorySubmit").textContent = "Ruaj ndryshimet";
    document.getElementById("categoryForm").scrollIntoView({ behavior: "smooth" });
}



let universitiesList = [];

async function loadUniversities() {
    try {
        const universities = await getData(`${API}/universityRoutes.php?action=universities`);
        universitiesList = universities;

        document.getElementById("universitiesTable").innerHTML = universities.map(university => `
            <tr>
                <td>${university.university_id}</td>
                <td>${esc(university.name)}</td>
                <td>${esc(university.city)}</td>
                <td>${esc(university.country)}</td>
                <td>${esc(university.address)}</td>
                <td>
                    <button class="btn btn-outline btn-small" onclick="editUniversity(${university.university_id})">Edito</button>
                    <button class="btn btn-danger btn-small" onclick="deleteItem('universityRoutes', ${university.university_id})">Fshij</button>
                </td>
            </tr>
        `).join("");
    } catch (error) {
        showMessage(error.message, true);
    }
}

async function addUniversity(event) {
    event.preventDefault();

    try {
        const universityId = document.getElementById("universityId").value;
        const action = universityId ? `update&id=${universityId}` : "create";

        await postData(`${API}/universityRoutes.php?action=${action}`, {
            name: document.getElementById("universityName").value,
            city: document.getElementById("universityCity").value,
            country: document.getElementById("universityCountry").value,
            address: document.getElementById("universityAddress").value
        });

        event.target.reset();
        document.getElementById("universityId").value = "";
        document.getElementById("universitySubmit").textContent = "Shto universitet";
        showMessage(universityId ? "Universiteti u ndryshua!" : "Universiteti u shtua!");
        loadUniversities();
    } catch (error) {
        showMessage(error.message, true);
    }
}


function editUniversity(id) {
    const university = universitiesList.find(item => item.university_id == id);

    document.getElementById("universityId").value = university.university_id;
    document.getElementById("universityName").value = university.name;
    document.getElementById("universityCity").value = university.city;
    document.getElementById("universityCountry").value = university.country;
    document.getElementById("universityAddress").value = university.address;
    document.getElementById("universitySubmit").textContent = "Ruaj ndryshimet";
    document.getElementById("universityForm").scrollIntoView({ behavior: "smooth" });
}



async function loadListings() {
    try {
        const listings = await getData(`${API}/listingRoutes.php?action=listings`);

        if (listings.length === 0) {
            document.getElementById("listingsTable").innerHTML = `<tr><td colspan="6">Nuk ka shpallje aktive.</td></tr>`;
            return;
        }

        document.getElementById("listingsTable").innerHTML = listings.map(listing => `
            <tr>
                <td>${listing.listing_id}</td>
                <td><a href="material.html?id=${listing.listing_id}">${esc(listing.title)}</a></td>
                <td>${typeLabel(listing.listing_type)}</td>
                <td>${esc(listing.user_name)} ${esc(listing.user_surname)}</td>
                <td>${listing.published_at}</td>
                <td>
                    <button class="btn btn-outline btn-small" onclick="closeListing(${listing.listing_id})">Mbyll</button>
                    <button class="btn btn-danger btn-small" onclick="deleteItem('listingRoutes', ${listing.listing_id})">Fshij</button>
                </td>
            </tr>
        `).join("");
    } catch (error) {
        showMessage(error.message, true);
    }
}

async function closeListing(id) {
    try {
        await postData(`${API}/listingRoutes.php?action=close&id=${id}`);
        showMessage("Shpallja u mbyll.");
        loadListings();
    } catch (error) {
        showMessage(error.message, true);
    }
}


async function deleteItem(routeFile, id) {
    try {
        await postData(`${API}/${routeFile}.php?action=delete&id=${id}`);
        showMessage("U fshi me sukses.");
        loadCategories();
        loadUniversities();
        loadListings();
    } catch (error) {
        showMessage(error.message, true);
    }
}
