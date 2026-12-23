(function ($) {
    'use strict';

    const cfg = window.auraConfig || {};

    function showToast(msg, isError) {
        const el = document.getElementById('aura-toast');
        if (!el) return;
        el.textContent = msg;
        el.className = 'aura-toast ' + (isError ? 'is-error' : 'is-success');
        el.hidden = false;
        clearTimeout(el._timer);
        el._timer = setTimeout(() => {
            el.hidden = true;
        }, 3200);
    }

    // Subtle 3D tilt-depth motion on Hero Showcase video stage
    const stage3d = document.getElementById('dd-hero-3d-stage');
    if (stage3d) {
        stage3d.addEventListener('mousemove', e => {
            const r = stage3d.getBoundingClientRect();
            const nx = ((e.clientX - r.left) / r.width - 0.5) * 8;
            const ny = ((e.clientY - r.top) / r.height - 0.5) * -6;
            const frame = stage3d.querySelector('.dd-hero-3d-frame');
            if (frame) frame.style.transform = `rotateY(${nx.toFixed(2)}deg) rotateX(${ny.toFixed(2)}deg) scale(1.015)`;
        });
        stage3d.addEventListener('mouseleave', () => {
            const frame = stage3d.querySelector('.dd-hero-3d-frame');
            if (frame) frame.style.transform = '';
        });
    }

    // Mobile Navigation Drawer
    const drawer = document.getElementById('aura-mobile-drawer');
    const openBtn = document.getElementById('aura-mobile-open');
    const closeBtn = document.getElementById('aura-mobile-close');
    const backdrop = document.getElementById('aura-mobile-backdrop');

    function setDrawer(open) {
        if (!drawer) return;
        drawer.classList.toggle('is-open', open);
        drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
        if (openBtn) openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    }
    if (openBtn) openBtn.addEventListener('click', () => setDrawer(true));
    if (closeBtn) closeBtn.addEventListener('click', () => setDrawer(false));
    if (backdrop) backdrop.addEventListener('click', () => setDrawer(false));

    // Header Search Drawer Toggle
    const searchToggle = document.getElementById('dd-search-toggle');
    const searchDrawer = document.getElementById('dd-search-drawer');
    if (searchToggle && searchDrawer) {
        searchToggle.addEventListener('click', () => {
            searchDrawer.hidden = !searchDrawer.hidden;
            if (!searchDrawer.hidden) {
                const inp = searchDrawer.querySelector('input[type="search"]');
                if (inp) inp.focus();
            }
        });
    }

    // PDP Tabs: Description | Additional Information | Reviews
    $(document).on('click', '.dd-tab-btn, .dd-rating-trigger', function () {
        const tab = $(this).data('tab');
        if (!tab) return;
        $('.dd-tab-btn').removeClass('is-active').attr('aria-selected', 'false');
        $(`.dd-tab-btn[data-tab="${tab}"]`).addClass('is-active').attr('aria-selected', 'true');
        $('.dd-tab-pane').removeClass('is-active');
        $(`#dd-tab-${tab}`).addClass('is-active');
        if ($(this).hasClass('dd-rating-trigger')) {
            const target = document.getElementById('dd-tab-reviews');
            if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });

    // Contact / FAQ / Journal Tabs
    $(document).on('click', '.dd-cj-tab', function () {
        const tab = $(this).data('cj');
        if (!tab) return;
        $('.dd-cj-tab').removeClass('is-active');
        $(this).addClass('is-active');
        $('.dd-cj-pane').removeClass('is-active');
        $(`#dd-cj-${tab}`).addClass('is-active');
    });

    // Sync Gift Note input into WooCommerce Add-to-Cart form on PDP submit
    $(document).on('submit', 'form.cart', function () {
        const proxy = document.getElementById('dd-pdp-gift-note');
        if (proxy && proxy.value.trim() !== '') {
            let hidden = this.querySelector('input[name="dd_gift_note"]');
            if (!hidden) {
                hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'dd_gift_note';
                this.appendChild(hidden);
            }
            hidden.value = proxy.value.trim();
        }
    });

    // Clean Quantity Stepper (- 1 +) for both PDP and Shopping Cart
    function enhanceQuantitySteppers() {
        document.querySelectorAll('.dd-pdp-form-box .quantity, .woocommerce-cart-form .quantity').forEach(wrap => {
            if (wrap.dataset.ddStepped) return;
            const input = wrap.querySelector('input.qty');
            if (!input || input.type === 'hidden') return;
            wrap.dataset.ddStepped = '1';
            wrap.classList.add('dd-qty-box');

            const minus = document.createElement('button');
            minus.type = 'button';
            minus.className = 'dd-qty-btn dd-qty-minus';
            minus.setAttribute('aria-label', 'Decrease quantity');
            minus.textContent = '−';

            const plus = document.createElement('button');
            plus.type = 'button';
            plus.className = 'dd-qty-btn dd-qty-plus';
            plus.setAttribute('aria-label', 'Increase quantity');
            plus.textContent = '+';

            wrap.insertBefore(minus, input);
            wrap.appendChild(plus);

            const step = parseFloat(input.getAttribute('step')) || 1;
            const min = input.getAttribute('min') !== '' ? parseFloat(input.getAttribute('min')) : 0;
            const max = input.getAttribute('max') !== '' ? parseFloat(input.getAttribute('max')) : Infinity;

            minus.addEventListener('click', () => {
                const cur = parseFloat(input.value) || 1;
                const next = Math.max(isNaN(min) ? 0 : min, cur - step);
                input.value = next;
                $(input).trigger('change');
            });
            plus.addEventListener('click', () => {
                const cur = parseFloat(input.value) || 1;
                const next = Math.min(isNaN(max) ? Infinity : max, cur + step);
                input.value = next;
                $(input).trigger('change');
            });
        });
    }
    enhanceQuantitySteppers();
    $(document.body).on('updated_cart_totals updated_wc_div', enhanceQuantitySteppers);

    // Wishlist toggle
    $(document).on('click', '.aura-wishlist-toggle', function (e) {
        e.preventDefault();
        const btn = $(this);
        const productId = btn.data('product-id');
        if (!productId) return;

        $.post(cfg.ajaxUrl, {
            action: 'aura_toggle_wishlist',
            nonce: cfg.nonce,
            product_id: productId
        }).done(function (res) {
            if (!res.success) return;
            const added = res.data.added;
            $('.aura-wishlist-count').text(res.data.count).attr('data-count', res.data.count);
            $(`.aura-wishlist-toggle[data-product-id="${productId}"]`).each(function () {
                const $b = $(this);
                $b.toggleClass('is-active', added);
                const $span = $b.find('span');
                if ($span.length) $span.text(added ? 'In wishlist' : 'Add to wishlist');
            });
            if (!added && btn.closest('.aura-wishlist-card').length) {
                btn.closest('.aura-wishlist-card').fadeOut(200, function () {
                    $(this).remove();
                    if ($('.aura-wishlist-card').length === 0) location.reload();
                });
            }
            showToast(res.data.message);
        }).fail(function () {
            showToast('Unable to update wishlist.', true);
        });
    });

    // Compare toggle
    $(document).on('click', '.aura-compare-toggle', function (e) {
        e.preventDefault();
        const btn = $(this);
        const productId = btn.data('product-id');
        if (!productId) return;

        $.post(cfg.ajaxUrl, {
            action: 'aura_toggle_compare',
            nonce: cfg.nonce,
            product_id: productId
        }).done(function (res) {
            if (!res.success) return;
            const added = res.data.added;
            const count = res.data.count;
            $('.aura-compare-count').text(count).attr('data-count', count);
            $(`.aura-compare-toggle[data-product-id="${productId}"]`).each(function () {
                const $b = $(this);
                $b.toggleClass('is-active', added);
                const $span = $b.find('span');
                if ($span.length) $span.text(added ? 'In compare' : 'Compare');
            });
            if (btn.closest('.aura-compare-table').length) location.reload();
            showToast(res.data.message);
        }).fail(function (xhr) {
            const msg = xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message
                ? xhr.responseJSON.data.message : 'Could not update comparison.';
            showToast(msg, true);
        });
    });

    $(document).on('click', '.aura-compare-clear', function () {
        $.post(cfg.ajaxUrl, { action: 'aura_clear_compare', nonce: cfg.nonce }).done(() => location.reload());
    });

    // Newsletter subscription (both Footer & Contact page)
    $(document).on('submit', '#aura-newsletter-form, .dd-news-dark-form', function (e) {
        e.preventDefault();
        const $form = $(this);
        const $feedback = $form.find('.aura-form-feedback');
        const email = $form.find('input[name="email"]').val().trim();
        $feedback.removeClass('is-error is-success').text('Subscribing...');
        $.post(cfg.ajaxUrl, {
            action: 'aura_subscribe_newsletter',
            nonce: cfg.nonce,
            email: email
        }).done(function (res) {
            $feedback.addClass('is-success').text(res.data.message);
            $form[0].reset();
            showToast(res.data.message);
        }).fail(function (xhr) {
            const msg = xhr.responseJSON && xhr.responseJSON.data ? xhr.responseJSON.data.message : 'Please enter a valid email.';
            $feedback.addClass('is-error').text(msg);
        });
    });

    // Contact Us v2 Form — Instant jQuery Client-Side Validation + AJAX Submit
    $(document).on('submit', '#dd-contact-v2-form', function (e) {
        e.preventDefault();
        const $form = $(this);
        const $feedback = $form.find('.aura-form-feedback');
        $form.find('.dd-field-err').remove();
        $form.find('.dd-input-error').removeClass('dd-input-error');
        $feedback.removeClass('is-error is-success').text('');

        const setErr = ($el, msg) => {
            $el.addClass('dd-input-error');
            $('<span class="dd-field-err"></span>').text(msg).appendTo($el.closest('.dd-cu-field'));
        };

        let firstBad = null;
        const $name = $form.find('#dd-cu-name');
        const $email = $form.find('#dd-cu-email');
        const $phone = $form.find('#dd-cu-phone');
        const $subj = $form.find('#dd-cu-subject');
        const $msg = $form.find('#dd-cu-message');

        if (($name.val() || '').trim().length < 2) {
            setErr($name, 'Please enter your full name.');
            if (!firstBad) firstBad = $name;
        }
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(($email.val() || '').trim())) {
            setErr($email, 'Please enter a valid email address.');
            if (!firstBad) firstBad = $email;
        }
        const phoneDigits = ($phone.val() || '').replace(/\D/g, '');
        if (phoneDigits.length > 0 && phoneDigits.length < 10) {
            setErr($phone, 'Please enter a valid 10-digit phone number.');
            if (!firstBad) firstBad = $phone;
        }
        if (!($subj.val() || '').trim()) {
            setErr($subj, 'Please select a subject.');
            if (!firstBad) firstBad = $subj;
        }
        if (($msg.val() || '').trim().length < 10) {
            setErr($msg, 'Please write a short message (at least 10 characters).');
            if (!firstBad) firstBad = $msg;
        }

        if (firstBad) {
            firstBad.trigger('focus');
            showToast('Please fix the highlighted fields.', true);
            return;
        }

        const $loading = $('#dd-cu-loading');
        const $popup = $('#dd-cu-success-popup');
        $loading.removeAttr('hidden');
        $feedback.removeClass('is-error is-success').text('');
        $.post(cfg.ajaxUrl, {
            action: 'aura_submit_contact',
            nonce: cfg.nonce,
            name: $name.val().trim(),
            email: $email.val().trim(),
            subject: $subj.val().trim(),
            order_ref: $phone.val().trim(),
            message: $msg.val().trim()
        }).done(function (res) {
            $loading.attr('hidden', true);
            $form[0].reset();
            if ($popup.length) {
                $popup.removeAttr('hidden');
            }
        }).fail(function (xhr) {
            $loading.attr('hidden', true);
            const msg = xhr.responseJSON && xhr.responseJSON.data ? xhr.responseJSON.data.message : 'Unable to send right now. Please email hello@darkdivine.in.';
            $feedback.addClass('is-error').text(msg);
        });
    });

    $(document).on('click', '#dd-cu-sp-close', function () {
        $('#dd-cu-success-popup').attr('hidden', true);
    });

    $(document).on('input change', '#dd-contact-v2-form input, #dd-contact-v2-form select, #dd-contact-v2-form textarea', function () {
        $(this).removeClass('dd-input-error');
        $(this).closest('.dd-cu-field').find('.dd-field-err').remove();
    });

    // Contact form submission
    $(document).on('submit', '#aura-contact-form', function (e) {
        e.preventDefault();
        const $form = $(this);
        const $feedback = $form.find('.aura-form-feedback');
        $feedback.removeClass('is-error is-success').text('Sending message...');
        $.post(cfg.ajaxUrl, {
            action: 'aura_submit_contact',
            nonce: cfg.nonce,
            name: $form.find('[name="name"]').val(),
            email: $form.find('[name="email"]').val(),
            subject: $form.find('[name="subject"]').val(),
            order_ref: $form.find('[name="order_ref"]').val(),
            message: $form.find('[name="message"]').val()
        }).done(function (res) {
            $feedback.addClass('is-success').text(res.data.message);
            $form[0].reset();
            showToast('Inquiry submitted!');
        }).fail(function (xhr) {
            const msg = xhr.responseJSON && xhr.responseJSON.data ? xhr.responseJSON.data.message : 'Please check all required fields.';
            $feedback.addClass('is-error').text(msg);
        });
    });

    // Sandbox payment rail switcher on Checkout
    $(document).on('change', 'input[name="aura_sandbox_rail"]', function () {
        const val = $(this).val();
        const $wrap = $(this).closest('.aura-sandbox-gateway');
        $wrap.find('.aura-rail-panel').hide();
        $wrap.find(`.aura-rail-panel[data-rail="${val}"]`).show();
    });

    $(document.body).on('added_to_cart', function () {
        showToast('Added to Cart');
    });

    // Dual-Thumb Draggable Price Range Slider + Sidebar Filters + Sort Dropdown (Full Skeleton AJAX)
    function initShopPriceSlider() {
        const rMin = document.getElementById('dd-range-min');
        const rMax = document.getElementById('dd-range-max');
        const rFill = document.getElementById('dd-range-fill');
        const rLbl = document.getElementById('dd-range-label');
        const hMin = document.getElementById('dd-hidden-min');
        const hMax = document.getElementById('dd-hidden-max');
        const sForm = document.getElementById('dd-price-slider-form');
        if (!rMin || !rMax || !rFill || !rLbl || !sForm) return;
        if (rMin.dataset.ddBound) return;
        rMin.dataset.ddBound = '1';

        const minGap = 100;
        const limitMax = parseFloat(rMax.max) || 3000;
        let filterTimer = null;

        function syncRange(source, triggerFetch) {
            let v1 = parseFloat(rMin.value);
            let v2 = parseFloat(rMax.value);
            if (v2 - v1 < minGap) {
                if (source === rMin) {
                    v1 = Math.max(0, v2 - minGap);
                    rMin.value = v1;
                } else {
                    v2 = Math.min(limitMax, v1 + minGap);
                    rMax.value = v2;
                }
            }
            const p1 = (v1 / limitMax) * 100;
            const p2 = (v2 / limitMax) * 100;
            rFill.style.left = p1 + '%';
            rFill.style.width = (p2 - p1) + '%';
            rLbl.textContent = '₹' + Math.round(v1).toLocaleString('en-IN') + ' – ₹' + Math.round(v2).toLocaleString('en-IN');
            if (hMin) hMin.value = Math.round(v1);
            if (hMax) hMax.value = Math.round(v2);

            if (triggerFetch) {
                clearTimeout(filterTimer);
                filterTimer = setTimeout(() => {
                    const formData = new FormData(sForm);
                    const params = new URLSearchParams();
                    formData.forEach((v, k) => {
                        if (v !== '') params.set(k, v);
                    });
                    const url = sForm.action.split('?')[0] + '?' + params.toString();
                    ddShopAjaxLoad(url, sForm);
                }, 300);
            }
        }
        rMin.addEventListener('input', () => syncRange(rMin, true));
        rMax.addEventListener('input', () => syncRange(rMax, true));
        syncRange(null, false);
    }

    let shopActiveAbort = null;
    function buildShopSkeletonHTML() {
        const card = '<div class="dd-skel-card">'
            + '<div class="dd-skel-img dd-shimmer"></div>'
            + '<div class="dd-skel-line dd-skel-w75 dd-shimmer"></div>'
            + '<div class="dd-skel-line dd-skel-w40 dd-shimmer"></div>'
            + '<div class="dd-skel-btn dd-shimmer"></div>'
            + '</div>';
        return '<div class="dd-skel-bar-flex">'
            + '<span class="dd-skel-line dd-skel-w30 dd-shimmer"></span>'
            + '<span class="dd-skel-sort dd-shimmer"></span>'
            + '</div>'
            + '<div class="dd-skel-grid">' + card.repeat(6) + '</div>';
    }

    function ddShopAjaxLoad(url, fallbackForm) {
        const shopMain = document.querySelector('.dd-shop-main');
        const shopSide = document.querySelector('.dd-shop-sidebar');
        if (!shopMain) {
            if (fallbackForm) fallbackForm.submit();
            else window.location.href = url;
            return;
        }
        if (shopActiveAbort) shopActiveAbort.abort();
        shopActiveAbort = new AbortController();

        shopMain.innerHTML = buildShopSkeletonHTML();
        if (shopSide) shopSide.classList.add('is-loading');
        window.history.replaceState({}, '', url);

        // Instant scroll to top of shop results so filtered items are ALWAYS visible immediately
        const shopLayout = document.querySelector('.dd-shop-layout') || shopMain;
        const headerEl = document.querySelector('.dd-header');
        const headerH = headerEl ? headerEl.getBoundingClientRect().height : 74;
        const targetTop = Math.max(0, shopLayout.getBoundingClientRect().top + window.scrollY - headerH - 18);
        window.scrollTo({ top: targetTop, behavior: 'instant' });

        fetch(url, { signal: shopActiveAbort.signal, credentials: 'same-origin' })
            .then(res => res.text())
            .then(html => {
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const nextMain = doc.querySelector('.dd-shop-main');
                const nextSide = doc.querySelector('.dd-shop-sidebar');
                if (nextMain) {
                    shopMain.innerHTML = nextMain.innerHTML;
                } else {
                    shopMain.innerHTML = '<p class="woocommerce-info">No products found matching your selection.</p>';
                }
                if (shopSide && nextSide) {
                    shopSide.innerHTML = nextSide.innerHTML;
                    shopSide.classList.remove('is-loading');
                    initShopPriceSlider();
                } else if (shopSide) {
                    shopSide.classList.remove('is-loading');
                }
            })
            .catch(err => {
                if (err && err.name === 'AbortError') return;
                if (shopSide) shopSide.classList.remove('is-loading');
                window.location.href = url;
            });
    }

    initShopPriceSlider();

    // Intercept Sidebar Filter Link Clicks (Categories, Cacao %, Dietary, Reset)
    $(document).on('click', '.dd-shop-sidebar a', function (e) {
        const href = this.getAttribute('href');
        if (!href || href === '#') return;
        e.preventDefault();
        ddShopAjaxLoad(href, null);
    });

    // Intercept Sort Dropdown Change (select.orderby)
    $(document).on('change', '.dd-shop-main select.orderby', function (e) {
        e.preventDefault();
        e.stopPropagation();
        const form = this.closest('form');
        const params = new URLSearchParams(window.location.search);
        if (form) {
            new FormData(form).forEach((v, k) => {
                if (v !== '') params.set(k, v);
                else params.delete(k);
            });
        } else {
            params.set('orderby', this.value);
        }
        const base = window.location.pathname;
        ddShopAjaxLoad(base + '?' + params.toString(), form);
    });

    // Auto-sliding Testimonials Carousel (8 testimonials, 3 visible desktop / 2 tablet / 1 mobile)
    const tCarousel = document.getElementById('dd-testi-carousel');
    const tTrack = document.getElementById('dd-testi-track');
    const tDots = document.getElementById('dd-testi-dots');
    if (tCarousel && tTrack) {
        const slides = Array.from(tTrack.querySelectorAll('.dd-testi-slide'));
        let tIdx = 0;
        let tTimer = null;

        function perView() {
            if (window.innerWidth <= 640) return 1;
            if (window.innerWidth <= 980) return 2;
            return 3;
        }
        function maxIndex() {
            return Math.max(0, slides.length - perView());
        }
        function buildDots() {
            if (!tDots) return;
            tDots.innerHTML = '';
            const count = maxIndex() + 1;
            for (let i = 0; i < count; i++) {
                const d = document.createElement('button');
                d.type = 'button';
                d.className = 'dd-testi-dot' + (i === tIdx ? ' is-active' : '');
                d.setAttribute('aria-label', 'Go to testimonial group ' + (i + 1));
                d.addEventListener('click', () => { go(i); restart(); });
                tDots.appendChild(d);
            }
        }
        function go(idx) {
            const mx = maxIndex();
            if (idx > mx) idx = 0;
            if (idx < 0) idx = mx;
            tIdx = idx;
            const pv = perView();
            const pct = (100 / pv) * tIdx;
            tTrack.style.transform = `translateX(-${pct}%)`;
            if (tDots) {
                Array.from(tDots.children).forEach((d, i) => d.classList.toggle('is-active', i === tIdx));
            }
        }
        function restart() {
            clearInterval(tTimer);
            tTimer = setInterval(() => go(tIdx + 1), 3600);
        }

        const prevBtn = tCarousel.querySelector('.dd-testi-prev');
        const nextBtn = tCarousel.querySelector('.dd-testi-next');
        if (prevBtn) prevBtn.addEventListener('click', () => { go(tIdx - 1); restart(); });
        if (nextBtn) nextBtn.addEventListener('click', () => { go(tIdx + 1); restart(); });
        tCarousel.addEventListener('mouseenter', () => clearInterval(tTimer));
        tCarousel.addEventListener('mouseleave', restart);
        window.addEventListener('resize', () => { buildDots(); go(Math.min(tIdx, maxIndex())); });

        buildDots();
        go(0);
        restart();
    }

    // Simple jQuery Checkout Validation + Interactive Dummy Payment Demo Modal
    const $chkForm = $('form.checkout');
    const $payModal = $('#dd-pay-modal');
    if ($chkForm.length && $payModal.length) {
        $chkForm.attr('novalidate', 'novalidate');
        let demoApproved = false;
        let selectedPayType = 'upi';
        let selectedUpiApp = 'Google Pay';
        let selectedBank = 'HDFC Bank';
        let qrInterval = null;

        function setErr($field, msg) {
            $field.addClass('dd-input-error');
            let $err = $field.closest('.form-row').find('.dd-field-err');
            if (!$err.length) {
                $err = $('<span class="dd-field-err"></span>').appendTo($field.closest('.form-row'));
            }
            $err.text(msg);
        }
        function clearErr($field) {
            $field.removeClass('dd-input-error');
            $field.closest('.form-row').find('.dd-field-err').remove();
        }
        $chkForm.on('input change', 'input, select, textarea', function () {
            clearErr($(this));
        });

        function validateCheckout() {
            $('.dd-field-err').remove();
            $('.dd-input-error').removeClass('dd-input-error');
            let firstBad = null;
            const rules = [
                { sel: '#billing_first_name', msg: 'Please enter your first name.' },
                { sel: '#billing_last_name',  msg: 'Please enter your last name.' },
                { sel: '#billing_address_1',  msg: 'Please enter your street address.' },
                { sel: '#billing_city',       msg: 'Please enter your town or city.' },
                { sel: '#billing_postcode',   msg: 'Please enter a valid 6-digit PIN code.', re: /^\d{6}$/ },
                { sel: '#billing_email',      msg: 'Please enter a valid email address.', re: /^[^\s@]+@[^\s@]+\.[^\s@]+$/ },
            ];
            rules.forEach(r => {
                const $el = $(r.sel);
                if (!$el.length || !$el.is(':visible')) return;
                const v = ($el.val() || '').trim();
                if (!v || (r.re && !r.re.test(v))) {
                    setErr($el, r.msg);
                    if (!firstBad) firstBad = $el;
                }
            });
            const $phone = $('#billing_phone');
            if ($phone.length && ($phone.val() || '').trim() !== '') {
                const digits = $phone.val().replace(/\D/g, '');
                if (digits.length < 10) {
                    setErr($phone, 'Please enter a valid 10-digit mobile number.');
                    if (!firstBad) firstBad = $phone;
                }
            }
            const $terms = $('#terms');
            if ($terms.length && $terms.is(':visible') && !$terms.is(':checked')) {
                setErr($terms, 'Please agree to the terms and conditions to continue.');
                if (!firstBad) firstBad = $terms;
            }
            if (firstBad) {
                $('html, body').animate({ scrollTop: firstBad.offset().top - 120 }, 300);
                firstBad.trigger('focus');
                showToast('Please fill the highlighted checkout fields.', true);
                return false;
            }
            return true;
        }

        function startQrTimer() {
            clearInterval(qrInterval);
            let secs = 299;
            const $t = $('#dd-qr-timer');
            $t.text('04:59');
            qrInterval = setInterval(() => {
                if (secs <= 0) secs = 299;
                secs--;
                const m = String(Math.floor(secs / 60)).padStart(2, '0');
                const s = String(secs % 60).padStart(2, '0');
                $t.text(`${m}:${s}`);
            }, 1000);
        }

        function openPayModal() {
            const totalTxt = $('.order-total .woocommerce-Price-amount').last().text().trim() || $('#dd-pay-amount').text();
            $('#dd-pay-amount, #dd-pay-paid-lbl').text(totalTxt);
            $('#dd-pay-body').show();
            $('#dd-pay-processing, #dd-pay-success').attr('hidden', true);
            $payModal.removeAttr('hidden');
            startQrTimer();
        }
        function closePayModal() {
            clearInterval(qrInterval);
            $payModal.attr('hidden', true);
        }

        $('#dd-pay-close, #dd-pay-backdrop').on('click', closePayModal);

        // Switch payment tabs inside demo modal
        $(document).on('click', '.dd-pay-tab', function () {
            selectedPayType = $(this).data('pay');
            $('.dd-pay-tab').removeClass('is-active');
            $(this).addClass('is-active');
            $('.dd-pay-pane').removeClass('is-active');
            $(`.dd-pay-pane[data-pane="${selectedPayType}"]`).addClass('is-active');
        });
        $(document).on('click', '.dd-upi-app', function () {
            selectedUpiApp = $(this).text().trim();
            $('.dd-upi-app').removeClass('is-selected');
            $(this).addClass('is-selected');
        });
        $(document).on('click', '.dd-bank-btn', function () {
            selectedBank = $(this).data('bank');
            $(this).closest('.dd-bank-grid').find('.dd-bank-btn').removeClass('is-selected');
            $(this).addClass('is-selected');
        });
        $('#dd-card-num').on('input', function () {
            let v = $(this).val().replace(/\D/g, '').slice(0, 16);
            $(this).val(v.replace(/(.{4})/g, '$1 ').trim());
        });

        // Intercept Place Order click (capture phase before WC AJAX submit)
        document.addEventListener('click', function (e) {
            const btn = e.target.closest('#place_order');
            if (!btn) return;
            if (demoApproved) {
                demoApproved = false;
                return;
            }
            e.preventDefault();
            e.stopPropagation();
            if (validateCheckout()) {
                openPayModal();
            }
        }, true);

        // Simulate payment processing & show realistic receipt
        $('#dd-pay-now-btn').on('click', function () {
            const methodMap = {
                upi: `UPI (${selectedUpiApp})`,
                card: 'Credit / Debit Card',
                netbanking: `Net Banking (${selectedBank})`,
                wallet: `Wallet (${selectedBank})`,
                cod: 'Cash on Delivery (COD)',
            };
            const txn = 'DD-DEMO-' + Math.floor(100000 + Math.random() * 900000);
            $('#dd-pay-body').hide();
            $('#dd-pay-processing').removeAttr('hidden');
            setTimeout(() => {
                clearInterval(qrInterval);
                $('#dd-pay-processing').attr('hidden', true);
                $('#dd-pay-txn').text(txn);
                $('#dd-pay-method-lbl').text(methodMap[selectedPayType] || 'Demo UPI');
                $('#dd-pay-success').removeAttr('hidden');
            }, 1400);
        });

        // Complete order submission into WooCommerce
        $('#dd-pay-complete-order').on('click', function () {
            closePayModal();
            demoApproved = true;
            const $codRadio = $('#payment_method_cod');
            if ($codRadio.length) $codRadio.prop('checked', true).trigger('change');
            showToast('Demo payment confirmed! Placing order...');
            const btn = document.getElementById('place_order');
            if (btn) btn.click();
        });
    }
})(jQuery);

(function () {
    'use strict';

    // 1. Collection Page Instant AJAX Tab Switching with 4-Col Shimmer Skeleton
    const colTabs = document.getElementById('dd-col-tabs');
    const colWrap = document.getElementById('dd-col-grid-wrap');
    if (colTabs && colWrap) {
        let colAbort = null;
        function buildColSkeleton() {
            const c = '<div class="dd-skel-card">'
                + '<div class="dd-skel-img dd-shimmer"></div>'
                + '<div class="dd-skel-line dd-skel-w75 dd-shimmer"></div>'
                + '<div class="dd-skel-line dd-skel-w40 dd-shimmer"></div>'
                + '<div class="dd-skel-btn dd-shimmer"></div>'
                + '</div>';
            return '<div class="dd-skel-grid dd-skel-grid-4">' + c.repeat(8) + '</div>';
        }
        colTabs.addEventListener('click', function (e) {
            const link = e.target.closest('a.dd-col-tab');
            if (!link) return;
            e.preventDefault();
            const url = link.href;
            colTabs.querySelectorAll('.dd-col-tab').forEach(t => t.classList.remove('is-active'));
            link.classList.add('is-active');
            colWrap.innerHTML = buildColSkeleton();
            window.history.replaceState({}, '', url);

            if (colAbort) colAbort.abort();
            colAbort = new AbortController();
            fetch(url, { signal: colAbort.signal, credentials: 'same-origin' })
                .then(r => r.text())
                .then(html => {
                    const doc = new DOMParser().parseFromString(html, 'text/html');
                    const next = doc.getElementById('dd-col-grid-wrap');
                    if (next) colWrap.innerHTML = next.innerHTML;
                })
                .catch(err => {
                    if (err && err.name === 'AbortError') return;
                    window.location.href = url;
                });
        });
    }

    // 2. Blog Page Scroll-Triggered Lazy Reveal with 3-Card Shimmer Skeleton
    const blogGrid = document.getElementById('dd-blog-grid');
    const blogSkel = document.getElementById('dd-blog-skeleton');
    const blogSentinel = document.getElementById('dd-blog-sentinel');
    if (blogGrid && blogSkel && blogSentinel) {
        let loadingBatch = false;
        function revealNextBatch() {
            const pending = Array.from(blogGrid.querySelectorAll('.dd-blog-pending'));
            if (!pending.length) {
                blogSkel.hidden = true;
                return;
            }
            if (loadingBatch) return;
            loadingBatch = true;
            blogSkel.hidden = false;
            setTimeout(() => {
                pending.slice(0, 3).forEach(card => {
                    card.classList.remove('dd-blog-pending');
                    card.hidden = false;
                });
                blogSkel.hidden = true;
                loadingBatch = false;
            }, 420);
        }
        if ('IntersectionObserver' in window) {
            const io = new IntersectionObserver(entries => {
                if (entries.some(en => en.isIntersecting)) {
                    revealNextBatch();
                }
            }, { rootMargin: '220px' });
            io.observe(blogSentinel);
        } else {
            blogGrid.querySelectorAll('.dd-blog-pending').forEach(c => { c.classList.remove('dd-blog-pending'); c.hidden = false; });
        }
    }

    // 3. White-Framed MakeMyTrip-Style Login Modal (Auto-OTP + 4 Square Boxes + Success Auto-Close)
    const cfgGlobal = window.auraConfig || {};

    function bindOtpBoxes(container, onComplete) {
        if (!container) return { clear: () => {}, getValue: () => '', focusFirst: () => {} };
        const boxes = Array.from(container.querySelectorAll('.dd-otp-digit'));
        boxes.forEach((box, idx) => {
            box.addEventListener('input', () => {
                box.value = box.value.replace(/\D/g, '').slice(0, 1);
                if (box.value && idx < boxes.length - 1) boxes[idx + 1].focus();
                const code = boxes.map(b => b.value).join('');
                if (code.length === 4 && typeof onComplete === 'function') onComplete(code);
            });
            box.addEventListener('keydown', e => {
                if (e.key === 'Backspace' && !box.value && idx > 0) boxes[idx - 1].focus();
            });
            box.addEventListener('paste', e => {
                const txt = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 4);
                if (txt.length) {
                    e.preventDefault();
                    txt.split('').forEach((ch, k) => { if (boxes[k]) boxes[k].value = ch; });
                    if (txt.length === 4 && typeof onComplete === 'function') onComplete(txt);
                }
            });
        });
        return {
            clear: () => boxes.forEach(b => { b.value = ''; }),
            getValue: () => boxes.map(b => b.value).join(''),
            focusFirst: () => { if (boxes[0]) setTimeout(() => boxes[0].focus(), 60); }
        };
    }

    function requestDemoOtp(phone) {
        const fd = new URLSearchParams({ action: 'dd_send_demo_otp', nonce: cfgGlobal.nonce || '', phone: phone });
        return fetch(cfgGlobal.ajaxUrl || '/wp-admin/admin-ajax.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: fd.toString(),
            credentials: 'same-origin'
        }).then(r => r.json());
    }

    const lm = document.getElementById('dd-login-modal');
    if (lm) {
        const slides = Array.from(lm.querySelectorAll('.dd-lm-slide'));
        const dots = Array.from(lm.querySelectorAll('#dd-lm-dots button'));
        const viewMobile = document.getElementById('dd-lm-view-mobile');
        const viewEmail = document.getElementById('dd-lm-view-email');
        const mobileForm = document.getElementById('dd-lm-mobile-form');
        const otpForm = document.getElementById('dd-lm-otp-form');
        const emLoginForm = document.getElementById('dd-lm-email-login-form');
        const emRegForm = document.getElementById('dd-lm-email-reg-form');
        const gNote = document.getElementById('dd-lm-google-note');
        const successView = document.getElementById('dd-lm-success-view');
        const authBody = document.getElementById('dd-lm-auth-body');
        const phoneInp = document.getElementById('dd-lm-phone');
        let sIdx = 0;
        let sTimer = null;
        let currentPhone = '';
        let otpSending = false;
        let otpVerifying = false;

        function setSlide(i) {
            sIdx = i % slides.length;
            slides.forEach((el, k) => el.classList.toggle('is-active', k === sIdx));
            dots.forEach((el, k) => el.classList.toggle('is-active', k === sIdx));
        }
        function startSlider() {
            clearInterval(sTimer);
            sTimer = setInterval(() => setSlide(sIdx + 1), 2200);
        }
        dots.forEach(d => d.addEventListener('click', () => {
            setSlide(parseInt(d.dataset.slide, 10) || 0);
            startSlider();
        }));

        function openModal() {
            lm.hidden = false;
            document.body.style.overflow = 'hidden';
            if (successView) successView.hidden = true;
            if (authBody) authBody.hidden = false;
            setSlide(0);
            startSlider();
            if (phoneInp && viewMobile.classList.contains('is-active')) setTimeout(() => phoneInp.focus(), 60);
        }
        function closeModal() {
            lm.hidden = true;
            document.body.style.overflow = '';
            clearInterval(sTimer);
        }

        document.addEventListener('click', function (e) {
            const trig = e.target.closest('[data-dd-open-login="1"]');
            if (trig) { e.preventDefault(); openModal(); }
        });
        document.getElementById('dd-lm-close')?.addEventListener('click', closeModal);
        document.getElementById('dd-lm-backdrop')?.addEventListener('click', closeModal);
        document.addEventListener('keydown', e => { if (e.key === 'Escape' && !lm.hidden) closeModal(); });

        function setFb(id, msg, isErr) {
            const el = document.getElementById(id);
            if (!el) return;
            el.textContent = msg;
            el.className = 'dd-lm-feedback ' + (isErr ? 'is-error' : 'is-success');
        }

        function showSuccessAndClose(reloadAfter) {
            if (authBody) authBody.hidden = true;
            if (successView) successView.hidden = false;
            setTimeout(() => {
                closeModal();
                if (reloadAfter) window.location.reload();
            }, 1350);
        }

        const otpCtrl = bindOtpBoxes(document.getElementById('dd-lm-otp-boxes'), code => {
            verifyModalOtp(code);
        });

        function triggerAutoOtp(phone) {
            if (otpSending || !/^[6-9]\d{9}$/.test(phone)) return;
            otpSending = true;
            setFb('dd-lm-mobile-fb', 'Sending OTP...', false);
            requestDemoOtp(phone)
                .then(res => {
                    otpSending = false;
                    if (res && res.success) {
                        currentPhone = phone;
                        document.getElementById('dd-lm-otp-phone').textContent = '+91 ' + phone;
                        document.getElementById('dd-lm-demo-otp-code').textContent = res.data.demo_otp;
                        setFb('dd-lm-mobile-fb', '', false);
                        mobileForm.hidden = true;
                        otpForm.hidden = false;
                        otpCtrl.clear();
                        otpCtrl.focusFirst();
                    } else {
                        setFb('dd-lm-mobile-fb', (res && res.data && res.data.message) || 'Please enter a valid 10-digit mobile number.', true);
                    }
                })
                .catch(() => {
                    otpSending = false;
                    setFb('dd-lm-mobile-fb', 'Unable to send OTP right now.', true);
                });
        }

        // Auto-advance to 4-box OTP view as soon as 10 valid digits are typed!
        if (phoneInp) {
            phoneInp.addEventListener('input', () => {
                phoneInp.value = phoneInp.value.replace(/\D/g, '').slice(0, 10);
                if (phoneInp.value.length === 10) {
                    if (/^[6-9]\d{9}$/.test(phoneInp.value)) {
                        triggerAutoOtp(phoneInp.value);
                    } else {
                        setFb('dd-lm-mobile-fb', 'Indian mobile number must start with 6, 7, 8, or 9.', true);
                    }
                } else {
                    setFb('dd-lm-mobile-fb', '', false);
                }
            });
        }

        mobileForm?.addEventListener('submit', e => {
            e.preventDefault();
            const phone = (phoneInp.value || '').replace(/\D/g, '');
            if (!/^[6-9]\d{9}$/.test(phone)) {
                setFb('dd-lm-mobile-fb', 'Please enter a valid 10-digit Indian mobile number.', true);
                return;
            }
            triggerAutoOtp(phone);
        });

        function verifyModalOtp(otp) {
            if (otpVerifying || otp.length !== 4) return;
            otpVerifying = true;
            setFb('dd-lm-otp-fb', 'Verifying OTP...', false);
            const fd = new URLSearchParams({
                action: 'dd_modal_mobile_login',
                nonce: cfgGlobal.nonce || '',
                phone: currentPhone,
                otp: otp
            });
            fetch(cfgGlobal.ajaxUrl || '/wp-admin/admin-ajax.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: fd.toString(),
                credentials: 'same-origin'
            })
                .then(r => r.json())
                .then(res => {
                    otpVerifying = false;
                    if (res && res.success) {
                        showSuccessAndClose(true);
                    } else {
                        setFb('dd-lm-otp-fb', (res && res.data && res.data.message) || 'Incorrect OTP. Please try again.', true);
                        otpCtrl.clear();
                        otpCtrl.focusFirst();
                    }
                })
                .catch(() => {
                    otpVerifying = false;
                    setFb('dd-lm-otp-fb', 'Network error. Please try again.', true);
                });
        }

        otpForm?.addEventListener('submit', e => {
            e.preventDefault();
            const code = otpCtrl.getValue();
            if (code.length !== 4) {
                setFb('dd-lm-otp-fb', 'Please enter all 4 OTP digits.', true);
                return;
            }
            verifyModalOtp(code);
        });

        document.getElementById('dd-lm-otp-back')?.addEventListener('click', () => {
            otpForm.hidden = true;
            mobileForm.hidden = false;
            phoneInp?.focus();
        });

        // Toggle Email vs Mobile inside modal
        document.getElementById('dd-lm-email-toggle')?.addEventListener('click', () => {
            if (gNote) gNote.hidden = true;
            viewMobile.classList.remove('is-active');
            viewEmail.classList.add('is-active');
        });
        document.getElementById('dd-lm-email-back')?.addEventListener('click', () => {
            viewEmail.classList.remove('is-active');
            viewMobile.classList.add('is-active');
        });
        document.getElementById('dd-lm-google-btn')?.addEventListener('click', () => {
            if (gNote) gNote.hidden = !gNote.hidden;
        });

        lm.querySelectorAll('.dd-lm-subtab').forEach(tab => {
            tab.addEventListener('click', () => {
                lm.querySelectorAll('.dd-lm-subtab').forEach(t => t.classList.remove('is-active'));
                tab.classList.add('is-active');
                const isReg = tab.dataset.em === 'register';
                if (emLoginForm) emLoginForm.hidden = isReg;
                if (emRegForm) emRegForm.hidden = !isReg;
            });
        });

        function postEmailAuth(data, fbId) {
            const fd = new URLSearchParams(Object.assign({ nonce: cfgGlobal.nonce || '' }, data));
            fetch(cfgGlobal.ajaxUrl || '/wp-admin/admin-ajax.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: fd.toString(),
                credentials: 'same-origin'
            })
                .then(r => r.json())
                .then(res => {
                    if (res && res.success) showSuccessAndClose(true);
                    else setFb(fbId, (res && res.data && res.data.message) || 'Please check your details.', true);
                })
                .catch(() => setFb(fbId, 'Network error. Please try again.', true));
        }

        emLoginForm?.addEventListener('submit', e => {
            e.preventDefault();
            const u = (document.getElementById('dd-lm-em-user').value || '').trim();
            const p = document.getElementById('dd-lm-em-pass').value || '';
            if (!u || !p) { setFb('dd-lm-em-login-fb', 'Enter email/username and password.', true); return; }
            setFb('dd-lm-em-login-fb', 'Signing in...', false);
            postEmailAuth({ action: 'dd_modal_email_login', username: u, password: p }, 'dd-lm-em-login-fb');
        });
        emRegForm?.addEventListener('submit', e => {
            e.preventDefault();
            const n = (document.getElementById('dd-lm-reg-name').value || '').trim();
            const em = (document.getElementById('dd-lm-reg-email').value || '').trim();
            const p = document.getElementById('dd-lm-reg-pass').value || '';
            if (n.length < 2 || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(em) || p.length < 6) {
                setFb('dd-lm-em-reg-fb', 'Enter name, valid email, and 6+ char password.', true);
                return;
            }
            setFb('dd-lm-em-reg-fb', 'Creating account...', false);
            postEmailAuth({ action: 'dd_modal_email_register', name: n, email: em, password: p }, 'dd-lm-em-reg-fb');
        });
    }

    // 4. Original Dark Divine Slide-Out Cart Drawer + Inline Checkout Phone Gate
    const cd = document.getElementById('dd-cart-drawer');
    if (cd) {
        const cdBody = document.getElementById('dd-cd-body');
        const cdCountLbl = document.getElementById('dd-cd-count-lbl');
        const cdReward = document.getElementById('dd-cd-reward-msg');
        const cdBar = document.getElementById('dd-cd-bar-fill');
        const cdCouponRow = document.getElementById('dd-cd-coupon-row');
        const cdCouponFb = document.getElementById('dd-cd-coupon-fb');
        const cdFoot = document.getElementById('dd-cd-foot');
        const cdTotal = document.getElementById('dd-cd-total');
        const cdDiscRow = document.getElementById('dd-cd-discount-row');
        const cdDiscVal = document.getElementById('dd-cd-discount');
        const cdGate = document.getElementById('dd-cd-phone-gate');
        const cdPhoneForm = document.getElementById('dd-cd-phone-form');
        const cdOtpForm = document.getElementById('dd-cd-otp-form');
        const cdPhoneInp = document.getElementById('dd-cd-phone');
        let cdCurrentPhone = '';

        function renderCartDrawer(data) {
            const count = data.count || 0;
            const sub = parseFloat(data.subtotal) || 0;
            document.querySelectorAll('.aura-cart-count').forEach(el => {
                el.textContent = count;
                el.setAttribute('data-count', count);
            });
            cdCountLbl.textContent = count + (count === 1 ? ' item' : ' items');

            const pct = Math.min(100, Math.round((sub / 2499) * 100));
            cdBar.style.width = pct + '%';
            if (sub >= 2499) {
                cdReward.innerHTML = '🎉 You unlocked <strong>Free Shipping + Gift Card + 10% Off!</strong>';
            } else if (sub >= 1499) {
                cdReward.innerHTML = 'Add <strong>₹' + Math.ceil(2499 - sub) + '</strong> more to unlock 10% Off!';
            } else if (sub >= 999) {
                cdReward.innerHTML = 'Free Shipping unlocked! Add <strong>₹' + Math.ceil(1499 - sub) + '</strong> for a Gift Card.';
            } else {
                cdReward.innerHTML = 'Add <strong>₹' + Math.max(1, Math.ceil(999 - sub)) + '</strong> for Free Melt-Free Shipping!';
            }

            if (!data.items || !data.items.length) {
                cdBody.innerHTML = '<div class="dd-cd-empty">'
                    + '<h4>Your bag is empty</h4>'
                    + '<p>Explore our handcrafted truffles, single-origin bars &amp; eggless cheesecakes.</p>'
                    + '<a href="' + (cfgGlobal.shopUrl || '/shop/') + '" class="dd-btn dd-btn-black">Explore Chocolates</a>'
                    + '</div>';
                cdCouponRow.hidden = true;
                cdFoot.hidden = true;
                return;
            }

            cdBody.innerHTML = data.items.map(it =>
                '<div class="dd-cd-item" data-key="' + it.key + '">'
                + '<a href="' + it.url + '"><img src="' + it.image + '" alt=""></a>'
                + '<div>'
                + '<div class="dd-cd-item-top">'
                + '<a href="' + it.url + '" class="dd-cd-item-title">' + it.name + '</a>'
                + '<span class="dd-cd-item-price">' + it.line_html + '</span>'
                + '</div>'
                + '<div class="dd-cd-item-actions">'
                + '<div class="dd-cd-qty">'
                + '<button type="button" class="dd-cd-minus" data-key="' + it.key + '" data-qty="' + (it.qty - 1) + '">−</button>'
                + '<span>' + it.qty + '</span>'
                + '<button type="button" class="dd-cd-plus" data-key="' + it.key + '" data-qty="' + (it.qty + 1) + '">+</button>'
                + '</div>'
                + '<button type="button" class="dd-cd-del" data-key="' + it.key + '">Remove</button>'
                + '</div>'
                + '</div></div>'
            ).join('');

            cdCouponRow.hidden = false;
            cdFoot.hidden = false;
            cdTotal.innerHTML = data.total_html || data.subtotal_html;
            if (data.discount_html) {
                cdDiscRow.hidden = false;
                cdDiscVal.innerHTML = '-' + data.discount_html;
            } else {
                cdDiscRow.hidden = true;
            }
        }

        function fetchCartDrawer() {
            const fd = new URLSearchParams({ action: 'dd_get_cart_drawer', nonce: cfgGlobal.nonce || '' });
            fetch(cfgGlobal.ajaxUrl || '/wp-admin/admin-ajax.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: fd.toString(),
                credentials: 'same-origin'
            })
                .then(r => r.json())
                .then(res => { if (res && res.success) renderCartDrawer(res.data); });
        }

        function openCartDrawer() {
            cd.hidden = false;
            cd.setAttribute('aria-hidden', 'false');
            cdGate.hidden = true;
            document.body.style.overflow = 'hidden';
            fetchCartDrawer();
        }
        function closeCartDrawer() {
            cd.hidden = true;
            cd.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        document.getElementById('dd-cart-drawer-open')?.addEventListener('click', openCartDrawer);
        document.getElementById('dd-cd-close')?.addEventListener('click', closeCartDrawer);
        document.getElementById('dd-cd-backdrop')?.addEventListener('click', closeCartDrawer);

        cdBody.addEventListener('click', e => {
            const btn = e.target.closest('.dd-cd-minus, .dd-cd-plus, .dd-cd-del');
            if (!btn) return;
            const key = btn.dataset.key;
            const qty = btn.classList.contains('dd-cd-del') ? 0 : Math.max(0, parseInt(btn.dataset.qty, 10) || 0);
            const fd = new URLSearchParams({ action: 'dd_update_cart_qty', nonce: cfgGlobal.nonce || '', cart_key: key, qty: String(qty) });
            fetch(cfgGlobal.ajaxUrl || '/wp-admin/admin-ajax.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: fd.toString(),
                credentials: 'same-origin'
            }).then(r => r.json()).then(res => { if (res && res.success) renderCartDrawer(res.data); });
        });

        document.getElementById('dd-cd-coupon-btn')?.addEventListener('click', () => {
            const code = (document.getElementById('dd-cd-coupon-input').value || '').trim();
            if (!code) return;
            cdCouponFb.className = 'dd-cd-coupon-fb';
            cdCouponFb.textContent = 'Applying...';
            const fd = new URLSearchParams({ action: 'dd_apply_cart_coupon', nonce: cfgGlobal.nonce || '', code: code });
            fetch(cfgGlobal.ajaxUrl || '/wp-admin/admin-ajax.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: fd.toString(),
                credentials: 'same-origin'
            }).then(r => r.json()).then(res => {
                if (res && res.success) {
                    cdCouponFb.textContent = res.data.message || 'Coupon applied!';
                    renderCartDrawer(res.data);
                } else {
                    cdCouponFb.className = 'dd-cd-coupon-fb is-error';
                    cdCouponFb.textContent = (res && res.data && res.data.message) || 'Invalid coupon.';
                }
            });
        });

        // Checkout Button -> Show Mobile OTP gate ONLY when NOT logged in!
        document.getElementById('dd-cd-checkout-btn')?.addEventListener('click', () => {
            if (cfgGlobal.isLoggedIn) {
                const gl = document.getElementById('dd-global-loader');
                if (gl) gl.hidden = false;
                window.location.href = cfgGlobal.checkoutUrl || '/checkout/';
            } else {
                cdGate.hidden = false;
                cdPhoneForm.hidden = false;
                cdOtpForm.hidden = true;
                setTimeout(() => cdPhoneInp?.focus(), 60);
            }
        });
        document.getElementById('dd-cd-gate-close')?.addEventListener('click', () => { cdGate.hidden = true; });

        const cdOtpCtrl = bindOtpBoxes(document.getElementById('dd-cd-otp-boxes'), code => verifyDrawerOtp(code));

        function triggerDrawerOtp(phone) {
            requestDemoOtp(phone).then(res => {
                if (res && res.success) {
                    cdCurrentPhone = phone;
                    document.getElementById('dd-cd-otp-phone').textContent = '+91 ' + phone;
                    document.getElementById('dd-cd-demo-otp-code').textContent = res.data.demo_otp;
                    cdPhoneForm.hidden = true;
                    cdOtpForm.hidden = false;
                    cdOtpCtrl.clear();
                    cdOtpCtrl.focusFirst();
                }
            });
        }
        cdPhoneInp?.addEventListener('input', () => {
            cdPhoneInp.value = cdPhoneInp.value.replace(/\D/g, '').slice(0, 10);
            if (/^[6-9]\d{9}$/.test(cdPhoneInp.value)) triggerDrawerOtp(cdPhoneInp.value);
        });
        cdPhoneForm?.addEventListener('submit', e => {
            e.preventDefault();
            const ph = (cdPhoneInp.value || '').replace(/\D/g, '');
            if (!/^[6-9]\d{9}$/.test(ph)) {
                document.getElementById('dd-cd-phone-fb').textContent = 'Enter a valid 10-digit mobile number.';
                document.getElementById('dd-cd-phone-fb').className = 'dd-lm-feedback is-error';
                return;
            }
            triggerDrawerOtp(ph);
        });
        function verifyDrawerOtp(code) {
            const fd = new URLSearchParams({ action: 'dd_modal_mobile_login', nonce: cfgGlobal.nonce || '', phone: cdCurrentPhone, otp: code });
            fetch(cfgGlobal.ajaxUrl || '/wp-admin/admin-ajax.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: fd.toString(),
                credentials: 'same-origin'
            }).then(r => r.json()).then(res => {
                if (res && res.success) {
                    window.location.href = cfgGlobal.checkoutUrl || '/checkout/';
                } else {
                    const fb = document.getElementById('dd-cd-otp-fb');
                    fb.className = 'dd-lm-feedback is-error';
                    fb.textContent = (res && res.data && res.data.message) || 'Incorrect OTP.';
                    cdOtpCtrl.clear();
                    cdOtpCtrl.focusFirst();
                }
            });
        }
        cdOtpForm?.addEventListener('submit', e => {
            e.preventDefault();
            verifyDrawerOtp(cdOtpCtrl.getValue());
        });

        // Auto-open bag when an item is added via WooCommerce AJAX
        if (window.jQuery) {
            window.jQuery(document.body).on('added_to_cart', () => openCartDrawer());
        }
    }

    // 5. Ultra-Transparent Animated Global Loader (Menu, Logo, My Account, Search, Checkout & Page Refresh)
    const globalLoader = document.getElementById('dd-global-loader');
    if (globalLoader) {
        function showGlobalLoader() { globalLoader.hidden = false; }
        document.addEventListener('click', e => {
            const link = e.target.closest('.dd-nav a, .amz-drawer-list a, .dd-cat-card, .checkout-button, .dd-brand, .dd-footer-brand, .dd-acct-link');
            if (!link) return;
            const href = link.getAttribute('href') || '';
            if (!href || href.startsWith('#') || href.startsWith('javascript:') || link.hasAttribute('data-dd-open-login') || link.target === '_blank' || e.ctrlKey || e.metaKey || e.shiftKey) return;
            if (href === window.location.href) {
                showGlobalLoader();
                return;
            }
            showGlobalLoader();
        });
        document.querySelector('.dd-search-form')?.addEventListener('submit', () => {
            showGlobalLoader();
        });
        window.addEventListener('beforeunload', () => {
            showGlobalLoader();
        });
        window.addEventListener('pageshow', () => { globalLoader.hidden = true; });
    }

    // 6. Wire Empty State "Clear All Filters" button to AJAX loader
    document.addEventListener('click', e => {
        const btn = e.target.closest('.dd-empty-reset-btn');
        if (!btn) return;
        const shopSide = document.querySelector('.dd-shop-sidebar');
        if (shopSide) {
            e.preventDefault();
            window.location.href = btn.href;
        }
    });

    // 7. Mandatory Mobile OTP Gate on direct /checkout/ page (with Close button)
    const cmg = document.getElementById('dd-chk-mobile-gate');
    if (cmg) {
        const closeCmg = () => { cmg.style.display = 'none'; cmg.hidden = true; };
        document.getElementById('dd-cmg-close')?.addEventListener('click', closeCmg);
        document.getElementById('dd-cmg-backdrop')?.addEventListener('click', closeCmg);
        document.addEventListener('keydown', e => { if (e.key === 'Escape' && !cmg.hidden) closeCmg(); });
        const pForm = document.getElementById('dd-cmg-phone-form');
        const oForm = document.getElementById('dd-cmg-otp-form');
        const pInp  = document.getElementById('dd-cmg-phone');
        let cPhone = '';
        const cOtpCtrl = bindOtpBoxes(document.getElementById('dd-cmg-otp-boxes'), code => verifyCmgOtp(code));

        function sendCmgOtp(ph) {
            requestDemoOtp(ph).then(res => {
                if (res && res.success) {
                    cPhone = ph;
                    document.getElementById('dd-cmg-otp-phone').textContent = '+91 ' + ph;
                    document.getElementById('dd-cmg-demo-otp-code').textContent = res.data.demo_otp;
                    pForm.hidden = true;
                    oForm.hidden = false;
                    cOtpCtrl.clear();
                    cOtpCtrl.focusFirst();
                }
            });
        }
        pInp?.addEventListener('input', () => {
            pInp.value = pInp.value.replace(/\D/g, '').slice(0, 10);
            if (/^[6-9]\d{9}$/.test(pInp.value)) sendCmgOtp(pInp.value);
        });
        pForm?.addEventListener('submit', e => {
            e.preventDefault();
            const ph = (pInp.value || '').replace(/\D/g, '');
            if (!/^[6-9]\d{9}$/.test(ph)) {
                const fb = document.getElementById('dd-cmg-phone-fb');
                fb.className = 'dd-lm-feedback is-error';
                fb.textContent = 'Enter a valid 10-digit Indian mobile number.';
                return;
            }
            sendCmgOtp(ph);
        });
        function verifyCmgOtp(code) {
            const fd = new URLSearchParams({ action: 'dd_modal_mobile_login', nonce: cfgGlobal.nonce || '', phone: cPhone, otp: code });
            fetch(cfgGlobal.ajaxUrl || '/wp-admin/admin-ajax.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: fd.toString(),
                credentials: 'same-origin'
            }).then(r => r.json()).then(res => {
                if (res && res.success) {
                    window.location.reload();
                } else {
                    const fb = document.getElementById('dd-cmg-otp-fb');
                    fb.className = 'dd-lm-feedback is-error';
                    fb.textContent = (res && res.data && res.data.message) || 'Incorrect OTP.';
                    cOtpCtrl.clear();
                    cOtpCtrl.focusFirst();
                }
            });
        }
        oForm?.addEventListener('submit', e => {
            e.preventDefault();
            verifyCmgOtp(cOtpCtrl.getValue());
        });
    }

    // 8. Smart Confirm Email Address Form on My Account -> My Orders
    const ceForm = document.getElementById('dd-confirm-email-form');
    if (ceForm) {
        ceForm.addEventListener('submit', e => {
            e.preventDefault();
            const em = (document.getElementById('dd-ce-input').value || '').trim();
            const fb = document.getElementById('dd-ce-fb');
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(em)) {
                fb.className = 'dd-lm-feedback is-error';
                fb.textContent = 'Please enter a valid email address.';
                return;
            }
            fb.className = 'dd-lm-feedback';
            fb.textContent = 'Saving...';
            const fd = new URLSearchParams({ action: 'dd_confirm_customer_email', nonce: cfgGlobal.nonce || '', email: em });
            fetch(cfgGlobal.ajaxUrl || '/wp-admin/admin-ajax.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: fd.toString(),
                credentials: 'same-origin'
            }).then(r => r.json()).then(res => {
                if (res && res.success) {
                    fb.className = 'dd-lm-feedback is-success';
                    fb.textContent = res.data.message || 'Email saved!';
                    setTimeout(() => document.getElementById('dd-confirm-email-card')?.remove(), 900);
                } else {
                    fb.className = 'dd-lm-feedback is-error';
                    fb.textContent = (res && res.data && res.data.message) || 'Could not save email.';
                }
            });
        });
    }
    // 9. Logged-In Header Account Dropdown Submenu (My Account & Sign Out)
    const acctDdTrig = document.getElementById('dd-acct-dd-trigger');
    const acctDdMenu = document.getElementById('dd-acct-dd-menu');
    if (acctDdTrig && acctDdMenu) {
        acctDdTrig.addEventListener('click', e => {
            e.stopPropagation();
            const isOpen = !acctDdMenu.hidden;
            acctDdMenu.hidden = isOpen;
            acctDdTrig.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
        });
        document.addEventListener('click', e => {
            if (!acctDdMenu.hidden && !e.target.closest('#dd-acct-dd-wrap')) {
                acctDdMenu.hidden = true;
                acctDdTrig.setAttribute('aria-expanded', 'false');
            }
        });
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape' && !acctDdMenu.hidden) {
                acctDdMenu.hidden = true;
                acctDdTrig.setAttribute('aria-expanded', 'false');
            }
        });
    }
    // 10. Global Delegated Hover Gallery Slider (Survives AJAX filter reloads on Shop & Home)
    (function () {
        if (window._ddFaDelegatedBound) return;
        window._ddFaDelegatedBound = true;
        let activeCard = null;
        let activeTimer = null;
        let activeIdx = 0;
        let activeImgs = [];

        function getImgs(card) {
            if (card._ddImgs) return card._ddImgs;
            try { card._ddImgs = JSON.parse(card.dataset.images || '[]'); } catch (e) { card._ddImgs = []; }
            if (card._ddImgs.length > 1) {
                card._ddImgs.forEach((src, i) => {
                    if (i === 0 || !src) return;
                    const pre = new Image();
                    pre.src = src;
                });
            }
            return card._ddImgs;
        }

        function showSlide(card, imgs, idx) {
            const imgEl = card.querySelector('.dd-fa-img');
            const dots = card.querySelectorAll('.dd-fa-dot');
            if (imgEl && imgs[idx]) imgEl.src = imgs[idx];
            dots.forEach((d, k) => d.classList.toggle('is-active', k === (idx % Math.max(1, dots.length))));
        }

        function stopActive() {
            if (activeTimer) { clearInterval(activeTimer); activeTimer = null; }
            if (activeCard && activeImgs.length > 1) {
                showSlide(activeCard, activeImgs, 0);
            }
            activeCard = null;
            activeIdx = 0;
            activeImgs = [];
        }

        document.addEventListener('mouseover', (e) => {
            const card = e.target.closest ? e.target.closest('.dd-fa-card') : null;
            if (card === activeCard) return;
            stopActive();
            if (!card) return;
            const imgs = getImgs(card);
            if (imgs.length < 2) return;
            activeCard = card;
            activeImgs = imgs;
            activeIdx = 1 % imgs.length;
            showSlide(card, imgs, activeIdx);
            activeTimer = setInterval(() => {
                if (!activeCard || !document.body.contains(activeCard)) { stopActive(); return; }
                activeIdx = (activeIdx + 1) % activeImgs.length;
                showSlide(activeCard, activeImgs, activeIdx);
            }, 850);
        });

        document.addEventListener('mouseout', (e) => {
            if (!activeCard) return;
            const to = e.relatedTarget;
            if (to && activeCard.contains(to)) return;
            stopActive();
        });
    })();

    const faGrid = document.getElementById('dd-fa-bs-grid');
    if (faGrid) {

        const catBar = document.getElementById('dd-fa-cat-bar');
        const faSkel = document.getElementById('dd-fa-bs-skel');
        if (catBar && faSkel) {
            catBar.addEventListener('click', e => {
                const pill = e.target.closest('.dd-fa-cat-pill');
                if (!pill) return;
                const cat = pill.dataset.cat || 'all';
                catBar.querySelectorAll('.dd-fa-cat-pill').forEach(p => p.classList.remove('is-active'));
                pill.classList.add('is-active');

                faGrid.style.display = 'none';
                faSkel.hidden = false;

                setTimeout(() => {
                    faGrid.querySelectorAll('.dd-fa-card').forEach(card => {
                        const cats = (card.dataset.cats || '').split(',');
                        card.hidden = (cat !== 'all' && !cats.includes(cat));
                    });
                    faSkel.hidden = true;
                    faGrid.style.display = '';
                }, 280);
            });
        }
    }
    // 11. Testimonial Category Tabs (Chocolates | Cheesecakes)
    const tTabsWrap = document.getElementById('dd-testi-tabs');
    if (tTabsWrap) {
        const allSlides = Array.from(document.querySelectorAll('#dd-testi-track .dd-testi-slide'));
        const tTrackEl = document.getElementById('dd-testi-track');
        function applyTestiTab(cat) {
            allSlides.forEach(s => {
                s.classList.toggle('is-filtered-out', s.dataset.tcat !== cat);
            });
            if (tTrackEl) tTrackEl.style.transform = 'translateX(0)';
        }
        tTabsWrap.addEventListener('click', e => {
            const btn = e.target.closest('.dd-testi-tab');
            if (!btn) return;
            tTabsWrap.querySelectorAll('.dd-testi-tab').forEach(b => b.classList.remove('is-active'));
            btn.classList.add('is-active');
            applyTestiTab(btn.dataset.tcat || 'chocolate');
        });
        applyTestiTab('chocolate');
    }
})();
