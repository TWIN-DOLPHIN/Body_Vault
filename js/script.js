document.addEventListener(
"wheel",
function (e) {
if (e.target.type === "number" && document.activeElement === e.target) {
e.preventDefault();
}
},
{ passive: false },
);

// MENU
let closer = document.querySelector("#closer");
let navbar = document.querySelector(".navbar");

if (closer && navbar) {
closer.onclick = () => {
closer.style.display = "none";
navbar.classList.remove("active");
};
}

let menuBtn = document.querySelector("#menu-btn");

if (menuBtn && closer && navbar) {
menuBtn.onclick = () => {
closer.style.display = "block";
navbar.classList.toggle("active");
};
}

// SEARCH
let searchForm = document.querySelector(".header .search__form");
let searchBtn = document.querySelector("#search-btn");

if (searchBtn && searchForm) {
searchBtn.onclick = () => {
searchForm.classList.toggle("active");
};
}

window.onscroll = () => {
if (searchForm) {
searchForm.classList.remove("active");
}
};

// SLIDER
let slides = document.querySelectorAll(".home .slides__container .slide");
let index = 0;

function next() {
if (!slides.length) return;

slides[index].classList.remove("active");
index = (index + 1) % slides.length;
slides[index].classList.add("active");

}

function prev() {
if (!slides.length) return;

slides[index].classList.remove("active");
index = (index - 1 + slides.length) % slides.length;
slides[index].classList.add("active");

}

// AJAX FAVORITE / WISHLIST
document.addEventListener("submit", async function (e) {
let form = e.target;

if (!form.matches('form[action="save_product.php"]')) return;

e.preventDefault();

let button = e.submitter;

if (!button) return;

button.disabled = true;

try {
    let data = new FormData(form);
    data.set("action", button.value);

    let response = await fetch(form.getAttribute("action"), {
        method: "POST",
        body: data,
        headers: {
            "X-Requested-With": "XMLHttpRequest",
        },
    });

    let result = await response.json();

    if (response.status === 401) {
        window.location.href = "login.php";
        return;
    }

    if (!response.ok || !result.success) {
        alert(result.message || "Something went wrong.");
        return;
    }

    // REMOVE CARD FROM ITS OWN COLLECTION
    let list = form.closest("[data-list]");
    let action = button.value;

    if (
        list &&
        list.dataset.list === action &&
        !result.saved
    ) {
        let card = form.closest(".box");

        if (card) {
            card.remove();
        }

        // SHOW EMPTY STATE
        if (!list.querySelector(".box")) {
            let empty = document.createElement("div");
            empty.className = "empty__state";

            let title = document.createElement("h3");
            title.textContent = list.dataset.emptyTitle;

            let message = document.createElement("p");
            message.textContent = list.dataset.emptyMessage;

            let link = document.createElement("a");
            link.href = "shop.php";
            link.className = "btn";
            link.textContent = "Explore Inventory";

            empty.append(title, message, link);
            list.appendChild(empty);
        }

        return;
    }

    // UPDATE BUTTON STATE ON OTHER PAGES
    let icon = button.querySelector("i");

    if (icon) {
        icon.classList.toggle("active", result.saved);
    }

    button.classList.toggle("active", result.saved);

} catch (error) {
    console.error("AJAX Error:", error);
    alert("Something went wrong. Please try again.");
} finally {
    button.disabled = false;
}

});

// LIVE HEADER SEARCH
const searchInput = document.querySelector("#search-box");
const searchResults = document.querySelector("#search-results");
let searchTimer;
let searchRequest;

if (searchInput && searchResults) {

const closeSearch = () => {
    searchResults.hidden = true;
    searchInput.setAttribute("aria-expanded", "false");
};

const addSearchGroup = (title, items) => {
    if (!items.length) return;

    const group = document.createElement("div");
    group.className = "search__group";

    const heading = document.createElement("h3");
    heading.textContent = title;
    group.appendChild(heading);

    items.forEach(item => {
        const link = document.createElement("a");
        link.className = "search__item";
        link.href = item.url;

        const name = document.createElement("span");
        name.textContent = item.name;
        link.appendChild(name);

        if (item.detail) {
            const detail = document.createElement("small");
            detail.textContent = item.detail;
            link.appendChild(detail);
        }

        group.appendChild(link);
    });

    searchResults.appendChild(group);
};

searchInput.addEventListener("input", () => {
    clearTimeout(searchTimer);

    if (searchRequest) searchRequest.abort();

    const query = searchInput.value.trim();
    searchResults.replaceChildren();

    if (query.length < 2) {
        closeSearch();
        return;
    }

    searchResults.hidden = false;
    searchInput.setAttribute("aria-expanded", "true");

    searchResults.innerHTML =
        '<p class="search__loading">SEARCHING RECORDS...</p>';

    searchTimer = setTimeout(async () => {
        searchRequest = new AbortController();

        try {
            const response = await fetch(
                `search.php?q=${encodeURIComponent(query)}`,
                {
                    signal: searchRequest.signal,
                    headers: {
                        "X-Requested-With": "XMLHttpRequest"
                    }
                }
            );

            if (!response.ok) {
                throw new Error("Search request failed");
            }

            const data = await response.json();

            searchResults.replaceChildren();

            addSearchGroup("PRODUCTS", data.products || []);
            addSearchGroup("BLOG ARCHIVES", data.blogs || []);
            addSearchGroup("PERSONNEL", data.team || []);
            addSearchGroup("WEBSITE PAGES", data.pages || []);
            addSearchGroup("FOOTER SECTIONS", data.footer || []);

            if (!searchResults.children.length) {
                const empty = document.createElement("p");
                empty.className = "search__empty";

                empty.textContent =
                    "No matching records found. The archives remain suspiciously quiet.";

                searchResults.appendChild(empty);
            }

        } catch (error) {
            if (error.name !== "AbortError") {
                searchResults.innerHTML =
                    '<p class="search__empty">Search records are temporarily unavailable.</p>';
            }
        }

    }, 250);
});

document.addEventListener("click", event => {
    if (!event.target.closest(".search__wrap")) {
        closeSearch();
    }
});

searchInput.addEventListener("keydown", event => {
    if (event.key === "Escape") {
        closeSearch();
    }
});

}