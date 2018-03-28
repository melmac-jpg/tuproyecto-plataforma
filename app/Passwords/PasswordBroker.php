<?php

namespace App\Passwords;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Auth\PasswordBroker as PasswordBrokerContract;

use SendEmail, TuProyecto;

class PasswordBroker extends \Illuminate\Auth\Passwords\PasswordBroker
{
    /**
     * Send a password reset link to a user.
     *
     * @param  array  $credentials
     * @param  \Closure|null  $callback
     * @return string
     */
    public function sendResetLink(array $credentials, Closure $callback = null)
    {
        // First we will check to see if we found a user at the given credentials and
        // if we did not we will redirect back to this current URI with a piece of
        // "flash" data in the session to indicate to the developers the errors.
        $user = $this->getUser($credentials);

        if (is_null($user)) {
            return PasswordBrokerContract::INVALID_USER;
        }

        // Once we have the reset token, we are ready to send the message out to this
        // user with a link to reset their password. We will then redirect back to
        // the current URI having nothing set in the session to indicate errors.

        $token = $this->tokens->create($user);

		// Mail reminder;
		$data['_template'] = $this->emailView;

		// Send Mail 
		$data['_subject'] = trans('passwords.mail.subject'); 
		$data['_to'] = strtolower(trim($user->correo_electronico));
		$data['_to_name'] = $user->nombre_usuario;

        $data['token'] = $token;
		$data['email'] = TuProyecto::encryptSrcParams([strtolower(trim($user->correo_electronico))]);
		SendEmail::notification($data);

		return PasswordBrokerContract::RESET_LINK_SENT;
    }
}
