<?php

function validateRequired($value)
{
    return empty($value) ? "you must be required " : null;
}

function validateLen($value)
{
    return strlen($value) < 3 ? "you must be length char more than 3" : null;
}

function validateCreate($taskValue)
{

    if ($error = validateRequired($taskValue)) {
        return $error;
    }

    if ($error = validateLen($taskValue)) {
        return $error;
    }

}