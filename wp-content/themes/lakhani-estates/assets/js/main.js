/**
 * Lakhani Estates — Frontend Interactions
 * Sticky header, Cabin-Tour scroll-through hero transition, floor plan tabs,
 * live portfolio filtering, gallery lightbox, and AJAX inquiry submission.
 */
(function () {
	'use strict';

	function initStickyHeader() {
		const header = document.getElementById('lk-site-header');
		if (!header) return;

		const updateHeader = () => {
			if (window.scrollY > 40) {
				header.classList.add('is-scrolled');
			} else {
				header.classList.remove('is-scrolled');
			}
		};

		updateHeader();
		window.addEventListener('scroll', updateHeader, { passive: true });
	}

	function initMobileAndSearch() {
		const toggle = document.querySelector('.lk-mobile-toggle');
		const drawer = document.getElementById('lk-mobile-drawer');
		if (toggle && drawer) {
			toggle.addEventListener('click', () => {
				const isOpen = !drawer.hasAttribute('hidden');
				if (isOpen) {
					drawer.setAttribute('hidden', '');
					toggle.setAttribute('aria-expanded', 'false');
				} else {
					drawer.removeAttribute('hidden');
					toggle.setAttribute('aria-expanded', 'true');
				}
			});
		}

		const searchTrigger = document.querySelector('.lk-search-trigger');
		const searchOverlay = document.getElementById('lk-search-overlay');
		const searchClose = document.querySelector('.lk-search-close');
		if (searchTrigger && searchOverlay) {
			searchTrigger.addEventListener('click', () => {
				const isHidden = searchOverlay.hasAttribute('hidden');
				if (isHidden) {
					searchOverlay.removeAttribute('hidden');
					searchTrigger.setAttribute('aria-expanded', 'true');
					const input = searchOverlay.querySelector('input[type="search"]');
					if (input) input.focus();
				} else {
					searchOverlay.setAttribute('hidden', '');
					searchTrigger.setAttribute('aria-expanded', 'false');
				}
			});
		}
		if (searchClose && searchOverlay) {
			searchClose.addEventListener('click', () => {
				searchOverlay.setAttribute('hidden', '');
				if (searchTrigger) searchTrigger.setAttribute('aria-expanded', 'false');
			});
		}
	}

	function initHeroShowcase() {
		const heroes = document.querySelectorAll('.lk-hero-showcase');
		heroes.forEach((hero) => {
			const toggleBtn = hero.querySelector('.lk-hero-view-toggle');
			const hotspotBtn = hero.querySelector('.lk-hero-hotspot');
			let manualLock = false;

			const setInterior = (active) => {
				hero.classList.toggle('is-interior-active', active);
				if (toggleBtn) {
					toggleBtn.textContent = active ? 'Exterior View' : 'Step Inside';
				}
			};

			const toggleInterior = () => {
				manualLock = !hero.classList.contains('is-interior-active');
				setInterior(manualLock);
			};

			if (toggleBtn) toggleBtn.addEventListener('click', toggleInterior);
			if (hotspotBtn) hotspotBtn.addEventListener('click', toggleInterior);

			// Cabin-Tour inspired gentle scroll-through interior transition
			window.addEventListener(
				'scroll',
				() => {
					if (manualLock) return;
					const rect = hero.getBoundingClientRect();
					if (rect.height <= 0) return;
					const scrolledRatio = Math.max(0, -rect.top / rect.height);
					setInterior(scrolledRatio > 0.16 && scrolledRatio < 0.95);
				},
				{ passive: true }
			);
		});
	}

	function initPortfolioFilters() {
		document.querySelectorAll('.lk-portfolio-wrapper').forEach((wrapper) => {
			const pills = wrapper.querySelectorAll('.lk-filter-pill');
			const cards = wrapper.querySelectorAll('.lk-project-card');
			if (!pills.length || !cards.length) return;

			pills.forEach((pill) => {
				pill.addEventListener('click', () => {
					const filter = pill.getAttribute('data-filter') || 'all';
					pills.forEach((p) => p.classList.remove('is-active'));
					pill.classList.add('is-active');

					cards.forEach((card) => {
						const cats = (card.getAttribute('data-categories') || '').split(',');
						if (filter === 'all' || cats.includes(filter)) {
							card.style.display = '';
						} else {
							card.style.display = 'none';
						}
					});
				});
			});
		});
	}

	function initFloorPlanTabs() {
		document.querySelectorAll('.lk-floorplans-module').forEach((mod) => {
			const tabs = mod.querySelectorAll('.lk-plan-tab');
			const panels = mod.querySelectorAll('.lk-plan-panel');
			if (!tabs.length || !panels.length) return;

			tabs.forEach((tab) => {
				tab.addEventListener('click', () => {
					const targetId = tab.getAttribute('data-plan-target');
					tabs.forEach((t) => {
						t.classList.remove('is-active');
						t.setAttribute('aria-selected', 'false');
					});
					panels.forEach((p) => p.classList.remove('is-active'));

					tab.classList.add('is-active');
					tab.setAttribute('aria-selected', 'true');
					const activePanel = mod.querySelector('[data-plan-panel="' + targetId + '"]');
					if (activePanel) activePanel.classList.add('is-active');
				});
			});
		});
	}

	function initLightbox() {
		let lightbox = document.getElementById('lk-global-lightbox');
		if (!lightbox) {
			lightbox = document.createElement('div');
			lightbox.id = 'lk-global-lightbox';
			lightbox.className = 'lk-lightbox';
			lightbox.setAttribute('role', 'dialog');
			lightbox.setAttribute('aria-modal', 'true');
			lightbox.innerHTML =
				'<button type="button" class="lk-lightbox-close" aria-label="Close Preview">&times;</button>' +
				'<div class="lk-lightbox-content">' +
				'<img src="" alt="">' +
				'<div class="lk-lightbox-caption"></div>' +
				'</div>';
			document.body.appendChild(lightbox);
		}

		const lbImg = lightbox.querySelector('img');
		const lbCaption = lightbox.querySelector('.lk-lightbox-caption');
		const closeBtn = lightbox.querySelector('.lk-lightbox-close');

		const closeLightbox = () => lightbox.classList.remove('is-open');
		closeBtn.addEventListener('click', closeLightbox);
		lightbox.addEventListener('click', (e) => {
			if (e.target === lightbox) closeLightbox();
		});
		document.addEventListener('keydown', (e) => {
			if (e.key === 'Escape' && lightbox.classList.contains('is-open')) {
				closeLightbox();
			}
		});

		document.addEventListener('click', (e) => {
			const trigger = e.target.closest('[data-lk-lightbox]');
			if (!trigger) return;
			e.preventDefault();
			const src = trigger.getAttribute('data-lk-lightbox');
			const caption = trigger.getAttribute('data-lk-caption') || '';
			if (!src) return;
			lbImg.src = src;
			lbImg.alt = caption;
			lbCaption.textContent = caption;
			lightbox.classList.add('is-open');
		});
	}

	function initRevealAnimations() {
		const items = document.querySelectorAll('[data-lk-reveal]');
		if (!items.length) return;

		if (!('IntersectionObserver' in window)) {
			items.forEach((el) => el.classList.add('is-revealed'));
			return;
		}

		const observer = new IntersectionObserver(
			(entries) => {
				entries.forEach((entry) => {
					if (entry.isIntersecting) {
						entry.target.classList.add('is-revealed');
						observer.unobserve(entry.target);
					}
				});
			},
			{ threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
		);

		items.forEach((el) => observer.observe(el));
	}

	function initInquiryForms() {
		document.querySelectorAll('.lk-ajax-inquiry-form').forEach((form) => {
			form.addEventListener('submit', async (e) => {
				e.preventDefault();
				const feedback = form.querySelector('.lk-form-feedback');
				const submitBtn = form.querySelector('button[type="submit"]');
				const originalText = submitBtn ? submitBtn.textContent : '';

				if (feedback) {
					feedback.className = 'lk-form-feedback';
					feedback.textContent = '';
				}
				if (submitBtn) {
					submitBtn.disabled = true;
					submitBtn.textContent = (window.lakhaniConfig && window.lakhaniConfig.i18n.sending) || 'Sending...';
				}

				try {
					const formData = new FormData(form);
					formData.append('action', 'lakhani_submit_inquiry');
					if (window.lakhaniConfig && window.lakhaniConfig.inquiryNonce) {
						formData.append('nonce', window.lakhaniConfig.inquiryNonce);
					}

					const response = await fetch(
						(window.lakhaniConfig && window.lakhaniConfig.ajaxUrl) || '/wp-admin/admin-ajax.php',
						{
							method: 'POST',
							body: formData,
							credentials: 'same-origin',
						}
					);
					const result = await response.json();

					if (result && result.success) {
						if (feedback) {
							feedback.classList.add('is-success');
							feedback.textContent = result.data.message || 'Thank you! Your inquiry has been received.';
						}
						form.reset();
					} else {
						throw new Error((result && result.data && result.data.message) || 'Submission error');
					}
				} catch (err) {
					if (feedback) {
						feedback.classList.add('is-error');
						feedback.textContent = err.message || 'Unable to send inquiry right now.';
					}
				} finally {
					if (submitBtn) {
						submitBtn.disabled = false;
						submitBtn.textContent = originalText;
					}
				}
			});
		});
	}

	function initButtonClickStates() {
		document.addEventListener('click', (e) => {
			const btn = e.target.closest('.lk-btn');
			if (!btn) return;
			btn.classList.toggle('is-clicked');
		});
	}

	document.addEventListener('DOMContentLoaded', () => {
		initStickyHeader();
		initMobileAndSearch();
		initHeroShowcase();
		initPortfolioFilters();
		initFloorPlanTabs();
		initLightbox();
		initRevealAnimations();
		initInquiryForms();
		initButtonClickStates();
	});
})();
