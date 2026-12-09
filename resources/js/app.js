const header = document.querySelector('[data-site-header]');
const menuToggle = document.querySelector('[data-menu-toggle]');
const navLinks = Array.from(document.querySelectorAll('[data-nav-link]'));
const scrollProgress = document.querySelector('[data-scroll-progress]');
const sections = Array.from(document.querySelectorAll('.section-observe[id]'));
const heroVisual = document.querySelector('.ek-hero-right');
const ambientLayers = Array.from(document.querySelectorAll('.glow-orb, .grid-overlay'));
const images = Array.from(document.querySelectorAll('img'));

document.documentElement.classList.add('js');

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const prepareImage = (image) => {
    const finishLoading = () => {
        image.classList.remove('is-loading');
        image.classList.add('is-loaded');
    };

    const handleError = () => {
        image.classList.remove('is-loading');
        image.classList.add('has-load-error');
    };

    if (image.complete) {
        if (image.naturalWidth > 0) {
            finishLoading();
        } else {
            handleError();
        }
        return;
    }

    image.classList.add('is-loading');
    image.addEventListener('load', finishLoading, { once: true });
    image.addEventListener('error', handleError, { once: true });
};

images.forEach(prepareImage);

// Stagger reveal animations per section
sections.forEach((section) => {
    const items = Array.from(section.querySelectorAll('.reveal-up'));
    items.forEach((el, index) => {
        el.style.setProperty('--stagger', String(Math.min(index, 10)));
    });
});

// Animated Number Counter (Count-Up Effect on Scroll)
const animateCounters = (container) => {
    const counters = Array.from(container.querySelectorAll('[data-counter]'));
    counters.forEach((counterEl) => {
        if (counterEl.dataset.counted === 'true') {
            return;
        }
        counterEl.dataset.counted = 'true';

        const target = parseInt(counterEl.getAttribute('data-counter') || '0', 10);
        const suffix = counterEl.getAttribute('data-suffix') || '';

        if (prefersReducedMotion || target <= 0) {
            counterEl.textContent = `${target.toLocaleString('id-ID')}${suffix}`;
            return;
        }

        const duration = 1350;
        const startTime = performance.now();

        const step = (now) => {
            const elapsed = now - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = Math.round(eased * target);

            counterEl.textContent = `${current.toLocaleString('id-ID')}${suffix}`;

            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                counterEl.textContent = `${target.toLocaleString('id-ID')}${suffix}`;
            }
        };

        requestAnimationFrame(step);
    });
};

if (sections.length > 0 && !prefersReducedMotion) {
    const revealObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    animateCounters(entry.target);
                }
            });
        },
        { threshold: 0.12, rootMargin: '-25px 0px -25px 0px' },
    );

    sections.forEach((section) => revealObserver.observe(section));
} else {
    sections.forEach((section) => {
        section.classList.add('is-visible');
        animateCounters(section);
    });
}

// Typewriter Effect in Hero (ekizr.com style)
const typingElement = document.querySelector('[data-typing-words]');
if (typingElement && !prefersReducedMotion) {
    let words = [];
    try {
        words = JSON.parse(typingElement.getAttribute('data-typing-words') || '[]');
    } catch {
        words = ['Web & Dashboard Specialist'];
    }

    if (words.length > 1) {
        let wordIndex = 0;
        let charIndex = words[0].length;
        let isDeleting = true;

        const tick = () => {
            const currentWord = words[wordIndex];

            if (isDeleting) {
                charIndex--;
                typingElement.textContent = currentWord.substring(0, charIndex);
            } else {
                charIndex++;
                typingElement.textContent = currentWord.substring(0, charIndex);
            }

            let delay = isDeleting ? 38 : 75;

            if (!isDeleting && charIndex === currentWord.length) {
                delay = 2200;
                isDeleting = true;
            } else if (isDeleting && charIndex === 0) {
                isDeleting = false;
                wordIndex = (wordIndex + 1) % words.length;
                delay = 320;
            }

            window.setTimeout(tick, delay);
        };

        window.setTimeout(tick, 2200);
    }
}

// Navbar & Scroll Progress
const setMenuState = (isOpen) => {
    if (!header || !menuToggle) {
        return;
    }

    header.classList.toggle('is-open', isOpen);
    menuToggle.classList.toggle('is-open', isOpen);
    menuToggle.setAttribute('aria-expanded', String(isOpen));
};

const updateScrollState = () => {
    const scrollTop = window.scrollY || document.documentElement.scrollTop;
    const totalHeight = document.documentElement.scrollHeight - window.innerHeight;
    const progress = totalHeight > 0 ? Math.min(scrollTop / totalHeight, 1) : 0;

    if (scrollProgress) {
        scrollProgress.style.transform = `scaleX(${progress})`;
    }

    if (header) {
        header.classList.toggle('is-scrolled', scrollTop > 16);
    }

    if (sections.length > 0 && navLinks.length > 0) {
        const activationPoint = header ? header.getBoundingClientRect().height + 24 : 96;
        const atPageEnd = scrollTop + window.innerHeight >= document.documentElement.scrollHeight - 2;
        let activeSection = sections[0];

        for (const section of sections) {
            if (section.getBoundingClientRect().top > activationPoint) {
                break;
            }

            activeSection = section;
        }

        if (atPageEnd) {
            activeSection = sections[sections.length - 1];
        }

        navLinks.forEach((link) => {
            link.classList.toggle('is-active', link.getAttribute('href') === `#${activeSection.id}`);
        });
    }

    if (!prefersReducedMotion) {
        const parallaxProgress = Math.min(scrollTop / Math.max(window.innerHeight, 1), 1);
        const ambientOffset = `${Math.max(scrollTop, 0) * -0.025}px`;

        ambientLayers.forEach((layer) => {
            layer.style.setProperty('--parallax-offset', ambientOffset);
        });

        if (heroVisual) {
            heroVisual.style.setProperty('--parallax-offset', `${parallaxProgress * -44}px`);
        }
    }
};

if (menuToggle) {
    menuToggle.addEventListener('click', () => {
        const isOpen = !header?.classList.contains('is-open');
        setMenuState(isOpen);
    });
}

navLinks.forEach((link) => {
    link.addEventListener('click', () => setMenuState(false));
});

document.addEventListener('click', (event) => {
    if (!header || !header.classList.contains('is-open')) {
        return;
    }

    if (header.contains(event.target)) {
        return;
    }

    setMenuState(false);
});

window.addEventListener('scroll', updateScrollState, { passive: true });
window.addEventListener('resize', updateScrollState, { passive: true });
updateScrollState();

// Portfolio Showcase 3 Giant Glass Tabs (Projects | Certificates | Tech Stack)
const showcaseTabs = Array.from(document.querySelectorAll('[data-showcase-tab]'));
const showcasePanels = Array.from(document.querySelectorAll('[data-showcase-panel]'));

const activateShowcaseTab = (tabName) => {
    showcaseTabs.forEach((tab) => {
        const isActive = tab.getAttribute('data-showcase-tab') === tabName;
        tab.classList.toggle('is-active', isActive);
        tab.setAttribute('aria-selected', String(isActive));
    });

    showcasePanels.forEach((panel) => {
        const isMatch = panel.getAttribute('data-showcase-panel') === tabName;
        panel.classList.toggle('is-active', isMatch);
        panel.hidden = !isMatch;
    });
};

showcaseTabs.forEach((tab) => {
    tab.addEventListener('click', () => {
        const target = tab.getAttribute('data-showcase-tab');
        if (target) {
            activateShowcaseTab(target);
        }
    });
});

// Clicking About Stat Cards jumps to Showcase and opens corresponding tab
const jumpTabLinks = Array.from(document.querySelectorAll('[data-jump-tab]'));
jumpTabLinks.forEach((link) => {
    link.addEventListener('click', () => {
        const targetTab = link.getAttribute('data-jump-tab');
        if (targetTab) {
            activateShowcaseTab(targetTab);
        }
    });
});

// Experience & Organization Tab Switcher
const expTabs = Array.from(document.querySelectorAll('[data-exp-tab]'));
const expPanels = Array.from(document.querySelectorAll('[data-exp-panel]'));

expTabs.forEach((tab) => {
    tab.addEventListener('click', () => {
        const target = tab.getAttribute('data-exp-tab');

        expTabs.forEach((btn) => {
            const isActive = btn === tab;
            btn.classList.toggle('is-active', isActive);
            btn.setAttribute('aria-selected', String(isActive));
        });

        expPanels.forEach((panel) => {
            const isMatch = panel.getAttribute('data-exp-panel') === target;
            panel.classList.toggle('is-active', isMatch);
            panel.hidden = !isMatch;
        });
    });
});

// Interactive Contact Form -> Direct WhatsApp or Email Message
const contactForm = document.querySelector('[data-contact-form]');
if (contactForm) {
    contactForm.addEventListener('submit', (event) => {
        event.preventDefault();
        const submitter = event.submitter;
        const channel = submitter?.getAttribute('value') || 'whatsapp';

        const formData = new FormData(contactForm);
        const name = String(formData.get('name') || '').trim();
        const subject = String(formData.get('subject') || '').trim();
        const message = String(formData.get('message') || '').trim();

        if (channel === 'email') {
            const mailSubject = encodeURIComponent(`${subject} — ${name}`);
            const mailBody = encodeURIComponent(`Halo Silva,\n\nSaya ${name}.\n\n${message}`);
            window.location.href = `mailto:Silvaptr9@gmail.com?subject=${mailSubject}&body=${mailBody}`;
            return;
        }

        const formattedText = `Halo Silva,\n\nSaya *${name}* (${subject}).\n\n${message}`;
        const waLink = `https://wa.me/6287825729377?text=${encodeURIComponent(formattedText)}`;
        window.open(waLink, '_blank', 'noopener');
    });
}

// Case Study Detail Modals
const modalTriggers = Array.from(document.querySelectorAll('[data-modal-open]'));
const modals = Array.from(document.querySelectorAll('[data-case-modal]'));

const closeAllModals = () => {
    modals.forEach((modal) => {
        modal.hidden = true;
    });
    document.body.style.overflow = '';
};

modalTriggers.forEach((trigger) => {
    trigger.addEventListener('click', () => {
        const targetId = trigger.getAttribute('data-modal-open');
        const targetModal = targetId ? document.getElementById(targetId) : null;

        if (!targetModal) {
            return;
        }

        modals.forEach((modal) => {
            modal.hidden = modal !== targetModal;
        });

        document.body.style.overflow = 'hidden';
    });
});

modals.forEach((modal) => {
    modal.addEventListener('click', (event) => {
        if (event.target === modal || event.target.closest('[data-modal-close]')) {
            closeAllModals();
        }
    });
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        setMenuState(false);
        closeAllModals();
    }
});


// Welcome Intro Splash Screen (ekizr.com signature intro)
const splash = document.querySelector('[data-splash]');
if (splash) {
    const alreadyShown = window.sessionStorage.getItem('silva_splash_shown') === 'true';

    if (alreadyShown || prefersReducedMotion) {
        splash.classList.add('is-hidden');
    } else {
        window.sessionStorage.setItem('silva_splash_shown', 'true');
        window.setTimeout(() => {
            splash.classList.add('is-hidden');
        }, 1900);

        splash.addEventListener('click', () => {
            splash.classList.add('is-hidden');
        });
    }
}

// Interactive Cursor Spotlight Effect on Glass Cards
const spotlightCards = Array.from(
    document.querySelectorAll('.ek-project-card, .ek-cert-card, .ek-stat-card, .ek-exp-card, .ek-stack-card, .ek-workflow-step'),
);

spotlightCards.forEach((card) => {
    card.addEventListener('mousemove', (event) => {
        const rect = card.getBoundingClientRect();
        const x = event.clientX - rect.left;
        const y = event.clientY - rect.top;
        card.style.setProperty('--mouse-x', `${x}px`);
        card.style.setProperty('--mouse-y', `${y}px`);
    });
});

// In-Page Document & Certificate Lightbox Preview Modal
const docPreviewTriggers = Array.from(document.querySelectorAll('[data-doc-preview]'));
const docModal = document.querySelector('[data-doc-modal]');
const docModalTitle = document.querySelector('[data-doc-modal-title]');
const docModalBody = document.querySelector('[data-doc-modal-body]');
const docModalDownload = document.querySelector('[data-doc-modal-download]');

const closeDocModal = () => {
    if (!docModal) {
        return;
    }
    docModal.hidden = true;
    if (docModalBody) {
        docModalBody.innerHTML = '';
    }
    document.body.style.overflow = '';
};

docPreviewTriggers.forEach((trigger) => {
    trigger.addEventListener('click', () => {
        if (!docModal || !docModalBody) {
            return;
        }

        const previewUrl = trigger.getAttribute('data-doc-preview') || '';
        const pdfUrl = trigger.getAttribute('data-doc-pdf') || previewUrl;
        const title = trigger.getAttribute('data-doc-title') || 'Preview Dokumen';
        const docType = trigger.getAttribute('data-doc-type') || 'image';

        if (docModalTitle) {
            docModalTitle.textContent = title;
        }

        if (docModalDownload) {
            docModalDownload.setAttribute('href', pdfUrl);
        }

        docModalBody.innerHTML = '';

        if (docType === 'pdf') {
            const iframe = document.createElement('iframe');
            iframe.src = previewUrl;
            iframe.title = title;
            docModalBody.appendChild(iframe);
        } else {
            const img = document.createElement('img');
            img.src = previewUrl;
            img.alt = title;
            prepareImage(img);
            docModalBody.appendChild(img);
        }

        docModal.hidden = false;
        document.body.style.overflow = 'hidden';
    });
});

if (docModal) {
    docModal.addEventListener('click', (event) => {
        if (event.target === docModal || event.target.closest('[data-doc-modal-close]')) {
            closeDocModal();
        }
    });
}

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closeDocModal();
    }
});
