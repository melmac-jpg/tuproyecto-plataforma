<script>
	window.fbAsyncInit = function() {
		FB.init({
			appId      : '{{ App\RegistroSesion::getFacebookApiKey() }}',
			xfbml      : true,
			version    : 'v2.0'
		});
	};

	(function(d, s, id) {
		var js, fjs = d.getElementsByTagName(s)[0];
		if (d.getElementById(id)) {return;}
		js = d.createElement(s); js.id = id;
		js.src = "//connect.facebook.net/es_LA/sdk.js";
		fjs.parentNode.insertBefore(js, fjs);
	}(document, 'script', 'facebook-jssdk'));
</script>
