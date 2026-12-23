<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buscador de cremas</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 1000px; margin: 2rem auto; padding: 0 1rem; color: #222; }
        form { display: flex; gap: .5rem; margin-bottom: 1.5rem; }
        input[type=search] { flex: 1; padding: .6rem; font-size: 1rem; }
        button { padding: .6rem 1rem; font-size: 1rem; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: .5rem; border-bottom: 1px solid #ddd; }
        th { background: #f5f5f5; }
        td.num, th.num { text-align: right; white-space: nowrap; }
        .muted { color: #888; }
        nav svg { width: 1rem; height: 1rem; }
    </style>
</head>
<body>
    <h1>Buscador de cremas</h1>

    <form method="GET" action="{{ route('search') }}">
        <input type="search" name="q" value="{{ $q }}" placeholder="Busca por nombre o marca (p. ej. hidratante, ziaja)">
        <button type="submit">Buscar</button>
    </form>

    @if ($offers->isEmpty())
        <p>No hay resultados.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Marca</th>
                    <th>Tienda</th>
                    <th class="num">Tamaño</th>
                    <th class="num">Precio</th>
                    <th class="num">Por 100</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($offers as $offer)
                    @php
                        $p = $offer->product;
                        $size = $p->volume_ml ? $p->volume_ml.' ml' : ($p->weight_g ? $p->weight_g.' g' : null);
                        $unit = $p->volume_ml ? 'ml' : 'g';
                    @endphp
                    <tr>
                        <td><a href="{{ $offer->url }}" target="_blank" rel="noopener">{{ $p->name }}</a></td>
                        <td>{{ $p->brand }}</td>
                        <td>{{ $offer->store->name }}</td>
                        <td class="num">{{ $size ?? '—' }}</td>
                        <td class="num">{{ number_format($offer->price, 2, ',', '.') }} €</td>
                        <td class="num">
                            @if ($offer->price_per_100ml !== null)
                                {{ number_format($offer->price_per_100ml, 2, ',', '.') }} €/100 {{ $unit }}
                            @else
                                <span class="muted">—</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $offers->links() }}
    @endif
</body>
</html>