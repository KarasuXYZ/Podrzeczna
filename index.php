<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ZST Łowicz – Strona Główna</title>
  <style>
    /* Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: Arial, sans-serif;
      line-height: 1.6;
      color: #222;
      overflow-x: hidden;
    }

    /* --- Panel nawigacyjny --- */
    nav {
      position: fixed;
      top: -80px; /* schowany na start */
      left: 0;
      width: 100%;
      background: rgba(0,0,0,0.3);
      backdrop-filter: blur(5px);
      padding: 1rem 2rem;
      display: flex;
      justify-content: center;
      gap: 2rem;
      transition: top 0.6s ease, background 0.3s ease;
      z-index: 1000;
    }

    nav a {
      color: #fff;
      text-decoration: none;
      font-weight: bold;
      transition: color 0.3s ease;
    }

    nav a:hover {
      color: #ffd700;
    }

    nav:hover {
      background: rgba(0,0,0,0.9);
    }

    /* --- Hero z filmem --- */
    .hero {
      position: relative;
      width: 100%;
      height: 100vh;
      overflow: hidden;
    }

    .hero video, .hero .video-placeholder {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .hero .overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.4);
      display: flex;
      justify-content: center;
      align-items: center;
      color: #fff;
      font-size: 2rem;
      font-weight: bold;
    }

    /* --- Sekcja aktualności --- */
    .news-section {
      padding: 4rem 2rem;
      background: #f4f4f4;
    }

    .news-section h2 {
      text-align: center;
      margin-bottom: 2rem;
      font-size: 2rem;
    }

    .news-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.5rem;
      max-width: 1200px;
      margin: 0 auto;
    }

    .news-item {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      padding: 1rem;
      transition: transform 0.3s ease;
    }

    .news-item:hover {
      transform: translateY(-5px);
    }

    .news-item h3 {
      margin-bottom: 0.5rem;
      font-size: 1.2rem;
    }

    .news-item p {
      font-size: 0.95rem;
      color: #555;
    }
  </style>
</head>
<body>

  <!-- Nawigacja -->
  <nav id="navbar">
    <a href="#">Rekrutacja</a>
    <a href="#">Dziennik</a>
    <a href="#">Uczeń</a>
    <a href="#">Rodzic</a>
    <a href="#">Nauczyciel</a>
    <a href="#">Kontakt</a>
  </nav>

  <!-- Hero z filmem -->
  <section class="hero">
    <!-- Podmień ten blok na <video autoplay muted loop src="twoj_film.mp4"></video> -->
    <div class="video-placeholder" style="background:#000; display:flex;align-items:center;justify-content:center; color:#fff; font-size:1.5rem;">
<video autoplay muted loop playsinline>
  <source src="videos/filmZST.mp4" type="video/mp4">
  Twoja przeglądarka nie obsługuje wideo.
</video>
    </div>
    <div class="overlay">Zespół Szkół Technicznych w Łowiczu</div>
  </section>

  <!-- Aktualności -->
  <section class="news-section">
    <h2>Ostatnie aktualności</h2>
    <div class="news-grid">
      <div class="news-item">
        <h3>Tytuł aktualności 1</h3>
        <p>Krótki opis aktualności. Można podpiąć link do pełnej treści.</p>
      </div>
      <div class="news-item">
        <h3>Tytuł aktualności 2</h3>
        <p>Krótki opis aktualności. Można podpiąć link do pełnej treści.</p>
      </div>
      <div class="news-item">
        <h3>Tytuł aktualności 3</h3>
        <p>Krótki opis aktualności. Można podpiąć link do pełnej treści.</p>
      </div>
      <div class="news-item">
        <h3>Tytuł aktualności 4</h3>
        <p>Krótki opis aktualności. Można podpiąć link do pełnej treści.</p>
      </div>
    </div>
  </section>

  <script>
    // Animacja pojawiania się nawigacji
    window.addEventListener('load', () => {
      setTimeout(() => {
        document.getElementById('navbar').style.top = '0';
      }, 300); // 0.3s po załadowaniu
    });
  </script>

</body>
</html>