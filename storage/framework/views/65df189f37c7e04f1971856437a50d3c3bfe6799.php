<?php $__env->startSection('mentoring.content'); ?>

	<div id="mentoring-session">

	</div>

	

	<script type="text/template" id="mentoring-sessions-tpl">
		<!-- proceso de mentoria formulario-->

<div>

   <div class="row">

      <!-- banner de vista de procesos -->

      <div class="large-12 columns">
         <div class="rows panel rounded z-depth-1 columns">
            <div class="large-1 columns">
               <img src="<?php echo e(Auth::user()->imagen_usuario); ?>"  class="img-carduser size80 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
            </div>
            <div class="large-7 columns">
               <small class="text-sm gray-base-text">Proceso de mentoria con:</small><br>
               <strong class="text-lg dark-text large-text-uppercase"><%- nickname  %></strong><br>
               <small class="text-sm gray-base-text">Ultima actividad de <strong> usuario </strong> hace <strong> 5 dias </strong> </small>
            </div>
            <div class="large-4 columns">
               <button class="full-width"
                     style="background: white;
                     border: 1.5px solid gray;
                     color: gray;
                     border-radius: 4px;
                     font-size: 13px;
                     text-transform: none;
                     padding: 8px 0px;
                     bottom: -40px;">
                  <i class="mdi mdi-close"></i> &nbsp; Finalizar proceso de mentoria
               </button>
            </div>
         </div>
      </div>

      <!-- componente formulario de sesion -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">
            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <h4 class="dark-text thin-text">Desarrollo de sesiones</h4>
            </div>
            <div class="panel-body" style="padding: 15px;">
               <div class="rows">
                  <strong>Descripcion de sesion</strong>
                  <div class="input-field">
                     <textarea id="textarea1" class="materialize-textarea"></textarea>
                     <label for="textarea1" style="left:0px">Descripcion</label>
                  </div>
                  <strong>Objetivos</strong><br><br>
                  <p class="gray-dark-text text-md">1. Objetivos 1</p>
                  <hr class="gray-dark">
                  <p class="gray-dark-text text-md">2. Objetivos 2</p><br>
                  <strong>Acuerdos</strong><br><br>
                  <input type="text"  placeholder="Agrega un acuerdo aqui" style="display:inline-block;width: 85%;"> &nbsp;
                  <button class="btn radius"><i class="mdi mdi-plus text-center" style="display:block;margin:auto;"></i></button>
                  <div class="large-12">
                     <p class="gray-dark-text text-md">1. Acuerdo 1</p>
                     <a href=""><i class="mdi mdi-close right" style="transform: translateY(-40px);"></i></a>
                  </div>
                  <hr class="gray-dark">
                  <div class="large-12">
                     <p class="gray-dark-text text-md">2. Acuerdo 2</p>
                     <a href=""><i class="mdi mdi-close right" style="transform: translateY(-40px);"></i></a>
                  </div>
               </div>
            </div>
         </div>
      </div>


      <!-- componente de chat -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">

            <!-- header chat -->

            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <div class="row">
                  <div class="large-6 columns">
                     <h4 class="dark-text thin-text">chat</h4>
                  </div>
                  <div class="large-6 columns">
                     <img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size30 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
                     <img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size30 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
                  </div>
               </div>
            </div>

            <!-- body chat -->

            <div class="panel-body">
               <div class="row" style="padding:30px;">
                  <div class="large-1 columns">
                     <img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size60 rounded-img" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
                  </div>
                  <div class="panel large-10 large-offset-1 columns gray-light-alt-bg" style="border:0;border-radius:10px;">
                     <p class="text-sm dark-text" style="margin:0;">Ricardo P. Sheppherd  - &nbsp; <small class="text-sm gray-base-text">Lunes 22 de abril del 2020, 17:20 </small></p>
                     <p class="text-sm gray-dark-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Cumque rerum porro necessitatibus vel sapiente!</p>
                  </div>
                  <div class="panel large-10 columns gray-light-alt-bg" style="border:0;margin-bottom: 3rem;border-radius:10px;">
                     <p class="text-sm dark-text" style="margin:0;">Ricardo P. Sheppherd  - &nbsp; <small class="text-sm gray-base-text">Lunes 22 de abril del 2020, 17:20 </small></p>
                     <p class="text-sm gray-dark-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Cumque rerum porro necessitatibus vel sapiente!</p>
                  </div>
                  <div class="large-1 columns">
                     <img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size60 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
                  </div>
               </div>
            </div>

            <!-- footer chat -->

            <div class="panel-footer">
               <div class="row gray-light-alt-bg full-width" style="padding:15px;margin:0;">
                  <div class="large-11 columns">
                     <input type="text" style="background: lightgray;
                                       border-radius: 5px;
                                       border: none;
                                       margin: 0;
                                       text-indent:8px;">
                  </div>
                  <div class="large-1 columns">
                     <a>
                        <i class="mdi mdi-send gray-light mdi-24px center"></i>
                     </a>
                  </div>

               </div>
            </div>
         </div>
      </div>

      <!-- componente adjuntos -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">
            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <h4 class="dark-text thin-text">Documentos adjuntos</h4>
            </div>
            <div class="panel-body" style="padding: 15px;">
               <div class="rows">
                  <button class="btn btn-sm radius" style="padding: 4px 9px;text-transform: none;width: 14%;">Archivo</button>&nbsp;
                  <input type="text"  placeholder="Agrega un acuerdo aqui" style="width: 84%;"><br>
                  <ul class="" style="list-style: none;">
                     <li>
                        <p class="gray-dark-text text-md">1. Adjunto1.pdf</p>
                        <a href=""><i class="mdi mdi-close right" style="transform: translateY(-40px);"></i></a>
                     </li>
                     <hr class="gray-dark">
                     <li>
                        <p class="gray-dark-text text-md">2. Adjunto2.txt</p>
                        <a href=""><i class="mdi mdi-close right" style="transform: translateY(-40px);"></i></a>
                     </li>
                  </ul>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>

<!-- proceso de mentoria componente de sesiones -->

<div>

   <div class="row">

      <!-- banner de vista de procesos -->

      <div class="large-12 columns">
         <div class="rows panel rounded z-depth-1 columns">
            <div class="large-1 columns">
               <img src="<?php echo e(Auth::user()->imagen_usuario); ?>"  class="img-carduser size80 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
            </div>
            <div class="large-7 columns">
               <small class="text-sm gray-base-text">Proceso de mentoria con:</small><br>
               <strong class="text-lg dark-text">Raul A. Rodriguéz</strong><br>
               <small class="text-sm gray-base-text">Ultima actividad de <strong> usuario </strong> hace <strong> 5 dias </strong> </small>
            </div>
            <div class="large-4 columns">
               <button class="full-width"
                     style="background: white;
                     border: 1.5px solid gray;
                     color: gray;
                     border-radius: 4px;
                     font-size: 13px;
                     text-transform: none;
                     padding: 8px 0px;
                     bottom: -40px;">
                  <i class="mdi mdi-close"></i> &nbsp; Finalizar proceso de mentoria
               </button>
            </div>
         </div>
      </div>

      <!-- componente formulario de sesion -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">
            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <h4 class="dark-text thin-text">Desarrollo de sesiones</h4>
            </div>
            <div class="panel-body" style="padding: 15px;">
               <div class="row">
                  <div class="large-1 columns">
                     <span>
                        <i class="mdi mdi-human-greeting sky-blue mdi-24px"></i>
                     </span>
                  </div>
                  <div class="large-11 columns">
                     <h4 class="text-md gray-base-text">Cómo puedo saber el valor potencial de ventas</h4>
                     <p class="text-sm dark-text" style="margin:0;">Ricardo P. Sheppherd  - &nbsp; <small class="text-sm gray-base-text">Lunes 22 de abril del 2020, 17:20 </small></p>
                  </div>
               </div>
               <br>
               <div class="row">
                  <div class="large-1 columns">
                     <span>
                        <i class="mdi mdi-check sky-blue mdi-24px"></i>
                     </span>
                  </div>
                  <div class="large-11 columns">
                     <h4 class="text-md gray-base-text">Cómo puedo saber el valor potencial de ventas</h4>
                     <p class="text-sm dark-text" style="margin:0;">Ricardo P. Sheppherd  - &nbsp; <small class="text-sm gray-base-text">Lunes 22 de abril del 2020, 17:20 </small></p>
                  </div>
               </div>
               <br>
               <  </div>
                  <div class="large-11 columns">
                     <h4 class="text-md gray-base-text">Cómo puedo saber el valor potencial de ventas</h4>
                     <p class="text-sm dark-text" style="margin:0;">Ricardo P. Sheppherd  - &nbsp; <small class="text-sm gray-base-text">Lunes 22 de abril del 2020, 17:20 </small></p>
                  </div>
               </div>
               <br>
               <div class="row">
                  <div class="large-1 columns">
                     <span>
                        <i class="mdi mdi-check-all gray-light-text mdi-24px"></i>
                     </span>
                  </div>
                  <div class="large-11 columns">
                     <h4 class="text-md gray-base-text">Cómo puedo saber el valor potencial de ventas</h4>
                     <p class="text-sm dark-text" style="margin:0;">Ricardo P. Sheppherd  - &nbsp; <small class="text-sm gray-base-text">Lunes 22 de abril del 2020, 17:20 </small></p>
                  </div>
               </div>

            </div>
         </div>
      </div>

      <!-- componente de chat -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">

            <!-- header chat -->

            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <div class="row">
                  <div class="large-6 columns">
                     <h4 class="dark-text thin-text">chat</h4>
                  </div>
                  <div class="large-6 columns">
                     <img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size30 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
                     <img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size30 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
                  </div>
               </div>
            </div>

            <!-- body chat -->

            <div class="panel-body">
               <div class="row" style="padding:30px;">
                  <div class="large-1 columns">
                     <img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size60 rounded-img" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
                  </div>
                  <div class="panel large-10 large-offset-1 columns gray-light-alt-bg" style="border:0;border-radius:10px;">
                     <p class="text-sm dark-text" style="margin:0;">Ricardo P. Sheppherd  - &nbsp; <small class="text-sm gray-base-text">Lunes 22 de abril del 2020, 17:20 </small></p>
                     <p class="text-sm gray-dark-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Cumque rerum porro necessitatibus vel sapiente!</p>
                  </div>
                  <div class="panel large-10 columns gray-light-alt-bg" style="border:0;margin-bottom: 3rem;border-radius:10px;">
                     <p class="text-sm dark-text" style="margin:0;">Ricardo P. Sheppherd  - &nbsp; <small class="text-sm gray-base-text">Lunes 22 de abril del 2020, 17:20 </small></p>
                     <p class="text-sm gray-dark-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Cumque rerum porro necessitatibus vel sapiente!</p>
                  </div>
                  <div class="large-1 columns">
                     <img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size60 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
                  </div>
               </div>
            </div>

            <!-- footer chat -->

            <div class="panel-footer">
               <div class="row gray-light-alt-bg full-width" style="padding:15px;margin:0;">
                  <div class="large-11 columns">
                     <input type="text" style="background: lightgray;
                                       border-radius: 5px;
                                       border: none;
                                       margin: 0;
                                       text-indent:8px;">
                  </div>
                  <div class="large-1 columns">
                     <a>
                        <i class="mdi mdi-send gray-light mdi-24px center"></i>
                     </a>
                  </div>

               </div>
            </div>
         </div>
      </div>

      <!-- componente adjuntos -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">
            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <h4 class="dark-text thin-text">Documentos adjuntos</h4>
            </div>
            <div class="panel-body" style="padding: 15px;">
               <div class="rows">
                  <button class="btn btn-sm radius" style="padding: 4px 9px;text-transform: none;width: 14%;">Archivo</button>&nbsp;
                  <input type="text"  placeholder="Agrega un acuerdo aqui" style="width: 84%;"><br>
                  <ul class="" style="list-style: none;">
                     <li>
                        <p class="gray-dark-text text-md">1. Adjunto1.pdf</p>
                        <a href=""><i class="mdi mdi-close right" style="transform: translateY(-40px);"></i></a>
                     </li>
                     <hr class="gray-dark">
                     <li>
                        <p class="gray-dark-text text-md">2. Adjunto2.txt</p>
                        <a href=""><i class="mdi mdi-close right" style="transform: translateY(-40px);"></i></a>
                     </li>
                  </ul>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>

<!-- solicitud aceptada emprendedor -->

<div>

   <div class="row">

      <!-- banner de vista de procesos -->

      <div class="large-12 columns">
         <div class="rows panel rounded z-depth-1 columns">
            <div class="large-1 columns">
               <img src="<?php echo e(Auth::user()->imagen_usuario); ?>"  class="img-carduser size80 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
            </div>
            <div class="large-11 columns">
               <small class="text-sm gray-base-text">Proceso de mentoria con:</small><br>
               <strong class="text-lg dark-text">Raul A. Rodriguéz</strong><br>
               <small class="text-sm gray-base-text">Solicitud aceptada</small>
            </div>
         </div>
      </div>

      <!-- componente formulario de sesion -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">
            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <h4 class="dark-text thin-text">Sesiones</h4>
            </div>
            <div class="panel-body" style="padding: 15px;">
               <div class="row">
                  <div class="large-1 columns">
                     <span>
                        <i class="mdi mdi-check sky-blue mdi-24px"></i>
                     </span>
                  </div>
                  <div class="large-11 columns">
                     <p class="text-md gray-base-text" style="margin:0;">Adriana ha aceptado tu solicitud de mentoria</p>
                     <a class="text-sm sky-blue-text" style="margin:0;">Has click aquí y revisa la disponibilidad de adriana en el calendario</a>
                  </div>
               </div>
               <br>

            </div>
         </div>
      </div>

      <!-- componente de chat -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">

            <!-- header chat -->

            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <div class="row">
                  <div class="large-6 columns">
                     <h4 class="dark-text thin-text">chat</h4>
                  </div>
                  <div class="large-6 columns">
                     <img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size30 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
                     <img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size30 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
                  </div>
               </div>
            </div>

            <!-- body chat -->

            <div class="panel-body">
               <div class="row" style="padding:1rem 0rem;">
                  <div class="large-12 columns">
                     <p class="text-md gray-light-text" style=""> &nbsp; <i class="mdi mdi-check sky-blue mdi-24px center"></i> Ahora puedes comenzar a chatear con adriana por aqui</p>
                  </div>
               </div>
            </div>

            <!-- footer chat -->

            <div class="panel-footer">
               <div class="row gray-light-alt-bg full-width" style="padding:15px;margin:0;">
                  <div class="large-11 columns">
                     <input type="text" style="background: lightgray;
                                       border-radius: 5px;
                                       border: none;
                                       margin: 0;
                                       text-indent:8px;">
                  </div>
                  <div class="large-1 columns">
                     <a>
                        <i class="mdi mdi-send gray-light mdi-24px center"></i>
                     </a>
                  </div>

               </div>
            </div>
         </div>
      </div>

      <!-- componente adjuntos -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">
            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <h4 class="dark-text thin-text">Documentos adjuntos</h4>
            </div>
            <div class="panel-body" style="padding: 15px;">
               <div class="rows">
                  <button class="btn btn-sm radius" style="padding: 4px 9px;text-transform: none;width: 14%;">Archivo</button>&nbsp;
                  <input type="text"  placeholder="Agrega un acuerdo aqui" style="width: 84%;"><br>

               </div>
            </div>
         </div>
      </div>
   </div>
</div>

<!-- solicitud aceptada mentor -->

<div>

   <div class="row">

      <!-- banner de vista de procesos -->

      <div class="large-12 columns">
         <div class="rows panel rounded z-depth-1 columns">
            <div class="large-1 columns">
               <img src="<?php echo e(Auth::user()->imagen_usuario); ?>"  class="img-carduser size80 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
            </div>
            <div class="large-11 columns">
               <small class="text-sm gray-base-text">Proceso de mentoria con:</small><br>
               <strong class="text-lg dark-text">Raul A. Rodriguéz</strong><br>
               <small class="text-sm gray-base-text">Solicitud aceptada</small>
            </div>
         </div>
      </div>

      <!-- componente formulario de sesion -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">
            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <h4 class="dark-text thin-text">Sesiones</h4>
            </div>
            <div class="panel-body" style="padding: 15px;">
               <div class="row">
                  <div class="large-1 columns">
                     <span>
                        <i class="mdi mdi-check sky-blue mdi-24px"></i>
                     </span>
                  </div>
                  <div class="large-11 columns">
                     <p class="text-md gray-base-text" style="margin:0;">Has aceptado la solicitud de Claudio</p>
                     <a class="text-sm sky-blue-text" style="margin:0;">Has click aquí para ir al calendario y gestionar tus tiempos como mentor</a>
                  </div>
               </div>
               <br>

            </div>
         </div>
      </div>

      <!-- componente de chat -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">

            <!-- header chat -->

            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <div class="row">
                  <div class="large-6 columns">
                     <h4 class="dark-text thin-text">chat</h4>
                  </div>
                  <div class="large-6 columns">
                     <img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size30 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
                     <img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size30 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
                  </div>
               </div>
            </div>

            <!-- body chat -->

            <div class="panel-body">
               <div class="row" style="padding:1rem 0rem;">
                  <div class="large-12 columns">
                     <p class="text-md gray-light-text" style=""> &nbsp; <i class="mdi mdi-check sky-blue mdi-24px center"></i> Ahora puedes comenzar a chatear con adriana por aqui</p>
                  </div>
               </div>
            </div>

            <!-- footer chat -->

            <div class="panel-footer">
               <div class="row gray-light-alt-bg full-width" style="padding:15px;margin:0;">
                  <div class="large-11 columns">
                     <input type="text" style="background: lightgray;
                                       border-radius: 5px;
                                       border: none;
                                       margin: 0;
                                       text-indent:8px;">
                  </div>
                  <div class="large-1 columns">
                     <a>
                        <i class="mdi mdi-send gray-light mdi-24px center"></i>
                     </a>
                  </div>

               </div>
            </div>
         </div>
      </div>

      <!-- componente adjuntos -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">
            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <h4 class="dark-text thin-text">Documentos adjuntos</h4>
            </div>
            <div class="panel-body" style="padding: 15px;">
               <div class="rows">
                  <button class="btn btn-sm radius" style="padding: 4px 9px;text-transform: none;width: 14%;">Archivo</button>&nbsp;
                  <input type="text"  placeholder="Agrega un acuerdo aqui" style="width: 84%;"><br>

               </div>
            </div>
         </div>
      </div>
   </div>
</div>

<!-- solicitud sin aceptar mentor -->

<div>

   <div class="row">

      <!-- banner de vista de procesos -->

      <div class="large-12 columns">
         <div class="rows panel rounded z-depth-1 columns gray-dark-bg">
            <div class="large-1 columns">
               <img src="<?php echo e(Auth::user()->imagen_usuario); ?>"  class="img-carduser size80 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
            </div>
            <div class="large-6 columns">
               <small class="text-xlg white-text">Raul A. Rodriguéz</small><br>
               <small class="text-md white-text">@Raulrodrigues  - <small class="text-mb gray-light-text">Bogotá - Colombia</small></small><br>
               <small class="text-md white-text">Lorem ipsum dolor sit amet, consectetur adipisicing elit.</small>
            </div>
            <div class="large-5 columns">
               <small class="text-md white-text right"><i class="mdi mdi-human-greeting"></i> &nbsp; <strong class="text-mb gray-light-text">Claudio Lorenzo</strong> te ha solicitado este proceso de mentoria </small><br>
               <div class="row" style="margin-top:20px;">
                  <div class="large-6 columns">
                     <button class="full-width btn-sm radius z-depth-1" style="padding: 5px 10px;"> Aceptar solicitud </button>
                  </div>
                  <div class="large-6 columns left">
                     <button class="full-width btn-sm radius z-depth-1 white-skyblue" style="padding: 5px 10px;"> <i class="mdi mdi-human-greeting"></i> Rechazar solicitud </button>
                  </div>
               </div>

            </div>
         </div>
      </div>

      <!-- componente formulario de sesion -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">
            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <h4 class="dark-text thin-text">Sesiones</h4>
            </div>
            <div class="panel-body" style="padding: 15px;">
               <div class="row">
                  <div class="large-1 columns">
                     <span>
                        <i class="mdi mdi-clock gray-light-text mdi-24px"></i>
                     </span>
                  </div>
                  <div class="large-11 columns">
                     <p class="text-md gray-light-text" style="margin:0;">Acepta la solicitud de mentoria de Claudio y gestiona tu disponibilidad</p>
                  </div>
               </div>
               <br>

            </div>
         </div>
      </div>

      <!-- componente de chat -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">

            <!-- header chat -->

            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <div class="row">
                  <div class="large-6 columns">
                     <h4 class="dark-text thin-text">chat</h4>
                  </div>
                  <div class="large-6 columns">
                     <img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size30 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
                     <img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size30 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
                  </div>
               </div>
            </div>

            <!-- body chat -->

            <div class="panel-body">
               <div class="row" style="padding:20px;">
                  <div class="large-1 columns">
                     <span>
                        <i class="mdi mdi-clock gray-light-text mdi-24px"></i>
                     </span>
                  </div>
                  <div class="large-11 columns">
                     <p class="text-md gray-light-text" style="margin:0;">Acepta la solicitud de mentoria de Claudio para comenzar a chatear</p>
                  </div>
               </div>
            </div>

            <!-- footer chat -->

            <div class="panel-footer">
               <div class="row gray-light-alt-bg full-width" style="padding:15px;margin:0;">
                  <div class="large-11 columns">
                     <input type="text" style="background: lightgray;
                                       border-radius: 5px;
                                       border: none;
                                       margin: 0;
                                       text-indent:8px;">
                  </div>
                  <div class="large-1 columns">
                     <a>
                        <i class="mdi mdi-send gray-light mdi-24px center"></i>
                     </a>
                  </div>

               </div>
            </div>
         </div>
      </div>

      <!-- componente adjuntos -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">
            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <h4 class="dark-text thin-text">Documentos adjuntos</h4>
            </div>
            <div class="panel-body" style="padding: 15px;">
               <div class="row">
                  <div class="large-1 columns">
                     <span>
                        <i class="mdi mdi-clock gray-light-text mdi-24px"></i>
                     </span>
                  </div>
                  <div class="large-11 columns">
                     <p class="text-md gray-light-text" style="margin:0;">Acepta la solicitud de mentoria de Claudio para subir adjuntos</p>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>

<!-- solicitud sin aceptar emprendedor-->

<div>

   <div class="row">

      <!-- banner de vista de procesos -->

      <div class="large-12 columns">
         <div class="rows panel rounded z-depth-1 columns gray-dark-bg">
            <div class="large-1 columns">
               <img src="<?php echo e(Auth::user()->imagen_usuario); ?>"  class="img-carduser size80 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
            </div>
            <div class="large-6 columns">
               <small class="text-sm white-text">Proceso de mentoria con:</small><br>
               <small class="text-lg white-text">Raul A. Rodriguéz</small><br>
               <small class="text-sm gray-light-text">Solicitud enviada</small>
            </div>


            <div class="large-5 columns">
               <small class="text-md white-text right"><i class="mdi mdi-clock gray-light-text"></i> &nbsp; Has solicitado este proceso de mentoria a  <strong class="text-mb gray-light-text">Claudio Lorenzo</strong></small><br>

                  <button class="full-width"
                         style="background: gray;
                     border: 1.5px solid white;
                     color: white;
                     border-radius: 4px;
                     font-size: 13px;
                     text-transform: none;
                     padding: 8px 0px;
                     bottom: -20px;">
                     <i class="mdi mdi-close"></i> &nbsp; Finalizar proceso de mentoria
                  </button>


            </div>
         </div>
      </div>

      <!-- componente formulario de sesion -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">
            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <h4 class="dark-text thin-text">Sesiones</h4>
            </div>
            <div class="panel-body" style="padding: 15px;">
               <div class="row">
                  <div class="large-1 columns">
                     <span>
                        <i class="mdi mdi-clock gray-light-text mdi-24px"></i>
                     </span>
                  </div>
                  <div class="large-11 columns">
                     <p class="text-md gray-light-text" style="margin:0;">Acepta la solicitud de mentoria de Claudio y gestiona tu disponibilidad</p>
                  </div>
               </div>
               <br>

            </div>
         </div>
      </div>

      <!-- componente de chat -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">

            <!-- header chat -->

            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <div class="row">
                  <div class="large-6 columns">
                     <h4 class="dark-text thin-text">chat</h4>
                  </div>
                  <div class="large-6 columns">
                     <img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size30 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
                     <img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size30 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
                  </div>
               </div>
            </div>

            <!-- body chat -->

            <div class="panel-body">
               <div class="row" style="padding:20px;">
                  <div class="large-1 columns">
                     <span>
                        <i class="mdi mdi-clock gray-light-text mdi-24px"></i>
                     </span>
                  </div>
                  <div class="large-11 columns">
                     <p class="text-md gray-light-text" style="margin:0;">Acepta la solicitud de mentoria de Claudio para comenzar a chatear</p>
                  </div>
               </div>
            </div>

            <!-- footer chat -->

            <div class="panel-footer">
               <div class="row gray-light-alt-bg full-width" style="padding:15px;margin:0;">
                  <div class="large-11 columns">
                     <input type="text" style="background: lightgray;
                                       border-radius: 5px;
                                       border: none;
                                       margin: 0;
                                       text-indent:8px;">
                  </div>
                  <div class="large-1 columns">
                     <a>
                        <i class="mdi mdi-send gray-light mdi-24px center"></i>
                     </a>
                  </div>

               </div>
            </div>
         </div>
      </div>

      <!-- componente adjuntos -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">
            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <h4 class="dark-text thin-text">Documentos adjuntos</h4>
            </div>
            <div class="panel-body" style="padding: 15px;">
               <div class="row">
                  <div class="large-1 columns">
                     <span>
                        <i class="mdi mdi-clock gray-light-text mdi-24px"></i>
                     </span>
                  </div>
                  <div class="large-11 columns">
                     <p class="text-md gray-light-text" style="margin:0;">Acepta la solicitud de mentoria de Claudio para subir adjuntos</p>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>


<!-- Formulario creacion  de mentores -->

<div>

   <div class="row">

      <!-- banner de vista de procesos -->

      <div class="large-12 columns">
         <div class="rows panel rounded z-depth-1 columns gray-dark-bg">
            <div class="large-1 columns">
               <img src="<?php echo e(Auth::user()->imagen_usuario); ?>"  class="img-carduser size80 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
            </div>
            <div class="large-11 columns">
               <p class="text-lg white-text">Hola <strong>Raul A. Rodriguéz</strong> Conviertete en mentor.</p>
               <p class="text-sm gray-light-text">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquam debitis dolorum fugit libero minus nam officiis quae quam, quasi rem reprehenderit, soluta suscipit voluptates? Aliquid dignissimos ea id ipsum odit?</p>
            </div>
         </div>
      </div>

      <!-- componente formulario de creacion de mentor -->

      <div class="large-12 columns">
         <div class="panel z-depth-1 no-padding">
            <div class="panel-body" style="padding: 15px;">
               <div class="row">
                  <div class="large-6 columns">
                     <h3>Especialidades (áreas de experiencia)</h3>
                     <select name="" id="">
                        <option value="">Elije tus especialidades</option>
                     </select>
                     <ul class="" style="list-style: none;">
                        <li>
                           <small class="gray-dark-text text-md">Especialidad 1</small>
                           <a href=""><i class="mdi mdi-close right"></i></a>
                        </li>
                        <hr class="gray-dark">
                        <li>
                           <small class="gray-dark-text text-md">Especialidad 2</small>
                           <a href=""><i class="mdi mdi-close right"></i></a>
                        </li>
                     </ul>
                  </div>
                  <div class="large-6 columns">
                     <h3>Sector de interés (industrias)</h3>
                     <select name="" id="">
                        <option value="">Elije tus sectores de interes</option>
                     </select>
                     <ul class="" style="list-style: none;">
                        <li>
                           <small class="gray-dark-text text-md">Industria 1</small>
                           <a href=""><i class="mdi mdi-close right"></i></a>
                        </li>
                        <hr class="gray-dark">
                        <li>
                           <small class="gray-dark-text text-md">Industria 2</small>
                           <a href=""><i class="mdi mdi-close right"></i></a>
                        </li>
                     </ul>
                  </div>
                  <div class="large-12 columns" style="margin-top:30px;">
                     <h3>Experiencia profesional</h3>
                     <p class="gray-base-text">
                     ¿Que roles ha desempeñado durante su carrera profesional? ¿Que experiencia le gustaria compartir en una relacion de mentoria? ¿De que logros se siente mas orgulloso?
                     </p>
                     <div class="input-field">
                        <textarea id="textarea1" class="materialize-textarea"></textarea>
                        <label for="textarea1" style="left:0px">Descripcion</label>
                     </div>
                  </div>
                  <div class="large-12 columns" style="margin-top:30px;">
                     <h3>¿ Comó le gustaría ayudar ?</h3>
                     <p class="gray-base-text">
                        ¿Que clase de retos de negocios le interesan mas? ¿Que actividades prefiere cuando brinda consejos a otros? ¿De que manera cree que su ayuda puede generar mas valor?
                     </p>
                     <div class="input-field">
                        <textarea id="textarea1" class="materialize-textarea"></textarea>
                        <label for="textarea1" style="left:0px">Descripcion</label>
                     </div>
                  </div>
                  <div class="large-6 columns">
                     <h3>Descripcion breve</h3>
                     <p class="gray-base-text">
                        Describe tu producto en un breve resumen para que sea visto rapidamente junto a otros productos
                     </p>
                     <select name="" id="">
                        <option value="">Mayor</option>
                     </select>
                  </div>
                  <div class="large-6 columns">
                     <h3>Nivel de desarrollo</h3>
                     <p class="gray-base-text">
                        ¿En qué nivel de desarrollo le gustaría apoyar más?
                     </p>
                     <input id="checkbox1" type="checkbox"><label for="checkbox1">Nivel 1</label><br>
                     <input id="checkbox2" type="checkbox"><label for="checkbox2">Nivel 2</label><br>
                     <input id="checkbox2" type="checkbox"><label for="checkbox2">Nivel 3</label><br>
                  </div>
               </div>
                  <p class="text-center" style="margin-top: 30px;">
                     Acepto los <a href="" class="sky-blue-text">terminos</a> y <a href="" class="sky-blue-text">politicas</a> de mentoria de la plataforma
                  </p>
               <button class="btn-sm z-depth-1 radius" style="display: block;margin:auto;">ser mentor</button>
            </div>
         </div>
      </div>

   </div>
</div>div class="row">
                  <div class="large-1 columns">
                     <span>
                        <i class="mdi mdi-clock gray-light-text mdi-24px"></i>
                     </span>
                  </div>
                  <div class="large-11 columns">
                     <h4 class="text-md gray-base-text">Cómo puedo saber el valor potencial de ventas</h4>
                     <p class="text-sm dark-text" style="margin:0;">Ricardo P. Sheppherd  - &nbsp; <small class="text-sm gray-base-text">Lunes 22 de abril del 2020, 17:20 </small></p>
                  </div>
               </div>
               <br>
               <div class="row">
                  <div class="large-1 columns">
                     <span>
                        <i class="mdi mdi-check-all gray-light-text mdi-24px"></i>
                     </span>
                  </div>
                  <div class="large-11 columns">
                     <h4 class="text-md gray-base-text">Cómo puedo saber el valor potencial de ventas</h4>
                     <p class="text-sm dark-text" style="margin:0;">Ricardo P. Sheppherd  - &nbsp; <small class="text-sm gray-base-text">Lunes 22 de abril del 2020, 17:20 </small></p>
                  </div>
               </div>

            </div>
         </div>
      </div>

      <!-- componente de chat -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">

            <!-- header chat -->

            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <div class="row">
                  <div class="large-6 columns">
                     <h4 class="dark-text thin-text">chat</h4>
                  </div>
                  <div class="large-6 columns">
                     <img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size30 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
                     <img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size30 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
                  </div>
               </div>
            </div>

            <!-- body chat -->

            <div class="panel-body">
               <div class="row" style="padding:30px;">
                  <div class="large-1 columns">
                     <img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size60 rounded-img" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
                  </div>
                  <div class="panel large-10 large-offset-1 columns gray-light-alt-bg" style="border:0;border-radius:10px;">
                     <p class="text-sm dark-text" style="margin:0;">Ricardo P. Sheppherd  - &nbsp; <small class="text-sm gray-base-text">Lunes 22 de abril del 2020, 17:20 </small></p>
                     <p class="text-sm gray-dark-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Cumque rerum porro necessitatibus vel sapiente!</p>
                  </div>
                  <div class="panel large-10 columns gray-light-alt-bg" style="border:0;margin-bottom: 3rem;border-radius:10px;">
                     <p class="text-sm dark-text" style="margin:0;">Ricardo P. Sheppherd  - &nbsp; <small class="text-sm gray-base-text">Lunes 22 de abril del 2020, 17:20 </small></p>
                     <p class="text-sm gray-dark-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Cumque rerum porro necessitatibus vel sapiente!</p>
                  </div>
                  <div class="large-1 columns">
                     <img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size60 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
                  </div>
               </div>
            </div>

            <!-- footer chat -->

            <div class="panel-footer">
               <div class="row gray-light-alt-bg full-width" style="padding:15px;margin:0;">
                  <div class="large-11 columns">
                     <input type="text" style="background: lightgray;
                                       border-radius: 5px;
                                       border: none;
                                       margin: 0;
                                       text-indent:8px;">
                  </div>
                  <div class="large-1 columns">
                     <a>
                        <i class="mdi mdi-send gray-light mdi-24px center"></i>
                     </a>
                  </div>

               </div>
            </div>
         </div>
      </div>

      <!-- componente adjuntos -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">
            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <h4 class="dark-text thin-text">Documentos adjuntos</h4>
            </div>
            <div class="panel-body" style="padding: 15px;">
               <div class="rows">
                  <button class="btn btn-sm radius" style="padding: 4px 9px;text-transform: none;width: 14%;">Archivo</button>&nbsp;
                  <input type="text"  placeholder="Agrega un acuerdo aqui" style="width: 84%;"><br>
                  <ul class="" style="list-style: none;">
                     <li>
                        <p class="gray-dark-text text-md">1. Adjunto1.pdf</p>
                        <a href=""><i class="mdi mdi-close right" style="transform: translateY(-40px);"></i></a>
                     </li>
                     <hr class="gray-dark">
                     <li>
                        <p class="gray-dark-text text-md">2. Adjunto2.txt</p>
                        <a href=""><i class="mdi mdi-close right" style="transform: translateY(-40px);"></i></a>
                     </li>
                  </ul>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>

<!-- solicitud aceptada emprendedor -->

<div>

   <div class="row">

      <!-- banner de vista de procesos -->

      <div class="large-12 columns">
         <div class="rows panel rounded z-depth-1 columns">
            <div class="large-1 columns">
               <img src="<?php echo e(Auth::user()->imagen_usuario); ?>"  class="img-carduser size80 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
            </div>
            <div class="large-11 columns">
               <small class="text-sm gray-base-text">Proceso de mentoria con:</small><br>
               <strong class="text-lg dark-text">Raul A. Rodriguéz</strong><br>
               <small class="text-sm gray-base-text">Solicitud aceptada</small>
            </div>
         </div>
      </div>

      <!-- componente formulario de sesion -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">
            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <h4 class="dark-text thin-text">Sesiones</h4>
            </div>
            <div class="panel-body" style="padding: 15px;">
               <div class="row">
                  <div class="large-1 columns">
                     <span>
                        <i class="mdi mdi-check sky-blue mdi-24px"></i>
                     </span>
                  </div>
                  <div class="large-11 columns">
                     <p class="text-md gray-base-text" style="margin:0;">Adriana ha aceptado tu solicitud de mentoria</p>
                     <a class="text-sm sky-blue-text" style="margin:0;">Has click aquí y revisa la disponibilidad de adriana en el calendario</a>
                  </div>
               </div>
               <br>

            </div>
         </div>
      </div>

      <!-- componente de chat -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">

            <!-- header chat -->

            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <div class="row">
                  <div class="large-6 columns">
                     <h4 class="dark-text thin-text">chat</h4>
                  </div>
                  <div class="large-6 columns">
                     <img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size30 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
                     <img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size30 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
                  </div>
               </div>
            </div>

            <!-- body chat -->

            <div class="panel-body">
               <div class="row" style="padding:1rem 0rem;">
                  <div class="large-12 columns">
                     <p class="text-md gray-light-text" style=""> &nbsp; <i class="mdi mdi-check sky-blue mdi-24px center"></i> Ahora puedes comenzar a chatear con adriana por aqui</p>
                  </div>
               </div>
            </div>

            <!-- footer chat -->

            <div class="panel-footer">
               <div class="row gray-light-alt-bg full-width" style="padding:15px;margin:0;">
                  <div class="large-11 columns">
                     <input type="text" style="background: lightgray;
                                       border-radius: 5px;
                                       border: none;
                                       margin: 0;
                                       text-indent:8px;">
                  </div>
                  <div class="large-1 columns">
                     <a>
                        <i class="mdi mdi-send gray-light mdi-24px center"></i>
                     </a>
                  </div>

               </div>
            </div>
         </div>
      </div>

      <!-- componente adjuntos -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">
            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <h4 class="dark-text thin-text">Documentos adjuntos</h4>
            </div>
            <div class="panel-body" style="padding: 15px;">
               <div class="rows">
                  <button class="btn btn-sm radius" style="padding: 4px 9px;text-transform: none;width: 14%;">Archivo</button>&nbsp;
                  <input type="text"  placeholder="Agrega un acuerdo aqui" style="width: 84%;"><br>

               </div>
            </div>
         </div>
      </div>
   </div>
</div>

<!-- solicitud aceptada mentor -->

<div>

   <div class="row">

      <!-- banner de vista de procesos -->

      <div class="large-12 columns">
         <div class="rows panel rounded z-depth-1 columns">
            <div class="large-1 columns">
               <img src="<?php echo e(Auth::user()->imagen_usuario); ?>"  class="img-carduser size80 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
            </div>
            <div class="large-11 columns">
               <small class="text-sm gray-base-text">Proceso de mentoria con:</small><br>
               <strong class="text-lg dark-text">Raul A. Rodriguéz</strong><br>
               <small class="text-sm gray-base-text">Solicitud aceptada</small>
            </div>
         </div>
      </div>

      <!-- componente formulario de sesion -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">
            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <h4 class="dark-text thin-text">Sesiones</h4>
            </div>
            <div class="panel-body" style="padding: 15px;">
               <div class="row">
                  <div class="large-1 columns">
                     <span>
                        <i class="mdi mdi-check sky-blue mdi-24px"></i>
                     </span>
                  </div>
                  <div class="large-11 columns">
                     <p class="text-md gray-base-text" style="margin:0;">Has aceptado la solicitud de Claudio</p>
                     <a class="text-sm sky-blue-text" style="margin:0;">Has click aquí para ir al calendario y gestionar tus tiempos como mentor</a>
                  </div>
               </div>
               <br>

            </div>
         </div>
      </div>

      <!-- componente de chat -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">

            <!-- header chat -->

            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <div class="row">
                  <div class="large-6 columns">
                     <h4 class="dark-text thin-text">chat</h4>
                  </div>
                  <div class="large-6 columns">
                     <img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size30 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
                     <img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size30 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
                  </div>
               </div>
            </div>

            <!-- body chat -->

            <div class="panel-body">
               <div class="row" style="padding:1rem 0rem;">
                  <div class="large-12 columns">
                     <p class="text-md gray-light-text" style=""> &nbsp; <i class="mdi mdi-check sky-blue mdi-24px center"></i> Ahora puedes comenzar a chatear con adriana por aqui</p>
                  </div>
               </div>
            </div>

            <!-- footer chat -->

            <div class="panel-footer">
               <div class="row gray-light-alt-bg full-width" style="padding:15px;margin:0;">
                  <div class="large-11 columns">
                     <input type="text" style="background: lightgray;
                                       border-radius: 5px;
                                       border: none;
                                       margin: 0;
                                       text-indent:8px;">
                  </div>
                  <div class="large-1 columns">
                     <a>
                        <i class="mdi mdi-send gray-light mdi-24px center"></i>
                     </a>
                  </div>

               </div>
            </div>
         </div>
      </div>

      <!-- componente adjuntos -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">
            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <h4 class="dark-text thin-text">Documentos adjuntos</h4>
            </div>
            <div class="panel-body" style="padding: 15px;">
               <div class="rows">
                  <button class="btn btn-sm radius" style="padding: 4px 9px;text-transform: none;width: 14%;">Archivo</button>&nbsp;
                  <input type="text"  placeholder="Agrega un acuerdo aqui" style="width: 84%;"><br>

               </div>
            </div>
         </div>
      </div>
   </div>
</div>

<!-- solicitud sin aceptar mentor -->

<div>

   <div class="row">

      <!-- banner de vista de procesos -->

      <div class="large-12 columns">
         <div class="rows panel rounded z-depth-1 columns gray-dark-bg">
            <div class="large-1 columns">
               <img src="<?php echo e(Auth::user()->imagen_usuario); ?>"  class="img-carduser size80 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
            </div>
            <div class="large-6 columns">
               <small class="text-xlg white-text">Raul A. Rodriguéz</small><br>
               <small class="text-md white-text">@Raulrodrigues  - <small class="text-mb gray-light-text">Bogotá - Colombia</small></small><br>
               <small class="text-md white-text">Lorem ipsum dolor sit amet, consectetur adipisicing elit.</small>
            </div>
            <div class="large-5 columns">
               <small class="text-md white-text right"><i class="mdi mdi-human-greeting"></i> &nbsp; <strong class="text-mb gray-light-text">Claudio Lorenzo</strong> te ha solicitado este proceso de mentoria </small><br>
               <div class="row" style="margin-top:20px;">
                  <div class="large-6 columns">
                     <button class="full-width btn-sm radius z-depth-1" style="padding: 5px 10px;"> Aceptar solicitud </button>
                  </div>
                  <div class="large-6 columns left">
                     <button class="full-width btn-sm radius z-depth-1 white-skyblue" style="padding: 5px 10px;"> <i class="mdi mdi-human-greeting"></i> Rechazar solicitud </button>
                  </div>
               </div>

            </div>
         </div>
      </div>

      <!-- componente formulario de sesion -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">
            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <h4 class="dark-text thin-text">Sesiones</h4>
            </div>
            <div class="panel-body" style="padding: 15px;">
               <div class="row">
                  <div class="large-1 columns">
                     <span>
                        <i class="mdi mdi-clock gray-light-text mdi-24px"></i>
                     </span>
                  </div>
                  <div class="large-11 columns">
                     <p class="text-md gray-light-text" style="margin:0;">Acepta la solicitud de mentoria de Claudio y gestiona tu disponibilidad</p>
                  </div>
               </div>
               <br>

            </div>
         </div>
      </div>

      <!-- componente de chat -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">

            <!-- header chat -->

            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <div class="row">
                  <div class="large-6 columns">
                     <h4 class="dark-text thin-text">chat</h4>
                  </div>
                  <div class="large-6 columns">
                     <img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size30 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
                     <img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size30 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
                  </div>
               </div>
            </div>

            <!-- body chat -->

            <div class="panel-body">
               <div class="row" style="padding:20px;">
                  <div class="large-1 columns">
                     <span>
                        <i class="mdi mdi-clock gray-light-text mdi-24px"></i>
                     </span>
                  </div>
                  <div class="large-11 columns">
                     <p class="text-md gray-light-text" style="margin:0;">Acepta la solicitud de mentoria de Claudio para comenzar a chatear</p>
                  </div>
               </div>
            </div>

            <!-- footer chat -->

            <div class="panel-footer">
               <div class="row gray-light-alt-bg full-width" style="padding:15px;margin:0;">
                  <div class="large-11 columns">
                     <input type="text" style="background: lightgray;
                                       border-radius: 5px;
                                       border: none;
                                       margin: 0;
                                       text-indent:8px;">
                  </div>
                  <div class="large-1 columns">
                     <a>
                        <i class="mdi mdi-send gray-light mdi-24px center"></i>
                     </a>
                  </div>

               </div>
            </div>
         </div>
      </div>

      <!-- componente adjuntos -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">
            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <h4 class="dark-text thin-text">Documentos adjuntos</h4>
            </div>
            <div class="panel-body" style="padding: 15px;">
               <div class="row">
                  <div class="large-1 columns">
                     <span>
                        <i class="mdi mdi-clock gray-light-text mdi-24px"></i>
                     </span>
                  </div>
                  <div class="large-11 columns">
                     <p class="text-md gray-light-text" style="margin:0;">Acepta la solicitud de mentoria de Claudio para subir adjuntos</p>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>

<!-- solicitud sin aceptar emprendedor-->

<div>

   <div class="row">

      <!-- banner de vista de procesos -->

      <div class="large-12 columns">
         <div class="rows panel rounded z-depth-1 columns gray-dark-bg">
            <div class="large-1 columns">
               <img src="<?php echo e(Auth::user()->imagen_usuario); ?>"  class="img-carduser size80 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
            </div>
            <div class="large-6 columns">
               <small class="text-sm white-text">Proceso de mentoria con:</small><br>
               <small class="text-lg white-text">Raul A. Rodriguéz</small><br>
               <small class="text-sm gray-light-text">Solicitud enviada</small>
            </div>


            <div class="large-5 columns">
               <small class="text-md white-text right"><i class="mdi mdi-clock gray-light-text"></i> &nbsp; Has solicitado este proceso de mentoria a  <strong class="text-mb gray-light-text">Claudio Lorenzo</strong></small><br>

                  <button class="full-width"
                         style="background: gray;
                     border: 1.5px solid white;
                     color: white;
                     border-radius: 4px;
                     font-size: 13px;
                     text-transform: none;
                     padding: 8px 0px;
                     bottom: -20px;">
                     <i class="mdi mdi-close"></i> &nbsp; Finalizar proceso de mentoria
                  </button>


            </div>
         </div>
      </div>

      <!-- componente formulario de sesion -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">
            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <h4 class="dark-text thin-text">Sesiones</h4>
            </div>
            <div class="panel-body" style="padding: 15px;">
               <div class="row">
                  <div class="large-1 columns">
                     <span>
                        <i class="mdi mdi-clock gray-light-text mdi-24px"></i>
                     </span>
                  </div>
                  <div class="large-11 columns">
                     <p class="text-md gray-light-text" style="margin:0;">Acepta la solicitud de mentoria de Claudio y gestiona tu disponibilidad</p>
                  </div>
               </div>
               <br>

            </div>
         </div>
      </div>

      <!-- componente de chat -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">

            <!-- header chat -->

            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <div class="row">
                  <div class="large-6 columns">
                     <h4 class="dark-text thin-text">chat</h4>
                  </div>
                  <div class="large-6 columns">
                     <img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size30 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
                     <img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size30 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
                  </div>
               </div>
            </div>

            <!-- body chat -->

            <div class="panel-body">
               <div class="row" style="padding:20px;">
                  <div class="large-1 columns">
                     <span>
                        <i class="mdi mdi-clock gray-light-text mdi-24px"></i>
                     </span>
                  </div>
                  <div class="large-11 columns">
                     <p class="text-md gray-light-text" style="margin:0;">Acepta la solicitud de mentoria de Claudio para comenzar a chatear</p>
                  </div>
               </div>
            </div>

            <!-- footer chat -->

            <div class="panel-footer">
               <div class="row gray-light-alt-bg full-width" style="padding:15px;margin:0;">
                  <div class="large-11 columns">
                     <input type="text" style="background: lightgray;
                                       border-radius: 5px;
                                       border: none;
                                       margin: 0;
                                       text-indent:8px;">
                  </div>
                  <div class="large-1 columns">
                     <a>
                        <i class="mdi mdi-send gray-light mdi-24px center"></i>
                     </a>
                  </div>

               </div>
            </div>
         </div>
      </div>

      <!-- componente adjuntos -->

      <div class="large-6 columns">
         <div class="panel z-depth-1 no-padding">
            <div class="panel-header gray-light-alt-bg" style="padding:15px;
                                                   margin:0;
                                                   border-bottom: 1px solid gray;
                                                   padding: 11px 20px 6px 20px;
                                                   margin: 0;">
               <h4 class="dark-text thin-text">Documentos adjuntos</h4>
            </div>
            <div class="panel-body" style="padding: 15px;">
               <div class="row">
                  <div class="large-1 columns">
                     <span>
                        <i class="mdi mdi-clock gray-light-text mdi-24px"></i>
                     </span>
                  </div>
                  <div class="large-11 columns">
                     <p class="text-md gray-light-text" style="margin:0;">Acepta la solicitud de mentoria de Claudio para subir adjuntos</p>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>


<!-- Formulario creacion  de mentores -->

<div>

   <div class="row">

      <!-- banner de vista de procesos -->

      <div class="large-12 columns">
         <div class="rows panel rounded z-depth-1 columns gray-dark-bg">
            <div class="large-1 columns">
               <img src="<?php echo e(Auth::user()->imagen_usuario); ?>"  class="img-carduser size80 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
            </div>
            <div class="large-11 columns">
               <p class="text-lg white-text">Hola <strong>Raul A. Rodriguéz</strong> Conviertete en mentor.</p>
               <p class="text-sm gray-light-text">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquam debitis dolorum fugit libero minus nam officiis quae quam, quasi rem reprehenderit, soluta suscipit voluptates? Aliquid dignissimos ea id ipsum odit?</p>
            </div>
         </div>
      </div>

      <!-- componente formulario de creacion de mentor -->

      <div class="large-12 columns">
         <div class="panel z-depth-1 no-padding">
            <div class="panel-body" style="padding: 15px;">
               <div class="row">
                  <div class="large-6 columns">
                     <h3>Especialidades (áreas de experiencia)</h3>
                     <select name="" id="">
                        <option value="">Elije tus especialidades</option>
                     </select>
                     <ul class="" style="list-style: none;">
                        <li>
                           <small class="gray-dark-text text-md">Especialidad 1</small>
                           <a href=""><i class="mdi mdi-close right"></i></a>
                        </li>
                        <hr class="gray-dark">
                        <li>
                           <small class="gray-dark-text text-md">Especialidad 2</small>
                           <a href=""><i class="mdi mdi-close right"></i></a>
                        </li>
                     </ul>
                  </div>
                  <div class="large-6 columns">
                     <h3>Sector de interés (industrias)</h3>
                     <select name="" id="">
                        <option value="">Elije tus sectores de interes</option>
                     </select>
                     <ul class="" style="list-style: none;">
                        <li>
                           <small class="gray-dark-text text-md">Industria 1</small>
                           <a href=""><i class="mdi mdi-close right"></i></a>
                        </li>
                        <hr class="gray-dark">
                        <li>
                           <small class="gray-dark-text text-md">Industria 2</small>
                           <a href=""><i class="mdi mdi-close right"></i></a>
                        </li>
                     </ul>
                  </div>
                  <div class="large-12 columns" style="margin-top:30px;">
                     <h3>Experiencia profesional</h3>
                     <p class="gray-base-text">
                     ¿Que roles ha desempeñado durante su carrera profesional? ¿Que experiencia le gustaria compartir en una relacion de mentoria? ¿De que logros se siente mas orgulloso?
                     </p>
                     <div class="input-field">
                        <textarea id="textarea1" class="materialize-textarea"></textarea>
                        <label for="textarea1" style="left:0px">Descripcion</label>
                     </div>
                  </div>
                  <div class="large-12 columns" style="margin-top:30px;">
                     <h3>¿ Comó le gustaría ayudar ?</h3>
                     <p class="gray-base-text">
                        ¿Que clase de retos de negocios le interesan mas? ¿Que actividades prefiere cuando brinda consejos a otros? ¿De que manera cree que su ayuda puede generar mas valor?
                     </p>
                     <div class="input-field">
                        <textarea id="textarea1" class="materialize-textarea"></textarea>
                        <label for="textarea1" style="left:0px">Descripcion</label>
                     </div>
                  </div>
                  <div class="large-6 columns">
                     <h3>Descripcion breve</h3>
                     <p class="gray-base-text">
                        Describe tu producto en un breve resumen para que sea visto rapidamente junto a otros productos
                     </p>
                     <select name="" id="">
                        <option value="">Mayor</option>
                     </select>
                  </div>
                  <div class="large-6 columns">
                     <h3>Nivel de desarrollo</h3>
                     <p class="gray-base-text">
                        ¿En qué nivel de desarrollo le gustaría apoyar más?
                     </p>
                     <input id="checkbox1" type="checkbox"><label for="checkbox1">Nivel 1</label><br>
                     <input id="checkbox2" type="checkbox"><label for="checkbox2">Nivel 2</label><br>
                     <input id="checkbox2" type="checkbox"><label for="checkbox2">Nivel 3</label><br>
                  </div>
               </div>
                  <p class="text-center" style="margin-top: 30px;">
                     Acepto los <a href="" class="sky-blue-text">terminos</a> y <a href="" class="sky-blue-text">politicas</a> de mentoria de la plataforma
                  </p>
               <button class="btn-sm z-depth-1 radius" style="display: block;margin:auto;">ser mentor</button>
            </div>
         </div>
      </div>

   </div>
</div>
	</script>


	
	<script type="text/template" id="rol-switch-mentoring-tpl">
        <!-- module navigation -->
		<div id="" class="wrapper-submenu-section  inst-bgcolor-secondary show-for-large-up">
            <div class="rows">
                <div class="small-12">
                    <div class="tabs-container">
                        <ul id="mentor-list-tabs-filter" class="tabs-sub-nav-alt tabs-route text-left" data-tab data-tab-init="is_hover:false">
							<li class="left tab-title">
								<a class="text-xlg">&nbsp; Mentorías  <i class="mdi mdi-presentation"></i></a>
							</li>
							<li class="tab-title <%- tab == 'preguntas' ? 'active' : '' %> small-offset-1">
                                <a href="<%- Route.route('mentoria.preguntas.index') %>" title="Principal" aria-controls="mentoring-questions">Principal</a>
                            </li>
                            <li class="tab-title <%- tab == 'mentores' ? 'active' : '' %>">
                                <a href="<%- Route.route('mentoria.mentores.index') %>" title="Mentores" aria-controls="mentoring-mentors">Mentores</a>
                            </li>
							<li class="tab-title <%- tab == 'process' ? 'active' : '' %>">
								<a href="<%- Route.route('mentoria.mentores.procesos.index') %>" title="Procesos" aria-controls="mentoring-process-main">Procesos de mentoria</a>
							</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- module responsive navigation -->
        <div id="module-responsive-nav-bar" class="wrapper-module-responsive-nav hide-for-large-up inst-bgcolor-secondary">
            <div class="row collapse">
                <div class="small-12 columns">
                    <dl class="sub-nav">
                        <button data-dropdown="drop-main-menu" aria-controls="drop-main-menu" aria-expanded="false" class="button dropdown right">Mentoría<i class="mdi mdi-chevron-down mdi-18 gutter-left vcenter"></i></button>
x                        <ul id="drop-main-menu" data-dropdown-content class="f-dropdown dropdown-main inst-bgcolor-secondary" aria-hidden="true">
                            <li class="tab-title <%- tab == 'mentores' ? 'active' : '' %>">
                                <a href="<%- Route.route('mentoria.mentores.index') %>" title="Mentores" aria-controls="mentoring-mentors">Mentores</a>
                            </li>
                            <li class="tab-title <%- tab == 'preguntas' ? 'active' : '' %>">
                                <a href="<%- Route.route('mentoria.preguntas.index') %>" title="Preguntas" aria-controls="mentoring-questions">Principal</a>
                            </li>
							<li class="tab-title <%- tab == 'process' ? 'active' : '' %>">
								<a href="<%- Route.route('mentoria.mentores.procesos.index') %>" title="Procesos" aria-controls="mentoring-process-main">Procesos de mentoria</a>
							</li>
                        </ul>
                    </dl>
                </div>
            </div>
        </div>
		
		<div class="row">
			<div class="small-12 columns">
				<div id="container-sections-mentoring" class="">
					<% if( jQuery.inArray(tab, ['preguntas','sesiones', 'disponibilidad','mentores', 'process']) !== -1 ) { %>

						<div class="row">
							<div class="small-12 columns">
								<div class="tabs-content section-content-mentoring">

									<section class="content <%- tab == 'mentores' ? 'active' : '' %>" id="mentoring-mentors">
										
									</section>

									<section class="content <%- tab == 'preguntas' ? 'active' : '' %>" id="mentoring-questions">
										
									</section>

									<section class="content <%- tab == 'process' ? 'active' : '' %>" id="mentoring-process-main">
										
										Gordo mk
									</section>

								</div>
							</div>
						</div>
					<% }else{ %>
						<section class="content" id="mentoring-create">
							
						</section>
					<% } %>
				</div>

			</div>
		</div>
	</script>

	<script type="text/template">

		<!-- finalizar proceso de mentoria-->

		<div>

			<div class="row">

				<!-- banner de vista de procesos -->

				<div class="large-12 columns">
					<div class="rows panel rounded z-depth-1 columns">
						<div class="large-1 columns">
							<img src="<?php echo e(Auth::user()->imagen_usuario); ?>"  class="img-carduser size80 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
						</div>
						<div class="large-7 columns">
							<small class="text-sm gray-base-text">Proceso de mentoria con:</small><br>
							<strong class="text-lg dark-text">Raul A. Rodriguéz</strong><br>
							<small class="text-sm gray-base-text">Ultima actividad de <strong> usuario </strong> hace <strong> 5 dias </strong> </small>
						</div>
						<div class="large-4 columns">
							<button class="full-width"
									style="background: white;
											border: 1.5px solid gray;
											color: gray;
											border-radius: 4px;
											font-size: 13px;
											text-transform: none;
											padding: 8px 0px;
											bottom: -40px;">
								<i class="mdi mdi-close"></i> &nbsp; Finalizar proceso de mentoria
							</button>
						</div>
					</div>
				</div>

				<!-- componente formulario de sesion -->

				<div class="large-6 columns">
					<div class="panel z-depth-1 no-padding">
						<div class="panel-header gray-light-alt-bg" style="padding:15px;
																					margin:0;
																					border-bottom: 1px solid gray;
																					padding: 11px 20px 6px 20px;
																					margin: 0;">
							<h4 class="dark-text thin-text">Desarrollo de sesiones</h4>
						</div>
						<div class="panel-body" style="padding: 15px;">
							<div class="rows">
								<strong>Descripcion de sesion</strong>
								<div class="input-field">
									<textarea id="textarea1" class="materialize-textarea"></textarea>
									<label for="textarea1" style="left:0px">Descripcion</label>
								</div>
								<strong>Objetivos</strong><br><br>
								<p class="gray-dark-text text-md">1. Objetivos 1</p>
								<hr class="gray-dark">
								<p class="gray-dark-text text-md">2. Objetivos 2</p><br>
								<strong>Acuerdos</strong><br><br>
								<input type="text"  placeholder="Agrega un acuerdo aqui" style="display:inline-block;width: 85%;"> &nbsp;
								<button class="btn radius"><i class="mdi mdi-plus text-center" style="display:block;margin:auto;"></i></button>
								<div class="large-12">
									<p class="gray-dark-text text-md">1. Acuerdo 1</p>
									<a href=""><i class="mdi mdi-close right" style="transform: translateY(-40px);"></i></a>
								</div>
								<hr class="gray-dark">
								<div class="large-12">
									<p class="gray-dark-text text-md">2. Acuerdo 2</p>
									<a href=""><i class="mdi mdi-close right" style="transform: translateY(-40px);"></i></a>
								</div>
							</div>
						</div>
					</div>
				</div>


				<!-- componente de chat -->

				<div class="large-6 columns">
					<div class="panel z-depth-1 no-padding">

						<!-- header chat -->

						<div class="panel-header gray-light-alt-bg" style="padding:15px;
																					margin:0;
																					border-bottom: 1px solid gray;
																					padding: 11px 20px 6px 20px;
																					margin: 0;">
							<div class="row">
								<div class="large-6 columns">
									<h4 class="dark-text thin-text">chat</h4>
								</div>
								<div class="large-6 columns">
									<img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size30 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
									<img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size30 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
								</div>
							</div>
						</div>

						<!-- body chat -->

						<div class="panel-body">
							<div class="row" style="padding:30px;">
								<div class="large-1 columns">
									<img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size60 rounded-img" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
								</div>
								<div class="panel large-10 large-offset-1 columns gray-light-alt-bg" style="border:0;border-radius:10px;">
									<p class="text-sm dark-text" style="margin:0;">Ricardo P. Sheppherd  - &nbsp; <small class="text-sm gray-base-text">Lunes 22 de abril del 2020, 17:20 </small></p>
									<p class="text-sm gray-dark-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Cumque rerum porro necessitatibus vel sapiente!</p>
								</div>
								<div class="panel large-10 columns gray-light-alt-bg" style="border:0;margin-bottom: 3rem;border-radius:10px;">
									<p class="text-sm dark-text" style="margin:0;">Ricardo P. Sheppherd  - &nbsp; <small class="text-sm gray-base-text">Lunes 22 de abril del 2020, 17:20 </small></p>
									<p class="text-sm gray-dark-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Cumque rerum porro necessitatibus vel sapiente!</p>
								</div>
								<div class="large-1 columns">
									<img src="<?php echo e(Auth::user()->imagen_usuario); ?>" class="img-carduser size60 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
								</div>
							</div>
						</div>

						<!-- footer chat -->

						<div class="panel-footer">
							<div class="row gray-light-alt-bg full-width" style="padding:15px;margin:0;">
								<div class="large-11 columns">
									<input type="text" style="background: lightgray;
																	border-radius: 5px;
																	border: none;
																	margin: 0;
																	text-indent:8px;">
								</div>
								<div class="large-1 columns">
									<a>
										<i class="mdi mdi-send gray-light mdi-24px center"></i>
									</a>
								</div>

							</div>
						</div>
					</div>
				</div>

				<!-- componente adjuntos -->

				<div class="large-6 columns">
					<div class="panel z-depth-1 no-padding">
						<div class="panel-header gray-light-alt-bg" style="padding:15px;
																					margin:0;
																					border-bottom: 1px solid gray;
																					padding: 11px 20px 6px 20px;
																					margin: 0;">
							<h4 class="dark-text thin-text">Documentos adjuntos</h4>
						</div>
						<div class="panel-body" style="padding: 15px;">
							<div class="rows">
								<button class="btn btn-sm radius" style="padding: 4px 9px;text-transform: none;width: 14%;">Archivo</button>&nbsp;
								<input type="text"  placeholder="Agrega un acuerdo aqui" style="width: 84%;"><br>
								<ul class="" style="list-style: none;">
									<li>
										<p class="gray-dark-text text-md">1. Adjunto1.pdf</p>
										<a href=""><i class="mdi mdi-close right" style="transform: translateY(-40px);"></i></a>
									</li>
									<hr class="gray-dark">
									<li>
										<p class="gray-dark-text text-md">2. Adjunto2.txt</p>
										<a href=""><i class="mdi mdi-close right" style="transform: translateY(-40px);"></i></a>
									</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

	</script>


	<script type="text/template" id="mentoring-process">


<div id="container-sections-mentoring" class="">

			<div class="row" style="margin-top: 30px;">


			<!-- conviertete en mentor -->

			<div class="large-12 columns" id="notification-add">
				<p class="text-center text-md thin-text gray-base-text">Aún no eres mentor &nbsp; <button class="btn btn-sm white-text radius "><i class="mdi mdi-tie white-text"></i>&nbsp; Conviértete en mentor</button> &nbsp; y obtén beneficios ayudando a otros a lograr sus metas</p>
				<hr>
			</div>

			<!-- soluciones de sesion -->

			<div class="large-12 columns">
				<h4 class="text-lg gray-base-text">Solicitudes de sesión</h4>


				<div class="rows panel rounded z-depth-1 columns">
					<div class="large-1 columns">
						<img src="<?php echo e(Auth::user()->imagen_usuario); ?>"  class="img-carduser size60 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
					</div>
					<div class="large-4 columns">
						<h4 class="text-md gray-base-text">Cómo puedo saber el valor potencial de ventas</h4>
						<p class="text-sm gray-base-text">Creado por <a class="sky-blue-text">@andrestobon</a> ahora</p>
					</div>
					<div class="large-3 columns">
						<h5 class="text-sm gray-base-text">
										<span class="circle-entrepreneurship mentor icon-18 tip-top radius" data-tooltip aria-haspopup="true" title="Tu rol es Mentor" data-options="disable_for_touch:true">
											<i class="mdi mdi-tie white-text"></i>
										</span>
							&nbsp;Tu rol es mentor
						</h5>
					</div>
					<div class="large-3 columns">
						<p class="text-sm gray-base-text">Nueva solicitud de sesión</p>
						<h4 class="text-md sky-blue-text"><a>Aceptar solicitud</a></h4>
					</div>
					<div class="large-1 columns">
								<span  data-tooltip aria-haspopup="true"  title="Solicitud pendiente">
									<i class="mdi mdi-24px mdi-human-greeting sky-blue-text"></i>
								</span>
					</div>
				</div>

			</div>

			<!-- solicitudes de mentoria -->

			<div class="large-12 columns">
				<h4 class="text-lg gray-base-text">Solicitudes de mentoria</h4>
				<div class="rows panel rounded z-depth-1 columns">
					<div class="large-1 columns">
						<img src="<?php echo e(Auth::user()->imagen_usuario); ?>"  class="img-carduser size60 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
					</div>
					<div class="large-4 columns">
						<h4 class="text-md gray-base-text">Cómo puedo saber el valor potencial de ventas</h4>
						<p class="text-sm gray-base-text">Creado por <a class="sky-blue-text">@andrestobon</a> ahora</p>
					</div>
					<div class="large-3 columns">
						<h5 class="text-sm gray-base-text">
										<span class="circle-entrepreneurship mentor icon-18 tip-top radius" data-tooltip aria-haspopup="true" title="Tu rol es Mentor" data-options="disable_for_touch:true">
											<i class="mdi mdi-tie white-text"></i>
										</span>
							&nbsp;Tu rol es mentor
						</h5>
					</div>
					<div class="large-3 columns">
						<p class="text-sm gray-base-text">Nueva solicitud de sesión</p>
						<h4 class="text-md sky-blue-text"><a>Aceptar solicitud</a></h4>
					</div>
					<div class="large-1 columns">
								<span  data-tooltip aria-haspopup="true"  title="Solicitud pendiente">
									<i class="mdi mdi-24px mdi-human-greeting sky-blue-text"></i>
								</span>

					</div>
				</div>
				<div class="rows panel rounded z-depth-1 columns">
					<div class="large-1 columns">
						<img src="<?php echo e(Auth::user()->imagen_usuario); ?>"  class="img-carduser size60 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
					</div>
					<div class="large-4 columns">
						<h4 class="text-md gray-base-text">Cómo puedo saber el valor potencial de ventas</h4>
						<p class="text-sm gray-base-text">Creado por <a class="sky-blue-text">@andrestobon</a> ahora</p>
					</div>
					<div class="large-3 columns">
						<h5 class="text-sm gray-base-text">
										<span class="circle-entrepreneurship entrepreneur icon-18 tip-top radius" data-tooltip aria-haspopup="true" title="Tu rol es emprendedor" data-options="disable_for_touch:true">
											<i class="mdi mdi-lightbulb white-text"></i>
										</span>
							&nbsp;Tu rol es emprendedor
						</h5>
					</div>
					<div class="large-3 columns">
						<p class="text-sm gray-base-text">Nueva solicitud de sesión</p>
						<h4 class="text-md gray-base-text">Tu<small class="text-sm tiny-text gray-light-text"> - 05 - 08 - 2018</small></h4>
					</div>
					<div class="large-1 columns">
									<span  data-tooltip aria-haspopup="true"  title="Solicitud pendiente">
										<i class="mdi mdi-24px mdi-clock gray-base-text"></i>
									</span>

					</div>

				</div>
			</div>

			<!-- mentorias -->

			<div class="large-12 columns">
				<h4 class="text-lg gray-base-text">Mentorías</h4>
				<div class="rows panel rounded z-depth-1 columns">
					<div class="large-1 columns">
						<img src="<?php echo e(Auth::user()->imagen_usuario); ?>"  class="img-carduser size60 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
					</div>
					<div class="large-4 columns">
						<h4 class="text-md gray-base-text">Cómo puedo saber el valor potencial de ventas</h4>
						<p class="text-sm gray-base-text">Creado por ti hace 11 horas</p>
					</div>
					<div class="large-3 columns">
						<h5 class="text-sm gray-base-text">
										<span class="circle-entrepreneurship entrepreneur icon-18 tip-top radius" data-tooltip aria-haspopup="true" title="Tu rol es Mentor" data-options="disable_for_touch:true">
											<i class="mdi mdi-lightbulb white-text"></i>
										</span>
							&nbsp;Tu rol es emprendedor
						</h5>
					</div>
					<div class="large-3 columns">
						<p class="text-sm gray-base-text">Ultima actividad</p>
						<h4 class="text-md gray-base-text">Tu<small class="text-sm tiny-text gray-light-text"> - Ayer</small></h4>
					</div>
					<div class="large-1 columns">
								<span  data-tooltip aria-haspopup="true" title="Solicitud de mentoría pendiente">
									<i class="mdi mdi-24px mdi-check gray-base-text"></i>
								</span>
					</div>


				</div>
			</div>
		</div>

	</script>


	
	<script type="text/template" id="mentor-list-tpl">
		<div class="row">

			<!-- seccion de conviertete en mentor -->

			<div class="large-12 columns" id="notification-add">
				<p class="text-center text-md thin-text gray-base-text">Aún no eres mentor &nbsp; <button class="btn btn-sm white-text radius "><i class="mdi mdi-tie white-text"></i>&nbsp; Conviértete en mentor</button> &nbsp; y obtén beneficios ayudando a otros a lograr sus metas</p>
				<hr>
			</div>

			<!-- filtro -->

			<div class="small-3 columns panel radius z-depth-1">
			  <!--


			  CODIGO ANTERIOR


			  <div class="block-filters-choice">
				<?php echo Form::open(array('url' => null, 'method' => 'POST', 'id' => 'form-filters-mentor')); ?>

					<label class="label single text-left">Filtra tu búsqueda</label>
					<div class="row">
						<div class="small-12 columns input-field">
							<select name="specialty" id="specialty" class="browser-default choice-select-deselect change-choice" required data-placeholder="Seleccione una especialidad" placeholder="Seleccione una especialidad">
								<option></option>
								<?php $__currentLoopData = App\Especialidad::getSpecialties(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
									<option value="<?php echo e($key); ?>" <%- dataFilter.specialty == '<?php echo e($key); ?>' ? 'selected': ''%>><?php echo e($value); ?></option>
								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
							</select>
						</div>
					</div>
					<div class="row">
						<div class="small-12 columns input-field">
							<select name="sectors" id="sectors" class="browser-default choice-select-deselect change-choice" required data-placeholder="Seleccione sector interés" placeholder="Seleccione sector interés">
								<option></option>
								<?php $__currentLoopData = App\SectorEconomico::getEconomicSectorsList(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
									<option value="<?php echo e($key); ?>" <%- dataFilter.sectors == '<?php echo e($key); ?>' ? 'selected': ''%>><?php echo e($value); ?></option>
								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
							</select>
						</div>
					</div>
					<div class="row">
						<div class="small-12 columns input-field">
							<select name="level" id="level" class="browser-default choice-select-deselect change-choice" required data-placeholder="Seleccione nivel de desarrollo" placeholder="Seleccione nivel de desarrollo">
								<option></option>
								<?php $__currentLoopData = App\EtapaProyecto::getStagesList(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
									<option value="<?php echo e($key); ?>" <%- dataFilter.level == '<?php echo e($key); ?>' ? 'selected': ''%>><?php echo e($value); ?></option>
								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
							</select>
						</div>
					</div>
				<?php echo Form::close(); ?>




			</div>-->

			<!-- nuevo filtro -->

		  	<div class="block-filters-choice">

					  <?php echo Form::open(array('url' => null, 'method' => 'POST', 'id' => 'form-filters-mentor')); ?>


					  <!-- input para busqueda de mentores por nombre-->

					  <div class="row">
						  <div class="small-12 columns input-field">
							  <input type="text" placeholder="Buscar un mentor" >
							  <span class="mdi mdi-magnify" id="mentoring-name-search-icon"></span>
						  </div>
					  </div>

					  <!-- select para busqueda de mentores por tema-->

					  <div class="row">
						  <div class="small-12 columns input-field">
							  <select name="topic" id="topic" class="browser-default choice-select-deselect change-choice" required data-placeholder="Tema" placeholder="Tema">
								  <option></option>
							  </select>
						  </div>
					  </div>

					  <!-- select para busqueda de mentores por sector-->

					  <div class="row">
						  <div class="small-12 columns input-field">
							  <select name="sectors" id="sectors" class="browser-default choice-select-deselect change-choice" required data-placeholder="Sector" placeholder="Sector">
							  </select>
						  </div>
					  </div>

					  <!-- select para busqueda de mentores por Etapa-->

					  <div class="row">
						  <div class="small-12 columns input-field">
							  <select name="level" id="level" class="browser-default choice-select-deselect change-choice" required data-placeholder="Etapa" placeholder="Etapa">
							  </select>
						  </div>
					  </div>

					  <!-- select para busqueda de mentores por ciudad-->

					  <div class="row">
						  <div class="small-12 columns input-field">
							  <select name="cities" id="cities" class="browser-default choice-select-deselect change-choice" required data-placeholder="Ciudad" placeholder="Ciudad">
							  </select>
						  </div>
					  </div>

					  <!-- select para busqueda de mentores por programa-->

					  <div class="row">
						  <div class="small-12 columns input-field">
							  <select name="programs" id="programs" class="browser-default choice-select-deselect change-choice" required data-placeholder="Programa" placeholder="Programa">
							  </select>
						  </div>
					  </div>
					  <?php echo Form::close(); ?>

				  </div>
			</div>

			<!-- renderizacion de mentores -->

			<div class="small-9 columns">
				<div class="content-data-list">
					<ul id="list-mentoring-mentor" class="mobile-block-grid-1 tablet-block-grid-3 browse-list-carduser no-padding">
						
					</ul>
				</div>
			</div>
		</div>
	</script>

	
	<script type="text/template" id="mentor-item-tpl">
		<div class="item-carduser-list item-wrap-list panel radius no-padding z-depth-1">
			<div class="top-item-carduser">
				<ul class="inline-list-grid">
					<li class="has-image">
						<a href="<%- Route.route('mentoria.mentores.show', {'mentores': nickname_usuario}) %>">
							<img src="<%= imagen_usuario %>" alt="<%- nombre_usuario %>" class="img-carduser size50" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
						</a>
					</li>
					<li>
						<ul class="no-bullet">
							<li>
								<a href="<%- Route.route('mentoria.mentores.show', {'mentores': nickname_usuario}) %>" title="<%- nombre_usuario %>"><h6 class="bold-header carduser-name inst-color-secondary bold-text"><%- nombre_usuario %></h6></a>
							</li>
							<li>
								<a href="<%- window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario %>"><span class="text-sm dark-text"><%= window.Misc.strToNickname(nickname_usuario) %></span></a>
							</li>
							<li>
								<span class="text-sm thin-text gray-base-text"><i class="mdi mdi-map-marker-radius mdi-14 mdi-center"></i><%- nombre_ciudad %><%- nombre_pais ? ', '+ nombre_pais : '' %></span>
							</li>
						</ul>
					</li>
				</ul>
			</div>

			<div class="content-item-carduser no-border">
				<dl class="inner-sections-carduser">
					<dd>
						<p class="text-xmd thin-text gray-base-text"><%- nombre_especialidad %></p>
					</dd>
					<dd>
						<div class="section-description-card section-footer">
							<p class="text-xmd thin-text gray-base-text">En qué puedo ayudar:</p>
							<% if(specialties.length) { %>
								<ul class="browser-default disc gray-base-text">
									<% _.each(specialties, function (specialty) { %>
										<li><p class="text-xmd thin-text gray-base-text"><%- specialty.nombre_especialidad %></p></li>
									<% }) %>
								</ul>
							<% } %>
						</div>
						<br>
					</dd>
					<dd>
						<a href="<%- Route.route('mentoria.mentores.show', {'mentores': nickname_usuario}) %>" class="right">VER MÁS</a>
					</dd>
				</dl>
			</div>
	    </div>
	</script>

	
	<script type="text/template" id="mentoring-viewquestions-tpl">
		<div id="container-sections-mentoring" class="">
			<div class="row" style="margin-top: 30px;">
				<div class="large-12 columns" id="notification-add">
					<p class="text-center text-md thin-text gray-base-text">Aún no eres mentor &nbsp; <button class="btn btn-sm white-text radius "><i class="mdi mdi-tie white-text"></i>&nbsp; Conviértete en mentor</button> &nbsp; y obtén beneficios ayudando a otros a lograr sus metas</p>
					<hr>
				</div>

				<!-- mentorias activas -->

				<div class="large-12 columns">
					<h4 class="text-lg gray-base-text">Mentorías activas</h4>
					<div class="rows panel rounded z-depth-1 columns">
						<div class="large-1 columns">
							<img src="<?php echo e(Auth::user()->imagen_usuario); ?>"  class="img-carduser size60 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
						</div>
						<div class="large-4 columns">
							<h4 class="text-md gray-base-text">Cómo puedo saber el valor potencial de ventas</h4>
							<p class="text-sm gray-base-text">Creado por ti hace 11 horas</p>
						</div>
						<div class="large-3 columns">
							<h5 class="text-sm gray-base-text">
										<span class="circle-entrepreneurship entrepreneur icon-18 tip-top radius" data-tooltip aria-haspopup="true" title="Tu rol es Mentor" data-options="disable_for_touch:true">
											<i class="mdi mdi-lightbulb white-text"></i>
										</span>
								&nbsp;Tu rol es emprendedor
							</h5>
						</div>
						<div class="large-4 columns">
							<p class="text-sm gray-base-text">Ultima actividad</p>
							<h4 class="text-md gray-base-text">Raul A. Rodriguéz<small class="text-sm tiny-text gray-light-text"> - 05 - 08 - 2018</small></h4>
						</div>

					</div>
					<div class="rows panel rounded z-depth-1 columns">
						<div class="large-1 columns">
							<img src="<?php echo e(Auth::user()->imagen_usuario); ?>"  class="img-carduser size60 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
						</div>
						<div class="large-4 columns">
							<h4 class="text-md gray-base-text">Cómo puedo saber el valor potencial de ventas</h4>
							<p class="text-sm gray-base-text">Creado por <a class="sky-blue-text">@andrestobon</a> ahora</p>
						</div>
						<div class="large-3 columns">
							<h5 class="text-sm gray-base-text">
										<span class="circle-entrepreneurship mentor icon-18 tip-top radius" data-tooltip aria-haspopup="true" title="Tu rol es Mentor" data-options="disable_for_touch:true">
											<i class="mdi mdi-tie white-text"></i>
										</span>
								&nbsp;Tu rol es mentor
							</h5>
						</div>
						<div class="large-4 columns">
							<p class="text-sm gray-base-text">Ultima actividad</p>
							<h4 class="text-md gray-base-text">Tu<small class="text-sm tiny-text gray-light-text"> - Ayer</small></h4>
						</div>

					</div>
				</div>

				<!-- soluciones de sesion -->

				<div class="large-12 columns">
					<h4 class="text-lg gray-base-text">Solicitudes de sesión</h4>

					<div class="rows panel rounded z-depth-1 columns">
						<div class="large-1 columns">
							<img src="<?php echo e(Auth::user()->imagen_usuario); ?>"  class="img-carduser size60 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
						</div>
						<div class="large-4 columns">
							<h4 class="text-md gray-base-text">Cómo puedo saber el valor potencial de ventas</h4>
							<p class="text-sm gray-base-text">Creado por <a class="sky-blue-text">@andrestobon</a> ahora</p>
						</div>
						<div class="large-3 columns">
							<h5 class="text-sm gray-base-text">
										<span class="circle-entrepreneurship mentor icon-18 tip-top radius" data-tooltip aria-haspopup="true" title="Tu rol es Mentor" data-options="disable_for_touch:true">
											<i class="mdi mdi-tie white-text"></i>
										</span>
								&nbsp;Tu rol es mentor
							</h5>
						</div>
						<div class="large-3 columns">
							<p class="text-sm gray-base-text">Nueva solicitud de sesión</p>
							<h4 class="text-md sky-blue-text"><a>Aceptar solicitud</a></h4>
						</div>
						<div class="large-1 columns">
									<span  data-tooltip aria-haspopup="true"  title="Solicitud pendiente">
										<i class="mdi mdi-24px mdi-human-greeting sky-blue-text"></i>
									</span>

						</div>

					</div>
				</div>

				<!-- solicitud de mentoria -->

				<div class="large-12 columns">
					<h4 class="text-lg gray-base-text">Solicitudes de mentoria</h4>
					<div class="rows panel rounded z-depth-1 columns">
						<div class="large-1 columns">
							<img src="<?php echo e(Auth::user()->imagen_usuario); ?>"  class="img-carduser size60 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
						</div>
						<div class="large-4 columns">
							<h4 class="text-md gray-base-text">Cómo puedo saber el valor potencial de ventas</h4>
							<p class="text-sm gray-base-text">Creado por <a class="sky-blue-text">@andrestobon</a> ahora</p>
						</div>
						<div class="large-3 columns">
							<h5 class="text-sm gray-base-text">
										<span class="circle-entrepreneurship mentor icon-18 tip-top radius" data-tooltip aria-haspopup="true" title="Tu rol es Mentor" data-options="disable_for_touch:true">
											<i class="mdi mdi-tie white-text"></i>
										</span>
								&nbsp;Tu rol es mentor
							</h5>
						</div>
						<div class="large-3 columns">
							<p class="text-sm gray-base-text">Nueva solicitud de sesión</p>
							<h4 class="text-md sky-blue-text"><a>Aceptar solicitud</a></h4>
						</div>
						<div class="large-1 columns">
									<span  data-tooltip aria-haspopup="true"  title="Solicitud pendiente">
										<i class="mdi mdi-24px mdi-human-greeting sky-blue-text"></i>
									</span>

						</div>

					</div>
					<div class="rows panel rounded z-depth-1 columns">
						<div class="large-1 columns">
							<img src="<?php echo e(Auth::user()->imagen_usuario); ?>"  class="img-carduser size60 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
						</div>
						<div class="large-4 columns">
							<h4 class="text-md gray-base-text">Cómo puedo saber el valor potencial de ventas</h4>
							<p class="text-sm gray-base-text">Creado por <a class="sky-blue-text">@andrestobon</a> ahora</p>
						</div>
						<div class="large-3 columns">
							<h5 class="text-sm gray-base-text">
										<span class="circle-entrepreneurship entrepreneur icon-18 tip-top radius" data-tooltip aria-haspopup="true" title="Tu rol es emprendedor" data-options="disable_for_touch:true">
											<i class="mdi mdi-lightbulb white-text"></i>
										</span>
								&nbsp;Tu rol es emprendedor
							</h5>
						</div>
						<div class="large-3 columns">
							<p class="text-sm gray-base-text">Nueva solicitud de sesión</p>
							<h4 class="text-md gray-base-text">Tu<small class="text-sm tiny-text gray-light-text"> - 05 - 08 - 2018</small></h4>
						</div>
						<div class="large-1 columns">
									<span  data-tooltip aria-haspopup="true"  title="Solicitud pendiente">
										<i class="mdi mdi-24px mdi-clock gray-base-text"></i>
									</span>

						</div>

					</div>
				</div>

				<!-- mentores destacados -->

				<h4 class="text-lg gray-base-text">Mentores destacados</h4>
				<div class="large-3 columns">
					<div class="rows panel rounded z-depth-1 columns">
						<div class="large-4 columns">
							<img src="<?php echo e(Auth::user()->imagen_usuario); ?>"  class="img-carduser size60 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
						</div>
						<div class="large-8 columns">
							<h4 class="text-md gray-base-text">Raul A. Rodriguéz</h4>
							<a class="">@andrestobon</a><br>
							<small class="text-sm gray-base-text tiny-text"><i class="mdi mdi-18px mdi-map-marker-radius "></i> Bogotá, Colombia</small>
							<span  data-tooltip aria-haspopup="true"  title="Solicitud pendiente">
										<i class="mdi mdi-24px mdi-certificate gray-base-text right"></i>
									</span>
						</div>
					</div>
				</div>
				<div class="large-3 columns">
					<div class="rows panel rounded z-depth-1 columns">
						<div class="large-4 columns">
							<img src="<?php echo e(Auth::user()->imagen_usuario); ?>"  class="img-carduser size60 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
						</div>
						<div class="large-8 columns">
							<h4 class="text-md gray-base-text">Raul A. Rodriguéz</h4>
							<a class="">@andrestobon</a><br>
							<small class="text-sm gray-base-text tiny-text"><i class="mdi mdi-18px mdi-map-marker-radius "></i> Bogotá, Colombia</small>
							<span  data-tooltip aria-haspopup="true"  title="Solicitud pendiente">
										<i class="mdi mdi-24px mdi-certificate gray-base-text right"></i>
									</span>
						</div>
					</div>
				</div>
				<div class="large-3 columns">
					<div class="rows panel rounded z-depth-1 columns">
						<div class="large-4 columns">
							<img src="<?php echo e(Auth::user()->imagen_usuario); ?>"  class="img-carduser size60 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
						</div>
						<div class="large-8 columns">
							<h4 class="text-md gray-base-text">Raul A. Rodriguéz</h4>
							<a class="">@andrestobon</a><br>
							<small class="text-sm gray-base-text tiny-text"><i class="mdi mdi-18px mdi-map-marker-radius "></i> Bogotá, Colombia</small>
							<span  data-tooltip aria-haspopup="true"  title="Solicitud pendiente">
										<i class="mdi mdi-24px mdi-certificate gray-base-text right"></i>
									</span>
						</div>
					</div>
				</div>
				<div class="large-3 columns">
					<div class="rows panel rounded z-depth-1 columns">
						<div class="large-4 columns">
							<img src="<?php echo e(Auth::user()->imagen_usuario); ?>"  class="img-carduser size60 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
						</div>
						<div class="large-8 columns">
							<h4 class="text-md gray-base-text">Raul A. Rodriguéz</h4>
							<a class="">@andrestobon</a><br>
							<small class="text-sm gray-base-text tiny-text"><i class="mdi mdi-18px mdi-map-marker-radius "></i> Bogotá, Colombia</small>
							<span  data-tooltip aria-haspopup="true"  title="Solicitud pendiente">
											<i class="mdi mdi-24px mdi-certificate gray-base-text right"></i>
										</span>
						</div>
					</div>
				</div>

			</div>


		</div>



	</script>

	
	<script type="text/template" id="mentoring-question-tpl">
	    <td class="vcenter">
	    	<i class="mdi mdi-21 <%- is_open ? 'mdi-lock-open-outline' : 'mdi-lock' %>"></i>
	    </td>
	    <td>
	    	<ul class="inline-list-grid">
	    			<a href="<%- window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario_emprendedor %>">
	    				<img src="<%= imagen_usuario_emprendedor %>" alt="<%- nombre_usuario_emprendedor %>" class="rounded-img size45" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">

	    		</li>
	    		<li>
	    			<a href="#" title="<%- descripcion_asesoria %>" class="link-title tp_link-title"> <span class="inst-color-secondary"> <%- window.Misc.maxLen(nombre_emprendimiento, 20) %>: </span><%- window.Misc.maxLen(descripcion_asesoria, 100) %></a>
			        <span class="thin-text text-sm gray-dark-text linear-span">Creado por
			        	<a href="<%= window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario_emprendedor %>" class="inst-color-secondary"><%= window.Misc.strToNickname(nickname_usuario_emprendedor) %></a>
			        	<%- window.moment([fecha_asesoria, hora_asesoria].join(''), "YYYY MM DD HH mm ss").format("D MMMM YYYY, h:mm a") %>
			        </span>
	    		</li>
	    	</ul>
	    </td>
	    <td class="text-center">
	    	<% if(mentor){ %>
	    		<span class="circle-entrepreneurship mentor icon-21 tip-top radius" data-tooltip aria-haspopup="true" title="Tu rol es Mentor" data-options="disable_for_touch:true">
		    		<i class="mdi mdi-tie"></i>
	    		</span>
		    <% }else{ %>
		    	<span class="circle-entrepreneurship entrepreneur icon-21 tip-top radius" data-tooltip aria-haspopup="true" title="Tu rol es Emprendedor" data-options="disable_for_touch:true">
		    		<i class="mdi mdi-lightbulb"></i>
		    	</span>
		    <% } %>
	    </td>
	    <td class="text-left">
	    	<%- nombre_tipo_asesoria %>
	    </td>
		<% if( codigo_estado == window._tp.getState['active'] ){ %>
	    <td class="text-right">
	    	<% if( mentor && !evaluation_mentor || emprendedor && !evaluation_entrepreneur ){ %>
				<a href="#" class="button xsmall sky-blue radius btn-lowerc btn-clean-margin" data-dropdown="drop-opts-mentoring-question1" aria-controls="drop-opts-mentoring-question" data-options="is_hover:false;align:bottom">Opciones</a>
				<ul id="drop-opts-mentoring-question1" data-dropdown-content class="opts-action-dropdown radius arrow text-left" aria-hidden="true">
					<li>
						<a id="opt-close-mentoring-question" href="<%- Route.route('mentoria.preguntas.evaluacion.mentor.create', {'user': codigo_asesoria}) %>">Finalizar pregunta</a>
					</li>
					<!-- <li>
						<a href="#">Solicitar sesión</a>
					</li> -->
				</ul>
			<% } %>
	    </td>
        <% } else if( codigo_estado == window._tp.getState['closed'] ){ %>
	    <td class="text-right">
	    	<% if( mentor && !evaluation_mentor || emprendedor && !evaluation_entrepreneur ){ %>
				<a href="#" class="button xsmall sky-blue radius btn-lowerc btn-clean-margin" data-dropdown="drop-opts-mentoring-question2" aria-controls="drop-opts-mentoring-question" data-options="is_hover:false;align:bottom">Opciones</a>
				<ul id="drop-opts-mentoring-question2" data-dropdown-content class="opts-action-dropdown radius arrow text-left" aria-hidden="true">
					<li>
						<a id="opt-evaluate-mentoring-question" href="<%- Route.route('mentoria.preguntas.evaluacion.mentor.create', {'user': codigo_asesoria}) %>">Evaluar</a>
					</li>
				</ul>
			<% }else{ %>
                <%- nombre_estado %>
            <% } %>
	    </td>
		<% }else{ %>
			<td class="text-center">
				<% if( codigo_estado == window._tp.getState['pending'] ){ %>
					<% if( mentor && !evaluation_mentor ){ %>
						<%- nombre_estado %> por aprobar
					<% } %>

					<% if( emprendedor && !evaluation_entrepreneur ){ %>
						<%- nombre_estado %> por aprobación
					<% } %>
				<% } %>

				<% if( codigo_estado == window._tp.getState['rejected'] ){ %>
					<%- nombre_estado %>
				<% } %>
			</td>
		<% } %>
	</script>

	
	<script type="text/template" id="mentoring-question-list-tpl">
		<div class="item-carduser-list item-wrap-list radius">
			<div class="top-item-carduser">
				<ul class="inline-list-grid">
					<li class="has-image">
						<a href="<%- window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario_emprendedor %>">
							<img src="<%= imagen_usuario_emprendedor %>" alt="<%- nombre_usuario_emprendedor %>" class="img-carduser size50" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
						</a>
					</li>
					<li>
						<ul class="no-bullet">
							<li>
								<h6 class="bold-header carduser-name inst-color-secondary">
									<a href="<%- window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario_emprendedor %>"><%- nombre_usuario_emprendedor %></a>
								</h6>
							</li>
							<li>
								<a href="<%- window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario_emprendedor %>">
									<span class="text-sm dark-text"><%- window.Misc.strToNickname(nickname_usuario_emprendedor) %></span>
								</a>
							</li>
							<% if(!_.isUndefined(nombre_ciudad) && !_.isNull(nombre_ciudad) && nombre_ciudad.length) { %>
								<li>
									<span class="text-sm thin-text gray-base-text"><i class="mdi mdi-map-marker-radius mdi-14 mdi-center"></i><%- nombre_ciudad %>, <%- nombre_pais %></span>
								</li>
							<% } %>
						</ul>
					</li>
				</ul>
			</div>

			<div class="content-item-carduser no-border">
				<dl class="inner-sections-carduser">
					<dd>
						<div class="section-description-card section-detail">
							<label class="text-sm clearfix">
								<ul class="inline-list-grid align-top">
									<li>
										<span class="light-text">Tema:</span>
										<span class="dark-text upper-text"><%- nombre_tipo_asesoria %></span>
									</li>
									<li class="text-right">
										<i class="mdi mdi-16 vcenter <%- is_open ? 'mdi-lock-open-outline' : 'mdi-lock' %>"></i>
									</li>
								</ul>
							</label>
							<span class="inst-color-secondary"> <%- window.Misc.maxLen(nombre_emprendimiento, 20) %>
							</span>
							<p class="block-text-small ellipsis"><%- descripcion_asesoria %></p>
						</div>
					</dd>
					
					<dd>
						<label class="label single text-sm"><em>Evaluación:</em></label>
                        <% if( codigo_estado == window._tp.getState['active'] ){ %>
                            <% if(mentor && !evaluation_mentor || emprendedor && !evaluation_entrepreneur ){ %>
                                <a href="#" class="button tiny sky-blue radius btn-lowerc btn-clean-margin" data-dropdown="drop-opts-mentoring-question" aria-controls="drop-opts-mentoring-question" data-options="is_hover:false;align:top">Opciones</a>
                                <ul id="drop-opts-mentoring-question" data-dropdown-content class="opts-action-dropdown radius arrow text-left" aria-hidden="true">
                                    <li>
                                        <a id="opt-close-mentoring-question" href="<%- Route.route('mentoria.preguntas.evaluacion.mentor.create', {'user': codigo_asesoria}) %>">Finalizar pregunta</a>

                                    </li>
                                </ul>
                            <% } %>
                        <% } else if( codigo_estado == window._tp.getState['closed'] ){ %>
                            <% if(mentor && !evaluation_mentor || emprendedor && !evaluation_entrepreneur ){ %>
                                <a href="#" class="button tiny sky-blue radius btn-lowerc btn-clean-margin" data-dropdown="drop-opts-mentoring-question" aria-controls="drop-opts-mentoring-question" data-options="is_hover:false;align:top">Opciones</a>
                                <ul id="drop-opts-mentoring-question" data-dropdown-content class="opts-action-dropdown radius arrow text-left" aria-hidden="true">
                                    <li>
                                        <a id="opt-evaluate-mentoring-question" href="<%- Route.route('mentoria.preguntas.evaluacion.mentor.create', {'user': codigo_asesoria}) %>">Evaluar</a>
                                    </li>
                                </ul>
                            <% } else { %>
                                <%- nombre_estado %>
                            <% } %>
                         <% } else { %>

                            <% if( codigo_estado == window._tp.getState['pending'] ){ %>
                                <% if( mentor && !evaluation_mentor ){ %>
                                    <%- nombre_estado %> por aprobar
                                <% } %>

                                <% if( emprendedor && !evaluation_entrepreneur ){ %>
                                    <%- nombre_estado %> por aprobación
                                <% } %>
                            <% } %>

                            <% if( codigo_estado == window._tp.getState['rejected'] ){ %>
                                <%- nombre_estado %>
                            <% } %>
                         <% } %>
					</dd>
					<dd class="text-center">
						<% if(mentor){ %>
							<span class="circle-entrepreneurship mentor icon-21 tip-top radius" data-tooltip aria-haspopup="true" title="Tu rol es Mentor" data-options="disable_for_touch:true">
					    		<i class="mdi mdi-tie"></i>
							</span>
					    <% }else{ %>
					    	<span class="circle-entrepreneurship entrepreneur icon-21 tip-top radius" data-tooltip aria-haspopup="true" title="Tu rol es Emprendedor" data-options="disable_for_touch:true">
					    		<i class="mdi mdi-lightbulb"></i>
					    	</span>
					    <% } %>
					</dd>
				</dl>
			</div>

			<div class="bottom-item-carduser clearfix">
				<ul class="inline-list-grid">
					<li class="clearfix text-left">
						<i class="mdi mdi-calendar sky-blue mdi-18 icon-info-card vcenter"></i>
						<span class="light-text text-sm"><%- window.moment([fecha_asesoria, hora_asesoria].join(''), "YYYY MM DD HH mm ss").format("DD-MM-YYYY h:mm a") %></span>
					</li>
					<li class="clearfix text-right">
						<a href="#" class="button xsmall white-skyblue btn-shadow btn-lowerc radius is-hovered btn-clean-margin tp_link-title">Ver más</a>
					</li>
				</ul>
			</div>
	    </div>
	</script>

	
	<script type="text/template" id="mentoring-feedback-tpl">
		<section id="mentoring-feedback-section">
			
			<div>
				<div>
					<div id="header-mentoring-feedback" class="content-header-panel">
						<div class="row col-equal-height">
							<div class="small-4 columns">
								<ul class="no-bullet text-left">
									<li>
										<span class="text-md thin-text white-text">conversación de mentoría con:</span>
									</li>
									<li>
										<h3 class="thin-header clean-header white-text"><%- nombre_usuario_mentor %></h3>
									</li>
								</ul>
							</div>
							<div class="small-4 columns text-center">
								<ul class="images-profile-feedback inline-list-grid align-center">
									<li class="text-right">
										<span class="wrap-avatar-circle-mentoring">
											<img src="<%- imagen_usuario_mentor %>" alt="<%- nickname_usuario_mentor %>" title="<%- nickname_usuario_mentor %>" class="image-user-profile rounded-img size100" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
											<span class="circle-entrepreneurship mentor invert xsmall icon-21 circle-shadow">
												<i class="mdi mdi-tie"></i>
											</span>
										</span>
									</li>
									<li class="text-left">
										<span class="wrap-avatar-circle-mentoring">
											<img src="<%- imagen_usuario_emprendedor %>" alt="<%- nickname_usuario_emprendedor %>" title="<%- nickname_usuario_emprendedor %>" class="image-user-profile rounded-img size100" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
											<span class="circle-entrepreneurship entrepreneur invert xsmall icon-21 circle-shadow">
												<i class="mdi mdi-lightbulb"></i>
											</span>
										</span>
									</li>
								</ul>
							</div>
							<div class="small-4 medium-3 medium-offset-1 columns vbottom text-right">
								<?php if(Auth::check()): ?>
									<% if(!owner){ %>
										<ul class="no-bullet">
											<li>
												<a href="javascript:history.back()" title="" class="button xsmall white-skyblue radius btn-lowerc btn-shadow expand" area-title="¡Volver a preguntas!">
													<i class="mdi mdi-chevron-left icon-btn vtop"></i>
													Volver a preguntas
												</a>
											</li>
                                            <% if( codigo_estado == window._tp.getState['closed'] ){ %>
                                                <% if(mentor && !evaluation_mentor || emprendedor && !evaluation_entrepreneur ){ %>
                                                    <li>
                                                        <a id="opt-evaluate-mentoring-question"  href="<%- Route.route('mentoria.preguntas.evaluacion.mentor.create', {'user': codigo_asesoria}) %>" title="" class="button xsmall white-skyblue radius btn-lowerc btn-shadow expand btn-clean-margin" area-title="¡Evaluar conversación!">
                                                            <i class="mdi mdi-export icon-btn vtop"></i>
                                                            Evaluar
                                                        </a>
                                                    </li>
                                                <% } %>
                                            <% } else { %>
                                                 <% if(mentor && !evaluation_mentor || emprendedor && !evaluation_entrepreneur ){ %>
                                                    <li>
                                                        <a id="opt-close-mentoring-question"  href="" title="" class="button xsmall white-skyblue radius btn-lowerc btn-shadow expand btn-clean-margin" area-title="<?php echo transtp('mentoring.btn-close-mentoring-question'); ?>">
                                                            <i class="mdi mdi-export icon-btn vtop"></i>
                                                            <?php echo transtp('mentoring.btn-close-mentoring-question'); ?>

                                                        </a>
                                                    </li>
                                                <% } %>
										</ul>
									<% } %>
                                <% } %>
								<?php endif; ?>
							</div>
						</div>
					</div>

				</div>
			</div>

			<div class="row col-equal-height">
				<div class="mobile-4 columns text-right">
					<label class="label single gray-base-text">Última actividad de <strong class="gray-dark-text"><%- short_name_mentor %></strong> hace <span class="bold-text gray-dark-text"><%- ultimo_ingreso_mentor_ago %></span></label>
				</div>
				<div class="mobile-4 columns">&nbsp;</div>
				<div class="mobile-4 columns text-left">
					<label class="label single gray-base-text">Última actividad de <strong class="gray-dark-text"><%- short_name_emprendedor %></strong> hace <span class="bold-text gray-dark-text"><%- ultimo_ingreso_emprendedor_ago %></span></label>
				</div>
			</div>

			<div id="content-mentoring-feedback">
				<div class="row">
					<div class="small-6 columns">
						<div class="panel-content radius">
							<p class="text-md gray-base-text thin-text">Creaste esta conversación de mentoría con <strong><%- short_name_mentor %></strong>, el día <strong><%- window.moment([fecha_asesoria, hora_asesoria].join(''), "YYYY MM DD HH mm ss").format("D MMMM YYYY, h:mm a") %></strong></p>

							<a target="_blank" href="<%- window.Misc.urlFull( Route.route('proyecto.proyecto', { 'proyecto' : url_emprendimiento }) ) %>" class="inst-color-secondary"><%- nombre_emprendimiento %></a>
							<p class="text-md thin-text gray-base-text"><%- descripcion_asesoria %>.</p>

							<div class="attachments-mentoring-feedback">
                            <% if( (codigo_estado != window._tp.getState['closed']) && (codigo_estado != window._tp.getState['rejected']) ){ %>
								<h3 class="thin-header inst-color-secondary">Documentos adjuntos</h3>
                                    <section id="wrap-documents" class="">
                                        
                                    </section>
                            <% } %>
							</div>
						</div>
					</div>
					<div class="small-6 columns">
						<div class="panel-content radius" id="wrapper-posts-discussion">
							<?php if(Auth::check()): ?>
                           <% if( (codigo_estado != window._tp.getState['closed']) && (codigo_estado != window._tp.getState['rejected']) ){ %>
								<?php echo Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-discussion-advice') ); ?>

									<div class="textarea-post-discussion clearfix">
										<textarea placeholder="Comenta aquí" required="required" name="texto_discucion" id="texto_discucion" cols="50" rows="2" pattern="max_char_textarea" class="materialize-textarea validate"></textarea>
										<label for="texto_discucion" data-error="El campo esta vació o tiene muy pocos caracteres"></label>
										<button class="right button tiny sky-blue radius btn-shadow btn-lowerc" type="submit">Comentar</button>
									</div>
									<input type="hidden" name="codigo_asesoria" value="<%= codigo_asesoria %>" />
								<?php echo Form::close(); ?>

							<?php endif; ?>
                            <% } %>
							<?php echo $__env->make('public.noresults', ['message' => 'No hay discusiones'], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
							<section id="discussion-posts-wrap" class="">
								
							</section>
						</div>
					</div>
				</div>
			</div>

		</section>
	</script>

	<script type="text/template" id="mentoring-confirm-close-tpl">
		<p><?php echo e(Lang::get('mentoring.close.confirm')); ?></p>
	</script>

	<script type="text/template" id="calendar-mentoring-tpl">
		<div class="row">
			<div class="small-11 small-centered columns">
				<select name="codigo_asesor" class="chosen-select" id="chosen-advisers" data-placeholder="Seleccione un Mentor" data-chosenopts="{'url':'<?php echo e(URL::route('proyecto.mentoremprendimiento.index')); ?>','type':'setitems','setvalue': '','data':{'codigo_proyecto':'<%- codigo_proyecto %>'}}">
					<option value=""></option>
				</select>
			</div>
		</div>
		<div id="calendar-mentoring" class="calendar-mentoring"></div>
	</script>

	<script type="text/template" id="schedule-adviser-tpl">
		<?php echo Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-schedule-adviser') ); ?>

			<div class="row">
				<div class="small-12 columns">
					<ul class="no-bullet">
						<li><%- start +' hasta '+ end %></li>
						<li><h6 class="inst-color-invert"><%- title %></h6></li>
					</ul>
				</div>
			</div>
			<div class="row">
				<div class="small-12 columns">
					<% if(stateEvent == 'available') { %>
						<textarea name="descripcion_mentoria" required placeholder="Descripción" row="2" data-abide-validator="maxWords" data-maxlen="200"></textarea>
					<% }else {%>
						<p><%- descripcion_mentoria %></p>
					<% } %>
				</div>
			</div>
			<div class="row">
				<div class="small-12 columns">
					<label for="">Objetivos</label>
					<% if(stateEvent == 'available') { %>
						<div class="row collapse">
							<div class="small-10 columns">
								<input type="text" id="target_mentoring" value="" placeholder="Agregue un objetivo">
							</div>
							<div class="small-2 columns">
								<a href="#" class="button secondary postfix add-target-schedule">+</a>
							</div>
						</div>
					<% } %>
					<ul class="targets-schedule-mentoring list-data-aside">
						<% _.each(objetivos_mentoria, function (target) { %>
						<li><%- target.texto_tag %></li>
						<% }); %>
					</ul>
				</div>
			</div>
			<div class="row">
				<% if(stateEvent == 'confirm'){ %>
					<div class="small-12 columns">
						<div data-alert class="notice-box-tp text-center warning">
							<span>
								!Pendiente para confirmar mentoría!
							</span>
							<i class="icon-alert"></i>
						</div>
					</div>
				<% }else if(stateEvent== 'available'){ %>
					<div class="small-12 medium-3 medium-offset-9 columns">
						<?php echo Form::submit('Solicitar', array('class' => 'button tiny expand inst-bgcolor inst-color')); ?>

					</div>
				<% }else if(stateEvent == 'confirmed'){ %>
					<div class="small-12 columns">
						<div data-alert class="notice-box-tp text-center success">
							<span>
								!La mentoría ya fue confirmada!
							</span>
							<i class="icon-alert"></i>
						</div>
					</div>
				<% } %>
			</div>
		<?php echo Form::close(); ?>

	</script>

	
	
	<script type="text/template" id="mentoring-sessions-list-tpl">
		<div class="row">
			<div class="small-12 columns">
				<div class="wrap-pagination">
					<!-- Render Pagination-->
				</div>
				<table role="grid" class="table-content" id="browse-list-mentoring-sessions" width="100%">
					<thead>
						<tr>
							<th width="30%">Descripción</th>
							<th width="20%">Fecha</th>
							<th width="20%">Estado</th>
							<th width="20%" class="text-right">Evaluación</th>
						</tr>
					</thead>
					<tbody>
						<!-- Render view id:mentoring-evaluation-item-list-tpl -->
					</tbody>
				</table>
				<?php echo $__env->make('public.noresults', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
				<div class="wrap-pagination">
					<!-- Render Pagination-->
				</div>
				
			</div>
		</div>
	</script>

	
	<script type="text/template" id="mentoring-session-item-list-tpl">
		<td>
			<ul class="inline-list-grid">
	    		<li class="has-image">
	    			<a href="<%- window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': mentor ? nickname_usuario_emprendedor : nickname_usuario_mentor }) ) %>" title="<%- mentor ? nombre_usuario_emprendedor : nombre_usuario_mentor %>">
	    				<img src="<%- mentor ? imagen_usuario_emprendedor : imagen_usuario_mentor %>" alt="<%- mentor ? nombre_usuario_emprendedor : nombre_usuario_mentor %>" class="rounded-img size40">
	    			</a>
	    		</li>
	    		<li>
	    			<a href="<%- Route.route('mentoria.{rol?}.sesiones.show', { 'rol' : rol, 'sesiones': url_mentoria }) %>" class="link-title" ><%- window.Misc.maxLen(descripcion_mentoria, 100) %></a>
			        <span class="thin-text text-sm"><%- mentor ? '<?php echo e(Lang::get('mentoring.rol.entrepreneur')); ?>' : '<?php echo e(Lang::get('mentoring.rol.mentor')); ?>' %>
			        	<a href="<%- window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': mentor ? nickname_usuario_emprendedor : nickname_usuario_mentor }) ) %>" title="<%- mentor ? nombre_usuario_emprendedor : nombre_usuario_mentor %>"><%= window.Misc.strToNickname(mentor ? nickname_usuario_emprendedor : nickname_usuario_mentor) %></a>
			        </spa>
	    		</li>
	    	</ul>
	    </td>
		<td>
			<span class="light-text text-sm">desde:
				<strong class="dark-text"><%- window.moment(fecha_evento, "YYYY-MM-DD HH:mm:ss").format("YYYY-MM-DD") %></strong>
				<span class="thin-text dark-text"><%- window.moment(hora_inicio_evento, "HH:mm:ss").format("h:mm a") %></span>
			</span>
			<br>
			<span class="light-text text-sm">hasta:
				<strong class="dark-text"><%- window.moment(fecha_fin_evento, "YYYY-MM-DD HH:mm:ss").format("YYYY-MM-DD") %></strong>
				<span class="thin-text dark-text"><%- window.moment(hora_fin_evento, "HH:mm:ss").format("h:mm a") %></span>
			</span>
		</td>
		<td>
		<% if(mentor) { %>
			<% if(estado_evento == window._tp.getState['confirm']) { %>
				<a href="#" id= "button-confirm-sesion" class="button xtiny sky-blue btn-shadow btn-lowerc radius" title="Confirmar">Confirmar</a>
				<a href="#" id= "button-cancel-sesion" class="button xtiny sky-blue btn-shadow btn-lowerc radius" title="Cancelar">Cancelar</a>
			<% }else{ %>
				<%- nombre_estado %>
			<% } %>
			
		<% }else { %>
			<% if(estado_evento == window._tp.getState['confirm']) { %>
				<a href="#" id= "button-cancel-sesion" class="button xtiny sky-blue btn-shadow btn-lowerc radius" title="Cancelar">Cancelar</a>
			<% }else{ %>
				<%- nombre_estado %>
			<% } %>
		<% } %>
		</td>
		<td class="text-right">
			<% if(evaluacion) { %>
				
				<% if(mentor) { %>
					<% if(_.isUndefined(codigo_evaluacion_tarea) || _.isNull(codigo_evaluacion_tarea)) { %>
						<a href="<%= Route.route( 'mentoria.{rol?}.sesiones.calificacion.create',{'rol' : 'mentor', m: url_mentoria}) %>" class="button xtiny sky-blue btn-shadow btn-lowerc radius" title="Evaluar emprendedor">Evaluar Emprendedor</a>
					<% }else{ %>
						<span class="button xtiny white disabled btn-shadow btn-lowerc radius disabled">Ya has evaluado a este emprendedor</span>
					<% } %>
				
				<% } else if(_.isUndefined(codigo_evaluacion_mentoria) || _.isNull(codigo_evaluacion_mentoria)) { %>
					<a href="<%= Route.route( 'mentoria.{rol?}.sesiones.evaluacion.create', {'rol' : 'emprendedor', m: url_mentoria}) %>" class="button xtiny sky-blue btn-shadow btn-lowerc radius" title="Evaluar emprendedor">Evaluar Mentor</a>
				<% }else{ %>
					<span class="button xtiny white disabled btn-shadow btn-lowerc radius disabled">Ya has evaluado a este mentor</span>
				<% } %>
			<% } %>
		</td>
	</script>

	
	<script type="text/template" id="mentoring-session-tpl">

		<div id="container-mentoring-session" class="container-mentoring-session">
			<a href="javascript:history.back()" title="Regresar" class="right button small white-skyblue btn-shadow btn-lowerc radius"><i class="mdi mdi-arrow-left icon-btn"></i>Regresar</a>

			<div class="top-mentoring-session">

				<div class="container-users-session">
					<div class="row">
						<div class="tablet-8 tablet-centered columns">

							<div class="row valign-middle">
								<div class="mobile-5 columns">
									<ul class="inline-list-grid card-user-evaluated">
										<li class="text-right">
											<span class="bold-text text-md dark-text"><%- nombre_usuario_mentor %></span>
											<% if(emprendedor && evaluacion) { %>
												<% if(_.isUndefined(codigo_evaluacion_mentoria) || _.isNull(codigo_evaluacion_mentoria)) { %>
													<a href="<%= Route.route( 'mentoria.{rol?}.sesiones.evaluacion.create', {'rol' : 'emprendedor', m: url_mentoria}) %>" class="button xtiny sky-blue btn-shadow btn-lowerc radius" title="Evaluar emprendedor">Evaluar Mentor</a>
												<% }else{ %>
													<span class="button xtiny white disabled btn-shadow btn-lowerc radius disabled">Ya has evaluado a este mentor</span>
												<% } %>
											<% } %>
										</li>
										<li class="has-image">
											<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario_mentor }) ) %>" title="<%= window.Misc.strToNickname(nickname_usuario_mentor) %>" class="wrap-avatar-circle-mentoring">
												<img src="<%= imagen_usuario_mentor %>" alt="<%= nombre_usuario_mentor %>" class="rounded-img size50" />
												<span class="circle-entrepreneurship mentor xsmall">
													<i class="mdi mdi-tie"></i>
												</span>
											</a>
										</li>
									</ul>
								</div>
								<div class="mobile-2 columns text-center">
									<span class="icon-circle large sky-blue circle-shadow">
										<i class="mdi mdi-presentation mdi-42"></i>
									</span>
								</div>
								<div class="mobile-5 columns">
									<ul class="inline-list-grid card-user-evaluated">
										<li class="has-image">
											<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario_emprendedor }) ) %>" title="<%= window.Misc.strToNickname(nickname_usuario_emprendedor) %>" class="wrap-avatar-circle-mentoring">
												<img src="<%= imagen_usuario_emprendedor %>" alt="<%= nombre_usuario_emprendedor %>" class="rounded-img size50" />
												<span class="circle-entrepreneurship entrepreneur xsmall">
													<i class="mdi mdi-lightbulb"></i>
												</span>
											</a>
										</li>
										<li class="text-left">
											<span class="bold-text text-md dark-text"><%- nombre_usuario_emprendedor %></span>
											<% if(mentor && evaluacion) { %>
												<% if(_.isUndefined(codigo_evaluacion_tarea) || _.isNull(codigo_evaluacion_tarea)) { %>
													<a href="<%= Route.route( 'mentoria.{rol?}.sesiones.calificacion.create',{'rol' : 'mentor', m: url_mentoria}) %>" class="button xtiny sky-blue btn-shadow btn-lowerc radius" title="Evaluar emprendedor">Evaluar Emprendedor</a>
												<% }else{ %>
													<span class="button xtiny white disabled btn-shadow btn-lowerc radius disabled">Ya has evaluado a este emprendedor</span>
												<% } %>
											<% } %>
										</li>
									</ul>
								</div>
							</div>

						</div>
					</div>
				</div>

				<div class="row">
					<div class="tablet-7 tablet-centered columns">
						<p class="light-text text-sm clean-bottom text-center">
							<em>Sesión de mentoría con</em>
							<a href="<%- window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': mentor ? nickname_usuario_emprendedor : nickname_usuario_mentor }) ) %>" title="<%- mentor ? nombre_usuario_emprendedor : nombre_usuario_mentor %>" class="bold-text"><%- mentor ? nombre_usuario_emprendedor : nombre_usuario_mentor %></a> <em>Iniciada el
							<span class="dark-text"><%- window.moment([fecha_evento, hora_inicio_evento].join(' '), "YYYY-MM-DD HH:mm:ss").format("LLLL") %></span> finaliza el
							<span class="dark-text"><%- window.moment([fecha_fin_evento, hora_fin_evento].join(' '), "YYYY-MM-DD HH:mm:ss").format("LLLL") %></span></em>
						</p>
					</div>
				</div>
			</div>

			<hr>

			<div class="row">
				<div class="small-12 columns">
					<h5 class="bold-header dark-text">Descripción de sesión</h5>
					<p><%- descripcion_mentoria %></p>

					<div class="clearfix">
						<h5 class="bold-header dark-text">Objetivos</h5>
						<ol class="list-separator list-ordering light-text">
							<% _.each(objetivos, function (target) { %>
								<li><span class="dark-text bold-text text-md"><%- target.descripcion_objetivo_mentoria %></span></li>
							<% }); %>
						</ol>
					</div>

					<div class="clearfix">
						<h5 class="bold-header dark-text">Acuerdos</h5>

						<% if(mentor){ %>
							<div id="task-mentoring-form">
								<?php echo Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-task-mentoring') ); ?>

									<div class="row">
										<div class="small-11 columns">
											<input type="text" name="descripcion_tarea_mentoria" value="" placeholder="Ingresa un acuerdo aquí" required="required">
											<small class="error">El campo esta vació o tiene muy pocos caracteres</small>
										</div>
										<div class="small-1 columns">
											<button class="left md-circle inst-bgcolor xsmall" type="submit">
												<i class="mdi mdi-plus mdi-24"></i>
											</button>
										</div>
									</div>
									<input type="hidden" name="codigo_mentoria" value="<%= codigo_mentoria %>" />
								<?php echo Form::close(); ?>

							</div>
						<% } %>

						<ol id="container-task-detail" class="list-separator list-ordering light-text">
							
						</ol>
					</div>
				</div>
			</div>
		</div>
	</script>

	
	<script type="text/template" id="mentoring-task-tpl">
		<span class="dark-text bold-text text-md"><%- descripcion_tarea_mentoria %></span>
		<% if(mentor){ %>
			<a href="#" title="Eliminar Tarea" class="right close content-close remove-task-mentoring" >&#215;</a>
		<% } %>
	</script>
	
	<script type="text/template" id="task-mentoring-confirm-remove-tpl">
		<p><?php echo e(Lang::get('mentoring.task.remove.confirm')); ?></p>
	</script>

	
	<script type="text/template" id="mentoring-eval-session-tpl">
		<div id="container-mentoring-eval-session">
			<div class="row">
				<div class="mobile-7 columns">
					<ul class="inline-list-grid align-top card-user-session">
						<li class="has-image">
							<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario_mentor }) ) %>" title="<%= window.Misc.strToNickname(nickname_usuario_mentor) %>">
								<img src="<%= imagen_usuario_mentor %>" alt="<%= nombre_usuario_mentor %>" class="size60" />
							</a>
						</li>
						<li>
							<h6 class="clean-header bold-header"><a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario_mentor }) ) %>"><%- nombre_usuario_mentor %></a></h6>
							<span class="thin-text dark-text text-md"><%- window.Misc.strToNickname(nickname_usuario_mentor) %></span>
							<br>
							<span class="bold-text text-sm"><i class="mdi mdi-tie mdi-18 vbottom"></i>Mentor</span>
						</li>
					</ul>
				</div>
				<div class="mobile-5 columns">
					<a href="javascript:history.back()" title="Regresar" class="right button small white-skyblue btn-shadow btn-lowerc radius"><i class="mdi mdi-arrow-left icon-btn"></i>Regresar</a>
				</div>
			</div>

			<hr>

			<div class="row">

				<div class="small-12 columns">
					<h5 class="bold-header dark-text">Descripción</h5>
					<em class="text-sm">
						<%- window.moment([fecha_evento, hora_inicio_evento].join(' '), "YYYY-MM-DD HH:mm:ss").format("dddd, MMMM Do YYYY, h:mm:ss a") %> &#8260;
						<%- window.moment([fecha_fin_evento, hora_fin_evento].join(' '), "YYYY-MM-DD HH:mm:ss").format("dddd, MMMM Do YYYY, h:mm:ss a") %>
					</em>
					<p><%- descripcion_mentoria %></p>
					<div class="clearfix">
						<h5 class="bold-header dark-text">Objetivos</h5>
						<ol class="list-separator list-ordering light-text">
							<% _.each(objetivos, function (target) { %>
								<li><span class="dark-text bold-text text-md"><%- target.descripcion_objetivo_mentoria %></span></li>
							<% }); %>
						</ol>
					</div>

					<div class="clearfix">
						<h5 class="bold-header dark-text">Evaluación</h5>

						<?php echo Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-create-eval') ); ?>

							<div class="row">
								<div class="small-12 columns">
									<label class="label-terms">Comentario</label>
									<textarea placeholder="Comentario Mentoria" required="required" name="comentario__evaluacion_mentoria" cols="50" rows="4" pattern="max_char_textarea"></textarea>
									<small class="error">El campo esta vació o tiene muy pocos caracteres</small>
									<input type="hidden" name="codigo_mentoria" value="<%= codigo_mentoria %>" />
								</div>
							</div>

							<div class="row">
								<div class="small-12 columns">
									<label class="label-terms">Items Mentoria</label>
									<ul id="container-session-items-mentoring" class="list-separator list-ordering light-text no-bullet">
										
									</ul>
								</div>
							</div>
							<div class="row">
								<div class="small-2 small-centered columns">
									<button class="button expand medium radius sky-blue btn-shadow" type="submit">Evaluar</button>
								</div>
							</div>
						<?php echo Form::close(); ?>


					</div>
				</div>
			</div>
		</div>
	</script>

	
	<script type="text/template" id="mentoring-session-item-detail-tpl">
		<div class="clearfix">
			<a data-dropdown="drop-evaluation-<%- codigo_item_general_mentoria %>" data-options="align:top;is_hover:true;" aria-expanded="false" class="dark-text bold-text text-md"><%- nombre_item_general_mentoria %>
			</a>
			<ul id="drop-evaluation-<%- codigo_item_general_mentoria %>" class="md-dropdown" data-dropdown-content aria-hidden="true" >
				<%= descripcion_item_general_mentoria %>
			</ul>
			<div class="right stars-rating">
				<input type="radio" name="evaluacion_item_mentoria_<%- codigo_item_general_mentoria %>" id="evaluacion_item_mentoria_<%- codigo_item_general_mentoria %>_5" value="5" required="required" class="check-star">
				<label for="evaluacion_item_mentoria_<%- codigo_item_general_mentoria %>_5" class="label-terms"><i class="mdi mdi-star sky-blue"></i></label>

				<input type="radio" name="evaluacion_item_mentoria_<%- codigo_item_general_mentoria %>" id="evaluacion_item_mentoria_<%- codigo_item_general_mentoria %>_4" value="4" required="required" class="check-star">
				<label for="evaluacion_item_mentoria_<%- codigo_item_general_mentoria %>_4" class="label-terms"><i class="mdi mdi-star sky-blue"></i></label>

				<input type="radio" name="evaluacion_item_mentoria_<%- codigo_item_general_mentoria %>" id="evaluacion_item_mentoria_<%- codigo_item_general_mentoria %>_3" value="3" required="required" class="check-star">
				<label for="evaluacion_item_mentoria_<%- codigo_item_general_mentoria %>_3" class="label-terms"><i class="mdi mdi-star sky-blue"></i></label>

				<input type="radio" name="evaluacion_item_mentoria_<%- codigo_item_general_mentoria %>" id="evaluacion_item_mentoria_<%- codigo_item_general_mentoria %>_2" value="2" required="required" class="check-star">
				<label for="evaluacion_item_mentoria_<%- codigo_item_general_mentoria %>_2" class="label-terms"><i class="mdi mdi-star sky-blue"></i></label>

				<input type="radio" name="evaluacion_item_mentoria_<%- codigo_item_general_mentoria %>" id="evaluacion_item_mentoria_<%- codigo_item_general_mentoria %>_1" value="1" required="required" class="check-star">
				<label for="evaluacion_item_mentoria_<%- codigo_item_general_mentoria %>_1" class="label-terms"><i class="mdi mdi-star sky-blue"></i></label>
			</div>
		</div>
	</script>

	
	<script type="text/template" id="mentoring-calification-task-tpl">
		<div id="">

			<div class="row">
				<div class="mobile-7 columns">
					<ul class="inline-list-grid align-top card-user-session">
						<li class="has-image">
							<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario_emprendedor }) ) %>" title="<%= window.Misc.strToNickname(nickname_usuario_emprendedor) %>">
								<img src="<%= imagen_usuario_emprendedor %>" alt="<%= nombre_usuario_emprendedor %>" class="size60" />
							</a>
						</li>
						<li>
							<h6 class="clean-header bold-header"><a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario_emprendedor }) ) %>"><%- nombre_usuario_emprendedor %></a></h6>
							<span class="thin-text dark-text text-md"><%- window.Misc.strToNickname(nickname_usuario_emprendedor) %></span>
							<br>
							<span class="bold-text text-sm"><i class="mdi mdi-lightbulb mdi-18 vbottom"></i>Emprendedor</span>
						</li>
					</ul>
				</div>
				<div class="mobile-5 columns">
					<a href="javascript:history.back()" title="Regresar" class="right button small white-skyblue btn-shadow btn-lowerc radius"><i class="mdi mdi-arrow-left icon-btn"></i>Regresar</a>
				</div>
			</div>

			<hr>

			<div class="row">

				<div class="small-12 columns">
					<h5 class="bold-header dark-text">Descripción</h5>
					<em class="text-sm">
						<%- window.moment([fecha_evento, hora_inicio_evento].join(' '), "YYYY-MM-DD HH:mm:ss").format("dddd, MMMM Do YYYY, h:mm:ss a") %> &#8260;
						<%- window.moment([fecha_fin_evento, hora_fin_evento].join(' '), "YYYY-MM-DD HH:mm:ss").format("dddd, MMMM Do YYYY, h:mm:ss a") %>
					</em>
					<p><%- descripcion_mentoria %></p>

					<div class="clearfix">
						<h5 class="bold-header dark-text">Objetivos</h5>
						<ol class="list-separator list-ordering light-text">
							<% _.each(objetivos, function (target) { %>
								<li><span class="dark-text bold-text text-md"><%- target.descripcion_objetivo_mentoria %></span></li>
							<% }); %>
						</ol>
					</div>

					<div class="clearfix">
						<?php echo Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-calification-task-mentoring') ); ?>

							<div class="row">
								<div class="small-12 columns">
									<h5 class="bold-header dark-text">Tareas Mentoria</h5>
									<ul id="container-calification-task-detail" class="list-separator list-ordering no-bullet">
										
									</ul>
								</div>
							</div>
							<div class="row">
								<div class="small-12 columns">
									<label class="label-terms">Comentario</label>
									<textarea placeholder="Comentario Tarea" required="required" name="comentario_evaluacion_tarea" cols="50" rows="4" pattern="max_char_textarea"></textarea>
									<small class="error">El campo esta vació o tiene muy pocos caracteres</small>
									<input type="hidden" name="codigo_mentoria" value="<%= codigo_mentoria %>" />
								</div>
							</div>
							<div class="row">
								<div class="small-2 small-centered columns">
									<button class="button expand medium radius sky-blue btn-shadow" type="submit">Evaluar</button>
								</div>
							</div>
						<?php echo Form::close(); ?>

					</div>
				</div>
			</div>
		</div>
	</script>

	
	<script type="text/template" id="mentoring-calification-task-detail-tpl">

		<div class="clearfix">
			<span class="dark-text bold-text text-md"><%- descripcion_tarea_mentoria %></span>
			<div class="right stars-rating">
				<input type="radio" name="evaluacion_tarea_<%-item %>" id="evaluacion_tarea_<%-item %>_5" value="5" required="required">
				<label for="evaluacion_tarea_<%-item %>_5" class="label-terms"><i class="mdi mdi-star sky-blue"></i></label>

				<input type="radio" name="evaluacion_tarea_<%-item %>" id="evaluacion_tarea_<%-item %>_4" value="4" required="required">
				<label for="evaluacion_tarea_<%-item %>_4" class="label-terms"><i class="mdi mdi-star sky-blue"></i></label>

				<input type="radio" name="evaluacion_tarea_<%-item %>" id="evaluacion_tarea_<%-item %>_3" value="3" required="required">
				<label for="evaluacion_tarea_<%-item %>_3" class="label-terms"><i class="mdi mdi-star sky-blue"></i></label>

				<input type="radio" name="evaluacion_tarea_<%-item %>" id="evaluacion_tarea_<%-item %>_2" value="2" required="required">
				<label for="evaluacion_tarea_<%-item %>_2" class="label-terms"><i class="mdi mdi-star sky-blue"></i></label>

				<input type="radio" name="evaluacion_tarea_<%-item %>" id="evaluacion_tarea_<%-item %>_1" value="1" required="required" >
				<label for="evaluacion_tarea_<%-item %>_1" class="label-terms"><i class="mdi mdi-star sky-blue"></i></label>
			</div>
		</div>
	</script>

	
	<script type="text/template" id="mentoring-confirm-remove-tpl">
		<p><?php echo e(Lang::get('mentoring.remove.mentoring.confirm')); ?></p>
	</script>

	
	<script type="text/template" id="mentoring-confirm-remove-tpl">
		<p><?php echo e(Lang::get('mentoring.remove.mentoring.confirm')); ?></p>
	</script>
	<script type="text/template" id="profile-mentor-tpl">
		<?php echo $__env->make('core.mentoring.form.creatementor', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
	</script>

	
	<script type="text/template" id="main-image-profile-mentor-tpl">
		<img src="<%- imagen_usuario %>" alt="<%- nickname_usuario %>" title="<%- nickname_usuario %>" class="image-user-profile rounded-img" onerror="if (this.src != '<?php echo e(config('tuproyecto.avatar_image')); ?>') this.src = '<?php echo e(config('tuproyecto.avatar_image')); ?>';">
		<span class="circle-entrepreneurship mentor invert xsmall icon-24 circle-shadow">
			<i class="mdi mdi-tie"></i>
		</span>
		<% if(owner){ %>
			<button id="change-image-mentor-profile" class="edit-photo change-photo icon-circle white xsmall icon-21 circle-shadow">
				<div class="edit-photo-content">
					<i class="mdi mdi-pencil gray-light"></i>
				</div>
			</button>
		<% } %>
		<input type="hidden" id="imagen_usuario" name="imagen_usuario" value="<%- imagen_usuario %>">
	</script>

	
	<script type="text/template" id="mentor-detail-tpl">
		<% if(owner){ %>
			
			<div id="drop-edit-form" data-dropdown-content class="md-dropdown drop-editing content medium radius" aria-hidden="true">
				
			</div>
			<div id="drop-edit-form-alt" data-dropdown-content class="md-dropdown content medium radius" aria-hidden="true">
				
			</div>
			<div id="drop-edit-form-lg" data-dropdown-content class="md-dropdown content large radius" aria-hidden="true">
				
			</div>
		<% } %>


		<section id="profile-mentor-section" class="">

			<?php echo Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-mentor-profile') ); ?>


			<div id="header-profile-mentor" class=" <%- owner ? 'editable' : '' %>">
				<div class="row col-equal-height">
					<div class="mobile-5 tablet-4 medium-3 columns end">
						<?php if(Auth::check() && App\Institucion::getMentoringDirectRequest(App\RegistroSesion::getInstitution()) ): ?>

							<% if(!owner){ %>
							<ul class="no-bullet">
								<li>
									<a href="<%- window.Misc.urlFull( Route.route('mentoria.preguntas.create', {'nickname': nickname_usuario}) ) %>" class="button xsmall white-skyblue radius btn-lowerc btn-shadow expand" area-title="¡Solicitar Mentoría!">
										<i class="mdi mdi-presentation icon-btn vtop"></i>
										Solicitar mentoría
									</a>
									<!--a href="#" title="" id="request-mentoring" class="button xsmall white-skyblue radius btn-lowerc btn-shadow expand" area-title="¡Solicitar Mentoría!">
										<i class="mdi mdi-presentation icon-btn vtop"></i>
										Solicitar mentoría
									</a-->
								</li>
								<li>
									<a href="#" title="" id="recommendation-mentor" class="button xsmall white-skyblue radius btn-lowerc btn-shadow expand" area-title="¡Recomendar a un colega!">
										<i class="mdi mdi-human-greeting icon-btn vtop"></i>
										Recomendar a un colega
									</a>
								</li>
							</ul>
							<% } %>
						<?php endif; ?>
					</div>
				</div>
			</div>
			<div class="row">

				<!-- PERFIL DEL MENTOR -->


				<div id="content-profile-mentor" class="large-12 panel z-depth-1" style="padding: 0rem 0.6rem;">

						<!-- HEADER-->

					<div class="row gray-light-alt-bg" style="border-bottom: 1px solid gray;">
						<div class="tablet-10 columns" style="padding: 1rem;">
							<img src="<%- imagen_usuario %>"  class="img-carduser size90 rounded-img left" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
							<ul class="no-bullet dark-text" style="margin-left: 110px;">
								<li><h3 class="thin-header clean-bottom"> <%- nombre_usuario %></h3></li>
								<li>
									<span class="text-md">
										<a href="<%- window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario %>"><%= window.Misc.strToNickname(nickname_usuario) %></a>
										<span>&bull;</span>
										<span><% if(nombre_ciudad) { %><%- nombre_ciudad %>, <%- nombre_pais %><% } %></span>
									</span>
								</li>
								<!--<li>
									<div id="mentor-expertise-container" class="editable-item">
										
									</div>
								</li>-->
								<li>
									<div>
										<p>última vez hace 5 dias</p>
									</div>
								</li>
								<li>
									<div class="row">
										<div class="large-3 columns">
											<button class="full-width btn-sm radius z-depth-1" data-reveal-id="myModal"> Solicitar sesion </button>
											<div id="myModal" class="reveal-modal large-3 no-padding" data-reveal aria-labelledby="modalTitle" aria-hidden="true" role="dialog">
												<div class="row gray-dark-bg" style="padding:15px 0px;">
													<div class="large-2 columns no-padding">
														<img src="<?php echo e(Auth::user()->imagen_usuario); ?>"  class="img-carduser size50 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
													</div>
													<div class="large-10 columns">
														<small class="text-md white-text">Solicitud de mentoria con</small><br>
														<small class="text-xlg white-text">Raul A. Rodriguéz</small><br>
													</div>
												</div>
												<div class="row" style="padding:25px;">
													<div class="large-12">
														<p class="text-lg">Emprendimiento</p>
														<select name="" id="">
															<option value="">Elije tu emprendimiento</option>
														</select><br>
														<p class="text-lg">Inicia la conversacion con Adriana</p>
														<input type="text" placeholder="mensaje"><br><br>
														<button class="btn-sm radius z-depth-1 right">Solicitar</button>
														<button class="btn-sm radius white-bg sky-blue-text right" style="border:0;">Cancelar</button>
													</div>
												</div>

												<a class="close-reveal-modal" aria-label="Close">&#215;</a>
											</div>
										</div>
										<div class="large-4 columns left">
											<button class="full-width btn-sm radius z-depth-1 white-skyblue"> <i class="mdi mdi-human-greeting"></i> Recomendar un colega </button>
										</div>
									</div>
								</li>
							</ul>
						</div>
						<div class="tablet-2 columns right">
							<ul class="tabs text-right" data-tab role="tablist" style="position: relative;
																	bottom: -118px;
																	right: -6px;">
								<li class="tab-title active" role="presentation" style="background: white;
																						border: none;
																						border-top: 1px solid grey;
																						border-left: 1px solid grey;
																						border-right: 1px solid gray;
																						padding: 0px 23px;
																						border-radius: 5px 5px 0px 0px;">
									<a href="#panel2-1" role="tab" tabindex="0" aria-selected="true" aria-controls="panel2-1" style="border:none;">perfil</a></li>
									<li class="tab-title" role="presentation" style="border: none;
																					padding: 0px 23px;
																					border-bottom: 1px solid gray;">
										<a href="#panel2-2" role="tab" tabindex="0" aria-selected="false" aria-controls="panel2-2" style="border:none;">agenda</a></li>
							</ul>
						</div>
					</div>

						<!-- CONTENIDO DE LOS TABS-->

					<div class="tabs-content">

						<!-- INFORMACION MENTOR -->

						<section role="tabpanel" aria-hidden="false" class="content active" id="panel2-1">
							<div class="row" style="padding: .6rem;">
								<div class="tablet-6 columns">
									<div class="<%- owner ? 'editable' : '' %>">
										<div id="mentor-asisstance-container" class="description-knowledge-mentor editable-item ">
											<h4 class="thin-header">
												<span class="field-text">En qué puedo ayudar</span>
												<button class="edit-field-button right edit-field" data-edit-template="assistance"><i class="mdi mdi-pencil"></i></button>
											</h4>
											<div class="content-assistance-mentoring field-for-edit edit-field clearfix  wrap-text" data-edit-template="assistance">
												
											</div>
											<div class="field-editing">
												
											</div>
										</div>

										<div id="mentor-experience-container" class="description-knowledge-mentor editable-item">
											<h4 class="thin-header">
												<span class="field-text"><?php echo transtp('mentoring.create.experience'); ?></span>
												<button class="edit-field-button right edit-field" data-edit-template="experience"><i class="mdi mdi-pencil"></i></button>
											</h4>
											<div class="content-experience-mentor field-for-edit edit-field clearfix wrap-text" data-edit-template="experience">
												
											</div>
											<div class="field-editing">
												
											</div>
										</div>
										<div id="mentor-level-development-container" class="editable-item">
											
										</div>

										<div id="mentor-socials-container" class="editable-item">
											
										</div>
										<% if(owner){ %>
										<div id="mentor-curriculum-container">
											<br>
											<h4 class="thin-header sky-blue-text">Adjunto Hoja de vida</h4>
											<section id="wrap-documents" class="">
												
											</section>
										</div>
										<% if(!terminos_aceptados){ %>
										<div id="mentor-terms-container">
											
										</div>
										<% } %>
										<% } %>
									</div>
								</div>

								<div class="tablet-6 columns">

									<div class="<%- owner ? 'editable' : '' %>">
										<div id="mentor-specialities-container" class="input-field">
											<h4 class="thin-header"><?php echo transtp('mentoring.create.specialties'); ?></h4>
											<% if(owner){ %>
											<select name="codigo_especialidad" id="codigo_especialidad" class="choice-filter-specialities" placeholder="Seleccione una especialidad" data-placeholder="Seleccione una especialidad">
												<option value="" selected disabled>Seleccione una especialidad</option>
												<?php $__currentLoopData = App\Especialidad::getSpecialties(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
													<option value="<?php echo e($key); ?>"><?php echo e($value); ?></option>
												<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
											</select>
											<% } %>
											<div class="content-data-list content-specialities-list">
												<ul class="list-info-editing list-specialities-mentor disc text-md gray-dark-text list-highlighted">
													
												</ul>
											</div>
										</div>
										<br>
										<div id="mentor-economic-sector-container" class="input-field">
											<h4 class="thin-header"><?php echo transtp('mentoring.create.sectors'); ?></h4>
											<% if(owner){ %>
											<select name="codigo_sector_economico" id="codigo_sector_economico" class="choice-filter-economic-sector" data-placeholder="Selecciona sector económico" placeholder="Selecciona sector económico">
												<option value="" selected disabled>Seleccione sector económico</option>
												<?php $__currentLoopData = App\SectorEconomico::getSectors(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sector): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
													<option value="<?php echo e($sector->codigo_sector_economico); ?>"><?php echo e($sector->nombre_sector_economico); ?></option>
												<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
											</select>
											<% } %>
											<div class="content-data-list content-economic-sector-list">
												<ul class="list-info-editing list-economic-sector-mentor disc text-md gray-dark-text list-highlighted">
													
												</ul>
											</div>
										</div>
									</div>
								</div>
							</div>
						</section>

						<!-- SESIONES Y CALENDARIO-->

						<section role="tabpanel" aria-hidden="true" class="content full-width" id="panel2-2">
							<div class="large-12 columns">

							<!-- SESIONES-->

								<h4 class="text-xlg gray-base-text">Tus sesiones</h4>
								<table>
									<tbody>
									<tr>
										<td>
											<div class="rows">
												<div class="large-1 columns">
													<img src="<?php echo e(Auth::user()->imagen_usuario); ?>"  class="size40 rounded-img " onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
												</div>
												<div class="large-11 columns">
													<h4 class="text-md gray-base-text">Cómo puedo saber el valor potencial de ventas</h4>
												</div>
											</div>
										</td>
										<td>
											<h5 class="text-sm gray-base-text">
												<span class="circle-entrepreneurship entrepreneur icon-18 tip-top radius" data-tooltip aria-haspopup="true" title="Tu rol es Mentor" data-options="disable_for_touch:true">
													<i class="mdi mdi-lightbulb white-text"></i>
												</span>
												&nbsp;Tu rol es emprendedor
											</h5>
										</td>
										<td>
											<p class="text-sm gray-base-text">Ultima actividad</p>
											<h4 class="text-md gray-base-text">Raul A. Rodriguéz<small class="text-sm tiny-text gray-light-text"> - 05 - 08 - 2018</small></h4>
										</td>
									</tr>
									<tr>
										<td>
											<div class="rows">
												<div class="large-1 columns">
													<img src="<?php echo e(Auth::user()->imagen_usuario); ?>"  class="size40 rounded-img " onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
												</div>
												<div class="large-11 columns">
													<h4 class="text-md gray-base-text">Cómo puedo saber el valor potencial de ventas</h4>
												</div>
											</div>
										</td>
										<td>
											<h5 class="text-sm gray-base-text">
												<span class="circle-entrepreneurship entrepreneur icon-18 tip-top radius" data-tooltip aria-haspopup="true" title="Tu rol es Mentor" data-options="disable_for_touch:true">
													<i class="mdi mdi-lightbulb white-text"></i>
												</span>
												&nbsp;Tu rol es emprendedor
											</h5>
										</td>
										<td>
											<p class="text-sm gray-base-text">Ultima actividad</p>
											<h4 class="text-md gray-base-text">Raul A. Rodriguéz<small class="text-sm tiny-text gray-light-text"> - 05 - 08 - 2018</small></h4>
										</td>
									</tr>
									<tr>
										<td>
											<div class="rows">
												<div class="large-1 columns">
													<img src="<?php echo e(Auth::user()->imagen_usuario); ?>"  class="size40 rounded-img " onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
												</div>
												<div class="large-11 columns">
													<h4 class="text-md gray-base-text">Cómo puedo saber el valor potencial de ventas</h4>
												</div>
											</div>
										</td>
										<td>
											<h5 class="text-sm gray-base-text">
												<span class="circle-entrepreneurship entrepreneur icon-18 tip-top radius" data-tooltip aria-haspopup="true" title="Tu rol es Mentor" data-options="disable_for_touch:true">
													<i class="mdi mdi-lightbulb white-text"></i>
												</span>
												&nbsp;Tu rol es emprendedor
											</h5>
										</td>
										<td>
											<p class="text-sm gray-base-text">Ultima actividad</p>
											<h4 class="text-md gray-base-text">Raul A. Rodriguéz<small class="text-sm tiny-text gray-light-text"> - 05 - 08 - 2018</small></h4>
										</td>
									</tr>
									</tbody>
								</table>
								<hr>

								<!-- ESPACIO PARA EL CALENDARIO -->

								<div>

								</div>

							</div>
						</section>
					</div>
				</div>
			</div>
			<?php echo Form::close(); ?>

		</section>
	</script>

	<script type="text/template" id="economic-sector-item-tpl">
		<em><%- nombre_sector_economico %></em>
		<% if(owner){ %>
			<a href="#" title="Borrar" class="close remove-economic-sector">&#215;</a>
		<% } %>
	</script>

	<script type="text/template" id="specialities-item-mentor-tpl">
		<em><%- nombre_especialidad %></em>
		<% if(owner){ %>
			<a href="#" title="Borrar" class="close remove-specialities">&#215;</a>
		<% } %>
	</script>

	<script type="text/template" id="other-specialty-tpl">
		<h5 class="thin-header sky-blue-text">¿Cuál?</h5>
		<em><%- descripcion_especialidad %></em>
	</script>

	<script type="text/template" id="evaluation-mentor-tpl">
		<div class="row">
			<div class="small-12 columns">
				<section id="becoming-mentor-section" class="panel-content radius with-header">
					<?php echo Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-mentor-evaluation') ); ?>

						
						<div id="header-becoming-a-mentor" class="content-header-panel radius-top no-shadow">
							<div class="becoming-mentor-image wrap-avatar-circle-mentoring">
								<img src="<%- emprendedor ? imagen_usuario_mentor : imagen_usuario_emprendedor %>" alt="<%- emprendedor ? nickname_usuario_mentor : nickname_usuario_emprendedor %>" title="<%- emprendedor ? nickname_usuario_mentor : nickname_usuario_emprendedor %>" class="image-user-profile rounded-img size80" onerror="if (this.src != '<?php echo e(config('tuproyecto.avatar_image')); ?>') this.src = '<?php echo e(config('tuproyecto.avatar_image')); ?>';">
								<span class="circle-entrepreneurship <%- emprendedor ? 'mentor' : 'entrepreneur' %> invert tiny icon-18 circle-shadow">
									<i class="mdi <%- emprendedor ? 'mdi-tie' : 'mdi-lightbulb' %>"></i>
								</span>
							</div>

							<div class="hpanel-title">
								<span class="text-md thin-text gray-dark-text">Evalúa a tu <%- emprendedor ? 'Mentor' : 'Emprendedor' %></span>
								<h3 class="thin-header clean-bottom dark-text"><%- emprendedor ? nombre_usuario_mentor :  nombre_usuario_emprendedor %></h3>
							</div>
						</div>

						<div class="row">
							<div class="small-12 columns paragraph-hpadding-both">
								<ul id="" class="list-mentor-evaluation-item list-separator list-ordering list-highlighted light-text no-bullet">
									<?php $__currentLoopData = App\ItemGeneralMentoria::getItemMentoriaList(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $itemeval): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
										<% if( <?php echo e($itemeval->tipo_item_general_mentoria); ?> == window._tp.typeItemMentoring[ (emprendedor ? 'mentor' : 'entrepreneurship') ]) {  %>
											<li>
												<div class="clearfix">
													<span class="text-md"><?php echo e($itemeval->nombre_item_general_mentoria); ?></span>
													<ul class="inline-list-items right">
														<li>
															<a href="" title="Información" data-dropdown="drop-evaluation-<?php echo e($itemeval->codigo_item_general_mentoria); ?>" aria-controls="drop-evaluation-<?php echo e($itemeval->codigo_item_general_mentoria); ?>" data-options="align:left;is_hover:true;" aria-expanded="false" class="right"><i class="mdi mdi-information mdi-18"></i></a>
															<div id="drop-evaluation-<?php echo e($itemeval->codigo_item_general_mentoria); ?>" class="md-dropdown content radius" data-dropdown-content aria-hidden="true" >
																<ul class="disc text-xmd">
																	<?php echo e($itemeval->descripcion_item_general_mentoria); ?>

																</ul>
															</div>
														</li>
														<li>
															<div class="right stars-rating stars-30">
																<input type="radio" name="evaluacion_item_asesoria_<?php echo e($itemeval->codigo_item_general_mentoria); ?>" id="evaluacion_item_asesoria_<?php echo e($itemeval->codigo_item_general_mentoria); ?>_5" value="5" required="required" class="check-star">
																<label for="evaluacion_item_asesoria_<?php echo e($itemeval->codigo_item_general_mentoria); ?>_5" class="label-terms"><i class="mdi mdi-star"></i></label>
																<input type="radio" name="evaluacion_item_asesoria_<?php echo e($itemeval->codigo_item_general_mentoria); ?>" id="evaluacion_item_asesoria_<?php echo e($itemeval->codigo_item_general_mentoria); ?>_4" value="4" required="required" class="check-star">
																<label for="evaluacion_item_asesoria_<?php echo e($itemeval->codigo_item_general_mentoria); ?>_4" class="label-terms"><i class="mdi mdi-star"></i></label>
																<input type="radio" name="evaluacion_item_asesoria_<?php echo e($itemeval->codigo_item_general_mentoria); ?>" id="evaluacion_item_asesoria_<?php echo e($itemeval->codigo_item_general_mentoria); ?>_3" value="3" required="required" class="check-star">
																<label for="evaluacion_item_asesoria_<?php echo e($itemeval->codigo_item_general_mentoria); ?>_3" class="label-terms"><i class="mdi mdi-star"></i></label>
																<input type="radio" name="evaluacion_item_asesoria_<?php echo e($itemeval->codigo_item_general_mentoria); ?>" id="evaluacion_item_asesoria_<?php echo e($itemeval->codigo_item_general_mentoria); ?>_2" value="2" required="required" class="check-star">
																<label for="evaluacion_item_asesoria_<?php echo e($itemeval->codigo_item_general_mentoria); ?>_2" class="label-terms"><i class="mdi mdi-star"></i></label>
																<input type="radio" name="evaluacion_item_asesoria_<?php echo e($itemeval->codigo_item_general_mentoria); ?>" id="evaluacion_item_asesoria_<?php echo e($itemeval->codigo_item_general_mentoria); ?>_1" value="1" required="required" class="check-star">
																<label for="evaluacion_item_asesoria_<?php echo e($itemeval->codigo_item_general_mentoria); ?>_1" class="label-terms"><i class="mdi mdi-star"></i></label>
															</div>
														</li>
													</ul>
												</div>
											</li>
										<% } %>
									<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
								</ul>
							</div>
						</div>

						<div class="row col-equal-height align-bottom">
							<div class="small-8 columns">
								<h4 class="thin-header sky-blue-text">Comentario</h4>

								<div class="row">
									<div class="small-12 columns input-field">
										<textarea required name="comentario_evaluacion_asesoria" id="comentario_evaluacion_asesoria" cols="50" rows="2" class="materialize-textarea validate" data-abide-validator="maxWords" data-maxlen="300"></textarea>
										<label for="comentario_evaluacion_asesoria">Descripción</label>
									</div>
								</div>
							</div>
							<div class="small-4 columns input-field">
								<select name="tipo_comentario_evaluacion" id="tipo_comentario_evaluacion" data-abide-validator="requiredOf" data-requiredof="cometario_evaluacion_asesoria">
									<option value="" selected disabled>Elige tipo de comentario</option>
		 							<?php $__currentLoopData = App\Comentario::$evaluation; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
										<option value="<?php echo e($key); ?>"><?php echo e($value); ?></option>
									<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
								</select>
							</div>
						</div>

						<div class="row">
							<div class="mobile-11 tablet-3 medium-2 right columns save-section">
								<?php echo Form::submit('Evaluar', ['class' => 'button medium sky-blue expand btn-shadow radius']); ?>

							</div>
						</div>
					<?php echo Form::close(); ?>

				</section>
			</div>
		</div>
	</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('core.mentoring.mentoring', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>