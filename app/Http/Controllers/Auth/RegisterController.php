<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;

use App\Institucion, App\RegistroSesion;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Show the application registration form.
     *
     * @return \Illuminate\Http\Response
     */
    public function showRegistrationForm()
    {
        $institution = Institucion::findOrFail(RegistroSesion::getInstitution());
        return view('auth.register', compact('institution'));
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => 'required|max:255',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return User
     */
    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
        ]);
    }

    /**
     * Used to start session with Linkedin and Facebook.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function LoginSocial(Request $request)
    {
        dd('Login social');
        // if (Request::ajax()) {
        //     try{
        //         return Response::json( $this->socialAuth(Input::all()) );
        //     }catch(\Exception $e){
        //         Log::error($e->getMessage());
        //         return Response::json(array('success' => false, 'errors' => trans('app.exception')));
        //     }
        // }
        // abort(404);
    }

    /**
     * Validation email registration
     *
     * @return \Illuminate\Http\Response
     */
    public function validateEmail()
    {
        dd('validateEmail');
        // if (Request::ajax()) {
        //     try {
        //         if(Input::has('correo_electronico'))
        //         {
        //             $user = Usuario::getUserMail(Input::get('correo_electronico'));
        //             if($user instanceof Usuario) {
        //                 $userInstitution = UsuarioInstitucion::where('codigo_usuario', '=', $user->codigo_usuario)->where('codigo_institucion', '=', RegistroSesion::getInstitution())->first();
        //                 if($userInstitution instanceof UsuarioInstitucion){
        //                     return Response::json(['success' => true, 'isvalid' => true, 'isjoin' => true, 'labelbtn' => trans('app.login')]);
        //                 }
        //                 return Response::json(['success' => true, 'isvalid' => true, 'isjoin' => false, 'message' => trans('user.join.login'), 'labelbtn' => trans('app.login.join')]);
        //             }
        //             return Response::json(['success' => true, 'isvalid' => false, 'labelbtn' => trans('app.login')]);
        //         }
        //         return Response::json(['success' => true, 'isvalid' => false, 'labelbtn' => trans('app.login')]);
        //     }catch(\Exception $e){
        //         Log::error($e->getMessage());
        //         return Response::json(['success' => false, 'errors' => trans('app.exception'), 'labelbtn' => trans('app.login')]);
        //     }
        // }
        // abort(404);
    }
}
