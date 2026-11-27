// Small enhancements: product filters and search, the mobile filter toggle and the photo gallery.
// Everything still works without JavaScript; you just can't filter.
(function () {
  "use strict";

  // ---------- Filters and search (sale page) ----------
  const grid = document.getElementById("product-grid");
  if (grid) {
    const cards = [...grid.querySelectorAll(".product-card")];
    const checkboxes = [...document.querySelectorAll(".filters input[type=checkbox]")];
    const search = document.getElementById("search");
    const toDataKey = (group) => group.toLowerCase().replace(/\s+(\w)/g, (_, c) => c.toUpperCase()); // "Voor wie" -> "voorWie"

    function applyFilters() {
      // Ticked values per group. Within a group any value may match; every group must match.
      const chosen = {};
      for (const box of checkboxes) {
        if (box.checked) (chosen[box.dataset.group] ??= []).push(box.value);
      }
      const query = search.value.trim().toLowerCase();

      let shown = 0;
      for (const card of cards) {
        const matchesFilters = Object.entries(chosen).every(([group, values]) =>
          values.includes(card.dataset[toDataKey(group)])
        );
        const matchesSearch = !query || card.dataset.search.includes(query);
        card.hidden = !(matchesFilters && matchesSearch);
        if (!card.hidden) shown++;
      }
      document.getElementById("result-count").textContent = `${shown} ${shown === 1 ? "bril" : "brillen"}`;
      document.getElementById("no-results").hidden = shown > 0;
    }

    checkboxes.forEach((box) => box.addEventListener("change", applyFilters));
    search.addEventListener("input", applyFilters);
    document.getElementById("clear-filters").addEventListener("click", () => {
      checkboxes.forEach((box) => (box.checked = false));
      search.value = "";
      applyFilters();
    });

    const toggle = document.getElementById("filter-toggle");
    toggle.addEventListener("click", () => {
      const open = toggle.getAttribute("aria-expanded") === "true";
      toggle.setAttribute("aria-expanded", String(!open));
      document.getElementById("filter-groups").classList.toggle("open", !open);
    });
  }

  // ---------- Photo gallery (product page) ----------
  const main = document.getElementById("gallery-main");
  if (main) {
    const thumbs = document.querySelectorAll(".thumbnail");
    thumbs.forEach((thumb) =>
      thumb.addEventListener("click", () => {
        main.src = thumb.dataset.src;
        thumbs.forEach((t) => t.removeAttribute("aria-current"));
        thumb.setAttribute("aria-current", "true");
      })
    );
  }
})();
