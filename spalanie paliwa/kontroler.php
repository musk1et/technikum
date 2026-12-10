<?php
require "sprawdz.php"; 

const APP_NAME = "Spalanie Paliwa";

// Pracownik może liczyć tylko trasy do tego limitu, dłuższe – tylko menedżer
const LIMIT_KM_PRACOWNIK = 1000;


function pobierz_parametry(): array
{
    return [
        "litry"     => str_replace(",", ".", trim($_POST["litry"] ?? "")),
        "kilometry" => str_replace(",", ".", trim($_POST["kilometry"] ?? "")),
        "rola"      => $_SESSION["rola"],
    ];
}

function waliduj(array $dane): string
{
    if (!is_numeric($dane["litry"]) || !is_numeric($dane["kilometry"])) {
        return "Wprowadź poprawne liczby.";
    }
    if ($dane["litry"] <= 0 || $dane["kilometry"] <= 0) {
        return "Litry i kilometry muszą być większe od zera.";
    }
    if ($dane["rola"] !== "menedzer" && $dane["kilometry"] > LIMIT_KM_PRACOWNIK) {
        return "Trasy powyżej " . LIMIT_KM_PRACOWNIK . " km może obliczać tylko menedżer.";
    }
    return "";
}


function oblicz_spalanie(array $dane): float
{
    return ((float)$dane["litry"] / (float)$dane["kilometry"]) * 100;
}

$spalanie = null;
$blad = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $dane = pobierz_parametry();
    $blad = waliduj($dane);
    if ($blad === "") {
        $spalanie = oblicz_spalanie($dane);
    }
}
$page_title = "Kalkulator spalania";
require "widok.php";
