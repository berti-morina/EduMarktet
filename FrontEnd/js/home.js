document.addEventListener("DOMContentLoaded", async () => {
    await initPage();

    loadStats();
    loadUniversities();
    loadCategories();
    loadLatest();
});

async function loadStats() {
    try {
        const stats = await getData(`${API}/listingRoutes.php?action=stats`);

        document.getElementById("statListings").textContent = stats.listings;
        document.getElementById("statStudents").textContent = stats.students;
        document.getElementById("statUniversities").textContent = stats.universities;
    } catch (error) {
        console.log(error.message);
    }
}

async function loadUniversities() {
    try {
        const universities = await getData(`${API}/universityRoutes.php?action=universities`);
        fillSelect(document.getElementById("heroUniversity"), universities, "university_id", "Të gjitha universitetet");
    } catch (error) {
        console.log(error.message);
    }
}

async function loadCategories() {
    const categoryList = document.getElementById("categoryList");

    try {
        const categories = await getData(`${API}/categoryRoutes.php?action=categories`);

        categoryList.innerHTML = categories.map(category =>
            `<a href="materials.html?category=${category.category_id}">${esc(category.name)}</a>`
        ).join("");
    } catch (error) {
        categoryList.innerHTML = `<p class="error">${esc(error.message)}</p>`;
    }
}

async function loadLatest() {
    const latest = document.getElementById("latestListings");

    try {
        const listings = await getData(`${API}/listingRoutes.php?action=listings&limit=8`);

        if (listings.length === 0) {
            latest.innerHTML = `<p class="empty">Ende nuk ka materiale. <a href="publish.html">Publiko të parin!</a></p>`;
            return;
        }

        latest.innerHTML = listings.map(listingCard).join("");
    } catch (error) {
        latest.innerHTML = `<p class="error">${esc(error.message)}</p>`;
    }
}
