/**
 * Checkout page interactions
 */
(function () {
    const form = document.getElementById('orderForm');
    if (!form) return;

    const subtotalEl = document.getElementById('subtotalDisplay');
    const totalEl = document.getElementById('totalPrice');
    const deliveryDisplay = document.getElementById('deliveryDisplay');

    function formatMoney(n) {
        return Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ') + ' ₴';
    }

    function recalculate() {
        let subtotal = 0;
        document.querySelectorAll('.checkout-item').forEach((row) => {
            const price = parseFloat(row.dataset.price) || 0;
            const qtyInput = row.querySelector('input[name="quantity[]"]');
            const qty = parseInt(qtyInput?.value, 10) || 0;
            const line = price * qty;
            subtotal += line;

            const linePriceEl = row.querySelector('.checkout-item__line-price');
            if (linePriceEl) {
                linePriceEl.textContent = formatMoney(line);
            }

            const removeBtn = row.querySelector('.checkout-item__remove');
            if (removeBtn) {
                removeBtn.classList.toggle('is-hidden', qty > 0);
            }
        });

        if (subtotalEl) subtotalEl.textContent = formatMoney(subtotal);
        if (totalEl) {
            totalEl.innerHTML = formatMoney(subtotal).replace(' ₴', '') + ' <span>₴</span>';
        }

        const hasItems = subtotal > 0;
        const submitBtn = form.querySelector('.btn-checkout');
        if (submitBtn) submitBtn.disabled = !hasItems;
    }

    // Quantity controls
    form.addEventListener('click', (e) => {
        const minus = e.target.closest('.qty-btn--minus');
        const plus = e.target.closest('.qty-btn--plus');
        const remove = e.target.closest('.checkout-item__remove');

        if (minus || plus) {
            const item = (minus || plus).closest('.checkout-item');
            const input = item.querySelector('input[name="quantity[]"]');
            const valueEl = item.querySelector('.qty-value');
            const max = parseInt(plus?.dataset.max || item.querySelector('.qty-btn--plus')?.dataset.max, 10) || 99;
            let val = parseInt(input.value, 10) || 0;

            if (minus) val = Math.max(0, val - 1);
            if (plus) val = Math.min(max, val + 1);

            input.value = val;
            if (valueEl) valueEl.textContent = val;
            recalculate();
        }

        if (remove) {
            const item = remove.closest('.checkout-item');
            const input = item.querySelector('input[name="quantity[]"]');
            const valueEl = item.querySelector('.qty-value');
            input.value = 0;
            if (valueEl) valueEl.textContent = '0';
            recalculate();
        }
    });

    // Delivery tabs
    const deliveryTabs = document.querySelectorAll('.delivery-tab');
    const deliveryInput = document.getElementById('delivery_type');
    const deliveryPanel = document.getElementById('deliveryPanel');
    const pickupPanel = document.getElementById('pickupPanel');

    deliveryTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            deliveryTabs.forEach((t) => {
                t.classList.remove('is-active');
                t.setAttribute('aria-selected', 'false');
            });
            tab.classList.add('is-active');
            tab.setAttribute('aria-selected', 'true');

            const type = tab.dataset.delivery;
            if (deliveryInput) deliveryInput.value = type;

            if (deliveryPanel && pickupPanel) {
                deliveryPanel.classList.toggle('is-hidden', type !== 'delivery');
                pickupPanel.classList.toggle('is-hidden', type !== 'pickup');
            }

            if (deliveryDisplay) {
                deliveryDisplay.textContent = type === 'pickup' ? 'Безкоштовно' : 'За тарифами';
            }
        });
    });

    // Time chips visual state
    document.querySelectorAll('.time-chip').forEach((chip) => {
        const radio = chip.querySelector('input[type="radio"]');
        const sync = () => {
            document.querySelectorAll('.time-chip').forEach((c) => c.classList.remove('is-active'));
            if (radio.checked) chip.classList.add('is-active');
        };
        radio.addEventListener('change', sync);
        sync();
    });

    // Payment options visual state
    document.querySelectorAll('.payment-option').forEach((opt) => {
        const radio = opt.querySelector('input[type="radio"]');
        const sync = () => {
            document.querySelectorAll('.payment-option').forEach((o) => o.classList.remove('is-active'));
            if (radio.checked) opt.classList.add('is-active');
        };
        radio.addEventListener('change', sync);
        sync();
    });

    // Promo (demo)
    const applyPromo = document.getElementById('applyPromo');
    if (applyPromo) {
        applyPromo.addEventListener('click', () => {
            const code = document.getElementById('promo_code')?.value.trim();
            if (code.toLowerCase() === 'velcro10') {
                if (typeof showNotification === 'function') {
                    showNotification('Промокод застосовано (−10%)', 'success');
                }
            } else if (code) {
                if (typeof showNotification === 'function') {
                    showNotification('Невірний промокод', 'error');
                }
            }
        });
    }

    recalculate();
})();
