<?php
require_once 'functions.php';
$featuredCourses = [
    [
        "title" => "Full Stack Development",
        "description" => "A full-stack developer is a software developer who works on both the frontend and backend of a website or web application. They design and develop the user interface, manage server-side operations, handle databases, and ensure that all parts of an application work together smoothly. They typically work with technologies such as HTML, CSS, JavaScript, React, PHP, Python, Java, MySQL, and Node.js. Their role involves building complete web applications, fixing bugs, managing data, maintaining security, and improving website performance.",
        "category" => ["Level" => "Beginner", "Length" => "6 weeks"],
        "video" => "https://www.w3schools.com/html/mov_bbb.mp4",
        "audio" => "https://syntax.fm/"
    ],
    [
        "title" => "Concepts of AI",
        "description" => "Artificial Intelligence is a branch of computer science that focuses on creating machines and computer systems capable of performing tasks that normally require human intelligence. These tasks include learning, problem-solving, decision-making, understanding language, recognizing images, and analyzing information. AI uses technologies such as machine learning, deep learning, and natural language processing to process data, identify patterns, and improve its performance. It is widely used in applications such as virtual assistants, recommendation systems, chatbots, healthcare, robotics, and self-driving technologies.",
        "category" => ["Level" => "Beginner", "Length" => "5 weeks"],
        "video" => "https://www.w3schools.com/html/mov_bbb.mp4",
        "audio" => "https://www.w3schools.com/html/horse.mp3"
    ],
    [
        "title" => "Cybersecurity",
        "description" => "Cybersecurity is the practice of protecting computers, networks, applications, and digital information from unauthorized access, cyberattacks, damage, and theft. It involves identifying security risks, preventing threats, protecting sensitive data, and ensuring the safety and privacy of digital systems.",
        "category" => ["Level" => "Intermediate", "Length" => "8 weeks"],
        "video" => "https://www.w3schools.com/html/mov_bbb.mp4",
        "audio" => "https://www.w3schools.com/html/horse.mp3"
    ],
    [
        "title" => "Cloud Computing",
        "description" => "Cloud computing is the delivery of computing services such as storage, databases, servers, networking, and software over the internet. It allows users and organizations to access resources without maintaining physical hardware, making data storage, application hosting, and collaboration easier and more flexible.",
        "category" => ["Level" => "Intermediate", "Length" => "6 weeks"],
        "video" => "https://www.w3schools.com/html/mov_bbb.mp4",
        "audio" => "https://www.w3schools.com/html/horse.mp3"
    ],
    [
        "title" => "Data Science",
        "description" => "Data science is a field of computer science that focuses on collecting, processing, analyzing, and interpreting large amounts of data to discover useful patterns and insights. It combines statistics, programming, mathematics, and machine learning to support better decision-making and solve real-world problems.",
        "category" => ["Level" => "Beginner", "Length" => "7 weeks"],
        "video" => "https://www.w3schools.com/html/mov_bbb.mp4",
        "audio" => "https://www.w3schools.com/html/horse.mp3"
    ]
];
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="style.css">
    <title>Technology Learning Hub</title>
</head>
<body>
    <header class="Site-header" id="home">
        <a href="#home" class="logo">
            Trishala<span>-The Study Portal</span>
        </a>
        <nav>
            <ul id="nav-list">
                <?php
                $navItems = ["Home", "Courses", "Favourite", "Contact", "About"];
                foreach ($navItems as $navItem):
                ?>
                    <li><a href="#<?= strtolower($navItem) ?>"><?= $navItem ?></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </header>
    <main id="home">
        <section id="courses">
            <?php foreach ($featuredCourses as $course): ?>
                <article>
                    <h3><?= $course["title"] ?></h3>
                    <p><?= $course["description"] ?></p>
                    <p>Level: <?= $course["category"]["Level"] ?></p>
                    <p>Length: <?= $course["category"]["Length"] ?></p>
                    <h4>Learn Through Video</h4>
                    <video controls width="400">
                        <source src="<?= $course["video"] ?>" type="video/mp4">
                        Your browser does not support video.
                    </video>
                    <h4>Listen to Audio</h4>

                    <a class="resource-link" href="<?= $course["audio"] ?>" target="_blank">
                        Listen to Podcast
                    </a>

                </article>

            <?php endforeach; ?>

        </section>

        <section>
            <h2>Beginner Courses</h2>
            <?php foreach ($beginnerCourses as $course): ?>
                <article>
                    <h3><?= $course["title"] ?></h3>
                    <p><?= $course["description"] ?></p>
                </article>
            <?php endforeach; ?>
        </section>
        <section>
            <h2>Course at a Glance</h2>
            <ul>
                <?php foreach ($courseSummaries as $summary): ?>
                    <li><?= $summary ?></li>
                <?php endforeach; ?>
            </ul>
        </section>
        <section>
            <h2>Total Study Time</h2>
            <?php
            echo "<p>Total study time: " . $totalWeeks . " weeks</p>";
            ?>
        </section>
        <section id="favourite">
            <h2>Favourite Courses</h2>
            <p>Explore your favourite learning materials here.</p>
        </section>
    </main>
    <footer>
        <div class="footer-grid">
            <div id="about">
                <h4>About</h4>
                <p>Technology Learning Hub gives students free access to courses, videos and podcasts.</p>
            </div>
            <div id="contact">
                <h4>Contact</h4>
                <p>Email: trishala123@gmail.com</p>
                <p>Kathmandu, Nepal</p>
            </div>
            <div>
                <h4>Links</h4>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#courses">Courses</a></li>
                    <li><a href="#favourite">Favourite</a></li>
                </ul>
            </div>

        </div>
        <p class="copyright">&copy; 2026 Technology Learning Hub. All rights reserved.</p>
    </footer>
</body>
</html>
