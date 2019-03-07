<?php return array (
  'activitylog' => 
  array (
    'enabled' => true,
    'delete_records_older_than_days' => 365,
    'default_log_name' => 'platform',
    'default_auth_driver' => NULL,
    'subject_returns_soft_deleted_models' => false,
    'activity_model' => 'Spatie\\Activitylog\\Models\\Activity',
    'table_name' => 'bita.activity_log',
  ),
  'algolia' => 
  array (
    'id' => 'CDVN7BI554',
    'search_api_key' => 'd81d2ef2bb0c9fd5e4c87dad9666c1e9',
    'admin_api_key' => 'ae8a7667af680962dee72b0d3b47026a',
  ),
  'app' => 
  array (
    'name' => 'Plataforma COPO',
    'env' => 'local',
    'debug' => true,
    'url' => 'http://localhost',
    'timezone' => 'America/Bogota',
    'locale' => 'es',
    'fallback_locale' => 'es',
    'key' => 'tKki4v0PdDQolF0YFcotNPmtjPr3EZm8',
    'cipher' => 'AES-256-CBC',
    'log' => 'single',
    'log_level' => 'debug',
    'providers' => 
    array (
      0 => 'Illuminate\\Auth\\AuthServiceProvider',
      1 => 'Illuminate\\Broadcasting\\BroadcastServiceProvider',
      2 => 'Illuminate\\Bus\\BusServiceProvider',
      3 => 'Illuminate\\Cache\\CacheServiceProvider',
      4 => 'Illuminate\\Foundation\\Providers\\ConsoleSupportServiceProvider',
      5 => 'Illuminate\\Cookie\\CookieServiceProvider',
      6 => 'Illuminate\\Database\\DatabaseServiceProvider',
      7 => 'Illuminate\\Encryption\\EncryptionServiceProvider',
      8 => 'Illuminate\\Filesystem\\FilesystemServiceProvider',
      9 => 'Illuminate\\Foundation\\Providers\\FoundationServiceProvider',
      10 => 'Illuminate\\Hashing\\HashServiceProvider',
      11 => 'Illuminate\\Mail\\MailServiceProvider',
      12 => 'Illuminate\\Notifications\\NotificationServiceProvider',
      13 => 'Illuminate\\Pagination\\PaginationServiceProvider',
      14 => 'Illuminate\\Pipeline\\PipelineServiceProvider',
      15 => 'Illuminate\\Queue\\QueueServiceProvider',
      16 => 'Illuminate\\Redis\\RedisServiceProvider',
      17 => 'Illuminate\\Auth\\Passwords\\PasswordResetServiceProvider',
      18 => 'Illuminate\\Session\\SessionServiceProvider',
      19 => 'Illuminate\\Translation\\TranslationServiceProvider',
      20 => 'Illuminate\\Validation\\ValidationServiceProvider',
      21 => 'Illuminate\\View\\ViewServiceProvider',
      22 => 'App\\Providers\\AppServiceProvider',
      23 => 'App\\Providers\\AuthServiceProvider',
      24 => 'App\\Providers\\EventServiceProvider',
      25 => 'App\\Providers\\RouteServiceProvider',
      26 => 'App\\Providers\\PasswordResetServiceProvider',
      27 => 'App\\Providers\\ValidationServiceProvider',
      28 => 'App\\Providers\\PdfServiceProvider',
      29 => 'Collective\\Html\\HtmlServiceProvider',
      30 => 'Laravel\\Socialite\\SocialiteServiceProvider',
      31 => 'Intervention\\Image\\ImageServiceProvider',
      32 => 'Lord\\Laroute\\LarouteServiceProvider',
      33 => 'Aws\\Laravel\\AwsServiceProvider',
      34 => 'Zizaco\\Entrust\\EntrustServiceProvider',
      35 => 'Barryvdh\\DomPDF\\ServiceProvider',
      36 => 'Jenssegers\\Mongodb\\MongodbServiceProvider',
      37 => 'Laravel\\Cashier\\CashierServiceProvider',
      38 => 'Artisaninweb\\SoapWrapper\\ServiceProvider',
    ),
    'aliases' => 
    array (
      'App' => 'Illuminate\\Support\\Facades\\App',
      'Artisan' => 'Illuminate\\Support\\Facades\\Artisan',
      'Auth' => 'Illuminate\\Support\\Facades\\Auth',
      'Blade' => 'Illuminate\\Support\\Facades\\Blade',
      'Bus' => 'Illuminate\\Support\\Facades\\Bus',
      'Cache' => 'Illuminate\\Support\\Facades\\Cache',
      'Config' => 'Illuminate\\Support\\Facades\\Config',
      'Cookie' => 'Illuminate\\Support\\Facades\\Cookie',
      'Crypt' => 'Illuminate\\Support\\Facades\\Crypt',
      'DB' => 'Illuminate\\Support\\Facades\\DB',
      'Eloquent' => 'Illuminate\\Database\\Eloquent\\Model',
      'Event' => 'Illuminate\\Support\\Facades\\Event',
      'File' => 'Illuminate\\Support\\Facades\\File',
      'Gate' => 'Illuminate\\Support\\Facades\\Gate',
      'Hash' => 'Illuminate\\Support\\Facades\\Hash',
      'Input' => 'Illuminate\\Support\\Facades\\Input',
      'Inspiring' => 'Illuminate\\Foundation\\Inspiring',
      'Lang' => 'Illuminate\\Support\\Facades\\Lang',
      'Log' => 'Illuminate\\Support\\Facades\\Log',
      'Mail' => 'Illuminate\\Support\\Facades\\Mail',
      'Notification' => 'Illuminate\\Support\\Facades\\Notification',
      'Password' => 'Illuminate\\Support\\Facades\\Password',
      'Queue' => 'Illuminate\\Support\\Facades\\Queue',
      'Redirect' => 'Illuminate\\Support\\Facades\\Redirect',
      'Redis' => 'Illuminate\\Support\\Facades\\Redis',
      'Request' => 'Illuminate\\Support\\Facades\\Request',
      'Response' => 'Illuminate\\Support\\Facades\\Response',
      'Route' => 'Illuminate\\Support\\Facades\\Route',
      'Schema' => 'Illuminate\\Support\\Facades\\Schema',
      'Session' => 'Illuminate\\Support\\Facades\\Session',
      'Storage' => 'Illuminate\\Support\\Facades\\Storage',
      'URL' => 'Illuminate\\Support\\Facades\\URL',
      'Validator' => 'Illuminate\\Support\\Facades\\Validator',
      'View' => 'Illuminate\\Support\\Facades\\View',
      'Form' => 'Collective\\Html\\FormFacade',
      'HTML' => 'Collective\\Html\\HtmlFacade',
      'Socialite' => 'Laravel\\Socialite\\Facades\\Socialite',
      'Image' => 'Intervention\\Image\\Facades\\Image',
      'AWS' => 'Aws\\Laravel\\AwsFacade',
      'Entrust' => 'Zizaco\\Entrust\\EntrustFacade',
      'PDF' => 'Barryvdh\\DomPDF\\Facade',
      'SoapWrapper' => 'Artisaninweb\\SoapWrapper\\Facade',
    ),
  ),
  'auth' => 
  array (
    'defaults' => 
    array (
      'guard' => 'web',
      'passwords' => 'users',
    ),
    'guards' => 
    array (
      'web' => 
      array (
        'driver' => 'session',
        'provider' => 'users',
      ),
      'api' => 
      array (
        'driver' => 'token',
        'provider' => 'users',
      ),
    ),
    'providers' => 
    array (
      'users' => 
      array (
        'driver' => 'eloquent',
        'model' => 'App\\Usuario',
      ),
    ),
    'passwords' => 
    array (
      'users' => 
      array (
        'provider' => 'users',
        'email' => 'emails.auth.password',
        'table' => 'seguridad.password_resets',
        'expire' => 60,
      ),
    ),
  ),
  'aws' => 
  array (
    'region' => 'us-west-2',
    'version' => 'latest',
    'ua_append' => 
    array (
      0 => 'L5MOD/3.1.0',
    ),
    'credentials' => 
    array (
      'key' => 'AKIAIHA6MKLO5U7CECGA',
      'secret' => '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',
    ),
  ),
  'broadcasting' => 
  array (
    'default' => 'redis',
    'connections' => 
    array (
      'pusher' => 
      array (
        'driver' => 'pusher',
        'key' => NULL,
        'secret' => NULL,
        'app_id' => NULL,
      ),
      'redis' => 
      array (
        'driver' => 'redis',
        'connection' => 'default',
      ),
      'log' => 
      array (
        'driver' => 'log',
      ),
    ),
  ),
  'cache' => 
  array (
    'default' => 'array',
    'stores' => 
    array (
      'apc' => 
      array (
        'driver' => 'apc',
      ),
      'array' => 
      array (
        'driver' => 'array',
      ),
      'database' => 
      array (
        'driver' => 'database',
        'table' => 'cache',
        'connection' => NULL,
      ),
      'file' => 
      array (
        'driver' => 'file',
        'path' => '/Applications/XAMPP/xamppfiles/htdocs/plataforma/storage/framework/cache',
      ),
      'memcached' => 
      array (
        'driver' => 'memcached',
        'servers' => 
        array (
          0 => 
          array (
            'host' => '127.0.0.1',
            'port' => 11211,
            'weight' => 100,
          ),
        ),
      ),
      'redis' => 
      array (
        'driver' => 'redis',
        'connection' => 'default',
      ),
    ),
    'prefix' => 'cache_tp',
  ),
  'compile' => 
  array (
    'files' => 
    array (
    ),
    'providers' => 
    array (
    ),
  ),
  'database' => 
  array (
    'fetch' => 8,
    'default' => 'pgsql',
    'connections' => 
    array (
      'sqlite' => 
      array (
        'driver' => 'sqlite',
        'database' => '/Applications/XAMPP/xamppfiles/htdocs/plataforma/storage/database.sqlite',
        'prefix' => '',
      ),
      'mysql' => 
      array (
        'driver' => 'mysql',
        'host' => 'localhost',
        'database' => 'tuproyecto',
        'username' => 'tuproyecto',
        'password' => 'postupTupr0y3ct0!.co13',
        'charset' => 'utf8',
        'collation' => 'utf8_unicode_ci',
        'prefix' => '',
        'strict' => false,
      ),
      'pgsql' => 
      array (
        'driver' => 'pgsql',
        'host' => 'localhost',
        'database' => 'tuproyecto',
        'username' => 'tuproyecto',
        'password' => 'postupTupr0y3ct0!.co13',
        'charset' => 'utf8',
        'prefix' => '',
        'schema' => 'public',
      ),
      'sqlsrv' => 
      array (
        'driver' => 'sqlsrv',
        'host' => 'localhost',
        'database' => 'tuproyecto',
        'username' => 'tuproyecto',
        'password' => 'postupTupr0y3ct0!.co13',
        'charset' => 'utf8',
        'prefix' => '',
      ),
      'mongodb' => 
      array (
        'driver' => 'mongodb',
        'host' => 'localhost',
        'port' => '27017',
        'database' => 'tuproyecto',
        'username' => NULL,
        'password' => NULL,
        'options' => 
        array (
          'database' => 'tuproyecto',
        ),
      ),
    ),
    'migrations' => 'migrations',
    'redis' => 
    array (
      'cluster' => false,
      'default' => 
      array (
        'host' => 'localhost',
        'port' => 6379,
        'database' => 0,
      ),
    ),
  ),
  'dompdf' => 
  array (
    'show_warnings' => false,
    'orientation' => 'portrait',
    'defines' => 
    array (
      'DOMPDF_FONT_DIR' => '/Applications/XAMPP/xamppfiles/htdocs/plataforma/storage/fonts/',
      'DOMPDF_FONT_CACHE' => '/Applications/XAMPP/xamppfiles/htdocs/plataforma/storage/fonts/',
      'DOMPDF_TEMP_DIR' => '/Applications/XAMPP/xamppfiles/htdocs/plataforma/storage/temp/',
      'DOMPDF_CHROOT' => '/Applications/XAMPP/xamppfiles/htdocs/plataforma',
      'DOMPDF_UNICODE_ENABLED' => true,
      'DOMPDF_ENABLE_FONT_SUBSETTING' => false,
      'DOMPDF_PDF_BACKEND' => 'CPDF',
      'DOMPDF_DEFAULT_MEDIA_TYPE' => 'screen',
      'DOMPDF_DEFAULT_PAPER_SIZE' => 'a4',
      'DOMPDF_DEFAULT_FONT' => 'serif',
      'DOMPDF_DPI' => 96,
      'DOMPDF_ENABLE_PHP' => false,
      'DOMPDF_ENABLE_JAVASCRIPT' => true,
      'DOMPDF_ENABLE_REMOTE' => true,
      'DOMPDF_FONT_HEIGHT_RATIO' => 1.100000000000000088817841970012523233890533447265625,
      'DOMPDF_ENABLE_CSS_FLOAT' => false,
      'DOMPDF_ENABLE_HTML5PARSER' => false,
      'context' => 
      array (
        'ssl' => 
        array (
          'verify_peer' => false,
          'verify_peer_name' => false,
          'allow_self_signed' => true,
        ),
      ),
    ),
  ),
  'entrust' => 
  array (
    'role' => 'App\\Rol',
    'roles_table' => 'seguridad.rol',
    'permission' => 'App\\Permiso',
    'permissions_table' => 'seguridad.permiso',
    'permission_role_table' => 'seguridad.permiso_rol',
    'role_user_table' => 'seguridad.rol_usuario',
    'user_foreign_key' => 'user_id',
    'role_foreign_key' => 'role_id',
  ),
  'filesystems' => 
  array (
    'default' => 'local',
    'cloud' => 's3',
    'disks' => 
    array (
      'local' => 
      array (
        'driver' => 'local',
        'root' => '/Applications/XAMPP/xamppfiles/htdocs/plataforma/storage/app',
      ),
      'ftp' => 
      array (
        'driver' => 'ftp',
        'host' => 'ftp.example.com',
        'username' => 'your-username',
        'password' => 'your-password',
      ),
      's3' => 
      array (
        'driver' => 's3',
        'key' => 'AKIAIHA6MKLO5U7CECGA',
        'secret' => 'b1HmNkaxb+/nGZKC3vbRQvTzZV1WpQn6b4phTwUY',
        'region' => 'us-west-2',
        'bucket' => 'static.tuproyecto.com',
      ),
      'rackspace' => 
      array (
        'driver' => 'rackspace',
        'username' => 'your-username',
        'key' => 'your-key',
        'container' => 'your-container',
        'endpoint' => 'https://identity.api.rackspacecloud.com/v2.0/',
        'region' => 'IAD',
        'url_type' => 'publicURL',
      ),
    ),
  ),
  'image' => 
  array (
    'driver' => 'gd',
  ),
  'laroute' => 
  array (
    'path' => 'resources/assets/js/helpers',
    'filename' => 'laroute',
    'namespace' => 'Route',
    'absolute' => false,
    'filter' => 'all',
    'action_namespace' => '',
    'template' => 'vendor/lord/laroute/src/templates/laroute.js',
    'prefix' => '',
  ),
  'mail' => 
  array (
    'driver' => 'log',
    'host' => 'smtp.gmail.com',
    'port' => '587',
    'from' => 
    array (
      'address' => 'info@tuproyecto.com',
      'name' => 'CopoSoftware',
    ),
    'encryption' => 'tls',
    'username' => 'info@tuproyecto.com',
    'password' => 'Tupr0y3ct0!.co13',
    'sendmail' => '/usr/sbin/sendmail -bs',
    'markdown' => 
    array (
      'theme' => 'default',
      'paths' => 
      array (
        0 => '/Applications/XAMPP/xamppfiles/htdocs/plataforma/resources/views/vendor/mail',
      ),
    ),
  ),
  'queue' => 
  array (
    'default' => 'sync',
    'connections' => 
    array (
      'sync' => 
      array (
        'driver' => 'sync',
      ),
      'database' => 
      array (
        'driver' => 'database',
        'table' => 'jobs',
        'queue' => 'default',
        'expire' => 60,
      ),
      'beanstalkd' => 
      array (
        'driver' => 'beanstalkd',
        'host' => 'localhost',
        'queue' => 'default',
        'ttr' => 60,
      ),
      'sqs' => 
      array (
        'driver' => 'sqs',
        'key' => 'AKIAI45LNQ73LGTDJRPA',
        'secret' => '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',
        'queue' => 'https://sqs.us-west-2.amazonaws.com/867364628170/PlataformaSQS',
        'region' => 'us-west-2',
      ),
      'iron' => 
      array (
        'driver' => 'iron',
        'host' => 'mq-aws-us-east-1.iron.io',
        'token' => 'your-token',
        'project' => 'your-project-id',
        'queue' => 'your-queue-name',
        'encrypt' => true,
      ),
      'redis' => 
      array (
        'driver' => 'redis',
        'connection' => 'default',
        'queue' => 'default',
        'expire' => 60,
      ),
    ),
    'failed' => 
    array (
      'database' => 'mysql',
      'table' => 'failed_jobs',
    ),
  ),
  'react' => 
  array (
    'timeout' => 0,
    'connect_timeout' => 0,
    'host' => 'http://localhost',
    'port' => 3001,
  ),
  'seotools' => 
  array (
    'meta' => 
    array (
      'defaults' => 
      array (
        'title' => false,
        'description' => false,
        'separator' => false,
        'keywords' => 
        array (
        ),
        'canonical' => false,
      ),
      'webmaster_tags' => 
      array (
        'google' => NULL,
        'bing' => NULL,
        'alexa' => NULL,
        'pinterest' => NULL,
        'yandex' => NULL,
      ),
    ),
    'opengraph' => 
    array (
      'defaults' => 
      array (
        'title' => false,
        'description' => false,
        'url' => false,
        'type' => false,
        'site_name' => false,
        'images' => 
        array (
        ),
      ),
    ),
    'twitter' => 
    array (
      'defaults' => 
      array (
      ),
    ),
  ),
  'services' => 
  array (
    'mailgun' => 
    array (
      'domain' => NULL,
      'secret' => NULL,
    ),
    'mandrill' => 
    array (
      'secret' => NULL,
    ),
    'ses' => 
    array (
      'key' => 'AKIAIHA6MKLO5U7CECGA',
      'secret' => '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',
      'region' => 'us-west-2',
    ),
    'stripe' => 
    array (
      'model' => 'App\\Usuario',
      'key' => 'pk_test_PusmBBxmdVmMBWs42wQvDa2q',
      'secret' => 'sk_test_QppK8z53FGHgPxlYfYUZKMnO',
    ),
    'twitter' => 
    array (
      'client_id' => 'l9wS3zKeA72KMburG4S0WZkBK',
      'client_secret' => 'R3v2y2fTGBYrsLwm3uQaKG9LasNng8aTt7hVSO6T1yWFfGH4rs',
      'redirect' => 'http://localhost/plataforma/public/auth/twitter/callback',
    ),
    'facebook' => 
    array (
      'client_id' => '394349060716779',
      'client_secret' => 'd11c43a06a40c8e583bf66e129f26d03',
      'redirect' => 'http://localhost/plataforma/public/auth/facebook/callback',
    ),
    'linkedin' => 
    array (
      'client_id' => '77ez4jgez6p7gq',
      'client_secret' => 'gdfsUfd3QnwKO2NW',
      'redirect' => 'http://localhost/plataforma/public/auth/linkedin/callback',
    ),
  ),
  'session' => 
  array (
    'driver' => 'database',
    'lifetime' => 1440,
    'expire_on_close' => false,
    'encrypt' => false,
    'files' => '/Applications/XAMPP/xamppfiles/htdocs/plataforma/storage/framework/sessions',
    'connection' => 'pgsql',
    'table' => 'bita.sessions',
    'lottery' => 
    array (
      0 => 2,
      1 => 100,
    ),
    'cookie' => '_session',
    'path' => '/',
    'domain' => NULL,
    'secure' => false,
  ),
  'tuproyecto' => 
  array (
    'key' => '1',
    'title' => 'TuProyecto',
    'privacy' => false,
    'noreply' => 'info@tuproyecto.com',
    'secure_domains' => 
    array (
      0 => 'http://redemprendedoresbavaria.net',
      1 => 'http://tuproyecto.com',
      2 => 'http://andidelfuturo.com',
      3 => 'http://emprendedoreslafayette.com',
      4 => 'http://inversionangel.com',
      5 => 'http://seissabana.com',
    ),
    'src_params_separate' => '[.tp.]',
    'header_logo' => 'https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/coposoftware-logo-platform-header.png',
    'logo' => 'https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/coposoftware-logo-platform-header.png',
    'color' => '#000000',
    'url' => 'https://coposoftware.com',
    'favicon' => 'https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/coposoftware-favicon.ico',
    'description' => 'Construye TuProyecto. Recibe aportes y opiniones de mentores para llevarlo a una etapa de financiación. Es TuProyecto pero no estas solo.',
    'keywords' => 'emprendimiento,conectividad,innovacion,proyecto,asesoria en proyecto,ayuda en proyecto,financiacion de proyectos,financiacion colectiva,crowdfunding,crowdfunding colombia,apoyo a proyectos',
    'social_image' => 'https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/svg/no-image.svg',
    'avatar_image' => 'https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/svg/no-user-image.svg',
    'no_image' => 'https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/svg/no-image.svg',
    'no_project_image' => 'https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/svg/no-image-770x460.svg',
    'no_event_image' => 'https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/general/pruebas/events-wall-3.jpg',
    'no_promotion_image' => 'https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/svg/no-product-promo-image.svg',
    'twitter_creator' => '@TuProyectoTweet',
    'social_facebook' => 'https://www.facebook.com/pages/Tuproyectocom/172218829608483',
    'social_twitter' => 'https://twitter.com/TuProyectoTweet',
    'social_youtube' => 'https://www.youtube.com/channel/UCDycMgIyiKWe9gxy6WRPZIw/videos',
    'instagram' => 'http://instagram.com/tuproyecto',
    'logo_facebook' => 'http://static.tuproyecto.com/images/social/facebook.png',
    'logo_twitter' => 'http://static.tuproyecto.com/images/social/twitter.png',
    'logo_youtube' => 'http://static.tuproyecto.com/images/social/youtube.png',
    'image_forum' => 'http://static.tuproyecto.com/images/social/foro.png',
    'image_project' => 'http://static.tuproyecto.com/images/social/project.png',
    'icon' => 
    array (
      'forum' => 'mdi-pen',
      'article' => 'mdi-comment-multiple-outline',
      'course' => 'mdi-chair-school',
    ),
    'video_webm' => 'http://static.tuproyecto.com/videos/landing/web_default.webm',
    'video_mp4' => 'http://static.tuproyecto.com/videos/landing/web_default.mp4',
    'video_ogg' => 'http://static.tuproyecto.com/videos/landing/web_default.ogv',
    'image_fundacion_bavaria' => 'http://static.tuproyecto.com/images/institutions/bav-emprendimiento-75x75.png',
    'url_fundacion_bavaria' => 'http://www.bavaria.co/5-499/fundacion_bavaria_ds/',
    'google_analytics' => 'UA-61971428-1',
    'facebook_api_key' => '394349060716779',
    'linkedin_api_key' => '77ez4jgez6p7gq',
    'twitter_api_key' => 'l9wS3zKeA72KMburG4S0WZkBK',
    'twitter_secret_key' => 'R3v2y2fTGBYrsLwm3uQaKG9LasNng8aTt7hVSO6T1yWFfGH4rs',
    'grecatcha_api_key' => '6LdCY0sUAAAAAHPUA9Yz0uvDTa0Vg9mZKgzmN-uj',
    'grecatcha_secret_key' => '6LdCY0sUAAAAAPC3DD4c5lo7izux5mtIXLgRDqHQ',
  ),
  'view' => 
  array (
    'paths' => 
    array (
      0 => '/Applications/XAMPP/xamppfiles/htdocs/plataforma/resources/views',
    ),
    'compiled' => '/Applications/XAMPP/xamppfiles/htdocs/plataforma/storage/framework/views',
  ),
);
