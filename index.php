
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyHub - Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- HEADER -->
    <header class="header">

        <div class="logo">
            <h1>📚 StudyHub</h1>
        </div>

        <nav>
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#resources">Resources</a>
            <a href="#media">Media</a>
            <a href="#about">About</a>
        </nav>

    </header>

    <!-- MAIN CONTENT -->
    <main class="container">

        <div class="content">

            <!-- HOME SECTION -->
            <section class="hero" id="home">

                <div class="hero-text">
                    <h4>WELCOME TO STUDYHUB</h4>

                    <h2>Learn Better.<br>Achieve More.</h2>

                    <p>
                        Discover educational resources, online courses,
                        tutorials and study materials to improve your
                        knowledge and skills.
                    </p>

                    <a href="#courses" class="button">
                        Explore Courses
                    </a>
                </div>

                <figure>
                    <img
                    src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=800"
                    alt="Student studying and writing notes">

                    <figcaption>
                        Your journey to knowledge starts here.
                    </figcaption>
                </figure>

            </section>

            <!-- COURSES SECTION -->
            <section id="courses" class="section">

                <h2>Popular Courses</h2>

                <div class="course-grid">

                    <article class="course-card">

                        <img
                        src="https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=600"
                        alt="Programming code on computer">

                        <div class="card-body">
                            <h3>Web Development</h3>

                            <p>
                                Learn HTML, CSS and website development
                                from the beginning.
                            </p>

                            <a href="https://www.w3schools.com/html/">
                                Learn More →
                            </a>
                        </div>

                    </article>

                    <article class="course-card">

                        <img
                        src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600"
                        alt="Data analysis charts">

                        <div class="card-body">
                            <h3>Data Analytics</h3>

                            <p>
                                Understand data analysis, databases
                                and data visualization.
                            </p>

                            <a href="https://www.w3schools.com/sql/">
                                Learn More →
                            </a>
                        </div>

                    </article>

                    <article class="course-card">

                        <img
                        src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=600"
                        alt="Study documents and notebook">

                        <div class="card-body">
                            <h3>Study Skills</h3>

                            <p>
                                Improve your time management,
                                concentration and study habits.
                            </p>

                            <a href="#resources">Learn More →</a>
                        </div>

                    </article>

                </div>

            </section>

            <!-- RESOURCES SECTION -->
            <section id="resources" class="section">

                <h2>Learning Resources</h2>

                <div class="resource-list">

                    <article class="resource">
                        <h3>📘 HTML Beginner Guide</h3>

                        <p>
                            Learn the structure of websites using HTML.
                        </p>

                        <a href="https://developer.mozilla.org/en-US/docs/Web/HTML">
                            Read HTML Guide →
                        </a>
                    </article>

                    <article class="resource">
                        <h3>🎨 CSS Learning Guide</h3>

                        <p>
                            Learn website styling, colors and layouts.
                        </p>

                        <a href="https://developer.mozilla.org/en-US/docs/Web/CSS">
                            Read CSS Guide →
                        </a>
                    </article>

                    <article class="resource">
                        <h3>💻 Programming Fundamentals</h3>

                        <p>
                            Learn programming concepts and logical thinking.
                        </p>

                        <a href="https://www.w3schools.com/">
                            Start Learning →
                        </a>
                    </article>

                </div>

            </section>

            <!-- MULTIMEDIA SECTION -->
            <section id="media" class="section">

                <h2>Video and Audio Lessons</h2>

                <div class="media-grid">

                    <article class="media-card">

                        <h3>Video Learning</h3>

                        <p>Watch an educational video sample.</p>

                        <video controls width="100%">
                            <source
                            src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4"
                            type="video/mp4">

                            Your browser does not support video.
                        </video>

                    </article>

                    <article class="media-card">

                        <h3>Audio Learning</h3>

                        <p>Listen to an audio sample.</p>

                        <audio controls>
                            <source
                            src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3"
                            type="audio/mpeg">

                            Your browser does not support audio.
                        </audio>

                    </article>

                </div>

            </section>

        </div>

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="side-card">

                <h2>📢 Announcements</h2>

                <h3>Week 1 Workshop</h3>

                <p>
                    Create your own Student Learning Resource
                    Platform using HTML and CSS.
                </p>

                <hr>

                <h3>New Resources</h3>

                <p>
                    Explore new programming and web development
                    learning materials.
                </p>

            </div>

            <div class="side-card">

                <h2>📅 Study Planner</h2>

                <ul>
                    <li>Monday - HTML</li>
                    <li>Tuesday - CSS</li>
                    <li>Wednesday - Flexbox</li>
                    <li>Thursday - CSS Grid</li>
                    <li>Friday - Project Review</li>
                </ul>

            </div>

            <div class="side-card tips">

                <h2>💡 Study Tips</h2>

                <p>
                    Study every day, practise regularly and
                    take short breaks to improve your learning.
                </p>

            </div>

        </aside>

    </main>

    <!-- ABOUT SECTION -->
    <section id="about" class="about">

        <h2>About study</h2>

        <p>
            StudyHub is an educational platform designed to help
            students access learning materials, online tutorials
            and useful academic resources in one place.
        </p>

    </section>

    <!-- FOOTER -->
    <footer class="footer">

        <h2>📚 kritika</h2>

        <p>Your learning journey starts here.</p>

        <div class="footer-links">
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#resources">Resources</a>
            <a href="#about">About</a>
        </div>

        <p class="copyright">
            © 2022 kritika. All Rights Reserved.
        </p>

    </footer>

</body>
</html>
