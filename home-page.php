<?php
/*
Template Name: Home Page
*/

get_header(); ?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">

        <?php
        // START: Page content itself
        if ( have_posts() ) :
            while ( have_posts() ) : the_post();
                ?>
                <div class="home-intro">
                    <?php the_content(); ?>
                </div>
                <?php
            endwhile;
        endif;
        ?>

        <hr>

        <!-- Latest Blog Posts Section -->
        <section class="latest-posts">
            <h2>Latest Blog Posts</h2>
            <?php
            $latest_posts = new WP_Query( array(
                'post_type'      => 'post',
                'posts_per_page' => 3, // Show 3 latest posts
            ) );

            if ( $latest_posts->have_posts() ) :
                while ( $latest_posts->have_posts() ) : $latest_posts->the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                        <header class="entry-header">
                            <h3 class="entry-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h3>
                        </header>
                        <div class="entry-summary">
                            <?php the_excerpt(); ?>
                        </div>
                    </article>
                <?php endwhile;
                wp_reset_postdata();
            else :
                echo '<p>No recent posts found.</p>';
            endif;
            ?>
        </section>

    </main><!-- #main -->
</div><!-- #primary -->

<?php get_sidebar(); ?>
<?php get_footer(); ?>
