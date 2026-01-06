<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Filter Laporan Hasil Evaluasi</title>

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
            color: #1e90ff;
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
        <form action="laporan/LaporanNilai/laporan_evaluasi_pdf.php" method="GET" target="_blank">
            <div class="card-filter">

                <h4 class="text-center mb-4">
                    <i class="bi bi-clipboard-data-fill"></i>
                    Filter Laporan Evaluasi
                </h4>

                <!-- PROGRAM -->
                <div class="mb-3">
                    <label class="form-label">
                        <i class="bi bi-mortarboard-fill"></i> Program
                    </label>
                    <select name="program" class="form-select" required>
                        <option value="">-- Pilih Program --</option>
                        <option value="SD Reguler">SD Reguler</option>
                        <option value="SD Exclusive">SD Exclusive</option>
                        <option value="SMP Reguler">SMP Reguler</option>
                        <option value="SMA Reguler">SMA Reguler</option>
                    </select>
                </div>

                <!-- SEMESTER -->
                <div class="mb-3">
                    <label class="form-label">
                        <i class="bi bi-diagram-3-fill"></i> Semester
                    </label>
                    <select name="semester" class="form-select" required>
                        <option value="">-- Pilih Semester --</option>
                        <option value="GANJIL">Ganjil</option>
                        <option value="GENAP">Genap</option>
                    </select>
                </div>

                <!-- TAHUN AJARAN -->
                <div class="mb-4">
                    <label class="form-label">
                        <i class="bi bi-calendar-range-fill"></i> Tahun Ajaran
                    </label>
                    <select name="tahun_ajaran" class="form-select" required>
                        <option value="">-- Pilih Tahun Ajaran --</option>
                        <option value="2025-2026">2025 - 2026</option>
                        <option value="2026-2027">2026 - 2027</option>
                    </select>
                </div>

                <div class="d-flex gap-3">
                    <!-- PREVIEW PDF -->
                    <button 
                        type="submit"
                        formaction="laporan/LaporanNilai/laporan_evaluasi_pdf.php"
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
                        formaction="laporan/LaporanNilai/laporan_evaluasi_excel.php"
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
