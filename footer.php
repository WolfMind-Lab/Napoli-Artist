<footer class="site-footer">
  <div class="container footer-top">
    <div><a class="brand footer-brand" href="<?php echo esc_url(home_url('/')); ?>"><span class="brand-mark">N<span>.</span></span><span class="brand-name"><?php echo esc_html(get_theme_mod('naw_artist_name','Nico Vento')); ?><small>OFFICIAL WEBSITE</small></span></a><p class="footer-note">Musica, storie ed emozioni. Dal Sud, senza confini.</p></div>
    <div class="footer-links"><span class="eyebrow">ESPLORA</span><a href="<?php echo esc_url(home_url('/#musica')); ?>">Musica</a><a href="<?php echo esc_url(home_url('/#video')); ?>">Video</a><a href="<?php echo esc_url(home_url('/#eventi')); ?>">Eventi</a><a href="<?php echo esc_url(home_url('/#booking')); ?>">Booking</a></div>
    <div class="footer-links"><span class="eyebrow">SEGUIMI</span>
      <?php if ($url=get_theme_mod('naw_artist_instagram')): ?><a href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener">Instagram ↗</a><?php endif; ?>
      <?php if ($url=get_theme_mod('naw_artist_youtube')): ?><a href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener">YouTube ↗</a><?php endif; ?>
      <?php if ($url=get_theme_mod('naw_artist_spotify')): ?><a href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener">Spotify ↗</a><?php endif; ?>
    </div>
  </div>
  <div class="container footer-bottom"><span>© <?php echo esc_html(date('Y')); ?> <?php echo esc_html(get_theme_mod('naw_artist_name','Nico Vento')); ?> · Demo Napoli Artist Web</span><span>Realizzato con WordPress</span></div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
