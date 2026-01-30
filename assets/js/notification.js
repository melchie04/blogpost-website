document.addEventListener("DOMContentLoaded", function () {
  setTimeout(function () {
    const errorMsg = document.getElementById("flash-error");
    const successMsg = document.getElementById("flash-success");

    if (errorMsg) {
      errorMsg.style.transition = "opacity 0.5s ease";
      errorMsg.style.opacity = "0";
      setTimeout(() => (errorMsg.style.display = "none"), 500);
    }

    if (successMsg) {
      successMsg.style.transition = "opacity 0.5s ease";
      successMsg.style.opacity = "0";
      setTimeout(() => (successMsg.style.display = "none"), 500);
    }
  }, 3000);
});
