<?php

return [

    'models' => [

        /*
         * When using the "HasRoles" trait from this package, we need to know which
         * Eloquent model should be used to retrieve your permissions. Of course, it
         * is often just the "Permission" model but you may use whatever you like.
         *
         * The model you want to use as a Permission model needs to implement the
         * `Spatie\Permission\Contracts\Permission` contract.
         */

        'permission' => Spatie\Permission\Models\Permission::class,

        /*
         * When using the "HasRoles" trait from this package, we need to know which
         * Eloquent model should be used to retrieve your roles. Of course, it
         * is often just the "Role" model but you may use whatever you like.
         *
         * The model you want to use as a Role model needs to implement the
         * `Spatie\Permission\Contracts\Role` contract.
         */

        'role' => Spatie\Permission\Models\Role::class,

    ],

    'table_names' => [

        /*
         * When using the "HasRoles" trait from this package, we need to know which
         * table should be used to retrieve your roles. We have chosen a basic
         * default value but you may easily change it to any table you like.
         */

        'roles' => 'roles',

        /*
         * When using the "HasRoles" trait from this package, we need to know which
         * table should be used to retrieve your permissions. We have chosen a basic
         * default value but you may easily change it to any table you like.
         */

        'permissions' => 'permissions',

        /*
         * When using the "HasRoles" trait from this package, we need to know which
         * table should be used to retrieve your models' relationships. We have chosen a
         * basic default value but you may easily change it to any table you like.
         */

        'model_has_permissions' => 'model_has_permissions',

        /*
         * When using the "HasRoles" trait from this package, we need to know which
         * table should be used to retrieve your models' relationships. We have chosen a
         * basic default value but you may easily change it to any table you like.
         */

        'model_has_roles' => 'model_has_roles',

        /*
         * When using the "HasRoles" trait from this package, we need to know which
         * table should be used to retrieve your roles' relationships. We have chosen a
         * basic default value but you may easily change it to any table you like.
         */

        'role_has_permissions' => 'role_has_permissions',
    ],

    'column_names' => [
        /*
         * Change this if you want to name the related model primary key other than
         * `model_id`.
         *
         * For example, this would be nice if your related model's local key is
         * `user_id` instead of `model_id`.
         */

        'model_morph_key' => 'model_id',
    ],

    /*
     * When set to true, the required permission/role will be checked before
     * running any of the Gate::allows() or Gate::denies() methods.
     */

    'cache' => [

        /*
         * When set to true, the required permission/role will be checked before
         * running any of the Gate::allows() or Gate::denies() methods.
         */

        'enabled' => true,

        /*
         * The cache store to use.
         */

        'store' => 'default',

        /*
         * The cache key to use.
         */

        'key' => 'spatie.permission.cache',

        /*
         * The cache time to live in seconds.
         */

        'ttl' => 60 * 60,
    ],

    /*
     * By default all permissions will be cached for 60 minutes to speed up performance.
     * When permissions or roles are updated the cache is flushed automatically.
     */

    'cache_expiration_time' => 60 * 60,

    /*
     * When set to true, the package will cache the roles and permissions for the
     * duration specified in the cache_expiration_time setting.
     */

    'cache_enabled' => true,

    /*
     * When set to true, the package will cache the roles and permissions for the
     * duration specified in the cache_expiration_time setting.
     */

    'cache_store' => 'default',

    /*
     * When set to true, the package will cache the roles and permissions for the
     * duration specified in the cache_expiration_time setting.
     */

    'cache_key' => 'spatie.permission.cache',
];