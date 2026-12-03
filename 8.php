<?php
class Conversor {
    public static function celsiusAFahrenheit(float $celsius): float {
        return ($celsius * 9 / 5) + 32;
    }
}

echo "25°C son " . Conversor::celsiusAFahrenheit(25) . "°F";