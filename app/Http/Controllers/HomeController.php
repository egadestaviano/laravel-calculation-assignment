<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman utama dengan hasil perhitungan.
     */
    public function index()
    {
        $data = $this->calculate([1, 5, 3, 2, 5, 2, 1, 1]);

        return view('home', $data);
    }

    /**
     * Menghitung nilai minimum, maksimum, dan angka ganjil dari daftar angka.
     *
     * @param array $listOfInteger
     * @return array
     */
    private function calculate(array $listOfInteger): array
    {
        $min = min($listOfInteger);
        $max = max($listOfInteger);
        $odd = array_values(array_filter($listOfInteger, fn($value) => $value % 2 !== 0));

        return compact('listOfInteger', 'min', 'max', 'odd');
    }

    // Metode CRUD lainnya (opsional jika belum digunakan)
    public function create() {}
    public function store(Request $request) {}
    public function show(string $id) {}
    public function edit(string $id) {}
    public function update(Request $request, string $id) {}
    public function destroy(string $id) {}
}
