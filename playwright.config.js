// @ts-check
const { defineConfig, devices } = require( '@playwright/test' );

/**
 * Tests run against a WordPress site with this theme active.
 * Default: the Local site used during development. Override with BASE_URL.
 */
module.exports = defineConfig( {
	testDir: './tests',
	fullyParallel: true,
	reporter: [ [ 'list' ] ],
	use: {
		baseURL: process.env.BASE_URL || 'http://psychwire-assessment.local',
	},
	projects: [
		{ name: 'desktop', use: { ...devices[ 'Desktop Chrome' ] } },
		{ name: 'mobile', use: { ...devices[ 'Pixel 7' ] } },
	],
} );
