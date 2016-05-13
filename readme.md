## Laravel PHP Framework

[![Build Status](https://travis-ci.org/laravel/framework.svg)](https://travis-ci.org/laravel/framework)
[![Total Downloads](https://poser.pugx.org/laravel/framework/d/total.svg)](https://packagist.org/packages/laravel/framework)
[![Latest Stable Version](https://poser.pugx.org/laravel/framework/v/stable.svg)](https://packagist.org/packages/laravel/framework)
[![Latest Unstable Version](https://poser.pugx.org/laravel/framework/v/unstable.svg)](https://packagist.org/packages/laravel/framework)
[![License](https://poser.pugx.org/laravel/framework/license.svg)](https://packagist.org/packages/laravel/framework)

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable, creative experience to be truly fulfilling. Laravel attempts to take the pain out of development by easing common tasks used in the majority of web projects, such as authentication, routing, sessions, queueing, and caching.

Laravel is accessible, yet powerful, providing powerful tools needed for large, robust applications. A superb inversion of control container, expressive migration system, and tightly integrated unit testing support give you the tools you need to build any application with which you are tasked.

## Official Documentation

Documentation for the framework can be found on the [Laravel website](http://laravel.com/docs).

### Install

    composer install
    
### Requirements
```sh
    PHP >= 5.4.0
```

### Front-end Requirements
```sh
Tener instalado Ruby en su ultima versión junto con su gestor de paquetes gem, installar sass con el comando por consola "gem install sass"; instalar la libreria de compass para sass con los comando "apt-get install ruby-dev", seguido "gem install compass".
```
### Install (front-end)
1. Descargar Node.js junto con su gestor de paquetes(npm).
2. Ir a la ruta del directorio "./resources/front-end" y desde consola ejecutar "npm install" (se instalaran todas las dependencias del proyecto).
3. Installar bower de forma global, con el comando "npm isntall -g bower"
4. Ejecutar desde la terminal en la ruta del proyecto "bower install" (se instala las dependencias para el front-end).
5. Ejecutar desde la terminal "npm install -g grunt-cli" para instalar el administrador de tareas CLI
6. Si desea realizar cambios a los archivos del proyecto ejecutar las tareas de Grunt.js primordialmente desde la terminal haciendo referencia a la ruta del proyecto con el comando "grunt". y modificar unicamente los archivos en el directorio "tuproyectoco-frontend/app".

> Nota: Despues de haber instalado las dependencias de front-end con **bower** ir a la carpeta "../libs o ../bower_componets" segun la haya nombrado e ir a la carpeta del plugin **fine-uploader** y realizar lo siguiente:
```sh
    - Desde la terminal acceder a la carpeta con el comando "cd fine-uploader"
    - Correr desde la ubicación de fine-uploader - "npm install"
    - Y luego ejecutar "grunt package"
```

### Preparación del componente para notificaciones - Realtime
Installar la base de datos **Redis** [¿Como optimizar redis?](http://redis.io/topics/quickstart):
```sh
$ wget http://download.redis.io/redis-stable.tar.gz
$ tar xvzf redis-stable.tar.gz
$ cd redis-stable
$ make
```
The binaries that are now compiled are available in the src directory. Run Redis with:
```sh
$ src/redis-server
```
Ir a raiz del proyecto "/plataforma":
```sh
$ cd plataforma
```
Instalar dependencias node para realtime:
```sh
$ npm install
```
Compilar proyecto realtime:
```sh
$ gulp
```
Abra dos ventanas de linea de comandos:
* En la primera inicie el servidor node:
```sh
$ npm start
```
* En la segunda inicie el servidor redis:
```sh
$ redis-server (--port 3001)
```

