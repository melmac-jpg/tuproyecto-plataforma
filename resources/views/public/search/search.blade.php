@extends('layout.core.layout')

@section('title_site'){{ Lang::get('search.title') }}@stop
@section('meta_title'){{ Lang::get('search.title') }}@stop
@section('meta_description'){{ Lang::get('search.description') }}@stop
@section('meta_url'){{ Request::url() }}@stop

@section('content')
	<section id="search-wrapper">
		<section id="search-content" class="search-content clearfix">
			{{-- Search dinamic content --}}
			@yield('search.content')
			<div class="row">
				<div class="small-3 columns">
					<div class="menu-filter-panel">
						<h6 class="title-panel clean-bottom black-text text-md">
                            <i class="mdi mdi-tune mdi-24 gray-light vcenter gutter-right"></i>
                            Filtros
                        </h6>
						<div id="side-menu-filter" class="">
							{{-- Render side menu filter --}}
						</div>
					</div>
				</div>
				<div class="small-9 columns">
				@if(is_array($answer) && isset($answer['total_count']))
					<div class="search-results h-hollow-bottom margin-item-bottom">
							<p><b>{{$answer['total_count']}} </b>Resultados</p>
					</div>
					@if($answer['total_count'] > 0)
						@if(is_array($answer) && isset($answer['program']) && count($answer['program'])> 0)
                        <div class="section-title margin-item-bottom">
                            <span>Programas ({{count($answer['program'])}}) </span>{{-- <a haref="convocatoria" class="text-md">Ver más</a>--}}
                        </div>
						<div class="content-data-list content-result-searches">
							<ul class="mobile-block-grid-1 small-block-grid-2 tablet-block-grid-2 medium-block-grid-3 xxlarge-block-grid-3 browse-list-mask browse-list-search responsive-browse">
								@foreach ($answer['program'] as $hit)
									@if($hit['type'] == 'program')
										<li>
	 										<a href="{{ TuProyecto::getRouteSearch($hit) }}">
												<div class="list-item-wrap radius">
													<div class="top-item-list no-border">
														<div class="item-thumb">
															<img src="{{ $hit['image'] }}" onerror="if (this.src != '{{ config('tuproyecto.no_image') }}') this.src = '{{ config('tuproyecto.no_image') }}';">
														</div>
													</div>
													<div class="text-left content-item-list">
														<h5 class="list-item-title is-hovered ellipsis bold-text black-text">{!! isset($hit['_highlightResult']['title']) ? $hit['_highlightResult']['title']['value'] : $hit['title'] !!}</h5>
														<p class="text-sm black-text ellipsis">{!! isset($hit['_highlightResult']['entity_name']) ? $hit['_highlightResult']['entity_name']['value'] : $hit['entity_name'] !!}</p>
														@php
															$categories = isset($hit['_highlightResult']['_categories']) ? $hit['_highlightResult']['_categories']['value'] : $hit['_categories'];
														@endphp
														<p class="text-sm light-text"><span class="dark-text">Categoría(s): </span>
															@foreach(explode( ',', $categories ) as $i => $category)
																@if($category)
																	@if($i + 1 < count(explode( ',', $categories )) )
																		<span>{{$category }}, </span>
																	@else
																		<span>{{$category }} </span>
																	@endif
																@endif
															@endforeach
														</p>
														<p class="text-sm light-text"> <span class="dark-text">Fase(s): </span>
															@php
																$stages = isset($hit['_highlightResult']['_stages']) ? $hit['_highlightResult']['_stages']['value'] : $hit['_stages'];
															@endphp
															@foreach(explode( ',', $stages ) as $i => $stage)
																@if($stage)
																	@if($i + 1 < count(explode( ',', $stages )) )
																		<span>{{$stage }}, </span>
																	@else
																		<span>{{$stage }} </span>
																	@endif
																@endif
															@endforeach
														</p>
														<p class="text-sm light-text">
															@php
																$lang = 'es';
																$date = isset($hit['_highlightResult']['deadline']) ? $hit['_highlightResult']['deadline']['value'] : $hit['deadline'];

																$message = TuProyecto::remainingDaysToEnd($date);
																$formattedDate =  TuProyecto::dateFormat($date, 'daymonthnameyear');
															@endphp

															@if($date)
																@if($message)
																	<span class="success-text">Abierta:</span> {!! $formattedDate !!}
																	<span>( {{ $message   }})</span>
																@else
																	<span class='alert-text'>{!!  transtp('programs.closed') !!}</span>
																@endif
															@endif
														</p>

														<div class="bottom-item-list">
															<ul class="inline-list-grid align-center">
																<li class="text-right item-search-icon">
																	<i class="mdi {{ config('tuproyecto.icon.'.$hit['type']) }} mdi-21 vcenter"></i>
																</li>
															</ul>
														</div>
													</div>
												</div>
											</a>
										</li>
									@else
										<li>
											<a href="{{ TuProyecto::getRouteSearch($hit) }}">
												<div class="item-wrap-list radius">
													<div class="top-item-list no-border">
														<div class="item-thumb">
															<img src="{{ $hit['image'] }}" onerror="if (this.src != '{{ config('tuproyecto.no_image') }}') this.src = '{{ config('tuproyecto.no_image') }}';">
														</div>
													</div>
													<div class="content-item-list text-left">
														<h5 class="title-item-list is-hovered ellipsis">{!! isset($hit['_highlightResult']['title']) ? $hit['_highlightResult']['title']['value'] : $hit['title'] !!}</h5>
														{{-- <p class="description-list-item text-sm gray-dark-text clean-bottom ellipsis is-truncated show-for-tablet-up">{!! isset($hit['_highlightResult']['description']) ? $hit['_highlightResult']['description']['value'] : $hit['description'] !!}</p> --}}
														<div class="bottom-item-list">
															<ul class="inline-list-grid align-center">
																<li class="text-right item-search-icon">
																	<i class="mdi {{ config('tuproyecto.icon.'.$hit['type']) }} mdi-21 vcenter"></i>
																</li>
															</ul>
														</div>
													</div>
												</div>
											</a>
										</li>
									@endif
								@endforeach
							</ul>
						</div>
						@endif
						{{--@if(is_array($answer) && isset($answer['product']) && count($answer['product'])> 0)
								<div class="section-title margin-item-bottom">
									<span>Programas ({{count($answer['program'])}}) </span>--}}{{-- <a haref="convocatoria" class="text-md">Ver más</a>--}}{{--
								</div>
								<div class="content-data-list content-result-searches">
									<ul class="mobile-block-grid-1 small-block-grid-2 tablet-block-grid-2 medium-block-grid-3 xxlarge-block-grid-3 browse-list-mask browse-list-search responsive-browse">
										@foreach ($answer['program'] as $hit)
											@if($hit['type'] == 'program')
												<li>
													<a href="{{ TuProyecto::getRouteSearch($hit) }}">
														<div class="list-item-wrap radius">
															<div class="top-item-list no-border">
																<div class="item-thumb">
																	<img src="{{ $hit['image'] }}" onerror="if (this.src != '{{ config('tuproyecto.no_image') }}') this.src = '{{ config('tuproyecto.no_image') }}';">
																</div>
															</div>
															<div class="text-left content-item-list">
																<h5 class="list-item-title is-hovered ellipsis bold-text black-text">{!! isset($hit['_highlightResult']['title']) ? $hit['_highlightResult']['title']['value'] : $hit['title'] !!}</h5>
																<p class="text-sm black-text ellipsis">{!! isset($hit['_highlightResult']['entity_name']) ? $hit['_highlightResult']['entity_name']['value'] : $hit['entity_name'] !!}</p>
																@php
																	$categories = isset($hit['_highlightResult']['_categories']) ? $hit['_highlightResult']['_categories']['value'] : $hit['_categories'];
																@endphp
																<p class="text-sm light-text"><span class="dark-text">Categoría(s): </span>
																	@foreach(explode( ',', $categories ) as $i => $category)
																		@if($category)
																			@if($i + 1 < count(explode( ',', $categories )) )
																				<span>{{$category }}, </span>
																			@else
																				<span>{{$category }} </span>
																			@endif
																		@endif
																	@endforeach
																</p>
																<p class="text-sm light-text"> <span class="dark-text">Fase(s): </span>
																	@php
																		$stages = isset($hit['_highlightResult']['_stages']) ? $hit['_highlightResult']['_stages']['value'] : $hit['_stages'];
																	@endphp
																	@foreach(explode( ',', $stages ) as $i => $stage)
																		@if($stage)
																			@if($i + 1 < count(explode( ',', $stages )) )
																				<span>{{$stage }}, </span>
																			@else
																				<span>{{$stage }} </span>
																			@endif
																		@endif
																	@endforeach
																</p>
																<p class="text-sm light-text">
																	@php
																		$lang = 'es';
                                                                        $date = isset($hit['_highlightResult']['deadline']) ? $hit['_highlightResult']['deadline']['value'] : $hit['deadline'];
                                                                        $message = TuProyecto::remainingDaysToEnd($date);
                                                                        $formattedDate =  TuProyecto::dateFormat($date, 'daymonthnameyear');
																	@endphp

																	@if($message)
																		<span class="success-text">Abierta:</span> {!! $formattedDate !!}
																		<span>( {{ $message   }})</span>
																	@else
																		<span class='alert-text'>{!!  transtp('programs.closed') !!}</span>
																	@endif
																</p>

																<div class="bottom-item-list">
																	<ul class="inline-list-grid align-center">
																		<li class="text-right item-search-icon">
																			<i class="mdi {{ config('tuproyecto.icon.'.$hit['type']) }} mdi-21 vcenter"></i>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
													</a>
												</li>
											@else
												<li>
													<a href="{{ TuProyecto::getRouteSearch($hit) }}">
														<div class="item-wrap-list radius">
															<div class="top-item-list no-border">
																<div class="item-thumb">
																	<img src="{{ $hit['image'] }}" onerror="if (this.src != '{{ config('tuproyecto.no_image') }}') this.src = '{{ config('tuproyecto.no_image') }}';">
																</div>
															</div>
															<div class="content-item-list text-left">
																<h5 class="title-item-list is-hovered ellipsis">{!! isset($hit['_highlightResult']['title']) ? $hit['_highlightResult']['title']['value'] : $hit['title'] !!}</h5>
																--}}{{-- <p class="description-list-item text-sm gray-dark-text clean-bottom ellipsis is-truncated show-for-tablet-up">{!! isset($hit['_highlightResult']['description']) ? $hit['_highlightResult']['description']['value'] : $hit['description'] !!}</p> --}}{{--
																<div class="bottom-item-list">
																	<ul class="inline-list-grid align-center">
																		<li class="text-right item-search-icon">
																			<i class="mdi {{ config('tuproyecto.icon.'.$hit['type']) }} mdi-21 vcenter"></i>
																		</li>
																	</ul>
																</div>
															</div>
														</div>
													</a>
												</li>
											@endif
										@endforeach
									</ul>
								</div>
						@endif--}}
					@else
						@include('public.noresults', ['visible' => true, 'panel' => true])
					@endif
				@endif
				</div>
			</div>
		</section>
	</section>
@stop
