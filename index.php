<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Website muhammad dzakiy kamil</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background: #f9f9f9;
    }
    header {
      background: #d1bde3;
      color: black;
      padding: 15px;
      text-align: center;
      font-size: 20px;
      font-weight: bold;
    }
    .container {
      display: flex;
    }
    nav {
      width: 200px;
      background: #bfabcf;
      padding: 20px;
    }
    nav ul {
      list-style: none;
      padding: 0;
    }
    nav ul li {
      margin: 15px 0;
    }
    nav ul li a {
      text-decoration: none;
      color: black;
      font-weight: bold;
    }
    main {
      flex: 1;
      padding: 20px;
      background: white;
      min-height: 400px;
    }
    footer {
      background: rgb(187, 116, 187);
      color: white;
      text-align: center;
      padding: 10px;
    }
    img {
      max-width: 300px;
      border-radius: 10px;
    }
  </style>
</head>
<body>

  <header>
    SELAMAT DATANG DI WEBSITE KAMIL !!!
  </header>

  <div class="container">
    <nav>
      <h3>MENU</h3>
      <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#profile">Profile</a></li>
        <li><a href="#sosial">Media Sosial</a></li>
        <a href="hitung.php">hitung kubus</a>
      </ul>
    </nav>

    <main>
      <!-- HOME -->
      <section id="home">
        <h2>Home</h2>
        <p>Website ini dibuat untuk pembelajaran membuat website sederhana, 
        berisi biodata, media sosial, dan perhitungan matematika.</p>
      </section>

      <!-- PROFILE -->
      <section id="profile">
        <h2>Profile</h2>
        <img src="kamil.jpeg" alt="Foto Saya">
        <p>Nama: muhammad dzakiy kamil<br>
        Sekolah: SMK bakti nusantara 666<br>
        Hobi: Mendengarkan music & bermain game</p>
      </section>

      <!-- MEDIA SOSIAL -->
      <section id="sosial">
        <h2>Media Sosial</h2>
        <p>Ikuti saya di:</p>
        <ul>
          <li><a href="https://www.instagram.com/dzakiy_kamil/" target="_blank">Instagram</a></li>
          <li><a href="https://www.youtube.com/@kulzen6943" target="_blank">YouTube</a></li>
        </ul>
      </section>

  <footer>
    Copyright@kamilatul.co.id
  </footer>

</body>
</html>