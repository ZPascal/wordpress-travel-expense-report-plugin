<?php
/**
 * Renders the form template to stdout with minimal WordPress stubs (used by the e2e tests).
 *
 * @package TravelExpenseReport
 */

define( 'ABSPATH', '/' );

function ter_get_config( $key, $default_value = '' ) {
	if ( 'cost_center_list_url' === $key ) {
		return (string) getenv( 'TER_COST_CENTER_LIST_URL' );
	}
	return $default_value;
}
function esc_html( $s ) {
	return htmlspecialchars( $s );
}
function esc_attr( $s ) {
	return htmlspecialchars( $s );
}
function esc_html__( $s ) {
	return htmlspecialchars( $s );
}
function esc_attr__( $s ) {
	return htmlspecialchars( $s );
}
function esc_url( $s ) {
	return htmlspecialchars( $s );
}
function __( $s ) {
	return $s;
}
function ter_get_km_allowance_message() {
	return 'km allowance';
}
function ter_get_passenger_allowance_message() {
	return 'passenger allowance';
}

require dirname( __DIR__, 2 ) . '/templates/travel-expense-report-form.php';
