<?php
include 'ser.php';
$config = include 'config.php';
$expiration_config = include 'expiration_config.php';

if ($expiration_config && isset($expiration_config['expiration_datetime'])) {
    $expiration_date_str = $expiration_config['expiration_datetime'];

    if (!empty($expiration_date_str)) {
        $expiration_datetime = new DateTime($expiration_date_str);
        $current_time = new DateTime();

        if ($current_time > $expiration_datetime) {
            header('Location: exp.php');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PANEL KING RAFZZ NESIA👑⚡</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Google Font (Roboto Condensed) -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@700&display=swap" rel="stylesheet">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10">
    <style>
    /* Video latar belakang */
    #background-video {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: -1;
    }

    /* Gaya umum */
    body {
        font-family: 'Roboto Condensed', sans-serif;
        color: #fff;
        padding-top: 20px;
        margin: 0;
    }

    .form-container {
        max-width: 800px;
        margin: 20px auto;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 0 25px rgba(90, 75, 255, 0.6);
    }

    .jumbotron {
        padding: 16px;
        margin-bottom: 20px;
        background: rgba(15, 20, 60, 0.75);
        border-radius: 12px;
        text-align: center;
        box-shadow: 0 0 30px rgba(90, 75, 255, 0.7);
        backdrop-filter: blur(10px);
    }

    .form-control {
        background-color: rgba(20, 30, 90, 0.6);
        border: 1px solid #5a4bff;
        color: #fff;
        box-shadow: 0 0 12px rgba(90, 75, 255, 0.6);
    }

    .form-control:focus {
        border-color: #6f5bff;
        box-shadow: 0 0 18px rgba(120, 100, 255, 0.9);
        background-color: rgba(30, 40, 110, 0.8);
        color: #fff;
    }

    .table-container {
        overflow-x: auto;
        padding: 20px;
        border-radius: 12px;
        background-color: rgba(15, 20, 60, 0.85);
        margin-top: 20px;
        box-shadow: 0 0 30px rgba(90, 75, 255, 0.6);
    }

    .table {
        background-color: rgba(25, 35, 100, 0.6);
    }

    .table th, .table td {
        border-color: #5a4bff !important;
        padding: 8px;
        color: #fff;
    }

    .btn {
        background: linear-gradient(45deg, #4c6fff, #5a4bff);
        border: none;
        color: #fff;
        box-shadow: 0 0 15px rgba(100, 90, 255, 0.8);
        transition: 0.3s ease-in-out;
    }

    .btn:hover {
        background: linear-gradient(45deg, #5a4bff, #7a5cff);
        box-shadow: 0 0 25px rgba(130, 110, 255, 1);
        transform: scale(1.03);
    }

    h2 {
        color: #aab0ff;
        text-shadow: 0 0 15px rgba(120, 110, 255, 0.9);
    }
</style>
</head>
<body>
    <!-- Video sebagai latar belakang -->
    <video autoplay muted loop id="background-video">
        <source src="background.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>

    <div class="container">
        <div class="jumbotron">
            <img src="https://f.top4top.io/p_3703zr2x41.jpg" alt="Logo" style="max-width: 80%; height: auto; display: block; margin: 0 auto 20px;">
            <label class="mt-3 block" for="namaResult">Nama Yang Diinginkan</label>
            <input type="text" id="namaResult" class="form-control rounded-lg mb-3" value="<?= htmlspecialchars($nik); ?>">
            <label class="block" for="panelMurni">Panel Murni</label>
            <input type="text" id="panelMurni" class="form-control rounded-lg mb-3" value="<?= htmlspecialchars($sender); ?>" readonly>
            <button id="gantiButton" class="btn btn-success btn-block mb-3">Ganti Data</button>
        </div>

        <div class="email-container">
            <div class="jumbotron">
                <label for="email" class="block mb-2">Tambah Email:</label>
                <input type="email" id="email" name="email" class="form-control rounded-lg mb-3" required>
                <label for="jumlahResult" class="block mb-2">Jumlah Result</label>
                <input type="number" id="jumlahResult" name="jumlahResult" class="form-control rounded-lg mb-3" value="1" required>
                <button id="addEmailButton" class="btn btn-success btn-block mb-3">Tambah Email</button>
            </div>

            <div style="background-color: rgba(0, 0, 0, 0.5); padding: 20px; border-radius: 8px;">
                <h2 style="font-size: 1.25rem; font-weight: bold; margin-bottom: 1rem;">Emails:</h2>
                <div style="overflow-x: auto;">
                    <table id="emailTable" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Email</th>
                                <th>Jumlah Result</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="emailData"></tbody>
                    </table>
                </div>
            </div>
        </div>
       
       
    </div>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('gantiButton').addEventListener('click', function() {
            const namaResult = document.getElementById('namaResult').value.trim();
            const panelMurni = document.getElementById('panelMurni').value.trim();

            if (namaResult === "" || panelMurni === "") {
                alert("Nama Result dan Panel Murni tidak boleh kosong.");
                return;
            }

            gantiNamaResult(namaResult, panelMurni);
        });

        function gantiNamaResult(namaResult, panelMurni) {
            const url = `ganti.php?nick=${encodeURIComponent(namaResult)}&sender=${encodeURIComponent(panelMurni)}`;
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: "Berhasil!",
                            text: data.message,
                            icon: "success",
                            confirmButtonText: "OK"
                        }).then(() => {
                            location.reload(); // Refresh halaman setelah mengganti data
                        });
                    } else {
                        Swal.fire({
                            title: "Gagal!",
                            text: data.message,
                            icon: "error",
                            confirmButtonText: "OK"
                        });
                    }
                })
                .catch(error => {
                    console.error('Error changing data:', error);
                    Swal.fire({
                        title: "Error!",
                        text: "Terjadi kesalahan saat mengganti data.",
                        icon: "error",
                        confirmButtonText: "OK"
                    });
                });
        }

        fetchEmails();

        document.getElementById('addEmailButton').addEventListener('click', function() {
            const email = document.getElementById('email').value.trim();
            const jumlahResult = document.getElementById('jumlahResult').value.trim();

            if (email === "" || jumlahResult === "") {
                alert("Email dan Jumlah Result tidak boleh kosong.");
                return;
            }

            addEmail(email, jumlahResult);
        });
    });

    function fetchEmails() {
        fetch('data.php')
            .then(response => response.json())
            .then(data => {
                const emailData = document.getElementById('emailData');
                emailData.innerHTML = '';
                data.forEach(item => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td style="padding: 8px; border: 1px solid #fff;">${item.email}</td>
                        <td style="padding: 8px; border: 1px solid #fff;">${item.jumlahResult}</td>
                        <td style="padding: 8px; border: 1px solid #fff;"><button class="btn btn-danger btn-sm" onclick="deleteEmail('${item.email}')">Hapus</button></td>
                    `;
                    emailData.appendChild(row);
                });
            })
            .catch(error => {
                console.error('Error fetching emails:', error);
                Swal.fire({
                    title: "Error!",
                    text: "Terjadi kesalahan saat mengambil data email.",
                    icon: "error",
                    confirmButtonText: "OK"
                });
            });
    }

    function addEmail(email, jumlahResult) {
        const formData = new FormData();
        formData.append('email', email);
        formData.append('jumlahResult', jumlahResult);

        fetch('add.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    title: "Berhasil!",
                    text: data.message,
                    icon: "success",
                    confirmButtonText: "OK"
                }).then(() => {
                    fetchEmails(); // Refresh list email setelah tambah email berhasil
                });
            } else {
                Swal.fire({
                    title: "Gagal!",
                    text: data.message,
                    icon: "error",
                    confirmButtonText: "OK"
                });
            }
        })
        .catch(error => {
            console.error('Error adding email:', error);
            Swal.fire({
                title: "Error!",
                text: "Terjadi kesalahan saat menambah email.",
                icon: "error",
                confirmButtonText: "OK"
            });
        });
    }

    function deleteEmail(email) {
            fetch('delete.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `email=${encodeURIComponent(email)}`,
            })
                .then(response => response.json())
                .then(data => {
                    alert(data.message);
                    fetchEmails(); // Refresh data setelah penghapusan
                })
                .catch(error => console.error('Error deleting email:', error));
        }
</script>

</body>
</html>
=
