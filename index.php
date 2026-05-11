<?php

//$password = readline("Inserisci la tua password: \n");

//minimo 8 caratteri

function checkWords($string){
    if(strlen($string)>=8){
        return true;
    }
    echo "La password deve contenere almeno 8 caratteri \n";
    return false;
}
//$firstrule = checkWords($password);
//var_dump($firstrule);

//Almeno una lettera maiuscola

function checkMaiuscola($string){
    for($i=0; $i<strlen($string); $i++){
        if(ctype_upper($string[$i])){
            return true;
        }   
        
    }
    echo "Manca una lettera maiuscola \n";
    return false;
}

//$secondrule = checkMaiuscola($password);
//var_dump($secondrule);

//Almeno un numero

function checkNumero($string){
    for($i=0; $i<strlen($string); $i++){
        if(is_numeric($string[$i])){
            return true;
        }
    }
    echo "Manca un numero \n";
    return false;
}

//$thirdrule = checkNumero($password);
//var_dump($thirdrule);

//Almeno un carattere speciale

function checkSpecial($string){
    $special_chars = ['!','@','#','?','$'];
    for($i=0; $i<strlen($string); $i++){
        if(in_array($string[$i], $special_chars)){
            return true;
        }
    }
    echo "Almeno un carattere speciale \n";
    return false;
}

//$fourthrule = checkSpecial($password);
//var_dump($fourthrule);

function checkPassword($string){
    $firstrule = checkWords($string);
    $secondrule = checkMaiuscola($string);
    $thirdrule = checkNumero($string);
    $fourthrule = checkSpecial($string);

    if($firstrule && $secondrule && $thirdrule && $fourthrule){
        echo "Password Valida! \n";
    }

    return $firstrule && $secondrule && $thirdrule && $fourthrule;
}

do{
    $password = readline("Scrivi la tua password: \n");
}while(!checkPassword($password));