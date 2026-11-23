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
 * - Ticks every 60ms; each tile settles at a time set by its index.
 * - With `prefers-reduced-motion: reduce` nothing auto-plays. The server
 *   renders the settled state, so the page reads correctly without motion.
 */
(function () {
	const reduce =
		window.matchMedia &&
		window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	const POOL = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
	const COLORS = ['#FD62A6', '#2A84FC', '#FF895D', '#6926AD', '#1752B8'];

	function play(group) {
		if (group._t) {
			clearInterval(group._t);
		}
		const tiles = [].slice.call(group.children).filter(function (t) {
			return t.hasAttribute('data-ch') || t.hasAttribute('data-blank');
		});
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
					t.style.background = COLORS[(i + tick) % COLORS.length];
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
