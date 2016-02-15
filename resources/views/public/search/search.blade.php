@extends('layout.core.layout')

@section('content')
	<section id="search-wrapper">

		<div class="fx-main-content">

			<div class="fx-col-left is-hide">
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
					{{-- Content dinamic content  --}}
					{!! Form::open(['route' => 'search.index', 'method' => 'get']) !!}
					<div class="row">
						<div class="small-12 columns">
							<input type="text" id="search" name="search" value="{{ request('search', '') }}"/>
							{!! Form::submit('Buscar') !!}
						</div>
					</div>
					{!! Form::close() !!}

					<div class="row">
						<div class="small-12 columns">
							@if(is_array($answer) && isset($answer['hits']) && is_array($answer['hits']))
								<div class="content-data-list content-result-searches">
									<ul class="browse-list-mask small-block-grid-1">
										@foreach ($answer['hits'] as $hit)
											<li>
												<a href="#">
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
															    	<p class="text-md light-text clean-bottom">{!! isset($hit['_highlightResult']['description']) ? $hit['_highlightResult']['description']['value'] : $hit['description'] !!}</p>
															    	{{-- <span>{!! isset($hit['_highlightResult']['lastname']) ? $hit['_highlightResult']['lastname']['value'] : $hit['lastname'] !!}</span> --}}
															    	{{-- <span class="lighter-text">{!! isset($hit['_highlightResult']['occupation']) ? $hit['_highlightResult']['occupation']['value'] : $hit['occupation'] !!}</span> --}}

													    			<div class="bottom-item-list">
																		<div class="row collapse valign-middle">
																			<div class="mobile-9 tablet-10 columns">
																				<ul class="tags-icon-list">
																					<li><span class="tag-item">Mercado</span></li>
																					<li><span class="tag-item">Finanzas</span></li>
																					<li><span class="tag-item">Informatica</span></li>
																					<li><span class="tag-item">Informatica</span></li>
																					<li><span class="tag-item">Informatica</span></li>
																					<li><span class="tag-item">Informatica</span></li>
																					<li><span class="tag-item">Informatica</span></li>
																					<li><span class="tag-item">Informatica</span></li>
																					<li><span class="tag-item">Informatica</span></li>
																					<li><span class="tag-item">Informatica</span></li>
																					<li><span class="tag-item">Informatica</span></li>
																					<li><span class="tag-item">Informatica</span></li>
																				</ul>
																			</div>
																			<div class="mobile-3 tablet-2 columns text-right">
																				<span class="gray-light-text">
																					Producto
																					<i class="mdi mdi-barcode mdi-36 vcenter"></i>
																				</span>
																			</div>
																		</div>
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
