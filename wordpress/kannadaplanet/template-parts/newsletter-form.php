<?php
/**
 * Newsletter form. If a form action URL is set in the Customizer the form
 * posts there; otherwise the theme JS shows a thank-you message only.
 *
 * @package KannadaPlanet
 */

$kp_action = kp_opt( 'kp_newsletter_url' );
$kp_btn    = isset( $args['button'] ) ? $args['button'] : __( 'Subscribe', 'kannadaplanet' );
$kp_ph     = isset( $args['placeholder'] ) ? $args['placeholder'] : __( 'Your email', 'kannadaplanet' );
?>
<?php if ( $kp_action ) : ?>
	<form class="news-form" data-live="1" action="<?php echo esc_url( $kp_action ); ?>" method="post" target="_blank">
<?php else : ?>
	<form class="news-form">
<?php endif; ?>
	<input type="email" name="EMAIL" placeholder="<?php echo esc_attr( $kp_ph ); ?>" required aria-label="<?php esc_attr_e( 'Email', 'kannadaplanet' ); ?>" />
	<button type="submit" class="btn btn-solid"><?php echo esc_html( $kp_btn ); ?></button>
</form>
<p class="news-msg" role="status"></p>
