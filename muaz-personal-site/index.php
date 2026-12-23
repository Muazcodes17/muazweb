<?php
// Personal details are kept here so they are easy to update.
$site = [
  'name' => 'Muaz Oyebisi',
  'email' => 'hello@muazoyebisi.com', // Replace with your preferred email.
  'location' => 'Lagos, Nigeria',
  'availability' => 'Open to select opportunities',
  'cv_url' => '#', // Replace with your CV URL.
  'linkedin' => 'https://www.linkedin.com/', // Replace with your profile URL.
  'instagram' => 'https://www.instagram.com/muazthedesigner/',
  'behance' => 'https://www.behance.net/muazoyebisi',
  'x' => 'https://x.com/', // Replace with your profile URL.
];
$status = isset($_GET['status']) ? $_GET['status'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#f4f3ee">
  <meta name="description" content="Muaz Oyebisi — creative professional working across visual design, digital experiences and frontend development.">
  <meta property="og:title" content="Muaz Oyebisi — Design, technology & ideas">
  <meta property="og:description" content="I bring ideas to life through design, technology and creative problem-solving.">
  <title>Muaz Oyebisi — Design, technology & ideas</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body id="top">
  <div class="site-shell">
    <header class="topbar">
      <a class="wordmark" href="#top" aria-label="Muaz Oyebisi home">MO<span>.</span></a>
      <div class="topbar-meta"><span class="availability-dot"></span><?= htmlspecialchars($site['availability']) ?></div>
      <a class="topbar-email" href="mailto:<?= htmlspecialchars($site['email']) ?>"><?= htmlspecialchars($site['email']) ?> <span>↗</span></a>
      <button class="menu-toggle" aria-label="Open navigation" aria-expanded="false"><span></span><span></span></button>
    </header>

    <nav class="navigation" aria-label="Main navigation">
      <div class="nav-location"><span class="eyebrow">BASED IN</span><span><?= htmlspecialchars($site['location']) ?></span></div>
      <div class="nav-links">
        <a href="#about">About</a>
        <a href="#expertise">Expertise</a>
        <a href="#experience">Experience</a>
        <a href="#contact">Contact <span>↗</span></a>
      </div>
      <a class="resume-link" href="<?= htmlspecialchars($site['cv_url']) ?>" target="_blank" rel="noopener">Resume <span>↗</span></a>
    </nav>

    <main>
      <section class="hero section-pad" aria-labelledby="hero-title">
        <div class="hero-kicker"><span class="eyebrow">CREATIVE PRACTICE / 001</span><span class="hero-index">INDEPENDENT CREATIVE & DIGITAL PROFESSIONAL</span></div>
        <h1 id="hero-title" class="hero-name"><span>MUAZ</span><span>OYEBISI<span class="hero-period">.</span></span></h1>
        <div class="hero-bottom">
          <p class="hero-statement">I bring ideas to life through <em>design, technology</em> and creative problem-solving.</p>
          <div class="hero-aside"><p>Working across visual communication and digital experiences to make ideas clearer, more useful and more human.</p><a class="text-link" href="#about">A little about me <span>↓</span></a></div>
        </div>
        <div class="hero-rule"><span>SCROLL TO EXPLORE</span><span class="scroll-line"></span><span>01 — 05</span></div>
      </section>

      <section class="intro section-pad" id="about">
        <div class="section-label"><span class="eyebrow">01 / INTRODUCTION</span><span class="label-line"></span></div>
        <div class="intro-grid">
          <h2 class="section-heading">Curious by nature.<br><span>Creative by practice.</span></h2>
          <div class="intro-copy">
            <p class="lead">I'm Muaz, a creative professional interested in the space where design, technology and business meet.</p>
            <p>My journey began in graphic design, where I learned to think about visual communication, composition and how ideas are presented. That curiosity has since grown into brand identity, digital experiences and frontend development.</p>
            <p>I enjoy looking at a challenge from different angles: understanding what needs to be communicated, shaping how it should feel, and exploring how it can work in the real world.</p>
            <a class="text-link" href="#expertise">Explore what I do <span>↓</span></a>
          </div>
        </div>
      </section>

      <section class="expertise section-pad" id="expertise">
        <div class="section-label"><span class="eyebrow">02 / CAPABILITIES</span><span class="label-line"></span></div>
        <div class="expertise-heading"><h2 class="section-heading">What I <span>bring</span><br>to the table.</h2><p>Different disciplines. One intention: turning ideas into thoughtful, useful experiences.</p></div>
        <div class="capability-list">
          <article class="capability"><div class="cap-number">01</div><div class="cap-main"><h3>Visual communication<br>& brand design</h3><p>Building visual identities and communication materials that help ideas become recognisable, clear and memorable.</p></div><div class="cap-tags">Brand identity / Logo design / Graphic design / Visual storytelling / Creative direction</div><div class="cap-arrow">↗</div></article>
          <article class="capability"><div class="cap-number">02</div><div class="cap-main"><h3>Digital<br>experiences</h3><p>Thinking through how people interact with websites and digital products, with clarity and usability at the centre.</p></div><div class="cap-tags">UI design / UX thinking / Website design / Landing pages / Prototyping</div><div class="cap-arrow">↗</div></article>
          <article class="capability"><div class="cap-number">03</div><div class="cap-main"><h3>Frontend<br>development</h3><p>Bringing visual ideas into responsive web interfaces, with a growing focus on clean implementation and functionality.</p></div><div class="cap-tags">HTML / CSS / JavaScript / Responsive interfaces</div><div class="cap-arrow">↗</div></article>
          <article class="capability"><div class="cap-number">04</div><div class="cap-main"><h3>Emerging tech<br>& Web3</h3><p>Exploring new technologies and the creative opportunities they can unlock for products, businesses and communities.</p></div><div class="cap-tags">Web3 design / Digital products / Technology exploration</div><div class="cap-arrow">↗</div></article>
        </div>
      </section>

      <section class="experience section-pad" id="experience">
        <div class="section-label"><span class="eyebrow">03 / EXPERIENCE</span><span class="label-line"></span></div>
        <div class="experience-grid"><h2 class="section-heading">Learning through<br><span>the work.</span></h2><div class="experience-content"><p class="lead">A growing practice shaped by hands-on design, collaboration and curiosity.</p>
          <div class="timeline">
            <article class="timeline-item"><div class="timeline-date">JUL 2026 — NOW</div><div><h3>Techsibiti</h3><p>Graphic Designer</p></div><span class="timeline-mark">↗</span></article>
            <article class="timeline-item"><div class="timeline-date">DESIGN LEAD</div><div><h3>TeenovateX</h3><p>Design Lead</p></div><span class="timeline-mark">↗</span></article>
            <article class="timeline-item"><div class="timeline-date">SENIOR DESIGNER</div><div><h3>SETLD</h3><p>Senior Designer</p></div><span class="timeline-mark">↗</span></article>
            <article class="timeline-item"><div class="timeline-date">2020 — ONGOING</div><div><h3>Independent practice</h3><p>Graphic design & visual communication</p></div><span class="timeline-mark">↗</span></article>
          </div>
        </div></div>
      </section>

      <section class="principles section-pad">
        <div class="section-label"><span class="eyebrow">04 / PERSPECTIVE</span><span class="label-line"></span></div>
        <div class="principles-inner"><span class="eyebrow">A NOTE ON HOW I WORK</span><h2>Good work starts with <em>understanding</em> the problem.</h2><p>I don't believe in creating things simply because they look good. Design and technology should serve a purpose. I value clarity over unnecessary complexity, thoughtful execution over decoration, and solutions that make sense beyond the screen.</p></div>
      </section>

      <section class="contact section-pad" id="contact">
        <div class="section-label"><span class="eyebrow">05 / GET IN TOUCH</span><span class="label-line"></span></div>
        <div class="contact-heading"><span class="eyebrow">HAVE AN IDEA, A CHALLENGE OR AN OPPORTUNITY?</span><h2>Let's make<br>something <em>matter.</em><span class="hero-period">*</span></h2></div>
        <div class="contact-bottom"><div class="contact-copy"><p>I'm interested in connecting with people building meaningful things and teams looking for thoughtful creative or digital support.</p><a class="contact-email" href="mailto:<?= htmlspecialchars($site['email']) ?>"><?= htmlspecialchars($site['email']) ?> <span>↗</span></a></div>
          <form class="contact-form" action="contact.php" method="POST">
            <?php if ($status === 'success'): ?><p class="form-message success">Thanks for reaching out. Your email app or server should have handled your message.</p><?php elseif ($status === 'error'): ?><p class="form-message error">Your message could not be sent. Please email me directly.</p><?php endif; ?>
            <label>Your name<input type="text" name="name" placeholder="Name" required maxlength="100"></label>
            <label>Your email<input type="email" name="email" placeholder="you@example.com" required maxlength="150"></label>
            <label>What would you like to discuss?<select name="topic" required><option value="" disabled selected>Choose a topic</option><option>Design / Branding</option><option>Website / Digital experience</option><option>Frontend development</option><option>Collaboration</option><option>Something else</option></select></label>
            <label>Your message<textarea name="message" rows="3" placeholder="Tell me a little about it..." required maxlength="3000"></textarea></label>
            <button class="submit-button" type="submit">Send an enquiry <span>↗</span></button>
          </form>
        </div>
      </section>
    </main>

    <footer class="footer section-pad"><div class="footer-top"><a class="footer-name" href="#top">MUAZ OYEBISI<span>.</span></a><a class="back-top" href="#top">Back to top ↑</a></div><div class="footer-bottom"><span>© <?= date('Y') ?> MUAZ OYEBISI</span><span>DESIGNING WITH INTENTION. BUILDING WITH CURIOSITY.</span><div class="social-links"><a href="<?= htmlspecialchars($site['linkedin']) ?>" target="_blank" rel="noopener">LinkedIn ↗</a><a href="<?= htmlspecialchars($site['instagram']) ?>" target="_blank" rel="noopener">Instagram ↗</a><a href="<?= htmlspecialchars($site['behance']) ?>" target="_blank" rel="noopener">Behance ↗</a><a href="<?= htmlspecialchars($site['x']) ?>" target="_blank" rel="noopener">X ↗</a></div></div></footer>
  </div>
  <script src="assets/js/main.js"></script>
</body>
</html>
