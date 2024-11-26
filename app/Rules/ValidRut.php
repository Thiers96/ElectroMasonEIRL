<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidRut implements Rule
{
    // Define la propiedad en la clase
    protected $isEmpresa;

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        $rut = preg_replace('/[^k0-9]/i', '', $value);
        $dv = strtoupper(substr($rut, -1));
        $numero = substr($rut, 0, -1);

        if (!is_numeric($numero)) {
            return false;
        }

        $suma = 0;
        $factor = 2;

        for ($i = strlen($numero) - 1; $i >= 0; $i--) {
            $suma += $factor * $numero[$i];
            $factor = $factor == 7 ? 2 : $factor + 1;
        }

        $dvEsperado = 11 - ($suma % 11);
        $dvEsperado = $dvEsperado == 11 ? '0' : ($dvEsperado == 10 ? 'K' : $dvEsperado);

        if ($dv != $dvEsperado) {
            return false;
        }

        // Diferenciar entre persona y empresa
        if ((int) $numero >= 50000000) {
            $this->isEmpresa = true; // Ahora la propiedad está definida
        } else {
            $this->isEmpresa = false;
        }

        return true;
    }

    /**
     * Get whether the RUT is an empresa or persona.
     *
     * @return bool
     */
    public function isEmpresa()
    {
        return $this->isEmpresa;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'El RUT ingresado no es válido.';
    }
}
