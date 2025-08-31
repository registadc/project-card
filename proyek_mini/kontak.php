<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak</title>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <script src="https://kit.fontawesome.com/64d58efce2.js" crossorigin="anonymous"></script>
    <style>
    body {
      margin: 0;
      padding: 0;
      background-color: #fce4ec;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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

     .kartu-profil {
      background-color: white;
      padding: 20px;
      border-radius: 20px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.10);
      text-align: left;
      width: 280px;
      transition: transform 0.3s ease;
      margin: 10px;
    }

    .kartu-profil:hover {
      transform: translateY(-8px);
    }

    .kartu-profil h2 {
      margin: 10px 0 5px;
      color: #333;
    }

    .kartu-profil h4 {
      margin: 5px 0;
      color: #000;
    }

    .kartu-profil p {
      margin: 5px 0;
      color: #555;
    }

    .kartu-profil a.cv-link {
      display: inline-block;
      margin-top: 10px;
      color: black;
      font-weight: 500;
      text-decoration: none;
      padding: 6px 12px;
      border: 1px solid #aaa;
      border-radius: 8px;
      transition: all 0.3s ease;
      font-size: 14px;
      margin-right: 5px;
    }

    .kartu-profil a.cv-link:hover {
      background-color: #c2185b;
      color: #fff;
    }

    .search-container {
      background-color: #fff;
      padding: 15px 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      max-width: 500px;
      width: 100%;
    }

    .search-container select,
    .search-container input[type="text"] {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 4px;
      flex: 1 1 150px;
    }

    .search-container button {
      padding: 10px 20px;
      background-color: #007bff;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      flex-shrink: 0;
    }

    .search-container button:hover {
      background-color: #0056b3;
    }

    .search-wrapper {
      display: flex;
      justify-content: center;
      margin-top: 100px; /* jarak dari header */
      margin-bottom: 30px; /* jarak ke kartu */
    }

    .cards-wrapper {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
      padding: 0 20px 50px;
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

  <div class="search-wrapper">
    <form class="search-container" action="search.php" method="GET">
      <select name="kategori" required>
        <option value="" disabled selected>Pilih Kategori</option>
        <option value="teman">Teman</option>
        <option value="keluarga">Keluarga</option>
        <option value="teman_bisnis">Teman Bisnis</option>
      </select>

      <input type="text" name="keyword" placeholder="Nama kontak..." required>

      <button type="submit">Cari</button>
    </form>
  </div>

  <div class="cards-wrapper">
    <div class="kartu-profil">
      <h2>Regista Dwi Cahyani</h2>
      <h4>012345678910</h4>
      <p>Email : registadwi01@gmail.com</p>
      <p>Kategori : Teman</p>
      <a class="cv-link" href="edit.php">Edit</a>
      <a class="cv-link" href="hapus.php">Hapus</a>
    </div>

    <div class="kartu-profil">
      <h2>Regista Dwi Cahyani</h2>
      <h4>012345678910</h4>
      <p>Email : registadwi01@gmail.com</p>
      <p>Kategori : Teman</p>
      <a class="cv-link" href="edit.php">Edit</a>
      <a class="cv-link" href="hapus.php">Hapus</a>
    </div>

    <div class="kartu-profil">
      <h2>Regista Dwi Cahyani</h2>
      <h4>012345678910</h4>
      <p>Email : registadwi01@gmail.com</p>
      <p>Kategori : Teman</p>
      <a class="cv-link" href="edit.php">Edit</a>
      <a class="cv-link" href="hapus.php">Hapus</a>
    </div>
  </div>
    
</body>
</html>
