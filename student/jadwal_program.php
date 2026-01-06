<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pilih Program Jadwal</title>

<style>
/* =========================
   RESET & FONT
========================= */
* {
    box-sizing: border-box;
    font-family: 'Playfair Display', serif;
}

/* =========================
   BACKGROUND
========================= */
body {
    margin: 0;
    min-height: 100vh;
    background: url("../image/3.png") center/cover no-repeat;
    padding: 50px;
}

/* overlay blur */
body::before {
    content: "";
    position: fixed;
    inset: 0;
    background: rgba(255,255,255,0.35);
    backdrop-filter: blur(6px);
    z-index: -1;
}

/* =========================
   WRAPPER FLOAT EFFECT
========================= */
.wrapper {
    max-width: 1200px;
    margin: auto;
    background: rgba(255,255,255,0.88);
    border-radius: 28px;
    padding: 40px;
    box-shadow: 
        0 30px 70px rgba(0,0,0,0.25),
        0 0 60px rgba(170,150,255,0.35);
    opacity: 0;
    transform: translateY(40px);
    transition: opacity .9s ease, transform .9s ease;
}

.wrapper.show {
    opacity: 1;
    transform: translateY(0);
}

/* =========================
   JUDUL
========================= */
h1 {
    margin-bottom: 35px;
    font-size: 34px;
    color: #2f2f2f;
    text-align: center;
}

/* =========================
   PROGRAM CARD GRID
========================= */
.program-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 35px;
    margin-top: 40px;
}

/* =========================
   PROGRAM CARD
========================= */
.program-card {
    background: rgba(255,255,255,0.9);
    border-radius: 28px;
    padding: 45px 30px;
    text-align: center;
    text-decoration: none;
    color: #2f2f2f;
    box-shadow:
        0 20px 40px rgba(0,0,0,0.15),
        0 0 30px rgba(170,150,255,0.35);
    transition: all 0.45s ease;
    position: relative;
}

.program-card:hover {
    transform: translateY(-12px) scale(1.04);
    box-shadow:
        0 35px 80px rgba(0,0,0,0.28),
        0 0 70px rgba(170,150,255,0.55);
}

/* =========================
   BADGE
========================= */
.program-card .badge {
    display: inline-block;
    padding: 6px 18px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 1px;
    margin-bottom: 22px;
}

/* Badge Colors */
.badge.sd {
    background: #e0e7ff;
    color: #3730a3;
}

.badge.exclusive {
    background: #fde68a;
    color: #92400e;
}

.badge.smp {
    background: #bbf7d0;
    color: #065f46;
}

.badge.sma {
    background: #fecaca;
    color: #7f1d1d;
}

/* =========================
   TEXT
========================= */
.program-card h2 {
    font-size: 28px;
    margin-bottom: 12px;
}

.program-card p {
    font-size: 15px;
    opacity: 0.8;
}

/* =========================
   RESPONSIVE
========================= */
@media (max-width: 768px) {
    body {
        padding: 25px;
    }

    .program-grid {
        grid-template-columns: 1fr;
    }

    h1 {
        font-size: 26px;
    }
}
</style>
</head>

<body>
    <h1>📅 Pilih Program Jadwal</h1>
    <div class="program-grid">
        <a href="jadwal.php?program=SD Reguler" class="program-card">
            <span class="badge sd">SD REGULER</span>
            <h2>SD Reguler</h2>
            <p>Jadwal Bimbel SD Reguler</p>
        </a>

        <a href="jadwal.php?program=SD Exclusive" class="program-card">
            <span class="badge exclusive">SD EXCLUSIVE</span>
            <h2>SD Exclusive</h2>
            <p>Jadwal Bimbel SD Exclusive</p>
        </a>

        <a href="jadwal.php?program=SMP Reguler" class="program-card">
            <span class="badge smp">SMP</span>
            <h2>SMP Reguler</h2>
            <p>Jadwal Bimbel SMP</p>
        </a>

        <a href="jadwal.php?program=SMA Reguler" class="program-card">
            <span class="badge sma">SMA</span>
            <h2>SMA Reguler</h2>
            <p>Jadwal Bimbel SMA</p>
        </a>
    </div>

<script>
window.onload = () => {
    document.querySelector('.wrapper').classList.add('show');
};
</script>

</body>
</html>
