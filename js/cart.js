/**
 * Cart page — AJAX quantity updates & removal
 */
(function () {
    const cartList = document.getElementById('cartList');
    if (!cartList) return;

    let discountPercent = 0;

    const subtotalEl = document.getElementById('subtotalDisplay');
    const totalEl = document.getElementById('totalDisplay');
    const discountRow = document.getElementById('discountRow');
    const discountDisplay = document.getElementById('discountDisplay');
    const cartMeta = document.getElementById('cartMeta');
    const promoBtn = document.getElementById('applyPromo');
    const clearBtn = document.getElementById('clearCartBtn');

    function formatMoney(n) {
        return Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ') + ' ₴';
    }

    function updateTotals(subtotal) {
        const discount = subtotal * (discountPercent / 100);
        const total = Math.max(0, subtotal - discount);

        if (subtotalEl) subtotalEl.textContent = formatMoney(subtotal);
        if (totalEl) {
            totalEl.innerHTML = formatMoney(total).replace(' ₴', '') + ' <span>₴</span>';
        }
        if (discountRow && discountDisplay) {
            if (discountPercent > 0) {
                discountRow.hidden = false;
                discountDisplay.textContent = '−' + formatMoney(discount).replace(' ₴', '') + ' ₴';
            } else {
                discountRow.hidden = true;
            }
        }
    }

    function updateMeta(count) {
        if (!cartMeta) return;
        let word = 'товарів';
        if (count === 1) word = 'товар';
        else if (count > 1 && count < 5) word = 'товари';
        cartMeta.textContent = count + ' ' + word;
    }

    function updateHeaderCount(count) {
        if (typeof updateCartCount === 'function') {
            updateCartCount(count);
        }
    }

    async function apiCall(action, productId, quantity) {
        const body = { action };
        if (action !== 'clear') body.product_id = productId;
        if (quantity !== undefined) body.quantity = quantity;

        const res = await fetch('php/cart_api.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(body),
        });
        return res.json();
    }

    function getLineEl(productId) {
        return cartList.querySelector(`.cart-line[data-product-id="${productId}"]`);
    }

    function syncLineFromData(lineEl, item) {
        lineEl.querySelector('.qty-value').textContent = item.quantity;
        lineEl.querySelector('.cart-line__total').textContent = formatMoney(item.line_total);
        const plus = lineEl.querySelector('.qty-btn--plus');
        if (plus) plus.disabled = item.quantity >= item.max;
        const minus = lineEl.querySelector('.qty-btn--minus');
        if (minus) minus.disabled = item.quantity <= 1;
    }

    async function setQuantity(productId, quantity) {
        const lineEl = getLineEl(productId);
        if (!lineEl) return;

        lineEl.classList.add('is-loading');

        try {
            const data = await apiCall('update', productId, quantity);

            if (!data.success) {
                if (typeof showNotification === 'function') {
                    showNotification(data.message || 'Помилка', 'error');
                }
                return;
            }

            if (data.is_empty) {
                window.location.reload();
                return;
            }

            const item = data.items.find((i) => i.id === productId);
            if (item) {
                syncLineFromData(lineEl, item);
            } else {
                lineEl.classList.add('is-removing');
                setTimeout(() => lineEl.remove(), 250);
            }

            updateTotals(data.subtotal);
            updateMeta(data.cart_count);
            updateHeaderCount(data.cart_count);
        } catch (e) {
            console.error(e);
            if (typeof showNotification === 'function') {
                showNotification('Помилка зʼєднання', 'error');
            }
        } finally {
            lineEl.classList.remove('is-loading');
        }
    }

    async function removeItem(productId) {
        const lineEl = getLineEl(productId);
        if (!lineEl) return;

        lineEl.classList.add('is-loading');

        try {
            const data = await apiCall('remove', productId);

            if (!data.success) return;

            if (data.is_empty) {
                window.location.reload();
                return;
            }

            lineEl.classList.add('is-removing');
            setTimeout(() => {
                lineEl.remove();
                updateTotals(data.subtotal);
                updateMeta(data.cart_count);
                updateHeaderCount(data.cart_count);
            }, 250);
        } catch (e) {
            console.error(e);
        }
    }

    cartList.addEventListener('click', (e) => {
        const line = e.target.closest('.cart-line');
        if (!line) return;

        const productId = parseInt(line.dataset.productId, 10);
        const max = parseInt(line.dataset.max, 10) || 99;
        const qtyEl = line.querySelector('.qty-value');
        let qty = parseInt(qtyEl.textContent, 10) || 1;

        if (e.target.closest('.qty-btn--plus')) {
            if (qty < max) setQuantity(productId, qty + 1);
            return;
        }

        if (e.target.closest('.qty-btn--minus')) {
            if (qty > 1) {
                setQuantity(productId, qty - 1);
            } else {
                removeItem(productId);
            }
            return;
        }

        if (e.target.closest('.cart-line__remove')) {
            removeItem(productId);
        }
    });

    cartList.querySelectorAll('.cart-line').forEach((line) => {
        const qty = parseInt(line.querySelector('.qty-value').textContent, 10);
        const max = parseInt(line.dataset.max, 10);
        const plus = line.querySelector('.qty-btn--plus');
        const minus = line.querySelector('.qty-btn--minus');
        if (plus) plus.disabled = qty >= max;
        if (minus) minus.disabled = false;
    });

    if (promoBtn) {
        promoBtn.addEventListener('click', () => {
            const code = document.getElementById('promoCode')?.value.trim().toLowerCase();
            if (code === 'velcro10') {
                discountPercent = 10;
                const sub = parseFloat(
                    subtotalEl?.textContent.replace(/[^\d]/g, '') || '0'
                );
                updateTotals(sub);
                if (typeof showNotification === 'function') {
                    showNotification('Промокод −10% застосовано', 'success');
                }
            } else if (code) {
                discountPercent = 0;
                const sub = parseFloat(
                    subtotalEl?.textContent.replace(/[^\d]/g, '') || '0'
                );
                updateTotals(sub);
                if (typeof showNotification === 'function') {
                    showNotification('Невірний промокод', 'error');
                }
            }
        });
    }

    if (clearBtn) {
        clearBtn.addEventListener('click', async () => {
            if (!confirm('Очистити кошик?')) return;
            try {
                const data = await apiCall('clear');
                if (data.success) window.location.reload();
            } catch (e) {
                console.error(e);
            }
        });
    }
})();
