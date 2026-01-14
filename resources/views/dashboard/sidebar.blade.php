@if(auth()->user()->role->nama_role === 'admin')
    <li>Manajemen User</li>
@endif

@if(auth()->user()->role->nama_role !== 'penghuni')
    <li>Master Data</li>
@endif

@if(auth()->user()->role->nama_role === 'penghuni')
    <li>Info Asrama</li>
@endif
