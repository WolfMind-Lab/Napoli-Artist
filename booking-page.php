<?php
/* Template Name: Booking */
get_header(); ?>
<main id="contenuto" class="archive-wrap"><div class="container narrow"><span class="eyebrow"><i></i> BOOKING & COLLABORAZIONI</span><h1>Portiamo la musica<br><em>al tuo evento.</em></h1><p class="large-copy">Compila il modulo per richiedere informazioni su concerti, eventi privati e collaborazioni.</p>
<?php if(isset($_GET['booking']) && $_GET['booking']==='sent'): ?><div class="form-notice success">Richiesta inviata. Grazie per averci contattato.</div><?php elseif(isset($_GET['booking'])): ?><div class="form-notice">Non è stato possibile inviare la richiesta. Controlla i dati o riprova più tardi.</div><?php endif; ?>
<form class="booking-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
<input type="hidden" name="action" value="naw_booking"><?php wp_nonce_field('naw_booking','naw_booking_nonce'); ?>
<label>Nome e cognome<input required name="naw_name" type="text" autocomplete="name"></label>
<label>Email<input required name="naw_email" type="email" autocomplete="email"></label>
<label>Telefono<input name="naw_phone" type="tel" autocomplete="tel"></label>
<label>Data indicativa<input name="naw_date" type="date"></label>
<label class="full">Raccontaci il tuo evento<textarea required name="naw_message" rows="6"></textarea></label>
<button class="button button-primary" type="submit">Invia richiesta <span>↗</span></button>
</form><p class="form-small">Il modulo invia i dati all'indirizzo booking configurato nel tema. Configura e testa l'invio email sul tuo ambiente prima della pubblicazione.</p>
</div></main><?php get_footer(); ?>
