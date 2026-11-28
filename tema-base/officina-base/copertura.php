<?php
/**
 * Pagina «presto online». La stampa officina_mostra_copertura() (inc/copertura.php):
 * il contenuto è la parte `presto-online`, già generata in $officina_parte.
 *
 * @package officina-base
 */

defined( 'ABSPATH' ) || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php echo $officina_parte; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML dei blocchi. ?>
<?php wp_footer(); ?>
</body>
</html>
