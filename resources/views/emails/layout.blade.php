<!DOCTYPE html>
<html lang="es">
	<head>
		<meta charset="utf-8">
	</head>
	<body>
		{{--*/
			$bgcolor_inst = $_inst_color;
			$color_white = '#ffffff';
			$font_color = '#000000';
			$font_weigth = 'normal';
			$font = "'Lucida Sans Unicode', 'Lucida Grande', sans-serif";
			$font_family = "font-family:$font;";
			$font_size_text = "font-size:13.5px;";
			$font_size_text_2 = "font-size:18px;";
			$font_weight_light = "font-weight:lighter;";
			$font_color_white = "color:$color_white;";

			$color_inst_alt = "#ff5656";
			$bgcolor_inst_alt = "background-color:$color_inst_alt;";
			$font_color_inst_alt = "color:$color_inst_alt;";

			$color_inst_alt_dark = "#f23d3d";
			$box_shadow_cta_inst = "border-right:2px solid $color_inst_alt_dark;border-bottom:2px solid $color_inst_alt_dark;";

			$border_radius = "border-radius: 3px;";

			$text_center = "text-align:center;";

			$gray_1 = "#f7f7f7";
			$gray_2 = "#ededed";
			$gray_3 = "#727272";
			$gray_4 = "#3a3a3a";
			$bg_white = "background-color:#FFFFFF;";

			$text_color_1 = "color:$gray_4;";
			$text_color_2 = "color:$gray_3";


			$bg_gray_1 = "background-color:$gray_1;";
			$header_border_top = "border-top:7px solid $bgcolor_inst;";
			$borders = "border-left:1px solid $gray_2;border-right:1px solid $gray_2;";
			$border_bottom = "border-bottom:1px solid $gray_2;";

			$padding_20 = "padding:20px;";
			
			$box_shadow = "border-right:1px solid #e5e5e5;border-bottom:1px solid #e5e5e5;";
			


			$table_wrap_width = '100%';
			$table_wrap_height = '100%';
			$table_wrap_border = 0;
			$table_wrap_cellspacing = 0;
			$table_wrap_cellpadding = 0;
			$table_wrap_style = "background-color:#ffffff";

			$table_inner_width = 600;
			$table_inner_border = 0;
			$table_inner_cellspacing = 0;
			$table_inner_cellpadding = 0;
			$table_inner_align = 'center';

			$table_inner_width_content = 520;

			$table_msg_style = "$font_family font-size: 9px; padding: 9px 7px;";

			$table_content_style = "background-color:$color_white; $font_color_white $font-family $font_size_text $font_weight_light padding:54px 38px 63px;";

			$table_footer_style_inst = "background-color:$bgcolor_inst; $font_color_white $font_family font-size:11px; font-weight:normal";

		/*--}}

		<table border="{{ $table_wrap_border  }}" cellspacing="{{ $table_wrap_cellspacing }}" cellpadding="{{ $table_wrap_cellpadding }}" height="{{ $table_wrap_height }}" width="{{ $table_wrap_width }}" id="backgroundTable">
	        <tr>
	        	<td align="{{ $table_inner_align }}" valign="top">

	                {{-- header --}}
	                <table border="{{ $table_wrap_border  }}" cellpadding="10" cellspacing="0" width="{{ $table_inner_width }}"; id="templatePreheader">
	                	{{-- header logo --}}
	                    <tr>
	                        <td align="{{ $table_inner_align }}" valign="top" class="header-logo" style="{{ $header_border_top }}{{ $borders }}">
	                            <table border="{{ $table_wrap_border  }}" cellspacing="{{ $table_wrap_cellspacing }}" cellpadding="{{ $table_wrap_cellpadding }}" width="{{ $table_inner_width_content }}";>
	                            	<tr>
	                            		<td valign="top">
	                                    	<div>
	                                    		<div style="{{ $text_center }} padding: 10px 0;">
	                                    			<span>
	                                    				<img align="{{ $table_inner_align }}" height="60" id="logo-reb-header" src="http://static.tuproyecto.com/images/landing/redbavaria/logo-reb-header.png" style="max-width: 600px; width: 75px; height: 60px;" width="75"> 
	                                    			</span>
	                                    		</div>
											</div>
	                                	</td>
	                                </tr>
	                            </table>
	                        </td>
	                    </tr>
	                    {{-- header name institution --}}
	                    <tr>
	                    	<td align="{{ $table_inner_align }}" valign="top" style="{{ $bg_gray_1 }} {{ $borders }}">
	                            <!-- // Begin Intro \\ -->
	                        	<table border="{{ $table_wrap_border  }}" cellpadding="10" cellspacing="0" width="{{ $table_inner_width_content }}"; id="templateContent">
	                            	<tr>
	                                    <td valign="top">
	                                        <table border="{{ $table_wrap_border  }}" cellspacing="{{ $table_wrap_cellspacing }}" cellpadding="{{ $table_wrap_cellpadding }}" width="100%">
	                                            <tr>
	                                                <td valign="top">
	                                                    <div>
	                                                    	<div style="{{ $text_center }}">
	                                                    		<span style="{{ $font_family }}; color:{{ $bgcolor_inst }}; ">RED EMPRENDEDORES BAVARIA</span>
	                                                    	</div>
	                                                    </div>
													</td>
	                                        	</tr>
	                                    	</table>
	                                	</td>
	                            	</tr>
	                        	</table>
	                    	</td>
	                	</tr>
	                </table>
	                {{-- header end --}}

	                {{-- content --}}
	            	<table border="{{ $table_wrap_border  }}" cellspacing="{{ $table_wrap_cellspacing }}" cellpadding="{{ $table_wrap_cellpadding }}" width="{{ $table_inner_width }}";>
	            		{{-- div lines 1 --}}
	                	<tr>
	                    	<td align="{{ $table_inner_align }}" valign="top" style="{{ $bg_gray_1 }} {{ $borders }}">
	                            
	                        	<table border="{{ $table_wrap_border  }}" cellpadding="10" cellspacing="0" width="{{ $table_inner_width_content }}"; id="templateContent">
	                            	<tr>
	                                    <td valign="top">
	                        
	                                    
	                                        <table border="{{ $table_wrap_border  }}" cellspacing="{{ $table_wrap_cellspacing }}" cellpadding="{{ $table_wrap_cellpadding }}" width="100%">
	                                            <tr>
	                                                <td valign="top">
	                                                    <div mc:edit="std_content_intro_newsletter_divline">
	                                                    	<div style="text-align: center;">
	                                                    		<img align="none" height="14" src="http://static.tuproyecto.com/images/img/mailing/div-lines.png" style="width: 520px; height: 14px; margin: 0px;" width="{{ $table_inner_width_content }}";>
	                                                    	</div>
														</div>
													</td>
	                                        	</tr>
	                                    	</table>
	                                    	
	                                	</td>
	                            	</tr>
	                        	</table>
	                        	
	                    	</td>
	                	</tr>
	                	{{-- content text 1 --}}
	            		<tr>
	                    	<td align="{{ $table_inner_align }}" valign="top" style="{{ $bg_gray_1 }} {{ $borders }}">
	                        	<table border="{{ $table_wrap_border  }}" cellpadding="10" cellspacing="0" width="{{ $table_inner_width_content }}"; id="templateContent">
	                            	<tr>
	                                    <td valign="top">
	                        
	                                    
	                                        <table border="{{ $table_wrap_border  }}" cellpadding="15" cellspacing="0" width="100%">
	                                            <tr>
	                                                <td valign="top">
	                                                    <div mc:edit="std_content_intro_newsletter">
	                                                    	<div style="{{ $text_center }}">
	                                                    		<span style="{{ $font_family }} {{ $font_size_text }} {{ $text_color_2 }}">Hola </span>
	                                                    		<span style="{{ $font_family }} {{ $font_size_text }} {{ $text_color_1 }}">Patricia</span><br><br>
	                                                    		<span style="{{ $font_family }} {{ $font_size_text }} {{ $text_color_2 }}">tienes una solicitud de contacto:</span>
	                                                    	</div>
	                                                    </div>
													</td>
	                                        	</tr>
	                                    	</table>
	                                    	

	                                	</td>
	                            	</tr>
	                        	</table>

	                    	</td>
	                	</tr>
	                	{{-- content block notificación --}}
	                	<tr>
	                    	<td align="{{ $table_inner_align }}" valign="top" style="{{ $bg_gray_1 }} {{ $borders }}">
	                        	<table border="{{ $table_wrap_border  }}" cellspacing="{{ $table_wrap_cellspacing }}" cellpadding="{{ $table_wrap_cellpadding }}" width="440">
	                                <tr>
	                                	<td style="{{ $bg_white }} {{ $padding_20 }} {{ $box_shadow }}">
	                                		<table>
	                                			<tr>
				                                    <td width="87">
				                                    	<div style="{{ $text_center }}">
				                                    		<div style="text-align: right;">
				                                    			<img align="none" border="{{ $table_wrap_border  }}" height="72" src="http://static.tuproyecto.com/images/img/mailing/personajedenotificacion.png" style="padding: 0px 15px 0px 0px; width: 72px; height: 72px; margin: 0px;" width="72">
				                                    		</div>
				                                    	</div>
				                                    </td>
				                                    <td valign="middle" width="300">
				                                    	<div>
				                                    		<div>
				                                    			<span style="{{ $font_color_inst_alt }} {{ $font_family }} {{ $font_size_text_2 }}">Paola Andrea Garz&oacute;n Rodr&iacute;guez</span><br>
																<span style="{{ $font_family }} {{ $font_size_text }} {{ $text_color_1 }}">Bogot&aacute;, Colombia </span>
																<span style="{{ $font_family }} {{ $font_size_text }} {{ $text_color_2 }}">| @analisistem</span><br>
																<span style="{{ $font_family }} {{ $font_size_text }} {{ $text_color_2 }}">Ingeniería de Sistemas</span>
															</div>
														</div>
				                                    </td>
				                                </tr>
			                                </table>
			                            </td>
	                                </tr>
	                            </table>
	                        </td>
	                    </tr>

	                    {{-- Call to action block --}}

	                    <tr>
	                    	<td align="{{ $table_inner_align }}" valign="top" style="{{ $bg_gray_1 }} {{ $borders }}">
	                            <table align="{{ $table_inner_align }}" border="{{ $table_wrap_border  }}" cellpadding="0" cellspacing="0" width="{{ $table_inner_width_content }}"; class="templateContainer">
									<tr>
	                        			<td valign="top" width="0" style="{{ $padding_20 }}">
	                        				<table border="{{ $table_wrap_border  }}" cellspacing="{{ $table_wrap_cellspacing }}" cellpadding="{{ $table_wrap_cellpadding }}" width="{{ $table_wrap_width }}" style="min-width:100%;">
										        <tr>
										            <td style="{{ $padding_20 }}" valign="top" align="{{ $table_inner_align }}">
										            	<table border="{{ $table_wrap_border  }}" cellspacing="{{ $table_wrap_cellspacing }}" cellpadding="{{ $table_wrap_cellpadding }}" style="{{ $bgcolor_inst_alt }} {{ $border_radius }} {{ $box_shadow_cta_inst }}">
															<tr>
																<td align="{{ $table_inner_align }}" style="{{ $font_family }} {{ $font_size_text }} {{ $padding_20 }}" valign="middle">
																	<span style="{{ $font_family }}">
																		<a href="http://redemprendedoresbavaria.net/blog/general/los-terminators-vienen-a-dejarnos-sin-trabajo" style="{{ $font_weight_light }} {{ $font_color_white }} text-decoration:none;" target="_blank">Responder solicitud</a>
																	</span>
																</td>
															</tr>
														</table>
													</td>
										        </tr>
											</table>
										</td>
									</tr>
								</table>
							</td>
						</tr>

						{{-- end block --}}
						<tr>
	                    	<td align="{{ $table_inner_align }}" valign="top" style="{{ $bg_gray_1 }} {{ $borders }} {{ $border_bottom }}">
								<table>
									<tr>
				                    	<td align="{{ $table_inner_align }}" valign="top" style="{{ $bg_gray_1 }}">
				                        	<table border="{{ $table_wrap_border  }}" cellpadding="10" cellspacing="0" width="{{ $table_inner_width_content }}"; id="templateContent">
				                            	<tr>
				                                    <td valign="top">
	                        
	                                    
				                                        <table border="{{ $table_wrap_border  }}" cellpadding="15" cellspacing="0" width="100%">
				                                            <tr>
				                                                <td valign="top">
				                                                    <div mc:edit="std_content_intro_newsletter">
				                                                    	<div style="{{ $text_center }}">
				                                                    		<span style="{{ $font_family }} {{ $font_size_text }} {{ $text_color_2 }}">Gracias,</span>
				                                                    		<span style="{{ $font_family }} {{ $font_size_text }} {{ $text_color_1 }}">Red Emprendedores Bavaria</span>
				                                                    	</div>
				                                                    </div>
																</td>
				                                        	</tr>
				                                    	</table>

				                                	</td>
				                            	</tr>
				                        	</table>

				                    	</td>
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
