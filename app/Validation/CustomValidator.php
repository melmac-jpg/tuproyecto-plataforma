<?php

namespace App\Validation;

use Illuminate\Validation\Validator;

class CustomValidator extends Validator
{   
    public function validateWords($attribute, $value, $parameters)
    {
        $min = isset($parameters[0]) ? $parameters[0] : false; 
        $max = isset($parameters[1]) ? $parameters[1] : false; 
        
        if($min) {
            if(str_word_count(trim($value)) < $min){
                return false;
            }
        }
        if($max) {
            if(str_word_count(trim($value)) > $max){
                return false;
            }
        }
        return true;
    }
}
