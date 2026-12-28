<?php
/**
 * Product taxonomy archives (category, caliber, firearm type, …) use the shop
 * listing; any other taxonomy keeps the news-style archive.
 *
 * @package mygun
 */

$mygun_tax_term = get_queried_object();

if ( $mygun_tax_term instanceof WP_Term && in_array( $mygun_tax_term->taxonomy, get_object_taxonomies( 'product' ), true ) ) {
	require get_template_directory() . '/templates/tpl-shop.php';
} else {
	require get_template_directory() . '/archive.php';
}
