let imageData = "";

document.addEventListener("DOMContentLoaded", async () => {
    const user = await initPage();

    if (!user) {
        redirectToLogin();
        return;
    }

    loadOptions();

    const form = document.getElementById("publishForm");

    form.addEventListener("input", updatePreview);
    form.addEventListener("change", updatePreview);
    form.addEventListener("submit", publishListing);

    document.getElementById("image").addEventListener("change", readImage);

    updatePreview();
});

async function loadOptions() {
    try {
        const categories = await getData(`${API}/categoryRoutes.php?action=categories`);
        const universities = await getData(`${API}/universityRoutes.php?action=universities`);

        fillSelect(document.getElementById("category"), categories, "category_id");
        fillSelect(document.getElementById("university"), universities, "university_id", "Zgjidh universitetin");
        updatePreview();
    } catch (error) {
        document.getElementById("errorMessage").textContent = error.message;
    }
}

function selectedType() {
    return document.querySelector('input[name="listingType"]:checked').value;
}

function selectedText(id) {
    const select = document.getElementById(id);
    return select.value ? select.options[select.selectedIndex].text : "";
}

function readImage(event) {
    const file = event.target.files[0];

    if (!file) {
        imageData = "";
        updatePreview();
        return;
    }

    if (file.size > 2 * 1024 * 1024) {
        document.getElementById("errorMessage").textContent = "Foto duhet të jetë më e vogël se 2 MB.";
        event.target.value = "";
        return;
    }

    const reader = new FileReader();
    reader.onload = () => {
        imageData = reader.result;
        updatePreview();
    };
    reader.readAsDataURL(file);
}

function updatePreview() {
    const type = selectedType();

    document.getElementById("priceGroup").hidden = type !== "sale";
    document.getElementById("wantedGroup").hidden = type !== "exchange";
    document.getElementById("pickupGroup").hidden = type !== "free";

    const previewListing = {
        listing_id: 0,
        listing_type: type,
        title: document.getElementById("title").value || "Titulli i materialit",
        price: document.getElementById("price").value || 0,
        university_name: document.getElementById("university").value ? selectedText("university") : "",
        faculty: document.getElementById("faculty").value,
        material_condition: document.getElementById("condition").value,
        user_name: currentUser ? currentUser.name : "",
        user_surname: currentUser ? currentUser.surname : "",
        image: imageData
    };

    document.getElementById("preview").innerHTML = listingCard(previewListing);
}

async function publishListing(event) {
    event.preventDefault();

    const errorMessage = document.getElementById("errorMessage");
    errorMessage.textContent = "";

    const data = {
        listing_type: selectedType(),
        title: document.getElementById("title").value,
        description: document.getElementById("description").value,
        category_id: document.getElementById("category").value,
        material_condition: document.getElementById("condition").value,
        university_id: document.getElementById("university").value,
        faculty: document.getElementById("faculty").value,
        material_type: document.getElementById("materialType").value,
        price: document.getElementById("price").value,
        wanted_material: document.getElementById("wantedMaterial").value,
        pickup_method: document.getElementById("pickupMethod").value,
        image: imageData
    };

    try {
        const listing = await postData(`${API}/listingRoutes.php?action=create`, data);

        window.location.href = `material.html?id=${listing.listing_id}`;
    } catch (error) {
        errorMessage.textContent = error.message;
    }
}
