document.addEventListener("DOMContentLoaded", async () => {
    await initPage();

    try {
        const stats = await getData(`${API}/listingRoutes.php?action=stats`);

        document.getElementById("statListings").textContent = stats.listings;
        document.getElementById("statStudents").textContent = stats.students;
        document.getElementById("statUniversities").textContent = stats.universities;
    } catch (error) {
        console.log(error.message);
    }
});
