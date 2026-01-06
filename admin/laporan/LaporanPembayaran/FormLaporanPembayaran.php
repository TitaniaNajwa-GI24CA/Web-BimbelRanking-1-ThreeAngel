<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Filter Laporan Pembayaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #ffffff;
            font-family: 'Segoe UI', sans-serif;
        }

        .filter-wrapper {
            display: flex;
            justify-content: center;
            margin-top: 60px;
        }

        .card-filter {
            background: linear-gradient(135deg, #9fb9f7ff, #5a8cff);
            border-radius: 18px;
            padding: 32px;
            width: 100%;
            max-width: 450px;
            color: #ffffff;
            box-shadow:
                0 0 20px rgba(30, 144, 255, 0.6),
                0 0 45px rgba(0, 191, 255, 0.5);
            animation: glow 2s infinite alternate;
        }

        @keyframes glow {
            from {
                box-shadow:
                    0 0 15px rgba(30, 144, 255, 0.6),
                    0 0 30px rgba(0, 191, 255, 0.4);
            }
            to {
                box-shadow:
                    0 0 30px rgba(30, 144, 255, 0.9),
                    0 0 60px rgba(0, 191, 255, 0.7);
            }
        }

        .card-filter h4 {
            font-weight: 700;
        }

        .form-label {
            font-weight: 600;
        }

        .form-select {
            border-radius: 10px;
        }

        .btn-preview {
            background: #ffffff;
            color: #0c4279ff;
            font-weight: 600;
            border-radius: 14px;
            padding: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 0 12px rgba(255,255,255,0.7);
        }

        .btn-preview:hover {
            background: #f0f8ff;
            color: #0d6efd;
            transform: translateY(-2px);
            box-shadow:
                0 0 20px rgba(255,255,255,0.9),
                0 0 40px rgba(255,255,255,0.7);
        }
        /* ICON GLOW */
        .bi{
            color:var(--blue);
            filter:drop-shadow(0 0 8px var(--glow));
        }
        .btn i{
            transition:.25s;
        }
        .btn:hover i{
            filter:drop-shadow(0 0 14px var(--glow));
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="filter-wrapper">
        <form action="laporan/LaporanPembayaran/laporan_pembayaran_pdf.php" method="GET" target="_blank">
            <div class="card-filter">
                <h4 class="text-center mb-4">
                    <i class="bi bi-funnel-fill"></i>
                    Filter Laporan Pembayaran
                </h4>

                <div class="mb-3">
                    <label class="form-label">
                        <i class="bi bi-calendar-month"></i> Bulan
                    </label>
                    <select name="bulan" class="form-select" required>
                        <option value="">-- Pilih Bulan --</option>
                        <option>JANUARI</option>
                        <option>FEBRUARI</option>
                        <option>MARET</option>
                        <option>APRIL</option>
                        <option>MEI</option>
                        <option>JUNI</option>
                        <option>JULI</option>
                        <option>AGUSTUS</option>
                        <option>SEPTEMBER</option>
                        <option>OKTOBER</option>
                        <option>NOVEMBER</option>
                        <option>DESEMBER</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        <i class="bi bi-calendar-event"></i> Tahun
                    </label>
                    <select name="tahun" class="form-select" required>
                        <option value="pilih">-- Pilih Tahun --</option>
                        <option value="2020">2020</option>
                        <option value="2021">2021</option>
                        <option value="2022">2022</option>
                        <option value="2023">2023</option>
                        <option value="2024">2024</option>
                        <option value="2025">2025</option>
                        <option value="2026">2026</option>
                        <option value="2027">2027</option>
                        <option value="2028">2028</option>
                        <option value="2029">2029</option>
                        <option value="2030">2030</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        <i class="bi bi-mortarboard-fill"></i> Program
                    </label>
                    <select name="program" class="form-select">
                        <option value="ALL">Semua Program</option>
                        <option value="P001">SD Reguler</option>
                        <option value="P002">SD Exclusive</option>
                        <option value="P003">SMP Reguler</option>
                        <option value="P004">SMA Reguler</option>
                    </select>
                </div>

                <div class="d-flex gap-3">
                    <!-- PREVIEW PDF -->
                    <button 
                        type="submit"
                        formaction="laporan/LaporanPembayaran/laporan_pembayaran_pdf.php"
                        formmethod="GET"
                        formtarget="_blank"
                        class="btn btn-preview w-50"
                        style="--glow:#1cc88a;"
                    >
                        <i class="bi bi-file-earmark-pdf-fill"></i>
                        Preview PDF
                    </button>

                    <!-- EXPORT EXCEL -->
                    <button 
                        type="submit"
                        formaction="laporan/LaporanPembayaran/laporan_pembayaran_excel.php"
                        formmethod="GET"
                        class="btn btn-preview w-50"
                        style="--glow:#1cc88a;"
                    >
                        <i class="bi bi-file-earmark-excel-fill"></i>
                        Export Excel
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

</body>
</html>
