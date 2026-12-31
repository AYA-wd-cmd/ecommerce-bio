<?php

// Seul le compte avec cet email peut modifier les produits via l'API.
return [
    'email' => env('ADMIN_EMAIL'),
];