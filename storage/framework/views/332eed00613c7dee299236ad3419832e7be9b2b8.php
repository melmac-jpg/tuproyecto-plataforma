<div class="content-form-login">
	<div class="row">
        <div class="<?php echo e(App\RegistroSesion::getLoginSocial() ? 'tablet-6' : 'small-12'); ?> columns">
			<div class="content-login-inner">
				<div class="text-center">
					<label class="label title text-center text-md gray-base-text gray-dark-text">Ingresa tus datos para continuar</label>
				</div>
				<?php echo Form::open(['action' => null, 'id' => 'form-user-vote', 'name' => 'form-user-vote', 'data-abide' => '']); ?>

					<div class="row">
						<div class="small-12 columns input-field">
							<i class="mdi mdi-email prefix"></i>
							<?php echo Form::text('correo_electronico', Input::old('correo_electronico'), [
								'id' => 'correo_electronico_user_vote',
								'class' => 'validate',
								'required' => 'required',
								'pattern' => 'email'
							]); ?>

							<label for="correo_electronico" data-error="E-mail incorrecto.">E-mail</label>
						</div>
                    </div>
                    <div class="row">
						<div class="small-12 columns input-field">
							<i class="mdi mdi-account prefix"></i>
							<?php echo Form::text('name', Input::old('name'), [
								'id' => 'name_user_vote',
								'class' => 'validate',
								'required' => 'required',
							]); ?>

							<label for="name_user_vote" data-error="Campo obligatorio.">Nombre</label>
						</div>
					</div>
                    <div class="row">
						<div class="small-12 columns input-field">
							<i class="mdi mdi-phone prefix"></i>
							<?php echo Form::text('phone', Input::old('phone'),[
                                'id' => 'phone_user_vote',
								'class' => 'validate phone-mask-co',
								'required' => 'required'
							]); ?>

							<label for="phone_user_vote" data-error="Campo obligatorio.">Celular</label>
						</div>
                    </div>
                    <div class="row">
                        <div id="terms-content" class="terms-content text-left">
                            <input type="checkbox" name="manejo_datos" id="manejo_datos" value="yes" required="" class="validate">
                            <label for="manejo_datos" class="label-terms dark-text" data-error="Debes aceptar los los terminos de datos para continuar">
<<<<<<< HEAD
							Acepto los <a href="<?php echo e(route('privacidad')); ?>" target="_blank" rel="noopener noreferrer">términos de manejos de datos</a>
=======
                                Acepto los terminos de manejos de datos
>>>>>>> e5e15df129b5d705fcf69726875168e54131e5b6
                            </label>
                        </div>
                    </div>

					<?php if(isset($errors) && $errors->any()): ?>
						<br>
						<div class="row">
							<div class="small-12 columns">
								<div data-alert class="notice-box-tp alert" style="display:block;">
									<i class="icon-alert"></i>
									<span>
										<ul>
											<?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
												<li><?php echo $error; ?></li>
											<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
										</ul>
									</span>
								</div>
							</div>
						</div>
					<?php endif; ?>

					<div class="row">
						<div class="small-12 columns">
                            <br><br>
							<?php echo Form::submit(trans('app.vote'), ['class' => 'button xmedium sky-blue expand btn-lowerc btn-shadow radius widget-login-recaptcha', 'data-key-recaptcha' => App\RegistroSesion::getRecaptchaKey()]); ?>

						</div>
					</div>
				<?php echo Form::close(); ?>

			</div>
		</div>
    </div>
</div>
