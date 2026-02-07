<?php
/*
Plugin Name: Custom About Company Widget
Description: A widget to display the "About Company" section with contact details and social media links.
Version: 1.0
Author: Your Name
*/

class Kars_About_Company_Widget extends WP_Widget {
    public function __construct() {
        parent::__construct(
            'about_company_widget',
            __('Kars :: About Company Widget', 'kars'),
            array('description' => __('A widget for displaying the "About Company" section.', 'kars'))
        );
    }

    public function widget($args, $instance) {
        echo $args['before_widget'];

        $title = !empty($instance['title']) ? $instance['title'] : __('About Company', 'kars');
        $description = !empty($instance['description']) ? $instance['description'] : '';
        $call_label = !empty($instance['call_label']) ? $instance['call_label'] : __('Call Us:', 'kars');
        $call_number = !empty($instance['call_number']) ? $instance['call_number'] : '';
        $email_label = !empty($instance['email_label']) ? $instance['email_label'] : __('Email Us:', 'kars');
        $email = !empty($instance['email']) ? $instance['email'] : '';
        $social_icon      = isset( $instance['social_icon'] ) ? $instance['social_icon'] : false;

        ?>
        <h3 class="widget_title"><?php echo esc_html($title); ?></h3>
        <div class="th-widget-about">
            <p class="about-text"><?php echo esc_html($description); ?></p>
            <div class="footer-call-wrap">
                <div class="info-box">
                    <div class="info-contnt">
                        <h4 class="footer-info-title"><?php echo esc_html($call_label); ?></h4>
                        <p class="info-box_text">
                            <a href="tel:<?php echo esc_attr($call_number); ?>" class="info-box_link"><?php echo esc_html($call_number); ?></a>
                        </p>
                    </div>
                </div>
                <div class="info-box">
                    <div class="info-contnt">
                        <h4 class="footer-info-title"><?php echo esc_html($email_label); ?></h4>
                        <p class="info-box_text">
                            <a href="mailto:<?php echo esc_attr($email); ?>" class="info-box_link"><?php echo esc_html($email); ?></a>
                        </p>
                    </div>
                </div>
            </div>
            <?php if($social_icon){ ?>
                <div class="th-social">
                    <?php echo kars_social_icon(); ?>
                </div>
            <?php } ?>
        </div>
        <?php

        echo $args['after_widget'];
    }

    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('About Company', 'kars');
        $description = !empty($instance['description']) ? $instance['description'] : '';
        $call_label = !empty($instance['call_label']) ? $instance['call_label'] : __('Call Us:', 'kars');
        $call_number = !empty($instance['call_number']) ? $instance['call_number'] : '';
        $email_label = !empty($instance['email_label']) ? $instance['email_label'] : __('Email Us:', 'kars');
        $email = !empty($instance['email']) ? $instance['email'] : '';
        $social_icon      = isset( $instance['social_icon'] ) ? $instance['social_icon'] : false;

        ?>
        <p>
            <label for="<?php echo $this->get_field_id('title'); ?>"><?php _e('Title:'); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id('title'); ?>" name="<?php echo $this->get_field_name('title'); ?>" type="text" value="<?php echo esc_attr($title); ?>">
        </p>
        <p>
            <label for="<?php echo $this->get_field_id('description'); ?>"><?php _e('Description:'); ?></label>
            <textarea class="widefat" id="<?php echo $this->get_field_id('description'); ?>" name="<?php echo $this->get_field_name('description'); ?>"><?php echo esc_textarea($description); ?></textarea>
        </p>
        <p>
            <label for="<?php echo $this->get_field_id('call_label'); ?>"><?php _e('Call Label:'); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id('call_label'); ?>" name="<?php echo $this->get_field_name('call_label'); ?>" type="text" value="<?php echo esc_attr($call_label); ?>">
        </p>
        <p>
            <label for="<?php echo $this->get_field_id('call_number'); ?>"><?php _e('Call Number:'); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id('call_number'); ?>" name="<?php echo $this->get_field_name('call_number'); ?>" type="text" value="<?php echo esc_attr($call_number); ?>">
        </p>
        <p>
            <label for="<?php echo $this->get_field_id('email_label'); ?>"><?php _e('Email Label:'); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id('email_label'); ?>" name="<?php echo $this->get_field_name('email_label'); ?>" type="text" value="<?php echo esc_attr($email_label); ?>">
        </p>
        <p>
            <label for="<?php echo $this->get_field_id('email'); ?>"><?php _e('Email:'); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id('email'); ?>" name="<?php echo $this->get_field_name('email'); ?>" type="text" value="<?php echo esc_attr($email); ?>">
        </p>
        <p>
                <input class="checkbox" type="checkbox"<?php checked( $social_icon ); ?> id="<?php echo $this->get_field_id( 'social_icon' ); ?>" name="<?php echo $this->get_field_name( 'social_icon' ); ?>" />
                <label for="<?php echo $this->get_field_id( 'social_icon' ); ?>"><?php _e( 'Display Social Icon?' ); ?></label>
            </p>
        <?php
    }

    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? strip_tags($new_instance['title']) : '';
        $instance['description'] = (!empty($new_instance['description'])) ? strip_tags($new_instance['description']) : '';
        $instance['call_label'] = (!empty($new_instance['call_label'])) ? strip_tags($new_instance['call_label']) : '';
        $instance['call_number'] = (!empty($new_instance['call_number'])) ? strip_tags($new_instance['call_number']) : '';
        $instance['email_label'] = (!empty($new_instance['email_label'])) ? strip_tags($new_instance['email_label']) : '';
        $instance['email'] = (!empty($new_instance['email'])) ? strip_tags($new_instance['email']) : '';
        $instance['social_icon']      = isset( $new_instance['social_icon'] ) ? (bool) $new_instance['social_icon'] : false;
        return $instance;
    }
}

function kars_register_about_company_widget() {
    register_widget('Kars_About_Company_Widget');
}
add_action('widgets_init', 'kars_register_about_company_widget');
