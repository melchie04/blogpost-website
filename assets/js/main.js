function toggleForm(formId) {
  const form = document.getElementById(formId);

  if (!form) {
    console.error("Form with ID " + formId + " not found!");
    return;
  }

  const isOpen = form.classList.contains("active");

  document.querySelectorAll(".hidden-form").forEach((f) => {
    f.classList.remove("active");
    if (f.id.startsWith("reply-form-")) {
      const textarea = f.querySelector("textarea");
      if (textarea) textarea.value = "";
    } else if (f.id.startsWith("edit-form-")) {
      f.reset();
    }
  });

  if (!isOpen) {
    form.classList.add("active");
  }
}
