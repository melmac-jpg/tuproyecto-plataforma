<header id="innpulsa-header" class="fixed header" data-magellan-expedition>
    <div class="contain-top-bar sticky-top-menu">
        <nav class="top-bar" data-topbar role="navigation">
            <ul class="title-area">
                <li class="name">
                    <h1 class="hide-for-medium-up">
                        <a class="innpulsa-inst-logo" href="#">
                            <img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/institutions/innpulsa/landing-octubre-2018/innpulsa-logo-header.svg" alt="">
                        </a>
                    </h1>
                </li>
                <li class="toggle-topbar menu-icon"><a href="#"><span></span></a></li>
            </ul>
            <section class="left top-bar-section">
                <ul class="inline-list-grid no-spacing clearfix">
                    <li class="innpulsa-inst-logo">
                        <a href="#">
                            <img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/institutions/innpulsa/landing-octubre-2018/innpulsa-logo-header.svg" alt="">
                        </a>
                    </li>
                    <li class="innpulsa-menu">
                        <ul class="innpulsa-menu-list inline-list-grid no-spacing clearfix">
                            <li class="item-list" data-magellan-arrival="team-work">
                                <a href="#team-work" name="productos">Productos</a>
                            </li>
                            <li class="item-list" data-magellan-arrival="about-aldea">
                                <a href="#about-aldea">¿Qué es Aldea?</a>
                            </li>
                            <li class="item-list" data-magellan-arrival="aldea-challenges">
                                <a href="#aldea-challenges">Conoce los retos</a>
                            </li>
                            <li class="item-list" data-magellan-arrival="aldea-impact">
                                <a href="#aldea-impact">Impacto</a>
                            </li>
                            <li class="item-list" data-magellan-arrival="succesful-stories">
                                <a href="#succesful-stories">Casos de éxito</a>
                            </li>
                            <li class="item-list login">
                                <a href="{{ URL::route('login') }}" @if( !in_array(Request::segment(1), ['login', 'register']) ) data-reveal-id="modal-login" @endif>Iniciar Sesión</a>
                            </li>
                        </ul>
                    </li>
                    <li class="right">
                        <ul class="right singin-buttons-top-menu show-for-medium-up inline-list-grid valign-center">
                            <li class="no-warp login">
                                <a href="{{ URL::route('login') }}" @if( !in_array(Request::segment(1), ['login', 'register']) ) data-reveal-id="modal-login" @endif>Iniciar Sesión</a>
                            </li>
                            <li class="no-warp help">
                                <a href="{{ App\RegistroSesion::getHelpDesk() }}" target="_blank" title="Ayuda rápida" class="has-icon-notify">
                                    <span class=""><i class="mdi mdi-help-circle"></i></span>
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </section>
        </nav>
    </div>
</header>