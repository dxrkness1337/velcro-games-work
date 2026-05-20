<?php $themeToggleExtraClass = $themeToggleExtraClass ?? ''; ?>
<button type="button" class="theme-toggle nav-icon<?php echo $themeToggleExtraClass !== '' ? ' ' . htmlspecialchars($themeToggleExtraClass) : ''; ?>" data-theme-toggle aria-pressed="false" aria-label="Увімкнути темну тему">
    <span class="theme-toggle__icon" aria-hidden="true">
        <span class="theme-toggle__sun is-active">
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="12" cy="12" r="5" fill="#FCD34D" stroke="#F59E0B" stroke-width="1.25"/>
                <path d="M12 2v2M12 20v2M4.2 4.2l1.4 1.4M18.4 18.4l1.4 1.4M2 12h2M20 12h2M4.2 19.8l1.4-1.4M18.4 5.6l1.4-1.4" stroke="#F59E0B" stroke-width="1.5" stroke-linecap="round"/>
                <circle cx="9" cy="10" r="0.8" fill="#FEF3C7"/>
                <path d="M10 13.5q1.5 1 2.5 0" stroke="#92400E" stroke-width="0.6" stroke-linecap="round" fill="none"/>
            </svg>
        </span>
        <span class="theme-toggle__moon">
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M14 4.5a6.5 6.5 0 1 0 5.5 10.2 5.5 5.5 0 0 1-5.5-10.2z" fill="#E8D5A3" stroke="#C4A574" stroke-width="1.1"/>
                <path d="M6 5c.5 1.2-.2 2.5-1.2 3" stroke="#9CA3AF" stroke-width="0.8" stroke-linecap="round" opacity="0.7"/>
                <circle cx="17" cy="7" r="0.6" fill="#FDE68A" opacity="0.9"/>
                <circle cx="19" cy="10" r="0.4" fill="#FDE68A" opacity="0.7"/>
            </svg>
        </span>
    </span>
</button>
