<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeria Pokemon</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #FFF8E1;
            color: #333;
            padding: 40px;
        }
        h1 {
            text-align: center;
            color: #FBC02D;
            margin-bottom: 30px;
            font-size: 2.5rem;
        }
        .filters {
            text-align: center;
            margin-bottom: 30px;
        }
        .filters a {
            display: inline-block;
            margin: 5px;
            padding: 8px 18px;
            background: white;
            color: #555;
            text-decoration: none;
            border-radius: 20px;
            border: 2px solid #FFE082;
            transition: all 0.3s;
            font-size: 0.9rem;
        }
        .filters a.active,
        .filters a:hover {
            background: #FBC02D;
            color: white;
            border-color: #FBC02D;
        }
        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 20px;
            max-width: 1100px;
            margin: 0 auto;
        }
        .card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(251, 192, 45, 0.15);
            transition: transform 0.2s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .card img {
            width: 120px;
            height: 120px;
            object-fit: contain;
        }
        .card h3 {
            margin-top: 10px;
            font-size: 1.1rem;
            color: #555;
            text-transform: capitalize;
        }
        .tags {
            margin-top: 8px;
        }
        .tag {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 0.75rem;
            margin: 2px;
            color: white;
        }
        .tag-fire { background: #EF5350; }
        .tag-water { background: #42A5F5; }
        .tag-grass { background: #66BB6A; }
        .tag-electric { background: #FFCA28; color: #333; }
        .tag-psychic { background: #AB47BC; }
        .tag-ice { background: #26C6DA; }
        .tag-dragon { background: #5C6BC0; }
        .tag-dark { background: #424242; }
        .tag-fairy { background: #EC407A; }
        .tag-all { background: #FBC02D; }
        .back {
            display: block;
            text-align: center;
            margin-top: 30px;
            color: #999;
            text-decoration: none;
        }
        .back:hover { color: #FBC02D; }
    </style>
</head>
<body>
    <h1>Galeria Pokemon</h1>

    <div class="filters">
        @foreach($types as $key => $label)
            <a href="{{ url('/pokemon?type=' . $key) }}"
               class="{{ $type === $key ? 'active' : '' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="gallery">
        @forelse($pokemons as $pokemon)
            <div class="card">
                <img src="{{ $pokemon['image'] }}" alt="{{ $pokemon['name'] }}">
                <h3>{{ $pokemon['name'] }}</h3>
                <div class="tags">
                    @foreach($pokemon['types'] as $t)
                        <span class="tag tag-{{ $t }}">{{ ucfirst($t) }}</span>
                    @endforeach
                </div>
            </div>
        @empty
            <p style="text-align:center; grid-column: 1/-1; color:#999;">No se encontraron Pokemon.</p>
        @endforelse
    </div>

    <a href="/" class="back">Volver a la tienda</a>
</body>
</html>