<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "tabungan_tugasremeditessensial";

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
    die("tidak terkoneksi");
};

$tanggal = "";
$pemasukan = "";
$keterangan = "";

if (isset($_POST['submit'])) {
    $tanggal = $_POST['tanggal'];
    $pemasukan = $_POST['pemasukan'];
    $keterangan = $_POST['keterangan'];

    if ($tanggal && $pemasukan) {
        $sql1 = "INSERT INTO tabungan (tanggal, pemasukan, keterangan) VALUES ('$tanggal', '$pemasukan', '$keterangan')";
        $q1 = mysqli_query($koneksi, $sql1);

        if ($q1) {
            $sukses = "berhasil menambahkan tabungan";
            header("Location: index.php?sukses=1");
            exit;
        } else {
            $error = "terjadi kesalahan saat menambahkan tabungan";
        }
    } else {
        $error = "tanggal dan nominal harus diisi";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabungan | Ringkasan Tabungan</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <main class="page-shell">
        <header class="page-header">
            <div>
                <h1>Catatan Tabungan</h1>
            </div>
        </header>
        <?php if (!empty($error)): ?>
            <p class="form-error" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>

        <section class="panel form-panel" id="new-transaction">
            <div class="section-heading">
                <div>
                    <h2>Tambah catatan tabungan</h2>
                </div>
            </div>
            <form class="transaction-form" method="post">
                <div class="form-grid">
                    <label class="field">
                        <span>Tanggal</span>
                        <input type="date" name="tanggal" id="tanggal" value="<?php echo $tanggal; ?>">
                    </label>
                    <label class="field">
                        <span>Nominal</span>
                        <div class="input-with-prefix">
                            <span>Rp</span>
                            <input type="number" name="pemasukan" id="pemasukan" placeholder="0" min="0" value="<?php echo $pemasukan; ?>">
                        </div>
                    </label>
                    <label class="field field-wide">
                        <span>Keterangan <small>(opsional)</small></span>
                        <input type="text" name="keterangan" id="keterangan" placeholder="Tambahkan keterangan tabungan" value="<?php echo $keterangan; ?>">
                    </label>
                </div>
                <div class="form-footer">
                    <p></p>
                    <button class="primary-button" type="submit" name="submit"><span aria-hidden="true">＋</span> Simpan transaksi</button>
                </div>
            </form>

        </section>

        <section class="panel table-panel" id="transaction-history">
            <div class="table-heading">
                <div>
                    <h2>Riwayat tabungan</h2>
                </div>
                <a href="edit.php" class="filter-button" type="button"><button class="filter-button" type="button"><span aria-hidden="true">☷</span> Edit</button></a>
            </div>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">TANGGAL</th>
                            <th scope="col">CATATAN</th>
                            <th scope="col" class="amount-column">NOMINAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql2 = "SELECT * FROM tabungan ORDER BY id ";
                        $q2 = mysqli_query($koneksi, $sql2);
                        while ($row = mysqli_fetch_array($q2)) {
                        ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['tanggal']; ?></td>
                                <td class="muted-cell"><?php echo $row['keterangan']; ?></td>
                                <td class="amount-column amount-positive">+ Rp <?php echo number_format($row['pemasukan'], 0, ',', '.'); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <div class="table-footer">
                    <h3>Jumlah nominal</h3>
                    <div class="pagination" aria-label="Navigasi halaman">
                        <h3>Rp <?php
                                $total_pemasukan = 0;
                                $sql3 = "SELECT SUM(pemasukan) AS total FROM tabungan";
                                $q3 = mysqli_query($koneksi, $sql3);
                                $row3 = mysqli_fetch_assoc($q3);
                                $total_pemasukan = $row3['total'];

                                echo number_format($total_pemasukan, 0, ',', '.');

                                ?></h3>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>

</html>