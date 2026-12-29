<section class="section">
  <div class="wrap contact-grid">

    <div class="reveal">
      <p class="eyebrow">Get in Touch</p>
      <h2>Let's Talk About Your Celebration</h2>
      <p class="lead">Call, WhatsApp or fill the form. You will speak to a planner, not a call centre.</p>

      <div class="contact-cards" style="margin-top:30px">
        <div class="contact-card">
          <span class="ico">&#9906;</span>
          <div><h3>Studio Address</h3><p><?= e(setting('address')) ?></p></div>
        </div>
        <div class="contact-card">
          <span class="ico">&#9742;</span>
          <div>
            <h3>Phone</h3>
            <p><a href="<?= e(phoneLink()) ?>"><?= e(setting('phone')) ?></a>
            <?php if (setting('phone_alt')): ?><br><?= e(setting('phone_alt')) ?><?php endif; ?></p>
          </div>
        </div>
        <div class="contact-card">
          <span class="ico">&#9993;</span>
          <div><h3>Email</h3><p><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></p></div>
        </div>
        <div class="contact-card">
          <span class="ico">&#128172;</span>
          <div>
            <h3>WhatsApp</h3>
            <p><a href="<?= e(whatsappLink('Hi! I would like to discuss my event.')) ?>" target="_blank" rel="noopener">Start a chat</a> — usually answered within the hour.</p>
          </div>
        </div>
        <div class="contact-card">
          <span class="ico">&#128336;</span>
          <div><h3>Office Hours</h3><p>Monday to Saturday, 10:00 — 19:00 IST<br>Sunday by appointment</p></div>
        </div>
      </div>
    </div>

    <div class="reveal">
      <?php
      $formTitle = 'Request a Proposal';
      $formNote  = 'The more you tell us, the more useful our first reply will be.';
      $backRoute = 'contact';
      require VIEW_DIR . '/partials/enquiry-form.php';
      ?>
    </div>

  </div>
</section>

<?php if (setting('map_embed')): ?>
<section aria-label="Map">
  <iframe class="map" src="<?= e(setting('map_embed')) ?>" loading="lazy" title="Our location on a map" referrerpolicy="no-referrer-when-downgrade"></iframe>
</section>
<?php endif; ?>
