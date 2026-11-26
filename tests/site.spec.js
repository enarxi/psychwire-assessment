// @ts-check
const { test, expect } = require( '@playwright/test' );
const { default: AxeBuilder } = require( '@axe-core/playwright' );

/*
 * Content from the brief, word for word. The page must show exactly this.
 */
const CONTENT = {
	name: 'Dr Alex Rivera',
	title: 'Clinical Psychologist and Trainer',
	bio: 'Dr Alex Rivera is a clinical psychologist based in Sydney, Australia. For the past 12 years she has trained psychologists, counsellors and social workers in Acceptance and Commitment Therapy, a practical approach that helps people handle difficult thoughts and feelings and act on what matters to them.',
	email: 'hello@example.com',
	courses: [
		{
			name: 'Introduction to Acceptance and Commitment Therapy',
			description: 'The core ideas and skills, for practitioners new to the approach.',
			length: '6 hours, online',
		},
		{
			name: 'Acceptance and Commitment Therapy for Anxiety',
			description: 'How to apply the approach with clients experiencing anxiety.',
			length: '4 hours, online',
		},
		{
			name: 'Acceptance and Commitment Therapy Supervision',
			description: 'Monthly group sessions to discuss cases and build confidence.',
			length: '1.5 hours a month, online',
		},
	],
};

/** Collapses whitespace so text compares cleanly. */
const clean = ( s ) => ( s || '' ).replace( /\s+/g, ' ' ).trim();

test.describe( 'Structure and content', () => {
	test.beforeEach( async ( { page } ) => {
		await page.goto( '/' );
	} );

	test( 'uses semantic landmarks', async ( { page } ) => {
		await expect( page.locator( 'body > .wp-site-blocks > header' ) ).toHaveCount( 1 );
		// Two navs exist in the HTML (row of links, phone menu); exactly one shows at any width.
		await expect( page.locator( 'nav[aria-label="Main"]:visible, details.ar-nav-mobile:visible' ) ).toHaveCount( 1 );
		await expect( page.locator( 'main#main' ) ).toHaveCount( 1 );
		await expect( page.locator( 'body > .wp-site-blocks > footer' ) ).toHaveCount( 1 );
		for ( const id of [ 'intro', 'about', 'courses', 'contact' ] ) {
			await expect( page.locator( `main section#${ id }` ) ).toHaveCount( 1 );
		}
		await expect( page.locator( 'main article' ) ).toHaveCount( CONTENT.courses.length );
	} );

	test( 'has one h1 and headings in order', async ( { page } ) => {
		await expect( page.locator( 'h1' ) ).toHaveCount( 1 );
		await expect( page.locator( 'h1' ) ).toHaveText( CONTENT.name );

		const levels = await page.locator( 'h1, h2, h3, h4, h5, h6' ).evaluateAll( ( els ) =>
			els.map( ( el ) => Number( el.tagName[ 1 ] ) )
		);
		expect( levels[ 0 ] ).toBe( 1 );
		for ( let i = 1; i < levels.length; i++ ) {
			// A heading may go up any number of levels but down only one.
			expect( levels[ i ] - levels[ i - 1 ] ).toBeLessThanOrEqual( 1 );
		}

		await expect( page.locator( 'h2' ) ).toHaveText( [ 'About', 'Courses', 'Contact' ] );
		await expect( page.locator( 'h3' ) ).toHaveText( CONTENT.courses.map( ( c ) => c.name ) );
	} );

	test( 'shows the supplied content word for word', async ( { page } ) => {
		await expect( page.locator( '#intro p' ) ).toHaveText( CONTENT.title );
		await expect( page.locator( '#about p' ) ).toHaveText( CONTENT.bio );

		const cards = page.locator( '#courses article' );
		for ( const [ i, course ] of CONTENT.courses.entries() ) {
			const card = cards.nth( i );
			await expect( card.locator( 'h3' ) ).toHaveText( course.name );
			await expect( card.locator( 'h3 a' ) ).toHaveAttribute( 'href', '#' );
			await expect( card.locator( '.wp-block-post-excerpt__excerpt' ) ).toHaveText( course.description );
			// The brief's Length is shown as italic hours + a delivery badge, with the same words.
			const hours = clean( await card.locator( '.ar-course__hours' ).textContent() );
			const mode = clean( await card.locator( '.ar-course__badge' ).textContent() );
			expect( `${ hours }, ${ mode }` ).toBe( course.length );
		}

		const email = page.locator( '#contact a' );
		await expect( email ).toHaveText( CONTENT.email );
		await expect( email ).toHaveAttribute( 'href', `mailto:${ CONTENT.email }` );
	} );

	test( 'photo has alt text and fixed dimensions', async ( { page } ) => {
		const img = page.locator( '#intro img' );
		await expect( img ).toHaveCount( 1 );
		expect( clean( await img.getAttribute( 'alt' ) ).length ).toBeGreaterThan( 10 );
		expect( Number( await img.getAttribute( 'width' ) ) ).toBeGreaterThan( 0 );
		expect( Number( await img.getAttribute( 'height' ) ) ).toBeGreaterThan( 0 );
	} );
} );

test.describe( 'Server rendering', () => {
	test( 'all content is in the HTML without JavaScript', async ( { browser } ) => {
		const context = await browser.newContext( { javaScriptEnabled: false } );
		const page = await context.newPage();
		await page.goto( '/' );
		// textContent = the HTML as sent (innerText would apply CSS such as text-transform).
		const text = clean( await page.locator( 'body' ).textContent() );

		for ( const s of [ CONTENT.name, CONTENT.title, CONTENT.bio, CONTENT.email ] ) {
			expect( text ).toContain( s );
		}
		for ( const c of CONTENT.courses ) {
			expect( text ).toContain( c.name );
			expect( text ).toContain( c.description );
			// Length is split into hours + delivery mode on the page; every word is still there.
			for ( const part of c.length.split( ', ' ) ) {
				expect( text ).toContain( part );
			}
		}
		await context.close();
	} );

	test( 'theme loads no external JavaScript files', async ( { page } ) => {
		await page.goto( '/' );
		await expect( page.locator( 'script[src]' ) ).toHaveCount( 0 );
	} );
} );

test.describe( 'SEO and AEO', () => {
	test.beforeEach( async ( { page } ) => {
		await page.goto( '/' );
	} );

	test( 'has title, description, canonical, language and Open Graph', async ( { page } ) => {
		await expect( page ).toHaveTitle( new RegExp( CONTENT.name ) );
		await expect( page.locator( 'html' ) ).toHaveAttribute( 'lang', 'en-AU' );

		const description = await page.locator( 'meta[name="description"]' ).getAttribute( 'content' );
		expect( clean( description ).length ).toBeGreaterThan( 50 );

		await expect( page.locator( 'link[rel="canonical"]' ) ).toHaveCount( 1 );
		for ( const property of [ 'og:title', 'og:description', 'og:url', 'og:image', 'og:type' ] ) {
			await expect( page.locator( `meta[property="${ property }"]` ) ).toHaveCount( 1 );
		}
	} );

	test( 'JSON-LD describes a Person and three Courses linked by @id', async ( { page } ) => {
		const blocks = await page.locator( 'script[type="application/ld+json"]' ).allTextContents();
		expect( blocks.length ).toBeGreaterThan( 0 );

		const graph = blocks.flatMap( ( b ) => {
			const data = JSON.parse( b );
			return data[ '@graph' ] || [ data ];
		} );

		const people = graph.filter( ( n ) => n[ '@type' ] === 'Person' );
		expect( people ).toHaveLength( 1 );
		const person = people[ 0 ];
		expect( person.name ).toBe( CONTENT.name );
		expect( person.jobTitle ).toBe( CONTENT.title );
		expect( person.description ).toBe( CONTENT.bio );
		expect( person.email ).toBe( `mailto:${ CONTENT.email }` );
		expect( person[ '@id' ] ).toBeTruthy();

		const courses = graph.filter( ( n ) => n[ '@type' ] === 'Course' );
		expect( courses.map( ( c ) => c.name ) ).toEqual( CONTENT.courses.map( ( c ) => c.name ) );
		for ( const [ i, course ] of courses.entries() ) {
			expect( course.description ).toBe( CONTENT.courses[ i ].description );
			expect( course.provider[ '@id' ] ).toBe( person[ '@id' ] );
			expect( course.hasCourseInstance.instructor[ '@id' ] ).toBe( person[ '@id' ] );
		}
	} );
} );

test.describe( 'Keyboard and mobile', () => {
	test( 'skip link is the first tab stop and moves focus to main', async ( { page } ) => {
		test.skip( test.info().project.name === 'mobile', 'Keyboard test runs on desktop.' );
		await page.goto( '/' );
		await page.keyboard.press( 'Tab' );
		const skip = page.locator( 'a.skip-link' );
		await expect( skip ).toBeFocused();
		await expect( skip ).toHaveAttribute( 'href', '#main' );
		await expect( skip ).toBeInViewport();
		await page.keyboard.press( 'Enter' );
		await expect( page ).toHaveURL( /#main$/ );
	} );

	test( 'nav links point to sections that exist', async ( { page } ) => {
		await page.goto( '/' );
		for ( const nav of [ 'nav.ar-nav-desktop', '.ar-nav-mobile nav' ] ) {
			const hrefs = await page.locator( `${ nav } a` ).evaluateAll( ( links ) =>
				links.map( ( a ) => a.getAttribute( 'href' ) )
			);
			expect( hrefs ).toEqual( [ '#about', '#courses', '#contact' ] );
		}
		for ( const href of [ '#about', '#courses', '#contact' ] ) {
			await expect( page.locator( href ) ).toHaveCount( 1 );
		}
	} );

	test( 'phone menu opens and closes without JavaScript', async ( { browser } ) => {
		test.skip( test.info().project.name !== 'mobile', 'The menu button shows on phones only.' );
		const context = await browser.newContext( { ...test.info().project.use, javaScriptEnabled: false } );
		const page = await context.newPage();
		await page.goto( '/' );

		await expect( page.locator( 'nav.ar-nav-desktop' ) ).toBeHidden();
		const button = page.locator( '.ar-nav-mobile > summary' );
		await expect( button ).toBeVisible();
		await expect( button ).toHaveText( 'Menu' ); // accessible name, hidden visually
		await expect( page.locator( '.ar-nav-mobile nav a' ).first() ).toBeHidden();

		// Opens as a side drawer with the three links and her email.
		await button.click();
		await expect( page.locator( '.ar-nav-mobile nav a' ) ).toHaveText( [ 'About', 'Courses', 'Contact' ] );
		await expect( page.locator( '.ar-drawer .ar-email a' ) ).toHaveAttribute( 'href', `mailto:${ CONTENT.email }` );

		// The X closes it.
		await button.click();
		await expect( page.locator( '.ar-nav-mobile nav a' ).first() ).toBeHidden();

		// Tapping the dimmed area beside the drawer also closes it.
		await button.click();
		await expect( page.locator( '.ar-drawer' ) ).toBeVisible();
		await page.mouse.click( 10, 400 );
		await expect( page.locator( '.ar-drawer' ) ).toBeHidden();
		await context.close();
	} );

	test( 'focus is always visible', async ( { page } ) => {
		test.skip( test.info().project.name === 'mobile', 'Keyboard test runs on desktop.' );
		await page.goto( '/' );
		const stops = await page.locator( 'a:visible, button:visible' ).count();
		for ( let i = 0; i < stops + 1; i++ ) {
			await page.keyboard.press( 'Tab' );
			const visible = await page.evaluate( () => {
				const el = document.activeElement;
				if ( ! el || el === document.body ) {
					return true;
				}
				const own = getComputedStyle( el );
				const after = getComputedStyle( el, '::after' );
				return own.outlineStyle !== 'none' || after.outlineStyle !== 'none';
			} );
			expect( visible ).toBe( true );
		}
	} );

	test( 'no horizontal scroll and large enough tap targets', async ( { page } ) => {
		await page.goto( '/' );
		const overflow = await page.evaluate(
			() => document.documentElement.scrollWidth - document.documentElement.clientWidth
		);
		expect( overflow ).toBeLessThanOrEqual( 0 );

		const small = await page.locator( 'a:visible, button:visible' ).evaluateAll( ( els ) =>
			els
				.filter( ( el ) => ! el.classList.contains( 'skip-link' ) )
				.map( ( el ) => {
					const r = el.getBoundingClientRect();
					// Links inside a sentence (the photo credit) only need the 24px WCAG 2.5.8 minimum.
					const inline = !! el.closest( 'footer p' );
					const min = inline ? 24 : 44;
					return { text: el.textContent.trim(), w: r.width, h: r.height, min };
				} )
				.filter( ( t ) => t.h < t.min || t.w < t.min )
		);
		expect( small ).toEqual( [] );
	} );
} );

test.describe( 'Accessibility (axe)', () => {
	for ( const colorScheme of /** @type {const} */ ( [ 'light', 'dark' ] ) ) {
		test( `no WCAG 2.2 AA violations in ${ colorScheme } mode`, async ( { page } ) => {
			await page.emulateMedia( { colorScheme } );
			await page.goto( '/' );
			const results = await new AxeBuilder( { page } )
				.withTags( [ 'wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa', 'best-practice' ] )
				.analyze();
			expect( results.violations.map( ( v ) => `${ v.id }: ${ v.help }` ) ).toEqual( [] );
		} );
	}
} );
