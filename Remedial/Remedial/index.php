<?php
include 'koneksi.php';
$data = mysqli_query($conn, "SELECT * FROM monitoring");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Monitoring - SmartFlood</title>
    <style>
        :root {
            --primary: #4a90e2;
            --primary-dark: #357abd;
            --secondary: #f3f4f6;
            --dark: #333;
            --danger: #e74c3c;
            --success: #2ecc71;
            --white: #ffffff;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            color: var(--dark);
            margin: 0;
            padding: 40px 20px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: var(--white);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--secondary);
        }

        header h2 {
            color: var(--primary);
            margin: 0;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Button Styling */
        .btn-tambah {
            background-color: var(--primary);
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn-tambah:hover {
            background-color: var(--primary-dark);
            box-shadow: 0 4px 12px rgba(74, 144, 226, 0.3);
        }

        /* Table Styling */
        .table-wrapper {
            overflow-x: auto; /* Responsif untuk layar kecil */
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            border-radius: 8px;
            overflow: hidden; /* Agar radius border terlihat */
        }

        th {
            background-color: var(--primary);
            color: white;
            padding: 15px;
            text-align: left;
            font-size: 14px;
            text-transform: uppercase;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
            font-size: 15px;
        }

        tr:hover {
            background-color: #fcfcfc;
        }

        /* Foto Preview */
        .img-preview {
            width: 100px;
            height: 65px;
            object-fit: cover;
            border-radius: 6px;
            border: 2px solid var(--secondary);
        }

        /* Action Buttons */
        .actions {
            display: flex;
            gap: 10px;
        }

        .btn-edit {
            color: var(--success);
            text-decoration: none;
            font-weight: 600;
            padding: 5px 10px;
            border: 1px solid var(--success);
            border-radius: 4px;
            transition: 0.2s;
        }

        .btn-edit:hover {
            background-color: var(--success);
            color: white;
        }

        .btn-hapus {
            color: var(--danger);
            text-decoration: none;
            font-weight: 600;
            padding: 5px 10px;
            border: 1px solid var(--danger);
            border-radius: 4px;
            transition: 0.2s;
        }

        .btn-hapus:hover {
            background-color: var(--danger);
            color: white;
        }

        /* Badge untuk lokasi jika perlu */
        .location-badge {
            background: #e1effe;
            color: #1e429f;
            padding: 4px 8px;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 500;
        }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h2>Data Monitoring</h2>
        <a href="tambah_monitoring.php" class="btn-tambah">+ Tambah Data</a>
    </header>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Lokasi</th>
                    <th>Deskripsi</th>
                    <th width="120">Foto</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; while($row=mysqli_fetch_assoc($data)){ ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><span class="location-badge"><?= $row['lokasi'] ?></span></td>
                    <td><?= $row['deskripsi'] ?></td>
                    <td>
                        <img src="uploads/<?= $row['foto'] ?>" class="img-preview" alt="Foto Monitoring">
                    </td>
                    <td>
                        <div class="actions">
                            <a href="edit_monitoring.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a>
                            <a href="hapus_monitoring.php?id=<?= $row['id'] ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                        </div>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>