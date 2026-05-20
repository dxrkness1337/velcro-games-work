<?php

function adminOrderStatusLabel(string $status): string
{
    $map = [
        'pending' => 'Очікує',
        'processing' => 'В обробці',
        'completed' => 'Виконано',
        'cancelled' => 'Скасовано',
    ];
    return $map[$status] ?? $status;
}

function adminFormatMoney(float $amount): string
{
    return number_format($amount, 2, '.', ' ');
}
