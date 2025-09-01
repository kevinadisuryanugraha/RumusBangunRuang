<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RumusController extends Controller
{
    public function rumus()
    {
        return view('rumus');
    }

    public function actionKubus(Request $request)
    {
        $request->validate([
            'angka1' => 'required|numeric',
            'angka2' => 'required|numeric',
        ]);

        $angka1 = $request->input(key: 'angka1');
        $angka2 = $request->input(key: 'angka2');

        $hitungVolume = pow($angka1, 3);
        $hitungLuas = 6 * pow($angka2, 2);

        $hasilKubus = [
            'volume' => $hitungVolume,
            'luas' => $hitungLuas,
        ];

        return view('rumus', compact('hasilKubus'));
    }

    public function actionBalok(Request $request)
    {
        $request->validate([
            'angka1' => 'required|numeric',
            'angka2' => 'required|numeric',
            'angka3' => 'required|numeric',
        ]);

        $angka1 = $request->input(key: 'angka1');
        $angka2 = $request->input(key: 'angka2');
        $angka3 = $request->input(key: 'angka3');

        $hitungVolume = $angka1 * $angka2 * $angka3;
        $hitungLuas = 2 * ($angka1 * $angka2 + $angka1 * $angka3 + $angka2 * $angka3);

        $hasilBalok = [
            'volume' => $hitungVolume,
            'luas' => $hitungLuas,
        ];

        return view('rumus', compact('hasilBalok'));
    }

    public function actionLimasSegiempat(Request $request)
    {
        $request->validate([
            'angka1' => 'required|numeric',
            'angka2' => 'required|numeric',
        ]);

        $angka1 = $request->input(key: 'angka1');
        $angka2 = $request->input(key: 'angka2');

        $hitungVolume = (1 / 3) * pow($angka1, 2) * $angka2;

        $hasilLimasSegiempat = [
            'volume' => $hitungVolume,
        ];

        return view('rumus', compact('hasilLimasSegiempat'));
    }

    public function actionTabung(Request $request)
    {
        $request->validate([
            'angka1' => 'required|numeric',
            'angka2' => 'required|numeric',
        ]);

        $angka1 = $request->input(key: 'angka1');
        $angka2 = $request->input(key: 'angka2');

        $hitungVolume = M_PI * pow($angka1, 2) * $angka2;
        $hitungLuas = 2 * M_PI * $angka1 * ($angka1 + $angka2);

        $hasilTabung = [
            'volume' => $hitungVolume,
            'luas' => $hitungLuas,
        ];

        return view('rumus', compact('hasilTabung'));
    }

    public function actionBola(Request $request)
    {
        $request->validate([
            'angka1' => 'required|numeric',
        ]);

        $angka1 = $request->input(key: 'angka1');

        $hitungVolume = (4 / 3) * M_PI * pow($angka1, 3);
        $hitungLuas = 4 * M_PI * pow($angka1, 2);

        $hasilBola = [
            'volume' => $hitungVolume,
            'luas' => $hitungLuas,
        ];

        return view('rumus', compact('hasilBola'));
    }
}
