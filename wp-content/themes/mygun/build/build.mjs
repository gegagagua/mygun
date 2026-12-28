/**
 * MyGun asset build.
 *
 * CSS: concatenates the theme stylesheets in cascade order, removes rules
 * whose selectors never appear in the theme's PHP/JS (PurgeCSS), and
 * minifies (Lightning CSS). JS: concatenates the UI layer and the
 * site-wide jQuery scripts and minifies them (esbuild).
 *
 * Output: ../assets/dist/mygun.min.css, ../assets/dist/mygun.min.js,
 * ../assets/dist/mygun-3d.min.js (home page WebGL scenes)
 */
import { readFileSync, writeFileSync, mkdirSync } from 'node:fs';
import { resolve, dirname } from 'node:path';
import { fileURLToPath } from 'node:url';
import { PurgeCSS } from 'purgecss';
import { transform as cssTransform, browserslistToTargets } from 'lightningcss';
import { transformSync } from 'esbuild';

const theme = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const p = (f) => resolve(theme, f);

const cssFiles = [
	'assets/css/bootstrap.min.css',
	'assets/css/fa-subset.css',
	'assets/style.css',
	'assets/css/responsive.css',
	'assets/css/custom.css',
	'assets/css/mygun-modern.css',
	'assets/css/mygun-polish.css',
];
const neverPurge = ['assets/css/fa-subset.css', 'assets/css/mygun-polish.css'];

const jsFiles = [
	'assets/js/src/mygun-ui.js',
	'assets/js/auth.js',
	'assets/js/favorites.js',
];

// Classes added at runtime by WordPress, WooCommerce, Polylang and our JS.
const safelist = {
	standard: [
		/^is-/, /^has-/, /^mg-/, /^wp-/, /^menu-/, /^current/, /^page-/, /^sub-menu/, /^screen-reader/,
		/^alert/, /^show$/, /^fade$/, /^modal/, /^collapse/, /^active$/, /^error$/, /^success$/,
		/^woocommerce/, /^wc-/, /^product/, /^price/, /^amount/, /^star/, /^lang-/, /^pll/, /^fa-/,
		/^password-strength/, /^strength/, /^list-item$/, /^grid-item$/, /^sticky$/, /^aligncenter$/,
		/^alignleft$/, /^alignright$/, /^gallery/, /^attachment/, /^post-/, /^type-/, /^status-/,
		/^format-/, /^hentry$/, /^logged-in$/, /^admin-bar$/, /^home$/, /^blog$/, /^single/, /^archive/,
		/^search/, /^error404$/, /^ap-/, /^mygun/, /^video/, /^yt-/, /^ytp/, /^contact/, /^news/, /^profile/,
		/^add-product/, /^my-product/, /^shop/,
	],
	deep: [/^mg-/, /modal/, /^is-/],
	greedy: [/mg-/, /is-/, /fav/],
};

async function buildCss() {
	const content = [
		p('*.php'), p('templates/*.php'), p('template-parts/**/*.php'), p('woocommerce/**/*.php'), p('inc/*.php'),
		p('assets/js/src/*.js'),
		...['auth', 'favorites', 'contact_form', 'add-product', 'my-products', 'profile', 'single-product'].map((f) => p(`assets/js/${f}.js`)),
	];
	let out = '';
	for (const f of cssFiles) {
		let css = readFileSync(p(f), 'utf8');
		// Fonts are self-hosted; drop remote @import font requests.
		css = css.replace(/@import\s+url\([^)]*fonts\.googleapis[^)]*\)\s*;?/g, '');
		// The 2026 design retires the old slanted / skewed shapes everywhere.
		if (!neverPurge.includes(f)) {
			css = css.replace(/(-webkit-)?clip-path\s*:\s*polygon\([^)]*\)\s*;?/g, '');
			css = css.replace(/transform\s*:\s*skew[XY]?\([^)]*\)\s*;?/g, '');
		}
		// Paths are relative to each source file; rebase to assets/dist/.
		const dir = dirname(f).replace(/^assets\/?/, '');
		css = css.replace(/url\((['"]?)(?!data:|https?:|\/|#)([^'")]+)\1\)/g, (m, q, u) => {
			const abs = resolve(p(dirname(f)), u);
			const rel = abs.replace(p('assets') + '/', '../');
			return `url(${q}${rel}${q})`;
		});
		if (!neverPurge.includes(f)) {
			const [res] = await new PurgeCSS().purge({
				content,
				css: [{ raw: css }],
				safelist,
				fontFace: false,
				keyframes: true,
				variables: false,
				rejected: false,
			});
			css = res.css;
		}
		console.log('  ', f, (css.length / 1024).toFixed(1) + ' KB');
		out += `\n/* ${f} */\n${css}`;
	}
	const { code } = cssTransform({
		filename: 'mygun.css',
		code: Buffer.from(out),
		minify: true,
		errorRecovery: true,
		targets: browserslistToTargets(['chrome 100', 'firefox 100', 'safari 15', 'edge 100']),
	});
	mkdirSync(p('assets/dist'), { recursive: true });
	writeFileSync(p('assets/dist/mygun.min.css'), code);
	console.log('css', (code.length / 1024).toFixed(1) + ' KB');
}

function buildJs() {
	const src = jsFiles.map((f) => `/* ${f} */\n` + readFileSync(p(f), 'utf8')).join('\n;\n');
	const { code } = transformSync(src, { minify: true, target: 'es2018', legalComments: 'none' });
	writeFileSync(p('assets/dist/mygun.min.js'), code);
	console.log('js', (code.length / 1024).toFixed(1) + ' KB');

	// WebGL scenes, loaded on the home page only.
	const scene = transformSync(readFileSync(p('assets/js/src/mygun-3d.js'), 'utf8'), { minify: true, target: 'es2018', legalComments: 'none' });
	writeFileSync(p('assets/dist/mygun-3d.min.js'), scene.code);
	console.log('3d', (scene.code.length / 1024).toFixed(1) + ' KB');
}

await buildCss();
buildJs();
