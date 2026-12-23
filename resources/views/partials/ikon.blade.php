@php
$gambar = [
    'rumah' => 'M3 11l9-8 9 8M5 10v10h14V10M10 20v-6h4v6',
    'orang' => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM22 21v-2a4 4 0 0 0-3-4M16 3a4 4 0 0 1 0 8',
    'grid' => 'M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z',
    'kotak' => 'M12 2l9 5v10l-9 5-9-5V7zM3 7l9 5 9-5M12 12v10',
    'papan' => 'M9 3h6v4H9zM9 5H5v16h14V5h-4M9 12h6M9 16h6',
    'balik' => 'M9 14L4 9l5-5M4 9h11a5 5 0 0 1 0 10h-3',
    'denyut' => 'M2 12h4l3-8 6 16 3-8h4',
    'cek' => 'M4 12l5 5L20 6',
    'grafik' => 'M4 3v18h17M9 16v-4M13 16V8M17 16v-6',
    'kalender' => 'M4 5h16v16H4zM4 10h16M8 3v4M16 3v4',
    'keluar' => 'M10 4H4v16h6M14 8l4 4-4 4M18 12H9',
    'mata' => 'M2 12s4-7 10-7 10 7 10 7-4 7-10 7-10-7-10-7zM12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6z',
];
@endphp
<svg class="ikon" viewBox="0 0 24 24"><path d="{{ $gambar[$nama] }}"/></svg>
