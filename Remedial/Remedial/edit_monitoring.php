<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM monitoring WHERE id=$id"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Monitoring - SmartFlood</title>
    <style>
        :root {
            --primary: #4a90e2;
            --primary-dark: #357abd;
            --bg-body: #f4f7f6;
            --white: #ffffff;
            --text-dark: #333;
            --border-color: #ddd;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-body);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .edit-container {
            background: var(--white);
            width: 100%;
            max-width: 500px;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        h2 {
            margin-top: 0;
            color: var(--primary);
            text-align: center;
            font-size: 1.5rem;
            margin-bottom: 30px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
            font-size: 0.9rem;
        }

        input[type="text"],
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 12px;
            border: 1.5px solid var(--border-color);
            border-radius: 8px;
            box-sizing: border-box; /* Sangat penting */
            font-size: 1rem;
            transition: 0.3s;
        }

        input[type="text"]:focus,
        textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.1);
        }

        textarea {
            height: 120px;
            resize: vertical;
        }

        .current-img {
            margin-top: 10px;
            display: block;
            font-size: 0.8rem;
            color: #888;
        }

        .current-img img {
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #eee;
            width: 100px;
        }

        button[type="submit"] {
            width: 100%;
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        button[type="submit"]:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(74, 144, 226, 0.3);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #888;
            font-size: 0.85rem;
        }

        .back-link:hover {
            color: var(--primary);
        }
    </style>
</head>
<body>

<div class="edit-container">
    <h2>Edit Data Sensor</h2>
    <form method="POST" action="proses_edit.php" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $data['id'] ?>">

        <div class="form-group">
            <label>Lokasi Wilayah</label>
            <input type="text" name="lokasi" value="<?= $data['lokasi'] ?>" placeholder="Contoh: Bendungan Katulampa" required>
        </div>

        <div class="form-group">
            <label>Deskripsi Kondisi</label>
            <textarea name="deskripsi" placeholder="Jelaskan kondisi terkini..."><?= $data['deskripsi'] ?></textarea>
        </div>

        <div class="form-group">
            <label>Update Foto Monitoring</label>
            <input type="file" name="foto">
            <div class="current-img">
                <span>Foto saat ini:</span><br>
                <img src="uploads/<?= $data['foto'] ?>" alt="Preview">
            </div>
        </div>

        <button type="submit">Simpan Perubahan</button>
        <a href="index.php" class="back-link">← Kembali ke Dashboard</a>
    </form>
</div>

</body>
</html>