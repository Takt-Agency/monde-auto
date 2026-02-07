<?php
// Block direct access
if( !defined( 'ABSPATH' ) ){
    exit();
}
/**
 * @Packge     : Kars
 * @Version    : 1.0
 * @Author     : Themeholy
 * @Author URI : https://themeforest.net/user/themeholy
 *
 */


add_filter( 'woocommerce_product_data_tabs', 'kars_add_product_features_tab' );
function kars_add_product_features_tab( $tabs ) {
    $tabs['product_features'] = array(
        'label'    => __( 'Product Features', 'kars' ),
        'target'   => 'product_features_data',
        'class'    => array( 'show_if_simple', 'show_if_variable' ),
        'priority' => 25,
    );
    return $tabs;
}


add_action('woocommerce_product_data_panels', 'kars_add_product_features_panel');
function kars_add_product_features_panel() {
    global $post;
    $features = get_post_meta($post->ID, '_product_features', true);
    ?>
    <div id="product_features_data" class="panel woocommerce_options_panel">
        <div class="options_group">
            <p class="form-field">
                <label><?php esc_html_e('Product Features', 'kars'); ?></label>
                <button type="button" class="button add_feature"><?php esc_html_e('Add Feature', 'kars'); ?></button>
            </p>
        </div>
        <div id="product_features_wrapper">
            <?php
            if (!empty($features) && is_array($features)) {
                foreach ($features as $key => $feature) {
                    $image_id = isset($feature['image']) ? $feature['image'] : '';
                    $label = isset($feature['label']) ? $feature['label'] : '';
                    $value = isset($feature['value']) ? $feature['value'] : '';
                    $image_url = wp_get_attachment_url($image_id);
                    ?>
                    <div class="product_feature">
                        <p class="form-field">
                            <label><?php esc_html_e('Feature Image', 'kars'); ?></label>
                            <?php
                            printf(
                                "<input type='hidden' class='feature_image_id' name='product_features[%d][image]' value='%s'>",
                                intval($key),
                                esc_attr($image_id)
                            );
                            printf(
                                "<img class='feature_image_preview' src='%s' style='max-width: 100px;'>",
                                esc_url($image_url)
                            );
                            ?>
                            <button type="button" class="button upload_feature_image"><?php esc_html_e('Upload Image', 'kars'); ?></button>
                        </p>
                        <p class="form-field">
                            <label><?php esc_html_e('Feature Label', 'kars'); ?></label>
                            <?php
                            printf(
                                "<input type='text' name='product_features[%d][label]' value='%s'>",
                                intval($key),
                                esc_attr($label)
                            );
                            ?>
                        </p>
                        <p class="form-field">
                            <label><?php esc_html_e('Feature Value', 'kars'); ?></label>
                            <?php
                            printf(
                                "<input type='text' name='product_features[%d][value]' value='%s'>",
                                intval($key),
                                esc_attr($value)
                            );
                            ?>
                        </p>
                        <button type="button" class="button remove_feature"><?php esc_html_e('Remove', 'kars'); ?></button>
                    </div>
                    <?php
                }
            }
            ?>
        </div>
    </div>

    <?php
}






add_action('woocommerce_process_product_meta', 'kars_save_product_features_data');
function kars_save_product_features_data($post_id) {
    if (isset($_POST['product_features']) && is_array($_POST['product_features'])) {
        $features = array();

        foreach ($_POST['product_features'] as $feature) {
            if (!empty($feature['label']) || !empty($feature['value']) || !empty($feature['image'])) {
                $features[] = array(
                    'image' => isset($feature['image']) ? sanitize_text_field($feature['image']) : '',
                    'label' => isset($feature['label']) ? sanitize_text_field($feature['label']) : '',
                    'value' => isset($feature['value']) ? sanitize_text_field($feature['value']) : '',
                );
            }
        }
        update_post_meta($post_id, '_product_features', $features);
    } else {
        delete_post_meta($post_id, '_product_features');
    }
}


// Get all registered image sizes
$image_sizes = get_intermediate_image_sizes(); 

// Initialize an empty array for the select options
$shop_img_size_options = [];
foreach ( $image_sizes as $size ) {
    // Format the size name by capitalizing and replacing underscores with spaces
    $shop_img_size_options[ $size ] = ucfirst( str_replace( '_', ' ', $size ) );
}

