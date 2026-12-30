(() => {
    'use strict';

    const cfg = window.__PORTFOLIO__ || {};
    const prefersReduced = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const hasFinePointer = () => window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    const clamp = (v, min, max) => Math.min(max, Math.max(min, v));

    /* 1. Live Dhaka clock */
    function initClock() {
        const els = document.querySelectorAll('[data-clock]');
        if (!els.length) return;
        const tz = cfg.profile?.timeZone || 'Asia/Dhaka';
        const fmt = new Intl.DateTimeFormat('en-GB', { hour: '2-digit', minute: '2-digit', timeZone: tz });
        const update = () => {
            const now = fmt.format(new Date());
            els.forEach((el) => {
                el.textContent = now;
            });
        };
        update();
        setInterval(update, 15000);
    }

    /* 2. Header hide/show + glass backdrop on scroll */
    function initHeader() {
        const hdr = document.querySelector('.hdr');
        if (!hdr) return;
        let lastY = window.scrollY;
        const onScroll = () => {
            const y = window.scrollY;
            hdr.classList.toggle('is-scrolled', y > 40);
            hdr.classList.toggle('is-hidden', y > 220 && y > lastY && !document.documentElement.classList.contains('is-locked'));
            lastY = y;
        };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    /* 3. Scroll reveal observer */
    function initReveals() {
        const targets = document.querySelectorAll('[data-reveal], [data-s2b]');
        if (!targets.length) return;
        if (prefersReduced() || !('IntersectionObserver' in window)) {
            targets.forEach((el) => el.classList.add('is-visible'));
            return;
        }
        const io = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        io.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -36px 0px' }
        );
        targets.forEach((el) => io.observe(el));
    }

    /* 4. Animated stat counters */
    function initCounters() {
        const els = document.querySelectorAll('[data-count]');
        if (!els.length || prefersReduced() || !('IntersectionObserver' in window)) return;

        const animate = (el) => {
            const target = Number(el.dataset.count || 0);
            const decimals = Number(el.dataset.decimals || 0);
            const duration = 1200;
            const start = performance.now();
            const step = (now) => {
                const p = Math.min(1, (now - start) / duration);
                const eased = 1 - Math.pow(1 - p, 3);
                el.textContent = (target * eased).toFixed(decimals);
                if (p < 1) requestAnimationFrame(step);
                else el.textContent = target.toFixed(decimals);
            };
            requestAnimationFrame(step);
        };

        const io = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        animate(entry.target);
                        io.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.35 }
        );
        els.forEach((el) => io.observe(el));
    }

    /* 5. Hero Venn scroll choreography (pinned on desktop, portrait grows as you scroll!) */
    function initHeroScroll() {
        const hero = document.querySelector('[data-hero]');
        if (!hero || prefersReduced()) return;
        const portrait = hero.querySelector('.hero__portrait');
        const backChars = hero.querySelectorAll('.hero__giant--back .hero__ch');
        const frontChars = hero.querySelectorAll('.hero__giant--front .hero__ch');
        const copy = hero.querySelector('.hero__copy');
        const meta = hero.querySelector('.hero__meta');
        const mq = window.matchMedia('(min-width: 821px)');
        let ticking = false;

        const update = () => {
            ticking = false;
            const rect = hero.getBoundingClientRect();
            const scrollRange = mq.matches
                ? Math.max(1, hero.offsetHeight - window.innerHeight)
                : Math.max(1, hero.offsetHeight);
            const p = clamp(-rect.top / scrollRange, 0, 1);

            // Portrait smoothly grows (choto theke boro!) and lifts upward on scroll
            if (portrait) {
                const scale = mq.matches ? 0.90 + p * 0.22 : 1.0 + p * 0.08;
                const yPct = mq.matches ? 6 - p * 14 : -p * 10;
                portrait.style.transform = `translate3d(0, ${yPct.toFixed(2)}%, 0) scale(${scale.toFixed(4)})`;
            }

            // Giant PORTFOLIO letters spread outward & fade on scroll
            const mid = (backChars.length - 1) / 2;
            const letterOpacity = (1 - p * 0.88).toFixed(3);
            backChars.forEach((ch, i) => {
                const shift = (i - mid) * p * (mq.matches ? 26 : 12);
                const t = `translate3d(${shift.toFixed(2)}%, 0, 0)`;
                ch.style.transform = t;
                ch.style.opacity = letterOpacity;
                if (frontChars[i]) {
                    frontChars[i].style.transform = t;
                    frontChars[i].style.opacity = letterOpacity;
                }
            });

            // Copy & meta fade up cleanly during pinned desktop scroll
            if (mq.matches) {
                const copyP = clamp((p - 0.12) / 0.45, 0, 1);
                if (copy) {
                    copy.style.transform = `translate3d(0, ${(-copyP * 38).toFixed(2)}%, 0)`;
                    copy.style.opacity = (1 - copyP).toFixed(3);
                }
                const metaP = clamp((p - 0.10) / 0.35, 0, 1);
                if (meta) {
                    meta.style.opacity = (1 - metaP).toFixed(3);
                }
            } else {
                if (copy) {
                    copy.style.transform = '';
                    copy.style.opacity = '';
                }
                if (meta) meta.style.opacity = '';
            }
        };

        const schedule = () => {
            if (!ticking) {
                ticking = true;
                requestAnimationFrame(update);
            }
        };

        update();
        window.addEventListener('scroll', schedule, { passive: true });
        window.addEventListener('resize', schedule, { passive: true });
    }

    /* 6. Velocity-reactive Marquee with scroll-synced rotating stars */
    function initMarquees() {
        const els = document.querySelectorAll('[data-marquee]');
        if (!els.length || prefersReduced()) return;

        let lastScrollY = window.scrollY;
        let scrollDir = -1;
        let boost = 0;

        window.addEventListener(
            'scroll',
            () => {
                const y = window.scrollY;
                const dy = y - lastScrollY;
                if (Math.abs(dy) > 0.5) {
                    scrollDir = dy > 0 ? -1 : 1;
                    boost = Math.min(Math.abs(dy) * 0.25, 9);
                }
                lastScrollY = y;
            },
            { passive: true }
        );

        els.forEach((el) => {
            const track = el.querySelector('.marquee__track');
            const stars = el.querySelectorAll('.marquee__star');
            if (!track) return;
            let pos = 0;
            let lastTime = performance.now();
            let paused = false;

            el.addEventListener('pointerenter', () => {
                paused = true;
            });
            el.addEventListener('pointerleave', () => {
                paused = false;
            });

            const step = (now) => {
                const dt = Math.min(now - lastTime, 50);
                lastTime = now;
                const half = track.scrollWidth / 2;
                if (half > 0 && !paused) {
                    pos += scrollDir * (0.055 + boost * 0.055) * dt;
                    boost *= 0.92;
                    if (pos <= -half) pos += half;
                    if (pos > 0) pos -= half;
                    track.style.transform = `translate3d(${pos.toFixed(1)}px, 0, 0)`;
                    const rot = (pos * 0.35).toFixed(1);
                    stars.forEach((s) => {
                        s.style.transform = `rotate(${rot}deg)`;
                    });
                }
                requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        });
    }

    /* 7. Statement word-by-word scroll illumination */
    function initWordReveal() {
        const els = document.querySelectorAll('[data-reveal-words]');
        if (!els.length || prefersReduced()) return;

        const wrapTextNodes = (root, out) => {
            const nodes = [...root.childNodes];
            nodes.forEach((node) => {
                if (node.nodeType === Node.TEXT_NODE) {
                    const parts = node.textContent.split(/(\s+)/);
                    const frag = document.createDocumentFragment();
                    parts.forEach((part) => {
                        if (!part) return;
                        if (/^\s+$/.test(part)) {
                            frag.appendChild(document.createTextNode(part));
                        } else {
                            const span = document.createElement('span');
                            span.className = 'sw';
                            span.style.opacity = '0.14';
                            span.textContent = part;
                            frag.appendChild(span);
                            out.push(span);
                        }
                    });
                    root.replaceChild(frag, node);
                } else if (node.nodeType === Node.ELEMENT_NODE) {
                    wrapTextNodes(node, out);
                }
            });
        };

        const groups = [...els].map((el) => {
            const words = [];
            wrapTextNodes(el, words);
            return { el, words };
        });

        let ticking = false;
        const update = () => {
            ticking = false;
            const vh = window.innerHeight;
            groups.forEach(({ el, words }) => {
                const r = el.getBoundingClientRect();
                const start = vh * 0.85;
                const end = vh * 0.35;
                const p = clamp((start - r.top) / Math.max(1, start - end + r.height * 0.35), 0, 1);
                const count = words.length;
                words.forEach((w, i) => {
                    const wp = clamp((p * (count + 4) - i) / 4, 0, 1);
                    w.style.opacity = (0.14 + wp * 0.86).toFixed(3);
                });
            });
        };

        update();
        window.addEventListener(
            'scroll',
            () => {
                if (!ticking) {
                    ticking = true;
                    requestAnimationFrame(update);
                }
            },
            { passive: true }
        );
    }

    /* 8. Scroll-scrubbed Sketch / Wireframe / Build frame with glowing scan edge */
    function initSketchToBuild() {
        const frame = document.querySelector('[data-s2b]');
        if (!frame) return;
        const stage = frame.querySelector('[data-s2b-stage]');
        const media = frame.querySelector('.sframe__media');
        const paths = [...frame.querySelectorAll('.s2b__sketch path')];
        const wire = frame.querySelector('.s2b__wire');
        const build = frame.querySelector('.s2b__build');
        const edge = frame.querySelector('.s2b__edge');
        const tabs = frame.querySelectorAll('[data-s2b-tab]');
        if (!stage || !tabs.length) return;

        let activeIdx = -1;
        let manualOverride = false;

        const setTabUI = (idx) => {
            if (idx === activeIdx) return;
            activeIdx = idx;
            tabs.forEach((t) => {
                const on = Number(t.dataset.s2bTab) === idx;
                t.classList.toggle('is-on', on);
                t.setAttribute('aria-pressed', String(on));
            });
        };

        const applyProgress = (p) => {
            // Phase 1 (0..0.38): sketch paths draw themselves
            const drawP = clamp(p / 0.38, 0, 1);
            const totalPaths = Math.max(1, paths.length);
            paths.forEach((path, i) => {
                const start = (i / totalPaths) * 0.72;
                const local = clamp((drawP - start) / 0.28, 0, 1);
                path.style.strokeDasharray = '1 1.02';
                path.style.strokeDashoffset = (1 - local).toFixed(3);
            });

            // Phase 2 (0.34..0.64): wireframe wipe left -> right
            const wireP = clamp((p - 0.34) / 0.30, 0, 1);
            if (wire) {
                wire.style.clipPath = `inset(0% ${((1 - wireP) * 100).toFixed(2)}% 0% 0%)`;
            }

            // Phase 3 (0.62..0.92): build wipe left -> right
            const buildP = clamp((p - 0.62) / 0.30, 0, 1);
            if (build) {
                build.style.clipPath = `inset(0% ${((1 - buildP) * 100).toFixed(2)}% 0% 0%)`;
            }

            // Glowing lime vertical scan edge
            if (edge && media) {
                const w = media.clientWidth;
                if (wireP > 0 && wireP < 1) {
                    edge.style.opacity = '1';
                    edge.style.transform = `translate3d(${(wireP * w).toFixed(1)}px, 0, 0)`;
                } else if (buildP > 0 && buildP < 1) {
                    edge.style.opacity = '1';
                    edge.style.transform = `translate3d(${(buildP * w).toFixed(1)}px, 0, 0)`;
                } else {
                    edge.style.opacity = '0';
                }
            }

            const tabIdx = p < 0.38 ? 0 : p < 0.66 ? 1 : 2;
            setTabUI(tabIdx);
        };

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                manualOverride = true;
                const idx = Number(tab.dataset.s2bTab);
                stage.classList.remove('is-scrubbed');
                stage.setAttribute('data-s2b-stage', String(idx));
                if (wire) wire.style.clipPath = '';
                if (build) build.style.clipPath = '';
                if (edge) edge.style.opacity = '0';
                paths.forEach((p) => {
                    p.style.strokeDashoffset = '0';
                });
                setTabUI(idx);
            });
        });

        if (prefersReduced()) {
            applyProgress(1);
            return;
        }

        stage.classList.add('is-scrubbed');
        let ticking = false;
        const update = () => {
            ticking = false;
            if (manualOverride || !media) return;
            const r = media.getBoundingClientRect();
            const vh = window.innerHeight;
            const p = clamp((vh * 0.92 - r.top) / Math.max(1, vh * 0.72), 0, 1);
            applyProgress(p);
        };

        update();
        window.addEventListener(
            'scroll',
            () => {
                if (!ticking) {
                    ticking = true;
                    requestAnimationFrame(update);
                }
            },
            { passive: true }
        );
    }

    /* 9. Desktop horizontal featured-projects train with clip-path wipe & inner parallax */
    function initWorkTrain() {
        const section = document.querySelector('[data-train]');
        if (!section) return;
        const pin = section.querySelector('.train__pin');
        const track = section.querySelector('[data-train-track]');
        const bar = section.querySelector('[data-train-bar]');
        const cards = [...section.querySelectorAll('.wcard')];
        if (!pin || !track) return;

        const mq = window.matchMedia('(min-width: 821px)');
        let distance = 0;

        const layout = () => {
            if (!mq.matches || prefersReduced()) {
                section.style.height = '';
                pin.style.position = '';
                pin.style.top = '';
                pin.style.width = '';
                track.style.transform = '';
                cards.forEach((card) => {
                    const m = card.querySelector('.wcard__media');
                    const img = card.querySelector('.wcard__media img');
                    if (m) m.style.clipPath = '';
                    if (img) img.style.transform = '';
                });
                return;
            }
            distance = Math.max(0, track.scrollWidth - window.innerWidth + 48);
            section.style.height = `${window.innerHeight + distance}px`;
            pin.style.position = 'sticky';
            pin.style.top = '0';
            pin.style.width = '100%';
            update();
        };

        const update = () => {
            if (!mq.matches || prefersReduced() || distance <= 0) return;
            const rect = section.getBoundingClientRect();
            const progress = clamp(-rect.top / distance, 0, 1);
            track.style.transform = `translate3d(${(-progress * distance).toFixed(1)}px, 0, 0)`;
            if (bar) bar.style.transform = `scaleX(${Math.max(0.06, progress).toFixed(3)})`;

            const vw = window.innerWidth;
            cards.forEach((card) => {
                const m = card.querySelector('.wcard__media');
                const img = card.querySelector('.wcard__media img');
                if (!m || !img) return;
                const cr = card.getBoundingClientRect();
                // Left-to-right clip-path wipe reveal as card enters viewport horizontally
                const wipeP = clamp((vw + 120 - cr.left) / (vw * 0.34), 0, 1);
                m.style.clipPath = `inset(0% 0% 0% ${((1 - wipeP) * 100).toFixed(2)}%)`;
                // Horizontal inner image parallax (-9% .. +9%)
                const paraP = clamp((vw - cr.left) / (vw + cr.width), 0, 1);
                const xPct = -9 + paraP * 18;
                img.style.transform = `translate3d(${xPct.toFixed(2)}%, 0, 0)`;
            });
        };

        layout();
        window.addEventListener('resize', layout, { passive: true });
        window.addEventListener('scroll', update, { passive: true });
    }

    /* 10. Process / Timeline progress rail & active step */
    function initProcessRails() {
        document.querySelectorAll('[data-process]').forEach((container) => {
            const bar = container.querySelector('[data-process-bar]');
            const steps = container.querySelectorAll('[data-process-step]');
            if (!bar && !steps.length) return;

            const update = () => {
                const rect = container.getBoundingClientRect();
                const viewMid = window.innerHeight * 0.58;
                if (bar) {
                    const p = clamp((viewMid - rect.top) / Math.max(1, rect.height), 0, 1);
                    bar.style.transform = `scaleY(${Math.max(0.04, p).toFixed(3)})`;
                }
                steps.forEach((step) => {
                    const sr = step.getBoundingClientRect();
                    const active = sr.top < window.innerHeight * 0.64 && sr.bottom > window.innerHeight * 0.22;
                    step.classList.toggle('is-on', active);
                });
            };

            update();
            window.addEventListener('scroll', update, { passive: true });
        });
    }

    /* 10b. Services lime sweep-up active row */
    function initServices() {
        const rows = document.querySelectorAll('[data-srow]');
        if (!rows.length) return;
        rows.forEach((row) => {
            const on = () => row.classList.add('is-on');
            const off = () => row.classList.remove('is-on');
            row.addEventListener('pointerenter', on);
            row.addEventListener('pointerleave', off);
            row.addEventListener('focusin', on);
            row.addEventListener('focusout', off);
        });
    }

    /* 11. Subtle scroll parallax on About portrait & Case Study cover */
    function initSecondaryParallax() {
        if (prefersReduced()) return;
        const aboutImg = document.querySelector('.about__photo img');
        const caseImg = document.querySelector('.case__cover img');
        if (!aboutImg && !caseImg) return;

        const update = () => {
            const vh = window.innerHeight;
            if (aboutImg) {
                const r = aboutImg.parentElement.getBoundingClientRect();
                const p = clamp((vh - r.top) / (vh + r.height), 0, 1);
                aboutImg.style.transform = `translate3d(0, ${(-4 + p * 8).toFixed(2)}%, 0) scale(1.08)`;
            }
            if (caseImg) {
                const r = caseImg.parentElement.getBoundingClientRect();
                const p = clamp((vh - r.top) / (vh + r.height), 0, 1);
                const s = 1.12 - p * 0.1;
                caseImg.style.transform = `translate3d(0, ${(-5 + p * 10).toFixed(2)}%, 0) scale(${s.toFixed(4)})`;
            }
        };

        update();
        window.addEventListener('scroll', update, { passive: true });
    }

    /* 12. Footer giant IMTIAZ. character rise scrubbed on scroll */
    function initFooter() {
        document.querySelector('[data-scroll-top]')?.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: prefersReduced() ? 'auto' : 'smooth' });
        });

        const giant = document.querySelector('.ftr__giant');
        if (!giant || prefersReduced()) return;

        // Split giant wordmark text into individual animated char spans preserving lime highlight
        const chars = [];
        const rawNodes = [...giant.childNodes];
        giant.innerHTML = '';
        rawNodes.forEach((node) => {
            const isLime = node.nodeType === Node.ELEMENT_NODE;
            const text = node.textContent || '';
            [...text].forEach((ch) => {
                const span = document.createElement('span');
                span.className = isLime ? 'sc sc--hl' : 'sc';
                span.textContent = ch;
                giant.appendChild(span);
                chars.push(span);
            });
        });

        let ticking = false;
        const update = () => {
            ticking = false;
            const r = giant.getBoundingClientRect();
            const vh = window.innerHeight;
            const atBottom = window.scrollY + vh >= document.documentElement.scrollHeight - 8;
            const p = atBottom ? 1 : clamp((vh - r.top) / Math.max(1, r.height + 40), 0, 1);
            const n = chars.length;
            chars.forEach((ch, i) => {
                const start = (i / Math.max(1, n)) * 0.5;
                const cp = clamp((p - start) / 0.5, 0, 1);
                ch.style.transform = `translate3d(0, ${((1 - cp) * 100).toFixed(1)}%, 0)`;
            });
        };

        update();
        window.addEventListener(
            'scroll',
            () => {
                if (!ticking) {
                    ticking = true;
                    requestAnimationFrame(update);
                }
            },
            { passive: true }
        );
    }

    /* 13. Subtle card tilt & magnetic buttons */
    function initPointerEffects() {
        if (!hasFinePointer() || prefersReduced()) return;

        document.querySelectorAll('[data-mag]').forEach((btn) => {
            btn.addEventListener('pointermove', (e) => {
                const r = btn.getBoundingClientRect();
                const x = (e.clientX - (r.left + r.width / 2)) * 0.22;
                const y = (e.clientY - (r.top + r.height / 2)) * 0.22;
                btn.style.transform = `translate3d(${x}px, ${y}px, 0)`;
            });
            btn.addEventListener('pointerleave', () => {
                btn.style.transform = '';
            });
        });

        document.querySelectorAll('[data-tilt]').forEach((card) => {
            const max = Number(card.dataset.tilt || 4);
            const target = card.querySelector('.wcard__body, .gcard__media') || card;
            card.addEventListener('pointermove', (e) => {
                const r = card.getBoundingClientRect();
                const ry = ((e.clientX - r.left) / r.width - 0.5) * max * 2;
                const rx = -((e.clientY - r.top) / r.height - 0.5) * max * 2;
                target.style.transform = `perspective(900px) rotateX(${rx}deg) rotateY(${ry}deg)`;
            });
            card.addEventListener('pointerleave', () => {
                target.style.transform = '';
            });
        });
    }

    /* 14. Custom cursor */
    function initCustomCursor() {
        const cur = document.querySelector('.mycur');
        if (!cur || !hasFinePointer() || prefersReduced()) return;
        document.documentElement.classList.add('has-cursor');
        const chip = cur.querySelector('.mycur__chip');
        let activeEl = null;

        window.addEventListener('pointermove', (e) => {
            cur.style.opacity = '1';
            cur.style.transform = `translate3d(${e.clientX}px, ${e.clientY}px, 0)`;
            const hit = e.target?.closest?.('[data-cursor], a, button, input, textarea, select, label') || null;
            if (hit !== activeEl) {
                activeEl = hit;
                if (chip) {
                    chip.textContent = hit?.getAttribute('data-cursor') || (hit?.matches('input, textarea') ? 'Typing' : hit ? 'Click' : 'You');
                }
                cur.classList.toggle('is-link', Boolean(hit));
            }
        });
        document.addEventListener('pointerleave', () => {
            cur.style.opacity = '0';
        });
        window.addEventListener('pointerdown', () => cur.classList.add('is-down'));
        window.addEventListener('pointerup', () => cur.classList.remove('is-down'));
    }

    /* 15. Collaborative stack presence cursors toggle */
    function initPresence() {
        const btn = document.querySelector('[data-crew-toggle]');
        if (!btn) return;
        const label = btn.querySelector('[data-crew-label]');
        const sr = btn.querySelector('[data-crew-sr]');
        const crew = cfg.crew || [];
        const notes = cfg.notes || ['clean architecture'];
        const KEY = 'portfolio:presence';

        let layer = null;
        let active = false;
        let rafId = null;
        let nodes = [];
        let pbox = null;
        let pnote = null;
        let nextActionAt = 0;

        const syncBtn = (on) => {
            btn.classList.toggle('is-on', on);
            btn.setAttribute('aria-pressed', String(on));
            btn.title = on ? 'Hide live cursors' : 'Show live cursors';
            if (label) label.textContent = on ? `${crew.length} live` : 'Cursors off';
            if (sr) sr.textContent = on ? ', live cursors on' : ', live cursors off';
        };

        const build = () => {
            layer = document.createElement('div');
            layer.className = 'presence';
            layer.setAttribute('aria-hidden', 'true');

            pbox = document.createElement('div');
            pbox.className = 'pbox is-hover';
            pbox.innerHTML =
                '<span class="pbox__h pbox__h--tl"></span>' +
                '<span class="pbox__h pbox__h--tr"></span>' +
                '<span class="pbox__h pbox__h--bl"></span>' +
                '<span class="pbox__h pbox__h--br"></span>' +
                '<span class="pbox__dims"></span>';
            layer.appendChild(pbox);

            pnote = document.createElement('div');
            pnote.className = 'pnote';
            pnote.style.opacity = '0';
            pnote.innerHTML = '<b></b><span class="pnote__t"></span><span class="pnote__caret"></span>';
            layer.appendChild(pnote);

            const subset = window.innerWidth < 821 ? crew.slice(0, 3) : crew.slice(0, 5);
            nodes = subset.map((member, i) => {
                const el = document.createElement('div');
                el.className = 'pcur';
                el.style.setProperty('--c', member.color);
                el.innerHTML =
                    `<svg viewBox="0 0 18 20" width="18" height="20"><path d="M1.5 1.5 16 9.4l-6.6 1.5-3.1 6.6z"/></svg>` +
                    `<span class="pcur__chip">${member.name}<span class="pcur__status"></span></span>`;
                layer.appendChild(el);
                return {
                    el,
                    status: el.querySelector('.pcur__status'),
                    name: member.name,
                    color: member.color,
                    phase: i * 1.45,
                    baseX: i % 2 === 0 ? 0.14 + i * 0.03 : 0.8 - i * 0.03,
                    baseY: 0.25 + ((i * 0.14) % 0.55),
                    noteAt: performance.now() + 2000 + i * 1800,
                };
            });
            document.body.appendChild(layer);
            nextActionAt = performance.now() + 1800;
        };

        const runBoxAndNote = (n, x, y, msg) => {
            if (!pbox || !pnote || !active) return;
            const w = 130 + Math.floor(Math.random() * 110);
            const h = 48 + Math.floor(Math.random() * 46);
            const bx = clamp(x, 24, window.innerWidth - w - 24);
            const by = clamp(y, 90, window.innerHeight - h - 40);

            n.el.classList.add('is-press');
            pbox.style.setProperty('--c', n.color);
            pbox.style.transform = `translate3d(${bx}px, ${by}px, 0)`;
            pbox.style.width = `${w}px`;
            pbox.style.height = `${h}px`;
            pbox.querySelector('.pbox__dims').textContent = `${w} × ${h}`;
            pbox.style.opacity = '1';

            pnote.style.setProperty('--c', n.color);
            pnote.classList.remove('is-sent');
            pnote.querySelector('b').textContent = n.name.charAt(0);
            const textEl = pnote.querySelector('.pnote__t');
            textEl.textContent = '';
            const nx = clamp(bx + 8, 24, window.innerWidth - 244);
            const ny = clamp(by + h + 14, 96, window.innerHeight - 70);
            pnote.style.transform = `translate3d(${nx}px, ${ny}px, 0)`;
            pnote.style.opacity = '1';

            let idx = 0;
            const typeTimer = setInterval(() => {
                if (!active || idx >= msg.length) {
                    clearInterval(typeTimer);
                    pnote.classList.add('is-sent');
                    n.el.classList.remove('is-press');
                    return;
                }
                idx++;
                textEl.textContent = msg.slice(0, idx);
            }, 42);

            setTimeout(() => {
                pbox.style.opacity = '0';
                pnote.style.opacity = '0';
            }, 3400);
        };

        const loop = (t) => {
            if (!active) return;
            const s = t / 1000;
            nodes.forEach((n, i) => {
                const x = (n.baseX + Math.sin(s * 0.38 + n.phase) * 0.09) * window.innerWidth;
                const y = (n.baseY + Math.cos(s * 0.31 + n.phase * 1.3) * 0.09) * window.innerHeight;
                n.el.style.transform = `translate3d(${x.toFixed(1)}px, ${y.toFixed(1)}px, 0)`;
                n.el.classList.toggle('is-flip', x > window.innerWidth - 180);
                if (t > n.noteAt) {
                    n.status.textContent = 'reviewing';
                    n.noteAt = t + 4500 + i * 700;
                    setTimeout(() => {
                        if (n.status) n.status.textContent = '';
                    }, 2200);
                }
            });
            if (t > nextActionAt && nodes.length) {
                const pickIdx = Math.floor(s) % nodes.length;
                const pick = nodes[pickIdx];
                const px = (pick.baseX + Math.sin(s * 0.38 + pick.phase) * 0.09) * window.innerWidth;
                const py = (pick.baseY + Math.cos(s * 0.31 + pick.phase * 1.3) * 0.09) * window.innerHeight;
                const msg = notes[(Math.floor(s) + pickIdx) % notes.length];
                runBoxAndNote(pick, px, py, msg);
                nextActionAt = t + 5600;
            }
            rafId = requestAnimationFrame(loop);
        };

        const setState = (on) => {
            active = on;
            syncBtn(on);
            localStorage.setItem(KEY, on ? 'on' : 'off');
            if (on) {
                if (!layer) build();
                layer.hidden = false;
                rafId = requestAnimationFrame(loop);
            } else {
                if (rafId) cancelAnimationFrame(rafId);
                if (layer) layer.hidden = true;
            }
        };

        btn.addEventListener('click', () => setState(!active));
        syncBtn(false);
        if (localStorage.getItem(KEY) === 'on' && !prefersReduced()) {
            setState(true);
        }
    }

    /* 16. Fullscreen mobile menu */
    function initMenu() {
        const menu = document.querySelector('[data-menu]');
        const openBtn = document.querySelector('[data-menu-open]');
        const closeBtn = document.querySelector('[data-menu-close]');
        if (!menu || !openBtn || !closeBtn) return;
        let lastFocus = null;

        const setOpen = (open) => {
            if (open) {
                lastFocus = document.activeElement;
                menu.hidden = false;
                document.documentElement.classList.add('is-locked');
                requestAnimationFrame(() => menu.classList.add('is-open'));
                closeBtn.focus();
            } else {
                menu.classList.remove('is-open');
                document.documentElement.classList.remove('is-locked');
                setTimeout(() => {
                    menu.hidden = true;
                }, prefersReduced() ? 0 : 600);
                lastFocus?.focus?.();
            }
        };

        openBtn.addEventListener('click', () => setOpen(true));
        closeBtn.addEventListener('click', () => setOpen(false));
        menu.querySelectorAll('[data-menu-link]').forEach((link) => {
            link.addEventListener('click', () => setOpen(false));
            link.addEventListener('pointerenter', () => {
                const idx = Number(link.dataset.previewIndex || 0);
                menu.querySelectorAll('[data-menu-preview]').forEach((img) => {
                    img.classList.toggle('is-on', Number(img.dataset.menuPreview) === idx);
                });
            });
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !menu.hidden) setOpen(false);
        });
    }

    /* 17. Smooth curtain page transitions */
    function initCurtain() {
        const curtain = document.querySelector('.curtain');
        const label = curtain?.querySelector('.curtain__label');
        if (!curtain || !label || prefersReduced()) return;

        const KEY = 'portfolio:curtain';
        const incoming = sessionStorage.getItem(KEY);
        if (incoming) {
            sessionStorage.removeItem(KEY);
            label.textContent = incoming;
            curtain.classList.add('is-active');
            requestAnimationFrame(() => {
                setTimeout(() => {
                    curtain.classList.remove('is-active');
                    curtain.classList.add('is-leaving');
                    setTimeout(() => curtain.classList.remove('is-leaving'), 620);
                }, 140);
            });
        }

        const routeLabel = (pathname) => {
            const map = cfg.routeLabels || {};
            const clean = pathname.replace(/\.php$/i, '').replace(/^\/+|\/+$/g, '');
            if (!clean || clean === 'index') return map.home || 'Home';
            if (clean === 'work') return map.work || 'Projects';
            if (clean.startsWith('work/') || clean === 'project') return map.project || 'Case study';
            if (clean === 'about') return map.about || 'About';
            if (clean === 'contact') return map.contact || 'Contact';
            return map.notfound || 'Portfolio';
        };

        document.addEventListener('click', (e) => {
            if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
            const link = e.target?.closest?.('a[href]');
            if (!link || (link.target && link.target !== '_self') || link.hasAttribute('download')) return;
            const rawHref = link.getAttribute('href') || '';
            if (rawHref.startsWith('#') || rawHref.startsWith('mailto:')) return;

            let url;
            try {
                url = new URL(link.href, location.href);
            } catch {
                return;
            }
            if (url.origin !== location.origin) return;
            if (url.pathname === location.pathname && url.search === location.search) return;

            e.preventDefault();
            const text = routeLabel(url.pathname);
            label.textContent = text;
            sessionStorage.setItem(KEY, text);
            curtain.classList.add('is-active');
            setTimeout(() => {
                location.href = url.href;
            }, 460);
        });
    }

    /* 18. Work page category filtering */
    function initWorkFilters() {
        const page = document.querySelector('[data-work-page]');
        if (!page) return;
        const chips = page.querySelectorAll('[data-filter]');
        const cards = [...page.querySelectorAll('.gcard')];
        const live = page.querySelector('[data-filter-live]');

        const apply = (type) => {
            let count = 0;
            chips.forEach((c) => {
                const on = c.dataset.filter === type;
                c.classList.toggle('is-on', on);
                c.setAttribute('aria-pressed', String(on));
            });
            cards.forEach((card) => {
                const show = type === 'all' || card.dataset.kind === type;
                card.hidden = !show;
                if (show) count++;
            });
            if (live) live.textContent = `${count} projects shown`;
            const url = new URL(location.href);
            if (type === 'all') url.searchParams.delete('type');
            else url.searchParams.set('type', type);
            history.replaceState(history.state, '', url.pathname + url.search);
        };

        const initial = new URL(location.href).searchParams.get('type');
        if (initial && [...chips].some((c) => c.dataset.filter === initial)) {
            apply(initial);
        }

        chips.forEach((chip) => {
            chip.addEventListener('click', () => apply(chip.dataset.filter));
        });
    }

    /* 19. Contact page: copy email, FAQ accordion, honest mailto validation */
    function initContact() {
        const page = document.querySelector('[data-contact-page]');
        if (!page) return;

        const copyBtn = page.querySelector('[data-copy-email]');
        if (copyBtn) {
            copyBtn.addEventListener('click', async () => {
                const email = copyBtn.dataset.copyEmail;
                const icoCopy = copyBtn.querySelector('[data-copy-ico-copy]');
                const icoCheck = copyBtn.querySelector('[data-copy-ico-check]');
                const text = copyBtn.querySelector('[data-copy-text]');
                const sr = page.querySelector('[data-copy-sr]');
                try {
                    await navigator.clipboard.writeText(email);
                    if (icoCopy) icoCopy.hidden = true;
                    if (icoCheck) icoCheck.hidden = false;
                    if (text) text.textContent = 'Copied';
                    if (sr) sr.textContent = 'Email address copied';
                    setTimeout(() => {
                        if (icoCopy) icoCopy.hidden = false;
                        if (icoCheck) icoCheck.hidden = true;
                        if (text) text.textContent = 'Copy address';
                        if (sr) sr.textContent = '';
                    }, 1800);
                } catch {
                    location.href = `mailto:${email}`;
                }
            });
        }

        const items = page.querySelectorAll('[data-faq-item]');
        items.forEach((item) => {
            const btn = item.querySelector('[data-faq-btn]');
            btn?.addEventListener('click', () => {
                const opening = !item.classList.contains('is-open');
                items.forEach((other) => {
                    const oBtn = other.querySelector('[data-faq-btn]');
                    const oPanel = other.querySelector('.faq__a');
                    const on = opening && other === item;
                    other.classList.toggle('is-open', on);
                    oBtn?.setAttribute('aria-expanded', String(on));
                    if (oPanel) oPanel.hidden = !on;
                });
            });
        });

        const form = page.querySelector('[data-contact-form]');
        if (!form) return;
        const note = form.querySelector('[data-contact-note]');
        const emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

        const clearErr = (name) => {
            const f = form.querySelector(`[data-field="${name}"]`);
            if (!f) return;
            f.classList.remove('has-error');
            f.querySelector('.field__err')?.remove();
        };

        ['name', 'email', 'message'].forEach((n) => {
            form.querySelector(`[name="${n}"]`)?.addEventListener('input', () => clearErr(n));
        });

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const fd = new FormData(form);
            const name = String(fd.get('name') || '').trim();
            const email = String(fd.get('email') || '').trim();
            const message = String(fd.get('message') || '').trim();

            const errs = {};
            if (name.length < 2) errs.name = 'Please enter your name.';
            if (!email) errs.email = 'Please enter your email address.';
            else if (!emailRe.test(email)) errs.email = 'That email address doesn’t look right.';
            if (message.length < 10) errs.message = 'Please write a short message (10 characters or more).';

            ['name', 'email', 'message'].forEach(clearErr);
            const keys = Object.keys(errs);
            if (keys.length) {
                keys.forEach((k) => {
                    const field = form.querySelector(`[data-field="${k}"]`);
                    if (!field) return;
                    field.classList.add('has-error');
                    const p = document.createElement('p');
                    p.className = 'field__err';
                    p.textContent = errs[k];
                    field.appendChild(p);
                });
                form.querySelector(`[data-field="${keys[0]}"] input, [data-field="${keys[0]}"] textarea`)?.focus();
                return;
            }

            const recipient = cfg.profile?.email || 'ahmedshakib37@gmail.com';
            const subject = encodeURIComponent(`Portfolio inquiry from ${name}`);
            const body = encodeURIComponent(`Name: ${name}\nEmail: ${email}\n\n${message}`);
            if (note) {
                note.innerHTML = '';
                note.append('Opening your email client to send to ');
                const a = document.createElement('a');
                a.href = `mailto:${recipient}`;
                a.className = 'inline-link';
                a.textContent = recipient;
                note.append(a, '.');
            }
            location.href = `mailto:${recipient}?subject=${subject}&body=${body}`;
        });
    }

    function boot() {
        initClock();
        initHeader();
        initReveals();
        initCounters();
        initHeroScroll();
        initMarquees();
        initWordReveal();
        initSketchToBuild();
        initWorkTrain();
        initProcessRails();
        initServices();
        initSecondaryParallax();
        initFooter();
        initPointerEffects();
        initCustomCursor();
        initPresence();
        initMenu();
        initCurtain();
        initWorkFilters();
        initContact();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
