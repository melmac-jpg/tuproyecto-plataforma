@extends('layout.core.layout')

@section('content')
    <div id="verify_vote">
        <h1> Prueba de verificación de mensaje de texto </h1>
        <div class="row">
            {!! Form::open(array('url' => null, 'method' => 'POST', 'id' => 'form-verify-vote'))  !!}
                <div class="small-12columns"> 
                    <div class="form-group">
                        <label for="code_verification"> Codigo </label>
                        <input id="code_verification" name="code_verification" type="text" class="form-control" placeholder="Codigo de verificación" maxlength="6" required>
                    </div>
                </div>
                <button type="submit" class="button xtiny radius sky-blue"> Verificar </button>
            {!! Form::close() !!}
        </div>
    </div>
@endsection