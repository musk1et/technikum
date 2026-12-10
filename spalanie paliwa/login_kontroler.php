<?php
session_start();

const APP_NAME = "Spalanie Paliwa";


if (!empty($_SESSION["zalogowany"])) {
    header("Location: kontroler.php");
    exit;
}


function pobierz_parametry_logowania(): array
{
    return [
        "login" => trim($_POST["login"] ?? ""),
        "haslo" => $_POST["haslo"] ?? "",
    ];
}


function waliduj_logowanie(array $dane): string
{
    if ($dane["login"] === "" || $dane["haslo"] === "") {
        return "Podaj login i hasło.";
    }
    return "";
}


function zaloguj(array $dane): string
{
    $uzytkownicy = require "uzytkownicy.php";
    $u = $uzytkownicy[$dane["login"]] ?? null;
    if ($u === null || $u["haslo"] !== $dane["haslo"]) {
        return "Nieprawidłowy login lub hasło.";
    }
    session_regenerate_id(true); // ochrona przed session fixation
    $_SESSION["zalogowany"] = true;
    $_SESSION["login"] = $dane["login"];
    $_SESSION["imie"]  = $u["imie"];
    $_SESSION["rola"]  = $u["rola"];
    return "";
}

$blad = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $dane = pobierz_parametry_logowania();
    $blad = waliduj_logowanie($dane);
    if ($blad === "") {
        $blad = zaloguj($dane);
        if ($blad === "") {
            header("Location: kontroler.php");
            exit;
        }
    }
}
$page_title = "Logowanie";
require "login_widok.php";
