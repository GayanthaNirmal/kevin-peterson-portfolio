/**
 * Kevin Peterson Portfolio — front-end interactions.
 *
 * Lenis smooth scrolling + GSAP ScrollTrigger animations,
 * image parallax, custom cursor, works slider, mobile menu,
 * sticky header and AJAX contact form.
 *
 * All animation states are set from JS (progressive enhancement):
 * with JS disabled the page is fully readable.
 */
(function () {
	'use strict';

	var prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var isTouch = window.matchMedia('(hover: none), (pointer: coarse)').matches;

	document.addEventListener('DOMContentLoaded', function () {
		initHeader();
		initMenu();
		initWorksSlider();
		initContactForm();

		if (!prefersReduced && window.gsap && window.ScrollTrigger) {
			gsap.registerPlugin(ScrollTrigger);
			var lenis = initLenis();
			initAnchorScroll(lenis);
			initHeroIntro();
			initReveals();
			initParallax();
		} else {
			initAnchorScroll(null);
		}

		if (!isTouch && !prefersReduced) {
			initCursor();
		}
	});

	/* ---------------------------------------------
	 * Lenis smooth scrolling, synced with ScrollTrigger
	 * ------------------------------------------- */
	function initLenis() {
		if (!window.Lenis) {
			return null;
		}

		var lenis = new Lenis({
			duration: 1.15,
			smoothWheel: true
		});

		lenis.on('scroll', ScrollTrigger.update);

		gsap.ticker.add(function (time) {
			lenis.raf(time * 1000);
		});
		gsap.ticker.lagSmoothing(0);

		return lenis;
	}

	/* ---------------------------------------------
	 * Smooth anchor navigation (nav + hero links)
	 * ------------------------------------------- */
	function initAnchorScroll(lenis) {
		document.querySelectorAll('a[href*="#"]').forEach(function (link) {
			link.addEventListener('click', function (e) {
				var hash = link.hash;
				if (!hash) {
					return;
				}
				var target = document.querySelector(hash);
				if (!target) {
					return;
				}
				e.preventDefault();

				closeMenu();

				if (lenis) {
					lenis.scrollTo(target, { offset: 0, duration: 1.4 });
				} else {
					target.scrollIntoView({ behavior: 'smooth' });
				}
			});
		});
	}

	/* ---------------------------------------------
	 * Sticky header background on scroll
	 * ------------------------------------------- */
	function initHeader() {
		var header = document.querySelector('.kp-site-header');
		if (!header) {
			return;
		}

		var onScroll = function () {
			header.classList.toggle('is-scrolled', window.scrollY > 60);
		};
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();
	}

	/* ---------------------------------------------
	 * Mobile menu
	 * ------------------------------------------- */
	function initMenu() {
		var toggle = document.querySelector('.kp-menu-toggle');
		var nav = document.querySelector('.kp-nav');
		if (!toggle || !nav) {
			return;
		}

		toggle.addEventListener('click', function () {
			var open = nav.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	}

	function closeMenu() {
		var nav = document.querySelector('.kp-nav');
		var toggle = document.querySelector('.kp-menu-toggle');
		if (nav) {
			nav.classList.remove('is-open');
		}
		if (toggle) {
			toggle.setAttribute('aria-expanded', 'false');
		}
	}

	/* ---------------------------------------------
	 * Hero intro timeline
	 * ------------------------------------------- */
	function initHeroIntro() {
		var title = document.querySelector('.kp-hero-title');
		var aside = document.querySelector('.kp-hero-aside');
		var header = document.querySelector('.kp-site-header');

		if (!title) {
			return;
		}

		var tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

		tl.from(title, { yPercent: 60, opacity: 0, duration: 1.2 });
		if (aside) {
			tl.from(aside, { y: 40, opacity: 0, duration: 1 }, '-=0.7');
		}
		if (header) {
			tl.from(header, { y: -30, opacity: 0, duration: 0.8 }, '-=0.8');
		}
	}

	/* ---------------------------------------------
	 * Scroll-triggered reveals
	 * ------------------------------------------- */
	function initReveals() {
		// Section titles slide up.
		gsap.utils.toArray('.kp-section-title').forEach(function (el) {
			gsap.from(el, {
				y: 60,
				opacity: 0,
				duration: 1,
				ease: 'power3.out',
				scrollTrigger: {
					trigger: el,
					start: 'top 88%'
				}
			});
		});

		// Small text + statements fade up.
		gsap.utils.toArray('.kp-small, .kp-statement, .kp-service, .kp-form-title, .kp-form').forEach(function (el) {
			gsap.from(el, {
				y: 34,
				opacity: 0,
				duration: 0.9,
				ease: 'power2.out',
				scrollTrigger: {
					trigger: el,
					start: 'top 92%'
				}
			});
		});

		// Works images stagger in.
		var works = gsap.utils.toArray('.kp-works-track figure');
		if (works.length) {
			gsap.from(works, {
				y: 60,
				opacity: 0,
				duration: 0.9,
				stagger: 0.1,
				ease: 'power2.out',
				scrollTrigger: {
					trigger: '.kp-works-track',
					start: 'top 85%'
				}
			});
		}
	}

	/* ---------------------------------------------
	 * Image parallax (.kp-parallax figures + hero video)
	 * ------------------------------------------- */
	function initParallax() {
		gsap.utils.toArray('.kp-parallax img').forEach(function (img) {
			gsap.fromTo(
				img,
				{ yPercent: -8 },
				{
					yPercent: 8,
					ease: 'none',
					scrollTrigger: {
						trigger: img.closest('figure') || img,
						start: 'top bottom',
						end: 'bottom top',
						scrub: true
					}
				}
			);
		});

		var heroVideo = document.querySelector('.kp-hero video');
		if (heroVideo) {
			gsap.to(heroVideo, {
				yPercent: 18,
				ease: 'none',
				scrollTrigger: {
					trigger: '.kp-hero',
					start: 'top top',
					end: 'bottom top',
					scrub: true
				}
			});
		}
	}

	/* ---------------------------------------------
	 * Custom cursor (dot + trailing ring)
	 * ------------------------------------------- */
	function initCursor() {
		var dot = document.createElement('div');
		var ring = document.createElement('div');
		dot.className = 'kp-cursor-dot';
		ring.className = 'kp-cursor-ring';
		document.body.appendChild(dot);
		document.body.appendChild(ring);
		document.body.classList.add('kp-has-cursor');

		var pos = { x: window.innerWidth / 2, y: window.innerHeight / 2 };

		var setDotX = gsap.quickSetter(dot, 'x', 'px');
		var setDotY = gsap.quickSetter(dot, 'y', 'px');
		var ringX = gsap.quickTo(ring, 'x', { duration: 0.35, ease: 'power3.out' });
		var ringY = gsap.quickTo(ring, 'y', { duration: 0.35, ease: 'power3.out' });

		window.addEventListener('mousemove', function (e) {
			pos.x = e.clientX;
			pos.y = e.clientY;
			setDotX(pos.x);
			setDotY(pos.y);
			ringX(pos.x);
			ringY(pos.y);
		});

		var hoverables = 'a, button, input, textarea, .kp-works-track figure';
		document.addEventListener('mouseover', function (e) {
			if (e.target.closest(hoverables)) {
				ring.classList.add('is-hover');
			}
		});
		document.addEventListener('mouseout', function (e) {
			if (e.target.closest(hoverables)) {
				ring.classList.remove('is-hover');
			}
		});
	}

	/* ---------------------------------------------
	 * Works slider arrows
	 * ------------------------------------------- */
	function initWorksSlider() {
		var track = document.querySelector('.kp-works-track');
		var prev = document.querySelector('.kp-prev');
		var next = document.querySelector('.kp-next');
		if (!track || !prev || !next) {
			return;
		}

		var step = function () {
			var card = track.querySelector('figure');
			return card ? card.getBoundingClientRect().width + 16 : 320;
		};

		prev.addEventListener('click', function () {
			track.scrollBy({ left: -step(), behavior: 'smooth' });
		});
		next.addEventListener('click', function () {
			track.scrollBy({ left: step(), behavior: 'smooth' });
		});
	}

	/* ---------------------------------------------
	 * AJAX contact form
	 * ------------------------------------------- */
	function initContactForm() {
		var form = document.querySelector('.kp-form');
		if (!form || typeof kpData === 'undefined') {
			return;
		}

		form.addEventListener('submit', function (e) {
			e.preventDefault();

			var msg = form.querySelector('.kp-form-msg');
			var button = form.querySelector('button[type="submit"]');
			var data = new FormData(form);
			data.append('action', 'kp_contact');
			data.append('nonce', kpData.nonce);

			button.disabled = true;
			msg.textContent = '…';
			msg.className = 'kp-form-msg';

			fetch(kpData.ajaxUrl, { method: 'POST', body: data })
				.then(function (res) {
					return res.json();
				})
				.then(function (res) {
					msg.textContent = res.data && res.data.message ? res.data.message : '';
					msg.classList.add(res.success ? 'is-success' : 'is-error');
					if (res.success) {
						form.reset();
					}
				})
				.catch(function () {
					msg.textContent = 'Network error. Please try again.';
					msg.classList.add('is-error');
				})
				.finally(function () {
					button.disabled = false;
				});
		});
	}
})();
