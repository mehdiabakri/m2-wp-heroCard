<?php
/*
Plugin Name: M2 Flip Cards V2 - Select Edition
Description: Créez vos cartes et choisissez lesquelles afficher sur chaque page via ACF.
Version: 2.0
Author: M2 Photographie
*/

if (! defined('ABSPATH')) exit;

// Création du menu "Flip Cards" dans WordPress
function m2fc_register_cpt()
{
    register_post_type('m2_flip_card', array(
        'labels' => array(
            'name' => 'Flip Cards',
            'singular_name' => 'Flip Card',
            'add_new' => 'Ajouter une carte',
            'add_new_item' => 'Créer une nouvelle Flip Card',
            'edit_item' => 'Modifier la carte'
        ),
        'public' => true,
        'show_in_menu' => true,
        'menu_icon' => 'dashicons-images-alt2',
        'supports' => array('title'),
        'rewrite' => array('slug' => 'flip-card'),
    ));
}
add_action('init', 'm2fc_register_cpt');

// Création du CPT "Reportages de Mariage"
function m2fc_register_reportage_cpt()
{
    register_post_type('m2_reportage', array(
        'labels' => array(
            'name' => 'Reportages',
            'singular_name' => 'Reportage',
            'add_new' => 'Ajouter un reportage',
            'add_new_item' => 'Créer un nouveau reportage',
            'edit_item' => 'Modifier le reportage'
        ),
        'public' => true,
        'show_in_menu' => true,
        'menu_position' => 6,
        'menu_icon' => 'dashicons-camera',
        'supports' => array('title', 'editor', 'thumbnail'),
        'show_in_rest' => true,
        'rewrite' => array('slug' => 'mariage'), // L'URL sera monsite.com/mariage/nom-des-maries
    ));
}
add_action('init', 'm2fc_register_reportage_cpt');

// Chargement des fichiers
function m2fc_enqueue_assets()
{
    wp_register_style('m2fc-style', plugin_dir_url(__FILE__) . 'assets/css/style.css', array(), '2.0');
    wp_register_script('m2fc-script', plugin_dir_url(__FILE__) . 'assets/js/script.js', array(), '2.0', true);
}
add_action('wp_enqueue_scripts', 'm2fc_enqueue_assets');

// 3. Le Shortcode magique : [m2_flip_cards ids="12, 45, 89"]
function m2fc_display_cards($atts)
{
    $atts = shortcode_atts(array(
        'ids' => '', // On attend une liste d'identifiants
    ), $atts);

    if (empty($atts['ids'])) return ''; // Si pas d'IDs, on n'affiche rien

    // On transforme la chaine "12, 45" en tableau [12, 45]
    $ids_array = explode(',', str_replace(' ', '', $atts['ids']));

    $args = array(
        'post_type'      => 'm2_flip_card',
        'post__in'       => $ids_array,
        'orderby'        => 'post__in',
        'posts_per_page' => -1
    );

    $query = new WP_Query($args);
    if (!$query->have_posts()) return '';

    wp_enqueue_style('m2fc-style');
    wp_enqueue_script('m2fc-script');

    ob_start();
?>
    <section class="m2fc-section">
        <div class="m2fc-container">
            <?php while ($query->have_posts()) : $query->the_post();
                $id = get_the_ID();

                // On récupère tes champs ACF (pense à les recréer pour le CPT Flip Card)
                $img_array = get_field('card_image', $id);
                $bg_url    = $img_array ? $img_array['url'] : '';
                $title     = get_field('card_title', $id);
                $desc      = get_field('card_desc', $id);
                $link      = get_field('card_link', $id);
                $txtBtn1   = get_field('card_txt_btn_1', $id) ?: 'Découvrir';
                $txtBtn2   = get_field('card_txt_btn_2', $id) ?: 'Voir la page';
            ?>
                <div class="m2fc-card">
                    <div class="m2fc-inner">
                        <div class="m2fc-front" style="background-image: url('<?php echo esc_url($bg_url); ?>');">
                            <div class="m2fc-overlay"></div>
                            <div class="m2fc-front-content">
                                <h2><?php echo esc_html($title); ?></h2>
                                <span class="m2fc-btn-fake"><?php echo esc_html($txtBtn1); ?></span>
                            </div>
                        </div>
                        <div class="m2fc-back">
                            <div class="m2fc-back-content">
                                <h3><?php echo esc_html($title); ?></h3>
                                <div class="m2fc-separator"></div>
                                <p><?php echo esc_html($desc); ?></p>
                                <?php if ($link): ?>
                                    <button class="m2fc-btn-link" data-href="<?php echo esc_url($link); ?>">
                                        <span><?php echo esc_html($txtBtn2); ?></span>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile;
            wp_reset_postdata(); ?>
        </div>
    </section>
<?php
    return ob_get_clean();
}
add_shortcode('m2_flip_cards', 'm2fc_display_cards');
