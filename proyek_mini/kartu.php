<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Kartu Profil Diri</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <script src="https://kit.fontawesome.com/64d58efce2.js" crossorigin="anonymous"></script>
  <style>
    body {
      margin: 0;
      padding: 0;
      background-color: #ff4a93ff;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      padding-top: 40px;
    }

    .kartu-profil {
      background-color: #fce4ec;
      padding: 30px;
      border-radius: 20px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
      text-align: center;
      width: 300px;
      transition: transform 0.3s ease;
    }

    .kartu-profil:hover {
      transform: translateY(-8px);
    }

    .kartu-profil img {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      margin-bottom: 15px;
      object-fit: cover;
    }

    .kartu-profil h2 {
      margin: 10px 0 5px;
      color: #333;
    }

    .kartu-profil .jurusan {
      color: #777;
      font-size: 14px;
      margin-bottom: 20px;
    }

    .sosial-link {
      display: block;
      margin: 6px 0;
      font-weight: normal;
      font-size: 14px;
      color: #444;
      text-decoration: none;
      transition: color 0.3s ease;
    }

    .sosial-link:hover {
      color: #000;
    }

    .kartu-profil a.cv-link {
      display: inline-block;
      margin-top: 15px;
      color: black;
      font-weight: 500;
      text-decoration: none;
      padding: 6px 12px;
      border: 1px solid #aaa;
      border-radius: 8px;
      transition: all 0.3s ease;
      font-size: 14px;
    }

    .kartu-profil a.cv-link:hover {
      background-color: #c2185b;
      color: #fff;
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

  <div class="kartu-profil">
    <img src="img/foto.jpeg" alt="Foto Profil" />
    <h2>Regista Dwi Cahyani</h2>
    <p class="jurusan">Rekayasa Perangkat Lunak (RPL)</p>

    <a class="sosial-link" href="https://www.instagram.com/rgstdc_" target="_blank">
      Instagram : @rgstdc_
    </a>
    <a class="sosial-link" href="http://tiktok.com/@aeriegies_" target="_blank">
      Tiktok : @aeriegies_
    </a>

    <a class="cv-link" href="cv.php">Lihat CV</a>

  </div>

   <table border="1">
      <tr>
        <th>nama</th>
        <th>kelas</th>
      </tr>

      <tr>
        <td>regista</td>
        <td>12 rpl 1</td>
      </tr>
  </table>
</body>
</html>
