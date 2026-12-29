<?php /** @var string $doc */ ?>

<section class="section">
  <div class="wrap plain">

  <?php if ($doc === 'privacy'): ?>
    <p class="eyebrow">Last updated <?= date('F Y') ?></p>
    <p class="lead">This policy explains what we collect when you use <?= e(setting('site_name')) ?>'s website, and what we do with it.</p>

    <h2>What we collect</h2>
    <p>When you submit an enquiry form we store the name, phone number, email address, event type, event date, city, budget range and message you provide, along with your IP address and the time of submission. When you subscribe to the newsletter we store only your email address.</p>

    <h2>Why we collect it</h2>
    <p>Solely to respond to your enquiry, prepare a proposal and keep a record of our conversation. We do not sell, rent or trade your details to anyone.</p>

    <h2>Who can see it</h2>
    <p>Only our planning staff, and only the people working on your enquiry. If we need to share a detail with a vendor — a venue checking date availability, for example — we ask you first.</p>

    <h2>Cookies</h2>
    <p>This site sets one session cookie, which keeps your form submission secure. We do not use advertising or tracking cookies without your consent.</p>

    <h2>How long we keep it</h2>
    <p>Enquiries are retained for three years so we can refer back to past conversations. You may ask us to delete yours at any time.</p>

    <h2>Your rights</h2>
    <p>Write to <a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a> to see, correct or delete the information we hold about you. We respond within 30 days.</p>

  <?php else: ?>
    <p class="eyebrow">Last updated <?= date('F Y') ?></p>
    <p class="lead">These terms apply to this website. The terms of any event we plan for you are set out separately in a signed service agreement.</p>

    <h2>About this website</h2>
    <p>Content on this site — including service descriptions, indicative prices and portfolio entries — is for information only and is not a binding offer. Prices shown as "from" are indicative and vary with guest count, city, venue and the number of functions.</p>

    <h2>Enquiries</h2>
    <p>Submitting an enquiry creates no obligation on either side. A booking exists only once a written service agreement is signed and the retainer is received.</p>

    <h2>Portfolio and images</h2>
    <p>Photographs and film stills on this site are published with our clients' permission and remain the copyright of their respective photographers. They may not be reproduced without written consent.</p>

    <h2>Intellectual property</h2>
    <p>The design, text, logos and layout of this website belong to <?= e(setting('site_name')) ?>. Design concepts and mood boards prepared for a client remain our property until the engagement is paid in full.</p>

    <h2>Liability</h2>
    <p>We take reasonable care to keep this site accurate and available, but do not warrant that it is error-free or uninterrupted. Our liability for any event we deliver is limited to the terms of the signed service agreement for that event.</p>

    <h2>Governing law</h2>
    <p>These terms are governed by the laws of India, and the courts at Jaipur, Rajasthan have exclusive jurisdiction.</p>

    <h2>Contact</h2>
    <p>Questions about these terms: <a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a>.</p>
  <?php endif; ?>

  </div>
</section>
