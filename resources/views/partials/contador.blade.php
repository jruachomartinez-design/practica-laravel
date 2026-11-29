@php
    // si todavia no existe el contador lo creo en 0, y luego le sumo 1
    \Illuminate\Support\Facades\Cache::add('visitas', 0);
    $visitas = \Illuminate\Support\Facades\Cache::increment('visitas');
    // el puerto me dice que pagina fue y el usuario del pool lo confirma
    $puerto = request()->server('SERVER_PORT');
    $usuario = posix_getpwuid(posix_geteuid())['name'];
    $pagina = $puerto == 6481 ? 'Página 1' : 'Página 2';
    $color = $puerto == 6481 ? '#d1203a' : '#1f4fbf';
@endphp
<div style="border:3px solid {{ $color }};border-radius:12px;padding:20px 24px;display:flex;flex-wrap:wrap;gap:24px;align-items:center;justify-content:space-between">
    <div>
        <div style="font-size:14px;opacity:.7">Te atendió</div>
        <div style="font-size:34px;font-weight:700;color:{{ $color }}">{{ $pagina }}</div>
        <div style="font-size:14px;opacity:.7">{{ $usuario }} · puerto {{ $puerto }}</div>
    </div>
    <div style="text-align:right">
        <div style="font-size:14px;opacity:.7">Visitas totales (guardadas en MariaDB)</div>
        <div style="font-size:48px;font-weight:700">{{ $visitas }}</div>
    </div>
</div>
