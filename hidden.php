<?php

define('ROJO_', "\033[0;31m"); //clave
define('VERDE_', "\033[0;32m"); // valor
define('CIAN_', "\033[0;36m"); // valor
define('_RESET', "\033[0m");

function no_dup($array){

    for ($i = 0; $i < count($array); $i++) {

        while (
            in_array($array[$i], array_diff_key($array, [$i => $array[$i]]))
        ) {
            $array[$i]++;
        }
    }

    return $array;

}

require_once("encrypter.php");

require_once("decrypter.php");

function process($process, $password, $data){

    if (ctype_alnum($password)==true && $process=="en") {
        
        encrypter($password, $data);

    }
    elseif (ctype_alnum($password)==true && $process=="de") {

        decrypter($password, $data);
    }
    
    else{
        exit(1); 
    }

}

$argc = $argc -1;

if (!$argc == 0) {

    process($argv[1], $argv[2], $argv[3]);

}else{

    echo PHP_EOL;
    echo VERDE_ . "==============================================\n" . _RESET;
    echo ROJO_ . "                H I D D E N                \n" . _RESET;
    echo VERDE_ . "==============================================\n" . _RESET;
    echo "Oculta tu información mediante un proceso riguroso de encriptado\n";
    echo PHP_EOL;

    echo "USO:\n";
    echo CIAN_ . "  php hidden.php <proceso> <password> <informacion>\n" . _RESET;
    echo PHP_EOL;

    echo "ARGUMENTOS OBLIGATORIOS:\n";
    echo PHP_EOL;

    echo CIAN_ . "  ▶ proceso\n" . _RESET;
    echo "     en  → Encriptar información\n";
    echo "     de  → Desencriptar información\n";
    echo PHP_EOL;

    echo CIAN_ . "  ▶ password\n" . _RESET;
    echo "     Contraseña alfanumérica (solo letras y números).\n";
    echo "     La misma contraseña se usa para encriptar\n";
    echo "     y desencriptar.\n";
    echo PHP_EOL;

    echo CIAN_ . "  ▶ informacion\n" . _RESET;
    echo "     Texto plano si el proceso es 'en'.\n";
    echo "     Texto encriptado si el proceso es 'de'.\n";
    echo PHP_EOL;

    echo "==============================================\n";
    echo "Ejemplo:\n";
    echo CIAN_ . "  php hidden.php en MiPassword123 \"Mensaje secreto\"\n" . _RESET;
    echo "==============================================\n";
    echo PHP_EOL;


}


?>