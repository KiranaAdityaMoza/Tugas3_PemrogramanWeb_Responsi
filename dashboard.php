<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['nama'])) {
    header("Location: login.php");
    exit();
}

$nama_user = $_SESSION['nama'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h1>Selamat Datang, <?php echo htmlspecialchars($nama_user); ?>!</h1>
    <a href="logout.php"><button>Logout</button></a>
    <hr>

    <?php 
    if ($nama_user === 'admin') : 
    ?>
        <h3>Menu Admin: Kelola Pengguna</h3>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Aksi</th>
            </tr>
            <?php
            $query = mysqli_query($conn, "SELECT id, nama FROM users");
            while ($row = mysqli_fetch_assoc($query)) {
                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".$row['nama']."</td>";
                echo "<td>
                        <a href='edit.php?id=".$row['id']."'>Edit</a> | 
                        <a href='hapus.php?id=".$row['id']."' onclick='return confirm(\"Yakin ingin menghapus?\")'>Hapus</a>
                      </td>";
                echo "</tr>";
            }
            ?>
        </table>
    <?php endif; ?>

</body>
</html>