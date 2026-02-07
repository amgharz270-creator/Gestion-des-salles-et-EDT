<?php

namespace App\Services;

use Twilio\Rest\Client;
use Illuminate\Support\Facades\Mail;

class RecoveryService
{
    public static function sendCode(string $type, string $destination, string $code)
    {
        if ($type === 'email') {
            Mail::raw("Votre code de récupération ESTSB : $code", function ($m) use ($destination) {
                $m->to($destination)->subject('Récupération de compte ESTSB');
            });
            return 'Email envoyé';
        }

        if ($type === 'phone') {
            $twilio = new Client(env('TWILIO_SID'), env('TWILIO_TOKEN'));
            $twilio->messages->create($destination, [
                'from' => env('TWILIO_FROM'),
                'body' => "Votre code ESTSB : $code"
            ]);
            return 'SMS envoyé';
        }

        return 'Type invalide';
    }
}