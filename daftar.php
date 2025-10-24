<?php
// Inisialisasi variabel
$nama_depan = '';
$nama_belakang = '';
$asal_kota = '';
$umur = 0;
$error_message = '';
$is_submitted = false; // Status apakah form sudah disubmit
$is_valid = false;     // Status apakah data valid (umur >= 10)

// Cek apakah form sudah disubmit
if (isset($_POST['submit'])) {
    $is_submitted = true;
    
    // Ambil semua data dari form
    $nama_depan = htmlspecialchars($_POST['nama_depan'] ?? 'Data Kosong');
    $nama_belakang = htmlspecialchars($_POST['nama_belakang'] ?? 'Data Kosong');
    $asal_kota = htmlspecialchars($_POST['asal_kota'] ?? 'Data Kosong');
    // Ubah umur menjadi integer
    $umur = (int)($_POST['umur'] ?? 0);

    // 4. VALIDASI UMUR: Minimal 10
    if ($umur < 10) {
        // Jika umur kurang dari 10, atur pesan error
        $error_message = "Registrasi Gagal! Umur yang Anda masukkan ($umur) harus minimal 10.";
        $is_valid = false;
    } else {
        // Jika umur valid (10 or more)
        $is_valid = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>::Data Registrasi::</title>
    <style type="text/css">
        body{
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-size: cover;
            background-image: url("https://cdn.arstechnica.net/wp-content/uploads/2023/06/bliss-update-1440x960.jpg");
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 20px;
        }
        .container{
            background-color: white;
            border: 3px solid grey;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            max-width: 800px; /* Perlebar container */
            width: 100%;
        }
        h1, h3{
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        .success-message{
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
        }
        .error-message {
            text-align: center; 
            color: #dc3545; 
            padding: 20px;
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            border-radius: 5px;
        }
        table{
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td{
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th{
            background-color: #f8f9fa;
            font-weight: bold;
            color: #333;
            width: 25%;
        }
        /* Style untuk tabel looping */
        .loop-table-container {
            max-height: 400px; /* Batasi tinggi tabel agar tidak terlalu panjang */
            overflow-y: auto; /* Tambahkan scrollbar jika tabelnya panjang */
            border: 1px solid #ddd;
        }
        .loop-table th {
            width: auto; /* Atur ulang lebar kolom untuk tabel ini */
            background-color: #e9ecef;
            position: sticky; /* Buat header tabel tetap terlihat saat scroll */
            top: 0;
        }
        .loop-table td {
             text-align: center;
        }
        .loop-table th:first-child { width: 10%; } /* Kolom No. */
        
        .back-button{
            text-align: center;
            margin-top: 20px;
        }
        .back-button a{
            background-color: #007bff;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            transition: background-color 0.3s;
        }
        .back-button a:hover{
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Data Registrasi User</h1>
        
        <?php if ($is_submitted && $is_valid): ?>
            <div class="success-message">
                Registrasi Berhasil!
            </div>
            
            <h3>Data Ringkasan Anda:</h3>
            <table>
                <tr>
                    <th>Nama Depan</th>
                    <td><?php echo $nama_depan; ?></td>
                </tr>
                <tr>
                    <th>Nama Belakang</th>
                    <td><?php echo $nama_belakang; ?></td>
                </tr>
                <tr>
                    <th>Asal Kota</th>
                    <td><?php echo $asal_kota; ?></td>
                </tr>
                <tr>
                    <th>Umur</th>
                    <td><?php echo $umur; ?></td>
                </tr>
            </table>

            <hr style="margin: 30px 0;">

            <h3>Tabel Data User (<?php echo $umur; ?> baris)</h3>
            
            <div class="loop-table-container">
                <table class="loop-table">
                    <thead>
                        <tr>
                            <th style="width: 10%;">No.</th>
                            <th>Nama Depan</th>
                            <th>Nama Belakang</th>
                            <th>Asal Kota</th>
                            <th>Umur</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        for ($i = 1; $i <= $umur; $i++) {
                            // Skip jika $i adalah 7, ATAU 13, ATAU genap ($i % 2 == 0)
                            if ($i == 7 || $i == 13 || $i % 2 == 0) {
                                continue; // Skip iterasi ini dan lanjut ke $i berikutnya
                            }
                            // -------------------------
                            
                            // Tampilkan baris tabel (Hanya baris ganjil yang akan lolos)
                            echo "<tr>";
                            echo "<td>$i</td>";
                            echo "<td>$nama_depan</td>";
                            echo "<td>$nama_belakang</td>";
                            echo "<td>$asal_kota</td>";
                            echo "<td>$umur</td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            
            <div class="back-button">
                <a href="index.html">Kembali ke Form Registrasi</a>
            </div>

        <?php elseif ($is_submitted && !$is_valid): ?>
            <div class="error-message">
                <h3>Error: Validasi Gagal</h3>
                <p><?php echo $error_message; ?></p>
                <div class="back-button">
                    <a href="index.html">Kembali ke Form Registrasi</a>
                </div>
            </div>
            
        <?php else: ?>
            <div class="error-message">
                <h3>Error: Data tidak ditemukan</h3>
                <p>Silakan isi form registrasi terlebih dahulu.</p>
                <div class="back-button">
                    <a href="index.html">Kembali ke Form Registrasi</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>