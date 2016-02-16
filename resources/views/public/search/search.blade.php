@extends('layout.core.layout')

@section('title_site'){{ Lang::get('search.title') }}@stop
@section('meta_title'){{ Lang::get('search.title') }}@stop
@section('meta_description'){{ Lang::get('search.description') }}@stop
@section('meta_url'){{ Request::url() }}@stop

@section('content')
	<section id="search-wrapper">

		<div class="fx-main-content">

			<div class="fx-col-left">
				<div id="side-menu-filter" class="wrapper-side-nav sticky-side-nav">
					{{-- Render side menu filter --}}
				</div>
			</div>
			<div class="fx-col-content">
				<div class="row">
					<div class="small-10 columns">
						<div class="navegation-bc"></div>
					</div>
					<div class="small-2 columns">
						@include('public/social')
					</div>
				</div>

				<section id="search-content" class="search-content clearfix">
					{{-- Search dinamic content --}}
					@yield('search.content')

					<div class="row">
						<div class="small-12 columns">
							{!! Form::open(['route' => 'search.index', 'method' => 'get']) !!}
								<div class="row collapse">
									<div class="mobile-10 columns">
										<input type="text" id="search" name="search" value="{{ request('search', '') }}" placeholder="Buscar articulos, cursos o foros..."/>
									</div>
									<div class="mobile-2 columns">
										{!! Form::submit('Buscar', array('class' => 'postfix button sky-blue small radius postfix')) !!}
									</div>
									<input type="hidden" name="type" value="{{ request('type', '') }}">
								</div>
							{!! Form::close() !!}
						</div>
					</div>

					<div class="row">
						<div class="small-12 columns">
							@if(is_array($answer) && isset($answer['hits']) && is_array($answer['hits']))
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
																					{{ TuProyecto::getIconSections()[$hit['_highlightResult']['type']['value']] ['title'] }}
																					<i class="mdi {{ TuProyecto::getIconSections()[$hit['_highlightResult']['type']['value']] ['icon'] }} mdi-30 vcenter"></i>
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
							@endif
						</div>
					</div>
				</section>
			</div>

		</div>

	</section>
@stop
