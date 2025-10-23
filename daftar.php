<?php
// Inisialisasi variabel untuk menampung data
$nama_depan = '';
$nama_belakang = '';
$asal_kota = '';

// Cek apakah form sudah disubmit (tombol 'submit' ditekan)
if (isset($_POST['submit'])) {
    // Ambil data dari form dan amankan dengan htmlspecialchars
    // '??' adalah operator untuk memberikan nilai default jika data tidak ada
    $nama_depan = htmlspecialchars($_POST['nama_depan'] ?? 'Data Kosong');
    $nama_belakang = htmlspecialchars($_POST['nama_belakang'] ?? 'Data Kosong');
    $asal_kota = htmlspecialchars($_POST['asal_kota'] ?? 'Data Kosong');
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
            max-width: 600px;
            width: 100%;
        }
        h1{
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 28px;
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
            width: 30%;
        }
        td{
            color: #666;
        }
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
        
        <?php if (isset($_POST['submit'])): ?>
            <div class="success-message">
                Registrasi Berhasil!
            </div>
            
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
            </table>

            <div class="back-button">
                <a href="index.html">Kembali ke Form Registrasi</a>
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