<?php
/**
 * Help tab.
 *
 * @package ConsentGate
 *
 * @var ConsentGate_Admin_Ui $ui
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$contact_url = 'https://wiedenroth.tech/kontakt';
?>
<div class="<?php echo esc_attr( $ui->cls( 'card' ) ); ?>">
	<?php
	$ui->heading(
		__( 'How Wiedenroth Technologies ConsentGate works', 'wiedenroth-technologies-consentgate' ),
		__( 'Non-essential scripts load only after explicit consent. Google Consent Mode v2 stays on.', 'wiedenroth-technologies-consentgate' )
	);
	?>
	<ol class="<?php echo esc_attr( $ui->cls( 'steps' ) ); ?>">
		<li class="<?php echo esc_attr( $ui->cls( 'step' ) ); ?>"><?php esc_html_e( 'The first time: setup with a site scan, then optional “Support us”.', 'wiedenroth-technologies-consentgate' ); ?></li>
		<li class="<?php echo esc_attr( $ui->cls( 'step' ) ); ?>"><?php esc_html_e( 'Check categories under Services.', 'wiedenroth-technologies-consentgate' ); ?></li>
		<li class="<?php echo esc_attr( $ui->cls( 'step' ) ); ?>"><?php esc_html_e( 'Style the banner and save.', 'wiedenroth-technologies-consentgate' ); ?></li>
		<li class="<?php echo esc_attr( $ui->cls( 'step' ) ); ?>"><?php esc_html_e( 'Add detected services to the privacy policy.', 'wiedenroth-technologies-consentgate' ); ?></li>
		<li class="<?php echo esc_attr( $ui->cls( 'step' ) ); ?>"><?php esc_html_e( 'Mark your own theme scripts with the gate pattern.', 'wiedenroth-technologies-consentgate' ); ?></li>
	</ol>
</div>

<div class="<?php echo esc_attr( $ui->cls( 'card', 'flush' ) ); ?>">
	<?php $ui->heading( __( 'Categories', 'wiedenroth-technologies-consentgate' ), __( 'Necessary is always on. The other categories follow consent.', 'wiedenroth-technologies-consentgate' ) ); ?>
	<div class="<?php echo esc_attr( $ui->cls( 'table-wrap' ) ); ?>">
		<table class="<?php echo esc_attr( $ui->cls( 'table' ) ); ?>">
			<thead>
				<tr>
					<th scope="col"><?php esc_html_e( 'Category', 'wiedenroth-technologies-consentgate' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Beispiele', 'wiedenroth-technologies-consentgate' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<th scope="row"><span class="<?php echo esc_attr( $ui->cls( 'table__primary' ) ); ?>"><?php esc_html_e( 'Necessary', 'wiedenroth-technologies-consentgate' ); ?></span></th>
					<td><?php esc_html_e( 'Session, security, consent, WooCommerce cart.', 'wiedenroth-technologies-consentgate' ); ?></td>
				</tr>
				<tr>
					<th scope="row"><span class="<?php echo esc_attr( $ui->cls( 'table__primary' ) ); ?>"><?php esc_html_e( 'Statistics', 'wiedenroth-technologies-consentgate' ); ?></span></th>
					<td><?php esc_html_e( 'for example Google Analytics, Matomo, Clarity.', 'wiedenroth-technologies-consentgate' ); ?></td>
				</tr>
				<tr>
					<th scope="row"><span class="<?php echo esc_attr( $ui->cls( 'table__primary' ) ); ?>"><?php esc_html_e( 'Marketing', 'wiedenroth-technologies-consentgate' ); ?></span></th>
					<td><?php esc_html_e( 'for example Google Ads, Meta Pixel, TikTok.', 'wiedenroth-technologies-consentgate' ); ?></td>
				</tr>
				<tr>
					<th scope="row"><span class="<?php echo esc_attr( $ui->cls( 'table__primary' ) ); ?>"><?php esc_html_e( 'Preferences', 'wiedenroth-technologies-consentgate' ); ?></span></th>
					<td><?php esc_html_e( 'optional comfort settings.', 'wiedenroth-technologies-consentgate' ); ?></td>
				</tr>
			</tbody>
		</table>
	</div>
</div>

<div class="<?php echo esc_attr( $ui->cls( 'card' ) ); ?>">
	<?php
	$ui->heading(
		__( 'Für Entwickler', 'wiedenroth-technologies-consentgate' ),
		__( 'Steuere deine eigenen Skripte und öffne das Banner erneut.', 'wiedenroth-technologies-consentgate' )
	);
	?>

	<div class="<?php echo esc_attr( $ui->cls( 'block' ) ); ?>">
		<h3 class="<?php echo esc_attr( $ui->cls( 'card__section' ) ); ?>"><?php esc_html_e( 'Gate theme scripts', 'wiedenroth-technologies-consentgate' ); ?></h3>
		<p class="<?php echo esc_attr( $ui->cls( 'card__text' ) ); ?>"><?php esc_html_e( 'For pixels that do not come from plugins.', 'wiedenroth-technologies-consentgate' ); ?></p>
		<pre class="<?php echo esc_attr( $ui->cls( 'snippet' ) ); ?>" data-wt-copy>&lt;script type="text/plain" data-consent-gate="marketing" src="https://example.com/pixel.js"&gt;&lt;/script&gt;

&lt;script type="text/plain" data-consent-gate="statistics"&gt;
	// bisheriges Inline-Snippet
&lt;/script&gt;</pre>
		<?php $ui->help( __( 'Categories: necessary, statistics, marketing, preferences.', 'wiedenroth-technologies-consentgate' ) ); ?>
	</div>

	<div class="<?php echo esc_attr( $ui->cls( 'block' ) ); ?>">
		<h3 class="<?php echo esc_attr( $ui->cls( 'card__section' ) ); ?>"><?php esc_html_e( 'Reopen the banner', 'wiedenroth-technologies-consentgate' ); ?></h3>
		<p class="<?php echo esc_attr( $ui->cls( 'card__text' ) ); ?>"><?php esc_html_e( 'Cookie icon or menu link.', 'wiedenroth-technologies-consentgate' ); ?></p>
		<p><?php esc_html_e( 'The cookie icon at the bottom of the screen can be turned off under Banner. Add “Cookie settings” to a WordPress menu instead: under Appearance → Menus (ConsentGate box) or in the Navigation block in the site editor.', 'wiedenroth-technologies-consentgate' ); ?></p>
		<p><?php esc_html_e( 'A custom link to #consentgate also opens the banner.', 'wiedenroth-technologies-consentgate' ); ?></p>
		<pre class="<?php echo esc_attr( $ui->cls( 'snippet' ) ); ?>" data-wt-copy>&lt;a href="#consentgate"&gt;Cookie-Einstellungen&lt;/a&gt;</pre>
		<p><?php esc_html_e( 'Public API: window.ConsentGate.open(), acceptAll(), rejectAll().', 'wiedenroth-technologies-consentgate' ); ?></p>
	</div>

	<div class="<?php echo esc_attr( $ui->cls( 'block' ) ); ?>">
		<h3 class="<?php echo esc_attr( $ui->cls( 'card__section' ) ); ?>"><?php esc_html_e( 'WP Consent API', 'wiedenroth-technologies-consentgate' ); ?></h3>
		<p class="<?php echo esc_attr( $ui->cls( 'card__text' ) ); ?>"><?php esc_html_e( 'Other plugins can read the same categories.', 'wiedenroth-technologies-consentgate' ); ?></p>
		<p><?php esc_html_e( 'Wiedenroth Technologies ConsentGate sets functional, statistics, marketing, and preferences (opt-in). If the “WP Consent API” plugin is active, Wiedenroth Technologies ConsentGate registers as a CMP.', 'wiedenroth-technologies-consentgate' ); ?></p>
	</div>
</div>

<div class="<?php echo esc_attr( $ui->cls( 'card' ) ); ?>">
	<?php $ui->heading( __( 'Gut zu wissen', 'wiedenroth-technologies-consentgate' ) ); ?>

	<div class="<?php echo esc_attr( $ui->cls( 'block' ) ); ?>">
		<h3 class="<?php echo esc_attr( $ui->cls( 'card__section' ) ); ?>"><?php esc_html_e( 'WooCommerce', 'wiedenroth-technologies-consentgate' ); ?></h3>
		<p><?php esc_html_e( 'Shop features stay usable.', 'wiedenroth-technologies-consentgate' ); ?></p>
		<p><?php esc_html_e( 'Cart, checkout, and session cookies are not blocked. Trackers from Woo extensions (Meta, Google Ads, Klaviyo, and others) follow consent.', 'wiedenroth-technologies-consentgate' ); ?></p>
	</div>

	<div class="<?php echo esc_attr( $ui->cls( 'block' ) ); ?>">
		<h3 class="<?php echo esc_attr( $ui->cls( 'card__section' ) ); ?>"><?php esc_html_e( 'Note', 'wiedenroth-technologies-consentgate' ); ?></h3>
		<p><?php esc_html_e( 'A technical tool, not legal advice.', 'wiedenroth-technologies-consentgate' ); ?></p>
		<p><?php esc_html_e( 'Wiedenroth Technologies ConsentGate implements technical measures (banner, blocking, log). It is not legal advice and does not replace a reviewed privacy policy. IAB TCF is not included.', 'wiedenroth-technologies-consentgate' ); ?></p>
	</div>
</div>

<div class="<?php echo esc_attr( $ui->cls( 'card' ) ); ?>">
	<?php
	$ui->heading(
		__( 'Setup', 'wiedenroth-technologies-consentgate' ),
		__( 'Run the site scan and the “Support us” step again.', 'wiedenroth-technologies-consentgate' )
	);
	?>
	<p><?php esc_html_e( 'Scan results and banner texts stay in place. You then choose again whether the ConsentGate note appears in the banner.', 'wiedenroth-technologies-consentgate' ); ?></p>
	<div class="<?php echo esc_attr( $ui->cls( 'actions' ) ); ?>">
		<?php ConsentGate_Admin::restart_setup_form( $ui ); ?>
	</div>
</div>

<div class="<?php echo esc_attr( $ui->cls( 'card' ) ); ?>">
	<?php
	$ui->heading(
		__( 'Noch Fragen?', 'wiedenroth-technologies-consentgate' ),
		__( 'Schreib uns, wenn du Hilfe bei der Einrichtung brauchst oder etwas nicht wie erwartet funktioniert.', 'wiedenroth-technologies-consentgate' )
	);
	?>
	<div class="<?php echo esc_attr( $ui->cls( 'actions' ) ); ?>">
		<a
			class="<?php echo esc_attr( $ui->cls( 'btn', 'secondary' ) ); ?>"
			href="<?php echo esc_url( $contact_url ); ?>"
			target="_blank"
			rel="noopener noreferrer"
		>
			<?php esc_html_e( 'Kontakt aufnehmen', 'wiedenroth-technologies-consentgate' ); ?>
		</a>
	</div>
</div>
