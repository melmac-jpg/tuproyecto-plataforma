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

###Install

	composer install

###Requirements

	PHP >= 5.4.0


###Requirements front-end

	Tener instalado Ruby en su ultima versión junto con su gestor de paquetes gem,
	installar sass con el comando por consola "gem install sass"; 
	instalar la libreria de compass para sass con los comando "apt-get install ruby-dev", seguido "gem install compass".

###Install(front-end)

	1. descargar Node.js junto con su gestor de paquetes(npm).
	2. ir a la ruta del directorio donde se clono o descargo el proyecto desde consola y ejecutar "npm install" (se instalaran todas las dependencias del proyecto).
	3. installar bower de forma global, con el comando "npm isntall -g bower"
	4. ejecutar desde la terminal en la ruta del proyecto "bower install" (se instala las dependencias para el front-end).
	5. correr el proyecto con un servidor web en el directorio "tuproyecto-frontend/dist".
	6. ejecutar desde la terminal "npm install -g grunt-cli" para instalar el gestor de paquetes
	7. si desea realizar cambios a los archivos del proyecto ejecutar las tareas de Grunt.js primordialmente desde la terminal haciendo referencia a la ruta del proyecto con el comando "grunt". y modificar unicamente los archivos en el directorio "tuproyectoco-frontend/app".
