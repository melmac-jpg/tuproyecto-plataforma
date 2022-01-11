<?php $institution = App\Institucion::getInstitutionSlug(App\Institucion::getInstitutionHost()); ?>
<?php $meta_tags = App\Institucion::getMetaTags($institution->codigo_institucion); ?>

<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">


<meta name="referrer" content="origin">
<meta name="viewport" content="width=device-width, user-scalable=yes, initial-scale=1.0, minimum-scale=1.0">

<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>" />
<meta name="login-tp" content="<?php echo e(Auth::check() ? 1 : 0); ?>" />

<title><?php echo $__env->yieldContent('title_site', ($institution->nombre_institucion ? $institution->nombre_institucion : Config::get('tuproyecto.title'))); ?></title>
<link rel="shortcut icon" href="<?php echo e($meta_tags->favicon ? $meta_tags->favicon : Config::get('tuproyecto.favicon')); ?>" />
<link rel="icon" type="image/x-icon" href="<?php echo e($meta_tags->favicon ? $meta_tags->favicon : Config::get('tuproyecto.favicon')); ?>">
<meta name="description" content="<?php echo $__env->yieldContent('meta_description', ($institution->descripcion_institucion ? $institution->descripcion_institucion : Config::get('tuproyecto.description'))); ?>">
<meta name="keywords" content="<?php echo $__env->yieldContent('meta_keywords', Config::get('tuproyecto.keywords')); ?>">
<link rel="alternate" href="<?php echo $__env->yieldContent('meta_url', ($institution->url_institucion ? $institution->url_institucion : Config::get('tuproyecto.url'))); ?>" hreflang="es">
<link rel="canonical" href="<?php echo $__env->yieldContent('canonical_url', Request::url()); ?>" />
<meta name="robots" content="<?php echo $__env->yieldContent('directivas', 'index,follow'); ?>">


<meta property="og:description" content="<?php echo $__env->yieldContent('meta_ob_description', ($institution->descripcion_institucion ? $institution->descripcion_institucion : Config::get('tuproyecto.description'))); ?>" />
<meta property="og:title" content="<?php echo $__env->yieldContent('meta_ob_title', ($institution->nombre_institucion ? $institution->nombre_institucion : Config::get('tuproyecto.title'))); ?>" />
<meta property="og:type" content="<?php echo $__env->yieldContent('meta_type', 'website'); ?>" />
<meta property="og:url" content="<?php echo $__env->yieldContent('meta_url', ($institution->url_institucion ? $institution->url_institucion : Config::get('tuproyecto.url'))); ?>"/>
<meta property="og:image" content="<?php echo $__env->yieldContent('meta_ob_image', ($meta_tags->social_image ? $meta_tags->social_image : Config::get('tuproyecto.favicon'))); ?>" />
<meta property="og:site_name" content="<?php echo e($institution->nombre_institucion ? $institution->nombre_institucion : Config::get('tuproyecto.title')); ?>" />
<meta property="fb:app_id" content="<?php echo e(Cookie::get('_facebook_api_key', Config::get('tuproyecto.facebook_api_key'))); ?>" />
<meta property="article:publisher" content="<?php echo e(Cookie::get('_inst_facebook', Config::get('tuproyecto.social_facebook'))); ?>" />
<meta property="fb:article:publisher" content="<?php echo e(Cookie::get('_facebook_api_key', Config::get('tuproyecto.facebook_api_key'))); ?>" />
<meta property="fb:app_id" content="<?php echo e(Cookie::get('_facebook_api_key', Config::get('tuproyecto.facebook_api_key'))); ?>" />



<meta itemprop="description" content="<?php echo $__env->yieldContent('meta_description', ($institution->descripcion_institucion ? $institution->descripcion_institucion : Config::get('tuproyecto.description'))); ?>" />


<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:site" content="<?php echo e($institution->twitter_institucion ? $institution->twitter_institucion : Config::get('tuproyecto.twitter_creator')); ?>" />
<meta name="twitter:title" content="<?php echo $__env->yieldContent('meta_tw_title', ($institution->nombre_institucion ? $institution->nombre_institucion : Config::get('tuproyecto.title'))); ?>" />
<meta name="twitter:description" content="<?php echo $__env->yieldContent('meta_tw_description', ($institution->descripcion_institucion ? $institution->descripcion_institucion : Config::get('tuproyecto.description'))); ?>" />
<meta name="twitter:creator" content="<?php echo e($institution->twitter_institucion ? $institution->twitter_institucion : Config::get('tuproyecto.twitter_creator')); ?>" />
<meta name="twitter:image:src" content="<?php echo $__env->yieldContent('meta_tw_image', ($meta_tags->social_image ? $meta_tags->social_image : Config::get('tuproyecto.favicon'))); ?>" />
<meta name="twitter:domain" content="<?php echo e(Request::getHost()); ?>" />