<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        textarea {
            height: 100px;
            resize: vertical;
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }
        button:hover {
            background-color: #45a049;
        }
        .error {
            color: red;
            font-size: 14px;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Form Pendaftaran</h2>
        <form method="POST" action="process_register.php">
            <div class="form-group">
                <label for="nama">Nama Lengkap*</label>
                <input type="text" id="nama" name="nama" required 
                       placeholder="Masukkan nama lengkap">
            </div>

            <div class="form-group">
                <label for="tahun_lahir">Tahun Lahir*</label>
                <input type="number" id="tahun_lahir" name="tahun_lahir" 
                       min="1900" max="<?php echo date('Y'); ?>" 
                       required placeholder="Contoh: 1990">
            </div>

            <div class="form-group">
                <label for="agama">Agama*</label>
                <select id="agama" name="agama" required>
                    <option value="">Pilih Agama</option>
                    <option value="Islam">Islam</option>
                    <option value="Kristen">Kristen</option>
                    <option value="Katolik">Katolik</option>
                    <option value="Hindu">Hindu</option>
                    <option value="Buddha">Buddha</option>
                    <option value="Konghucu">Konghucu</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <div class="form-group">
                <label>Jenis Kelamin*</label>
                <div>
                    <input type="radio" id="laki" name="jenis_kelamin" value="Laki-laki" required>
                    <label for="laki" style="display: inline; font-weight: normal;">Laki-laki</label>
                    
                    <input type="radio" id="perempuan" name="jenis_kelamin" value="Perempuan" style="margin-left: 20px;">
                    <label for="perempuan" style="display: inline; font-weight: normal;">Perempuan</label>
                </div>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat*</label>
                <textarea id="alamat" name="alamat" required 
                          placeholder="Masukkan alamat lengkap"></textarea>
            </div>

            <button type="submit" name="submit">Daftar</button>
        </form>
    </div>
</body>
</html>