<!DOCTYPE html>
<html lang="es">
<head>
  <!-- Bootstrap CSS (CDN) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>KichwaOK - Aprende Kichwa en línea</title>
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <style>
    body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
    header { background-color: #fff; padding: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; }
    nav a { margin: 0 10px; color: #333; text-decoration: none; font-weight: bold; }
    .hero { background: url('/images/kichwa-hero.jpg') no-repeat center center; background-size: cover; padding: 100px 20px; color: white; text-align: center; }
    .hero h1 { font-size: 48px; }
    .hero p { font-size: 20px; margin: 20px 0; }
    .hero a { background-color: #f59e0b; color: white; padding: 12px 24px; text-decoration: none; font-weight: bold; border-radius: 6px; }
    .section { padding: 30px 20px; text-align: center; }
    .benefits, .courses { display: flex; flex-wrap: wrap; justify-content: center; gap: 30px; }
    .card { background: white; border: 1px solid #ddd; border-radius: 8px; padding: 20px; max-width: 300px; }
    footer { background: #111827; color: white; padding: 30px; text-align: center; }

  /* Kichwa openenglish alike menu begining -kichwaok-hero- */
  .kichwaok-hero {
    background: linear-gradient(to right, #ffffff, #eef6ff);
    padding: 50px 20px;
    font-family: 'Arial', sans-serif;
  }

  .hero-container {
    display: flex;
    flex-wrap: wrap;
    max-width: 1200px;
    margin: auto;
    gap: 30px;
    justify-content: space-between;
  }

  .hero-left {
    flex: 1 1 50%;
  }

  .hero-left h4.subtitulo {
    color: #d80073;
    font-weight: bold;
    margin-bottom: 10px;
  }

  .hero-left h1 {
    font-size: 2.5em;
    color: #1b1b1b;
    margin-bottom: 20px;
  }

  .hero-left ul {
    list-style: none;
    padding-left: 0;
    line-height: 1.8em;
    color: #333;
  }

  .store-info {
    margin-top: 20px;
    font-size: 0.95em;
    color: #555;
  }

  .hero-right {
    flex: 1 1 40%;
    background: #ffffff;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
  }

  .hero-right h3 {
    color: #333;
    font-size: 1.3em;
    margin-bottom: 20px;
  }

  .hero-right h3 span {
    color: #0072ff;
    font-weight: bold;
  }

  .hero-right form {
    display: flex;
    flex-direction: column;
    gap: 12px;
  }

  .hero-right input,
  .hero-right select {
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 1em;
  }

  .hero-right .buttons {
    display: flex;
    justify-content: space-between;
  }

  .hero-right .buttons button {
    padding: 10px 15px;
    background-color: #f2f2f2;
    border: none;
    border-radius: 6px;
    cursor: pointer;
  }

  .hero-right .submit-btn {
    background-color: #ff6600;
    color: #fff;
    font-weight: bold;
    padding: 12px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.3s ease;
  }

  .hero-right .submit-btn:hover {
    background-color: #e65c00;
  }

  /* plans sections */
  .plans-section {
    padding: 60px 20px;
    background: #f9f9f9;
    text-align: center;
    font-family: 'Arial', sans-serif;
  }

  .plans-title {
    font-size: 2em;
    margin-bottom: 40px;
    color: #222;
  }

  .plans-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 30px;
  }

  .plan-card {
    background: #fff;
    border: 2px solid #e0e0e0;
    border-radius: 12px;
    padding: 30px 20px;
    width: 300px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    position: relative;
    transition: transform 0.3s ease;
  }

  .plan-card:hover {
    transform: translateY(-5px);
  }

  .plan-card h3 {
    font-size: 1.5em;
    margin-bottom: 10px;
    color: #333;
  }

  .plan-card .price {
    font-size: 1.2em;
    font-weight: bold;
    margin-bottom: 20px;
    color: #0072ff;
  }

  .plan-card ul {
    list-style: none;
    padding: 0;
    margin-bottom: 20px;
    text-align: left;
    color: #555;
    line-height: 1.6em;
  }

  .plan-card li {
    padding-left: 10px;
  }

  .plan-card button {
    padding: 10px 20px;
    background: #ff6600;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.3s ease;
  }

  .plan-card button:hover {
    background: #e65c00;
  }

  .plan-card.popular {
    border-color: #0072ff;
    box-shadow: 0 8px 20px rgba(0, 114, 255, 0.1);
  }

  .plan-card .badge {
    position: absolute;
    top: -15px;
    left: 50%;
    transform: translateX(-50%);
    background: #0072ff;
    color: #fff;
    font-size: 0.85em;
    padding: 5px 12px;
    border-radius: 20px;
    font-weight: bold;
  }
  </style>
</head>
<body>

<header>
  <div><strong>KichwaOK</strong></div>
  <nav>
    <a href="/">Inicio</a>
    <a href="/cursos">Cursos</a>
    <a href="#contacto">Contacto</a>
  </nav>
</header>

<section class="hero">

<section class="kichwaok-hero">
  <div class="hero-container">
    <div class="hero-left">
      <h4 class="subtitulo">Curso 100% online</h4>
      <h1>Aprende Kichwa<br>más fácil y rápido con <strong>Kichwaok</strong></h1>
      <ul>
        <li>✅ Clases en vivo ILIMITADAS 24/7</li>
        <li>✅ Profesores nativos</li>
        <li>✅ Aprende desde cualquier lugar</li>
      </ul>
      <div class="store-info">
        <p>📲 Disponible pronto en App Store y Google Play</p>
      </div>
    </div>
    <div class="hero-right">
      <h3>Compra 6 meses y recibe<br><span>6 MÁS GRATIS</span></h3>
      <form>
        <input type="text" placeholder="Nombre *" required>
        <input type="text" placeholder="Apellido *" required>
        <input type="email" placeholder="Correo electrónico *" required>
        <select required>
          <option value="">Selecciona tu país</option>
          <option value="us">Estados Unidos</option>
          <option value="ec">Ecuador</option>
        </select>
        <select required>
          <option value="">Región *</option>
          <option value="coast">Costa</option>
          <option value="sierra">Sierra</option>
          <option value="oriente">Oriente</option>
        </select>
        <div class="buttons">
          <button type="button">Para mí</button>
          <button type="button">Para mi hij@</button>
        </div>
        <button type="submit" class="submit-btn">Comienza ahora</button>
      </form>
    </div>
  </div>
</section>
</section>

<section class="section" style="up-padding:-5px">
  <h2>¿Por qué aprender Kichwa?</h2>
  <div class="benefits">
    <div class="card">
      🌎 <h3>Conecta con la cultura</h3>
      <p>Entiende la cosmovisión andina y las raíces de nuestra identidad.</p>
    </div>
    <div class="card">
      🧠 <h3>Ejercita tu mente</h3>
      <p>Aprender un nuevo idioma estimula tu memoria y creatividad.</p>
    </div>
    <div class="card">
      💬 <h3>Habla con confianza</h3>
      <p>Practica con diálogos reales y mejora tu pronunciación.</p>
    </div>
  </div>
</section>

<section class="plans-section">
  <h2 class="plans-title">Elige el plan perfecto para ti</h2>
  <div class="plans-container">
    
    <div class="plan-card">
      <h3>Básico</h3>
      <p class="price">$9.99 / mes</p>
      <ul>
        <li>📘 Clases grabadas</li>
        <li>⏱ Acceso por 3 meses</li>
        <li>💬 Soporte por correo</li>
      </ul>
      <button>Comenzar</button>
    </div>

    <div class="plan-card popular">
      <div class="badge">Más popular</div>
      <h3>Premium</h3>
      <p class="price">$19.99 / mes</p>
      <ul>
        <li>🎥 Clases en vivo ilimitadas</li>
        <li>👩‍🏫 Profesores nativos</li>
        <li>📱 Acceso móvil y web</li>
        <li>🌎 Comunidad de estudiantes</li>
      </ul>
      <button>Inscribirme</button>
    </div>

    <div class="plan-card">
      <h3>Familiar</h3>
      <p class="price">$29.99 / mes</p>
      <ul>
        <li>👨‍👩‍👧‍👦 Hasta 4 miembros</li>
        <li>🎥 Clases en vivo ilimitadas</li>
        <li>📘 Acceso a todos los materiales</li>
        <li>💬 Soporte prioritario</li>
      </ul>
      <button>Empezar ahora</button>
    </div>

  </div>
</section>

<section class="section" style="background-color: #f3f4f6;">
  <h2>Cursos destacados</h2>
  <div class="courses">
    <div class="card">
      <h3>Kichwa Básico</h3>
      <p>Frases comunes, saludos, y expresiones esenciales.</p>
    </div>
    <div class="card">
      <h3>Conversación Intermedia</h3>
      <p>Desarrolla fluidez con situaciones cotidianas.</p>
    </div>
    <div class="card">
      <h3>Gramática Kichwa</h3>
      <p>Entiende la estructura del idioma y mejora tu escritura.</p>
    </div>
  </div>
</section>

<section class="section">
  <h2 id="contacto">¿Listo para comenzar?</h2>
  <p>Únete a cientos de personas que ya están aprendiendo Kichwa.</p>
  <a href="/cursos" class="btn">Ver Cursos</a>
</section>

<footer>
  <p>&copy; {{ date('Y') }} KichwaOK. Todos los derechos reservados.</p>
</footer>

<!-- Bootstrap JS (opcional) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>