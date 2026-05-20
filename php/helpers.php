<?php

function categoryIconSvg($category) {
    $icons = [
        'Спорт' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><circle cx="12" cy="12" r="9"/><path d="M6 12c2-4 10-4 12 0M12 3v18"/></svg>',
        'Навчання' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M4 19V6l8-3 8 3v13"/><path d="M12 9v10M4 6l8 3 8-3"/></svg>',
        'Розвиток' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M12 3a6 6 0 0 1 6 6c0 4-6 12-6 12S6 13 6 9a6 6 0 0 1 6-6z"/><circle cx="12" cy="9" r="2"/></svg>',
        'Творчість' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M12 3l1.5 4.5L18 9l-4.5 1.5L12 15l-1.5-4.5L6 9l4.5-1.5z"/><path d="M5 19h14"/></svg>',
        'Логіка' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>',
        'Для дітей' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><circle cx="12" cy="8" r="4"/><path d="M6 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/></svg>',
        'Конструктори' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M4 20V8l8-4 8 4v12"/><path d="M12 4v16"/></svg>',
    ];
    $default = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M21 16V8l-9-5-9 5v8l9 5 9-5z"/><path d="M12 3v18M3 8l9 5 9-5"/></svg>';
    return $icons[$category] ?? $default;
}

function categoryAllIconSvg() {
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>';
}

function productAgeGroup($category) {
    $map = [
        'Спорт' => '4-7',
        'Навчання' => '3-6',
        'Для дітей' => '2-5',
        'Конструктори' => '5-9',
        'Розвиток' => '3-7',
        'Творчість' => '4-8',
        'Логіка' => '5-10',
    ];
    return $map[$category] ?? '3-8';
}

function productMaterial($category) {
    return 'textile';
}

function stockStatusClass($stock) {
    if ($stock <= 0) {
        return 'stock-out';
    }
    if ($stock <= 5) {
        return 'stock-low';
    }
    return 'stock-in';
}

/** Умова SQL: товар не видалений (soft delete) */
function sqlProductActive(string $alias = ''): string
{
    $prefix = $alias !== '' ? $alias . '.' : '';
    return $prefix . 'is_deleted = 0';
}

function stockStatusLabel($stock) {
    if ($stock <= 0) {
        return 'Немає в наявності';
    }
    if ($stock <= 5) {
        return 'Закінчується · ' . $stock . ' шт.';
    }
    return 'В наявності · ' . $stock . ' шт.';
}
