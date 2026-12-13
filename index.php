
<?php
require_once 'functions.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>StudyHub - Student Learning Platform</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Header -->
    <header>
        <h1>Welcome to StudyHub</h1>
        <p>Student Learning Resource Platform</p>
    </header>

    <!-- Navigation -->
    <nav>
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#resources">Resources</a>
        <a href="#gallery">Gallery</a>
        <a href="#media">Media</a>
        <a href="#about">About Us</a>
    </nav>

    <main>

     
        <?php
        // Course Data
        $featuredCourses = [
            [
                "title" => "Web Development",
                "description" => "Learn HTML and CSS to create websites.",
                "image" => "images/web.webp",
                "alt" => "Student learning web development",
                "category" => [
                    "Level" => "Beginner",
                    "Length" => "6 weeks"
                ]
            ],
            [
                "title" => "Cybersecurity",
                "description" => "Learn how to protect computers and networks.",
                "image" => "images/cyber.webp",
                "alt" => "Cybersecurity on a computer screen",
                "category" => [
                    "Level" => "Intermediate",
                    "Length" => "8 weeks"
                ]
            ],
            [
                "title" => "Programming",
                "description" => "Learn basic programming skills.",
                "image" => "images/programming.webp",
                "alt" => "Programming code on a screen",
                "category" => [
                    "Level" => "Beginner",
                    "Length" => "5 weeks"
                ]
            ]
        ];

        // Function Calls
        $courseSummaries = getCourseSummaries($featuredCourses);
        $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
        $totalWeeks = getTotalWeeks($featuredCourses);
        ?>

        <!-- Courses Section -->
        <section id="courses">
            <h2>Our Courses</h2>

            <?php foreach ($featuredCourses as $course): ?>
                <article>
                    <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                    <h3><?= $course["title"] ?></h3>
                    <p><?= $course["description"] ?></p>
                    <p><?= $course["category"]["Level"] ?></p>
                </article>
            <?php endforeach; ?>
        </section>

        <!-- Course at a Glance -->
        <section>
            <h2>Course at a Glance</h2>

            <ul>
                <?php foreach ($courseSummaries as $summary): ?>
                    <li><?= $summary ?></li>
                <?php endforeach; ?>
            </ul>
        </section>

        <!-- Beginner Courses -->
        <section>
            <h2>Beginner Courses</h2>

            <?php foreach ($beginnerCourses as $course): ?>
                <article>
                    <h3><?= $course["title"] ?></h3>
                    <p><?= $course["description"] ?></p>
                    <p><?= $course["category"]["Level"] ?></p>
                </article>
            <?php endforeach; ?>
        </section>

        <!-- Total Study Time -->
        <section>
            <h2>Total Study Time</h2>
            <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
        </section>

        <!-- Resources Section -->
        <section id="resources">
            <h2>Learning Resources</h2>

            <p>Explore these websites to improve your skills.</p>

            <ul>
                <li>
                    <a href="https://www.w3schools.com/" target="_blank">
                        W3Schools
                    </a>
                    - Learn HTML and CSS.
                </li>

                <li>
                    <a href="https://www.freecodecamp.org/" target="_blank">
                        freeCodeCamp
                    </a>
                    - Practise coding.
                </li>

                <li>
                    <a href="https://www.coursera.org/" target="_blank">
                        Coursera
                    </a>
                    - Explore online courses.
                </li>
            </ul>
        </section>

        <!-- Gallery Section -->
        <section id="gallery">
            <h2>Learning Environment</h2>

            <figure>
                <img
                    src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f"
                    alt="Students studying together">

                <figcaption>Students learning together</figcaption>
            </figure>

            <figure>
                <img
                    src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3"
                    alt="Student learning using a laptop">

                <figcaption>Learning through technology</figcaption>
            </figure>
        </section>

        <!-- Media Section -->
        <section id="media">
            <h2>HTML and CSS Learning Video</h2>

            <p>
                Learn the basics of HTML and CSS with this
                beginner-friendly tutorial.
            </p>

            <iframe
                width="560"
                height="315"
                src="https://www.youtube.com/embed/1L2YiWdaUDM"
                title="HTML and CSS for Absolute Beginners"
                allowfullscreen>
            </iframe>
        </section>

       <!-- Home Section -->
<section id="home">
    <h2>Start Your Learning Journey</h2>

    <p>
        Welcome to StudyHub! This platform provides
        students with useful learning materials,
        educational resources and tutorials.
    </p>

    <a href="#courses">Explore Courses</a>
</section>

<!-- Study Tips -->
<aside>
    <h2>Study Tips</h2>

    <ul>
        <li>Study a little every day.</li>
        <li>Take notes while learning.</li>
        <li>Practise what you learn.</li>
        <li>Take regular breaks.</li>
    </ul>
</aside>

    </main>

    <!-- Footer -->
    <footer>
        <p>© 2026 StudyHub. All Rights Reserved.</p>
        <p>Made for Students, Made for Learning.</p>
    </footer>

</body>
</html>
