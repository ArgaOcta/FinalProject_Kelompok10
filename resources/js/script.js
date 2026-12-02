// Navigasi halaman aktif dan filter daftar aktivitas.
const tabs = document.querySelectorAll(".tab");
const cards = document.querySelectorAll(".activity-card");
const searchInput = document.getElementById("searchInput");
const visibleCount = document.getElementById("visibleCount");

let activeFilter = "all";

function updateActivities() {
  const keyword = searchInput.value.trim().toLowerCase();
  let visible = 0;

  cards.forEach((card) => {
    const matchesStatus = activeFilter === "all" || card.dataset.status === activeFilter;
    const matchesSearch = card.textContent.toLowerCase().includes(keyword);
    const showCard = matchesStatus && matchesSearch;

    card.classList.toggle("hidden-card", !showCard);
    if (showCard) visible++;
  });

  visibleCount.textContent = `${visible} dari 21`;
}

tabs.forEach((tab) => {
  tab.addEventListener("click", () => {
    tabs.forEach((item) => item.classList.remove("active"));
    tab.classList.add("active");
    activeFilter = tab.dataset.filter;
    updateActivities();
  });
});

searchInput.addEventListener("input", updateActivities);

document.querySelectorAll(".main-nav a").forEach((link) => {
  link.addEventListener("click", (event) => {
    event.preventDefault();
    document.querySelectorAll(".main-nav a").forEach((item) => item.classList.remove("active"));
    link.classList.add("active");
  });
});
