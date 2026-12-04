/**
 * Front-end JavaScript
 *
 * Processed by esbuild into `../theme/js/script.min.js`, which is enqueued in
 * `../theme/functions.php`. Keep this vanilla: no jQuery, no framework.
 */

/**
 * Split-flap animation
 *
 * Ported unchanged in behavior from the approved comp
 * (`split-flap-v2a.html`). Markup comes from
 * `theme/inc/flaps.php`.
 *
 * - Any `[data-flap]` element is a group: `board` (letters) or `digits`.
 * - Clicking a group replays it.
 * - Groups with `data-onview` play once when half visible; others play on load.
 * - `data-delay` holds digits back (the hero counter waits for the board).
 * - Ticks every 60ms; each tile settles at a time set by its index. Blank
 *   tiles change color every fourth tick, to stay under the flash limit.
 * - With `prefers-reduced-motion: reduce` nothing auto-plays. The server
 *   renders the settled state, so the page reads correctly without motion.
 */
(function () {
	const reduce =
		window.matchMedia &&
		window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	const POOL = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
	const COLORS = ['#FD62A6', '#2A84FC', '#FF895D', '#6926AD', '#1752B8'];
	// Blank (color) tiles change color every BLANK_STEP ticks (240ms), not
	// every tick. At 60ms the brightness swings between these colors added
	// up to about 6 flashes a second, over WCAG 2.3.1's limit of 3; at 240ms
	// it's under 2. Letter tiles still tick every 60ms: only the glyph
	// changes, not the tile's overall brightness.
	const BLANK_STEP = 4;

	function play(group) {
		if (group._t) {
			clearInterval(group._t);
		}
		// Tiles may be nested (result headlines group them by word).
		const tiles = [].slice.call(
			group.querySelectorAll('[data-ch], [data-blank]')
		);
		const kind = group.getAttribute('data-flap');
		const delay = +(group.getAttribute('data-delay') || 0);
		let tick = 0;

		function frame() {
			let done = 0;
			tiles.forEach(function (t, i) {
				const span = t.querySelector('span');
				const settle =
					kind === 'board'
						? 6 + Math.round(i * 1.4)
						: delay + 6 + i * 3;
				if (tick >= settle) {
					if (t.hasAttribute('data-blank')) {
						t.style.background = t.getAttribute('data-bg');
					} else {
						span.textContent = t.getAttribute('data-ch');
					}
					done++;
					return;
				}
				if (t.hasAttribute('data-blank')) {
					t.style.background =
						COLORS[
							(i + Math.floor(tick / BLANK_STEP)) % COLORS.length
						];
				} else {
					const ch = t.getAttribute('data-ch');
					if (kind === 'digits') {
						span.textContent = /[0-9]/.test(ch)
							? String((i * 3 + tick * 7) % 10)
							: tick < delay + 3
								? ''
								: ch;
					} else {
						span.textContent =
							POOL[(i * 7 + tick * 13) % POOL.length];
					}
				}
			});
			tick++;
			if (done === tiles.length) {
				clearInterval(group._t);
				group._t = null;
			}
		}

		frame();
		group._t = setInterval(frame, 60);
	}

	const groups = [].slice.call(document.querySelectorAll('[data-flap]'));
	groups.forEach(function (g) {
		g.addEventListener('click', function () {
			play(g);
		});
	});
	if (reduce) {
		return;
	}
	const io =
		'IntersectionObserver' in window
			? new IntersectionObserver(
					function (es) {
						es.forEach(function (e) {
							if (e.isIntersecting) {
								play(e.target);
								io.unobserve(e.target);
							}
						});
					},
					{ threshold: 0.5 }
				)
			: null;
	groups.forEach(function (g) {
		if (g.getAttribute('data-onview') && io) {
			io.observe(g);
		} else {
			play(g);
		}
	});
})();

/**
 * Analytics events
 *
 * Pushes site events to window.dataLayer for Google Tag Manager, exactly as
 * specified in docs/ANALYTICS-HANDOFF.md (the GTM triggers match these names
 * and values). Never push anything a visitor typed: only form names, button
 * labels and FSG's own copy.
 *
 * - fsg_form_start   { form_name }                       first field focus, once per form per page view
 * - fsg_form_submit  { form_name }                       the server confirmed delivery to Airtable
 * - fsg_form_failed  { form_name, error_type }           delivery to Airtable failed (not validation)
 * - fsg_cta_click    { cta_text, cta_location, link_url } pink pill or header "Get in touch"
 * - fsg_faq_open     { faq_question }                    a FAQ question opened
 *
 * Form names come from the Form block's data-fsg-form attribute
 * (`contact` or `talent_intake`).
 */
(function () {
	window.dataLayer = window.dataLayer || [];

	function push(event, params) {
		window.dataLayer.push(Object.assign({ event: event }, params));
	}

	function formName(form) {
		const wrap =
			form && form.closest ? form.closest('[data-fsg-form]') : null;
		return wrap ? wrap.getAttribute('data-fsg-form') : null;
	}

	// Fluent Forms passes a jQuery-wrapped form in its event details.
	function formFromDetail(detail) {
		const form = detail && detail.form;
		return form && form.jquery ? form[0] : form;
	}

	// Form start: the first focus inside each form.
	const started = new WeakSet();
	document.addEventListener('focusin', function (event) {
		const form = event.target.closest && event.target.closest('form');
		const name = formName(form);
		if (!name || started.has(form)) {
			return;
		}
		started.add(form);
		push('fsg_form_start', { form_name: name });
	});

	// Submit: Fluent Forms reports success only after our server has
	// delivered the submission to Airtable (theme/inc/forms.php).
	document.addEventListener(
		'fluentform_submission_success',
		function (event) {
			const name = formName(formFromDetail(event.detail));
			if (name) {
				push('fsg_form_submit', { form_name: name });
			}
		}
	);

	// Failure: only delivery failures, which the server marks with fsg_error.
	document.addEventListener('fluentform_submission_failed', function (event) {
		const detail = event.detail || {};
		const json = detail.response && detail.response.responseJSON;
		const name = formName(formFromDetail(detail));
		if (name && json && json.fsg_error) {
			push('fsg_form_failed', {
				form_name: name,
				error_type: json.fsg_error,
			});
		}
	});

	// CTA clicks: pink pills and the header button.
	document.addEventListener('click', function (event) {
		const link =
			event.target.closest &&
			event.target.closest('a.fsg-pill, a.fsg-topnav__cta');
		if (!link) {
			return;
		}
		let location = 'section';
		if (link.closest('header')) {
			location = 'header';
		} else if (link.closest('.fsg-hero')) {
			location = 'hero';
		} else if (link.closest('.fsg-page-hero')) {
			location = 'page_hero';
		} else if (link.closest('.fsg-form')) {
			location = 'form';
		}
		push('fsg_cta_click', {
			cta_text: link.textContent.trim(),
			cta_location: location,
			link_url: link.href,
		});
	});

	// FAQ opens. `toggle` doesn't bubble, so listen in the capture phase.
	document.addEventListener(
		'toggle',
		function (event) {
			const item = event.target;
			if (
				!item.matches ||
				!item.matches('details.fsg-faq__item') ||
				!item.open
			) {
				return;
			}
			const summary = item.querySelector('summary');
			push('fsg_faq_open', {
				faq_question: summary ? summary.textContent.trim() : '',
			});
		},
		true
	);
})();

/**
 * Form errors (WCAG 3.3.1, 1.3.1)
 *
 * Fluent Forms prints each field error as its own role="alert" next to the
 * field, without tying it to the field. An empty talent form would fire a
 * dozen alerts at once, and tabbing back to a field wouldn't read its error.
 * For each batch of new field errors this:
 *
 * - ties each error to its field (or checkbox group) with aria-describedby,
 *   so the error is read with the field's label;
 * - drops the per-error role="alert";
 * - moves focus to the first field with an error;
 * - announces one summary ("3 fields need attention.") in a polite live region.
 *
 * The delivery error ("Sorry, we couldn't send that…") isn't a field error
 * and keeps its own role="alert".
 */
(function () {
	if (!('MutationObserver' in window)) {
		return;
	}
	let count = 0;

	// The element an error describes: the checkbox group, or the field.
	function describedElements(content) {
		if (content.getAttribute('role') === 'group') {
			return [content];
		}
		return [].slice.call(
			content.querySelectorAll(
				'input:not([type="hidden"]), select, textarea'
			)
		);
	}

	function firstControl(group) {
		return group.querySelector(
			'input:not([type="hidden"]):not([disabled]), select, textarea'
		);
	}

	[].slice
		.call(document.querySelectorAll('form.frm-fluent-form'))
		.forEach(function (form) {
			const live = document.createElement('p');
			live.className = 'sr-only';
			live.setAttribute('role', 'status');
			form.parentNode.insertBefore(live, form.nextSibling);

			new MutationObserver(function (mutations) {
				let added = 0;
				mutations.forEach(function (m) {
					[].slice.call(m.addedNodes).forEach(function (node) {
						if (
							node.nodeType !== 1 ||
							!node.matches('div.error') ||
							!node.parentNode.closest('.ff-el-input--content')
						) {
							return;
						}
						const content = node.parentNode.closest(
							'.ff-el-input--content'
						);
						node.id = node.id || 'fsg-form-error-' + ++count;
						node.removeAttribute('role');
						describedElements(content).forEach(function (el) {
							el.setAttribute('aria-describedby', node.id);
						});
						added++;
					});
					[].slice.call(m.removedNodes).forEach(function (node) {
						if (node.nodeType !== 1 || !node.id) {
							return;
						}
						[].slice
							.call(
								form.querySelectorAll(
									'[aria-describedby="' + node.id + '"]'
								)
							)
							.forEach(function (el) {
								el.removeAttribute('aria-describedby');
							});
					});
				});
				if (!added) {
					return;
				}

				const groups = form.querySelectorAll('.ff-el-is-error');
				const first = groups.length ? firstControl(groups[0]) : null;
				if (first && !first.contains(document.activeElement)) {
					first.focus();
				}
				// Set after the focus move so the two don't talk over each
				// other; clearing first makes a repeat count re-announce.
				live.textContent = '';
				setTimeout(function () {
					live.textContent =
						groups.length === 1
							? '1 field needs attention.'
							: groups.length + ' fields need attention.';
				}, 150);
			}).observe(form, { childList: true, subtree: true });
		});
})();

/**
 * Mobile menu
 *
 * At ≤900px the header links fold into a panel behind the Menu button
 * (disclosure pattern: aria-expanded on the button, no focus trap). Escape
 * or a click outside closes it; Escape returns focus to the button. Picking
 * a link closes it too, which matters for same-page links like #contact.
 * The panel's styles are in components/fsg.css; without this script, mobile
 * keeps the comp's "Get in touch"-only header.
 */
(function () {
	const header = document.querySelector('.fsg-header');
	const button = header && header.querySelector('.fsg-menu-toggle');
	const nav =
		button && document.getElementById(button.getAttribute('aria-controls'));
	if (!nav) {
		return;
	}
	const mobile = window.matchMedia('(max-width: 900px)');
	header.classList.add('has-menu-toggle');

	function setOpen(open) {
		button.setAttribute('aria-expanded', open ? 'true' : 'false');
		header.classList.toggle('is-open', open);
	}

	button.addEventListener('click', function () {
		setOpen(button.getAttribute('aria-expanded') !== 'true');
	});

	nav.addEventListener('click', function (event) {
		if (event.target.closest('a') && mobile.matches) {
			setOpen(false);
		}
	});

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && header.classList.contains('is-open')) {
			setOpen(false);
			button.focus();
		}
	});

	document.addEventListener('click', function (event) {
		if (
			header.classList.contains('is-open') &&
			!header.contains(event.target)
		) {
			setOpen(false);
		}
	});

	// Leaving the mobile layout closes the panel.
	mobile.addEventListener('change', function () {
		if (!mobile.matches) {
			setOpen(false);
		}
	});
})();

/*
 * Talent form: the area picked as "Primary area" can't also be ticked under
 * "Other areas". Its checkbox is unticked and disabled while it's the primary.
 * The server drops any overlap too (inc/forms.php), in case scripts are off.
 */
(function () {
	const forms = document.querySelectorAll('form.frm-fluent-form');
	forms.forEach(function (form) {
		const primary = form.querySelector('select[name="primary_area"]');
		const others = [].slice.call(
			form.querySelectorAll(
				'input[type="checkbox"][name="other_areas[]"]'
			)
		);
		if (!primary || !others.length) {
			return;
		}
		function sync() {
			others.forEach(function (box) {
				const isPrimary =
					'' !== primary.value && box.value === primary.value;
				if (isPrimary) {
					box.checked = false;
				}
				box.disabled = isPrimary;
			});
		}
		primary.addEventListener('change', sync);
		sync();
	});
})();
