<?php
/**
 * Services / scan tab.
 *
 * @package ConsentGate
 *
 * @var ConsentGate_Admin_Ui         $ui
 * @var array<string,mixed> $options
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals -- Template included from ConsentGate_Admin::render_page().

$services = ConsentGate_Services::all();
$cats     = array(
	'necessary'   => __( 'Necessary', 'wiedenroth-technologies-consentgate' ),
	'statistics'  => __( 'Statistics', 'wiedenroth-technologies-consentgate' ),
	'marketing'   => __( 'Marketing', 'wiedenroth-technologies-consentgate' ),
	'preferences' => __( 'Preferences', 'wiedenroth-technologies-consentgate' ),
);
?>

<div class="<?php echo esc_attr( $ui->cls( 'card' ) ); ?>">
	<?php
	$ui->heading(
		__( 'Scan the site', 'wiedenroth-technologies-consentgate' ),
		__( 'Opens every public page, plus saved content. You see which page is being checked and what was found there.', 'wiedenroth-technologies-consentgate' )
	);
	?>
	<p class="<?php echo esc_attr( $ui->cls( 'actions' ) ); ?>">
		<button type="button" class="<?php echo esc_attr( $ui->cls( 'btn', 'primary' ) ); ?>" data-cg-scan>
			<?php esc_html_e( 'Scan site', 'wiedenroth-technologies-consentgate' ); ?>
		</button>
	</p>
	<p class="<?php echo esc_attr( $ui->cls( 'field__help' ) ); ?>" data-cg-scan-status>
		<?php
		$scan_at = ConsentGate_Options::last_scan_at();
		if ( '' !== $scan_at ) {
			$scan_ts = strtotime( $scan_at );
			printf(
				/* translators: %s: datetime */
				esc_html__( 'Last scan: %s', 'wiedenroth-technologies-consentgate' ),
				esc_html( $scan_ts ? (string) wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $scan_ts ) : $scan_at )
			);
		} else {
			esc_html_e( 'No scan yet.', 'wiedenroth-technologies-consentgate' );
		}
		?>
	</p>
	<div class="consentgate-scan" data-cg-scan-live hidden>
		<p class="consentgate-scan__intro" data-cg-scan-intro></p>
		<p class="consentgate-scan__current" data-cg-scan-current></p>
		<p class="consentgate-scan__meta" data-cg-scan-meta></p>
		<div class="consentgate-scan__track" aria-hidden="true"><span data-cg-scan-bar></span></div>
		<ol class="consentgate-scan__list" data-cg-scan-list></ol>
	</div>
</div>

<div class="<?php echo esc_attr( $ui->cls( 'card' ) ); ?>">
	<?php $ui->heading( __( 'Detected services', 'wiedenroth-technologies-consentgate' ), __( 'Set the category and loading policy. Locked entries (WordPress, WooCommerce) stay necessary.', 'wiedenroth-technologies-consentgate' ) ); ?>
	<?php $ui->help( __( '“Load immediately” skips consent. Use it only for services that are truly necessary.', 'wiedenroth-technologies-consentgate' ) ); ?>

	<?php require CONSENTGATE_PLUGIN_DIR . 'includes/admin/views/partials/services-table.php'; ?>
</div>

<div class="<?php echo esc_attr( $ui->cls( 'card' ) ); ?>">
	<?php $ui->heading( __( 'Add a service manually', 'wiedenroth-technologies-consentgate' ), __( 'For scripts the scan does not recognize.', 'wiedenroth-technologies-consentgate' ) ); ?>
	<div class="<?php echo esc_attr( $ui->cls( 'field' ) ); ?>">
		<label class="<?php echo esc_attr( $ui->cls( 'field__label' ) ); ?>" for="cg-manual-name"><?php esc_html_e( 'Name', 'wiedenroth-technologies-consentgate' ); ?></label>
		<div class="<?php echo esc_attr( $ui->cls( 'field__control' ) ); ?>">
			<input type="text" class="<?php echo esc_attr( $ui->cls( 'input' ) ); ?>" id="cg-manual-name" />
		</div>
	</div>
	<div class="<?php echo esc_attr( $ui->cls( 'field' ) ); ?>">
		<label class="<?php echo esc_attr( $ui->cls( 'field__label' ) ); ?>" for="cg-manual-host"><?php esc_html_e( 'Host or URL', 'wiedenroth-technologies-consentgate' ); ?></label>
		<div class="<?php echo esc_attr( $ui->cls( 'field__control' ) ); ?>">
			<input type="text" class="<?php echo esc_attr( $ui->cls( 'input' ) ); ?>" id="cg-manual-host" placeholder="example.com" />
		</div>
	</div>
	<div class="<?php echo esc_attr( $ui->cls( 'field' ) ); ?>">
		<label class="<?php echo esc_attr( $ui->cls( 'field__label' ) ); ?>" for="cg-manual-cat"><?php esc_html_e( 'Category', 'wiedenroth-technologies-consentgate' ); ?></label>
		<div class="<?php echo esc_attr( $ui->cls( 'field__control' ) ); ?>">
			<select class="<?php echo esc_attr( $ui->cls( 'select' ) ); ?>" id="cg-manual-cat">
				<?php foreach ( $cats as $value => $label ) : ?>
					<?php if ( 'necessary' === $value ) { continue; } ?>
					<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>
	</div>
	<p class="<?php echo esc_attr( $ui->cls( 'actions' ) ); ?>">
		<button type="button" class="<?php echo esc_attr( $ui->cls( 'btn', 'secondary' ) ); ?>" data-cg-add-service>
			<?php esc_html_e( 'Add', 'wiedenroth-technologies-consentgate' ); ?>
		</button>
	</p>
</div>

<?php
$promo_href = add_query_arg(
	'url',
	home_url( '/' ),
	'https://wiedenroth.tech/tools/dsgvo-checker'
);
$ui->promo(
	__( 'Scan this site from the outside. The privacy checker on wiedenroth.tech inspects cookies, consent, trackers, and visible privacy gaps. Public pages only, about 20–40 seconds. Not legal advice.', 'wiedenroth-technologies-consentgate' ),
	$promo_href,
	__( 'Check page', 'wiedenroth-technologies-consentgate' )
);
?>
