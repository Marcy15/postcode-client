<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Contracts\Debug\ShouldntReport;
use Illuminate\Http\Request;

class PostApiException extends Exception implements ShouldntReport
{
    public function __construct(public int $status, public array $errors = [])
    {
        parent::__construct('Posta API HTTP '.$status);
    }

    public function render(Request $request)
    {
        if ($this->status === 401) {
            if ($request->routeIs('login.submit')) {
                return back()->withErrors(['email' => 'Hibás e-mail-cím vagy jelszó.'])
                    ->withInput($request->only('email'));
            }

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('error', 'Lejárt a munkamenet. Jelentkezz be újra.');
        }

        if ($this->status === 422 && ! $request->isMethodSafe()) {
            $messages = [
                'name' => 'Hibás név.',
                'badge_url' => 'Hibás címerlink.',
                'zip_code' => 'Az irányítószám 4 számjegyből álljon.',
                'county_id' => 'A kiválasztott vármegye nem létezik.',
                'population' => 'A lakosság egész szám legyen.',
                'email' => 'Hibás e-mail-cím.',
                'password' => 'Add meg a jelszót.',
            ];
            $fields = array_intersect_key($messages, $this->errors);

            return back()->withErrors($fields ?: ['api' => 'Hibás adatok.'])
                ->withInput($request->except('password'));
        }

        [$status, $message] = match ($this->status) {
            403 => [403, 'Nincs jogosultságod.'],
            404 => [404, 'Az adat nem található.'],
            429 => [429, 'Túl sok kérés. Próbáld újra később.'],
            503 => [503, 'Az API nem érhető el.'],
            default => [502, 'API-hiba.'],
        };

        return response()->view('error', [
            'status' => $status,
            'message' => $message,
            'checkResult' => ! $request->isMethodSafe() && $status >= 500,
        ], $status);
    }
}
