<!DOCTYPE html>
<html>

<head>
    <title>Lares Downloads</title>
</head>

<body>

    <h1>🎵 Lares Downloads</h1>

    <p>Disco usado: {{ $user->songs()->count() }} / 3</p>

    <hr>

    @foreach($songs as $song)
        <div style="margin-bottom:10px;">
            <strong>{{ $song->title }}</strong>
            - {{ $song->artist }}

            <br>

            @if($user->songs->contains($song->id))
                ✔ Ya descargada
            @else
                <form method="POST" action="/download/{{ $song->id }}">
                    @csrf
                    <button type="submit">Descargar</button>
                </form>
            @endif
        </div>
    @endforeach

</body>

</html>