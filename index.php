<?php
    // Load the data and the functions (only once each)
    require_once 'data.php';
    require_once 'functions.php';

    // Use the functions
    $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
    $courseSummaries = getCourseSummaries($featuredCourses);
    $totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnHub - Student Learning Resource Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>LearnHub</h1>
        <p>Your place for study materials and resources</p>
    </header>

    <nav>
        <a href="#courses">Courses</a>
        <a href="#beginner">Beginner</a>
        <a href="#glance">At a glance</a>
        <a href="#resources">Resources</a>
        <a href="#media">Videos and Audio</a>
        <a href="#announcements">Announcements</a>
    </nav>

    <div class="layout">

        <main>

            <section id="courses">
                <h2>Popular Courses</h2>
                <p>Choose a course and start learning today.</p>
                <div class="cards">
                    <?php
                        foreach ($featuredCourses as $course) {
                            echo "<article class='card'>";
                            echo "<img src='" . $course["image"] . "' alt='" . $course["alt"] . "'>";
                            echo "<h3>" . $course["title"] . "</h3>";
                            echo "<p>" . $course["description"] . "</p>";
                            echo "<span class='tag'>" . $course["category"]["Level"] . " - " . $course["category"]["Length"] . "</span>";
                            echo "</article>";
                        }
                    ?>
                </div>
            </section>

            <section id="beginner">
                <h2>Beginner Courses</h2>
                <div class="cards">
                    <?php
                        foreach ($beginnerCourses as $course) {
                            echo "<article class='card'>";
                            echo "<img src='" . $course["image"] . "' alt='" . $course["alt"] . "'>";
                            echo "<h3>" . $course["title"] . "</h3>";
                            echo "<p>" . $course["description"] . "</p>";
                            echo "<span class='tag'>" . $course["category"]["Level"] . " - " . $course["category"]["Length"] . "</span>";
                            echo "</article>";
                        }
                    ?>
                </div>
            </section>

            <section id="glance">
                <h2>Course at a glance</h2>
                <ul>
                    <?php
                        foreach ($courseSummaries as $summary) {
                            echo "<li>" . $summary . "</li>";
                        }
                    ?>
                </ul>
                <?php
                    echo "<p><strong>Total study time: " . formatDuration($totalWeeks) . "</strong></p>";
                ?>
            </section>

            <section id="resources">
                <h2>Study Resources</h2>

                <figure>
                    <img src="https://picsum.photos/id/24/600/300" alt="Open book on a table">
                    <figcaption>Figure 1: Reading and notes are the best way to revise.</figcaption>
                </figure>

                <h3>Useful Links</h3>
                <ul>
                    <li><a href="https://developer.mozilla.org" target="_blank">MDN Web Docs</a></li>
                    <li><a href="https://www.w3schools.com" target="_blank">W3Schools</a></li>
                    <li><a href="https://css-tricks.com" target="_blank">CSS-Tricks</a></li>
                </ul>

                <h3>Study Steps</h3>
                <ol>
                    <li>Read the lecture notes.</li>
                    <li>Practice with examples.</li>
                    <li>Complete the workshop.</li>
                </ol>
            </section>

            <section id="media">
                <h2>Videos and Audio</h2>

                <h3>Sample Video Lesson</h3>
                <video controls width="100%">
                    <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                </video>

                <h3>Sample Audio Lecture</h3>
                <audio controls>
                    <source src="https://www.w3schools.com/html/horse.mp3" type="audio/mpeg">
                    Your browser does not support the audio tag.
                </audio>
            </section>

            <section id="announcements">
                <h2>Announcements</h2>
                <article>
                    <h3>Week 2 Workshop</h3>
                    <p>Submit your workshop on the student server before the deadline.</p>
                </article>
                <article>
                    <h3>Library Hours</h3>
                    <p>The library is open from 8 AM to 6 PM on weekdays.</p>
                </article>
            </section>

        </main>

        <aside>
            <h2>Quick Info</h2>
            <h3>Study Tips</h3>
            <ul>
                <li>Study a little every day</li>
                <li>Take short breaks</li>
                <li>Ask questions</li>
            </ul>
            <h3>Contact</h3>
            <p>Email: help@learnhub.com</p>
        </aside>

    </div>

    <footer>
        <div>
            <h4>LearnHub</h4>
            <p>Learning made simple.</p>
        </div>
        <div>
            <h4>Links</h4>
            <p><a href="#courses">Courses</a></p>
        </div>
        <div>
            <h4>Contact</h4>
            <p>help@learnhub.com</p>
        </div>
    </footer>

</body>

</html>
