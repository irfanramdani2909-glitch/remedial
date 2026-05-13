<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Monitoring - SmartFlood</title>
    <style>
        :root {
            --primary: #2ecc71; /* Warna hijau untuk kesan 'tambah/baru' */
            --primary-dark: #27ae60;
            --accent: #4a90e2;
            --bg-body: #f0f2f5;
            --white: #ffffff;
            --text-dark: #333;
            --text-muted: #666;
            --border-color: #dcdfe6;
        }

        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--bg-body);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .form-container {
            background: var(--white);
            width: 100%;
            max-width: 550px;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.08);
        }

        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-header h2 {
            margin: 0;
            color: var(--accent);
            font-size: 1.6rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-header p {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-top: 5px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--text-dark);
            font-size: 0.95rem;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 14px;
            border: 2px solid var(--border-color);
            border-radius: 10px;
            box-sizing: border-box;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: #fafafa;
        }

        input[type="text"]:focus,
        textarea:focus {
            outline: none;
            border-color: var(--accent);
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(74, 144, 226, 0.1);
        }

        textarea {
            height: 100px;
            resize: vertical;
        }

        /* Styling Input File */
        input[type="file"] {
            width: 100%;
            padding: 10px;
            background: #f8f9fa;
            border: 2px dashed var(--border-color);
            border-radius: 10px;
            cursor: pointer;
        }

        button[type="submit"] {
            width: 100%;
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        button[type="submit"]:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(46, 204, 113, 0.3);
        }

        .btn-back {
            display: block;
            text-align: center;
            margin-top: 25px;
            text-decoration: none;
            color: var(--text-muted);
            font-size: 0.9rem;
            transition: 0.2s;
        }

        .btn-back:hover {
            color: var(--accent);
        }
    </style>
</head>
<body>

<div class="form-container">
    <div class="form-header">
        <h2>Input Data Baru</h2>
        <p>Silakan isi detail lokasi monitoring banjir</p>
    </div>

    <form method="POST" action="proses_tambah.php" enctype="multipart/form-data">
        <div class="form-group">
            <label>Lokasi</label>
            <input type="text" name="lokasi" placeholder="Masukkan nama lokasi/wilayah" required>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" placeholder="Tuliskan keterangan detail kondisi air..."></textarea>
        </div>

        <div class="form-group">
            <label>Unggah Foto</label>
            <input type="file" name="foto" required>
        </div>

        <button type="submit">Simpan Data</button>
        
        <a href="index.php" class="btn-back">← Batal dan Kembali</a>
    </form>
</div>

</body>
</html>