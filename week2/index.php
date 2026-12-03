<?php
require_once 'functions.php';
require_once 'functions.php'; // Task 5 check: confirms no "function already defined" error

$modules = [
  [
    "code" => "5CS037",
    "title" => "Concepts and Technologies of AI",
    "subtitle" => "Concepts and Technologies of Machine learning",
    "description" => "Python essentials, recursion and foundational machine learning workflows",
    "image" => "https://imgs.search.brave.com/SO8HZ0zxpNPkSdBVQjqQ5ptGs8D8RuMdCelqO8RbKoE/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly93d3cu/YWx0ZXhzb2Z0LmNv/bS9zdGF0aWMvY29u/dGVudC1pbWFnZS8y/MDI0LzYvZWM1NWFk/MDQtMTFjYS00NGYz/LThlZWMtOTM5OTkz/NmMyNmZmLnBuZw",
    "alt" => "Artificial Intelligence neural network visualization",
    "linkText" => "View Practice Sheet Slides",
    "featured" => false,
    "category" => [
      "Level" => "Beginner",
      "Length" => "6 weeks"
    ]
  ],
  [
    "code" => "5CS045",
    "title" => "Full Stack Development",
    "subtitle" => "Full Stack visualization",
    "description" => "Responsive web architecture using semantic HTML5, Flexbox, CSS Grid, and PHP. Covering mobile-first media queries, interactive form handling, database integration, and deploying projects to the Herald College server.",
    "image" => "https://imgs.search.brave.com/5Mse2GAHwIxJC9DO7kYbA0FO0D1IAB9w-h6ghBCMilI/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly90My5m/dGNkbi5uZXQvanBn/LzIwLzg5Lzc1Lzky/LzM2MF9GXzIwODk3/NTkyODFfMmdJVXln/YWdoc2s3UjNuWHZD/akNZV1hzSzRrVjhz/NzMuanBn",
    "alt" => "Full Stack visualization",
    "linkText" => "View Website Inspirations",
    "featured" => true,
    "category" => [
      "Level" => "Beginner",
      "Length" => "8 weeks"
    ]
  ],
  [
    "code" => "5CS019",
    "title" => "Object-Oriented Design & Programming",
    "subtitle" => "Object-Oriented Design & Programming In Java",
    "description" => "Classes, Objects, Inheritance, Polymorphism, Encapsulation, and Constructor Patterns.",
    "image" => "https://imgs.search.brave.com/ZqrurCpZd9-wDbBXPYntD2DJEdzYA2E4aLBjxPfJ8CY/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9pLnBp/bmltZy5jb20vb3Jp/Z2luYWxzL2E1Lzhi/L2QyL2E1OGJkMjM4/NzE5MDUyYmJmOTJm/NTgwNDYwY2ZlMTcz/LmpwZw",
    "alt" => "Object-Oriented Design & Programming In Java",
    "linkText" => "Review Java Slides",
    "featured" => false,
    "category" => [
      "Level" => "Intermediate",
      "Length" => "6 weeks"
    ]
  ]
];

$beginnerModules = getCoursesByLevel($modules, "Beginner");
$courseSummaries = getCourseSummaries($modules);
$totalWeeks = getTotalWeeks($modules);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Student Learning Platform</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <header class="header">
    <nav>
      <a href="#" class="logo">Student<span> Learning Hub</span></a>
      <ul class="nav-links">
        <li><a href="#modules">Modules</a></li>
        <li><a href="#beginner">Beginner</a></li>
        <li><a href="#multimedia">Idea Lab</a></li>
        <li><a href="#About">About</a></li>
        <li><a href="#Contacts">Contacts</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <div class="content-area">
      <section id="modules" class="gallery-section">
        <h2>Core Semester Modules</h2>
        <div class="gallery">
          <?php foreach ($modules as $module): ?>
            <article class="<?= $module["featured"] ? "card-feature" : "card" ?>">
              <img src="<?= $module["image"] ?>" alt="<?= $module["alt"] ?>" />
              <div class="card-body">
                <div class="card-meta"><span><?= $module["code"] ?></span> <?= $module["subtitle"] ?></div>
                <h3><?= $module["title"] ?></h3>
                <p><?= $module["description"] ?></p>
                <b><a href="#multimedia" class="card-link"><?= $module["linkText"] ?></a></b>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="beginner" class="gallery-section">
        <h2>Beginner Courses</h2>
        <div class="gallery">
          <?php foreach ($beginnerModules as $module): ?>
            <article class="<?= $module["featured"] ? "card-feature" : "card" ?>">
              <img src="<?= $module["image"] ?>" alt="<?= $module["alt"] ?>" />
              <div class="card-body">
                <div class="card-meta"><span><?= $module["code"] ?></span> <?= $module["subtitle"] ?></div>
                <h3><?= $module["title"] ?></h3>
                <p><?= $module["description"] ?></p>
                <b><a href="#multimedia" class="card-link"><?= $module["linkText"] ?></a></b>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="multimedia" class="gallery-section">
        <h2>Idea Lab</h2>

        <figure>
          <img src="https://imgs.search.brave.com/-7wcYLlUt5IECkWlN46RD1l4_rwXi7L2n-eeMd3N89E/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly90aHVt/YnMuZHJlYW1zdGlt/ZS5jb20vYi9pZGVh/LWxhYi1pY29uLWNy/ZWF0aXZlLWRlc2ln/bi1zdHVkaW8taW5u/b3ZhdGlvbi1pZGVh/LWxhYi1pY29uLWNy/ZWF0aXZlLWRlc2ln/bi1zdHVkaW8tc21h/cnQtaW5ub3ZhdGlv/bi10ZWNobm9sb2d5/LXZlY3Rvci0zMzc3/NDQ5OTEuanBn" alt="Idea Lab creative innovation icon" />
        </figure>

        <div class="media-grid">
          <div class="media-item">
            <h3>Workshop Walkthrough Video</h3>
            <video controls width="100%">
              <source src="media/video_sample.mp4" type="video/mp4" />
              Your browser does not support the video tag.
            </video>
          </div>

          <div class="media-item">
            <h3>Lecture Audio Note</h3>
            <audio controls>
              <source src="media/audio_sample.mp3" type="audio/mpeg" />
              Your browser does not support the audio element.
            </audio>
          </div>
        </div>
      </section>
    </div>

    <aside id="About">
      <h2>About</h2>
      <figure>
        <img src="https://imgs.search.brave.com/HwdNEWUZhq0y-kWBzWUyecbVSKOoZ1sjSLWGi2PAISY/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9zd2Vl/dHBmcC5jb20vd3At/Y29udGVudC91cGxv/YWRzLzIwMjYvMDgv/QmxhbmstUEZQLVNp/bGhvdWV0dGUtMi53/ZWJw" alt="Student developer workspace" />
        <figcaption>Full Stack Student — Herald College Kathmandu</figcaption>
      </figure>
      <p>I am a BSc (Hons) Computer Science student at Herald College Kathmandu currently studying Full Stack Development, AI, and Object-Oriented Programming.</p>
      
      <h3>Course at a Glance</h3>
      <ul class="meta-list">
        <?php foreach ($courseSummaries as $summary): ?>
          <li><?= $summary ?></li>
        <?php endforeach; ?>
      </ul>
      <p><strong>Total study time: <?= formatDuration($totalWeeks) ?></strong></p>
    </aside>
  </main>

  <footer id="Contacts">
    <p>Student Learning Hub — Herald College Kathmandu</p>
    <p class="footer-mail">Contact: <a href="mailto:student@heraldcollege.edu.np">student@heraldcollege.edu.np</a></p>
    <small>&copy; 2026 Student Learning Platform. Built for 5CS045 Week 2 Workshop.</small>
  </footer>

</body>
</html>