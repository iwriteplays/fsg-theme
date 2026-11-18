#!/usr/bin/env node

/**
 * Bumps the theme version in two places, keeping them in lock-step:
 *   1. The header `Version:` line in `tailwind/custom/file-header.css`
 *      (the Tailwind build copies this header into `theme/style.css`).
 *   2. The `FSG_VERSION` constant in `theme/functions.php`, which WordPress
 *      uses to cache-bust the enqueued style.css / script.min.js.
 *
 * Runs automatically before `npm run bundle` via the `prebundle` script so
 * each shipped zip carries a fresh theme version in both spots.
 *
 * Default bump is patch (2.0.15 → 2.0.16). Override with the first CLI arg:
 *   node bump-version.js patch   (default)
 *   node bump-version.js minor
 *   node bump-version.js major
 */

import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

/* ESM has no __dirname — derive it from import.meta.url, the same way the
 * sibling zip.js does. Required because package.json sets "type": "module",
 * so this .js file is loaded as an ES module. */
const __dirname = path.dirname(fileURLToPath(import.meta.url));

const headerPath = path.join(
	__dirname,
	'..',
	'tailwind',
	'custom',
	'file-header.css'
);

const bumpType = (process.argv[2] || 'patch').toLowerCase();
if (!['patch', 'minor', 'major'].includes(bumpType)) {
	console.error(
		`Unknown bump type "${bumpType}". Use patch, minor, or major.`
	);
	process.exit(1);
}

const source = fs.readFileSync(headerPath, 'utf8');
const versionRegex = /^(Version:\s*)(\d+)\.(\d+)\.(\d+)(.*)$/m;
const match = source.match(versionRegex);

if (!match) {
	console.error(`Could not find a "Version: X.Y.Z" line in ${headerPath}.`);
	process.exit(1);
}

let [, prefix, majorStr, minorStr, patchStr, trailing] = match;
let major = parseInt(majorStr, 10);
let minor = parseInt(minorStr, 10);
let patch = parseInt(patchStr, 10);

if (bumpType === 'major') {
	major += 1;
	minor = 0;
	patch = 0;
} else if (bumpType === 'minor') {
	minor += 1;
	patch = 0;
} else {
	patch += 1;
}

const oldVersion = `${majorStr}.${minorStr}.${patchStr}`;
const newVersion = `${major}.${minor}.${patch}`;
const updated = source.replace(
	versionRegex,
	`${prefix}${newVersion}${trailing}`
);

fs.writeFileSync(headerPath, updated);
console.log(
	`Theme version: ${oldVersion} → ${newVersion} (${bumpType} bump) in tailwind/custom/file-header.css`
);

/*
 * Mirror the new version into the PHP FSG_VERSION constant. The regex is
 * tolerant of quote style and inner spacing so it keeps matching if
 * functions.php is ever reformatted. Missing constant is a hard error — a
 * silent miss here is exactly the drift this bump is meant to prevent.
 */
const functionsPath = path.join(__dirname, '..', 'theme', 'functions.php');
const functionsSource = fs.readFileSync(functionsPath, 'utf8');
const defineRegex =
	/(define\(\s*['"]FSG_VERSION['"]\s*,\s*['"])([^'"]*)(['"]\s*\);)/;
const defineMatch = functionsSource.match(defineRegex);

if (!defineMatch) {
	console.error(
		`Could not find a "define( 'FSG_VERSION', '…' );" statement in ${functionsPath}.`
	);
	process.exit(1);
}

const functionsUpdated = functionsSource.replace(
	defineRegex,
	`$1${newVersion}$3`
);

fs.writeFileSync(functionsPath, functionsUpdated);
console.log(
	`FSG_VERSION: ${defineMatch[2]} → ${newVersion} in theme/functions.php`
);
