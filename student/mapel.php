<?php
include 'koneksi.php';

$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
$filter  = isset($_GET['filter']) ? $_GET['filter'] : '';

$allowed_filters = ['id_mapel', 'nama_mapel'];
if (!in_array($filter, $allowed_filters)) {
    $filter = '';
}

// Query
if ($keyword != '' && $filter != '') {
    $keyword_safe = mysqli_real_escape_string($koneksi, $keyword);
    $query = "SELECT * FROM tbl_mapel WHERE $filter LIKE '%$keyword_safe%'";
} else {
    $query = "SELECT * FROM tbl_mapel";
}

$result = mysqli_query($koneksi, $query);
if (!$result) {
    die("Query error: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mapel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="wrapper">
    <h1>📚 Data Mapel Bimbel</h1>

    <div class="search-box">
        <form method="GET">
            <input type="text" id="searchInput" name="keyword" placeholder="Cari mata pelajaran..." value="<?php echo htmlspecialchars($keyword); ?>">
            <select name="filter">
                <option value="">Semua Kolom</option>
                <option value="id_mapel" <?php echo ($filter=='id_mapel') ? 'selected' : ''; ?>>ID Mapel</option>
                <option value="nama_mapel" <?php echo ($filter=='nama_mapel') ? 'selected' : ''; ?>>Nama Mapel</option>
            </select>

            <button type="submit">Cari</button>
        </form>
    </div>

    <div class="table-container">
        <table id="dataTable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Mapel</th>
                    <th>Nama Mapel</th>
                </tr>
            </thead>
            <tbody>
            <?php
            if (mysqli_num_rows($result) > 0) {
                $no = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td class='center no-col'>{$no}</td>
                            <td class='center'>{$row['id_mapel']}</td>
                            <td class='left'>{$row['nama_mapel']}</td>
                          </tr>";
                    $no++;
                }
            } else {
                echo "<tr><td colspan='3' class='center'>Data tidak ditemukan</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</div>

<script src="script.js"></script>
</body>
</html>
