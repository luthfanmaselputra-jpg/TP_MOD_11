
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Biodata</title>

    <style>
        body {
            font-family: Arial;
            background: #eef3f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background: white;
            padding: 30px;
            width: 350px;
            border-radius: 12px;
            box-shadow: 0 4px 15px #ccc;
        }

        .data {
            background: #f1f5f9;
            padding: 12px;
            margin: 12px 0;
            border-radius: 6px;
        }

        a {
            display: block;
            text-align: center;
            padding: 12px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Biodata Berhasil Disimpan!</h2>

    <p>Berikut data mahasiswa:</p>

    <div class="data">
        <strong>Nama:</strong>
        {{ $nama }}
    </div>

    <div class="data">
        <strong>NIM:</strong>
        {{ $nim }}
    </div>

    <a href="/">Kembali ke Form</a>
</div>

</body>
</html>
