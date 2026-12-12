import Swal from 'sweetalert2';

export function initUi(prefersReducedMotion = false) {
    initNavbarScroll();
    initBackToTop();
    initCounters(prefersReducedMotion);
    initGalleryFilter();
    initClientSearchFilter();
    initSubmitLoading();
    initImagePreview();
    initPasswordToggle();
    initFlashToast();
}

function initNavbarScroll() {
    const navbar = document.querySelector('.navbar-public');
    if (!navbar) return;

    const onScroll = () => {
        if (window.scrollY > 32) {
            navbar.classList.add('navbar-scrolled');
        } else {
            navbar.classList.remove('navbar-scrolled');
        }
    };

    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
}

function initBackToTop() {
    const btn = document.getElementById('btn-back-to-top');
    if (!btn) return;

    window.addEventListener('scroll', () => {
        btn.style.display = window.scrollY > 300 ? 'inline-flex' : 'none';
    }, { passive: true });

    btn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

function initCounters(prefersReducedMotion) {
    const counters = document.querySelectorAll('[data-counter]');
    if (!counters.length) return;

    const animate = (el) => {
        const target = parseInt(el.dataset.counter || '0', 10);
        if (prefersReducedMotion || target <= 0) {
            el.textContent = target.toLocaleString('id-ID');
            return;
        }
        const duration = 800;
        const start = performance.now();
        const step = (now) => {
            const progress = Math.min((now - start) / duration, 1);
            const current = Math.floor(progress * target);
            el.textContent = current.toLocaleString('id-ID');
            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                el.textContent = target.toLocaleString('id-ID');
            }
        };
        requestAnimationFrame(step);
    };

    if (!('IntersectionObserver' in window)) {
        counters.forEach(animate);
        return;
    }

    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                animate(entry.target);
                obs.unobserve(entry.target);
            }
        });
    }, { threshold: 0.25 });

    counters.forEach((el) => observer.observe(el));
}

function initGalleryFilter() {
    const buttons = document.querySelectorAll('[data-gallery-filter]');
    const items = document.querySelectorAll('[data-gallery-item]');
    if (!buttons.length || !items.length) return;

    buttons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const kategori = btn.dataset.galleryFilter;
            buttons.forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');

            items.forEach((item) => {
                const match = kategori === 'semua' || item.dataset.kategori === kategori;
                item.classList.toggle('d-none', !match);
            });
        });
    });
}

function initClientSearchFilter() {
    const input = document.querySelector('[data-client-filter]');
    if (!input) return;

    const targetSelector = input.dataset.clientFilter;
    const cards = document.querySelectorAll(targetSelector);
    if (!cards.length) return;

    input.addEventListener('input', () => {
        const query = input.value.trim().toLowerCase();
        cards.forEach((card) => {
            const text = (card.dataset.searchText || card.textContent || '').toLowerCase();
            card.classList.toggle('d-none', query !== '' && !text.includes(query));
        });
    });
}

function initSubmitLoading() {
    document.querySelectorAll('form[data-disable-on-submit]').forEach((form) => {
        form.addEventListener('submit', () => {
            const btn = form.querySelector('button[type="submit"]');
            if (btn && !btn.disabled) {
                btn.disabled = true;
                btn.dataset.originalHtml = btn.innerHTML;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Memproses...';
            }
        });
    });
}

function initImagePreview() {
    document.querySelectorAll('input[type="file"][data-preview-target]').forEach((input) => {
        input.addEventListener('change', () => {
            const img = document.querySelector(input.dataset.previewTarget);
            if (!img || !input.files || !input.files[0]) return;
            const file = input.files[0];
            if (!file.type.startsWith('image/')) return;

            const reader = new FileReader();
            reader.onload = (e) => {
                img.src = e.target?.result || img.src;
                img.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        });
    });
}

function initPasswordToggle() {
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.querySelector(btn.dataset.togglePassword);
            if (!input) return;
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            const icon = btn.querySelector('i');
            if (icon) {
                icon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
            }
        });
    });
}

function initFlashToast() {
    const flashEl = document.querySelector('[data-flash-toast]');
    if (!flashEl) return;

    const type = flashEl.dataset.flashType || 'success';
    const message = flashEl.dataset.flashToast || '';
    if (!message) return;

    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: type,
        title: message,
        showConfirmButton: false,
        timer: 3500,
        timerProgressBar: true,
    });
}
