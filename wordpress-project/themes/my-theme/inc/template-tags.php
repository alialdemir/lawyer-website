<?php
/**
 * Custom Template Tags
 *
 * @package Justice_Distinction
 */

if ( ! class_exists( 'JD_Primary_Walker' ) ) {
    class JD_Primary_Walker extends Walker_Nav_Menu {
        public function start_lvl( &$output, $depth = 0, $args = array() ) {
            $output .= '';
        }
        public function end_lvl( &$output, $depth = 0, $args = array() ) {
            $output .= '';
        }
        public function start_el( &$output, $item, $depth = 0, $args = array(), $id = 0 ) {
            $is_current = in_array( 'current-menu-item', (array) $item->classes );
            $class = 'text-on-surface hover:text-secondary transition-colors duration-300 font-headline-sm text-[16px]';
            if ( $is_current ) {
                $class = 'text-secondary font-bold border-b-2 border-secondary pb-1 font-headline-sm text-[16px]';
            }
            $output .= '<a class="' . esc_attr( $class ) . '" href="' . esc_url( $item->url ) . '">' . esc_html( $item->title ) . '</a>';
        }
        public function end_el( &$output, $item, $depth = 0, $args = array() ) {
            $output .= '';
        }
    }
}

if ( ! function_exists( 'jd_fallback_primary_menu' ) ) :
    function jd_fallback_primary_menu() {
        ?>
        <a class="text-on-surface hover:text-secondary transition-colors duration-300 font-headline-sm text-[16px] <?php echo is_front_page() ? 'text-secondary font-bold border-b-2 border-secondary pb-1' : ''; ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Anasayfa', 'justice-distinction' ); ?></a>
        <a class="text-on-surface hover:text-secondary transition-colors duration-300 font-headline-sm text-[16px] <?php echo is_page( 'about' ) ? 'text-secondary font-bold border-b-2 border-secondary pb-1' : ''; ?>" href="<?php echo esc_url( home_url( '/about' ) ); ?>"><?php esc_html_e( 'Kurumsal', 'justice-distinction' ); ?></a>
        <a class="text-on-surface hover:text-secondary transition-colors duration-300 font-headline-sm text-[16px] <?php echo is_page( 'services' ) ? 'text-secondary font-bold border-b-2 border-secondary pb-1' : ''; ?>" href="<?php echo esc_url( home_url( '/services' ) ); ?>"><?php esc_html_e( 'Çalışma Alanlarımız', 'justice-distinction' ); ?></a>
        <a class="text-on-surface hover:text-secondary transition-colors duration-300 font-headline-sm text-[16px] <?php echo is_page( 'contact' ) ? 'text-secondary font-bold border-b-2 border-secondary pb-1' : ''; ?>" href="<?php echo esc_url( home_url( '/contact' ) ); ?>"><?php esc_html_e( 'İletişim', 'justice-distinction' ); ?></a>
        <?php
    }
endif;

if ( ! function_exists( 'jd_pagination' ) ) :
    function jd_pagination() {
        global $wp_query;
        $big = 999999999;
        $pages = paginate_links( array(
            'base'      => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
            'format'    => '?paged=%#%',
            'current'   => max( 1, get_query_var( 'paged' ) ),
            'total'     => $wp_query->max_num_pages,
            'type'      => 'array',
            'prev_text' => '<span class="material-symbols-outlined">arrow_back</span>',
            'next_text' => '<span class="material-symbols-outlined">arrow_forward</span>',
        ) );

        if ( is_array( $pages ) ) {
            echo '<div class="flex justify-center gap-2 mt-16">';
            foreach ( $pages as $page ) {
                echo '<span class="px-4 py-2 border border-outline-variant rounded font-label-caps hover:bg-secondary hover:text-white hover:border-secondary transition-colors">' . $page . '</span>';
            }
            echo '</div>';
        }
    }
endif;
