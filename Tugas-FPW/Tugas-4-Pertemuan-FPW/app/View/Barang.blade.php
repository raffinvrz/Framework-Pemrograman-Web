@extend('utama')

@section('judul_menu')

<p>Ini adalah tampilan dari judul menu user dengan id: {{ $isi_data}}</p>

@if ($isi_data>20)
<p>Isi data lebih dari 20</p>
$elseif ($isi_data>15)
<p>Isi data lebih dari 25</p>
@else
<p>Isi data kurang dari 15</p>
@endif
@endsection

@section('isi_menu')

<p> Ini adalah tampilan dari isi menu</p>
@endsection

