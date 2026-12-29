<?php
/**
 * Animated baraat procession — a decorative divider.
 *
 * The strip is one wide SVG repeated across a flex track. The track slides by
 * exactly one copy's width and then snaps back, so the loop shows no seam.
 *
 * Why several copies: the artwork is only about 870px wide at its rendered
 * height, so on a wide monitor a single copy cannot cover the viewport during
 * the slide and a gap would open at one edge. COPIES - 1 copies must span the
 * widest screen we care about; five covers ~3500px.
 *
 * The figures face right, so the track travels right as well — otherwise they
 * would appear to moonwalk. Motion inside the SVG (legs, arms, drum hands,
 * umbrellas) lives in the SVG file itself.
 */
const BARAAT_COPIES = 5;
?>
<div class="baraat" role="img"
     aria-label="A wedding baraat procession walking past: the groom on a mare, dhol drummers, shehnai players, dancers, ceremonial umbrellas and a camel">
  <div class="baraat-track" style="--copies:<?= BARAAT_COPIES ?>">
    <?php for ($i = 0; $i < BARAAT_COPIES; $i++): ?>
      <img src="<?= e(asset('img/art/baraat.svg')) ?>" alt="" aria-hidden="true">
    <?php endfor; ?>
  </div>
</div>
