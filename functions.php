<?php
/**
 * Napoli Artist Web theme functions.
 */
if (!defined('ABSPATH')) { exit; }

define('NAW_VERSION', '1.0.0');

function naw_setup() {
    load_theme_textdomain('napoli-artist-web', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));
    add_theme_support('custom-logo', array('height'=>90,'width'=>240,'flex-height'=>true,'flex-width'=>true));
    add_theme_support('custom-header', array('width'=>2000,'height'=>1200,'flex-width'=>true,'flex-height'=>true));
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    register_nav_menus(array(
        'primary' => __('Menu principale', 'napoli-artist-web'),
        'footer' => __('Menu footer', 'napoli-artist-web'),
    ));
}
add_action('after_setup_theme', 'naw_setup');

function naw_assets() {
    wp_enqueue_style('naw-fonts', 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap', array(), null);
    wp_enqueue_style('naw-style', get_stylesheet_uri(), array(), NAW_VERSION);
    wp_enqueue_style('naw-main', get_template_directory_uri() . '/assets/css/main.css', array('naw-style'), NAW_VERSION);
    wp_enqueue_script('naw-main', get_template_directory_uri() . '/assets/js/main.js', array(), NAW_VERSION, true);
}
add_action('wp_enqueue_scripts', 'naw_assets');

function naw_customize_register($wp_customize) {
    $wp_customize->add_section('naw_artist', array(
        'title' => __('Identità artista', 'napoli-artist-web'),
        'priority' => 30,
        'description' => __('Personalizza il contenuto principale del sito demo.', 'napoli-artist-web'),
    ));
    $fields = array(
        'naw_artist_name' => array('Nome artista', 'Nico Vento'),
        'naw_artist_kicker' => array('Etichetta hero', 'ARTISTA · CANTAUTORE · NAPOLI'),
        'naw_artist_tagline' => array('Slogan', 'La musica racconta quello che le parole non sanno dire.'),
        'naw_artist_location' => array('Città', 'Napoli, Italia'),
        'naw_artist_booking_email' => array('Email booking', get_option('admin_email')),
        'naw_artist_instagram' => array('URL Instagram', ''),
        'naw_artist_youtube' => array('URL YouTube', ''),
        'naw_artist_spotify' => array('URL Spotify', ''),
    );
    foreach ($fields as $id => $field) {
        $wp_customize->add_setting($id, array('default'=>$field[1], 'sanitize_callback'=>'sanitize_text_field'));
        $wp_customize->add_control($id, array('label'=>__($field[0], 'napoli-artist-web'), 'section'=>'naw_artist', 'type'=>'text'));
    }
    $wp_customize->add_setting('naw_accent_color', array('default'=>'#c8ff3d', 'sanitize_callback'=>'sanitize_hex_color'));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'naw_accent_color', array(
        'label'=>__('Colore accento', 'napoli-artist-web'), 'section'=>'naw_artist'
    )));
}
add_action('customize_register', 'naw_customize_register');

function naw_customizer_css() {
    $color = get_theme_mod('naw_accent_color', '#c8ff3d');
    echo '<style>:root{--accent:' . esc_attr($color) . ';}</style>';
}
add_action('wp_head', 'naw_customizer_css');

function naw_register_content_types() {
    $types = array(
        'naw_release' => array('Singoli e album', 'Singolo / Album', 'dashicons-album', true),
        'naw_event' => array('Eventi', 'Evento', 'dashicons-calendar-alt', true),
        'naw_video' => array('Video', 'Video', 'dashicons-video-alt3', true),
        'naw_gallery' => array('Galleria', 'Foto', 'dashicons-format-gallery', true),
    );
    foreach ($types as $type => $data) {
        register_post_type($type, array(
            'labels'=>array('name'=>__($data[0], 'napoli-artist-web'), 'singular_name'=>__($data[1], 'napoli-artist-web'), 'add_new_item'=>sprintf(__('Aggiungi %s', 'napoli-artist-web'), $data[1])),
            'public'=>true, 'show_in_rest'=>true, 'has_archive'=>true,
            'menu_icon'=>$data[2], 'supports'=>array('title','editor','thumbnail','excerpt'),
            'rewrite'=>array('slug'=>str_replace('naw_', '', $type)),
        ));
    }
}
add_action('init', 'naw_register_content_types');

function naw_add_meta_boxes() {
    add_meta_box('naw_details', __('Dettagli contenuto', 'napoli-artist-web'), 'naw_meta_box_html', array('naw_release','naw_event','naw_video'), 'normal', 'high');
}
add_action('add_meta_boxes', 'naw_add_meta_boxes');

function naw_meta_box_html($post) {
    wp_nonce_field('naw_save_meta', 'naw_meta_nonce');
    $fields = array(
        'naw_release' => array('naw_kind'=>'Tipo (Singolo / Album)', 'naw_year'=>'Anno', 'naw_stream'=>'Link ascolto (Spotify o altra piattaforma)'),
        'naw_event' => array('naw_date'=>'Data evento (AAAA-MM-GG)', 'naw_place'=>'Luogo', 'naw_ticket'=>'Link biglietti / informazioni'),
        'naw_video' => array('naw_video_url'=>'URL video YouTube o Vimeo'),
    );
    foreach ($fields[$post->post_type] as $key=>$label) {
        $value = get_post_meta($post->ID, $key, true);
        echo '<p><label for="'.esc_attr($key).'"><strong>'.esc_html($label).'</strong></label><br>';
        echo '<input style="width:100%;max-width:640px" type="text" id="'.esc_attr($key).'" name="'.esc_attr($key).'" value="'.esc_attr($value).'"></p>';
    }
}

function naw_save_meta($post_id) {
    if (!isset($_POST['naw_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['naw_meta_nonce'])), 'naw_save_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    $allowed = array('naw_kind','naw_year','naw_stream','naw_date','naw_place','naw_ticket','naw_video_url');
    foreach ($allowed as $key) {
        if (isset($_POST[$key])) {
            $value = ($key === 'naw_stream' || $key === 'naw_ticket' || $key === 'naw_video_url')
                ? esc_url_raw(wp_unslash($_POST[$key]))
                : sanitize_text_field(wp_unslash($_POST[$key]));
            update_post_meta($post_id, $key, $value);
        }
    }
}
add_action('save_post', 'naw_save_meta');

function naw_booking_handler() {
    if (!isset($_POST['naw_booking_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['naw_booking_nonce'])), 'naw_booking')) {
        wp_die(__('Richiesta non valida.', 'napoli-artist-web'));
    }
    $name = isset($_POST['naw_name']) ? sanitize_text_field(wp_unslash($_POST['naw_name'])) : '';
    $email = isset($_POST['naw_email']) ? sanitize_email(wp_unslash($_POST['naw_email'])) : '';
    $phone = isset($_POST['naw_phone']) ? sanitize_text_field(wp_unslash($_POST['naw_phone'])) : '';
    $date = isset($_POST['naw_date']) ? sanitize_text_field(wp_unslash($_POST['naw_date'])) : '';
    $message = isset($_POST['naw_message']) ? sanitize_textarea_field(wp_unslash($_POST['naw_message'])) : '';
    if (!$name || !is_email($email) || !$message) {
        wp_safe_redirect(add_query_arg('booking', 'error', wp_get_referer() ?: home_url('/')));
        exit;
    }
    $to = get_theme_mod('naw_artist_booking_email', get_option('admin_email'));
    $subject = sprintf(__('Nuova richiesta booking dal sito - %s', 'napoli-artist-web'), get_bloginfo('name'));
    $body = "Nome: $name\nEmail: $email\nTelefono: $phone\nData: $date\n\nMessaggio:\n$message";
    $headers = array('Reply-To: ' . $name . ' <' . $email . '>');
    $sent = wp_mail($to, $subject, $body, $headers);
    wp_safe_redirect(add_query_arg('booking', $sent ? 'sent' : 'error', wp_get_referer() ?: home_url('/')));
    exit;
}
add_action('admin_post_naw_booking', 'naw_booking_handler');
add_action('admin_post_nopriv_naw_booking', 'naw_booking_handler');

function naw_excerpt($post_id, $fallback='') {
    $excerpt = get_the_excerpt($post_id);
    return $excerpt ? $excerpt : $fallback;
}

function naw_demo_import_page() {
    add_theme_page(__('Importa contenuti demo', 'napoli-artist-web'), __('Contenuti demo', 'napoli-artist-web'), 'manage_options', 'naw-demo', 'naw_demo_import_screen');
}
add_action('admin_menu', 'naw_demo_import_page');

function naw_demo_import_screen() {
    if (!current_user_can('manage_options')) return;
    if (isset($_POST['naw_import_demo']) && check_admin_referer('naw_import_demo_action', 'naw_import_demo_nonce')) {
        naw_import_demo_content();
        echo '<div class="notice notice-success"><p>'.esc_html__('Contenuti demo creati. Puoi modificarli dal menu laterale.', 'napoli-artist-web').'</p></div>';
    }
    echo '<div class="wrap"><h1>Napoli Artist Web · Demo</h1><p>Importa contenuti dimostrativi per l’artista immaginario Nico Vento. I contenuti esistenti non vengono sovrascritti.</p><form method="post">';
    wp_nonce_field('naw_import_demo_action', 'naw_import_demo_nonce');
    submit_button(__('Importa contenuti demo', 'napoli-artist-web'), 'primary', 'naw_import_demo');
    echo '</form><p><strong>Nota:</strong> le immagini e i link reali possono essere aggiunti successivamente dalla libreria media e dalle schede contenuto.</p></div>';
}

function naw_import_demo_content() {
    $items = array(
        array('type'=>'naw_release','title'=>'Senza fare rumore','content'=>'Un singolo pop napoletano dal sound contemporaneo, tra nostalgia, ritmo e nuove sonorità.','excerpt'=>'Il nuovo singolo di Nico Vento.','meta'=>array('naw_kind'=>'Singolo','naw_year'=>'2026')),
        array('type'=>'naw_release','title'=>'Cuore in controluce','content'=>'Un progetto discografico che racconta le contraddizioni dell’amore e la forza di ricominciare.','excerpt'=>'Album · 8 tracce','meta'=>array('naw_kind'=>'Album','naw_year'=>'2025')),
        array('type'=>'naw_release','title'=>'Dimmi che resterai','content'=>'Una ballata intensa con una produzione essenziale e una melodia immediata.','excerpt'=>'Singolo · 2025','meta'=>array('naw_kind'=>'Singolo','naw_year'=>'2025')),
        array('type'=>'naw_event','title'=>'Live Session Napoli','content'=>'Una serata speciale con i brani più amati e alcune nuove anticipazioni.','excerpt'=>'Ingresso su prenotazione.','meta'=>array('naw_date'=>'2026-12-12','naw_place'=>'Napoli · Location da annunciare')),
        array('type'=>'naw_event','title'=>'Incontro con i fan','content'=>'Un appuntamento dedicato alla community di Nico Vento.','excerpt'=>'Evento dimostrativo.','meta'=>array('naw_date'=>'2027-01-18','naw_place'=>'Salerno · Location da annunciare')),
        array('type'=>'naw_video','title'=>'Senza fare rumore · Official Video','content'=>'Guarda il videoclip ufficiale del singolo. Inserisci l’URL YouTube dal pannello di modifica.','excerpt'=>'Official video · 2026','meta'=>array()),
    );
    foreach ($items as $item) {
        $existing = get_page_by_title($item['title'], OBJECT, $item['type']);
        if ($existing) continue;
        $id = wp_insert_post(array('post_type'=>$item['type'],'post_status'=>'publish','post_title'=>$item['title'],'post_content'=>$item['content'],'post_excerpt'=>$item['excerpt']));
        if ($id && !is_wp_error($id)) foreach ($item['meta'] as $key=>$value) update_post_meta($id, $key, $value);
    }
    foreach (array('Biografia','Booking','Fan Club','Contatti') as $page_title) {
        if (!get_page_by_title($page_title)) {
            wp_insert_post(array('post_type'=>'page','post_status'=>'publish','post_title'=>$page_title,'post_content'=>($page_title==='Fan Club' ? 'Area community dimostrativa. Per attivare abbonamenti e pagamenti occorre configurare un plugin membership e un gateway di pagamento.' : 'Questa pagina è pronta per essere personalizzata con i contenuti ufficiali dell’artista.')));
        }
    }
}
