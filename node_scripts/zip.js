#!/usr/bin/env node

import AdmZip from 'adm-zip';
import { fileURLToPath } from 'url';
import { dirname, join } from 'path';

const args = process.argv.slice(2);
const slug = args[0];

if (slug) {
	const __dirname = dirname(fileURLToPath(import.meta.url));
	const zipFilePath = join(__dirname, '..', `${slug}.zip`);
	const themeDir = join(__dirname, '..', 'theme');

	// Create the zip and add the theme directory under the slug name.
	// FSG_VERSION is already set in functions.php on disk by the prebundle
	// `bump-version` step, so no in-zip rewrite is needed here.
	const zip = new AdmZip();
	zip.addLocalFolder(themeDir, slug);

	// Write the final zip to disk.
	zip.writeZip(zipFilePath);
	console.log('Theme ZIP file created.');
}
