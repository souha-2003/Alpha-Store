<?php
return [
    [
    "title"=> "Dashboard",
    "icon"=> "nav-icon fas fa-tachometer-alt",
    "route" => "dashboard.index",
    ],

    [
    "title"=> "Categories",
    "icon"=> "nav-icon fas fa-list",
    "route"=> "dashboard.categories.index",
    "badge"=>"new",
    ],
    [
    "title"=> "Stores",
    "icon"=> "nav-icon fas fa-store",
    "route"=> "dashboard.stores.index",
    "badge"=>"new",
    ],
    [
    "title"=> "Products",
    "icon"=> "nav-icon fas fa-box",
    "route"=> "dashboard.products.index",
    "badge"=>"new",
    ],
    [
    "title"=> "Two Factor Auth",
    "icon"=> "nav-icon fas fa-shield-alt",
    "route"=> "dashboard.2fa",
    ],

    [
    "title"=> "Roles",
    "icon"=> "nav-icon fas fa-shield-alt",
    "route"=> "role-permession.roles.index",
    ],
    [
    "title"=> "Admins",
    "icon"=> "nav-icon fas fa-user-secret",
    "route"=> "dashboard.admins.index",
    ],
];

