<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	</head>
	<body>
			<h3>CARTA DE COMPROMISO SUSCRITA POR {{ $data->nombre_empresa }} A FAVOR DEL BANCO DE COMERCIO EXTERIOR DE COLOMBIA S.A. - BANCÓLDEX, QUIEN ACTÚA COMO ADMINISTRADOR DE LA UNIDAD DE GESTIÓN DE CRECIMIENTO EMPRESARIAL DE CONFORMIDAD CON LO ESTABLECIDO EN EL ARTÍCULO 13 DE LA LEY 1753 DE 2015 Y EL CONVENIO INTERADMINISTRATIVO N° 375 DE 2015</h3>

			<p>El suscrito {{ $data->nombre_representante_legal }} {{ $data->apellidos_representante_legal }}, identificado con la cédula de ciudadanía número {{ $data->identificacion_rep_legal }} expedida en {{ $data->ciudad_expedicion_id_rep_legal }}, quien actúa en nombre y representación legal de {{ $data->nombre_empresa }}, sociedad domiciliada en la ciudad de {{ $data->ciudad_empresa }}, identificada con NIT {{ $data->nit_empresa }}, debidamente facultado para la suscripción del presente documento y quien, en adelante, y para los efectos de esta CARTA DE COMPROMISO se denominará LA EMPRESA, mediante el presente instrumento se obliga de forma unilateral, incondicional e irrevocable a favor de BANCÓLDEX, QUIEN ACTÚA COMO ADMINISTRADOR DE LA UNIDAD DE GESTION DE CRECIMIENTO EMPRESARIAL  (PATRIMONIO AUTÓNOMO), de conformidad con lo establecido en el artículo 13 de la Ley 1753 de 2015 y el Convenio Interadministrativo N° 375 de 2015 y que en adelante se denominará BANCOLDEX COMO ADMINISTRADOR DE LA UNIDAD DE GESTION DE CRECIMIENTO EMPRESARIAL, en los términos que se indican a continuación, previas las siguientes:</p>

			<p class="text-center">CONSIDERACIONES:</p>

			<p>1. Que la Ley 1753 de 2015 (Plan Nacional de Desarrollo 2014-2018) en su artículo 13 ordenó la unificación del Fondo de Modernización e Innovación para las Micro, Pequeñas y Medianas Empresas y de la Unidad de Desarrollo e Innovación en los siguientes términos:</p>

			<p>Artículo 13º. Fondo de Modernización e Innovación para las Micro, Pequeñas y Medianas Empresas y Unidad de Desarrollo e Innovación: Unifíquese en un sólo patrimonio autónomo el Fondo de Modernización e Innovación para las Micro, Pequeñas y Medianas Empresas y Unidad de Desarrollo e Innovación, creados por la Ley 590 de 2000 y 1450 de 2011. Este patrimonio autónomo, se regirá por normas de derecho privado, y será administrado por el Banco de Comercio Exterior S.A. (Bancóldex), de acuerdo con los lineamientos que fije el Gobierno Nacional a través de la Política pública que para el efecto defina el Ministerio de Comercio, Industria y Turismo.

			Los recursos que integrarán el patrimonio autónomo son los siguientes:</p>

			<p>1 Recursos provenientes del Presupuesto General de la Nación.</p>
			<p>2 Recursos aportados por las entidades nacionales, territoriales o por particulares a través de convenios o trasferencias.</p>
			<p>	3 Donaciones.</p>
			<p>	4 Recursos de cooperación nacional o internacional.</p>
			<p>	5 Rendimientos financieros generados por los recursos entregados, los cuales se reinvertirán de pleno derecho en el vehículo.</p>
			<p>	6 Las utilidades del Banco de Comercio Exterior (Bancóldex) previa aprobación del CONPES.</p>
			<p>	7 Los demás recursos que obtenga o se le asignen a cualquier título.

				Los gastos de funcionamiento y administración en que incurra por la operación de este patrimonio se reintegrarán a Bancóldex.
			</p>

			<p>
				2. Para desarrollar las anteriores disposiciones, el 15 de julio de 2015 se celebró entre el Ministerio de Comercio, Industria y Turismo, y el Banco de Comercio Exterior de Colombia S.A. – BANCOLDEX, el Convenio Marco Interadministrativo N° 375, el cual tiene por objeto dar cumplimiento a lo ordenado en los artículos 11 y 13 de la Ley 1753 de 2015.  De esta manera, la Unidad de Desarrollo e Innovación se transforma en la Unidad de Gestión de Crecimiento Empresarial, en adelante LA UNIDAD, la cual nace como un esfuerzo del Gobierno Nacional por generar condiciones para apalancar el desarrollo empresarial del País desde la innovación.
			</p>
			<p>
				3. El objetivo principal de la Unidad (iNNpulsa Colombia por su marca comercial) es intervenir  sobre los diferentes actores del sector productivo para conseguir que más innovadores y empresarios incursionen en procesos de desarrollo empresarial jalonados por la innovación. LA UNIDAD estimula la creación de alianzas entre el sector público, el sector privado y la academia, como eje fundamental del desarrollo empresarial y pilar de la estrategia nacional de innovación y trabaja por generar una cultura del emprendimiento y la innovación en el país.
			</p>

			<p>
				4. Que el día 03 de Octubre de 2016, LA UNIDAD abrió la invitación pública “ALDEA Emprendamos juntos una aventura que nos conecta” la cual tiene por objeto “Apoyar a empresarios y emprendedores innovadores en Colombia a superar sus obstáculos y encontrar financiación, dinamizando sus entornos regionales de innovación y emprendimiento, para que alcancen el máximo potencial de sus empresas, a través de una comunidad en la que pueden encontrar conexiones claves.”
			</p>

			<p>
				5. Que en cumplimiento de sus objetivos, LA UNIDAD busca por medio de ALDEA construir una comunidad donde empresarios y emprendedores innovadores tienen la oportunidad de superar las barreras más difíciles, a través de un proceso que incluye cuatro retos: Primer Reto: ¡Conozcámonos!, Segundo Reto: ¡Conversa con Expertos!, Tercer Reto: ¡Conéctate con tus asesores!, y Cuarto Reto: ¡Levantemos Capital!.
			</p>

			<p>
				6. Que luego de realizados el primer y segundo reto definido en los términos de la invitación ALDEA, identificadas y priorizadas las necesidades empresariales respectivas, LA EMPRESA ha sido acreedora de la(s)llave(s) de acceso por valor de ${{ number_format($valor_llave_acceso,0,',','.') }} para redimir en servicios ofrecidos por asesores de servicios especializados (En adelante ASESOR) habilitados previamente por iNNpulsa Colombia.
			</p>

			<p>
				7. Que la(s) llave(s) de acceso solo podrá(n) utilizarse para redimir servicios en las siguientes temáticas :
				@foreach($categories as $category)
				<ul>
					<li>{{ $category->nombre_categoria_producto }}</li>
				</ul>
				@endforeach
			</p>

			<p>
				8. Que la UNIDAD suministrará a LA EMPRESA información de los asesores y servicios especializados que se encuentran en cada una de las temáticas  mencionadas anteriormente, la descripción del servicio, alcance, costos equipo de trabajo, entre otra información  para facilitar la selección del ASESOR por parte de LA EMPRESA.
			</p>

			<p>
				9. Que LA EMPRESA deberá escoger, contactar y negociar a partir de las temáticas  de servicio mencionadas y valor de la llave de acceso correspondiente aquellos asesores que le resulten más atractivos a partir de la información enviada previamente por la UNIDAD para la prestación del servicio.
			</p>

			<p>
				10. Que por la naturaleza y propósitos del programa ALDEA, resulta crucial la participación activa y comprometida de LA EMPRESA como un actor clave alrededor del cual se desarrollarán gran parte las actividades del mismo.
			</p>

			<p>
				11. Que para efectos de lo anterior, LA EMPRESA firma la presente carta de compromiso para su vinculación y participación en el programa ALDEA.
				Previas las anteriores consideraciones la presente carta de compromiso se regirá por las siguientes:
			</p>

			<h3 class="text-center">CLÁUSULAS: </h3>

			<p>
				PRIMERA.- En virtud de la presente CARTA DE COMPROMISO, LA EMPRESA se obliga de forma unilateral, incondicional e irrevocable y de conformidad con lo establecido en la Invitación publicada el 3 de octubre de 2016 con sus respectivas adendas y a lo consignado en la presente CARTA DE COMPROMISO a favor de BANCÓLDEX COMO ADMINISTRADOR DE LA UNIDAD DE GESTIÓN DE CRECIMIENTO EMPRESARIAL a:
			</p>

			<p>
				1. Seleccionar al ASESOR que prestará el/los servicios que permitirán solucionar las problemáticas previamente identificadas y priorizadas y para las cuales fue otorgada la llave de acceso correspondiente.
			</p>

			<p>
				2. Realizar el proceso de negociación con el/los ASESORES habilitados por la UNIDAD y que resulten de su interés.
			</p>

			<p>
				3. Firmar el acuerdo de negociación pactado con el ASESOR, en el cual se describirá el alcance, actividades, número de sesiones de trabajo, entregables, resultados y demás condiciones pactadas del/los servicio(s) correspondiente(s) que se definan de común acuerdo con EL ASESOR, para asegurar la prestación del servicio en el plazo, precio y calidad esperada.
			</p>

			<p>
				4. Recibir el/los servicio(s) conforme al alcance, actividades, número de sesiones de trabajo, entregables, resultados y condiciones pactadas y consignadas en el documento denominado “Acuerdo de negociación” firmado entre el ASESOR y LA EMPRESA.
			</p>

			<p>
				5. Disponer el equipo de trabajo necesario para el desarrollo de las actividades que permitan la prestación del servicio por el ASESOR e informar a LA UNIDAD el interlocutor encargado de coordinar tales actividades (agendas, reuniones, participación de los actores requeridos, lugares de reunión, logística, etc.)
			</p>

			<p>
				6. Recibir y aplicar los conocimientos y herramientas transferidos por EL ASESOR conforme a los servicios prestados y consignados en el acuerdo de negociación firmado entre el ASESOR y LA EMPRESA.
			</p>

			<p>
				7. Firmar el control de asistencia de las sesiones de trabajo realizadas con el ASESOR de acuerdo a las condiciones pactadas y consignadas en el documento denominado “Acuerdo de negociación”.
			</p>

			<p>
				8. Suministrar a LA UNIDAD la información que ésta le solicite para adelantar la supervisión del contrato de prestación de servicios celebrado entre ésta y EL ASESOR y la información que le permita a LA UNIDAD conocer la evolución de LA EMPRESA antes y con posterioridad a al recibo del servicio prestado por el ASESOR.
			</p>

			<p>
				9. Presentar a la UNIDAD la evaluación del servicio prestado por EL ASESOR.
			</p>

			<p>
				10. Informar a LA UNIDAD el desempeño, disposición y compromiso del ASESOR prestador del servicio.
			</p>

			<p>
				11. Reconocer y pagar al ASESOR la remuneración que le corresponda conforme a la diferencia entre el valor total del servicio seleccionado y el valor de la llave otorgada por la UNIDAD, de acuerdo con lo establecido en el acuerdo de negociación, previamente validado por la UNIDAD.
			</p>

			<p>
				12. Si el precio del servicio supera el valor de la Llave de Acceso, bien sea por que la tarifa negociada con el ASESOR es superior al monto de la Llave de Acceso o por un aumento en la tasa de cambio (en el caso de servicios ofertados por asesores extranjeros en monedas diferentes a pesos colombianos - COP), este deberá ser asumido por LA EMPRESA por lo que LA UNIDAD no tendrá ninguna responsabilidad sobre el valor que supere el monto de la Llave de Acceso.
			</p>

			<p>
				13. Autorizar expresa e irrevocablemente a iNNpulsa Colombia para reproducir, distribuir, comunicar públicamente en cualquier forma y por cualquier medio la socialización sobre su experiencia en el programa ALDEA de LA UNIDAD y para el cual recibió la llave de acceso.
			</p>

			<p>
				SEGUNDA.- El presente compromiso será irrevocable y su plazo dependerá de la duración del servicio pactado en el acuerdo de negociación entre LA EMPRESA y LA UNIDAD y (3) tres meses más.
			</p>

			<p>
				TERCERA.-.LA UNIDAD no se hace responsable bajo ningún concepto de la calidad del servicio prestado por EL ASESOR de Servicios Especializados, por lo que LA EMPRESA deberá prever en el Acuerdo de negociación que celebre con EL ASESOR, lo que considere necesario para recibir el servicio a satisfacción.
			</p>


			<p>
				CUARTA.- LA EMPRESA promete pagar incondicionalmente, en caso del incumplimiento total o parcial, o aún por el simple retardo en el cumplimiento, de cualquiera de las obligaciones señaladas en el presente instrumento a la orden de BANCÓLDEX, COMO ADMINISTRADOR DE LA UNIDAD DE GESTION DE CRECIMIENTO EMPRESARIAL, la suma de ${{ number_format($valor_llave_acceso,0,',','.') }}, correspondiente al valor de la llave de acceso otorgada por LA UNIDAD., BANCÓLDEX ACTUANDO COMO ADMINISTRADOR DE LA UNIDAD DE GESTIÓN DE CRECIMIENTO EMPRESARIAL hará exigible esta suma, la cual podrá ser exigida ejecutivamente, sin necesidad de requerimiento judicial o privado alguno ni constitución en mora a LA EMPRESA.  Lo anterior, sin perjuicio de que BANCÓLDEX, COMO ADMINISTRADOR DE LA UNIDAD DE GESTIÓN DE CRECIMIENTO EMPRESARIAL pueda exigir adicionalmente las prestaciones e indemnizaciones derivadas del incumplimiento de esta CARTA DE COMPROMISO, y sin que se extinga por ello la obligación principal.
			</p>

			<p>
				QUINTA.- LA EMPRESA certifica a BANCÓLDEX, COMO ADMINISTRADOR DE LA UNIDAD DE GESTION DE CRECIMIENTO EMPRESARIAL que sus recursos no provienen ni se destinan al ejercicio de ninguna actividad ilícita o de actividades de lavado de dineros provenientes de éstas o de actividades relacionadas con la financiación del terrorismo.

				LA EMPRESA se obliga a realizar todas las actividades encaminadas a asegurar que todos sus socios, administradores, clientes, proveedores, empleados, etc., y los recursos de estos, no se encuentren relacionados o provengan, de actividades ilícitas, particularmente de lavado de activos o financiación del terrorismo.

				En todo caso, si durante el plazo de vigencia del presente compromiso LA EMPRESA, algunos de sus administradores o socios llegaren a resultar inmiscuidos en una investigación de cualquier tipo (penal, administrativa, etc.) relacionada con actividades ilícitas, lavado de dinero o financiamiento del terrorismo, o fuese incluido en listas de control como las de la ONU, OFAC, etc., BANCÓLDEX, COMO ADMINISTRADOR DE LA UNIDAD DE GESTION DE CRECIMIENTO EMPRESARIAL tiene el derecho de terminar unilateralmente el presente compromiso y a exigir inmediatamente el pago de la suma establecida en la Cláusula Cuarta de este instrumento sin que por este hecho esté obligado a indemnizar ningún tipo de perjuicio a LA EMPRESA.
			</p>

			<p>
				SEXTA.- MERITO EJECUTIVO: Para todos los efectos legales el presente instrumento presta merito ejecutivo.
			</p>

			<p>
				Para constancia se firma por LA EMPRESA en la ciudad de _____________, en dos (2) ejemplares originales del mismo tenor y contenido, a los _______ días del mes de _________________________ de _________.
			</p>



			<p>{{ $data->nombre_empresa }}</p>

			<p>__________________________</p>
			<p>	{{ $data->nombre_representante_legal }} {{ $data->apellidos_representante_legal }} </p>
			<p>	C.C {{ $data->identificacion_rep_legal }}</p>

	</body>
</html>
