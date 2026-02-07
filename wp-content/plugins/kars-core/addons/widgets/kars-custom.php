<?php
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use \Directorist\Directorist_Single_Listing;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Directorist_Single_Listing_Widget extends Widget_Base {

    public function get_name() {
        return 'directorist_single_listing';
    }

    public function get_title() {
        return esc_html__( 'Directorist Listing Info', 'kars' );
    }

    public function get_icon() {
        return 'th-icon';
    }

    public function get_categories() {
        return [ 'kars' ];
    }

    public function get_keywords() {
        return [ 'directorist', 'listing', 'single' ];
    }

    protected function register_controls() {
        $this->start_controls_section(
            'section_content',
            [
                'label' => __( 'Content Settings', 'kars' ),
            ]
        );

        $this->add_control(
            'directory_widget',
            [
                'label'   => __( 'Directory Section', 'kars' ),
                'type'    => Controls_Manager::SELECT,
                'default' => '',
                'options' => $this->get_directory_sections(),
            ]
        );

        $this->add_control(
            'show_header',
            [
                'label'         => __( 'Show Header?', 'kars' ),
                'type'          => Controls_Manager::SWITCHER,
                'label_on'      => __( 'Show', 'kars' ),
                'label_off'     => __( 'Hide', 'kars' ),
                'return_value'  => 'yes',
                'default'       => '',
            ]
        );

        $this->end_controls_section();


        kars_common_style_fields( $this, '01', 'Heading', '{{WRAPPER}} .directorist-card__header-text' );
        kars_common_style_fields( $this, '02', 'Label', '{{WRAPPER}} .directorist-single-info__label__text' );
        kars_common_style_fields( $this, '03', 'Value', '{{WRAPPER}} .directorist-single-info__value' );


         $this->start_controls_section(
            'section_style_box',
            [
                'label' => esc_html__( 'Box Style', 'plugin-textdomain' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        // Background (supports classic and gradient)
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'box_background',
                'label' => esc_html__( 'Background', 'plugin-textdomain' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .directorist-card',
            ]
        );

        // Border control
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'box_border',
                'label' => esc_html__( 'Border', 'plugin-textdomain' ),
                'selector' => '{{WRAPPER}} .directorist-card',
            ]
        );

        // Border radius (dimensions)
        $this->add_control(
            'box_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'plugin-textdomain' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .directorist-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Box shadow (group control)
        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'box_shadow',
                'label' => esc_html__( 'Box Shadow', 'plugin-textdomain' ),
                'selector' => '{{WRAPPER}} .directorist-card',
            ]
        );

        // Padding
        $this->add_responsive_control(
            'box_padding',
            [
                'label' => esc_html__( 'Padding', 'plugin-textdomain' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .directorist-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Margin
        $this->add_responsive_control(
            'box_margin',
            [
                'label' => esc_html__( 'Margin', 'plugin-textdomain' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .directorist-card' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Optional: width / max-width
        $this->add_responsive_control(
            'box_max_width',
            [
                'label' => esc_html__( 'Max Width', 'plugin-textdomain' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'vw' ],
                'range' => [
                    'px' => [ 'min' => 0, 'max' => 2000 ],
                    '%' => [ 'min' => 0, 'max' => 100 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .directorist-card' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function get_directory_sections() {
        // Default dropdown values
        $options = [
            '' => __( 'Select a section', 'kars' ),
        ];

        $post_id = get_the_ID();

        // Load single listing context
        if ( $post_id && function_exists( 'directorist_set_single_listing' ) ) {
            directorist_set_single_listing( $post_id );
        } elseif ( is_admin() && function_exists( 'directorist_set_single_listing' ) ) {
            $sample = get_posts( [
                'post_type'      => ATBDP_POST_TYPE,
                'posts_per_page' => 1,
                'post_status'    => 'publish'
            ] );
            if ( ! empty( $sample[0]->ID ) ) {
                directorist_set_single_listing( $sample[0]->ID );
            }
        }

        $listing = Directorist_Single_Listing::instance();

        if ( ! empty( $listing->content_data ) && is_array( $listing->content_data ) ) {
            foreach ( $listing->content_data as $section ) {
                if ( ! empty( $section['section_id'] ) && ! empty( $section['label'] ) ) {
                    $options[ $section['section_id'] ] = $section['label'];
                }
            }
        }

        return $options;
    }

    protected function render() {
        $settings   = $this->get_settings_for_display();
        $widget_key = isset( $settings['directory_widget'] ) ? $settings['directory_widget'] : '';

        $post_id = get_the_ID();

        // Load single listing context
        if ( $post_id && function_exists( 'directorist_set_single_listing' ) ) {
            directorist_set_single_listing( $post_id );
        } elseif ( is_admin() && function_exists( 'directorist_set_single_listing' ) ) {
            $sample = get_posts( [
                'post_type'      => ATBDP_POST_TYPE,
                'posts_per_page' => 1,
                'post_status'    => 'publish'
            ] );
            if ( ! empty( $sample[0]->ID ) ) {
                directorist_set_single_listing( $sample[0]->ID );
            }
        }

        $listing = Directorist_Single_Listing::instance();

        if ( ! empty( $settings['show_header'] ) ) {
            $listing->header_template();
        }

        if ( empty( $listing->content_data ) || ! is_array( $listing->content_data ) ) {
            echo '<p>' . esc_html__( 'No sections found.', 'kars' ) . '</p>';
            return;
        }

        // Show only selected section
        foreach ( $listing->content_data as $section ) {
            if ( isset( $section['section_id'] ) && (string) $section['section_id'] === (string) $widget_key ) {
                if ( is_callable( [ $listing, 'section_template' ] ) ) {
                    $listing->section_template( $section );
                }
                break;
            }
        }
    }
}
