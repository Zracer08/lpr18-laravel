<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CatalogController extends Controller
{
    private function flights(): array
    {
        return [
            ['id' => 1, 'code' => 'KC-0104', 'number' => 'KC104', 'airport' => 'Алматы',
                'departure_at' => '2027-01-11 10:30', 'seats' => 180, 'ticket_price' => 23500, 'is_international' => false],
            ['id' => 2, 'code' => 'DV-0723', 'number' => 'DV723', 'airport' => 'Астана',
                'departure_at' => '2027-01-12 11:30', 'seats' => 156, 'ticket_price' => 39000, 'is_international' => false],
            ['id' => 3, 'code' => 'FS-7012', 'number' => 'FS7012', 'airport' => 'Алматы',
                'departure_at' => '2027-01-13 12:30', 'seats' => 180, 'ticket_price' => 17850, 'is_international' => false],
            ['id' => 4, 'code' => 'KC-0923', 'number' => 'KC923', 'airport' => 'Шымкент',
                'departure_at' => '2027-01-14 13:30', 'seats' => 220, 'ticket_price' => 89950, 'is_international' => true],
            ['id' => 5, 'code' => 'DV-0815', 'number' => 'DV815', 'airport' => 'Астана',
                'departure_at' => '2027-01-15 14:30', 'seats' => 160, 'ticket_price' => 51500, 'is_international' => true],
        ];
    }

    public function index(Request $request, ?string $airport = null)
    {
        $flights = collect($this->flights());
        if ($airport !== null) {
            $flights = $flights->where('airport', $airport);
        }
        $q = $request->string('q')->trim()->toString();
        $sort = $request->query('sort', 'number');
        if (!in_array($sort, ['number', 'seats', 'ticket_price', 'departure_at'], true)) {
            $sort = 'number';
        }
        $flights = $flights->filter(fn ($f) => mb_stripos($f['number'], $q) !== false)->sortBy($sort);

        return view('catalog.index', compact('flights', 'airport', 'q', 'sort'));
    }

    public function byAirport(Request $request, ?string $airport = null)
    {
        if ($airport === null) {
            return view('catalog.airports', ['cities' => collect($this->flights())->pluck('airport')->unique()]);
        }

        return $this->index($request, $airport);
    }

    public function show(int $id)
    {
        $flight = collect($this->flights())->firstWhere('id', $id);
        abort_unless($flight, 404);

        return view('catalog.show', compact('flight'));
    }

    public function byCode(string $code)
    {
        $flight = collect($this->flights())->firstWhere('code', $code);
        abort_unless($flight, 404);

        return $this->show($flight['id']);
    }

    public function stats()
    {
        $prices = collect($this->flights())->pluck('ticket_price');

        return view('catalog.stats', compact('prices'));
    }
}
