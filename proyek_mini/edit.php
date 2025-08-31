<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://kit.fontawesome.com/64d58efce2.js" crossorigin="anonymous"></script>
  <style>
     body {
      margin: 0;
      padding: 0;
      background-color: #fce4ec;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      padding-top: 50px;
    }

    .header-2 {
    width: 100%;
    background-color: #fff;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    padding: 12px 24px;
    position: fixed;
    top: 0;
    left: 0;
    z-index: 999;
    }

    .header-2 .flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        max-width: 1000px;
        margin: auto;
    }

    .navbar {
        display: flex;
        gap: 18px;
    }

    .navbar a {
        text-decoration: none;
        color: #555;
        font-weight: 500;
        padding: 6px 12px;
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    .navbar a:hover {
        background-color: #fce4ec;
        color: #c2185b;
    }

    .judul {
        font-size: 18px;
        font-weight: 600;
        color: #c2185b;
        pointer-events: none;
        cursor: default;
        text-decoration: none;
    }

    .form-container {
      background: #fff;
      padding: 30px 40px;
      border-radius: 15px;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 400px;
    }

    .form-container h1 {
      text-align: center;
      color: #c2185b;
      margin-bottom: 25px;
      font-size: 22px;
    }

    .form-container label {
      display: block;
      margin-bottom: 6px;
      font-weight: 500;
      color: #444;
    }

    .form-container input[type="text"],
    .form-container select {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
      margin-bottom: 18px;
      transition: border 0.3s;
    }

    .form-container input[type="text"]:focus,
    .form-container select:focus {
      outline: none;
      border-color: #c2185b;
      box-shadow: 0 0 4px rgba(194, 24, 91, 0.3);
    }

    .form-container input[type="submit"] {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 8px;
      background-color: #c2185b;
      color: white;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s;
    }

    .form-container input[type="submit"]:hover {
      background-color: #a3154c;
    }
  </style>
</head>
<body>

      <div class="header-2">
      <div class="flex">
        <a href="kartu.php" class="judul">Manajemen Kontak</a>
          <nav class="navbar">
              <a href="kontak.php">Kontak</a>
              <a href="kartu.php">Profil</a>
              <a href="register.php" class="fas fa-user"></a>
          </nav>
      </div>
  </div>


  <div class="form-container">
    <h1>Edit Kontak</h1>
    <form action="proses_edit.php" method="post">
      <label for="nama">Nama</label>
      <input type="text" name="nama" id="nama">

      <label for="nomor">No Telepon</label>
      <input type="text" name="nomor" id="nomor">

      <label for="email">Email</label>
      <input type="text" name="email" id="email">

      <label for="kategori">Kategori</label>
      <select name="kategori" id="kategori" required>
        <option value="" disabled selected>Pilih Kategori</option>
        <option value="teman">Teman</option>
        <option value="keluarga">Keluarga</option>
        <option value="teman_bisnis">Teman Bisnis</option>
      </select>

      <input type="submit" value="Simpan">
    </form>
  </div>
</body>
</html>
