<?php
require_once __DIR__ . '/../config/database.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Black Spider Lily | Portfolio</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="navbar">
    <a href="index.php" class="logo">BLACK SPIDER LILY</a>

    <nav>
        <a href="#home">Home</a>
        <a href="#about">About</a>
        <a href="#projects">Projects</a>
        <a href="#contact">Contact</a>
    </nav>
</header>

<main>
    <section class="hero" id="home">
        <p class="subtitle">WELCOME TO MY DIGITAL SPACE</p>
        <h1>Creating My Own <span>Digital Journey.</span></h1>

        <p>
            Student of TJKT | Linux Server Administration |
            Networking | Web Development
        </p>

        <a href="#projects" class="button">Explore My Work</a>
    </section>

    <section class="content" id="about">
        <p class="subtitle">ABOUT ME</p>
        <h2>Behind The Code</h2>
        <p>
            Saya adalah siswa TJKT yang sedang mengembangkan
            kemampuan di bidang jaringan, server Linux,
            dan pengembangan website.
        </p>
    </section>

    <section class="content" id="projects">
        <p class="subtitle">MY WORK</p>
        <h2>Selected Projects</h2>
        <p>Project saya akan ditampilkan di bagian ini.</p>
    </section>

    <section class="content" id="contact">
        <p class="subtitle">GET IN TOUCH</p>
        <h2>Let's Connect</h2>
        <p>Hubungi saya melalui akun profesional berikut.</p>
        <a href="https://github.com/shanazttinneei">GitHub</a>
        <a href="https://www.linkedin.com/in/zahra-shanika-twin-400555454/">LinkedIn</a>
    </section>
</main>

<footer>
    <p>© 2026 Black Spider Lily Portfolio</p>
</footer>

</body>
</html>