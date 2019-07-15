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

                    @if(is_array($answer) && isset($answer['hits']) && is_array($answer['hits']) && count($answer['hits']) > 0)

                        


                        <div class="search-results h-hollow-bottom">
                            <p><b>2400 </b>Resultados</p>
                        </div>

                        <div class="section-title h-hollow-bottom">
                            <p>Eventos (84) <a>Ver más</a></p>
                        </div>

						<div class="content-data-list content-result-searches">
							<ul class="mobile-block-grid-1 small-block-grid-2 tablet-block-grid-3 large-block-grid-3 browse-list-mask browse-list-search slick-browse-events">
								@foreach ($answer['hits'] as $hit)
									@if($hit['type'] == 'program')

										<li class="item-events item-carousel">
	 										<a href="{{ TuProyecto::getRouteSearch($hit) }}">
												<div class="list-item-wrap radius">
													<div class="top-item-list no-border">
														<div class="item-thumb">
															<img src="{{ $hit['image'] }}" onerror="if (this.src != '{{ config('tuproyecto.no_image') }}') this.src = '{{ config('tuproyecto.no_image') }}';">
														</div>
													</div>
													<div class="text-left content-item-list">
														<h5 class="list-item-title is-hovered ellipsis bold-text black-text">{!! isset($hit['_highlightResult']['title']) ? $hit['_highlightResult']['title']['value'] : $hit['title'] !!}</h5>
														<p class="text-sm black-text ellipsis">{!! isset($hit['_highlightResult']['entity']) ? $hit['_highlightResult']['entity']['value'] : $hit['entity'] !!}</p>
														@php
															$categories = isset($hit['_highlightResult']['_categories']) ? $hit['_highlightResult']['_categories']['value'] : $hit['_categories'];
														@endphp
														<p class="text-sm light-text"><bold class="dark-text">Categoría: </bold>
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
														<p class="text-sm light-text"> <bold class="dark-text">Fase: </bold>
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
															@endphp

															<bold class="dark-text">Cierre:</bold> {!! $date !!}
															<span>( {{ $message   }} de la fecha final)</span>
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
					@else
						@include('public.noresults', ['visible' => true, 'panel' => true])
					@endif
                    
					@if(is_array($answer) && isset($answer['hits']) && is_array($answer['hits']) && count($answer['hits']) > 0)

                        


                        <div class="search-results h-hollow-bottom">
                            <p><b>2400 </b>Resultados</p>
                        </div>

						<div class="content-data-list content-result-searches">
							<ul class="mobile-block-grid-1 small-block-grid-2 tablet-block-grid-2 medium-block-grid-3 xxlarge-block-grid-3 browse-list-mask browse-list-search responsive-browse">
								@foreach ($answer['hits'] as $hit)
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
														<p class="text-sm black-text ellipsis">{!! isset($hit['_highlightResult']['entity']) ? $hit['_highlightResult']['entity']['value'] : $hit['entity'] !!}</p>
														@php
															$categories = isset($hit['_highlightResult']['_categories']) ? $hit['_highlightResult']['_categories']['value'] : $hit['_categories'];
														@endphp
														<p class="text-sm light-text"><bold class="dark-text">Categoría: </bold>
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
														<p class="text-sm light-text"> <bold class="dark-text">Fase: </bold>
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
															@endphp

															<bold class="dark-text">Cierre:</bold> {!! $date !!}
															<span>( {{ $message   }} de la fecha final)</span>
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
					@else
						@include('public.noresults', ['visible' => true, 'panel' => true])
					@endif
				</div>
			</div>
		</section>


	</section>
@stop



{{-- @if(is_array($answer) && isset($answer['hits']) && is_array($answer['hits']))
	<div class="content-data-list content-result-searches">
		<ul class="browse-list-mask small-block-grid-1">
			@foreach ($answer['hits'] as $hit)
				<li>
					<a href="{{ TuProyecto::getRouteSearch($hit) }}">
					    <div class="item-wrap-list">

					    	<div class="row collapse col-equal-height">
					    		<div class="mobile-3 columns">
					    			<div class="top-item-list no-border item-thumb">
					    				<img src="{{ $hit['image'] }}" onerror="if (this.src != '{{ config('tuproyecto.no_image') }}') this.src = '{{ config('tuproyecto.no_image') }}';">
					    			</div>
					    		</div>
					    		<div class="mobile-9 columns">
					    			<div class="content-item-list">
								    	<h6 class="dark-text bold-header is-hovered">{!! isset($hit['_highlightResult']['title']) ? $hit['_highlightResult']['title']['value'] : $hit['title'] !!}</h6>
								    	<p class="text-md light-text clean-bottom">{!! isset($hit['_highlightResult']['description']) ? TuProyecto::cutFormatString($hit['_highlightResult']['description']['value'], 200) : TuProyecto::cutFormatString($hit['description'], 200) !!}</p>
						    			<div class="bottom-item-list">
											<ul class="inline-list-grid align-bottom">
												<li>
													<ul class="tags-icon-list without-make">
														@if(isset($hit['_highlightResult']['_tags']) && is_array($hit['_highlightResult']['_tags']))
															@foreach($hit['_highlightResult']['_tags'] as $tag)
																<li><span class="tag-item">{!! $tag['value'] !!}</span></li>
															@endforeach
														@endif
													</ul>
												</li>
												<li class="text-right no-warp">
													<span class="gray-light-text icon-section-search">
														{{ Lang::choice($hit['lang'], 1) }}
														<i class="mdi {{ config('tuproyecto.icon.'.$hit['type']) }} mdi-30 vcenter"></i>
													</span>
												</li>
											</ul>
						    			</div>
					    			</div>
					    		</div>
					    	</div>
					    </div>
	                </a>
                </li>
			@endforeach
		<ul>
	</div>
@endif --}}
