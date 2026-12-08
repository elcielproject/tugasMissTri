<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db = "tabungan_tugasremeditessensial";

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
    die("Tidak dapat terhubung ke database.");
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];
$error = "";

function escapeHtml($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function requestString($source, $key)
{
    return isset($source[$key]) && is_string($source[$key]) ? trim($source[$key]) : "";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = requestString($_POST, 'action');
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $submittedToken = requestString($_POST, 'csrf_token');

    if (!hash_equals($csrfToken, $submittedToken)) {
        $error = "Permintaan tidak valid. Muat ulang halaman lalu coba lagi.";
    } elseif ($id === false || $id === null) {
        $error = "ID data tidak valid.";
    } elseif ($action === 'delete') {
        $stmt = mysqli_prepare($koneksi, "DELETE FROM tabungan WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) === 1) {
            header("Location: edit.php?status=deleted");
            exit;
        }

        $error = "Data tidak ditemukan atau sudah dihapus.";
    } else {
        $error = "Aksi tidak dikenali.";
    }
}

$statusMessages = [
    'deleted' => 'Data tabungan berhasil dihapus.'
];
$status = requestString($_GET, 'status');
$successMessage = $statusMessages[$status] ?? "";

$result = mysqli_query($koneksi, "SELECT id, tanggal, pemasukan, keterangan FROM tabungan ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Data Tabungan</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <main class="page-shell">
        <header class="page-header manage-page-header">
            <div>
                <h1>Hapus Data Tabungan</h1>
            </div>
            <a class="filter-button" href="index.php">Kembali</a>
        </header>

        <?php if ($successMessage !== ""): ?>
            <p class="form-success" role="status"><?php echo escapeHtml($successMessage); ?></p>
        <?php endif; ?>
        <?php if ($error !== ""): ?>
            <p class="form-error" role="alert"><?php echo escapeHtml($error); ?></p>
        <?php endif; ?>

        <section class="panel table-panel">
            <div class="table-heading">
                <div>
                    <h2>Pilih data yang akan dihapus</h2>
                </div>
            </div>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">TANGGAL</th>
                            <th scope="col">CATATAN</th>
                            <th scope="col" class="amount-column">NOMINAL</th>
                            <th scope="col" class="manage-actions-heading">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result) === 0): ?>
                            <tr>
                                <td colspan="5" class="empty-table-message">Belum ada data tabungan.</td>
                            </tr>
                        <?php else: ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?php echo escapeHtml($row['id']); ?></td>
                                    <td><?php echo escapeHtml($row['tanggal']); ?></td>
                                    <td class="muted-cell"><?php echo escapeHtml($row['keterangan']); ?></td>
                                    <td class="amount-column amount-positive">Rp <?php echo number_format((float) $row['pemasukan'], 0, ',', '.'); ?></td>
                                    <td>
                                        <div class="manage-row-actions">
                                            <form method="post" action="edit.php" onsubmit="return confirm('Yakin ingin menghapus data tabungan dengan ID <?php echo escapeHtml($row['id']); ?>?');">
                                                <input type="hidden" name="csrf_token" value="<?php echo escapeHtml($csrfToken); ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo escapeHtml($row['id']); ?>">
                                                <button class="manage-delete-button" type="submit">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>

</html>