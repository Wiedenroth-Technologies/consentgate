<?php
/**
 * Minimal bootstrap for ConsentGate unit tests (no WordPress DB).
 *
 * @package ConsentGate
 */

declare(strict_types=1);

define( 'ABSPATH', __DIR__ . '/' );
define( 'CONSENTGATE_VERSION', '0.0.0-test' );
define( 'CONSENTGATE_PLUGIN_FILE', dirname( __DIR__ ) . '/wiedenroth-technologies-consentgate.php' );
define( 'CONSENTGATE_PLUGIN_DIR', dirname( __DIR__ ) . '/' );
define( 'CONSENTGATE_PLUGIN_URL', 'https://example.com/wp-content/plugins/consentgate/' );
define( 'CONSENTGATE_PLUGIN_BASENAME', 'consentgate/wiedenroth-technologies-consentgate.php' );
define( 'CONSENTGATE_SLUG', 'wiedenroth-technologies-consentgate' );
define( 'CONSENTGATE_OPTION_KEY', 'consentgate_settings' );
define( 'CONSENTGATE_PRODUCT_URL', 'https://wiedenroth.tech/software/consentgate' );
define( 'CONSENTGATE_DB_VERSION', '1.2.0' );

require_once dirname( __DIR__ ) . '/vendor/autoload.php';
require_once dirname( __DIR__ ) . '/tests/wp-stubs.php';
require_once dirname( __DIR__ ) . '/includes/class-consentgate-autoloader.php';
ConsentGate_Autoloader::register();

// Context is loaded directly by the main plugin file in production.
require_once dirname( __DIR__ ) . '/includes/class-consentgate-context.php';
