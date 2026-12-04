/**
 * DIGIMADI MEDIA — Interactive Experience & Hardened PHP API Integration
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
    // 1. STICKY HEADER, MOBILE DRAWER & DRAWER ACCORDIONS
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

    document.querySelectorAll('.dm-drawer-acc-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const group = btn.closest('.dm-drawer-group');
            if (!group) return;
            const willOpen = !group.classList.contains('is-open');
            group.classList.toggle('is-open', willOpen);
            btn.setAttribute('aria-expanded', String(willOpen));
        });
    });

    // =========================================================================
    // 2. SCROLL SAFETY & HASH ANCHOR SMOOTHING (ZERO BLANK SECTION GAPS)
    // =========================================================================
    document.querySelectorAll('.dm-reveal, .dm-reveal-child').forEach((el) => {
        el.classList.add('is-visible');
    });

    // =========================================================================
    // 3. HERO 3D PARTICLE VORTEX SCULPTURE + 3-SECOND SHOWCASE CYCLER
    // =========================================================================
    const heroCanvas = document.getElementById('dmHeroParticleCanvas');
    if (heroCanvas && heroCanvas.getContext) {
        const hCtx = heroCanvas.getContext('2d');
        let hW = 0;
        let hH = 0;
        let spherePts = [];
        let heroVisible = true;
        let hAnimId = null;
        let targetTiltX = 0;
        let targetTiltY = 0;
        let curTiltX = 0;
        let curTiltY = 0;

        const buildSphere = () => {
            const dpr = Math.min(window.devicePixelRatio || 1, 2);
            const rect = heroCanvas.getBoundingClientRect();
            hW = rect.width;
            hH = rect.height;
            heroCanvas.width = Math.max(1, Math.floor(hW * dpr));
            heroCanvas.height = Math.max(1, Math.floor(hH * dpr));
            hCtx.setTransform(dpr, 0, 0, dpr, 0, 0);

            const total = hW < 768 ? 420 : 760;
            const golden = Math.PI * (3 - Math.sqrt(5));
            spherePts = [];
            for (let i = 0; i < total; i++) {
                const y = 1 - (i / (total - 1)) * 2;
                const radiusAtY = Math.sqrt(Math.max(0, 1 - y * y));
                const theta = golden * i;
                spherePts.push({
                    x: Math.cos(theta) * radiusAtY,
                    y: y,
                    z: Math.sin(theta) * radiusAtY,
                    wave: i * 0.08,
                    hue: i % 5 === 0 ? 'teal' : (i % 7 === 0 ? 'cobalt' : 'white'),
                    size: (i % 6 === 0) ? 2.1 : 1.4,
                });
            }
        };

        const renderHeroSphere = (time) => {
            if (!heroVisible) {
                hAnimId = null;
                return;
            }
            hCtx.clearRect(0, 0, hW, hH);

            curTiltX += (targetTiltX - curTiltX) * 0.05;
            curTiltY += (targetTiltY - curTiltY) * 0.05;

            const angleY = time * 0.00028 + curTiltX * 0.45;
            const angleX = 0.25 + Math.sin(time * 0.00018) * 0.14 + curTiltY * 0.35;
            const cosY = Math.cos(angleY);
            const sinY = Math.sin(angleY);
            const cosX = Math.cos(angleX);
            const sinX = Math.sin(angleX);

            const cx = hW < 920 ? hW * 0.5 : hW * 0.46;
            const cy = hH * 0.5;
            const baseR = Math.min(hW, hH) * (hW < 768 ? 0.38 : 0.42);
            const perspective = baseR * 3.1;

            for (let i = 0; i < spherePts.length; i++) {
                const p = spherePts[i];
                const pulse = 1 + Math.sin(time * 0.0014 + p.wave) * 0.075;
                const px = p.x * pulse;
                const py = p.y * pulse;
                const pz = p.z * pulse;

                const rx = px * cosY - pz * sinY;
                const rz1 = px * sinY + pz * cosY;
                const ry = py * cosX - rz1 * sinX;
                const rz = py * sinX + rz1 * cosX;

                const zWorld = rz * baseR;
                const scale = perspective / (perspective + zWorld + baseR);
                const sx = cx + rx * baseR * scale;
                const sy = cy + ry * baseR * scale;
                const depthAlpha = Math.max(0.08, Math.min(0.85, (1 - rz) * 0.45));

                if (p.hue === 'teal') {
                    hCtx.fillStyle = `rgba(0, 212, 180, ${depthAlpha})`;
                } else if (p.hue === 'cobalt') {
                    hCtx.fillStyle = `rgba(56, 189, 248, ${depthAlpha * 0.9})`;
                } else {
                    hCtx.fillStyle = `rgba(241, 245, 249, ${depthAlpha * 0.78})`;
                }

                hCtx.beginPath();
                hCtx.arc(sx, sy, Math.max(0.7, p.size * scale), 0, Math.PI * 2);
                hCtx.fill();
            }

            hAnimId = requestAnimationFrame(renderHeroSphere);
        };

        buildSphere();
        window.addEventListener('resize', buildSphere);
        heroCanvas.closest('.dm-hero')?.addEventListener('mousemove', (e) => {
            targetTiltX = (e.clientX / Math.max(1, window.innerWidth) - 0.5) * 1.4;
            targetTiltY = (e.clientY / Math.max(1, window.innerHeight) - 0.5) * 1.1;
        });

        if ('IntersectionObserver' in window) {
            const hObs = new IntersectionObserver((entries) => {
                heroVisible = entries[0]?.isIntersecting ?? true;
                if (heroVisible && !hAnimId) hAnimId = requestAnimationFrame(renderHeroSphere);
            });
            hObs.observe(heroCanvas);
        }
        hAnimId = requestAnimationFrame(renderHeroSphere);
    }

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
            heroTimer = setInterval(() => activateHeroScene(heroIdx + 1), 3000);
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
            modalReelTimer = setInterval(() => renderModalReel(modalReelIdx + 1), 3000);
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
    // 4. INTERACTIVE CAPABILITIES & EXPANDING STRIP
    // =========================================================================
    const capItems  = document.querySelectorAll('.dm-cap-item');
    const capImg    = document.getElementById('dmCapImg');
    const capNum    = document.getElementById('dmCapNum');
    const capTitle  = document.getElementById('dmCapTitle');
    const capDesc   = document.getElementById('dmCapDesc');
    const capWhy    = document.getElementById('dmCapWhy');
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
        if (capNum) capNum.textContent = `${cap.num} / SERVICE`;
        if (capTitle) capTitle.textContent = cap.title;
        if (capDesc) capDesc.textContent = cap.description;
        if (capWhy) {
            capWhy.innerHTML = '';
            if (cap.why_needed) {
                const strong = document.createElement('strong');
                strong.textContent = 'Why Your Business Needs This: ';
                const span = document.createElement('span');
                span.textContent = cap.why_needed;
                capWhy.appendChild(strong);
                capWhy.appendChild(span);
            }
        }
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
    // 5. PORTFOLIO FILTERING & CASE STUDY MODAL (WITH LIVE URL BUTTON)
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
    const caseLiveBtn = document.getElementById('dmCaseLiveBtn');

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
                if (caseLiveBtn) {
                    const url = (data.live_url || '').trim();
                    if (/^https?:\/\//i.test(url)) {
                        caseLiveBtn.href = url;
                        caseLiveBtn.hidden = false;
                    } else {
                        caseLiveBtn.hidden = true;
                    }
                }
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
    // 6. DEVICE LAB SWITCHER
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
    // 7. SECTION PARTICLE & THREAD MESH CANVAS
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
    // 8. PACKAGE CURRENCY TOGGLE & LIVE +50% ESTIMATOR WITH DELIVERY TIMELINE
    // =========================================================================
    const pkgCurrBtns = document.querySelectorAll('.dm-pkg-curr-btn');
    pkgCurrBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const curr = btn.getAttribute('data-pkg-curr') || 'NGN';
            pkgCurrBtns.forEach((b) => b.classList.toggle('is-active', b === btn));
            document.querySelectorAll('.dm-price-figure').forEach((fig) => {
                const ngn = fig.getAttribute('data-ngn') || '';
                const usd = fig.getAttribute('data-usd') || '';
                const mainEl = fig.querySelector('.dm-price-main');
                const altEl  = fig.querySelector('.dm-price-alt');
                if (curr === 'USD') {
                    if (mainEl) mainEl.textContent = usd;
                    if (altEl) altEl.textContent = ngn;
                } else {
                    if (mainEl) mainEl.textContent = ngn;
                    if (altEl) altEl.textContent = usd;
                }
            });
        });
    });

    const estState = {
        project_type: 'business-website',
        timeline: 'standard',
        currency: 'NGN',
        features: [],
    };

    const estPriceEl     = document.getElementById('dmEstPrice');
    const estSecondaryEl = document.getElementById('dmEstSecondary');
    const estLabelEl     = document.getElementById('dmEstLabel');
    const estTimelineEl  = document.getElementById('dmEstTimeline');
    const estDepositEl   = document.getElementById('dmEstDeposit');
    const estFeedbackEl  = document.getElementById('dmEstFeedback');
    const saveEstBtn     = document.getElementById('dmSaveEstimateBtn');

    const computeEstimateLocal = () => {
        const bases = {
            'basic-website':        { label: '01. Basic Website (1–4 Pages)', ngn: 300000, usd: 200, support: '14 days support', plus: false },
            'business-website':     { label: '02. Business Website (5–7 Pages)', ngn: 450000, usd: 300, support: '30 days support', plus: false },
            'professional-website': { label: '03. Professional Website (8–12 Pages)', ngn: 675000, usd: 450, support: '45 days support', plus: false },
            'enterprise-website':   { label: '04. Premium Enterprise Website (13–20 Pages)', ngn: 1125000, usd: 750, support: '60 days support', plus: false },
            'custom-solution':      { label: '05. Enterprise Custom Solution (20+ / Custom)', ngn: 1800000, usd: 1200, support: 'Dedicated agreement', plus: true },
            'android-app':          { label: 'Android Application', ngn: 750000, usd: 500, support: 'Testing & deployment', plus: false },
            'mobile-app-pro':       { label: 'Professional Mobile App', ngn: 1350000, usd: 900, support: 'Cross-platform & auth', plus: false },
            'custom-software':      { label: 'Custom Business Software / Management System', ngn: 1050000, usd: 700, support: 'Custom scoped delivery', plus: true },
        };
        const addons = {
            extra_page:   { ngn: 30000,  usd: 20 },
            logo_design:  { ngn: 52500,  usd: 35 },
            speed_opt:    { ngn: 60000,  usd: 40 },
            content_copy: { ngn: 60000,  usd: 40 },
            seo_services: { ngn: 90000,  usd: 60 },
            redesign:     { ngn: 150000, usd: 100 },
            maintenance:  { ngn: 45000,  usd: 30 },
        };
        const timelines = {
            asap:     'Fast-Track / ASAP',
            standard: 'Standard (2–4 Weeks)',
            extended: 'Long-Term (1–3 Months)',
            flexible: 'Anytime / Flexible',
        };

        const base = bases[estState.project_type] || bases['business-website'];
        let totalNgn = base.ngn;
        let totalUsd = base.usd;
        estState.features.forEach((f) => {
            if (addons[f]) {
                totalNgn += addons[f].ngn;
                totalUsd += addons[f].usd;
            }
        });
        const suffix = base.plus ? '+' : '';
        const fmtNgn = `₦${totalNgn.toLocaleString()}${suffix}`;
        const fmtUsd = `$${totalUsd.toLocaleString()}${suffix} USD`;
        const isUsd = estState.currency === 'USD';
        const depositVal = isUsd ? `$${Math.round(totalUsd * 0.6).toLocaleString()}` : `₦${Math.round(totalNgn * 0.6).toLocaleString()}`;
        return {
            ok: true,
            project_label: base.label,
            timeline_est: base.support,
            delivery_speed: timelines[estState.timeline] || timelines.standard,
            formatted: isUsd ? fmtUsd : fmtNgn,
            secondary: isUsd ? fmtNgn : fmtUsd,
            deposit_note: `60% deposit: ${depositVal}`,
            reference: 'ESTIMATE',
        };
    };

    const applyEstimateUI = (data) => {
        if (!data) return;
        if (estPriceEl) estPriceEl.textContent = data.formatted || '';
        if (estSecondaryEl) estSecondaryEl.textContent = data.secondary || '';
        if (estLabelEl) estLabelEl.textContent = data.project_label || '';
        if (estTimelineEl) estTimelineEl.textContent = `${data.timeline_est || ''} • ${data.delivery_speed || ''}`;
        if (estDepositEl) estDepositEl.textContent = data.deposit_note || '';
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
                applyEstimateUI(data);
                return data;
            }
        } catch {
            const fallback = computeEstimateLocal();
            applyEstimateUI(fallback);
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
            estState.currency = btn.getAttribute('data-currency') || 'NGN';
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
                    const addonTxt = estState.features.length ? estState.features.join(', ') : 'None selected';
                    msgField.value = `Estimate Reference: ${data.reference || 'Draft'}\nPackage: ${data.project_label}\nDelivery Speed: ${data.delivery_speed || 'Standard (2–4 Weeks)'}\nEstimated Total: ${data.formatted} (${data.secondary || ''})\n${data.deposit_note || ''}\nAdditional Services: ${addonTxt}\n\nProject details: `;
                }
                document.getElementById('contact')?.scrollIntoView({ behavior: 'smooth' });
            }
        });
    }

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
    // 9. TESTIMONIALS CAROUSEL & INTERACTIVE FAQ ACCORDION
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
    // 10. HARDENED PHP CONTACT BRIEF FORM & NEWSLETTER SIGNUP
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
                    contactFeedback.textContent = 'Brief prepared! Visit digimadi.media on our live server or email hello@digimadi.media to send directly.';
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
                if (newsStatus) newsStatus.textContent = 'Static preview mode — submit via digimadi.media live PHP server.';
            }
        });
    }
})();
