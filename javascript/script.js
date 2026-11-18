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
