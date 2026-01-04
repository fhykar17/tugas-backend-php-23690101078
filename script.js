document.addEventListener("DOMContentLoaded", () => {
  const form = document.querySelector("form");

  form.addEventListener("submit", (e) => {
    const name = form.name.value.trim();
    const message = form.message.value.trim();

    if (name.length < 3) {
      alert("Nama minimal 3 karakter");
      e.preventDefault();
      return;
    }

    if (message.length < 10) {
      alert("Pesan minimal 10 karakter");
      e.preventDefault();
    }
  });
});
