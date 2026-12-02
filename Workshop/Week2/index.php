<?php
require_once 'functions.php';

$featuredCourses = [
  [
    "title"       => "HTML Basics",
    "description" => "Learn page structure, headings, lists, links, images and media with small practical exercises.",
    "image"       => "images/logo.jpg",
    "alt"         => "Abstract artwork for the HTML course",
    "link"        => "https://developer.mozilla.org/en-US/docs/Learn/HTML",
    "category"    => ["Level" => "Beginner", "Length" => 4]
  ],
  [
    "title"       => "CSS Basics",
    "description" => "Colours, fonts and spacing.",
    "image"       => "images/logo.jpg",
    "alt"         => "Abstract artwork for the CSS course",
    "link"        => "https://developer.mozilla.org/en-US/docs/Learn/CSS",
    "category"    => ["Level" => "Beginner", "Length" => 4]
  ],
  [
    "title"       => "JavaScript",
    "description" => "Variables, functions and making pages interactive.",
    "image"       => "images/logo.jpg",
    "alt"         => "Abstract artwork for the JavaScript course",
    "link"        => "https://developer.mozilla.org/en-US/docs/Learn/JavaScript",
    "category"    => ["Level" => "Core", "Length" => 6]
  ],
  [
    "title"       => "PHP Guidelines",
    "description" => "Arrays, loops and functions for server-side pages.",
    "image"       => "images/logo.jpg",
    "alt"         => "Abstract artwork for the PHP course",
    "link"        => "https://www.php.net/manual/en/getting-started.php",
    "category"    => ["Level" => "Core", "Length" => 5]
  ],
  [
    "title"       => "SQL Database",
    "description" => "Tables, queries and storing data.",
    "image"       => "images/logo.jpg",
    "alt"         => "Abstract artwork for the SQL course",
    "link"        => "https://www.w3schools.com/sql/",
    "category"    => ["Level" => "Core", "Length" => 4]
  ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks      = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Paathshala | Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="site-header">
    <nav>
      <a href="#" class="logo">Paath<span>shala</span></a>
      <ul class="nav-links">
        <li><a href="#courses">Courses</a></li>
        <li><a href="#media">Multimedia</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <div class="content">

      <section class="hero">
        <img src="images/images (1).jfif" alt="Abstract geometric composition">
        <div class="hero-text">
          <p class="eyebrow">Student learning platform</p>
          <h1>Paathshala</h1>
          <p>Tutorials, study guides, videos and podcasts for students, all in one place.</p>
          <a href="#courses" class="button">Browse courses</a>
        </div>
      </section>

      <section class="gallery-section" id="courses">
        <h2>Popular courses</h2>
        <div class="gallery">
          <?php foreach ($featuredCourses as $index => $course): ?>
            <article class="card<?= $index === 0 ? ' feature' : '' ?>">
              <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
              <div class="card-body">
                <p class="card-meta"><span><?= str_pad($index + 1, 2, "0", STR_PAD_LEFT) ?></span><?= htmlspecialchars($course["category"]["Level"]) ?></p>
                <h3><?= htmlspecialchars($course["title"]) ?></h3>
                <p><?= htmlspecialchars($course["description"]) ?></p>
                <a href="<?= htmlspecialchars($course["link"]) ?>" class="card-link">Start learning</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="gallery-section" id="beginner">
        <h2>Beginner courses</h2>
        <div class="gallery">
          <?php foreach ($beginnerCourses as $index => $course): ?>
            <article class="card">
              <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
              <div class="card-body">
                <p class="card-meta"><span><?= str_pad($index + 1, 2, "0", STR_PAD_LEFT) ?></span><?= htmlspecialchars($course["category"]["Level"]) ?></p>
                <h3><?= htmlspecialchars($course["title"]) ?></h3>
                <p><?= htmlspecialchars($course["description"]) ?></p>
                <a href="<?= htmlspecialchars($course["link"]) ?>" class="card-link">Start learning</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="links-section" id="glance">
        <h2>Course at a glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= htmlspecialchars($summary) ?></li>
          <?php endforeach; ?>
        </ul>
        <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
      </section>

      <section class="media-section" id="media">
        <h2>Multimedia lessons</h2>
        <div class="media">
          <article>
            <h3>Intro video</h3>
            <video controls>
              <source src="video/video.mp4" type="video/mp4">
              <track kind="captions" src="media/intro.vtt" srclang="en" label="English" default>
              Your browser does not support the video element.
            </video>
          </article>
          <article>
            <h3>Study podcast</h3>
            <audio controls>
              <source src="audio/audio.mp3" type="audio/mpeg">
              Your browser does not support the audio element.
            </audio>
            <p>Quick study tips you can listen to anywhere.</p>
          </article>
        </div>
      </section>

      <section class="links-section" id="resources">
        <h2>Study resources</h2>
        <ul>
          <li><a href="https://developer.mozilla.org/">MDN Web Docs</a></li>
          <li><a href="https://www.w3schools.com/">W3Schools</a></li>
          <li><a href="https://flexboxfroggy.com">Flexbox Froggy</a></li>
          <li><a href="https://cssgridgarden.com">CSS Grid Garden</a></li>
        </ul>
      </section>

    </div>

    <aside id="about">
      <h2>About</h2>
      <figure>
        <img src="images/images.jfif" alt="Abstract Paathshala logo mark">
        <figcaption>Paathshala, Kathmandu.</figcaption>
      </figure>
      <p>Paathshala is a free place for students to find clear learning material.</p>

      <h3>Announcements</h3>
      <ul>
        <li>New Admission are now open</li>
        <li>New semester unlocks with brand new syllabus</li>
        <li>Library open late during exams</li>
      </ul>
    </aside>
  </main>

  <footer id="contact">
    <p>Paathshala</p>
    <p class="footer-mail"><a href="mailto:hello@paathshala.example">hello@paathshala.example</a></p>
    <small>Built for 5CS045 Full Stack Web Development, Week 1.</small>
  </footer>

</body>
</html>