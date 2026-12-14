# Future Systems Group theme

The custom WordPress theme behind [futuresystemsgroup.com](https://futuresystemsgroup.com), built by [Plain Text Studio](https://plaintextstudio.com). The design is a split-flap departures board, and FSG's team edits every page in the block editor.

The [case study](https://plaintextstudio.com/work/future-systems-group/) covers the design process and the decisions behind this code.

![The homepage, with a split-flap board reading "Your future is human."](theme/screenshot.png)

## What to look at

**The block system.** Pages are built from one Section block (a paper, white or dark band) that holds reusable content blocks: card grid, results, stats, quote, list card, split-flap board, form, FAQ and call to action. Two more blocks open the homepage and the subpages. Each block is a `block.json` and a `render.php` in [`theme/blocks`](theme/blocks), with its ACF fields in [`theme/acf-json`](theme/acf-json). [`scripts/build-blocks.py`](scripts/build-blocks.py) generates the JSON from one table.

**Split-flap boards.** Editors type a board as text, like `YOUR [pink] FUTURE`. [`theme/inc/flaps.php`](theme/inc/flaps.php) turns that into tiles already showing their final letters, and [`javascript/script.js`](javascript/script.js) animates them. Without JavaScript, or with reduced motion turned on, the board is simply there. The tiles are hidden from screen readers and paired with real text. The colored blanks change every 240ms, because at the 60ms the letters use they would pass WCAG's limit of three flashes a second.

**Forms that never touch the database.** Contact and talent submissions go to Airtable from a hook that runs just before Fluent Forms saves an entry, and the request ends there. The tradeoff is that WordPress keeps no copy if Airtable is down, so [`theme/inc/forms.php`](theme/inc/forms.php) retries once, asks the visitor to try again or email, and sends an alert that leaves out what they typed.

**Form accessibility.** Fluent Forms prints checkbox questions and field errors without tying them to their fields. The theme groups the checkboxes on the server, then links each error to its field and announces one summary in the browser.

## Requirements

- WordPress 7.1 and PHP 7.4 or later
- [Advanced Custom Fields Pro](https://www.advancedcustomfields.com/pro/)
- [Fluent Forms](https://wordpress.org/plugins/fluentform/) and Fluent Forms Pro
- Node.js and npm, to build the CSS and JavaScript
- Composer, for PHP linting

## Setup

1. Clone this repository into `wp-content/themes/fsg-theme`.
2. Run `npm install`, then `npm run dev`. The built CSS and JavaScript aren't committed.
3. Activate the Future Systems Group theme.
4. Add the settings below to `wp-config.php`.

```php
// Forms. All four are required, and the token needs data.records:write.
define( 'FSG_AIRTABLE_TOKEN', '…' );
define( 'FSG_AIRTABLE_BASE', 'app…' );
define( 'FSG_AIRTABLE_CONTACT_TABLE', 'tbl…' );
define( 'FSG_AIRTABLE_TALENT_TABLE', 'tbl…' );

// Optional, comma-separated: who hears about new submissions and failed ones.
define( 'FSG_FORM_NOTIFY_TO', '…' );
define( 'FSG_FORM_ALERT_TO', '…' );

// Optional. Without it, no analytics load.
define( 'FSG_GTM_ID', 'GTM-XXXXXXX' );
```

Two WP-CLI scripts set up the rest. Run them from the WordPress root. The menus script expects a static front page, plus pages at `/for-clients/` and `/for-talent/`.

```bash
wp eval-file wp-content/themes/fsg-theme/scripts/create-forms.php
wp eval-file wp-content/themes/fsg-theme/scripts/create-menus.php
```

## Commands

| Command | What it does |
| --- | --- |
| `npm run dev` | Builds the CSS and JavaScript once |
| `npm run watch` | Rebuilds as files change |
| `npm run bundle` | Bumps the version, builds for production and writes `fsg.zip` |
| `npm run lint` | Runs ESLint and Prettier (after a build) |
| `composer php:lint` | Checks PHP against the WordPress Coding Standards (after `composer install`) |

## About this repository

This is a public copy of a client project, shared with the page copy, account IDs and internal project notes removed from the files and the history. Some older commit messages mention files that aren't here for that reason.

Claude wrote most of the code under Laura Birek's direction and is credited as a co-author on every commit.

## License

The code is licensed under the [GPL v2 or later](LICENSE). It's based on [_tw](https://underscoretw.com/) by Greg Sullivan, which is based on [Underscores](https://underscores.me/) and Varia by Automattic.

The Future Systems Group name, logos and brand assets in `theme/assets/images` and `theme/screenshot.png` belong to Future Systems Group and aren't covered by that license.
