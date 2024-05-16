<?php
/**
 * Template Name: Flexible Content
 * 
 * Template for displaying a page using the flexible template builder.
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

$flexible_content = get_field( 'flexible_content' );

get_header();
?>

<div class="content-wrapper" id="page-wrapper">
	<div id="content" tabindex="-1">

		<div class="row">

			<main class="site-main" id="main">

			<?php
				if ( $flexible_content ) :
					
					foreach ( $flexible_content as $index => $component ) : the_row();

						$component_name    = str_replace( '_', '-', $component['acf_fc_layout'] );

						get_template_part( 
							"component-parts/{$component_name}", 
							'', 
							array( 
								'acf-field'  => $component,
								'page-id'    => get_the_ID(),
								'unique-key' => $index,
							),
						);
						
					endforeach;
					
				endif;
				?>

			</main><!-- #main -->

		</div><!-- .row -->

	</div><!-- #content -->

</div><!-- #page-wrapper -->

<?php
get_footer();
