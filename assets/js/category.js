document.addEventListener("DOMContentLoaded", () => {
  const burger = document.querySelector(".menu-burger");
  const nav = document.querySelector(".nav-links");

  burger.addEventListener("click", () => {
    nav.classList.toggle("active");
    burger.classList.toggle("open");
  });
});

function toggleCategoryForm(mode = "", name = "", id = "") {
  const card = document.getElementById("categoryFormCard");
  if (mode === "") {
    card.style.display = "none";
    return;
  }
  card.style.display = "block";
  document.getElementById("formTitle").innerText = mode + " Category";
  document.getElementById("submitBtn").innerText =
    mode === "Add" ? "Add Category" : "Update Category";
  document.getElementById("categoryName").value = name;
  document.getElementById("categoryId").value = id;
  card.scrollIntoView({ behavior: "smooth" });
}
