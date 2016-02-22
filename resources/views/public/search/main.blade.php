@extends('public.search.search')

@section('search.content')
	{{-- ------------------ Search Templates JS -------------------- --}}
	<script type="text/template" id="search-sidemenu-filter-tpl">
		<a href="#" class="hide-fx-left-btn on">
			<span class="title-side-nav text-sm">Filtra tu búsqueda</span>
			<i class="side-nav-arrow"></i>
		</a>
		{!! Form::open(['route' => 'search.index', 'method' => 'GET', 'id' => 'form-filters-search'])  !!}
			<ul class="side-nav-slide">
				<li class="divider"></li> 
				<li>
					<input type="radio" name="type" id="type-all" value="" class="check-filter filter-radio" <%- type == '' ? 'checked' : '' %> onChange="this.form.submit()">
					<label for="type-all">{{ Lang::choice('app.all', 0) }}</label>
				</li>
				<li>
					<input type="radio" name="type" id="type-courses" value="course" class="check-filter filter-radio" <%- type == 'course' ? 'checked' : '' %> onChange="this.form.submit()">
					<label for="type-courses">{{ Lang::choice('learn.course', 0) }}</label>
				</li>
				<li>
					<input type="radio" name="type" id="type-articles" value="article" class="check-filter filter-radio" <%- type == 'article' ? 'checked' : '' %> onChange="this.form.submit()">
					<label for="type-articles">{{ Lang::choice('blog.article', 0) }}</label>
				</li>
				<li>
					<input type="radio" name="type" id="type-forums" value="forum" class="check-filter filter-radio" <%- type == 'forum' ? 'checked' : '' %> onChange="this.form.submit()">
					<label for="type-forums">{{ Lang::choice('forum.forum', 0) }}</label>
				</li>
			</ul>
			<input type="hidden" name="search" value="<%- search %>">
		{!! Form::close() !!}
	</script>
@stop
