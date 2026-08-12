(function () {
    'use strict';

    document.documentElement.classList.add('js');

    var nav = document.getElementById('siteNav');
    var navCollapse = document.getElementById('navMenu');

    function handleScroll() {
        if (nav) {
            nav.classList.toggle('is-scrolled', window.scrollY > 40);
        }
    }

    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();

    if (navCollapse) {
        navCollapse.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.bootstrap && navCollapse.classList.contains('show')) {
                    bootstrap.Collapse.getOrCreateInstance(navCollapse).hide();
                }
            });
        });
    }

    var revealEls = document.querySelectorAll('.reveal');
    if (revealEls.length) {
        if ('IntersectionObserver' in window) {
            var revealObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('revealed');
                        revealObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
            revealEls.forEach(function (el) {
                revealObserver.observe(el);
            });
        } else {
            revealEls.forEach(function (el) {
                el.classList.add('revealed');
            });
        }
    }

    var counters = document.querySelectorAll('[data-count]');

    function animateCounter(el) {
        var target = parseInt(el.getAttribute('data-count'), 10) || 0;
        var duration = 1600;
        var startTime = null;

        function frame(ts) {
            if (!startTime) {
                startTime = ts;
            }
            var progress = Math.min((ts - startTime) / duration, 1);
            var eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = Math.floor(eased * target).toLocaleString();
            if (progress < 1) {
                requestAnimationFrame(frame);
            }
        }

        requestAnimationFrame(frame);
    }

    if (counters.length) {
        if ('IntersectionObserver' in window) {
            var counterObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        animateCounter(entry.target);
                        counterObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });
            counters.forEach(function (el) {
                counterObserver.observe(el);
            });
        } else {
            counters.forEach(animateCounter);
        }
    }

    document.querySelectorAll('[data-year]').forEach(function (el) {
        el.textContent = new Date().getFullYear();
    });

    document.querySelectorAll('.alert[data-autohide]').forEach(function (alertEl) {
        setTimeout(function () {
            alertEl.classList.remove('show');
            setTimeout(function () {
                alertEl.remove();
            }, 250);
        }, 5000);
    });

    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            var id = anchor.getAttribute('href');
            if (!id || id.length < 2) {
                return;
            }
            var target = document.querySelector(id);
            if (!target) {
                return;
            }
            e.preventDefault();
            var top = target.getBoundingClientRect().top + window.scrollY - 90;
            window.scrollTo({ top: top, behavior: 'smooth' });
        });
    });

    var filterBars = document.querySelectorAll('[data-filter-bar]');
    filterBars.forEach(function (bar) {
        var buttons = bar.querySelectorAll('[data-filter]');
        var scopeSelector = bar.getAttribute('data-filter-scope');
        var scope = scopeSelector ? document.querySelector(scopeSelector) : bar.parentElement;
        if (!scope) {
            return;
        }
        var items = scope.querySelectorAll('[data-filter-item]');

        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                buttons.forEach(function (b) {
                    b.classList.remove('active');
                });
                btn.classList.add('active');
                var value = btn.getAttribute('data-filter');
                items.forEach(function (item) {
                    var show = value === 'all' || item.getAttribute('data-filter-item') === value;
                    item.style.display = show ? '' : 'none';
                });
            });
        });
    });

    var lightboxTriggers = document.querySelectorAll('[data-lightbox]');

    if (lightboxTriggers.length) {
        var lightbox = document.createElement('div');
        lightbox.className = 'bh-lightbox';
        lightbox.setAttribute('role', 'dialog');
        lightbox.setAttribute('aria-modal', 'true');
        lightbox.setAttribute('aria-label', 'Image viewer');
        lightbox.innerHTML =
            '<button type="button" class="bh-lightbox-close" aria-label="Close image viewer"><i class="bi bi-x-lg"></i></button>' +
            '<button type="button" class="bh-lightbox-prev" aria-label="Previous image"><i class="bi bi-chevron-left"></i></button>' +
            '<img class="bh-lightbox-img" alt="">' +
            '<button type="button" class="bh-lightbox-next" aria-label="Next image"><i class="bi bi-chevron-right"></i></button>' +
            '<div class="bh-lightbox-caption"></div>';
        document.body.appendChild(lightbox);

        var lbImg = lightbox.querySelector('.bh-lightbox-img');
        var lbCaption = lightbox.querySelector('.bh-lightbox-caption');
        var lbItems = [];
        var lbIndex = 0;

        function visibleItems() {
            return Array.prototype.filter.call(lightboxTriggers, function (el) {
                return el.offsetParent !== null;
            });
        }

        function showAt(index) {
            lbItems = visibleItems();
            if (!lbItems.length) {
                return;
            }
            lbIndex = (index + lbItems.length) % lbItems.length;
            var current = lbItems[lbIndex];
            var fallbackImg = current.querySelector('img');
            lbImg.src = current.getAttribute('data-full') || (fallbackImg ? fallbackImg.src : '');
            lbImg.alt = current.getAttribute('data-caption') || '';
            lbCaption.textContent = current.getAttribute('data-caption') || '';
        }

        function openAt(index) {
            showAt(index);
            lightbox.classList.add('is-open');
            document.body.style.overflow = 'hidden';
            lightbox.querySelector('.bh-lightbox-close').focus();
        }

        function closeLightbox() {
            lightbox.classList.remove('is-open');
            document.body.style.overflow = '';
        }

        lightboxTriggers.forEach(function (trigger) {
            trigger.addEventListener('click', function () {
                openAt(visibleItems().indexOf(trigger));
            });
        });

        lightbox.querySelector('.bh-lightbox-close').addEventListener('click', closeLightbox);
        lightbox.querySelector('.bh-lightbox-prev').addEventListener('click', function () {
            showAt(lbIndex - 1);
        });
        lightbox.querySelector('.bh-lightbox-next').addEventListener('click', function () {
            showAt(lbIndex + 1);
        });
        lightbox.addEventListener('click', function (e) {
            if (e.target === lightbox) {
                closeLightbox();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (!lightbox.classList.contains('is-open')) {
                return;
            }
            if (e.key === 'Escape') {
                closeLightbox();
            }
            if (e.key === 'ArrowLeft') {
                showAt(lbIndex - 1);
            }
            if (e.key === 'ArrowRight') {
                showAt(lbIndex + 1);
            }
        });
    }

    document.querySelectorAll('form.form-luxe').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            var valid = true;
            form.querySelectorAll('[required]').forEach(function (field) {
                var bad = false;
                if (!field.value.trim()) {
                    bad = true;
                }
                if (field.type === 'email' && field.value && field.validity && !field.validity.valid) {
                    bad = true;
                }
                field.classList.toggle('is-invalid', bad);
                if (bad) {
                    valid = false;
                }
            });
            if (!valid) {
                e.preventDefault();
                var firstInvalid = form.querySelector('.is-invalid');
                if (firstInvalid) {
                    firstInvalid.focus();
                }
            }
        });

        form.querySelectorAll('.form-control, .form-select').forEach(function (field) {
            field.addEventListener('input', function () {
                field.classList.remove('is-invalid');
            });
        });
    });
})();