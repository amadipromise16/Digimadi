/**
 * DIGIMADI MEDIA — Interactive Experience & PHP API Integration
 */
(function () {
    'use strict';

    const body = document.body;
    const csrfToken = body.getAttribute('data-csrf') || '';

    const parsePayload = (id) => {
        const el = document.getElementById(id);
        if (!el) return [];
        try {
            return JSON.parse(el.textContent || '[]');
        } catch {
            return [];
        }
    };

    const capabilitiesData = parsePayload('dmCapabilitiesPayload');
    const deviceLabData    = parsePayload('dmDeviceLabPayload');
    const reelData         = parsePayload('dmReelPayload');

    // =========================================================================
    // 1. PRELOADER CURTAIN + 3-SECOND LAPTOP OPENING TRIGGER
    // =========================================================================
    const preloader   = document.getElementById('dmPreloader');
    const laptopStage = document.getElementById('dmLaptopStage');

    const startEntrance = () => {
        if (preloader) {
            setTimeout(() => {
                preloader.classList.add('is-done');
                if (laptopStage) {
                    requestAnimationFrame(() => laptopStage.classList.add('is-opened'));
                }
            }, 480);
        } else if (laptopStage) {
            laptopStage.classList.add('is-opened');
        }
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', startEntrance);
    } else {
        startEntrance();
    }

    // =========================================================================
    // 2. STICKY HEADER & MOBILE DRAWER
    // =========================================================================
    const header         = document.getElementById('dmHeader');
    const drawer         = document.getElementById('dmDrawer');
    const drawerBackdrop = document.getElementById('dmDrawerBackdrop');
    const menuToggle     = document.getElementById('dmMenuToggle');
    const drawerClose    = document.getElementById('dmDrawerClose');

    window.addEventListener('scroll', () => {
        if (!header) return;
        header.classList.toggle('is-scrolled', window.scrollY > 24);
    }, { passive: true });

    const setDrawer = (open) => {
        if (!drawer || !drawerBackdrop) return;
        drawer.classList.toggle('is-open', open);
        drawerBackdrop.classList.toggle('is-open', open);
        drawer.setAttribute('aria-hidden', String(!open));
        if (menuToggle) menuToggle.setAttribute('aria-expanded', String(open));
        body.style.overflow = open ? 'hidden' : '';
    };

    if (menuToggle) menuToggle.addEventListener('click', () => setDrawer(true));
    if (drawerClose) drawerClose.addEventListener('click', () => setDrawer(false));
    if (drawerBackdrop) drawerBackdrop.addEventListener('click', () => setDrawer(false));
    document.querySelectorAll('[data-drawer-close]').forEach((el) => {
        el.addEventListener('click', () => setDrawer(false));
    });

    // =========================================================================
    // 3. SCROLL-TRIGGERED CURTAIN REVEALS
    // =========================================================================
    const revealEls = document.querySelectorAll('.dm-reveal');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.14, rootMargin: '0px 0px -40px 0px' });

        revealEls.forEach((el) => observer.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }

    // =========================================================================
    // 4. HERO CYCLING 3-SCENE REEL + STUDIO SHOWREEL MODAL
    // =========================================================================
    const backdropSlides = document.querySelectorAll('.dm-backdrop-slide');
    const reelFrames     = document.querySelectorAll('.dm-reel-frame');
    const sceneTabs      = document.querySelectorAll('.dm-scene-tab');
    const stageMetric    = document.getElementById('dmStageMetric');

    let heroIdx = 0;
    let heroTimer = null;

    const activateHeroScene = (index) => {
        if (!reelFrames.length) return;
        heroIdx = ((index % reelFrames.length) + reelFrames.length) % reelFrames.length;

        backdropSlides.forEach((s, i) => s.classList.toggle('is-active', i === heroIdx));
        reelFrames.forEach((f, i) => f.classList.toggle('is-active', i === heroIdx));
        sceneTabs.forEach((t, i) => {
            t.classList.toggle('is-active', i === heroIdx);
            t.setAttribute('aria-selected', String(i === heroIdx));
            const bar = t.querySelector('.dm-scene-line i');
            if (bar) {
                bar.style.animation = 'none';
                void bar.offsetWidth;
                bar.style.animation = '';
            }
        });

        if (stageMetric && reelData[heroIdx]) {
            stageMetric.textContent = reelData[heroIdx].metric;
        }
    };

    const startHeroCycle = () => {
        if (heroTimer) clearInterval(heroTimer);
        if (reelFrames.length > 1) {
            heroTimer = setInterval(() => activateHeroScene(heroIdx + 1), 3600);
        }
    };

    sceneTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const target = Number(tab.getAttribute('data-scene-target') || 0);
            activateHeroScene(target);
            startHeroCycle();
        });
    });

    startHeroCycle();

    // Studio Showreel Cinema Modal
    const reelModal    = document.getElementById('dmReelModal');
    const openReelBtn  = document.getElementById('dmOpenReelBtn');
    const reelImg      = document.getElementById('dmReelImage');
    const reelCode     = document.getElementById('dmReelCode');
    const reelTitle    = document.getElementById('dmReelTitle');
    const reelCaption  = document.getElementById('dmReelCaption');
    const reelProgress = document.querySelector('#dmReelProgress span');
    const reelPrev     = document.getElementById('dmReelPrev');
    const reelNext     = document.getElementById('dmReelNext');
    const reelToggle   = document.getElementById('dmReelToggle');

    let modalReelIdx = 0;
    let modalReelPlaying = true;
    let modalReelTimer = null;

    const renderModalReel = (index) => {
        if (!reelData.length) return;
        modalReelIdx = ((index % reelData.length) + reelData.length) % reelData.length;
        const item = reelData[modalReelIdx];
        if (reelImg) reelImg.src = item.image;
        if (reelCode) reelCode.textContent = `SCENE ${item.code} / 0${reelData.length}`;
        if (reelTitle) reelTitle.textContent = item.title;
        if (reelCaption) reelCaption.textContent = item.caption;
        if (reelProgress) {
            reelProgress.style.width = `${((modalReelIdx + 1) / reelData.length) * 100}%`;
        }
    };

    const startModalReel = () => {
        if (modalReelTimer) clearInterval(modalReelTimer);
        if (modalReelPlaying) {
            modalReelTimer = setInterval(() => renderModalReel(modalReelIdx + 1), 3400);
        }
    };

    if (openReelBtn && reelModal) {
        openReelBtn.addEventListener('click', () => {
            reelModal.hidden = false;
            body.style.overflow = 'hidden';
            modalReelPlaying = true;
            if (reelToggle) reelToggle.textContent = 'Pause Reel';
            renderModalReel(heroIdx);
            startModalReel();
        });
    }

    if (reelPrev) reelPrev.addEventListener('click', () => { renderModalReel(modalReelIdx - 1); startModalReel(); });
    if (reelNext) reelNext.addEventListener('click', () => { renderModalReel(modalReelIdx + 1); startModalReel(); });
    if (reelToggle) {
        reelToggle.addEventListener('click', () => {
            modalReelPlaying = !modalReelPlaying;
            reelToggle.textContent = modalReelPlaying ? 'Pause Reel' : 'Play Reel';
            startModalReel();
        });
    }

    // =========================================================================
    // 5. INTERACTIVE CAPABILITIES & EXPANDING STRIP
    // =========================================================================
    const capItems  = document.querySelectorAll('.dm-cap-item');
    const capImg    = document.getElementById('dmCapImg');
    const capNum    = document.getElementById('dmCapNum');
    const capTitle  = document.getElementById('dmCapTitle');
    const capDesc   = document.getElementById('dmCapDesc');
    const capChips  = document.getElementById('dmCapChips');

    const selectCapability = (index) => {
        const cap = capabilitiesData[index];
        if (!cap) return;
        capItems.forEach((btn, i) => {
            const active = i === index;
            btn.classList.toggle('is-active', active);
            btn.setAttribute('aria-selected', String(active));
        });
        if (capImg) {
            capImg.src = cap.image;
            capImg.alt = cap.title;
        }
        if (capNum) capNum.textContent = `${cap.num} / DISCIPLINE`;
        if (capTitle) capTitle.textContent = cap.title;
        if (capDesc) capDesc.textContent = cap.description;
        if (capChips) {
            capChips.innerHTML = '';
            (cap.deliverables || []).forEach((label) => {
                const span = document.createElement('span');
                span.textContent = label;
                capChips.appendChild(span);
            });
        }
    };

    capItems.forEach((btn) => {
        btn.addEventListener('click', () => selectCapability(Number(btn.getAttribute('data-cap-index'))));
    });

    const expandPanels = document.querySelectorAll('[data-expand-panel]');
    expandPanels.forEach((panel) => {
        const activatePanel = () => {
            expandPanels.forEach((p) => p.classList.remove('is-expanded'));
            panel.classList.add('is-expanded');
        };
        panel.addEventListener('mouseenter', activatePanel);
        panel.addEventListener('click', activatePanel);
    });

    // =========================================================================
    // 6. PORTFOLIO FILTERING & CASE STUDY MODAL
    // =========================================================================
    const filterBtns   = document.querySelectorAll('.dm-filter-btn');
    const projectCards = document.querySelectorAll('.dm-project-card');

    filterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const filter = btn.getAttribute('data-filter') || 'All';
            filterBtns.forEach((b) => b.classList.remove('is-active'));
            btn.classList.add('is-active');

            projectCards.forEach((card) => {
                const cat = card.getAttribute('data-category');
                const show = filter === 'All' || cat === filter;
                card.classList.toggle('is-hidden', !show);
            });
        });
    });

    const caseModal   = document.getElementById('dmCaseModal');
    const caseImg     = document.getElementById('dmCaseImg');
    const caseCat     = document.getElementById('dmCaseCat');
    const caseClient  = document.getElementById('dmCaseClient');
    const caseTitle   = document.getElementById('dmCaseTitle');
    const caseSummary = document.getElementById('dmCaseSummary');
    const caseImpact  = document.getElementById('dmCaseImpact');
    const caseStack   = document.getElementById('dmCaseStack');

    document.querySelectorAll('.dm-inspect-case').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!caseModal) return;
            try {
                const data = JSON.parse(btn.getAttribute('data-case') || '{}');
                if (caseImg) { caseImg.src = data.image || ''; caseImg.alt = data.title || ''; }
                if (caseCat) caseCat.textContent = data.category || '';
                if (caseClient) caseClient.textContent = `${data.client || ''} (${data.year || ''})`;
                if (caseTitle) caseTitle.textContent = data.title || '';
                if (caseSummary) caseSummary.textContent = data.summary || '';
                if (caseImpact) caseImpact.textContent = data.impact || '';
                if (caseStack) {
                    caseStack.innerHTML = '';
                    (data.stack || []).forEach((s) => {
                        const span = document.createElement('span');
                        span.textContent = s;
                        caseStack.appendChild(span);
                    });
                }
                caseModal.hidden = false;
                body.style.overflow = 'hidden';
            } catch {
                // Ignore malformed payload
            }
        });
    });

    const closeAllModals = () => {
        document.querySelectorAll('.dm-modal').forEach((m) => { m.hidden = true; });
        if (modalReelTimer) clearInterval(modalReelTimer);
        body.style.overflow = '';
    };

    document.querySelectorAll('[data-modal-close]').forEach((el) => {
        el.addEventListener('click', closeAllModals);
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeAllModals();
            setDrawer(false);
        }
    });

    // =========================================================================
    // 7. DEVICE LAB SWITCHER
    // =========================================================================
    const labTabs    = document.querySelectorAll('.dm-lab-tab');
    const labImg     = document.getElementById('dmLabImg');
    const labTitle   = document.getElementById('dmLabTitle');
    const labDesc    = document.getElementById('dmLabDesc');
    const labBullets = document.getElementById('dmLabBullets');

    labTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const idx = Number(tab.getAttribute('data-lab-index') || 0);
            const mode = deviceLabData[idx];
            if (!mode) return;

            labTabs.forEach((t, i) => t.classList.toggle('is-active', i === idx));
            if (labImg) { labImg.src = mode.image; labImg.alt = mode.title; }
            if (labTitle) labTitle.textContent = mode.title;
            if (labDesc) labDesc.textContent = mode.desc;
            if (labBullets) {
                labBullets.innerHTML = '';
                (mode.bullets || []).forEach((text) => {
                    const li = document.createElement('li');
                    li.textContent = text;
                    labBullets.appendChild(li);
                });
            }
        });
    });

    // =========================================================================
    // 8. 3D PARTICLE & THREAD MESH CANVAS
    // =========================================================================
    const canvas = document.getElementById('dmParticleCanvas');
    if (canvas && canvas.getContext) {
        const ctx = canvas.getContext('2d');
        let width = 0;
        let height = 0;
        let particles = [];
        let animId = null;
        let isVisible = true;
        let mouseX = 0.5;
        let mouseY = 0.5;

        const initParticles = () => {
            const dpr = Math.min(window.devicePixelRatio || 1, 2);
            const rect = canvas.getBoundingClientRect();
            width = rect.width;
            height = rect.height;
            canvas.width = Math.max(1, Math.floor(width * dpr));
            canvas.height = Math.max(1, Math.floor(height * dpr));
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

            const count = width < 700 ? 48 : 88;
            particles = Array.from({ length: count }, (_, i) => ({
                x: Math.random() * width,
                y: Math.random() * height,
                vx: (Math.random() - 0.5) * 0.45,
                vy: (Math.random() - 0.5) * 0.35,
                r: 1.4 + Math.random() * 1.8,
                color: i % 3 === 0 ? '#00D4B4' : (i % 3 === 1 ? '#0066FF' : '#E2E8F0'),
            }));
        };

        const renderParticles = (t) => {
            if (!isVisible) {
                animId = null;
                return;
            }
            ctx.clearRect(0, 0, width, height);

            // Flowing wave threads
            for (let w = 0; w < 2; w++) {
                ctx.beginPath();
                ctx.strokeStyle = w === 0 ? 'rgba(0, 212, 180, 0.14)' : 'rgba(0, 102, 255, 0.14)';
                ctx.lineWidth = 1.4;
                for (let x = 0; x <= width; x += 24) {
                    const y = height * (0.42 + w * 0.14)
                        + Math.sin(x * 0.008 + t * 0.0012 + w * 1.4) * (28 + (mouseY - 0.5) * 24)
                        + Math.cos(x * 0.004 - t * 0.0008) * 18;
                    if (x === 0) ctx.moveTo(x, y);
                    else ctx.lineTo(x, y);
                }
                ctx.stroke();
            }

            for (let i = 0; i < particles.length; i++) {
                const p = particles[i];
                p.x += p.vx + (mouseX - 0.5) * 0.18;
                p.y += p.vy;
                if (p.x < 0) p.x = width;
                if (p.x > width) p.x = 0;
                if (p.y < 0) p.y = height;
                if (p.y > height) p.y = 0;

                ctx.beginPath();
                ctx.fillStyle = p.color;
                ctx.globalAlpha = 0.72;
                ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                ctx.fill();

                for (let j = i + 1; j < particles.length; j++) {
                    const q = particles[j];
                    const dx = p.x - q.x;
                    const dy = p.y - q.y;
                    const dist = Math.hypot(dx, dy);
                    if (dist < 115) {
                        ctx.beginPath();
                        ctx.strokeStyle = 'rgba(0, 212, 180, 0.18)';
                        ctx.globalAlpha = (1 - dist / 115) * 0.45;
                        ctx.lineWidth = 0.8;
                        ctx.moveTo(p.x, p.y);
                        ctx.lineTo(q.x, q.y);
                        ctx.stroke();
                    }
                }
            }
            ctx.globalAlpha = 1;
            animId = requestAnimationFrame(renderParticles);
        };

        initParticles();
        window.addEventListener('resize', initParticles);
        canvas.parentElement?.addEventListener('mousemove', (e) => {
            const rect = canvas.getBoundingClientRect();
            mouseX = (e.clientX - rect.left) / Math.max(1, rect.width);
            mouseY = (e.clientY - rect.top) / Math.max(1, rect.height);
        });

        if ('IntersectionObserver' in window) {
            const cObs = new IntersectionObserver((entries) => {
                isVisible = entries[0]?.isIntersecting ?? true;
                if (isVisible && !animId) {
                    animId = requestAnimationFrame(renderParticles);
                }
            });
            cObs.observe(canvas);
        }
        animId = requestAnimationFrame(renderParticles);
    }

    // =========================================================================
    // 9. INTERACTIVE PHP PROJECT SCOPE ESTIMATOR
    // =========================================================================
    const estState = {
        project_type: 'brand-website',
        pages_tier: 'standard',
        timeline: 'standard',
        currency: 'USD',
        features: [],
    };

    const estPriceEl    = document.getElementById('dmEstPrice');
    const estLabelEl    = document.getElementById('dmEstLabel');
    const estTimelineEl = document.getElementById('dmEstTimeline');
    const estFeedbackEl = document.getElementById('dmEstFeedback');
    const saveEstBtn    = document.getElementById('dmSaveEstimateBtn');

    const computeEstimateLocal = () => {
        const bases = {
            'brand-website': { label: 'Corporate / Brand Website', min: 1100, max: 1700, weeks: '2–3 weeks' },
            'web-platform':  { label: 'Custom Web App / Portal', min: 2600, max: 4200, weeks: '4–6 weeks' },
            'ecommerce':     { label: 'E-Commerce Flagship', min: 2200, max: 3600, weeks: '3–5 weeks' },
            'mobile-suite':  { label: 'Web + Mobile App Suite', min: 4500, max: 7500, weeks: '6–10 weeks' },
        };
        const mults = { compact: 1.0, standard: 1.25, enterprise: 1.6 };
        const addons = { motion_reel: 350, payments: 450, seo_pack: 400, brand_media: 550, client_cms: 500 };
        const rates = { USD: { symbol: '$', rate: 1 }, NGN: { symbol: '₦', rate: 1550 }, GBP: { symbol: '£', rate: 0.79 } };
        const base = bases[estState.project_type] || bases['brand-website'];
        const mult = (mults[estState.pages_tier] || 1.25) * (estState.timeline === 'priority' ? 1.2 : 1.0);
        const addTotal = estState.features.reduce((s, f) => s + (addons[f] || 0), 0);
        const step = estState.currency === 'NGN' ? 10000 : 50;
        const rate = rates[estState.currency] || rates.USD;
        const usdMin = Math.round((base.min * mult + addTotal) / 50) * 50;
        const usdMax = Math.round((base.max * mult + addTotal * 1.15) / 50) * 50;
        const cMin = Math.round((usdMin * rate.rate) / step) * step;
        const cMax = Math.round((usdMax * rate.rate) / step) * step;
        return {
            ok: true,
            project_label: base.label,
            timeline_est: estState.timeline === 'priority' ? `Accelerated Track (${base.weeks})` : base.weeks,
            formatted: `${rate.symbol}${cMin.toLocaleString()} – ${rate.symbol}${cMax.toLocaleString()}`,
            reference: 'PREVIEW',
            isStaticPreview: true,
        };
    };

    const computeEstimate = async (persist = false) => {
        try {
            const res = await fetch('api/estimate.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ ...estState, csrf_token: csrfToken, save_estimate: persist }),
            });
            if (!res.ok) throw new Error('Static host');
            const data = await res.json();
            if (data && data.ok) {
                if (estPriceEl) estPriceEl.textContent = data.formatted;
                if (estLabelEl) estLabelEl.textContent = data.project_label;
                if (estTimelineEl) estTimelineEl.textContent = data.timeline_est;
                return data;
            }
        } catch {
            const fallback = computeEstimateLocal();
            if (estPriceEl) estPriceEl.textContent = fallback.formatted;
            if (estLabelEl) estLabelEl.textContent = fallback.project_label;
            if (estTimelineEl) estTimelineEl.textContent = fallback.timeline_est;
            return fallback;
        }
        return null;
    };

    document.querySelectorAll('[data-est-group]').forEach((group) => {
        const key = group.getAttribute('data-est-group');
        group.querySelectorAll('.dm-chip').forEach((chip) => {
            chip.addEventListener('click', () => {
                group.querySelectorAll('.dm-chip').forEach((c) => c.classList.remove('is-active'));
                chip.classList.add('is-active');
                if (key) estState[key] = chip.getAttribute('data-value') || '';
                computeEstimate(false);
            });
        });
    });

    document.querySelectorAll('.dm-curr-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.dm-curr-btn').forEach((b) => b.classList.remove('is-active'));
            btn.classList.add('is-active');
            estState.currency = btn.getAttribute('data-currency') || 'USD';
            computeEstimate(false);
        });
    });

    document.querySelectorAll('#dmEstimatorForm input[name="features"]').forEach((chk) => {
        chk.addEventListener('change', () => {
            estState.features = Array.from(
                document.querySelectorAll('#dmEstimatorForm input[name="features"]:checked')
            ).map((i) => i.value);
            computeEstimate(false);
        });
    });

    if (saveEstBtn) {
        saveEstBtn.addEventListener('click', async () => {
            saveEstBtn.disabled = true;
            const data = await computeEstimate(true);
            saveEstBtn.disabled = false;
            if (data && data.ok) {
                if (estFeedbackEl) {
                    estFeedbackEl.textContent = `Estimate ${data.reference || ''} attached to your brief below.`;
                }
                const budgetSelect = document.getElementById('dmBudgetTier');
                const msgField     = document.getElementById('dmMessage');
                if (budgetSelect) budgetSelect.value = 'Custom Estimate Attached';
                if (msgField) {
                    const addonTxt = estState.features.length ? estState.features.join(', ') : 'Core modules only';
                    msgField.value = `Estimate Reference: ${data.reference || 'Draft'}\nPlatform: ${data.project_label} (${estState.pages_tier})\nEstimated Investment: ${data.formatted}\nAdd-ons: ${addonTxt}\n\nAdditional goals: `;
                }
                document.getElementById('contact')?.scrollIntoView({ behavior: 'smooth' });
            }
        });
    }

    // Pre-fill budget dropdown when user clicks a Package card
    document.querySelectorAll('.dm-select-tier').forEach((btn) => {
        btn.addEventListener('click', () => {
            const tierName = btn.getAttribute('data-tier') || '';
            const select = document.getElementById('dmBudgetTier');
            if (!select) return;
            Array.from(select.options).forEach((opt) => {
                if (opt.value.includes(tierName)) {
                    select.value = opt.value;
                }
            });
        });
    });

    // =========================================================================
    // 10. TESTIMONIALS CAROUSEL & FAQ ACCORDION
    // =========================================================================
    const testSlides  = document.querySelectorAll('.dm-test-slide');
    const testCounter = document.getElementById('dmTestCounter');
    const testPrev    = document.getElementById('dmTestPrev');
    const testNext    = document.getElementById('dmTestNext');
    let testIdx = 0;

    const showTestimonial = (index) => {
        if (!testSlides.length) return;
        testIdx = ((index % testSlides.length) + testSlides.length) % testSlides.length;
        testSlides.forEach((s, i) => s.classList.toggle('is-active', i === testIdx));
        if (testCounter) {
            testCounter.textContent = `0${testIdx + 1} / 0${testSlides.length}`;
        }
    };

    if (testPrev) testPrev.addEventListener('click', () => showTestimonial(testIdx - 1));
    if (testNext) testNext.addEventListener('click', () => showTestimonial(testIdx + 1));

    document.querySelectorAll('.dm-faq-trigger').forEach((btn) => {
        btn.addEventListener('click', () => {
            const item = btn.closest('.dm-faq-item');
            if (!item) return;
            const willOpen = !item.classList.contains('is-open');
            document.querySelectorAll('.dm-faq-item').forEach((other) => {
                other.classList.remove('is-open');
                other.querySelector('.dm-faq-trigger')?.setAttribute('aria-expanded', 'false');
            });
            if (willOpen) {
                item.classList.add('is-open');
                btn.setAttribute('aria-expanded', 'true');
            }
        });
    });

    // =========================================================================
    // 11. PHP CONTACT BRIEF FORM & NEWSLETTER SIGNUP
    // =========================================================================
    const contactForm     = document.getElementById('dmContactForm');
    const contactSubmit   = document.getElementById('dmContactSubmit');
    const contactFeedback = document.getElementById('dmContactFeedback');

    if (contactForm) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            contactForm.querySelectorAll('.dm-field').forEach((f) => f.classList.remove('has-error'));
            if (contactFeedback) {
                contactFeedback.textContent = '';
                contactFeedback.className = 'dm-form-feedback';
            }

            const payload = Object.fromEntries(new FormData(contactForm).entries());
            if (contactSubmit) {
                contactSubmit.disabled = true;
                contactSubmit.textContent = 'Submitting Brief...';
            }

            try {
                const res = await fetch('api/contact.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload),
                });
                const data = await res.json();

                if (data.ok) {
                    if (contactFeedback) {
                        contactFeedback.textContent = data.message;
                        contactFeedback.classList.add('is-success');
                    }
                    contactForm.reset();
                } else {
                    if (data.errors) {
                        Object.keys(data.errors).forEach((name) => {
                            const input = contactForm.querySelector(`[name="${name}"]`);
                            input?.closest('.dm-field')?.classList.add('has-error');
                        });
                    }
                    if (contactFeedback) {
                        contactFeedback.textContent = data.message || 'Please check the form fields.';
                        contactFeedback.classList.add('is-error');
                    }
                }
            } catch {
                if (contactFeedback) {
                    contactFeedback.textContent = 'Static preview mode (GitHub Pages does not run PHP). Use your XAMPP/PHP host to submit and save briefs.';
                    contactFeedback.classList.add('is-error');
                }
            } finally {
                if (contactSubmit) {
                    contactSubmit.disabled = false;
                    contactSubmit.textContent = 'Submit Project Brief';
                }
            }
        });
    }

    const newsForm   = document.getElementById('dmNewsletterForm');
    const newsStatus = document.getElementById('dmNewsletterStatus');

    if (newsForm) {
        newsForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const emailInput = document.getElementById('dmNewsletterEmail');
            const email = emailInput ? emailInput.value.trim() : '';
            if (newsStatus) newsStatus.textContent = 'Subscribing...';

            try {
                const res = await fetch('api/newsletter.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email, csrf_token: csrfToken }),
                });
                const data = await res.json();
                if (newsStatus) newsStatus.textContent = data.message || '';
                if (data.ok && emailInput) emailInput.value = '';
            } catch {
                if (newsStatus) newsStatus.textContent = 'Static preview mode — PHP server required to store subscribers.';
            }
        });
    }
})();
