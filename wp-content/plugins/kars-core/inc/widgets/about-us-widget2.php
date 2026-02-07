<?php
/*
Plugin Name: Custom About Company Widget
Description: A widget to display the "About Company" section with an image, description, and social media links.
Version: 1.1
Author: Your Name
*/

class Kars_About_Company_Widget2 extends WP_Widget {
    public function __construct() {
        parent::__construct(
            'about_company_widget2',
            __('Kars :: About Company Widget v2', 'kars'),
            array('description' => __('A widget for displaying the "About Company" section.', 'kars'))
        );
    }

    public function widget($args, $instance) {
        echo $args['before_widget'];

        $description = !empty($instance['description']) ? $instance['description'] : '';
        $image_url = !empty($instance['image_url']) ? $instance['image_url'] : '';
        $social_icon = isset($instance['social_icon']) ? $instance['social_icon'] : false;
        ?>
        <div class="th-widget-about">
            <?php if ($image_url) { ?>
                <div class="about-logo">
                    <img src="<?php echo esc_url($image_url); ?>" alt="About Image">
                </div>
            <?php } ?>
            <p class="about-text"><?php echo esc_html($description); ?></p>
            <?php if ($social_icon) { ?>
                <div class="th-social">
                    <?php echo kars_social_icon(); ?>
                </div>
            <?php } ?>
        </div>
        <?php
        echo $args['after_widget'];
    }

    public function form($instance) {
        $description = !empty($instance['description']) ? $instance['description'] : '';
        $image_url = !empty($instance['image_url']) ? $instance['image_url'] : '';
        $social_icon = isset($instance['social_icon']) ? $instance['social_icon'] : false;
        ?>
        <p>
            <label for="<?php echo $this->get_field_id('image_url'); ?>"><?php _e('Image URL:'); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id('image_url'); ?>" name="<?php echo $this->get_field_name('image_url'); ?>" type="text" value="<?php echo esc_attr($image_url); ?>">
        </p>
        <p>
            <label for="<?php echo $this->get_field_id('description'); ?>"><?php _e('Description:'); ?></label>
            <textarea class="widefat" id="<?php echo $this->get_field_id('description'); ?>" name="<?php echo $this->get_field_name('description'); ?>"><?php echo esc_textarea($description); ?></textarea>
        </p>
        <p>
            <input class="checkbox" type="checkbox"<?php checked($social_icon); ?> id="<?php echo $this->get_field_id('social_icon'); ?>" name="<?php echo $this->get_field_name('social_icon'); ?>" />
            <label for="<?php echo $this->get_field_id('social_icon'); ?>"><?php _e('Display Social Icon?'); ?></label>
        </p>
        <?php
    }

    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['description'] = (!empty($new_instance['description'])) ? strip_tags($new_instance['description']) : '';
        $instance['image_url'] = (!empty($new_instance['image_url'])) ? esc_url_raw($new_instance['image_url']) : '';
        $instance['social_icon'] = isset($new_instance['social_icon']) ? (bool) $new_instance['social_icon'] : false;
        return $instance;
    }
}

function kars_register_about_company_widget2() {
    register_widget('Kars_About_Company_Widget2');
}
add_action('widgets_init', 'kars_register_about_company_widget2');
