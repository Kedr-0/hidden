<?php

function decrypter($password, $data){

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
            //$valores[$abc[$key]] = $value;
            $valores[$value] = $abc[$key];
        }

    }

    print("\n");

    $data_format=str_split($data, 2);
    for ($x=0; $x < strlen($data)/2 ; $x++) { 
        
        echo CIAN_ . $valores[$data_format[$x]] . _RESET;
    }

}

?>