<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Contact Fikadu Abera Ejeta for professional, academic, research and technology-related communication.">
    <title>Contact Me | FAE GLOBAL</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/contact.css">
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
        <a href="projects.php">Projects</a>
        <a href="expertise.php">Expertise</a>
        <a href="cv.php">CV</a>
        <a href="contact.php" class="active">Contact</a>
    </nav>
    </div>
</header>

<main>
    <section class="contact-hero">
        <div class="contact-container">
            <span class="contact-label">LET'S CONNECT</span>
            <h1>Get in <span>Touch</span></h1>
            <p>
                I welcome professional, academic, research and technology-related
                communication. Feel free to reach out to discuss ideas,
                opportunities and collaborations.
            </p>
        </div>
    </section>

    <section class="contact-section">
        <div class="contact-container contact-layout">

            <div class="contact-information">
                <span class="contact-label">CONTACT INFORMATION</span>
                <h2>Let's Start a Conversation</h2>
                <p>
                    Whether you are interested in research collaboration,
                    education, biostatistics, technology or professional
                    opportunities, I would be pleased to hear from you.
                </p>

                <div class="contact-detail">
                    <div class="contact-icon">&#9993;</div>
                    <div>
                        <h3>Email Address</h3>
                        <a href="mailto:abesu1fikad729@gmail.com">
                            abesu1fikad729@gmail.com
                        </a>
                    </div>
                </div>

                <div class="contact-detail">
                    <div class="contact-icon">&#9873;</div>
                    <div>
                        <h3>Location</h3>
                        <p>Gilgel Beles, Ethiopia</p>
                    </div>
                </div>

                <div class="contact-detail">
                    <div class="contact-icon">&#9678;</div>
                    <div>
                        <h3>Professional Interests</h3>
                        <p>
                            Research, Biostatistics, Education,
                            Global Health and Technology.
                        </p>
                    </div>
                </div>

                <div class="contact-note">
                    <h3>Professional Communication</h3>
                    <p>
                        For inquiries, collaboration proposals and
                        professional discussions, email is the preferred
                        contact channel.
                    </p>
                </div>
                <div class="social-connect">
                    <h3>Connect With Me</h3>
                    <p>Follow my work, explore my projects and stay connected.</p>
                    <?php
                    $socialLinksClass = 'social-links social-links-featured';
                    include __DIR__ . '/includes/social-links.php';
                    unset($socialLinksClass);
                    ?>
                </div>
            </div>

            <div class="contact-form-wrapper">
                <h2>Send a Message</h2>
                <p class="contact-form-intro">
                    Complete the fields below to prepare an email message.
                </p>

                <form id="contactForm">
                    <div class="contact-field">
                        <label for="name">Your Name</label>
                        <input type="text" id="name" name="name"
                               placeholder="Enter your full name"
                               maxlength="100" required>
                    </div>

                    <div class="contact-field">
                        <label for="email">Your Email Address</label>
                        <input type="email" id="email" name="email"
                               placeholder="Enter your email address"
                               maxlength="150" required>
                    </div>

                    <div class="contact-field">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject"
                               placeholder="What would you like to discuss?"
                               maxlength="150" required>
                    </div>

                    <div class="contact-field">
                        <label for="message">Your Message</label>
                        <textarea id="message" name="message"
                                  rows="6"
                                  placeholder="Write your message here..."
                                  maxlength="5000" required></textarea>
                    </div>

                    <button type="submit" class="contact-submit">
                        Prepare Email
                    </button>

                    <p id="formStatus" class="contact-status"
                       role="status" aria-live="polite"></p>
                </form>
            </div>

        </div>
    </section>
    <section class="facebook-feed-section" aria-labelledby="facebook-feed-title">
        <div class="contact-container">
            <div class="facebook-feed-heading">
                <span class="contact-label">STAY CONNECTED</span>
                <h2 id="facebook-feed-title">Latest Updates on Facebook</h2>
                <p>Follow my Facebook Page to see my latest updates, activities and posts.</p>
            </div>

            <div class="facebook-feed-card">
                <iframe
                    title="Latest posts from Fikadu Abera on Facebook"
                    src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Fbesuabe123&amp;tabs=timeline&amp;width=500&amp;height=700&amp;small_header=false&amp;adapt_container_width=true&amp;hide_cover=false&amp;show_facepile=true"
                    width="500"
                    height="700"
                    style="border:none;overflow:hidden"
                    scrolling="no"
                    frameborder="0"
                    loading="lazy"
                    allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share">
                </iframe>
            </div>

            <p class="facebook-feed-fallback">
                Can't see the Facebook posts?
                <a href="https://www.facebook.com/besuabe123"
                   target="_blank" rel="noopener noreferrer">
                    Visit my Facebook Page directly.
                </a>
            </p>
        </div>
    </section>
</main>

<footer class="contact-footer">
    <div class="contact-container">
        <p>&copy; <?php echo date("Y"); ?> FAE GLOBAL | Fikadu Abera Ejeta</p>
        <p>Connecting Knowledge, Data and Innovation for Global Impact.</p>
    </div>
<?php include __DIR__ . '/includes/social-links.php'; ?>
</footer>

<script>
document.getElementById("contactForm").addEventListener("submit", function(event) {
    event.preventDefault();

    const name = document.getElementById("name").value.trim();
    const email = document.getElementById("email").value.trim();
    const subject = document.getElementById("subject").value.trim();
    const message = document.getElementById("message").value.trim();
    const status = document.getElementById("formStatus");

    if (!name || !email || !subject || !message) {
        status.textContent = "Please complete all fields.";
        return;
    }

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        status.textContent = "Please enter a valid email address.";
        return;
    }

    const body = "Name: " + name +
        "\nEmail: " + email +
        "\n\nMessage:\n" + message;

    const mailto = "mailto:abesu1fikad729@gmail.com" +
        "?subject=" + encodeURIComponent(subject) +
        "&body=" + encodeURIComponent(body);

    status.textContent = "Your email application should open with your message prepared. If it does not, please email abesu1fikad729@gmail.com directly.";
    window.location.href = mailto;
});
</script>

<script src="assets/js/main.js"></script>
</body>
</html>





