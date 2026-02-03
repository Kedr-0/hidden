#!/bin/bash

if [ $# -eq 0 ]; then

     php hidden.php
#    echo "==============================================";
#    echo "                 H I D D E N                  ";
#    echo "==============================================";
#    echo "Oculta tu información mediante un proceso";
#    echo "riguroso de encriptado.";

#    echo "USO:";
#    echo "  php hidden.php <proceso> <password> <informacion>";

#    echo "ARGUMENTOS OBLIGATORIOS:";

#    echo "  proceso";
#    echo "     en  → Encriptar información";
#    echo "     de  → Desencriptar información";

#    echo "  password";
#    echo "     Contraseña alfanumérica (solo letras y números).";
#    echo "     La misma contraseña se usa para encriptar";
#    echo "     y desencriptar.";

#    echo "  informacion";
#    echo "     Texto plano si el proceso es 'en'.";
#    echo "     Texto encriptado si el proceso es 'de'.";

#    echo "==============================================";
#    echo "Ejemplo:";
#    echo "  php hidden.php en MiPassword123 \"Mensaje secreto\"";
#    echo "==============================================";

else

    php ./hidden.php $1 $2 $3

fi

