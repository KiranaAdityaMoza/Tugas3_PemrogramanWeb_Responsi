<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['nama']) || $_SESSION['nama'] !== 'admin' || !isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM users WHERE id = '$id'");
$data = mysqli_fetch_assoc($result);

if (!$data) { header("Location: dashboard.php"); exit(); }

if (isset($_POST['simpan'])) {
    $nama_baru = $_POST['nama'];
    $password_input = $_POST['password'];
    
    $password_hashed = password_hash($password_input, PASSWORD_DEFAULT);
    
    $update = mysqli_query($conn, "UPDATE users SET nama = '$nama_baru', password = '$password_hashed' WHERE id = '$id'");
    
    if ($update) {
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Gagal memperbarui data.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Pengguna</title>
</head>
<body>
    <h2>Edit Data Pengguna</h2>
    <form method="POST" action="">
        <table>
            <tr>
                <td>Nama Pengguna:</td>
                <td><input type="text" name="nama" value="<?php echo $data['nama']; ?>" required></td>
            </tr>
            <tr>
                <td>Password Baru:</td>
                <td><input type="password" name="password" placeholder="Masukkan password baru" required></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <button type="submit" name="simpan">Simpan Perubahan</button>
                    <a href="dashboard.php"><button type="button">Batal</button></a>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>