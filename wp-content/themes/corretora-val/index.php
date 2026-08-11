<?php
/**
 * index.php — Template fallback do tema.
 * Usado quando nenhum template mais específico é encontrado.
 */

get_header();
cv_get_part( 'header' );
?>

<main id="cv-main" class="cv-main" role="main">
    <div class="cv-container">

        <?php if ( have_posts() ) : ?>

            <div class="cv-posts-grid">
                <?php while ( have_posts() ) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class( 'cv-card' ); ?>>

                        <?php if ( has_post_thumbnail() ) : ?>
                            <a href="<?php the_permalink(); ?>" class="cv-card__thumb" tabindex="-1" aria-hidden="true">
                                <?php the_post_thumbnail( 'cv-card', [ 'loading' => 'lazy' ] ); ?>
                            </a>
                        <?php endif; ?>

                        <div class="cv-card__body">
                            <h2 class="cv-card__title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>
                            <div class="cv-card__excerpt">
                                <?php the_excerpt(); ?>
                            </div>
                            <a href="<?php the_permalink(); ?>" class="cv-btn cv-btn--ghost cv-btn--sm">
                                <?php esc_html_e( 'Leia mais', 'corretora-val' ); ?>
                            </a>
                        </div>

                    </article>
                <?php endwhile; ?>
            </div>

            <?php the_posts_navigation(); ?>

        <?php else : ?>

            <div class="cv-empty-state">
                <p><?php esc_html_e( 'Nenhum conteúdo encontrado.', 'corretora-val' ); ?></p>
            </div>

        <?php endif; ?>

    </div>
</main>

<?php
cv_get_part( 'footer' );
wp_footer();