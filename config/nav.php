<?php

return [
    [
        'icon' => 'nav-icon fas fa-tachometer-alt',
        'route' => 'dashboard.dashboard',
        'title' => 'dashboard',
        'active' => 'dashboard.dashboard',
        'ability' => 'dashboard.view'
    ],
    [
        'icon' => 'far fa-circle nav-icon',
        'route' => 'dashboard.categories.index',
        'title' => 'Categories',
        'badge' => 'new',
        'active' => 'dashboard.categories.*',
        'ability' => 'categories.view',
        'admin_only' => true,
    ],
    [
        'icon' => 'nav-icon fas fa-tachometer-alt',
        'route' => 'dashboard.products.index',
        'title' => 'Products',
        'active' => 'dashboard.products.*',
        'ability' => 'products.view'

    ],
    [
        'icon' => 'fas fa-shopping-cart nav-icon', // أيقونة للطلبات
        'route' => 'dashboard.orders.index', // الرابط الجديد
        'title' => 'Orders',
        'active' => 'dashboard.orders.*',
        'ability' => 'orders.view'
    ],
    [
        'icon' => 'nav-icon fas fa-store-alt', // أيقونة محل/متجر
        'route' => 'dashboard.stores.edit',    // اسم الـ Route اللي حددناه في الكنترولر
        'title' => 'Store Settings',
        'active' => 'dashboard.stores.*',      // عشان الزرار ينور لما تضغط عليه
        'ability' => 'store.view',             // تأكدي أن البائع يملك هذه الصلاحية
    ],
];
