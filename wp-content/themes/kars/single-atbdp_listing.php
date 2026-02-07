<?php
get_header();

if ( have_posts() ) :
    while ( have_posts() ) : the_post();

        // Elementor Template Support
        if ( did_action( 'elementor/theme/do_location', 'single' ) ) {
            // Elementor handles the template
            elementor_theme_do_location( 'single' );
        } else {
            // Manual fallback if Elementor isn't used
            ?>
            <div class="container">
                <h1><?php the_title(); ?></h1>

                <div class="listing-content">
                    <?php the_content(); ?>
                </div>

                <div class="listing-meta">
                    <p><strong>Address:</strong> <?php echo get_post_meta( get_the_ID(), '_address', true ); ?></p>
                    <p><strong>Phone:</strong> <?php echo get_post_meta( get_the_ID(), '_phone', true ); ?></p>
                    <p><strong>Email:</strong> <?php echo get_post_meta( get_the_ID(), '_email', true ); ?></p>
                    <!-- You can add more Directorist fields here -->
                </div>
            </div>
            <?php
        }

    endwhile;
endif;

get_footer();
