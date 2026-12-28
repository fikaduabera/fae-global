<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Explore the technology, education, and research projects of Fikadu Abera Ejeta.">
    <meta name="theme-color" content="#081a33">
    <title>Projects & Portfolio | FAE GLOBAL</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/about.css">
    <link rel="stylesheet" href="assets/css/projects.css">
</head>
<body>

<header class="about-header">
    <div class="about-container about-nav">
        <a href="index.php" class="about-logo">FAE <span>GLOBAL</span></a>
        <button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation" aria-expanded="false">
    &#9776;
</button>
<nav class="navigation" id="navigation">
        <a href="index.php#home">Home</a>
        <a href="about.php">About Me</a>
        <a href="education.php">Education</a>
        <a href="projects.php" class="active">Projects</a>
        <a href="expertise.php">Expertise</a>
        <a href="cv.php">CV</a>
        <a href="contact.php">Contact</a>
    </nav>
    </div>
</header>

<main>
    <section class="projects-hero">
        <div class="about-container">
            <p class="about-label">MY WORK AND INITIATIVES</p>
            <h1>Projects & <span>Portfolio</span></h1>
            <p>
                Exploring practical solutions through technology,
                education, scientific research, and innovation.
            </p>
        </div>
    </section>

    <section class="projects-content">
        <div class="about-container">

            <div class="projects-intro">
                <p class="about-label">FROM IDEAS TO PRACTICAL SOLUTIONS</p>
                <h2>Creating Meaningful Impact</h2>
                <p>
                    My projects reflect my interest in applying knowledge to
                    practical challenges. They bring together digital technology,
                    educational development, research, and evidence-based thinking.
                </p>
            </div>

            <div class="portfolio-grid">

                <article class="portfolio-card">
                    <div class="portfolio-number">01</div>
                    <div class="portfolio-category">EDUCATION TECHNOLOGY</div>
                    <h3>GBCTE College Management System</h3>
                    <p class="portfolio-subtitle">
                        A digital platform for educational administration.
                    </p>
                    <p>
                        A college management system project designed to support
                        digital academic and administrative activities at Gilgel
                        Beles College of Teacher Education.
                    </p>
                    <h4>Key capabilities</h4>
                    <ul>
                        <li>Student and user account management</li>
                        <li>Administrator, teacher, student, and parent roles</li>
                        <li>Student enrollment and section management</li>
                        <li>Teacher marks entry and academic gradebook</li>
                        <li>Academic information and news management</li>
                    </ul>
                    <div class="portfolio-tags">
                        <span>PHP / Python</span>
                        <span>Database Systems</span>
                        <span>Education</span>
                    </div>
                    <p class="portfolio-note">
                        Project developed for college administration and
                        academic management.
                    </p>
                </article>

                <article class="portfolio-card">
                    <div class="portfolio-number">02</div>
                    <div class="portfolio-category">E-COMMERCE AND BUSINESS TECHNOLOGY</div>
                    <h3>Gize Electronics Platform</h3>
                    <p class="portfolio-subtitle">
                        An integrated electronics sales and management platform.
                    </p>
                    <p>
                        A digital business platform developed to support
                        electronics product presentation, customer services,
                        sales operations, and internal business management.
                    </p>
                    <h4>Key capabilities</h4>
                    <ul>
                        <li>Product catalogue and product information</li>
                        <li>Inventory and stock movement management</li>
                        <li>Customer profiles and order management</li>
                        <li>Checkout and order status management</li>
                        <li>Payment recording and outstanding balances</li>
                        <li>Administrative access and permissions</li>
                    </ul>
                    <div class="portfolio-tags">
                        <span>E-commerce</span>
                        <span>Python</span>
                        <span>SQLite</span>
                        <span>Business Systems</span>
                    </div>
                    <p class="portfolio-note">
                        Developed to support digital commerce and business
                        management operations.
                    </p>
                </article>

                <article class="portfolio-card research-card">
                    <div class="portfolio-number">03</div>
                    <div class="portfolio-category">SCIENTIFIC RESEARCH AND EDUCATION</div>
                    <h3>Environmental Science Education Through Mother-Tongue Instruction</h3>
                    <p class="portfolio-subtitle">
                        Action research involving Borna mother-tongue instruction.
                    </p>
                    <p>
                        An educational action research project examining how
                        teaching Environmental Science in the Borna mother tongue
                        can support Grade 6 students' learning at Dobi Primary School.
                    </p>
                    <h4>Research focus</h4>
                    <ul>
                        <li>Environmental Science teaching and learning</li>
                        <li>Mother-tongue-based classroom instruction</li>
                        <li>Student learning assessment</li>
                        <li>Pre-intervention and post-intervention comparison</li>
                        <li>Use of quantitative evidence in educational research</li>
                    </ul>
                    <div class="portfolio-tags">
                        <span>Action Research</span>
                        <span>Education</span>
                        <span>Data Analysis</span>
                    </div>
                    <p class="portfolio-note">
                        Research conducted in an educational context at
                        Dobi Primary School.
                    </p>
                </article>

            </div>

            <section class="portfolio-future">
                <p class="about-label">FUTURE DIRECTIONS</p>
                <h2>Expanding Through Research and Innovation</h2>
                <p>
                    I aim to continue developing projects at the intersection
                    of biostatistics, epidemiology, public health, education,
                    and digital technology. My long-term objective is to
                    contribute to practical solutions supported by reliable
                    data and scientific evidence.
                </p>
                <a href="education.php" class="portfolio-button">
                    Explore My Academic Background
                </a>
            </section>

        </div>
    </section>
</main>

<footer class="projects-footer">
    <p>&copy; <?php echo date('Y'); ?> FAE GLOBAL | Fikadu Abera Ejeta</p>
    <p>Connecting Knowledge, Data and Innovation for Global Impact.</p>
<?php include __DIR__ . '/includes/social-links.php'; ?>
</footer>

<script src="assets/js/main.js"></script>
</body>
</html>



