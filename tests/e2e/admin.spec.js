/**
 * WP-Admin ConsentGate settings page E2E.
 */

const { test, expect } = require( '@playwright/test' );
const {
	ensurePermalinks,
	prepareConsentGate,
	setUserPassword,
	DEFAULT_BASE_URL,
} = require( './helpers/wp' );

const ADMIN_USER = 'admin';
const ADMIN_PASS = 'e2e-admin-pass';
const SETTINGS_PATH =
	'/wp-admin/admin.php?page=wiedenroth-technologies-consentgate';

test.describe.configure( { mode: 'serial' } );

test.describe( 'ConsentGate admin settings', () => {
	test.beforeAll( () => {
		ensurePermalinks();
		prepareConsentGate();
		setUserPassword( ADMIN_USER, ADMIN_PASS );
	} );

	test( 'settings page opens without PHP fatal or HTTP 500', async ( {
		browser,
	} ) => {
		const context = await browser.newContext();
		const page = await context.newPage();

		await page.goto( `${ DEFAULT_BASE_URL }/wp-login.php`, {
			waitUntil: 'networkidle',
		} );
		await page.fill( '#user_login', ADMIN_USER );
		await page.fill( '#user_pass', ADMIN_PASS );
		await Promise.all( [
			page.waitForURL( /wp-admin/, { timeout: 60_000 } ),
			page.click( '#wp-submit' ),
		] );

		const response = await page.goto( `${ DEFAULT_BASE_URL }${ SETTINGS_PATH }`, {
			waitUntil: 'networkidle',
		} );
		expect( response, 'admin settings response' ).not.toBeNull();
		expect( response.status(), 'admin HTTP status' ).toBeLessThan( 500 );
		expect( response.status() ).not.toBe( 500 );

		const body = await page.content();
		expect( body.toLowerCase() ).not.toContain( 'fatal error' );
		expect( body.toLowerCase() ).not.toContain( 'parse error' );
		expect( body.toLowerCase() ).not.toContain( 'there has been a critical error' );

		// Plugin admin chrome: overview/settings tabs or setup wizard.
		const hasPluginUi =
			( await page.locator( 'body' ).innerText() )
				.toLowerCase()
				.includes( 'consentgate' ) ||
			( await page.locator( `[href*="page=wiedenroth-technologies-consentgate"]` ).count() ) >
				0;
		expect( hasPluginUi, 'ConsentGate admin UI visible' ).toBeTruthy();

		await context.close();
	} );
} );
