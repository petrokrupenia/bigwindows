<?php
/**
 * Title: Front Page
 * Slug: bigwindows/hidden-page-front
 * Template Types: front-page, home
 * Viewport width: 1440
 * Inserter: no
 *
 * @package WordPress
 * @subpackage Big_Windows
 * @since Big Windows 2.0
 */
?>
<!-- wp:template-part {"slug":"header","area":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","metadata":{"name":"<?php echo esc_html_x( 'Front Page Content', 'Name of the main content area group', 'bigwindows' ); ?>"},"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"default"}} -->
<main class="wp-block-group" style="margin-top:0;margin-bottom:0">

    <!-- wp:group {"align":"full","layout":{"type":"constrained"}} -->
    <div class="wp-block-group alignfull">
        <!-- wp:heading {"level":1,"align":"wide"} -->
        <h1 class="wp-block-heading alignwide">Hero-секция на всю ширину</h1>
        <!-- /wp:heading -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"align":"full","layout":{"type":"constrained"}} -->
    <div class="wp-block-group alignfull">
        <!-- wp:paragraph -->
        <p>Текстовый блок внизу страницы. Благодаря layout: constrained у родителя, этот параграф автоматически
            ограничен по ширине значением contentSize из theme.json.</p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","area":"footer","tagName":"footer"} /-->
