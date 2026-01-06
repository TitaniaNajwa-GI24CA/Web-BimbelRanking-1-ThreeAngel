document.addEventListener("DOMContentLoaded", function () {
  const form = document.querySelector("form");
  if (form) {
    form.addEventListener("submit", function (e) {
      const input = document.querySelector('input[name="search"]');
      if (input && input.value.trim() === "") {
        e.preventDefault();
        Swal.fire({
          icon: "warning",
          title: "Oops...",
          text: "Kolom pencarian tidak boleh kosong!"
        });
      }
    });
  }
});