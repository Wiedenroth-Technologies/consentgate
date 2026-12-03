<?php
/**
 * Detected-services table, shared by Services and Setup.
 *
 * Expects a flush card parent. Outputs table-wrap (+ dialogs).
 *
 * @package ConsentGate
 *
 * @var ConsentGate_Admin_Ui $ui
 * @var array<int, array<string, mixed>> $services
 * @var array<string, mixed> $options
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals -- Template included from an admin view.

$google_advanced = (bool) ( $options['google_advanced_consent_mode'] ?? false );
$has_google_ads  = false;
$cats            = array(
	'necessary'   => __( 'Necessary', 'wiedenroth-technologies-consentgate' ),
	'statistics'  => __( 'Statistics', 'wiedenroth-technologies-consentgate' ),
	'marketing'   => __( 'Marketing', 'wiedenroth-technologies-consentgate' ),
	'preferences' => __( 'Preferences', 'wiedenroth-technologies-consentgate' ),
);

foreach ( $services as $service_row ) {
	if ( 'google_ads' === ( $service_row['service_key'] ?? '' ) ) {
		$has_google_ads = true;
		break;
	}
}
?>

<div class="<?php echo esc_attr( $ui->cls( 'table-wrap' ) ); ?>">
	<table class="<?php echo esc_attr( $ui->cls( 'table' ) ); ?>">
		<thead>
			<tr>
				<th scope="col"><?php esc_html_e( 'Service', 'wiedenroth-technologies-consentgate' ); ?></th>
				<th scope="col"><?php esc_html_e( 'Source', 'wiedenroth-technologies-consentgate' ); ?></th>
				<th scope="col"><?php esc_html_e( 'Category', 'wiedenroth-technologies-consentgate' ); ?></th>
				<th scope="col"><?php esc_html_e( 'Load', 'wiedenroth-technologies-consentgate' ); ?></th>
				<th scope="col"><?php esc_html_e( 'In the banner', 'wiedenroth-technologies-consentgate' ); ?></th>
				<th scope="col"><span class="screen-reader-text"><?php esc_html_e( 'Actions', 'wiedenroth-technologies-consentgate' ); ?></span></th>
			</tr>
		</thead>
		<?php if ( $services ) : ?>
			<tbody>
				<?php foreach ( $services as $row ) : ?>
					<?php
					$locked      = ! empty( $row['locked'] );
					$is_ads      = 'google_ads' === ( $row['service_key'] ?? '' );
					$found_on    = ConsentGate_Services::locations( $row );
					$found_count = (int) $found_on['count'];
					$found_pages = $found_count > 3 ? array() : $found_on['pages'];
					$locale_tag  = ConsentGate_Options::locale_from_tag( determine_locale() );
					$found_label = ConsentGate_Catalog::label( (string) $row['service_key'], (string) $row['name'], '' !== $locale_tag ? $locale_tag : 'en' );
					$evidence    = '';
					if ( ! empty( $row['evidence'] ) ) {
						$evidence = ConsentGate_Services::localize_saved_content_label( (string) $row['evidence'] );
						$evidence = wp_trim_words( $evidence, 12 );
					}
					?>
					<tr data-cg-service="<?php echo esc_attr( (string) $row['service_key'] ); ?>">
						<th scope="row">
							<span class="<?php echo esc_attr( $ui->cls( 'table__primary' ) ); ?>">
								<?php echo esc_html( $found_label ); ?>
								<?php if ( $is_ads ) : ?>
									<span data-cg-cm-badge <?php echo $google_advanced ? '' : 'hidden'; ?>>
										<?php $ui->badge( 'ok', 'CM v2' ); ?>
									</span>
								<?php endif; ?>
							</span>
							<?php if ( '' !== $evidence ) : ?>
								<span class="<?php echo esc_attr( $ui->cls( 'table__desc' ) ); ?>"><?php echo esc_html( $evidence ); ?></span>
							<?php endif; ?>
						</th>
						<td><?php echo esc_html( (string) $row['source'] ); ?></td>
						<td>
							<select class="<?php echo esc_attr( $ui->cls( 'select' ) ); ?>" data-cg-field="category" <?php disabled( $locked ); ?>>
								<?php foreach ( $cats as $value => $label ) : ?>
									<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $row['category'], $value ); ?>><?php echo esc_html( $label ); ?></option>
								<?php endforeach; ?>
							</select>
						</td>
						<td>
							<select class="<?php echo esc_attr( $ui->cls( 'select' ) ); ?>" data-cg-field="policy" <?php disabled( $locked ); ?>>
								<option value="with_consent" <?php selected( $row['policy'], 'with_consent' ); ?>><?php esc_html_e( 'Only after consent', 'wiedenroth-technologies-consentgate' ); ?></option>
								<option value="without_consent" <?php selected( $row['policy'], 'without_consent' ); ?>><?php esc_html_e( 'Load immediately', 'wiedenroth-technologies-consentgate' ); ?></option>
							</select>
						</td>
						<td>
							<input type="checkbox" data-cg-field="included" <?php checked( ! empty( $row['included'] ) ); ?> <?php disabled( $locked ); ?> />
						</td>
						<td>
							<div class="<?php echo esc_attr( $ui->cls( 'table__actions' ) ); ?>">
								<button
									type="button"
									class="<?php echo esc_attr( $ui->cls( 'table__action' ) ); ?>"
									data-cg-found
									data-cg-found-name="<?php echo esc_attr( $found_label ); ?>"
									data-cg-found-count="<?php echo esc_attr( (string) $found_count ); ?>"
									data-cg-found-pages="<?php echo esc_attr( (string) wp_json_encode( $found_pages ) ); ?>"
								>
									<?php esc_html_e( 'Where', 'wiedenroth-technologies-consentgate' ); ?>
								</button>
								<?php if ( $is_ads ) : ?>
									<button
										type="button"
										class="<?php echo esc_attr( $ui->cls( 'table__action' ) ); ?>"
										data-cg-google-settings
									>
										<?php esc_html_e( 'Consent Mode', 'wiedenroth-technologies-consentgate' ); ?>
									</button>
								<?php endif; ?>
							</div>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		<?php endif; ?>
	</table>
	<?php if ( ! $services ) : ?>
		<?php $ui->empty_state( __( 'No services yet.', 'wiedenroth-technologies-consentgate' ), __( 'Scan the site to detect trackers and scripts.', 'wiedenroth-technologies-consentgate' ) ); ?>
	<?php endif; ?>
</div>

<?php if ( $has_google_ads ) : ?>
	<dialog class="<?php echo esc_attr( $ui->cls( 'dialog' ) ); ?>" id="cg-google-consent" data-cg-google-modal>
		<div class="<?php echo esc_attr( $ui->cls( 'dialog__panel' ) ); ?>" data-cg-google-panel>
			<div class="<?php echo esc_attr( $ui->cls( 'dialog__head' ) ); ?>">
				<div>
					<h2 class="<?php echo esc_attr( $ui->cls( 'dialog__title' ) ); ?>"><?php esc_html_e( 'Google Consent Mode v2', 'wiedenroth-technologies-consentgate' ); ?></h2>
				</div>
				<button type="button" class="<?php echo esc_attr( $ui->cls( 'dialog__close' ) ); ?>" data-cg-google-close aria-label="<?php esc_attr_e( 'Close', 'wiedenroth-technologies-consentgate' ); ?>">&times;</button>
			</div>
			<div class="<?php echo esc_attr( $ui->cls( 'dialog__body' ) ); ?>">
				<p class="<?php echo esc_attr( $ui->cls( 'dialog__text' ) ); ?>">
					<?php esc_html_e( 'Default: Google loads only after consent. Advanced loads the tag earlier without ads cookies — Google receives only cookieless pings. After “Accept”, real conversions are sent to Ads. Legally disputed in Germany.', 'wiedenroth-technologies-consentgate' ); ?>
				</p>
				<?php
				$ui->toggle(
					'consentgate_google_advanced_draft',
					$google_advanced,
					__( 'Enable advanced mode', 'wiedenroth-technologies-consentgate' ),
					'cg-google-advanced'
				);
				$ui->help( __( 'Optional — only if you explicitly want this.', 'wiedenroth-technologies-consentgate' ) );
				?>
			</div>
			<div class="<?php echo esc_attr( $ui->cls( 'dialog__footer' ) ); ?>">
				<button type="button" class="<?php echo esc_attr( $ui->cls( 'btn', 'primary' ) ); ?>" data-cg-google-done>
					<?php esc_html_e( 'Done', 'wiedenroth-technologies-consentgate' ); ?>
				</button>
			</div>
		</div>
	</dialog>
<?php endif; ?>

<?php if ( $services ) : ?>
	<dialog class="<?php echo esc_attr( $ui->cls( 'dialog' ) ); ?>" id="cg-found-on" data-cg-found-dialog>
		<div class="<?php echo esc_attr( $ui->cls( 'dialog__panel' ) ); ?>">
			<div class="<?php echo esc_attr( $ui->cls( 'dialog__head' ) ); ?>">
				<div>
					<h2 class="<?php echo esc_attr( $ui->cls( 'dialog__title' ) ); ?>" data-cg-found-title></h2>
				</div>
				<button type="button" class="<?php echo esc_attr( $ui->cls( 'dialog__close' ) ); ?>" data-cg-found-close aria-label="<?php esc_attr_e( 'Close', 'wiedenroth-technologies-consentgate' ); ?>">&times;</button>
			</div>
			<div class="<?php echo esc_attr( $ui->cls( 'dialog__body' ) ); ?>">
				<p class="<?php echo esc_attr( $ui->cls( 'dialog__text' ) ); ?>" data-cg-found-summary></p>
				<ul class="consentgate-found-list" data-cg-found-list hidden></ul>
			</div>
		</div>
	</dialog>
<?php endif; ?>
