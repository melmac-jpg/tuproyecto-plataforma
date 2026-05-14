<?php

/**
 * This file is part of Entrust,
 * a role & permission management solution for Laravel.
 *
 * @license MIT
 * @package Zizaco\Entrust
 */

return [

    /*
    |--------------------------------------------------------------------------
    | Entrust Role Model
    |--------------------------------------------------------------------------
    |
    | This is the Role model used by Entrust to create correct relations.  Update
    | the role if it is in a different namespace.
    |
    */
    'role' => 'App\Rol',

    /*
    |--------------------------------------------------------------------------
    | Entrust Roles Table
    |--------------------------------------------------------------------------
    |
    | This is the roles table used by Entrust to save roles to the database.
    |
    */
    'roles_table' => 'seguridad.rol',

    /*
    |--------------------------------------------------------------------------
    | Entrust Permission Model
    |--------------------------------------------------------------------------
    |
    | This is the Permission model used by Entrust to create correct relations.
    | Update the permission if it is in a different namespace.
    |
    */
    'permission' => 'App\Permiso',

    /*
    |--------------------------------------------------------------------------
    | Entrust Permissions Table
    |--------------------------------------------------------------------------
    |
    | This is the permissions table used by Entrust to save permissions to the
    | database.
    |
    */
    'permissions_table' => 'seguridad.permiso',

    /*
    |--------------------------------------------------------------------------
    | Entrust permission_role Table
    |--------------------------------------------------------------------------
    |
    | This is the permission_role table used by Entrust to save relationship
    | between permissions and roles to the database.
    |
    */
    'permission_role_table' => 'seguridad.permiso_rol',

    /*
    |--------------------------------------------------------------------------
    | Entrust role_user Table
    |--------------------------------------------------------------------------
    |
    | This is the role_user table used by Entrust to save assigned roles to the
    | database.
    |
    */
    'role_user_table' => 'seguridad.rol_usuario',

    /*
    |--------------------------------------------------------------------------
    | Laravel Entrust User Model
    |--------------------------------------------------------------------------
    */
    'user_model' => 'App\Usuario',

    /*
    |--------------------------------------------------------------------------
    | Laravel Entrust Models
    |--------------------------------------------------------------------------
    */
    'models' => [
        'role'          => 'App\Rol',
        'permission'    => 'App\Permiso',
    ],

    /*
    |--------------------------------------------------------------------------
    | Laravel Entrust Tables
    |--------------------------------------------------------------------------
    */
    'tables' => [
        'roles'             => 'seguridad.rol',
        'permissions'       => 'seguridad.permiso',
        'role_user'         => 'seguridad.rol_usuario',
        'permission_role'   => 'seguridad.permiso_rol',
    ],

    /*
    |--------------------------------------------------------------------------
    | Laratrust Foreign Keys
    |--------------------------------------------------------------------------
    */
    'foreign_keys' => [
        'user' => 'user_id',
        'role' => 'role_id',
        'permission' => 'permission_id',
    ],
];
