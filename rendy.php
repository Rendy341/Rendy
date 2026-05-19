<?php

function celsiusToFahrenheit($celsius) {
    return ($celsius * 9/5) + 32;
}

function celsiusToKelvin($celsius) {
    return $celsius + 273.15;
}

function fahrenheitToCelsius($fahrenheit) {
    return ($fahrenheit - 32) * 5/9;
}

function kelvinToCelsius($kelvin) {
    return $kelvin - 273.15;
}

// Contoh penggunaan
$suhuCelsius = 30;

echo "Suhu dalam Celsius: " . $suhuCelsius . "°C\n";
echo "Ke Fahrenheit: " . celsiusToFahrenheit($suhuCelsius) . "°F\n";
echo "Ke Kelvin: " . celsiusToKelvin($suhuCelsius) . " K\n";

?>