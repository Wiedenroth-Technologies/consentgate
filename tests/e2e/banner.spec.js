/**
 * Storefront consent banner E2E against a real WordPress via @wordpress/env.
 */

const { test, expect } = require( '@playwright/test' );
const {
	ensurePermalinks,
	prepareConsentGate,
	upsertPage,
	DEFAULT_BASE_URL,
} = require( './helpers/wp' );

test.describe.configure( { mode: 'serial' } );

/**
 * #consentgate-root is position:relative with no in-flow box: the dialog
 * panel is position:fixed, so Playwright treats the root as hidden.
 *
 * @param {import('@playwright/test').Page} page
 */
async function expectBannerVisible( page ) {
	const root = page.locator( '#consentgate-root' );
	await expect( root ).toHaveCount( 1 );
	await expect( page.locator( '#consentgate-root .cg-panel' ) ).toBeVisible();
	await expect( page.getByRole( 'dialog' ) ).toBeVisible();
	await expect( page.locator( '.cg-btn--accept' ) ).toBeVisible();
	await expect( page.locator( '.cg-btn--reject' ) ).toBeVisible();
}

test.describe( 'ConsentGate frontend banner', () => {
	/** @type {{ id: number, url: string }} */
	let pageInfo;

	test.beforeAll( () => {
		ensurePermalinks();
		prepareConsentGate();
		pageInfo = upsertPage(
			'e2e-consent-banner',
			'E2E Consent Banner',
			'<!-- wp:paragraph --><p>ConsentGate banner E2E page.</p><!-- /wp:paragraph -->'
		);
	} );

	test( 'page loads without 404/500 and banner accepts consent', async ( {
		browser,
	} ) => {
		const context = await browser.newContext();
		const page = await context.newPage();

		const consoleErrors = [];
		page.on( 'console', ( msg ) => {
			if ( msg.type() === 'error' ) {
				consoleErrors.push( msg.text() );
			}
		} );
		page.on( 'pageerror', ( err ) => {
			consoleErrors.push( String( err ) );
		} );

		const response = await page.goto( pageInfo.url, {
			waitUntil: 'networkidle',
		} );
		expect( response, 'navigation response' ).not.toBeNull();
		const status = response.status();
		expect( status, `HTTP status for ${ pageInfo.url }` ).toBeLessThan( 400 );
		expect( status ).not.toBe( 404 );
		expect( status ).not.toBe( 500 );

		await expectBannerVisible( page );

		await page.locator( '.cg-btn--accept' ).click();
		await expect( page.locator( '#consentgate-root' ) ).toHaveCount( 0 );

		const stored = await page.evaluate( () => {
			try {
				return JSON.parse( localStorage.getItem( 'consentgate.v1' ) || 'null' );
			} catch ( e ) {
				return null;
			}
		} );
		expect( stored, 'consentgate.v1 in localStorage' ).toBeTruthy();
		expect( stored.categories ).toBeTruthy();
		expect( stored.categories.necessary ).toBeTruthy();
		expect( stored.categories.marketing ).toBeTruthy();

		expect(
			consoleErrors,
			`JS console errors: ${ consoleErrors.join( '\n' ) }`
		).toEqual( [] );

		await context.close();
	} );

	test( 'reject all stores consent and hides banner', async ( { browser } ) => {
		const context = await browser.newContext();
		const page = await context.newPage();

		await page.goto( pageInfo.url, { waitUntil: 'networkidle' } );
		await expectBannerVisible( page );
		await page.locator( '.cg-btn--reject' ).click();
		await expect( page.locator( '#consentgate-root' ) ).toHaveCount( 0 );

		const stored = await page.evaluate( () =>
			JSON.parse( localStorage.getItem( 'consentgate.v1' ) || 'null' )
		);
		expect( stored ).toBeTruthy();
		expect( stored.categories.necessary ).toBeTruthy();
		expect( stored.categories.marketing ).toBeFalsy();
		expect( stored.categories.statistics ).toBeFalsy();

		await context.close();
	} );

	test( 'settings customize then save hides banner', async ( { browser } ) => {
		const context = await browser.newContext();
		const page = await context.newPage();

		await page.goto( pageInfo.url, { waitUntil: 'networkidle' } );
		await expectBannerVisible( page );

		const customize = page.locator( '.cg-btn--ghost' ).first();
		await expect( customize ).toBeVisible();
		await customize.click();

		await expect( page.locator( '[data-cg-toggle="marketing"]' ) ).toBeVisible();
		await page.locator( '.cg-btn--ghost' ).first().click();
		await expect( page.locator( '#consentgate-root' ) ).toHaveCount( 0 );

		const stored = await page.evaluate( () =>
			JSON.parse( localStorage.getItem( 'consentgate.v1' ) || 'null' )
		);
		expect( stored ).toBeTruthy();
		expect( stored.decision || stored.categories ).toBeTruthy();

		await context.close();
	} );

	test( 'home also serves without server error', async ( { page } ) => {
		const response = await page.goto( DEFAULT_BASE_URL + '/', {
			waitUntil: 'domcontentloaded',
		} );
		expect( response ).not.toBeNull();
		expect( response.status() ).toBeLessThan( 500 );
	} );
} );
