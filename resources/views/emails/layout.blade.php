<!DOCTYPE html>
<html lang="es">
	<head>
		<meta charset="utf-8">
	</head>
	<body>
		{{--*/
			$bgcolor_inst = $_inst_color;
			$color_inst = '#ffffff';
			$bgcolor_tuproyecto = '#000000';
			$color_tuproyecto = '#ffffff';
			$font_family_tuproyecto = "Arial, 'Helvetica Neue', Helvetica, Roboto, sans-serif";
			$font_color = '#000000';
			$font_wigth = 'normal';
			$font_family_text = "Arial, 'Helvetica Neue', Helvetica, Roboto, sans-serif";
			$font_size_text = '13.5px';
			$font_wigth_text = 'lighter';

			$table_wrap = '100%';
			$table_wrap_border = 0;
			$table_wrap_cellspacing = 0;
			$table_wrap_cellpadding = 0;
			$table_wrap_style = "background-color:#ffffff";

			$table_inner_width = 570;
			$table_inner_border = 0;
			$table_inner_cellspacing = 0;
			$table_inner_cellpadding = 0;
			$table_inner_align = 'center';

			$table_msg_style = "font-family: $font_family_text; font-size: 9px; padding: 9px 7px;";

			$table_header_style = "background-color:$bgcolor_inst; color:$color_inst; font-family:$font_family_tuproyecto; font-size:15px; font-weight:lighter; text-transform:uppercase; letter-spacing:.8px; padding: 1px 0px;";

			$table_content_style = "background-color:#ffffff; color:#000000; font-family:$font_family_text; font-size:$font_size_text; font-wigth:$font_wigth_text; padding:54px 38px 63px;";

			$table_footer_style_inst = "background-color:$bgcolor_inst; color:$color_inst; font-family: $font_family_text; font-size:11px; font-weight:normal";

			$table_footer_style = "background-color:$bgcolor_tuproyecto; color:$color_tuproyecto; font-family:$font_family_tuproyecto; font-size:9.8px; font-weight:bold; text-transform:uppercase; padding:5px 0px;";
		/*--}}
		<table width="{{ $table_wrap }}" border="{{ $table_wrap_border  }}" cellspacing="{{ $table_wrap_cellspacing }}" cellpadding="{{ $table_wrap_cellpadding }}" style="{{ $table_wrap_style }}"  align="{{ $table_inner_align }}">
			{{--
				<tr>
					<td>
						<table width="{{ $table_inner_width }}" border="{{ $table_inner_border }}" cellspacing="{{ $table_inner_cellspacing }}" cellpadding="{{ $table_inner_cellpadding }}" align="{{ $table_inner_align }}" style="{{ $table_msg_style }}">
							<tr>
								<td align="center">
									¿No puedes leer correctamente este mensaje? <a href="#"><span>version online</span></a>
								</td>
							</tr>
						</table>
					</td>
				</tr>
			--}}
			<tr>
				<td>
					<table width="{{ $table_inner_width }}" border="{{ $table_inner_border }}" cellspacing="{{ $table_inner_cellspacing }}" cellpadding="{{ $table_inner_cellpadding }}" align="{{ $table_inner_align }}" style="{{ $table_header_style }}">
						<tr>
							<td width="90%" align="center">
								<h3 style="margin:0">{{{ $_inst_name }}}</h3>
							</td>
							<td width="10%" align="left" valign="middle">
								<a href="{{{ $_inst_url }}}">{!! HTML::image($_inst_img, 'Logo', array('style' => 'width:30px;height:30px;')) !!}</a>
							</td>
						</tr>
					</table>
				</td>
			</tr>
			<tr>
				<td>
					<table width="{{ $table_inner_width }}" border="{{ $table_inner_border }}" cellspacing="{{ $table_inner_cellspacing }}" cellpadding="{{ $table_inner_cellpadding }}" align="{{ $table_inner_align }}" style="{{ $table_content_style }}">
						<tr>
							<td align="left">
								<p>{{ Lang::get('app.mail.hello', array('name' => $_to_name)) }}</p>
								@yield('content')
								<br /><br />
						  		<p>{!! Lang::get('app.mail.team', array('name' => $_inst_name)) !!}</p>
							</td>
						</tr>
					</table>
				</td>
			</tr>
			<tr>
				<td>
					<table width="{{ $table_inner_width }}" border="{{ $table_inner_border }}" cellspacing="{{ $table_inner_cellspacing }}" cellpadding="{{ $table_inner_cellpadding }}" align="{{ $table_inner_align }}" style="{{ $table_footer_style_inst }}">
						<tr>
							<td>
								<table width="95%" border="0" cellspacing="20" cellpadding="0" align="center">
									<tr>
										<td colspan="3" align="center" style="text-transform:uppercase; font-weight:bold; color:{{ $color_inst }}">{{{ Lang::get('app.followus') }}}</td>
									</tr>
									<tr>
										<td align="center" width="35%">
											<a href="{{{ $_inst_facebook }}}" target="_blank">
												{!! HTML::image(Config::get('tuproyecto.logo_facebook'), 'Facebook') !!}
											</a>
										</td>
										<td align="center" width="30%">
											<a href="{{{ $_inst_twitter }}}" target="_blank">
												{!! HTML::image(Config::get('tuproyecto.logo_twitter'), 'Twitter') !!}
											</a>
										</td>
										<td align="center" width="35%">
											<a href="{{{ $_inst_youtube }}}" target="_blank">
												{!! HTML::image(Config::get('tuproyecto.logo_youtube'), 'Youtube') !!}
											</a>
										</td>
									</tr>
								</table>
							</td>
						</tr>
						<tr>
							<td>
								<table width="95%" border="0" cellspacing="0" cellpadding="0" align="center">
									<tr>
										<td align="center">
											<p style="color:{{ $color_inst }}">{{ Lang::get('app.mail.footer') }}</p>
										</td>
									</tr>
								</table>
							</td>
						</tr>
					</table>
				</td>
			</tr>
			<tr>
				<td height="5"></td>
			</tr>
			<tr>
				<td>
					<table width="{{ $table_inner_width }}" border="{{ $table_inner_border }}" cellspacing="{{ $table_inner_cellspacing }}" cellpadding="{{ $table_inner_cellpadding }}" align="{{ $table_inner_align }}" style="{{ $table_footer_style }}">
						<tr>
							<td>
								<table width="92%" border="0" cellspacing="0" cellpadding="0" align="center">
									<tr>
										<td width="30%" align="left" style="color:{{ $color_inst }}">Desarrollador por</td>
										<td width="30%" align="left" style="color:{{ $color_inst }}">
											<a href="{{ Config::get('tuproyecto.url') }}" target="_black">{!! HTML::image(Config::get('tuproyecto.logo'), Config::get('tuproyecto.title')) !!}</a>
										</td>
										<td width="40%" align="left" style="color:{{ $color_inst }}">La plataforma del emprendimiento</td>
									</tr>
								</table>
							</td>
						</tr>
					</table>
				</td>
			</tr>
		</table>
	</body>
</html>
