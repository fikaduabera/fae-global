<?php
$linkClass = isset($socialLinksClass)
    ? $socialLinksClass
    : 'social-links';
?>

<div class="<?php echo htmlspecialchars($linkClass, ENT_QUOTES, 'UTF-8'); ?>"
     aria-label="Social media profiles">

    <a class="social-link social-facebook"
       href="https://www.facebook.com/besuabe123"
       target="_blank" rel="noopener noreferrer"
       aria-label="Visit Facebook profile">
        <img class="social-icon" src="assets/images/social/facebook.svg" alt="" aria-hidden="true">
        <span>Facebook</span>
    </a>

    <a class="social-link social-telegram"
       href="https://t.me/Shuna_26"
       target="_blank" rel="noopener noreferrer"
       aria-label="Contact on Telegram">
        <img class="social-icon" src="assets/images/social/telegram.svg" alt="" aria-hidden="true">
        <span>Telegram</span>
    </a>

    <a class="social-link social-whatsapp"
       href="https://wa.me/251935576414"
       target="_blank" rel="noopener noreferrer"
       aria-label="Contact on WhatsApp">
        <img class="social-icon" src="assets/images/social/whatsapp.svg" alt="" aria-hidden="true">
        <span>WhatsApp</span>
    </a>

    <a class="social-link social-youtube"
       href="https://www.youtube.com/@Learn4purpose"
       target="_blank" rel="noopener noreferrer"
       aria-label="Visit YouTube channel">
        <img class="social-icon" src="assets/images/social/youtube.svg" alt="" aria-hidden="true">
        <span>YouTube</span>
    </a>

    <a class="social-link social-github"
       href="https://github.com/fikaduabera"
       target="_blank" rel="noopener noreferrer"
       aria-label="Visit GitHub profile">
        <img class="social-icon" src="assets/images/social/github.svg" alt="" aria-hidden="true">
        <span>GitHub</span>
    </a>

</div>
