<?php
/**
 * Картка товару — єдиний компонент для головної та каталогу.
 *
 * @var array  $product   Рядок з БД (id, name, description, price, image, category, stock)
 * @var string $variant   'home' | 'catalog'
 */
$variant = $variant ?? 'home';
$product = $product ?? [];
$productId = (int)($product['id'] ?? 0);

if ($variant === 'catalog') {
    $ageGroup = productAgeGroup($product['category'] ?? '');
    $material = productMaterial($product['category'] ?? '');
    $stockClass = stockStatusClass((int)($product['stock'] ?? 0));
}
?>
<article class="product-card product-card--<?php echo $variant === 'catalog' ? 'catalog' : 'compact'; ?> flex flex-col justify-between"
    <?php if ($variant === 'catalog'): ?>
    data-age="<?php echo htmlspecialchars($ageGroup); ?>"
    data-material="<?php echo htmlspecialchars($material); ?>"
    <?php endif; ?>>
    <div class="product-card__media">
        <div class="product-image">
            <img src="images/<?php echo htmlspecialchars($product['image'] ?? ''); ?>"
                 alt="<?php echo htmlspecialchars($product['name'] ?? ''); ?>">
            <button type="button" class="favorite-btn"
                    onclick="toggleFavorite(<?php echo $productId; ?>, this)"
                    aria-label="Додати в обране">
                <svg class="heart-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                    <path d="M12 20.5l-1.45-1.32C5.4 14.36 2 11.28 2 7.5A4.5 4.5 0 0 1 6.5 3c2.09 0 3.09 1.24 3.5 2.09C10.41 4.24 11.41 3 13.5 3A4.5 4.5 0 0 1 18 7.5c0 3.78-3.4 6.86-8.55 11.68L12 20.5z"/>
                </svg>
            </button>
        </div>
    </div>

    <div class="product-card__body product-info">
        <?php if ($variant === 'catalog'): ?>
        <span class="product-category-pill"><?php echo htmlspecialchars($product['category'] ?? ''); ?></span>
        <?php else: ?>
        <span class="product-category-tag"><?php echo htmlspecialchars($product['category'] ?? ''); ?></span>
        <?php endif; ?>

        <h3 class="product-card__title"><?php echo htmlspecialchars($product['name'] ?? ''); ?></h3>

        <?php if ($variant === 'catalog'): ?>
        <p class="product-description"><?php echo htmlspecialchars($product['description'] ?? ''); ?></p>
        <span class="product-stock <?php echo $stockClass; ?>"><?php echo stockStatusLabel((int)($product['stock'] ?? 0)); ?></span>
        <?php endif; ?>

        <div class="product-card__actions<?php echo $variant === 'catalog' ? ' product-price-row' : ' product-card-footer'; ?>">
            <span class="price"><?php echo number_format((float)($product['price'] ?? 0), 0, '.', ' '); ?> <small>грн</small></span>
            <?php if ($variant === 'catalog'): ?>
            <button type="button" class="btn-add-cart-styled" onclick="addToCart(<?php echo $productId; ?>)">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M6 6h15l-1.5 9H8L6 6z"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/>
                </svg>
                <span>Додати в кошик</span>
            </button>
            <?php else: ?>
            <button type="button" class="btn-buy" onclick="addToCart(<?php echo $productId; ?>)" aria-label="Купити">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M6 6h15l-1.5 9H8L6 6z"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/>
                </svg>
                <span>Купити</span>
            </button>
            <?php endif; ?>
        </div>
    </div>
</article>
