<?php
/**
 * Sidebar Template
 *
 * @package Justice_Distinction
 */

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
    return;
}
?>

<aside class="sidebar space-y-8">
    <?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
