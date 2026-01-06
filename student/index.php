<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            height: 100vh;
            background: url("../image/3.png") center/cover no-repeat;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Playfair Display', serif;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(255,255,255,0.35);
            backdrop-filter: blur(5px);
        }

        .container {
            position: relative;
            width: 85%;
            height: 75%;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 55px;
            z-index: 2;
        }

        .card {
            position: relative;
            border-radius: 40px;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-decoration: none;
            color: #282626ff;
            overflow: hidden;
            transition: 
                transform 0.35s ease,
                box-shadow 0.35s ease;
            box-shadow: 0 30px 60px rgba(0,0,0,0.35);
            opacity: 0;
            animation: floatIn 0.9s ease forwards;
            cursor: pointer;
            outline: none;
            isolation: isolate;
        }

        .card:hover,
        .card:focus,
        .card:focus-visible {
            transform: translateY(-14px);
            box-shadow: 0 45px 80px rgba(0,0,0,0.45);
        }

        .card:active {
            transform: translateY(-6px) scale(0.98);
            box-shadow: 0 25px 45px rgba(0,0,0,0.35);
        }

        /* Glow */
        .card::before {
            content: "";
            position: absolute;
            inset: -50%;
            background: radial-gradient(circle, rgba(255,255,255,0.4), transparent 60%);
            opacity: 0;
            transition: 0.5s;
        }

        .card:hover::before,
        .card:focus::before,
        .card:focus-visible::before {
            opacity: 1;
            transform: rotate(25deg);
        }

        .card::after {
            content: "";
            position: absolute;
            inset: -18px; /* glow di LUAR kotak */
            border-radius: 50px;
            background: linear-gradient(
                135deg,
                rgba(140, 160, 255, 0.45),
                rgba(200, 160, 255, 0.45),
                rgba(255, 200, 220, 0.45)
            );
            filter: blur(35px);
            opacity: 0;
            z-index: -1;
            transition: opacity 0.4s ease;
        }

        .card:hover::after,
        .card:focus::after,
        .card:focus-visible::after {
            opacity: 1;
        }

        /* Icon */
        .icon {
            width: 110px;
            height: 110px;
            border-radius: 30px;
            background: rgba(255, 255, 255, 0.25);
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 55px;
            margin-bottom: 25px;
            box-shadow: inset 0 0 0 1px rgba(255,255,255,0.4);
            transform: scale(1.08);
            transition: 0.35s ease;
        }

        .card:hover .icon,
        .card:focus .icon,
        .card:focus-visible .icon {
            transform: scale(1.18) rotate(-4deg);
        }

        .badge {
            position: absolute;
            top: 25px;
            right: 30px;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1px;
            backdrop-filter: blur(6px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            animation: floatBadge 3s ease-in-out infinite;
        }

        .badge-student {
            background: rgba(190, 200, 255, 0.75);
            color: #2f2f6b;
        }

        .badge-jadwal {
            background: rgba(180, 240, 215, 0.75);
            color: #1e6b55;
        }

        .badge-nilai {
            background: rgba(255, 200, 220, 0.75);
            color: #7a2c4b;
        }

        .card h2 {
            font-size: 30px;
            font-weight: 700;
            margin: 0;
        }

        .card p {
            margin-top: 12px;
            font-size: 16px;
            opacity: 0.9;
        }

        .student {
            background:
                linear-gradient(135deg, rgba(245, 234, 218, 1), rgba(245, 219, 219, 0.9)),
                url("../image/siswa.jpeg") center/cover no-repeat;
            animation-delay: 0.2s;
        }

        .jadwal {
            background:
                linear-gradient(135deg, rgba(245, 234, 218, 1), rgba(245, 219, 219, 0.9)),
                url("../image/jadwal3.jpeg") center/cover no-repeat;
            animation-delay: 0.4s;
        }

        .nilai {
            background:
                linear-gradient(135deg, rgba(245, 234, 218, 1), rgba(245, 219, 219, 0.9)),
                url("../image/nilai.jpeg") center/cover no-repeat;
            animation-delay: 0.3s;
        }

        @keyframes floatIn {
            0% {
                opacity: 0;
            }
            100% {
                opacity: 1;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <a href="mapel.php" class="card student">
        <div class="icon">📚</div>
        <span class="badge badge-student">SUBJECTS</span>
        <h2>Pelajaran</h2>
        <p>Daftar Mapel Bimbel</p>
    </a>

    <a href="jadwal_program.php" class="card jadwal">
        <div class="icon">📅</div>
        <span class="badge badge-jadwal">SCHEDULE</span>
        <h2>Jadwal</h2>
        <p>Jadwal Rutin Bimbel</p>
    </a>

    <a href="nilai_program.php" class="card nilai">
        <div class="icon">📊</div>
        <span class="badge badge-nilai">RESULT</span>
        <h2>Nilai</h2>
        <p>Hasil Pembelajaran</p>
    </a>

</div>

</body>
</html>