<?php
/**
 * Consent logs tab.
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

$current_page = isset( $_GET['paged'] ) ? max( 1, (int) $_GET['paged'] ) : 1; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$search_query = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( (string) $_GET['s'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$data         = ConsentGate_Logs::page( $current_page, 50, $search_query );
$total        = (int) $data['total'];
$total_pages  = max( 1, (int) ceil( $total / 50 ) );
$export       = wp_nonce_url( admin_url( 'admin-post.php?action=consentgate_export_logs' ), 'consentgate_export_logs' );
$labels       = array(
	'accept_all' => __( 'Accepted all', 'wiedenroth-technologies-consentgate' ),
	'reject_all' => __( 'Rejected all', 'wiedenroth-technologies-consentgate' ),
	'custom'     => __( 'Selection', 'wiedenroth-technologies-consentgate' ),
);
?>

<div class="<?php echo esc_attr( $ui->cls( 'card', 'flush' ) ); ?>">
	<?php
	$ui->heading(
		__( 'Consents', 'wiedenroth-technologies-consentgate' ),
		__( 'Pseudonymous logs (visitor ID, decision, optional country). No IP addresses. Entries are not tied to a WordPress account.', 'wiedenroth-technologies-consentgate' )
	);
	?>

	<form method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>" class="<?php echo esc_attr( $ui->cls( 'toolbar' ) ); ?>">
		<input type="hidden" name="page" value="<?php echo esc_attr( CONSENTGATE_SLUG ); ?>" />
		<input type="hidden" name="tab" value="logs" />
		<div class="<?php echo esc_attr( $ui->cls( 'toolbar__fields' ) ); ?>">
			<?php
			$ui->search_field(
				's',
				$search_query,
				__( 'Suchen…', 'wiedenroth-technologies-consentgate' ),
				__( 'Suche', 'wiedenroth-technologies-consentgate' ),
				'cg-log-search'
			);
			?>
		</div>
		<div class="<?php echo esc_attr( $ui->cls( 'toolbar__actions' ) ); ?>">
			<?php $ui->button( __( 'Filter', 'wiedenroth-technologies-consentgate' ), 'primary', 'submit' ); ?>
			<?php $ui->button( __( 'Export CSV', 'wiedenroth-technologies-consentgate' ), 'secondary', 'button', $export ); ?>
		</div>
	</form>

	<div class="<?php echo esc_attr( $ui->cls( 'table-wrap' ) ); ?>">
		<table class="<?php echo esc_attr( $ui->cls( 'table' ) ); ?>">
			<thead>
				<tr>
					<th scope="col"><?php esc_html_e( 'Time', 'wiedenroth-technologies-consentgate' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Decision', 'wiedenroth-technologies-consentgate' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Categories', 'wiedenroth-technologies-consentgate' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Language', 'wiedenroth-technologies-consentgate' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Country', 'wiedenroth-technologies-consentgate' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Visitor', 'wiedenroth-technologies-consentgate' ); ?></th>
				</tr>
			</thead>
			<?php if ( $data['rows'] ) : ?>
				<tbody>
					<?php foreach ( $data['rows'] as $row ) : ?>
						<?php
						$cats = json_decode( (string) $row['categories'], true );
						$cats = is_array( $cats ) ? $cats : array();
						$on   = array();
						foreach (
							array(
								'statistics'  => 'S',
								'marketing'   => 'M',
								'preferences' => 'P',
							) as $k => $short
						) {
							if ( ! empty( $cats[ $k ] ) ) {
								$on[] = $short;
							}
						}
						$when       = ConsentGate_Admin::format_datetime( (string) ( $row['created_at'] ?? '' ) );
						$when_label = '' !== $when['display'] ? $when['display'] : '–';
						$when_title = $when['title'];
						$decision   = $labels[ $row['decision'] ] ?? (string) $row['decision'];
						?>
						<tr>
							<th scope="row">
								<span class="<?php echo esc_attr( $ui->cls( 'table__date' ) ); ?>"<?php echo '' !== $when_title ? ' title="' . esc_attr( $when_title ) . '"' : ''; ?>><?php echo esc_html( $when_label ); ?></span>
							</th>
							<td><?php echo esc_html( $decision ); ?></td>
							<td><?php echo esc_html( $on ? implode( ', ', $on ) : '–' ); ?></td>
							<td><?php echo esc_html( (string) $row['locale'] ); ?></td>
							<td><?php echo esc_html( (string) ( $row['ip_country'] ? $row['ip_country'] : '–' ) ); ?></td>
							<td><code><?php echo esc_html( (string) $row['visitor_id'] ); ?></code></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			<?php endif; ?>
		</table>
		<?php if ( ! $data['rows'] ) : ?>
			<?php $ui->empty_state( __( 'No consents stored yet.', 'wiedenroth-technologies-consentgate' ), __( 'Decisions appear here after visitors use the banner.', 'wiedenroth-technologies-consentgate' ) ); ?>
		<?php endif; ?>
	</div>
	<?php
	if ( $data['rows'] ) {
		echo '<div class="consentgate-table-footer">';
		$ui->pagination(
			$current_page,
			$total_pages,
			$total,
			50,
			array(
				'base' => add_query_arg(
					array(
						'page'  => CONSENTGATE_SLUG,
						'tab'   => 'logs',
						's'     => $search_query,
						'paged' => '%#%',
					),
					admin_url( 'admin.php' )
				),
			)
		);
		echo '</div>';
	}
	?>
</div>
