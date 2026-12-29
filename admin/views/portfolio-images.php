<?php /** @var array $item, $images */ ?>

<div class="panel">
  <div class="panel-head">
    <h2>Photos — <?= e($item['title']) ?></h2>
    <div class="right">
      <a class="btn btn-light btn-sm" href="<?= url('admin/portfolios/edit/' . (int) $item['id']) ?>">Edit project details</a>
      <a class="btn btn-light btn-sm" href="<?= url('admin/portfolios') ?>">← All projects</a>
    </div>
  </div>

  <div class="panel-body">
    <form method="post" action="<?= url('admin/portfolios/images/' . (int) $item['id']) ?>" enctype="multipart/form-data">
      <?= csrfField() ?>
      <div class="fld">
        <label for="imgs">Add photos</label>
        <input id="imgs" type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp,image/gif" required>
        <span class="help">Select several files at once. JPG, PNG, WEBP or GIF, up to <?= (int) (MAX_UPLOAD_BYTES / 1048576) ?> MB each.</span>
      </div>
      <button class="btn btn-primary" type="submit" style="margin-top:12px">Upload</button>
    </form>
  </div>
</div>

<div class="panel">
  <div class="panel-head"><h2><?= count($images) ?> photo(s) in this project</h2></div>
  <div class="panel-body">
    <?php if (!$images): ?>
      <div class="empty"><p>No photos yet. Upload the first ones above.</p></div>
    <?php else: ?>
      <div class="photos">
        <?php foreach ($images as $im): ?>
          <div class="photo">
            <img src="<?= img($im['image']) ?>" alt="">
            <form method="post" action="<?= url('admin/portfolios/images/delete/' . (int) $im['id']) ?>"
                  data-confirm="Remove this photo?">
              <?= csrfField() ?>
              <button type="submit" aria-label="Remove photo">&times;</button>
            </form>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>
