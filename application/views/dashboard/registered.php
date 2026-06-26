<!-- ═══════════════════════════════
     ── Registered Hero ──
     ═══════════════════════════════ -->
<section class="rhero" id="rhero">
  <div class="rhero__inner">
    <div class="rhero__text">
      <span class="rhero__greeting">Welcome back<?php if (isset($dashboard_user)): ?>, <?= html_escape($dashboard_user->display_name ?: $dashboard_user->username) ?><?php endif; ?></span>
      <h1 class="rhero__title">Continue where you left off</h1>
      <p class="rhero__desc">Your library, your playlists, your favorites — all in one place.</p>
    </div>
    <div class="rhero__actions">
      <a href="<?= base_url('catalog') ?>" class="btn btn--accent">Browse Catalog</a>
      <a href="#" class="btn btn--outline">My Downloads</a>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════
     ── Continue Listening ──
     ═══════════════════════════════ -->
<?php if (!empty($recent_listens)): ?>
<section class="section" id="continue-listening">
  <div class="section__inner">
    <header class="section__head">
      <h2 class="section__title">Continue Listening</h2>
      <a href="#" class="section__more">
        View all
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
      </a>
    </header>
    <div class="section__track">
      <?php foreach ($recent_listens as $song): ?>
      <article class="rec-card">
        <a href="#" class="rec-card__link" data-song-id="<?= $song->id ?>">
          <div class="rec-card__art">
            <?php if ($song->cover_path && cover_available($song->cover_path)): ?>
              <img src="<?= cover_url($song->cover_path) ?>" alt="<?= html_escape($song->title) ?>" class="rec-card__img" loading="lazy" width="160" height="160">
            <?php else: ?>
              <div class="rec-card__placeholder"><span class="rec-card__initial"><?= mb_strtoupper(mb_substr($song->title, 0, 1)) ?></span></div>
            <?php endif; ?>
          </div>
          <div class="rec-card__body">
            <h3 class="rec-card__title"><?= html_escape($song->title) ?></h3>
            <p class="rec-card__artist"><?= html_escape($song->artist) ?></p>
          </div>
        </a>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ═══════════════════════════════
     ── Your Playlists ──
     ═══════════════════════════════ -->
<section class="section" id="playlists">
  <div class="section__inner">
    <header class="section__head">
      <h2 class="section__title">Your Playlists</h2>
      <a href="#" class="section__more">
        Create New
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      </a>
    </header>
    <?php if (!empty($playlists)): ?>
    <div class="section__grid section__grid--playlists">
      <?php foreach ($playlists as $pl): ?>
      <article class="pl-card">
        <a href="#" class="pl-card__link">
          <div class="pl-card__cover">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>
          </div>
          <h3 class="pl-card__title"><?= html_escape($pl->name) ?></h3>
          <p class="pl-card__count"><?= (int) $pl->song_count ?> track<?= $pl->song_count !== 1 ? 's' : '' ?></p>
        </a>
      </article>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="section__empty">
      <p class="section__empty-text">No playlists yet. Create your first one!</p>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- ═══════════════════════════════
     ── Your Favorites ──
     ═══════════════════════════════ -->
<?php if (!empty($favorites)): ?>
<section class="section" id="favorites">
  <div class="section__inner">
    <header class="section__head">
      <h2 class="section__title">Your Favorites</h2>
      <a href="#" class="section__more">
        View all
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
      </a>
    </header>
    <div class="list-rows">
      <?php foreach ($favorites as $fav): ?>
      <article class="row-card">
        <a href="#" class="row-card__link" data-song-id="<?= $fav->id ?>">
          <div class="row-card__art">
            <?php if ($fav->cover_path && cover_available($fav->cover_path)): ?>
              <img src="<?= cover_url($fav->cover_path) ?>" alt="<?= html_escape($fav->title) ?>" class="row-card__img" loading="lazy" width="48" height="48">
            <?php else: ?>
              <div class="row-card__placeholder"><span><?= mb_strtoupper(mb_substr($fav->title, 0, 1)) ?></span></div>
            <?php endif; ?>
          </div>
          <div class="row-card__body">
            <span class="row-card__title"><?= html_escape($fav->title) ?></span>
            <span class="row-card__artist"><?= html_escape($fav->artist) ?></span>
          </div>
          <?php if ($fav->duration_seconds): ?>
          <span class="row-card__duration"><?= gmdate('i:s', $fav->duration_seconds) ?></span>
          <?php endif; ?>
        </a>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ═══════════════════════════════
     ── Trending ──
     ═══════════════════════════════ -->
<?php if (!empty($trending)): ?>
<section class="section" id="trending">
  <div class="section__inner">
    <header class="section__head">
      <h2 class="section__title">Trending Now</h2>
      <span class="section__badge">Popular this week</span>
    </header>
    <div class="section__track">
      <?php foreach ($trending as $song): ?>
      <article class="rec-card">
        <a href="#" class="rec-card__link" data-song-id="<?= $song->id ?>">
          <div class="rec-card__art">
            <?php if ($song->cover_path && cover_available($song->cover_path)): ?>
              <img src="<?= cover_url($song->cover_path) ?>" alt="<?= html_escape($song->title) ?>" class="rec-card__img" loading="lazy" width="160" height="160">
            <?php else: ?>
              <div class="rec-card__placeholder"><span class="rec-card__initial"><?= mb_strtoupper(mb_substr($song->title, 0, 1)) ?></span></div>
            <?php endif; ?>
            <?php if ($song->play_count): ?>
            <span class="rec-card__count"><?= (int) $song->play_count ?> plays</span>
            <?php endif; ?>
          </div>
          <div class="rec-card__body">
            <h3 class="rec-card__title"><?= html_escape($song->title) ?></h3>
            <p class="rec-card__artist"><?= html_escape($song->artist) ?></p>
          </div>
        </a>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ═══════════════════════════════
     ── For You / Recommendations ──
     ═══════════════════════════════ -->
<?php if (!empty($recommendations)): ?>
<section class="section" id="for-you">
  <div class="section__inner">
    <header class="section__head">
      <h2 class="section__title">Made For You</h2>
      <span class="section__badge">Based on your listening</span>
    </header>
    <div class="section__track">
      <?php foreach ($recommendations as $song): ?>
      <article class="rec-card">
        <a href="#" class="rec-card__link" data-song-id="<?= $song->id ?>">
          <div class="rec-card__art">
            <?php if ($song->cover_path && cover_available($song->cover_path)): ?>
              <img src="<?= cover_url($song->cover_path) ?>" alt="<?= html_escape($song->title) ?>" class="rec-card__img" loading="lazy" width="160" height="160">
            <?php else: ?>
              <div class="rec-card__placeholder"><span class="rec-card__initial"><?= mb_strtoupper(mb_substr($song->title, 0, 1)) ?></span></div>
            <?php endif; ?>
            <?php if ($song->genre_name): ?>
            <span class="rec-card__genre"><?= html_escape($song->genre_name) ?></span>
            <?php endif; ?>
          </div>
          <div class="rec-card__body">
            <h3 class="rec-card__title"><?= html_escape($song->title) ?></h3>
            <p class="rec-card__artist"><?= html_escape($song->artist) ?></p>
          </div>
        </a>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ═══════════════════════════════
     ── Catalog Preview (same as guest) ──
     ═══════════════════════════════ -->
<section class="preview" id="preview">
  <div class="preview__inner">
    <header class="preview__head">
      <h2 class="preview__title">Discover more</h2>
      <a href="<?= base_url('catalog') ?>" class="preview__more">
        View More
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
      </a>
    </header>

    <?php if (!empty($reg_preview_songs)): ?>
    <div class="carousel" role="region" aria-label="Catalog preview">
      <button class="carousel__arrow carousel__arrow--prev" aria-label="Previous tracks" type="button">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
      </button>
      <button class="carousel__arrow carousel__arrow--next" aria-label="Next tracks" type="button">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
      </button>
      <div class="carousel__wrap">
        <div class="carousel__track">
          <?php foreach ($reg_preview_songs as $song):
            $cover = $song->cover_path && cover_available($song->cover_path)
              ? cover_url($song->cover_path)
              : null;
            $initial = mb_strtoupper(mb_substr($song->title, 0, 1));
          ?>
          <article class="carousel__card">
            <a href="#" class="carousel__link" data-song-id="<?= $song->id ?>">
              <div class="carousel__art"<?php if ($cover): ?> style="--glow-img: url('<?= $cover ?>')"<?php endif; ?>>
                <?php if ($cover): ?>
                  <img src="<?= $cover ?>" alt="<?= html_escape($song->title) ?>" class="carousel__img" loading="lazy" width="280" height="280">
                <?php else: ?>
                  <div class="carousel__placeholder"><span class="carousel__initial"><?= $initial ?></span></div>
                <?php endif; ?>
                <div class="carousel__play">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="8,5 19,12 8,19"/></svg>
                </div>
                <?php if ($song->duration_seconds): ?>
                  <span class="carousel__duration"><?= gmdate('i:s', $song->duration_seconds) ?></span>
                <?php endif; ?>
              </div>
              <div class="carousel__body">
                <h3 class="carousel__title"><?= html_escape($song->title) ?></h3>
                <p class="carousel__artist"><?= html_escape($song->artist) ?></p>
              </div>
            </a>
          </article>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <?php else: ?>
    <div class="preview__empty">
      <p class="preview__empty-text">No tracks yet — check back soon.</p>
      <a href="<?= base_url() ?>" class="btn btn--accent">Browse Home</a>
    </div>
    <?php endif; ?>
  </div>
</section>
