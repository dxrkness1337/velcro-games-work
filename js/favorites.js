/**
 * Favorites page — remove with fade-out, dynamic empty state
 */
(function () {
    const grid = document.getElementById('wishlistGrid');
    if (!grid) return;

    const metaEl = document.querySelector('.favorites-page-head__meta');
    const emptyDynamic = document.getElementById('favoritesEmptyDynamic');

    function pluralize(n) {
        if (n === 1) return 'товар';
        if (n > 1 && n < 5) return 'товари';
        return 'товарів';
    }

    function updateMeta() {
        const n = grid.querySelectorAll('.wishlist-card:not(.is-removing)').length;
        if (metaEl) {
            metaEl.textContent = n > 0 ? n + ' ' + pluralize(n) : 'Ваші улюблені товари';
        }
    }

    function showEmptyState() {
        if (emptyDynamic) {
            emptyDynamic.hidden = false;
            emptyDynamic.classList.remove('favorites-empty--hidden');
        }
        grid.style.display = 'none';
        updateMeta();
    }

    grid.addEventListener('click', (e) => {
        const heart = e.target.closest('.wishlist-card__heart');
        if (!heart) return;

        e.preventDefault();
        e.stopPropagation();

        const card = heart.closest('.wishlist-card');
        const productId = parseInt(heart.dataset.productId, 10);
        if (!card || !productId) return;

        fetch('php/toggle_favorite.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ product_id: productId }),
        })
            .then((r) => r.json())
            .then((data) => {
                if (!data.success) {
                    if (typeof showNotification === 'function') {
                        showNotification(data.message || 'Помилка', 'error');
                    }
                    return;
                }

                if (!data.is_favorite) {
                    card.classList.add('is-removing');
                    if (typeof showNotification === 'function') {
                        showNotification('Видалено з обраного', 'success');
                    }
                    setTimeout(() => {
                        card.remove();
                        const remaining = grid.querySelectorAll('.wishlist-card').length;
                        if (remaining === 0) {
                            showEmptyState();
                        } else {
                            updateMeta();
                        }
                    }, 350);
                }
            })
            .catch((err) => {
                console.error(err);
                if (typeof showNotification === 'function') {
                    showNotification('Помилка зʼєднання', 'error');
                }
            });
    });
})();
