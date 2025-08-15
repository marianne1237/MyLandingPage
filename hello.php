<?php
$name  = "Marianne Alolor";
$motto = "manifest, work hard, pray harder";
$school = "University of Cebu";
$email = "hello@example.com";
$ctaLink = "mailto:" . $email;

function e($text) { return htmlspecialchars($text, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= e($name) ?> — Portfolio</title>
  <style>
    body{
      margin:0;
      font-family: 'Poppins', sans-serif;
      background:#1a001a;
      color:#fff;
    }
    header{
      display:flex;justify-content:space-between;align-items:center;
      padding:20px 50px;background:#1a001a;position:sticky;top:0;
    }
    .logo{
      font-size:1.5em;font-weight:bold;color:#c084fc;
    }
    nav a{
      color:#fff;text-decoration:none;margin-left:20px;font-weight:500;
    }
    nav a:hover{color:#c084fc;}
    .hero{
      display:flex;align-items:center;justify-content:space-between;
      padding:60px 50px;flex-wrap:wrap;
    }
    .hero-text{
      max-width:500px;
    }
    .hero-text h1{
      font-size:2.8em;margin-bottom:10px;
    }
    .hero-text p{
      color:#e0c4f0;margin-bottom:20px;line-height:1.6;
    }
    .social-links a{
      display:inline-block;margin-right:15px;color:#fff;font-size:1.2em;
      transition:color 0.3s;
    }
    .social-links a:hover{color:#c084fc;}
    .hero-image{
      display:flex;
      justify-content:center;
      align-items:center;
      flex:1;
    }
    .hero-image img{
      max-width:320px;
      border-radius:15px;
      border:4px solid #c084fc;
    }
    .about{
      padding:50px;background:#330033;text-align:center;
    }
    .about h2{color:#c084fc;margin-bottom:20px;}
    .about p{max-width:700px;margin:auto;color:#e0c4f0;line-height:1.6;font-size:1.1em;}
  </style>
</head>
<body>
  <header>
    <div class="logo">Marianne</div>
    <nav>
      <a href="#home">Home</a>
      <a href="#about">About</a>
      <a href="#portfolio">Portfolio</a>
      <a href="#contact">Contact</a>
    </nav>
  </header>

  <section class="hero" id="home">
    <div class="hero-text">
      <h1>Welcome! I am <?= e($name) ?></h1>
      <p><em>"<?= e($motto) ?>"</em></p>
      <p>🎓 <?= e($school) ?> — Aspiring Developer & Designer. I love building creative solutions and beautiful websites.</p>
      <div class="social-links">
        <a href="#">🐦</a>
        <a href="#">💼</a>
        <a href="#">📷</a>
      </div>
    </div>
    <div class="hero-image">
      <img src="pic.PNG" alt="Profile Picture of <?= e($name) ?>">
    </div>
  </section>

  <section class="about" id="about">
    <h2>About Me</h2>
    <p>
      I’m <?= e($name) ?>, a 3rd-year Bachelor of Science in Information Technology (BSIT) student at <?= e($school) ?>. 
      I have a deep passion for technology, creativity, and problem-solving. Outside of academics, I enjoy gaming 🎮, movies 🎬, and matcha 🍵. 
      Guided by my personal motto, "<?= e($motto) ?>".
    </p>
  </section>
</body>
</html>
