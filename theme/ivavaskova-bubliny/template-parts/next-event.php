<?php
/**
 * Baner nejbližší akce na titulce hned pod menu: nejbližší termín z rezervací, na který se dá
 * přihlásit, s odkazem na rezervaci s předvybraným termínem (?termin=ID).
 * Bez volného termínu nebo bez modulu rezervací se nevypíše nic.
 */

defined( 'ABSPATH' ) || exit;

$ivb_next = function_exists( 'ekc_reservation_events' ) ? ekc_reservation_events( array( 'limit' => 1, 'available' => true ) ) : array();
$ivb_url  = ivb_booking_url();
if ( ! $ivb_next || '' === $ivb_url ) {
	return;
}
$ivb_next = $ivb_next[0];
$ivb_name = '' !== $ivb_next['label'] ? $ivb_next['label'] : 'Skupinová lekce';
?>
<aside class="next iso" aria-label="Nejbližší akce">
	<div class="wrap">
		<div class="bub next__in">
			<?php echo ivb_sun( 'next__sun' ); // phpcs:ignore WordPress.Security.EscapeOutput -- statické SVG ?>
			<p class="next__text">
				<span class="hand">Nejbližší akce</span>
				<b><?php echo esc_html( $ivb_name ); ?></b>
			</p>
			<p class="next__when">
				<b><?php echo esc_html( $ivb_next['day'] . ', ' . $ivb_next['time'] ); ?></b>
				<?php if ( '' !== $ivb_next['place'] ) : ?>
					<span><?php echo esc_html( $ivb_next['place'] ); ?></span>
				<?php endif; ?>
			</p>
			<a class="btn" href="<?php echo esc_url( add_query_arg( 'termin', (int) $ivb_next['id'], $ivb_url ) ); ?>">Rezervovat místo</a>
		</div>
	</div>
</aside>
