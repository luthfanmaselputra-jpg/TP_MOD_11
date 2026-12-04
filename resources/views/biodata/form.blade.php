
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Biodata Mahasiswa</title>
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

        input {
            width: 100%;
            padding: 11px;
            margin: 8px 0 15px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .error {
            color: red;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Biodata Mahasiswa</h2>
    <p>Silakan masukkan data diri Anda.</p>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="/simpan" method="POST">
        @csrf

        <label>Nama Lengkap</label>
        <input type="text" name="nama"
               placeholder="Masukkan nama">

        <label>NIM</label>
        <input type="text" name="nim"
               placeholder="Masukkan NIM">

        <button type="submit">Simpan Biodata</button>
    </form>
</div>

</body>
</html>
