<h1>Monster Dex</h1>

<ul>
    @foreach ($monsters as $monster)
        <li>
            <strong>{{ $monster->name }}</strong> - 
            HP: {{ $monster->hp }}, 
            Init: {{ $monster->initiative }} 
            (Total: {{ $monster->hp + $monster->initiative }})
        </li>
    @endforeach
</ul>