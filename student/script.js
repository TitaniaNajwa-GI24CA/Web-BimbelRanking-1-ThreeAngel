// 1️⃣ Filter search realtime
document.getElementById("searchInput").addEventListener("keyup", function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("#dataTable tbody tr");

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});

// 2️⃣ Efek klik baris (active)
document.querySelectorAll("#dataTable tbody tr").forEach(row => {
    row.addEventListener("click", function() {
        // Hapus class active dari baris lain
        document.querySelectorAll("#dataTable tbody tr").forEach(r => r.classList.remove("active"));
        // Tambahkan class active pada baris yang diklik
        this.classList.add("active");
    });
});

document.addEventListener("DOMContentLoaded", function () {
    document.querySelector(".wrapper").classList.add("show");
});
