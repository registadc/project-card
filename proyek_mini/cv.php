<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <!-- font awesome cdn link  -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <script src="https://kit.fontawesome.com/64d58efce2.js" crossorigin="anonymous"></script>
    <style>
  body {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #fce4ec;
    color: #333;
    padding-top: 100px;
}

.cv_pribadi {
    max-width: 800px;
    margin: auto;
    background-color: #fff;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    padding: 40px;
}

.identitas {
    text-align: center;
    margin-bottom: 30px;
}

.identitas img {
    width: 160px;
    height: 160px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #f8bbd0;
    margin-bottom: 15px;
}

.identitas h3 {
    font-size: 28px;
    color: #d81b60;
    margin-bottom: 10px;
}

.identitas p {
    font-size: 14px;
    color: #555;
    line-height: 1.7;
    text-align: justify;
}

hr {
    border: none;
    border-top: 2px solid #f8bbd0;
    margin: 30px 0;
}

.section {
    margin-bottom: 30px;
}

.section h2 {
    color: #d81b60;
    font-size: 20px;
    border-left: 5px solid #f8bbd0;
    padding-left: 10px;
    margin-bottom: 12px;
}

.section p, .section li {
    font-size: 14px;
    line-height: 1.6;
    color: #444;
}

.section a {
    text-decoration: none;
    color: #c2185b;
    font-weight: 500;
    transition: color 0.3s;
}

.section a:hover {
    color: #880e4f;
    text-decoration: underline;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
}

table th {
    background-color: #fce4ec;
    color: #444;
    padding: 10px;
    font-size: 14px;
}

table td {
    padding: 8px;
    font-size: 13px;
    border-bottom: 1px solid #eee;
}

ul {
    padding-left: 20px;
}

ul li {
    margin-bottom: 5px;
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

/* Responsive */
@media (max-width: 600px) {
    .cv_pribadi {
        padding: 25px;
    }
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

    <div class="cv_pribadi">

        <div class="identitas">
            <img src="img/profil.jpeg" alt="Foto Profil">
            <div class="text">
                <h3>Regista Dwi Cahyani</h3>
                <p>Lulusan SMK dengan jurusan Rekayasa Perangkat Lunak yang memiliki minat dan keterampilan dalam bidang dokumentasi, editing video, pembuatan konten, serta desain grafis. Aktif dalam organisasi Pramuka sehingga memiliki pengalaman dalam kepemimpinan, kerja tim, dan manajemen acara. Memahami aplikasi Canva dan CapCut untuk editing video dan desain grafis, serta memiliki kreativitas tinggi dalam menghasilkan konten yang menarik dan informatif.</p>
                <!-- <p>Tempat Tanggal Lahir : Purbalingga, 8-April-2008</p>
                <p>Alamat : Kalikabong rt07/rw05, Kalimanah, Purbalingga</p> -->
            </div>
        </div>
        <hr>


        <!-- <div class="tentang">
            <hr>
            <h2>Tentang Saya </h2>
            <p>Lulusan SMK dengan jurusan Rekayasa Perangkat Lunak yang memiliki minat dan keterampilan dalam bidang dokumentasi, editing video, pmbuatan konten, serta desain grafis. Aktif dalam organisasi Pramuka. sehingga memiliki pengalaman dalam kepemimpinan, kerja tim, dan manajemen acara. Memahami aplikasi canva dan capcut untuk editing video dan desain grafis, serta kreativitas tinggi dalam menghasilkan konten yang menarik dan informatif.</p>
        </div> -->
         
        <div class="konten-bawah">
            <div class="kanan">

                <div class="section">
                    <h2>Kontak</h2>
                    <p>
                        <i class="fa fa-phone"></i> +62 882-3287-4154<br>
                        <i class="fa fa-envelope"></i> cahyanidwiregista08@gmail.com
                    </p>

                    <h2>Media Sosial</h2>
                    <p>
                        <a href="https://www.instagram.com/rgstdc_?igsh=bmNhemFoamNuY3Vr"> <i class="fab fa-instagram"></i>@rgstdc_</a>
                        <i class="fa-brands fa-tiktok"></i> @aeriegies_
                    </p>
                </div>
                    
            </div>

            <div class="kiri">
                <div class="section">
                     <h2>Pendidikan</h2>
                    <table border="1">
                        <tr>
                            <th>Tahun</th>
                            <th>Jenjang</th>
                            <th>Nama Sekolah</th>
                            
                        </tr>

                        <tr>
                            <td>2012-2013</td>
                            <td>PAUD</td>
                            <td>Paud Bunda</td>         
                        </tr>

                        <tr>
                            <td>2013-2014</td>
                            <td>TK</td>
                            <td>TK Aisyiah Kalikabong</td>         
                        </tr>

                        <tr>
                            <td>2014-2020</td>
                            <td>SD</td>
                            <td>MIM Muhammadiah Kalikabong</td>         
                        </tr>

                        <tr>
                            <td>2020-2023</td>
                            <td>SMP</td>
                            <td>SMP Negeri 1 Kalimanah</td>         
                        </tr>

                        <tr>
                            <td>2023-2026</td>
                            <td>SMK</td>
                            <td>SMK Negeri 1 Purbalingga</td>         
                        </tr>
                    </table>
                </div>
                   
                <div class="section">
                     <h2>Pengalaman Berorganisasi</h2>
                    <h4>Bidang Dokumentasi</h4>
                    <p>Pramuka SMK Negeri 1 Purbalingga</p>
                    <ul>
                        <li>Koordinator devisi dokumentasi</li>
                        <li>Devisi dokumentasi abadi selama satu periode</li>
                        <li>Admin media sosial @sankarpurbalingga (youtube, instagram, tiktok) </li>
                        <li>Konten kreator</li>
                    </ul>

                    <h4>Bidang Teknik Pramuka</h4>
                    <p>Pramuka SMK Negeri 1 Purbalingga</p>
                    <ul>
                        <li>Anggota bidang teknik pramuka</li>
                        <li>Mengisi materi kepramukaan saat kumpul rutin</li>
                        <li>Penanggung jawab praktek kepramukaan </li>
                    </ul>

                    <h4>Bidang Sarana dan Prasarana</h4>
                    <p>Pramuka SMK Negeri 1 Purbalingga</p>
                    <ul>
                        <li>Anggota bidang sarana dan prasarana</li>
                        <li>Menyiapkan berbagai perlengkapan sebuah acara</li>
                    </ul>


                      <h2>Keterampilan dan Skill</h2>
                    <ul>
                        <li>Fotografi</li>
                        <li>Videografi</li>
                        <li>Desain Grafis</li>
                        <li>Editing video</li>
                        <li>Coding</li>
                    </ul>
                </div>
                   
            </div>
                   
        </div>
               
                <!-- <iframe width="560" height="315" src="https://www.youtube.com/embed/lAhvN9XWlXg?si=qfTklAAr_GEXU_67" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                <iframe data-testid="embed-iframe" style="border-radius:12px" src="https://open.spotify.com/embed/track/4CIZgWmteK86MCVXe8grBg?utm_source=generator" width="100%" height="352" frameBorder="0" allowfullscreen="" allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" loading="lazy"></iframe> -->

    </div>
        
</html>