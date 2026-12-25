<?php
/**
 * Bons cadeaux : demandés en ligne, encaissés par le centre, puis émis depuis l'administration.
 *
 * @package Elysea
 */

defined( 'ABSPATH' ) || exit;

function elysea_vouchers_open(): bool {
	return elysea_opt( 'vouchers' ) && ! elysea_preopening();
}

/** Attribue un code et une échéance, puis renvoie le code. */
function elysea_issue_voucher( int $id ): string {
	$code = (string) get_post_meta( $id, '_dem_code', true );
	if ( $code ) {
		return $code;
	}
	// 12 signes sans caractères ambigus : impossible à deviner.
	$letters = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';
	for ( $i = 0; $i < 12; $i++ ) {
		$code .= ( $i && 0 === $i % 4 ? '-' : '' ) . $letters[ random_int( 0, strlen( $letters ) - 1 ) ];
	}
	$months = max( 1, (int) elysea_opt( 'voucher_months' ) );
	update_post_meta( $id, '_dem_code', $code );
	update_post_meta( $id, '_dem_expire', current_datetime()->modify( "+$months months" )->format( 'Y-m-d' ) );
	// Le code devient trouvable dans la recherche des demandes.
	remove_action( 'save_post_demandes', 'elysea_save_request' );
	wp_update_post( array( 'ID' => $id, 'post_content' => $code ) );
	return $code;
}

function elysea_voucher_url( string $code ): string {
	return add_query_arg( 'bon', $code, home_url( '/' ) );
}

/** Valeur du bon : montant ou soin. */
function elysea_voucher_value( int $id ): string {
	$service = (int) get_post_meta( $id, '_dem_soin', true );
	if ( ! $service ) {
		return elysea_price( get_post_meta( $id, '_dem_montant', true ) );
	}
	return implode( ', ', array_filter( array( get_post_field( 'post_title', $service, 'raw' ), (string) get_post_meta( $id, '_dem_formule', true ) ) ) );
}

function elysea_voucher_find( string $code ): int {
	if ( ! preg_match( '/^[A-Z2-9]{4}-[A-Z2-9]{4}-[A-Z2-9]{4}$/', $code ) ) {
		return 0;
	}
	$ids = get_posts( array( 'post_type' => 'demandes', 'post_status' => 'private', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_dem_code', 'meta_value' => $code ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	return $ids ? (int) $ids[0] : 0;
}

/** Page imprimable du bon, ouverte par son code. */
add_action(
	'template_redirect',
	static function () {
		if ( ! isset( $_GET['bon'] ) || ! is_string( $_GET['bon'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		$id   = elysea_voucher_find( strtoupper( sanitize_text_field( wp_unslash( $_GET['bon'] ) ) ) ); // phpcs:ignore WordPress.Security.NonceVerification
		$get  = static fn( $key ) => (string) get_post_meta( $id, '_dem_' . $key, true );
		if ( ! $id || ! in_array( $get( 'statut' ), array( 'confirmee', 'terminee' ), true ) ) {
			wp_die( esc_html__( 'Ce bon cadeau est introuvable. Vérifiez le lien reçu par e-mail.', 'elysea-core' ), '', array( 'response' => 404 ) );
		}
		nocache_headers();
		header( 'X-Robots-Tag: noindex, nofollow' );
		header( 'Referrer-Policy: no-referrer' );
		switch_to_locale( $get( 'locale' ) ?: get_locale() );
		$used = 'terminee' === $get( 'statut' );
		$late = $get( 'expire' ) < wp_date( 'Y-m-d' );
		?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex, nofollow">
	<title><?php echo esc_html( __( 'Bon cadeau', 'elysea-core' ) . ' | ' . elysea_opt( 'name' ) ); ?></title>
	<style><?php echo wp_strip_all_tags( wp_get_global_stylesheet() ); // phpcs:ignore WordPress.Security.EscapeOutput ?></style>
	<?php wp_print_font_faces(); ?>
	<link rel="stylesheet" href="<?php echo esc_url( get_theme_file_uri( 'assets/css/theme.css' ) ); ?>">
</head>
<body class="bon-page">
	<main class="bon ecrin">
		<p class="bon__centre"><?php echo esc_html( elysea_opt( 'name' ) ); ?></p>
		<h1><?php esc_html_e( 'Bon cadeau', 'elysea-core' ); ?></h1>
		<?php if ( $used || $late ) : ?>
			<p class="form__alert"><?php echo esc_html( $used ? __( 'Ce bon a déjà été utilisé.', 'elysea-core' ) : __( 'Ce bon n’est plus valable.', 'elysea-core' ) ); ?></p>
		<?php endif; ?>
		<p class="bon__valeur"><?php echo esc_html( elysea_voucher_value( $id ) ); ?></p>
		<?php if ( $get( 'beneficiaire' ) ) : ?>
			<?php /* translators: %s: nom */ ?>
			<p><?php echo esc_html( sprintf( __( 'Pour %s', 'elysea-core' ), $get( 'beneficiaire' ) ) ); ?></p>
		<?php endif; ?>
		<?php if ( $get( 'message' ) ) : ?>
			<blockquote><?php echo nl2br( esc_html( $get( 'message' ) ) ); ?></blockquote>
		<?php endif; ?>
		<?php /* translators: %s: nom */ ?>
		<p><?php echo esc_html( sprintf( __( 'De la part de %s', 'elysea-core' ), get_post_field( 'post_title', $id, 'raw' ) ) ); ?></p>
		<dl class="hours">
			<div><dt><?php esc_html_e( 'Code', 'elysea-core' ); ?></dt><dd><?php echo esc_html( $get( 'code' ) ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Valable jusqu’au', 'elysea-core' ); ?></dt><dd><?php echo esc_html( wp_date( 'j F Y', strtotime( $get( 'expire' ) . ' 12:00' ) ) ); ?></dd></div>
		</dl>
		<p class="note"><?php echo esc_html( implode( ', ', array_filter( array_merge( elysea_address_lines(), array( elysea_opt( 'phone' ) ) ) ) ) ); ?>. <?php esc_html_e( 'À présenter lors du rendez-vous.', 'elysea-core' ); ?></p>
	</main>
	<p class="bon__print"><button type="button" class="button" onclick="print()"><?php esc_html_e( 'Imprimer', 'elysea-core' ); ?></button></p>
</body>
</html>
		<?php
		exit;
	},
	2
);
