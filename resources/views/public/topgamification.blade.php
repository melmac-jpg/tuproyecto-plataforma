{{--*/ // $topGamification = PuntoUsuario::getTopGamification(); /*--}}
{{-- <div class="gamification no-border-aside">
	<div class="title-section">
		<h6 class="inner-title-section  text-center">Ranking General</h6>
	</div>
	<table class="user-ranking-list" width="242">
		<tbody>
			@foreach ($topGamification as $user)
				<tr @if(Auth::check() && Auth::user()->codigo_usuario == $user->codigo_usuario) class="auth-user-reg" @endif>
					<th width="40" id="item-collaborator" class="text-center">
						{{{ $user->posicion_gamification }}}.
					</th>
					<td width="40" headers="item-collaborator" class="text-center">
						<a href="{{ URL::route('usuario.nickname', $user->nickname_usuario) }}"
						 class="avatar-user">
							{{ HTML::image($user->imagen_usuario, $user->nickname_usuario, array('title' => $user->getName())) }}
						</a>
					</td>
					<td width="113" headers="item-collaborator">
						<span class="nameuser-tbl">{{{ $user->nickname() }}}</span>
						<span class="light-text-tbl">{{{ $user->sigla_institucion }}}</span>
					</td>
					<td width="49" headers="item-collaborator" class="text-right">
						{{{ $user->contador_gamification }}}<sup>pts</sup>
					</td>
				</tr>
			@endforeach
		</tbody>
	</table>
</div> --}}
