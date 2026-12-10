<?php get_header(); ?>
<main id="contenuto">
<section class="hero">
  <div class="hero-orb orb-one"></div><div class="hero-orb orb-two"></div><div class="hero-grid"></div>
  <div class="container hero-inner">
    <div class="hero-copy">
      <span class="eyebrow hero-kicker"><i></i><?php echo esc_html(get_theme_mod('naw_artist_kicker','ARTISTA · CANTAUTORE · NAPOLI')); ?></span>
      <h1><?php echo esc_html(get_theme_mod('naw_artist_name','Nico Vento')); ?><span class="hero-period">.</span></h1>
      <p class="hero-lead"><?php echo esc_html(get_theme_mod('naw_artist_tagline','La musica racconta quello che le parole non sanno dire.')); ?></p>
      <div class="hero-actions"><a class="button button-primary" href="#musica">Ascolta la musica <span>↗</span></a><a class="text-link" href="#biografia">Scopri la storia <span>↓</span></a></div>
      <div class="hero-meta"><span><?php echo esc_html(get_theme_mod('naw_artist_location','Napoli, Italia')); ?></span><span class="meta-line"></span><span>Independent sound · 2026</span></div>
    </div>
    <div class="hero-visual" aria-label="Visual artistico dimostrativo">
      <div class="visual-frame"><div class="visual-sheen"></div><div class="visual-ring ring-a"></div><div class="visual-ring ring-b"></div><div class="visual-silhouette"><div class="silhouette-head"></div><div class="silhouette-body"></div></div><div class="visual-caption"><span>NV / 001</span><span>THE NEW ERA</span></div></div>
      <div class="floating-note note-top"><span class="note-dot"></span> NUOVA MUSICA</div><div class="floating-note note-bottom">NAPOLI <b>×</b> EVERYWHERE</div>
    </div>
  </div>
  <div class="hero-bottom container"><span>SCORRI PER ESPLORARE</span><span class="scroll-line"></span><span>01 — 05</span></div>
</section>

<section class="ticker" aria-label="Artista"><div class="ticker-track"><span>SUONO AUTENTICO</span><b>✳</b><span>NUOVE EMOZIONI</span><b>✳</b><span>RADICI DEL SUD</span><b>✳</b><span>SUONO AUTENTICO</span><b>✳</b><span>NUOVE EMOZIONI</span><b>✳</b></div></section>

<section class="section intro-section" id="biografia">
 <div class="container intro-grid"><div><span class="eyebrow"><i></i> DIETRO LA MUSICA / 01</span><h2>Ogni canzone<br>ha una <em>storia.</em></h2></div><div class="intro-text"><p class="large-copy">Sono Nico. Vengo da Napoli, una città che non smette mai di parlare: nei vicoli, nelle voci, nei silenzi. La mia musica nasce lì, dove le emozioni non hanno bisogno di chiedere permesso.</p><p>Un progetto indipendente che unisce melodie contemporanee, scrittura diretta e radici mediterranee. Questo è solo l'inizio.</p><a class="underlined-link" href="<?php echo esc_url(home_url('/biografia/')); ?>">La mia storia <span>↗</span></a></div></div>
</section>

<section class="section music-section" id="musica">
 <div class="container">
  <div class="section-heading"><div><span class="eyebrow"><i></i> ASCOLTA / 02</span><h2>Ultime <em>uscite.</em></h2></div><a class="underlined-link" href="<?php echo esc_url(get_post_type_archive_link('naw_release')); ?>">Tutta la discografia <span>↗</span></a></div>
  <div class="release-grid">
  <?php $releases=new WP_Query(array('post_type'=>'naw_release','posts_per_page'=>3,'orderby'=>'date','order'=>'DESC')); if($releases->have_posts()): while($releases->have_posts()):$releases->the_post(); ?>
    <article class="release-card"><a class="release-art" href="<?php the_permalink(); ?>"><?php if(has_post_thumbnail()): the_post_thumbnail('large'); else: ?><div class="art-placeholder"><span><?php echo esc_html(get_post_meta(get_the_ID(),'naw_kind',true) ?: 'NV'); ?></span><b><?php the_title(); ?></b><small><?php echo esc_html(get_post_meta(get_the_ID(),'naw_year',true)); ?></small></div><?php endif; ?><span class="play-chip">↗</span></a><div class="release-info"><div><span class="eyebrow"><?php echo esc_html(get_post_meta(get_the_ID(),'naw_kind',true) ?: 'MUSICA'); ?> · <?php echo esc_html(get_post_meta(get_the_ID(),'naw_year',true)); ?></span><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3></div><span class="release-arrow">↗</span></div></article>
  <?php endwhile; wp_reset_postdata(); else: ?><article class="release-card"><div class="release-art"><div class="art-placeholder"><span>SINGOLO · 2026</span><b>Senza fare rumore</b><small>NICO VENTO</small></div></div><div class="release-info"><div><span class="eyebrow">NUOVA USCITA</span><h3>Senza fare rumore</h3></div></div></article><article class="release-card"><div class="release-art"><div class="art-placeholder art-two"><span>ALBUM · 2025</span><b>Cuore in controluce</b><small>NICO VENTO</small></div></div><div class="release-info"><div><span class="eyebrow">ALBUM</span><h3>Cuore in controluce</h3></div></div></article><article class="release-card"><div class="release-art"><div class="art-placeholder art-three"><span>SINGOLO · 2025</span><b>Dimmi che resterai</b><small>NICO VENTO</small></div></div><div class="release-info"><div><span class="eyebrow">SINGOLO</span><h3>Dimmi che resterai</h3></div></div></article><?php endif; ?>
  </div>
 </div>
</section>

<section class="video-feature" id="video"><div class="container video-grid"><div class="video-art"><div class="video-play">▶</div><span class="video-stamp">OFFICIAL<br>VISUALS</span></div><div class="video-copy"><span class="eyebrow"><i></i> GUARDA / 03</span><h2>La musica<br>prende <em>forma.</em></h2><p>Videoclip, sessioni live e momenti dietro le quinte. Entra nel mondo visivo di Nico Vento.</p><a class="button button-outline" href="<?php echo esc_url(get_post_type_archive_link('naw_video')); ?>">Esplora i video <span>↗</span></a></div></div></section>

<section class="section events-section" id="eventi"><div class="container"><div class="section-heading"><div><span class="eyebrow"><i></i> DAL VIVO / 04</span><h2>Ci vediamo <em>presto.</em></h2></div><a class="underlined-link" href="<?php echo esc_url(get_post_type_archive_link('naw_event')); ?>">Tutti gli eventi <span>↗</span></a></div>
<?php $events=new WP_Query(array('post_type'=>'naw_event','posts_per_page'=>3,'meta_key'=>'naw_date','orderby'=>'meta_value','order'=>'ASC')); if($events->have_posts()): while($events->have_posts()):$events->the_post(); $date=get_post_meta(get_the_ID(),'naw_date',true); ?>
 <a class="event-row" href="<?php the_permalink(); ?>"><span class="event-date"><?php echo $date ? esc_html(date_i18n('d M',strtotime($date))) : 'TBA'; ?></span><span class="event-name"><?php the_title(); ?><small><?php echo esc_html(get_post_meta(get_the_ID(),'naw_place',true)); ?></small></span><span class="event-type">LIVE SESSION</span><span class="event-arrow">↗</span></a>
<?php endwhile; wp_reset_postdata(); else: ?><div class="event-empty">Nuove date in arrivo. Seguimi sui social per non perdere gli aggiornamenti.</div><?php endif; ?>
</div></section>

<section class="booking-band" id="booking"><div class="container booking-inner"><div><span class="eyebrow"><i></i> CONTATTI PROFESSIONALI / 05</span><h2>Portiamo la musica<br><em>al tuo evento.</em></h2><p>Per concerti, ospitate, eventi privati e collaborazioni.</p></div><a class="button button-primary button-large" href="<?php echo esc_url(home_url('/booking/')); ?>">Richiedi informazioni <span>↗</span></a></div></section>
</main>
<?php get_footer(); ?>
