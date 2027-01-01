(function () {
	'use strict';

	// 1. Progressive GPU Scroll-Reveal (IntersectionObserver, zero main-thread scroll lag)
	var revealNodes = document.querySelectorAll('[data-reveal]');
	var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	if (!reduceMotion && 'IntersectionObserver' in window && revealNodes.length > 0) {
		document.documentElement.classList.add('ag-anim-ready');

		var observer = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						var el = entry.target;
						var delay = el.getAttribute('data-reveal-delay');
						if (delay) {
							el.style.setProperty('--ag-reveal-delay', delay + 'ms');
						}
						el.classList.add('is-visible');
						observer.unobserve(el);
					}
				});
			},
			{
				threshold: 0.08,
				rootMargin: '0px 0px -32px 0px'
			}
		);

		revealNodes.forEach(function (node) {
			observer.observe(node);
		});
	}

	// 1b. Premium Metrics Count-Up (numbers animate; text metrics remain static)
	var metricNums = document.querySelectorAll('.ag-metrics-bar__num');
	if (!reduceMotion && 'IntersectionObserver' in window && metricNums.length > 0) {
		metricNums.forEach(function (el) {
			var original = el.textContent;
			if (!/\d/.test(original)) {
				return;
			}
			el.setAttribute('aria-label', original.trim());
			var parts = original.split(/(\d+)/);
			el.textContent = '';
			var numberSpans = [];
			parts.forEach(function (part) {
				if (/^\d+$/.test(part)) {
					var span = document.createElement('span');
					span.textContent = part;
					span.setAttribute('aria-hidden', 'true');
					el.appendChild(span);
					numberSpans.push({ el: span, target: parseInt(part, 10), raw: part });
				} else if (part !== '') {
					el.appendChild(document.createTextNode(part));
				}
			});
			if (numberSpans.length === 0) {
				el.textContent = original;
				el.removeAttribute('aria-label');
				return;
			}
			var started = false;
			var runCount = function () {
				if (started) {
					return;
				}
				started = true;
				var duration = 920;
				var startTime = 0;
				var tick = function (now) {
					if (!startTime) {
						startTime = now;
					}
					var progress = Math.min((now - startTime) / duration, 1);
					var eased = 1 - Math.pow(1 - progress, 3);
					numberSpans.forEach(function (item) {
						var isYear = item.target >= 1900 && item.target <= 2100 && item.raw.length === 4;
						var from = isYear ? item.target - 18 : 0;
						item.el.textContent = String(Math.round(from + (item.target - from) * eased));
					});
					if (progress < 1) {
						window.requestAnimationFrame(tick);
					}
				};
				window.requestAnimationFrame(tick);
			};
			var metricObserver = new IntersectionObserver(
				function (entries) {
					entries.forEach(function (entry) {
						if (entry.isIntersecting) {
							runCount();
							metricObserver.unobserve(entry.target);
						}
					});
				},
				{ threshold: 0.4 }
			);
			metricObserver.observe(el);
		});
	}

	// 1c. Org Chart Sequential Stagger + Line Draw Delays
	var orgTree = document.querySelector('.ag-org-tree');
	if (orgTree) {
		orgTree.querySelectorAll('.ag-org-tree__node').forEach(function (node, index) {
			node.style.setProperty('--ag-org-delay', (110 + index * 65) + 'ms');
		});
		orgTree.querySelectorAll('.ag-org-tree__connector').forEach(function (line, index) {
			line.style.setProperty('--ag-org-line-delay', (70 + index * 110) + 'ms');
		});
		orgTree.querySelectorAll('.ag-org-tree__row').forEach(function (row, index) {
			row.style.setProperty('--ag-org-row-delay', (160 + index * 120) + 'ms');
		});
	}

	// 1d. Subtle Hero Parallax (GPU transform, passive scroll)
	var heroSection = document.querySelector('.ag-hero');
	var heroBg = heroSection ? heroSection.querySelector('.ag-hero__bg-img') : null;
	if (heroSection && heroBg && !reduceMotion && window.requestAnimationFrame) {
		var heroTicking = false;
		var updateHeroParallax = function () {
			heroTicking = false;
			var rect = heroSection.getBoundingClientRect();
			if (rect.bottom < -120 || rect.top > window.innerHeight + 120) {
				return;
			}
			var scrolled = Math.max(0, Math.min(-rect.top, heroSection.offsetHeight));
			heroBg.style.transform = 'translate3d(0, ' + (scrolled * 0.12).toFixed(2) + 'px, 0) scale(1.06)';
		};
		var requestHeroParallax = function () {
			if (!heroTicking) {
				heroTicking = true;
				window.requestAnimationFrame(updateHeroParallax);
			}
		};
		window.addEventListener('scroll', requestHeroParallax, { passive: true });
		window.addEventListener('resize', requestHeroParallax, { passive: true });
		updateHeroParallax();
	}

	// 2. Passive Header Elevation on Scroll
	var header = document.getElementById('site-header');
	if (header) {
		var onScroll = function () {
			if (window.scrollY > 12) {
				header.classList.add('is-scrolled');
			} else {
				header.classList.remove('is-scrolled');
			}
		};
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();
	}

	// 3. Mobile Navigation Drawer Toggle
	var navToggle = document.getElementById('ag-nav-toggle');
	var siteNav = document.getElementById('site-nav');

	if (navToggle && siteNav) {
		navToggle.addEventListener('click', function () {
			var expanded = navToggle.getAttribute('aria-expanded') === 'true';
			navToggle.setAttribute('aria-expanded', String(!expanded));
			siteNav.classList.toggle('is-open');
		});

		siteNav.querySelectorAll('a').forEach(function (link) {
			link.addEventListener('click', function () {
				siteNav.classList.remove('is-open');
				navToggle.setAttribute('aria-expanded', 'false');
			});
		});
	}

	// 4. Construction Project Category Filter with Smooth Transition
	var filterButtons = document.querySelectorAll('.ag-filter-btn');
	var projectCards = document.querySelectorAll('.ag-project-card');

	if (filterButtons.length > 0 && projectCards.length > 0) {
		filterButtons.forEach(function (btn) {
			btn.addEventListener('click', function () {
				var target = btn.getAttribute('data-filter') || 'all';

				filterButtons.forEach(function (b) {
					b.classList.remove('is-active');
				});
				btn.classList.add('is-active');

				projectCards.forEach(function (card) {
					var cats = (card.getAttribute('data-categories') || '').split(/\s+/);
					var match = target === 'all' || cats.indexOf(target) !== -1;

					if (match) {
						card.classList.remove('is-hidden');
						if (!reduceMotion && card.animate) {
							card.animate(
								[
									{ opacity: 0, transform: 'translate3d(0, 10px, 0)' },
									{ opacity: 1, transform: 'translate3d(0, 0, 0)' }
								],
								{ duration: 280, easing: 'cubic-bezier(0.22, 1, 0.36, 1)' }
							);
						}
					} else {
						card.classList.add('is-hidden');
					}
				});
			});
		});
	}

	// 5. On-Demand Lazy Multi-Document PDF Viewer Modal (Company Profile, Annual & Sustainability Reports)
	var pdfModal = document.getElementById('ag-pdf-modal');
	var pdfModalTitle = document.getElementById('ag-pdf-modal-title');
	var pdfModalDownload = document.getElementById('ag-pdf-modal-download');
	var pdfFrameWrap = document.getElementById('ag-pdf-frame-wrap');
	var pdfTriggers = document.querySelectorAll('.ag-open-pdf-trigger');
	var activePdfUrl = '';
	var pdfCloseTimer = null;

	if (pdfModal && pdfFrameWrap && pdfTriggers.length > 0) {
		var openPdfModal = function (url, title) {
			if (pdfCloseTimer) {
				window.clearTimeout(pdfCloseTimer);
				pdfCloseTimer = null;
			}
			pdfModal.classList.remove('is-closing');
			if (pdfModalTitle && title) {
				pdfModalTitle.textContent = title;
			}
			if (pdfModalDownload && url) {
				pdfModalDownload.href = url;
			}
			var iframe = pdfFrameWrap.querySelector('iframe');
			if (!iframe) {
				iframe = document.createElement('iframe');
				iframe.title = title || 'Pratinjau Dokumen Perusahaan';
				pdfFrameWrap.appendChild(iframe);
			}
			if (activePdfUrl !== url) {
				iframe.src = url + '#view=FitH';
				activePdfUrl = url;
			}
			pdfModal.hidden = false;
			document.body.style.overflow = 'hidden';
		};

		var closePdfModal = function () {
			if (pdfModal.hidden || pdfModal.classList.contains('is-closing')) {
				return;
			}
			document.body.style.overflow = '';
			if (reduceMotion) {
				pdfModal.classList.remove('is-closing');
				pdfModal.hidden = true;
				return;
			}
			pdfModal.classList.add('is-closing');
			pdfCloseTimer = window.setTimeout(function () {
				pdfModal.classList.remove('is-closing');
				pdfModal.hidden = true;
				pdfCloseTimer = null;
			}, 210);
		};

		pdfTriggers.forEach(function (trigger) {
			trigger.addEventListener('click', function () {
				var url = trigger.getAttribute('data-pdf-url');
				var title = trigger.getAttribute('data-pdf-title') || 'Dokumen Resmi Perusahaan';
				if (url) {
					openPdfModal(url, title);
				}
			});
		});

		pdfModal.querySelectorAll('[data-close-pdf]').forEach(function (el) {
			el.addEventListener('click', closePdfModal);
		});

		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && !pdfModal.hidden) {
				closePdfModal();
			}
		});
	}
})();
