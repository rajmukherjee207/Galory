// document.addEventListener('DOMContentLoaded', function () {
//     const filterButtons = document.querySelectorAll('.filter-btn');
//     const items = document.querySelectorAll('.filter-item');

//     function filterItems(filter) {
//         items.forEach(item => {
//             if (filter === 'all' || item.classList.contains(filter)) {
//                 item.classList.add('show');
//             } else {
//                 item.classList.remove('show');
//             }
//         });
//     }

//     filterButtons.forEach(btn => {
//         btn.addEventListener('click', function () {
//             filterButtons.forEach(b => b.classList.remove('active'));
//             this.classList.add('active');
//             const filter = this.getAttribute('data-filter');
//             filterItems(filter);
//         });
//     });

//     // Show all items on load
//     filterItems('all');
// });



// FILTER FUNCTIONALITY
document.querySelectorAll(".filter-btn").forEach((btn) => {
  btn.addEventListener("click", () => {
    document.querySelectorAll(".filter-btn").forEach(b => b.classList.remove("active"));
    btn.classList.add("active");
    
    const filter = btn.getAttribute("data-filter");
    const items = document.querySelectorAll(".gallery-item");

    let visibleCount = 0;

    items.forEach((item, index) => {
      const matches = filter === "all" || item.classList.contains(filter);
      if (matches && visibleCount < 6) {
        item.style.display = "block";
        visibleCount++;
      } else {
        item.style.display = "none";
      }
    });

    // Reset Load More state
    document.getElementById("loadMoreBtn").style.display = (visibleCount < items.length) ? "inline-block" : "none";
    document.getElementById("loadMoreBtn").setAttribute("data-filter", filter);
    document.getElementById("loadMoreBtn").setAttribute("data-visible", visibleCount);
  });
});

// LOAD MORE FUNCTIONALITY
document.getElementById("loadMoreBtn").addEventListener("click", function () {
  const filter = this.getAttribute("data-filter");
  let visible = parseInt(this.getAttribute("data-visible"));
  const items = document.querySelectorAll(".gallery-item");
  let count = 0;

  items.forEach((item, index) => {
    const matches = filter === "all" || item.classList.contains(filter);
    if (matches && index >= visible && count < 3) {
      item.style.display = "block";
      count++;
    }
  });

  visible += count;
  this.setAttribute("data-visible", visible);

  const totalFiltered = Array.from(items).filter(item =>
    filter === "all" || item.classList.contains(filter)
  );

  if (visible >= totalFiltered.length) {
    this.style.display = "none";
  }
});

// INITIAL SHOW
window.addEventListener("DOMContentLoaded", () => {
  const items = document.querySelectorAll(".gallery-item");
  items.forEach((item, index) => {
    item.style.display = (index < 6) ? "block" : "none";
  });

  document.getElementById("loadMoreBtn").setAttribute("data-filter", "all");
  document.getElementById("loadMoreBtn").setAttribute("data-visible", 6);
});

