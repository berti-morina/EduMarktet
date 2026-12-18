const filterForm = document.getElementById("filterForm");
const params = new URLSearchParams(window.location.search);

document.addEventListener("DOMContentLoaded", async () => {
    await initPage();

    await Promise.all([loadUniversityFilters(), loadCategoryFilters()]);

    applyUrlFilters();
    loadListings();

    filterForm.addEventListener("submit", event => {
        event.preventDefault();
        loadListings();
    });

    document.getElementById("sort").addEventListener("change", loadListings);

    document.getElementById("clearFilters").addEventListener("click", () => {
        filterForm.reset();
        document.getElementById("sort").value = "";
        history.replaceState(null, "", "materials.html");
        loadListings();
    });
});

async function loadUniversityFilters() {
    try {
        const universities = await getData(`${API}/universityRoutes.php?action=universities`);
        document.getElementById("universityFilters").innerHTML =
            checkboxList(universities, "university", "university_id");
    } catch (error) {
        console.log(error.message);
    }
}

async function loadCategoryFilters() {
    try {
        const categories = await getData(`${API}/categoryRoutes.php?action=categories`);
        document.getElementById("categoryFilters").innerHTML =
            checkboxList(categories, "category", "category_id");
    } catch (error) {
        console.log(error.message);
    }
}

function checkboxList(items, name, idField) {
    return items.map(item =>
        `<label><input type="checkbox" name="${name}" value="${item[idField]}"> ${esc(item.name)}</label>`
    ).join("");
}

function applyUrlFilters() {
    document.getElementById("search").value = params.get("search") || "";

    ["type", "university", "category", "condition"].forEach(name => {
        const value = params.get(name);
        if (!value) return;

        value.split(",").forEach(v => {
            const box = filterForm.querySelector(`input[name="${name}"][value="${CSS.escape(v)}"]`);
            if (box) box.checked = true;
        });
    });
}

function checkedValues(name) {
    return [...filterForm.querySelectorAll(`input[name="${name}"]:checked`)]
        .map(box => box.value)
        .join(",");
}

function buildQuery() {
    const query = new URLSearchParams({ action: "listings" });

    const filters = {
        search: document.getElementById("search").value.trim(),
        type: checkedValues("type"),
        university: checkedValues("university"),
        category: checkedValues("category"),
        condition: checkedValues("condition"),
        minPrice: document.getElementById("minPrice").value,
        maxPrice: document.getElementById("maxPrice").value,
        sort: document.getElementById("sort").value
    };

    for (const [key, value] of Object.entries(filters)) {
        if (value !== "") query.set(key, value);
    }

    return query;
}

async function loadListings() {
    const grid = document.getElementById("listingGrid");
    const resultCount = document.getElementById("resultCount");

    resultCount.textContent = "Duke u ngarkuar...";

    try {
        const listings = await getData(`${API}/listingRoutes.php?${buildQuery()}`);

        resultCount.textContent = `${listings.length} materiale u gjetën`;

        if (listings.length === 0) {
            grid.innerHTML = `<p class="empty">Nuk u gjet asnjë material me këto filtra.</p>`;
            return;
        }

        grid.innerHTML = listings.map(listingCard).join("");
    } catch (error) {
        resultCount.textContent = "";
        grid.innerHTML = `<p class="error">${esc(error.message)}</p>`;
    }
}