
<script type="text/template" id="survey-open-question-tpl">
	<% if(!opcional_pregunta_encuesta && tipo_campo_pregunta != window._tp.typeQuestionField['agree_terms'] && !review) { %>
		<em class="required-msg lighter-text gray-light-text text-xmd"><span class="alert-text">*</span> <%- window.formatMessage('survey/require_question_text')%></em>
	<% } %>
	<div class="title-question-survey">
		<span class="pos-question-survey"><%- numero_pregunta_encuesta ? numero_pregunta_encuesta +'.' : '' %></span>
		<%= texto_pregunta_encuesta %>
	</div>
	<% if(texto_opcional_pregunta) { %>
		<p class="text-xmd gray-dark-text thin-text"><%- texto_opcional_pregunta %></p>
	<% } %>

	
	<% if(review) { %>
		<% if(!_.isNull(respuesta) && !_.isUndefined(respuesta)) { %>
			<div class="row">
				<div class="small-12 columns">
					<% if(tipo_campo_pregunta == window._tp.typeQuestionField['cities']) { %>

						<?php $__currentLoopData = App\Ciudad::getCities(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $city): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
							<% if(respuesta == '<?php echo e($city->key); ?>') { %>
								<p class="text-md"><?php echo e($city->value); ?></p>
							<% } %>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

					<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['date'] || tipo_campo_pregunta == window._tp.typeQuestionField['before_date']) { %>

						<p class="text-md"><%- window.moment(respuesta).format('YYYY-MM-DD') %></p>

					<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['number_format']) { %>

						<p class="text-md"><%- Globalize.formatNumber(parseFloat(respuesta)) %></p>

					<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['ciiu']) { %>

						<?php $__currentLoopData = App\SectorInteres::getInterests(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $interest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
							<% if(respuesta == '<?php echo e($interest->codigo_sector_interes); ?>') { %>
								<p class="text-md"><?php echo e(str_pad($interest->codigo_sector_interes,4,'0',STR_PAD_LEFT).' - '.$interest->nombre_sector_interes); ?></p>
							<% } %>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

					<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['education_level']) { %>

						<?php $__currentLoopData = App\NivelEducacion::getLevels(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
							<% if(respuesta == '<?php echo e($level->codigo_nivel_educacion); ?>') { %>
								<p class="text-md"><?php echo e($level->nombre_nivel_educacion); ?></p>
							<% } %>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

					<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['economic_sector']) { %>

						<?php $__currentLoopData = App\SectorEconomico::getSectors(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sector): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
							<% if(respuesta == '<?php echo e($sector->codigo_sector_economico); ?>') { %>
								<p class="text-md"><?php echo e($sector->nombre_sector_economico); ?></p>
							<% } %>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

					<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['currency'] || tipo_campo_pregunta == window._tp.typeQuestionField['negative_currency']) { %>

						<p class="text-md"><%- Globalize.formatCurrency(parseFloat(respuesta), sigla_moneda || 'COP', {style: "symbol", minimumFractionDigits: 0, maximumFractionDigits: 2}) %></p>

					<% } else { %>
						<p class="text-md"><%- respuesta %></p>
					<% } %>
				</div>
			</div>
		<% } %>
	<% }else { %>
		<div class="row">
			<div class="small-12 columns">
				<% if( !tipo_campo_pregunta || !_.contains(['full_year','longText','cities','pass_confirm','agree_terms','date','before_date','number_format', 'ciiu', 'education_level', 'economic_sector', 'currency', 'negative_currency', 'phone', 'integer', 'identification'], _.findKey(window._tp.typeQuestionField, function(type){return type == tipo_campo_pregunta;})) ) { %>

					<div class="row">
						<div class="tablet-6 medium-5 columns end input-field">
							<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="<%- respuesta %>" placeholder="Escribe tu respuesta..." <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? 'requiredOf ' : '' %><%- tipo_campo_pregunta == window._tp.typeQuestionField['singleText'] ? 'maxLength' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> <%- tipo_campo_pregunta == window._tp.typeQuestionField['singleText'] ? (longitud_pregunta_encuesta ? 'length='+longitud_pregunta_encuesta : 'length=200') : '' %> pattern="<%- _.findKey(window._tp.typeQuestionField, function (validate) { return validate == tipo_campo_pregunta; }) || '' %>" class="<%- _.findKey(window._tp.typeQuestionField, function (validate) { return validate == tipo_campo_pregunta; }) || '' %>" maxlength="<%- longitud_pregunta_encuesta ? longitud_pregunta_encuesta : 200 %>" >
						</div>
					</div>

				<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['full_year']) { %>

					<div class="row">
						<div class="tablet-2 medium-1 columns end input-field">
							<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="<%- respuesta %>" placeholder="YYYY" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? 'requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> pattern="full_year" class="full_year" maxlength="4" >
						</div>
					</div>

				<% }else if(tipo_campo_pregunta == window._tp.typeQuestionField['longText']) { %>

					<div class="row">
						<div class="small-12 columns input-field">
							<textarea name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" placeholder="Escribe tu respuesta..." <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="maxWords<%- pregunta_padre ? ' requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> data-maxlen="<%- longitud_pregunta_encuesta ? longitud_pregunta_encuesta : '200' %>" pattern="longText" class="materialize-textarea"><%- respuesta %></textarea>
						</div>
					</div>

				<% }else if(tipo_campo_pregunta == window._tp.typeQuestionField['cities']) { %>

					<div class="row">
						<div class="tablet-6 medium-5 columns end input-field">
							<select name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" class="choice-select browser-default" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-placeholder="Selecciona una ubicación" placeholder="Selecciona una ubicación" data-abide-validator="<%- pregunta_padre ? 'requiredOf' : ''%>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %>>
								<option value=""></option>
								<?php $__currentLoopData = App\Ciudad::getCities(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $city): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
									<option value="<?php echo e($city->key); ?>" <%- respuesta == '<?php echo e($city->key); ?>' ? 'selected': ''%> ><?php echo e($city->value); ?></option>
								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
							</select>
						</div>
					</div>

				<% }else if(tipo_campo_pregunta == window._tp.typeQuestionField['pass_confirm']) { %>

					<div class="row">
						<div class="small-12 tablet-5 medium-4 columns input-field">
							<input type="password" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="" <%- !opcional_pregunta_encuesta ? 'required' : '' %> pattern="alpha_num_dash" class="validate">
							<label for="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" data-error="La clave solo acepta caracteres alfanuméricos sin acentos, ni caracteres extraños.">Contraseña</label>
						</div>
						<div class="small-12 tablet-5 medium-4 columns end input-field">
							<input type="password" value="" data-equalto="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" <%- !opcional_pregunta_encuesta ? 'required' : '' %> pattern="alpha_num_dash" class="validate">
							<label for="" data-error="Las claves no coinciden">Confirmar contraseña</label>
						</div>
					</div>

				<% }else if(tipo_campo_pregunta == window._tp.typeQuestionField['agree_terms']) { %>

					<div class="row">
						<div class="small-12 columns">
							<div id="terms-content" class="terms-content text-center">
								<input type="checkbox" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="yes" <%- !opcional_pregunta_encuesta ? 'required' : '' %> class="validate" >
								<label for="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" class="label-terms dark-text">
									Acepto los <?php echo link_to_route('terminos', 'Términos de Uso', [], ['target' => '_blank', 'class' => 'sky-blue-text bold-text']); ?> y
									<?php echo link_to_route('privacidad', 'Políticas de Privacidad', [], ['target' => '_blank', 'class' => 'sky-blue-text bold-text']); ?> de
									<span class="bold-text dark-text"><?php echo e(ucwords( App\RegistroSesion::getInstitutionName() )); ?>.</span>
								</label>
								<span class="error">Para poder utilizar nuestros servicios, debes aceptar las condiciones del servicio de <?php echo e(ucwords( App\RegistroSesion::getInstitutionName() )); ?>.</span>
							</div>
						</div>
					</div>

				<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['date'] || tipo_campo_pregunta == window._tp.typeQuestionField['before_date']) { %>

					<div class="row">
						<div class="tablet-3 medium-2 columns end input-field">
							<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="<%- respuesta %>" placeholder="Escribe tu respuesta..." <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? 'requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> <%- !opcional_pregunta_encuesta ? 'pattern=date' : '' %> class="<%- tipo_campo_pregunta == window._tp.typeQuestionField['before_date'] ? 'datebeforepk' : 'datepk'%>" >
						</div>
					</div>

				<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['number_format']) { %>

					<div class="row">
						<div class="tablet-3 medium-2 columns end input-field">
							<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="<%- !_.isEmpty(respuesta) || _.isNumber(respuesta) ? respuesta : 0 %>" placeholder="" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? 'requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> pattern="<%- _.findKey(window._tp.typeQuestionField, function (validate) { return validate == tipo_campo_pregunta; }) || '' %>" class="number-mask" <%- longitud_pregunta_encuesta ? 'length='+longitud_pregunta_encuesta : '' %> <%- longitud_pregunta_encuesta ? 'maxlength='+longitud_pregunta_encuesta : '' %>>
						</div>
					</div>

				<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['ciiu']) { %>

					<div class="row">
						<div class="tablet-10 medium-8 columns end input-field">
							<select name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" class="choice-select browser-default" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-placeholder="Seleccione actividad económica" placeholder="Seleccione actividad económica">
								<option value=""></option>
								<?php $__currentLoopData = App\SectorInteres::getInterests(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $interest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
									<option value="<?php echo e($interest->codigo_sector_interes); ?>" <%- respuesta == '<?php echo e($interest->codigo_sector_interes); ?>' ? 'selected': ''%>><?php echo e(str_pad($interest->codigo_sector_interes,4,'0',STR_PAD_LEFT).' - '.$interest->nombre_sector_interes); ?></option>
								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
							</select>
						</div>
					</div>

				<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['education_level']) { %>

					<div class="row">
						<div class="tablet-6 medium-5 columns end input-field">
							<select name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" class="choice-select browser-default" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-placeholder="Seleccione nivel de educación" placeholder="Seleccione nivel de educación">
								<option value=""></option>
								<?php $__currentLoopData = App\NivelEducacion::getLevels(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
									<option value="<?php echo e($level->codigo_nivel_educacion); ?>" <%- respuesta == '<?php echo e($level->codigo_nivel_educacion); ?>' ? 'selected': ''%>><?php echo e($level->nombre_nivel_educacion); ?></option>
								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
							</select>
						</div>
					</div>

				<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['economic_sector']) { %>

					<div class="row">
						<div class="tablet-10 medium-8 columns end input-field">
							<select name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" class="choice-select browser-default" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-placeholder="Seleccione sector económico" placeholder="Seleccione sector económico">
								<option value=""></option>
								<?php $__currentLoopData = App\SectorEconomico::getSectors(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sector): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
									<option value="<?php echo e($sector->codigo_sector_economico); ?>" <%- respuesta == '<?php echo e($sector->codigo_sector_economico); ?>' ? 'selected': ''%>><?php echo e($sector->nombre_sector_economico); ?></option>
								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
							</select>
						</div>
					</div>

				<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['currency'] || tipo_campo_pregunta == window._tp.typeQuestionField['negative_currency']) { %>

					<div class="row">
						<div class="tablet-3 medium-2 columns end input-field">
							<% var maskNegative = tipo_campo_pregunta == window._tp.typeQuestionField['negative_currency'] ? 'ncurrencyMasks' : 'currencyMasks'; %>

							<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="<%- !_.isEmpty(respuesta) || _.isNumber(respuesta) ? respuesta : 0 %>" placeholder="" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? 'requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> class="<%- sigla_moneda ? window._tp[maskNegative][sigla_moneda.toLowerCase()] : window._tp[maskNegative]['cop'] %>" >
						</div>
					</div>

				<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['phone']) { %>

					<div class="row">
						<div class="tablet-6 medium-5 columns end input-field">
							<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="<%- !_.isEmpty(respuesta) || _.isNumber(respuesta) ? respuesta : '' %>" placeholder="Escribe tu respuesta..." <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? 'requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> class="phone-mask-co" >
						</div>
					</div>

				<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['integer']) { %>

					<div class="row">
						<div class="tablet-3 medium-2 columns end input-field">
							<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="<%- !_.isEmpty(respuesta) || _.isNumber(respuesta) ? respuesta : 0 %>" placeholder="" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? 'requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> pattern="<%- _.findKey(window._tp.typeQuestionField, function (validate) { return validate == tipo_campo_pregunta; }) || '' %>" class="integer-mask" <%- longitud_pregunta_encuesta ? 'length='+longitud_pregunta_encuesta : '' %> <%- longitud_pregunta_encuesta ? 'maxlength='+longitud_pregunta_encuesta : '' %>>
						</div>
					</div>

				<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['identification']) { %>

					<div class="row">
						<div class="tablet-3 medium-2 columns end input-field">
							<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="<%- respuesta %>" placeholder="Escribe tu respuesta..." <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? 'requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> pattern="" class="indetification-mask" <%- longitud_pregunta_encuesta ? 'length='+longitud_pregunta_encuesta : '' %> <%- longitud_pregunta_encuesta ? 'maxlength='+longitud_pregunta_encuesta : '' %>>
						</div>
					</div>

				<% } %>
			</div>
		</div>
	<% } %>
</script>



<script type="text/template" id="">
	<div class="row">
		<div class="tablet-6 medium-5 columns end input-field">
			<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="<%- respuesta %>" placeholder="Escribe tu respuesta..." <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? 'requiredOf ' : '' %><%- tipo_campo_pregunta == window._tp.typeQuestionField['singleText'] ? 'maxLength' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> <%- tipo_campo_pregunta == window._tp.typeQuestionField['singleText'] ? (longitud_pregunta_encuesta ? 'length='+longitud_pregunta_encuesta : 'length=200') : '' %> pattern="<%- _.findKey(window._tp.typeQuestionField, function (validate) { return validate == tipo_campo_pregunta; }) || '' %>" class="<%- _.findKey(window._tp.typeQuestionField, function (validate) { return validate == tipo_campo_pregunta; }) || '' %>" maxlength="<%- longitud_pregunta_encuesta ? longitud_pregunta_encuesta : 200 %>" >
		</div>
	</div>
</script>

<script type="text/template" id="">
	<div class="row">
		<div class="tablet-2 medium-1 columns end input-field">
			<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="<%- respuesta %>" placeholder="YYYY" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? 'requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> pattern="full_year" class="full_year" maxlength="4" >
		</div>
	</div>
</script>

<script type="text/template" id="">
	<div class="row">
		<div class="small-12 columns input-field">
			<textarea name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" placeholder="Escribe tu respuesta..." <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="maxWords<%- pregunta_padre ? ' requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> data-maxlen="<%- longitud_pregunta_encuesta ? longitud_pregunta_encuesta : '200' %>" pattern="longText" class="materialize-textarea"><%- respuesta %></textarea>
		</div>
	</div>
</script>

<script type="text/template" id="">
	<div class="row">
		<div class="tablet-6 medium-5 columns end input-field">
			<select name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" class="choice-select browser-default" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-placeholder="Selecciona una ubicación" placeholder="Selecciona una ubicación" data-abide-validator="<%- pregunta_padre ? 'requiredOf' : ''%>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %>>
				<option value=""></option>
				<?php $__currentLoopData = App\Ciudad::getCities(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $city): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
					<option value="<?php echo e($city->key); ?>" <%- respuesta == '<?php echo e($city->key); ?>' ? 'selected': ''%> ><?php echo e($city->value); ?></option>
				<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
			</select>
		</div>
	</div>
</script>

<script type="text/template" id="">
	<div class="row">
		<div class="small-12 tablet-5 medium-4 columns input-field">
			<input type="password" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="" <%- !opcional_pregunta_encuesta ? 'required' : '' %> pattern="alpha_num_dash" class="validate">
			<label for="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" data-error="La clave solo acepta caracteres alfanuméricos sin acentos, ni caracteres extraños.">Contraseña</label>
		</div>
		<div class="small-12 tablet-5 medium-4 columns end input-field">
			<input type="password" value="" data-equalto="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" <%- !opcional_pregunta_encuesta ? 'required' : '' %> pattern="alpha_num_dash" class="validate">
			<label for="" data-error="Las claves no coinciden">Confirmar contraseña</label>
		</div>
	</div>
</script>

<script type="text/template" id="">
	<div class="row">
		<div class="small-12 columns">
			<div id="terms-content" class="terms-content text-center">
				<input type="checkbox" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="yes" <%- !opcional_pregunta_encuesta ? 'required' : '' %> class="validate" >
				<label for="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" class="label-terms dark-text" data-error="Para poder utilizar nuestros servicios, debes aceptar las condiciones del servicio de <?php echo e(ucwords( App\RegistroSesion::getInstitutionName() )); ?>.">
					Acepto los <?php echo link_to_route('terminos', 'Términos de Uso', [], ['target' => '_blank', 'class' => 'sky-blue-text bold-text']); ?> y
					<?php echo link_to_route('privacidad', 'Políticas de Privacidad', [], ['target' => '_blank', 'class' => 'sky-blue-text bold-text']); ?> de
					<span class="bold-text dark-text"><?php echo e(ucwords( App\RegistroSesion::getInstitutionName() )); ?>.</span>
				</label>
			</div>
		</div>
	</div>
</script>

<script type="text/template" id="">
	<div class="row">
		<div class="tablet-3 medium-2 columns end input-field">
			<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="<%- respuesta %>" placeholder="Escribe tu respuesta..." <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? 'requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> <%- !opcional_pregunta_encuesta ? 'pattern=date' : '' %> class="<%- tipo_campo_pregunta == window._tp.typeQuestionField['before_date'] ? 'datebeforepk' : 'datepk'%>" >
		</div>
	</div>
</script>

<script type="text/template" id="">
	<div class="row">
		<div class="tablet-3 medium-2 columns end input-field">
			<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="<%- !_.isEmpty(respuesta) || _.isNumber(respuesta) ? respuesta : 0 %>" placeholder="" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? 'requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> pattern="<%- _.findKey(window._tp.typeQuestionField, function (validate) { return validate == tipo_campo_pregunta; }) || '' %>" class="number-mask" <%- longitud_pregunta_encuesta ? 'length='+longitud_pregunta_encuesta : '' %> <%- longitud_pregunta_encuesta ? 'maxlength='+longitud_pregunta_encuesta : '' %>>
		</div>
	</div>
</script>

<script type="text/template" id="">
	<div class="row">
		<div class="tablet-10 medium-8 columns end input-field">
			<select name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" class="choice-select browser-default" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-placeholder="Seleccione actividad económica" placeholder="Seleccione actividad económica">
				<option value=""></option>
				<?php $__currentLoopData = App\SectorInteres::getInterests(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $interest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
					<option value="<?php echo e($interest->codigo_sector_interes); ?>" <%- respuesta == '<?php echo e($interest->codigo_sector_interes); ?>' ? 'selected': ''%>><?php echo e(str_pad($interest->codigo_sector_interes,4,'0',STR_PAD_LEFT).' - '.$interest->nombre_sector_interes); ?></option>
				<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
			</select>
		</div>
	</div>
</script>

<script type="text/template" id="">
	<div class="row">
		<div class="tablet-6 medium-5 columns end input-field">
			<select name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" class="choice-select browser-default" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-placeholder="Seleccione nivel de educación" placeholder="Seleccione nivel de educación">
				<option value=""></option>
				<?php $__currentLoopData = App\NivelEducacion::getLevels(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
					<option value="<?php echo e($level->codigo_nivel_educacion); ?>" <%- respuesta == '<?php echo e($level->codigo_nivel_educacion); ?>' ? 'selected': ''%>><?php echo e($level->nombre_nivel_educacion); ?></option>
				<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
			</select>
		</div>
	</div>
</script>

<script type="text/template" id="">
	<div class="row">
		<div class="tablet-10 medium-8 columns end input-field">
			<select name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" class="choice-select browser-default" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-placeholder="Seleccione sector económico" placeholder="Seleccione sector económico">
				<option value=""></option>
				<?php $__currentLoopData = App\SectorEconomico::getSectors(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sector): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
					<option value="<?php echo e($sector->codigo_sector_economico); ?>" <%- respuesta == '<?php echo e($sector->codigo_sector_economico); ?>' ? 'selected': ''%>><?php echo e($sector->nombre_sector_economico); ?></option>
				<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
			</select>
		</div>
	</div>
</script>

<script type="text/template" id="">
	<div class="row">
		<div class="tablet-3 medium-2 columns end input-field">
			<% var maskNegative = tipo_campo_pregunta == window._tp.typeQuestionField['negative_currency'] ? 'ncurrencyMasks' : 'currencyMasks'; %>

			<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="<%- !_.isEmpty(respuesta) || _.isNumber(respuesta) ? respuesta : 0 %>" placeholder="" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? 'requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> class="<%- sigla_moneda ? window._tp[maskNegative][sigla_moneda.toLowerCase()] : window._tp[maskNegative]['cop'] %>" >
		</div>
	</div>
</script>

<script type="text/template" id="">
	<div class="row">
		<div class="tablet-6 medium-5 columns end input-field">
			<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="<%- !_.isEmpty(respuesta) || _.isNumber(respuesta) ? respuesta : '' %>" placeholder="Escribe tu respuesta..." <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? 'requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> class="phone-mask-co" >
		</div>
	</div>
</script>

<script type="text/template" id="">
	<div class="row">
		<div class="tablet-3 medium-2 columns end input-field">
			<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="<%- !_.isEmpty(respuesta) || _.isNumber(respuesta) ? respuesta : 0 %>" placeholder="" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? 'requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> pattern="<%- _.findKey(window._tp.typeQuestionField, function (validate) { return validate == tipo_campo_pregunta; }) || '' %>" class="integer-mask" <%- longitud_pregunta_encuesta ? 'length='+longitud_pregunta_encuesta : '' %> <%- longitud_pregunta_encuesta ? 'maxlength='+longitud_pregunta_encuesta : '' %>>
		</div>
	</div>
</script>

<script type="text/template" id="">
	<div class="row">
		<div class="tablet-3 medium-2 columns end input-field">
			<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="<%- respuesta %>" placeholder="Escribe tu respuesta..." <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? 'requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> pattern="" class="indetification-mask" <%- longitud_pregunta_encuesta ? 'length='+longitud_pregunta_encuesta : '' %> <%- longitud_pregunta_encuesta ? 'maxlength='+longitud_pregunta_encuesta : '' %>>
		</div>
	</div>
</script>
