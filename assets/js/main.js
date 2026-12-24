(() => {
    'use strict';

    const cfg = window.__PORTFOLIO__ || {};
    const prefersReduced = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const hasFinePointer = () => window.matchMedia('(hover: hover) and (pointer: fine)').matches;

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
        const targets = document.querySelectorAll('[data-reveal]');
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
            { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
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
            { threshold: 0.4 }
        );
        els.forEach((el) => io.observe(el));
    }

    /* 5. Hero subtle scroll parallax */
    function initHeroParallax() {
        const hero = document.querySelector('[data-hero]');
        if (!hero || prefersReduced()) return;
        const portrait = hero.querySelector('.hero__portrait');
        const backChars = hero.querySelectorAll('.hero__giant--back .hero__ch');
        const frontChars = hero.querySelectorAll('.hero__giant--front .hero__ch');
        let ticking = false;

        const update = () => {
            ticking = false;
            const rect = hero.getBoundingClientRect();
            const progress = Math.min(1, Math.max(0, -rect.top / Math.max(1, rect.height)));
            if (portrait) {
                portrait.style.transform = `translate3d(0, ${progress * -48}px, 0) scale(${1 + progress * 0.05})`;
            }
            const mid = (backChars.length - 1) / 2;
            backChars.forEach((ch, i) => {
                const shift = (i - mid) * progress * 34;
                const tx = `translate3d(${shift}px, 0, 0)`;
                ch.style.transform = tx;
                ch.style.opacity = String(1 - progress * 0.72);
                if (frontChars[i]) {
                    frontChars[i].style.transform = tx;
                    frontChars[i].style.opacity = String(1 - progress * 0.72);
                }
            });
        };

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

    /* 6. Interactive Sketch / Wireframe / Build switcher */
    function initSketchToBuild() {
        const frame = document.querySelector('[data-s2b]');
        if (!frame) return;
        const stage = frame.querySelector('[data-s2b-stage]');
        const tabs = frame.querySelectorAll('[data-s2b-tab]');
        if (!stage || !tabs.length) return;

        const setStage = (idx) => {
            stage.setAttribute('data-s2b-stage', String(idx));
            tabs.forEach((t) => {
                const on = Number(t.dataset.s2bTab) === idx;
                t.classList.toggle('is-on', on);
                t.setAttribute('aria-pressed', String(on));
            });
        };

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => setStage(Number(tab.dataset.s2bTab)));
        });

        if (!prefersReduced() && 'IntersectionObserver' in window) {
            setStage(0);
            let played = false;
            const io = new IntersectionObserver(
                (entries) => {
                    if (played || !entries.some((e) => e.isIntersecting)) return;
                    played = true;
                    io.disconnect();
                    setTimeout(() => setStage(1), 650);
                    setTimeout(() => setStage(2), 1450);
                },
                { threshold: 0.35 }
            );
            io.observe(frame);
        }
    }

    /* 7. Desktop horizontal featured-projects train */
    function initWorkTrain() {
        const section = document.querySelector('[data-train]');
        if (!section) return;
        const pin = section.querySelector('.train__pin');
        const track = section.querySelector('[data-train-track]');
        const bar = section.querySelector('[data-train-bar]');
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
            const progress = Math.min(1, Math.max(0, -rect.top / distance));
            track.style.transform = `translate3d(${-progress * distance}px, 0, 0)`;
            if (bar) bar.style.transform = `scaleX(${Math.max(0.08, progress)})`;
        };

        layout();
        window.addEventListener('resize', layout, { passive: true });
        window.addEventListener('scroll', update, { passive: true });
    }

    /* 8. Process / Timeline progress rail & active step */
    function initProcessRails() {
        document.querySelectorAll('[data-process]').forEach((container) => {
            const bar = container.querySelector('[data-process-bar]');
            const steps = container.querySelectorAll('[data-process-step]');
            if (!bar && !steps.length) return;

            const update = () => {
                const rect = container.getBoundingClientRect();
                const viewMid = window.innerHeight * 0.55;
                if (bar) {
                    const p = Math.min(1, Math.max(0, (viewMid - rect.top) / Math.max(1, rect.height)));
                    bar.style.transform = `scaleY(${Math.max(0.05, p)})`;
                }
                steps.forEach((step) => {
                    const sr = step.getBoundingClientRect();
                    const active = sr.top < window.innerHeight * 0.65 && sr.bottom > window.innerHeight * 0.18;
                    step.classList.toggle('is-on', active);
                });
            };

            update();
            window.addEventListener('scroll', update, { passive: true });
        });
    }

    /* 9. Subtle card tilt & magnetic buttons */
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

    /* 10. Custom cursor */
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

    /* 11. Collaborative stack presence cursors toggle */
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
            const subset = window.innerWidth < 821 ? crew.slice(0, 3) : crew.slice(0, 5);
            nodes = subset.map((member, i) => {
                const el = document.createElement('div');
                el.className = 'pcur';
                el.style.setProperty('--c', member.color);
                el.innerHTML = `<svg viewBox="0 0 18 20" width="18" height="20"><path d="M1.5 1.5 16 9.4l-6.6 1.5-3.1 6.6z"/></svg><span class="pcur__chip">${member.name}</span>`;
                layer.appendChild(el);
                return {
                    el,
                    chip: el.querySelector('.pcur__chip'),
                    name: member.name,
                    phase: i * 1.45,
                    baseX: i % 2 === 0 ? 0.14 + i * 0.03 : 0.8 - i * 0.03,
                    baseY: 0.25 + (i * 0.14) % 0.55,
                    noteAt: performance.now() + 2000 + i * 1800,
                };
            });
            document.body.appendChild(layer);
        };

        const loop = (t) => {
            if (!active) return;
            const s = t / 1000;
            nodes.forEach((n, i) => {
                const x = (n.baseX + Math.sin(s * 0.38 + n.phase) * 0.09) * window.innerWidth;
                const y = (n.baseY + Math.cos(s * 0.31 + n.phase * 1.3) * 0.09) * window.innerHeight;
                n.el.style.transform = `translate3d(${x.toFixed(1)}px, ${y.toFixed(1)}px, 0)`;
                if (t > n.noteAt) {
                    const msg = notes[(Math.floor(s) + i) % notes.length];
                    n.chip.textContent = `${n.name} · ${msg}`;
                    n.noteAt = t + 4500 + (i * 700);
                    setTimeout(() => {
                        if (n.chip) n.chip.textContent = n.name;
                    }, 2200);
                }
            });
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

    /* 12. Fullscreen mobile menu */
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

    /* 13. Smooth curtain page transitions */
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

    /* 14. Work page category filtering */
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

    /* 15. Contact page: copy email, FAQ accordion, honest mailto validation */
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
            const panel = item.querySelector('.faq__a');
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

            const recipient = cfg.profile?.email || 'sakibimtiaz07@gmail.com';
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

    /* 16. Back to top */
    function initFooter() {
        document.querySelector('[data-scroll-top]')?.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: prefersReduced() ? 'auto' : 'smooth' });
        });
    }

    function boot() {
        initClock();
        initHeader();
        initReveals();
        initCounters();
        initHeroParallax();
        initSketchToBuild();
        initWorkTrain();
        initProcessRails();
        initPointerEffects();
        initCustomCursor();
        initPresence();
        initMenu();
        initCurtain();
        initWorkFilters();
        initContact();
        initFooter();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
