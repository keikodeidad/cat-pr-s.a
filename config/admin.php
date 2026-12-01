<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Credencial inicial del administrador
    |--------------------------------------------------------------------------
    |
    | Valores utilizados únicamente por DatabaseSeeder. En producción deben
    | sobrescribirse en el entorno y cambiarse la contraseña tras el primer ingreso.
    |
    */

    'email' => env('ADMIN_EMAIL', 'admin@iestp.edu.pe'),

    'password' => env('ADMIN_PASSWORD', 'Admin12345!'),

];
