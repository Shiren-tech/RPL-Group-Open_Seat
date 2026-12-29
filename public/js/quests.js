let quests = [];

/**
 * Fetch quests dynamically from the OpenSeat API.
 * Optionally accepts { search, category } filters.
 */
async function loadQuestsFromApi(filters = {}) {
    const params = new URLSearchParams();

    if (filters.search) {
        params.set("search", filters.search);
    }

    if (filters.category && filters.category !== "All") {
        params.set("category", filters.category);
    }

    const query = params.toString();
    const url = query ? `/api/quests?${query}` : "/api/quests";

    const response = await fetch(url, {
        credentials: "same-origin",
        headers: {
            "Accept": "application/json"
        }
    });

    if (!response.ok) {
        throw new Error("Failed to load quests from API.");
    }

    const data = await response.json();
    quests = Array.isArray(data.quests) ? data.quests : [];
    return quests;
}
