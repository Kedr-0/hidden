<?php

function encrypter($password, $data){

    $data= strtolower($data);
    $abc= "abcdefghijklmnopqrstuvwxyz:|-./, ";
    
    $password= strtolower($password);
    $password= shell_exec("echo $password | sha512sum | tr -cd '[:digit:]' | tr -d '0'");

    $i= 0;
    $valores= array();
    $no_formateado= str_split($password, 2);
    $formateados= no_dup($no_formateado);
    
    foreach ($formateados as $key => $value) {
        
        $i= $i + 1;

        if ($i <= strlen($abc)) {
            $valores[$abc[$key]] = $value;
        }
    }

    foreach ($valores as $key => $value) {

        printf(ROJO_ . "$key" ._RESET . ":" . VERDE_. "$value " . _RESET);
    }

    if (in_array("100", $valores)) {
        print("\n\nvalor ilegal encontrado, usa otra contraseña.");
        exit(1);
    }

    print("\n\n");

    for ($x=0; $x < strlen($data) ; $x++) { 
        
        echo CIAN_ . $valores[$data[$x]] . _RESET;
    }

}

?>