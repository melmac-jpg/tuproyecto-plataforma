<div id="modal-form-company" class="reveal-modal-form full clearfix modal-form-resource" data-reveal>
    {{-- Menu modal --}}
    <div class="menu-modal-form">
        <div class="row">
            <div class="small-12 columns text-center">
                {{-- <div class="progress-circular">
                    <div class="pie-wrapper progress-90">
                        <span class="label">90%</span>
                        <div class="pie">
                            <div class="left-side half-circle"></div>
                            <div class="right-side half-circle"></div>
                        </div>
                    </div>
                </div> --}}
                <nav class="nav-form-slide text-center md-wrapper">
                    <ul class="menu-carousel-form">
                        <li>
                            <a href="#0" class="icon-menu-form to-pos-carousel">
                                <i class="icon icon-stages"></i>
                                <span class="title-step">Etapa</span>
                            </a>
                        </li>
                        <li>
                            <a href="#1" data-paneltab="basic" class="icon-menu-form to-pos-carousel">
                                <i class="icon icon-bases"></i>
                                <span class="title-step">Básico</span>
                            </a>
                        </li>
                        <li>
                            <a href="#2" class="icon-menu-form to-pos-carousel">
                                <i class="icon icon-model"></i>
                                <span class="title-step">Modelo de Negocio</span>
                            </a>
                        </li>
                        <li>
                            <a href="#3" class="icon-menu-form to-pos-carousel">
                                <i class="icon icon-video"></i>
                                <span class="title-step">Audiovisual</span>
                            </a>
                        </li>
                        <li>
                            <a href="#4" class="icon-menu-form to-pos-carousel">
                                <i class="icon icon-group"></i>
                                <span class="title-step">Equipo</span>
                            </a>
                        </li>
                        <li>
                            <a href="#5" class="icon-menu-form to-pos-carousel">
                                <i class="icon icon-additional-info"></i>
                                <span class="title-step">Adicional</span>
                            </a>
                        </li>
                        <li>
                            <a href="#6" class="icon-menu-form to-pos-carousel">
                                <i class="mdi mdi-shopping icon-products-project"></i>
                                <span class="title-step">Productos</span>
                            </a>
                        </li>
                        <li>
                            <a href="#7" class="icon-menu-form to-pos-carousel">
                                <i class="icon icon-file"></i>
                                <span class="title-step">Adjuntos</span>
                            </a>
                        </li>
                        {{-- <li>
                            <a href="#8" class="icon-menu-form to-pos-carousel">
                                <i class="icon icon-money"></i>
                                <span class="title-step">Financiación</span>
                            </a>
                        </li> --}}
                        <!--<li>
                            <a href="#9" class="icon-menu-form to-pos-carousel">
                                <i class="icon icon-projection"></i>
                                <span class="title-step">Proyecciones</span>
                            </a>
                        </li>-->
                    </ul>
                </nav>
            </div>
        </div>
    </div>
    {{-- Content modal --}}
    <div class="content-modal md-wrapper">
        <div class="row">
            <div class="small-12 columns">
                <div id="carousel-form-company" class="slick-form">
                    <div class="step-one">
                        {{-- To render template one step --}}
                    </div>
                    <div class="step-two">
                        {{-- To render template two step --}}
                    </div>
                    <div class="step-three">
                        {{-- To render template three step --}}
                    </div>
                    <div class="step-four">
                        {{-- To render template four step --}}
                    </div>
                    <div class="step-five">
                        {{-- To render template five step --}}
                    </div>
                    <div class="step-six">
                        {{-- To render template six step --}}
                    </div>
                    <div class="step-seven">
                        {{-- To render template seven step --}}
                    </div>
                    <div class="step-eight">
                        {{-- To render template eight step --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <a class="close content-close close-reveal-modal">&#215;</a>

    {{-- Modal Crop image --}}
    <div id="modal-inside-form" class="modal-img-crop clearfix" role="dialog">
        {{-- Content modal --}}
        <div class="content-modal">
            <div id="image-crop-project" class="crop-project-img">
                <img src="" id="image-project-tocrop" class="image-to-crop" alt="" />
            </div>

            {!! Form::open(array('route' => null, 'id' => "form-project-crop")) !!}
                <input type="hidden" id="crop_type" name="crop_type" />
                <input type="hidden" id="file_name" name="file_name" />
                <input type="hidden" id="file_type" name="file_type" />
                <input type="hidden" class="crop-x" name="x" />
                <input type="hidden" class="crop-y" name="y" />
                <input type="hidden" class="crop-w" name="w" />
                <input type="hidden" class="crop-h" name="h" />

                <div class="row">
                    <div class="small-12 medium-3 medium-offset-9 columns text-right">
                        <button type="submit" class="button expand tiny">Confirmar</button>
                    </div>
                </div>
            {!! Form::close() !!}
        </div>
    </div>

    {{-- Base modal inside form --}}
    <div id="modal-inside-form-base" class="modal-img-crop clearfix" role="dialog">
        {{-- Content modal --}}
        <div class="content-modal">
            {{-- Render template js --}}
        </div>
    </div>

</div>
