<?php

function obliczKoszty(int $gry, int $dni) : float {
    if($gry <= 0 || $dni <= 0) return 0;

    $kwota = $gry * $dni * 10.0;
    if ($dni >= 5) {
        $kwota *= 0.9;
    }
    $koszt = round($kwota, 2);
    return $koszt;
}