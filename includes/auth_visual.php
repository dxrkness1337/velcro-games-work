<?php
/** @var string $authVisualTagline */
$authVisualTagline = $authVisualTagline ?? 'Інтерактивні ігри на липучках для розвитку уваги, моторики та творчості ваших дітей';
?>
<aside class="auth-split__visual" aria-hidden="true">
    <img
        class="auth-split__visual-img"
        src="https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=1200&q=80"
        alt=""
        loading="lazy"
    >
    <div class="auth-split__visual-overlay"></div>
    <div class="auth-split__visual-content">
        <a href="index.php" class="auth-split__brand">Майстерня ігор</a>
        <p class="auth-split__tagline"><?php echo htmlspecialchars($authVisualTagline); ?></p>
        <ul class="auth-split__badges">
            <li>Ручна робота</li>
            <li>Безпечні матеріали</li>
            <li>Для дітей 2–10 років</li>
        </ul>
    </div>
</aside>
