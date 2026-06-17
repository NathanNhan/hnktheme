<?php
// Add custom Theme Functions here

function flatsome_child_enqueue_icons() {
    
    // 1. Chèn Font Awesome 6 (Bản miễn phí mới nhất)
    wp_enqueue_style('font-awesome-6', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css', array(), '6.4.2', 'all');

    // 2. Chèn Themify Icons
    wp_enqueue_style('themify-icons', 'https://cdn.jsdelivr.net/gh/lykmapipo/themify-icons@0.1.2/css/themify-icons.css', array(), '0.1.2', 'all');

}
add_action('wp_enqueue_scripts', 'flatsome_child_enqueue_icons');



add_action( 'flatsome_blog_post_after', 'trongnhandev_add_view_more_button', 10 );
function trongnhandev_add_view_more_button() {
    ?>
    <div class="view-more-container" style="margin-top: 15px;">
        <a href="<?php the_permalink(); ?>" class="button primary is-outline is-small">
            Xem thêm
        </a>
    </div>
    <?php
}


add_action('woocommerce_before_main_content', 'add_hero_section_to_product_page', 5);
function add_hero_section_to_product_page() {
    if ( is_product() ) {
        // Thay 'slug-ux-block-cua-ban' bằng Slug thực tế của UX Block Hero
        echo do_shortcode('[block id="page-header"]'); 
    }
}