<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class PokemonController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->get('type', 'all');
        $pokemons = [];

        if ($type === 'all') {
            $response = Http::get('https://pokeapi.co/api/v2/pokemon?limit=20');
            $results = $response->json()['results'];

            foreach ($results as $pokemon) {
                $detail = Http::get($pokemon['url'])->json();
                $pokemons[] = [
                    'name' => ucfirst($detail['name']),
                    'image' => $detail['sprites']['front_default'],
                    'types' => array_map(fn($t) => $t['type']['name'], $detail['types']),
                ];
            }
        } else {
            $response = Http::get("https://pokeapi.co/api/v2/type/{$type}");
            $pokemonEntries = $response->json()['pokemon'];

            foreach (array_slice($pokemonEntries, 0, 20) as $entry) {
                $detail = Http::get($entry['pokemon']['url'])->json();
                $pokemons[] = [
                    'name' => ucfirst($detail['name']),
                    'image' => $detail['sprites']['front_default'],
                    'types' => array_map(fn($t) => $t['type']['name'], $detail['types']),
                ];
            }
        }

        $types = [
            'all' => 'Todos',
            'fire' => 'Fuego',
            'water' => 'Agua',
            'grass' => 'Planta',
            'electric' => 'Electrico',
            'psychic' => 'Psiquico',
            'ice' => 'Hielo',
            'dragon' => 'Dragon',
            'dark' => 'Siniestro',
            'fairy' => 'Hada',
        ];

        return view('pokemon.index', compact('pokemons', 'types', 'type'));
    }
}