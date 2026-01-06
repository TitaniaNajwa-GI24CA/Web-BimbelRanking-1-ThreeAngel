<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pilih Program Nilai</title>

<style>
    *{
        box-sizing:border-box;
        font-family:'Playfair Display',serif;
    }

    body{
        margin:0;
        min-height:100vh;
        background:url("../image/3.png") center/cover no-repeat;
        padding:50px;
    }

    body::before{
        content:"";
        position:fixed;
        inset:0;
        background:rgba(255,255,255,.35);
        backdrop-filter:blur(6px);
        z-index:-1;
    }

    .wrapper{
        max-width:1200px;
        margin:auto;
        background:rgba(255,255,255,.88);
        border-radius:28px;
        padding:40px;
        box-shadow:
            0 30px 70px rgba(0,0,0,.25),
            0 0 60px rgba(255,170,200,.35);
        opacity:0;
        transform:translateY(40px);
        transition:.9s;
    }

    .wrapper.show{
        opacity:1;
        transform:translateY(0);
    }

    h1{
        text-align:center;
        font-size:34px;
        margin-bottom:40px;
    }

    .program-grid{
        display:grid;
        grid-template-columns:repeat(2,1fr);
        gap:35px;
    }

    .program-card{
        background:rgba(255,255,255,.92);
        border-radius:28px;
        padding:45px 30px;
        text-align:center;
        text-decoration:none;
        color:#2f2f2f;
        box-shadow:
            0 20px 40px rgba(0,0,0,.15),
            0 0 30px rgba(255,170,200,.35);
        transition:.45s;
    }

    .program-card:hover{
        transform:translateY(-12px) scale(1.04);
        box-shadow:
            0 35px 80px rgba(0,0,0,.28),
            0 0 70px rgba(255,170,200,.55);
    }

    .badge{
        display:inline-block;
        padding:6px 18px;
        border-radius:20px;
        font-size:12px;
        font-weight:600;
        margin-bottom:20px;
    }

    .sd{background:#ffe4f1;color:#9d174d;}
    .ex{background:#ffedd5;color:#9a3412;}
    .smp{background:#dcfce7;color:#166534;}
    .sma{background:#e0e7ff;color:#3730a3;}

    .program-card h2{
        font-size:28px;
        margin-bottom:12px;
    }

    .program-card p{
        font-size:15px;
        opacity:.8;
    }

    @media(max-width:768px){
        body{padding:25px;}
        .program-grid{grid-template-columns:1fr;}
    }
</style>
</head>

<body>
    <h1>📊 Pilih Program Nilai</h1>

    <div class="program-grid">
        <a href="nilai.php?program=SD Reguler" class="program-card">
            <span class="badge sd">SD REGULER</span>
            <h2>SD Reguler</h2>
            <p>Nilai Siswa SD Reguler</p>
        </a>

        <a href="nilai.php?program=SD Exclusive" class="program-card">
            <span class="badge ex">SD EXCLUSIVE</span>
            <h2>SD Exclusive</h2>
            <p>Nilai Privat SD</p>
        </a>

        <a href="nilai.php?program=SMP Reguler" class="program-card">
            <span class="badge smp">SMP</span>
            <h2>SMP Reguler</h2>
            <p>Nilai Siswa SMP</p>
        </a>

        <a href="nilai.php?program=SMA Reguler" class="program-card">
            <span class="badge sma">SMA</span>
            <h2>SMA Reguler</h2>
            <p>Nilai Siswa SMA</p>
        </a>
    </div>
<script>
window.onload=()=>document.querySelector('.wrapper').classList.add('show');
</script>

</body>
</html>
