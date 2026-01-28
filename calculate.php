<?php

$c = $f = $k = $r = null;

function cek_data($key) {
    if (!isset($_GET[$key]) || $_GET[$key] === '') {
        return null; 
    }

    if (!is_numeric($_GET[$key])) {
        return null; 
    }

    return (float) $_GET[$key];
}

function cel_conv($cel){
    global $c,$f,$k,$r;
    $c = $cel;
    $f = ($cel * 9/5) + 32;
    $k = $cel + 273.15;
    $r = $cel * 4/5;
}

function fare_conv($fare){
    global $c,$f,$k,$r;
    $f = $fare;
    $c = ($fare - 32) * 5/9;
    $k = ($fare + 459.67) * 5/9;
    $r = ($fare - 32) * 4/9;
}

function kelv_conv($kelv){
    global $c,$f,$k,$r;
    $k = $kelv;
    $c = $kelv - 273.15;
    $f = ($kelv * 9/5) - 459.67;
    $r = ($kelv - 273.15) * 4/5;
}

function rea_conv($rea){
    global $c,$f,$k,$r;
    $r = $rea;
    $c = $rea * 5/4;
    $f = ($rea * 9/4) + 32;
    $k = ($rea * 5/4) + 273.15;
}

$dor = $_GET['dor'] ?? null;

if ($dor === "celci" && ($val = cek_data("celcius")) !== null) {
    cel_conv($val);
}

if ($dor === "fare" && ($val = cek_data("farenheit")) !== null) {
    fare_conv($val);
}

if ($dor === "kelv" && ($val = cek_data("kelvin")) !== null) {
    kelv_conv($val);
}

if ($dor === "rea" && ($val = cek_data("reamur")) !== null) {
    rea_conv($val);
}
?>
