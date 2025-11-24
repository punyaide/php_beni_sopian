<?php
    $conn = mysqli_connect("localhost", "root", "", "testdb");
    $where = "";
    if (!empty($_GET['nama'])) {
        $nama = $_GET['nama'];
        $where .= " AND p.nama LIKE '%$nama%' ";
    }
    if (!empty($_GET['alamat'])) {
        $alamat = $_GET['alamat'];
        $where .= " AND p.alamat LIKE '%$alamat%' ";
    }
    if (!empty($_GET['hobi'])) {
        $hobi = $_GET['hobi'];
        $where .= " AND h.hobi LIKE '%$hobi%' ";
    }
    $sql = "
        SELECT p.id, p.nama, p.alamat, GROUP_CONCAT(h.hobi SEPARATOR ', ') AS hobinya
        FROM person p
        LEFT JOIN hobi h ON p.id = h.person_id
        WHERE 1=1 $where
        GROUP BY p.id
        ORDER BY p.id ASC
    ";
    $result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Listing + Search Person | BENI SOPIAN</title>
    <style>
        table { border-collapse: collapse; width: 80%; margin-top: 20px; margin-bottom: 20px; }
        th, td { border: 1px solid black; padding: 8px; }
        .box { border: 1px solid black; width: 350px; padding: 20px; }
        input { width: 200px; padding: 4px; }
        button { padding: 8px 20px; margin-top: 10px; }
    </style>
</head>
<body>
<h2>Data Person & Hobinya</h2>
<table>
    <tr>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Hobi</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $row['nama'] ?></td>
        <td><?= $row['alamat'] ?></td>
        <td><?= $row['hobinya'] ?></td>
    </tr>
    <?php } ?>
</table>
<div class="box">
    <form method="GET">
        <label>Nama :</label>
        <input type="text" name="nama" value="<?= isset($_GET['nama']) ? $_GET['nama'] : '' ?>"><br><br>
        <label>Alamat :</label>
        <input type="text" name="alamat" value="<?= isset($_GET['alamat']) ? $_GET['alamat'] : '' ?>"><br><br>
        <label>Hobi :</label>
        <input type="text" name="hobi" value="<?= isset($_GET['hobi']) ? $_GET['hobi'] : '' ?>"><br><br>
        <button type="submit">SEARCH</button>
    </form>
</div>
</body>
</html>
