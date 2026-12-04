<?php
  require_once 'functions.php';

  $featuredCourses = [
    [
      "title" => "HTML & CSS",
      "description" => "Build and style web pages from scratch.",
      "image" => "def2.jpg",
      "alt" => "Laptop showing HTML and CSS code",
      "category" => ["Level" => "Beginner", "Length" => 6]
    ],
    [
      "title" => "Java",
      "description" => "Learn object-oriented programming.",
      "image" => "def2.jpg",
      "alt" => "Java programming code on a screen",
      "category" => ["Level" => "Intermediate", "Length" => 8]
    ],
    [
      "title" => "Python",
      "description" => "Write easy Python scripts and solve real-life problems.",
      "image" => "def2.jpg",
      "alt" => "Python script running in a terminal",
      "category" => ["Level" => "Beginner", "Length" => 5]
    ],
    [
      "title" => "JavaScript",
      "description" => "Make your web pages interactive.",
      "image" => "def2.jpg",
      "alt" => "JavaScript code in an editor",
      "category" => ["Level" => "Intermediate", "Length" => 1]
    ]
  ];

  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Learn Coding Online</title>
  <link rel="stylesheet" href="index.css">
</head>
<body>

  <header class="site-header">
    <h2 class="brand">Learn Coding Online</h2>
    <nav>
      <a href="#courses">Courses</a>
      <a href="#media">Lessons</a>
      <a href="#resources">Resources</a>
      <a href="#about">About</a>
      <a href="login.html" class="btn">Login</a>
    </nav>
  </header>

  <section class="hero">
    <h1>Online Courses</h1>
    <p>Simple lessons to build your programming strengths over time.</p>
    <a href="#courses" class="btn">Start Learning</a>
  </section>

  <div class="layout">
    <main>
      <section id="courses" class="section">
        <h2>Courses</h2>
        <div class="cards">
          <?php foreach ($featuredCourses as $course): ?>
            <article class="card">
              <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
              <div class="card-content">
                <h3><?= htmlspecialchars($course["title"]) ?></h3>
                <p><?= htmlspecialchars($course["description"]) ?></p>
                <a href="#"><?= htmlspecialchars($course["category"]["Level"]) ?> – View Course</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="beginner" class="section light">
        <h2>Beginner Courses</h2>
        <div class="cards">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="card">
              <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
              <div class="card-content">
                <h3><?= htmlspecialchars($course["title"]) ?></h3>
                <p><?= htmlspecialchars($course["description"]) ?></p>
                <a href="#">View Course</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="glance" class="section">
        <h2>Course at a glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= htmlspecialchars($summary) ?></li>
          <?php endforeach; ?>
        </ul>
        <p>Total study time: <?= $totalWeeks ?> weeks</p>
      </section>

      <section id="media" class="section light">
        <h2>Free Sample Lessons</h2>
        <div class="media-box">
          <figure class="media-item">
            <video controls>
              <source src="waterfall.mp4" type="video/mp4">
              Your browser does not support the video tag.
            </video>
            <figcaption>Video Tutorial: Intro to Coding</figcaption>
          </figure>
          <figure class="media-item">
            <audio controls>
              <source src="tune.mp3" type="audio/mpeg">
              Your browser does not support the audio tag.
            </audio>
            <figcaption>Audio Lesson: Study Tips</figcaption>
          </figure>
        </div>
      </section>

      <section id="resources" class="section">
        <h2>Study Resources</h2>
        <ul>
          <li><a href="https://developer.mozilla.org" target="_blank" rel="noopener">MDN Web Docs</a> – the HTML and CSS reference</li>
          <li><a href="https://www.w3schools.com" target="_blank" rel="noopener">W3Schools</a> – quick tutorials and examples</li>
        </ul>
      </section>

      <section id="about" class="section light">
        <h2>About Us</h2>
        <p>We offer beginner-friendly lessons and practice exercises.</p>
      </section>
    </main>

    <aside class="sidebar">
      <h3>Announcements</h3>
      <ul>
        <li>New Python module added this week</li>
      </ul>
    </aside>
  </div>

  <footer>
    <p>© 2026 Online Course</p>
  </footer>

</body>
</html>