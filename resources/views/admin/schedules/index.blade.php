@extends('layouts.app')
@section('title','Admin Jadwal')

@section('content')

<div class="card">
    <div style="display:flex; justify-content:space-between; margin-bottom:20px;">
        <h2 style="font-size:22px;font-weight:700;">Kelola Jadwal</h2>

        <div>
            <a href="{{ route('screen.lab.dark') }}" class="btn">Layar</a>
            <a href="{{ route('schedules.create',['day'=>$day]) }}" class="btn">Tambah</a>
        </div>
    </div>

<div style="display:flex;flex-wrap:wrap;gap:10px;">
    @foreach([1=>'Senin',2=>'Selasa',3=>'Rabu',4=>'Kamis',5=>'Jumat'] as $d=>$label)
      <a href="{{ route('schedules.index',['day'=>$d]) }}"
         style="padding:8px 14px;border:1px solid #2563eb;border-radius:10px;text-decoration:none;
         {{ $day==$d?'background:#2563eb;color:#fff;':'color:#2563eb;' }}">
         {{ $label }}
      </a>
    @endforeach
</div>


    <table>
        <thead>
            <tr>
                <th>Sesi</th>
                <th>Foto</th>
                <th>Nama Guru</th>
                <th>Mapel</th>
                <th>Tipe</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($schedules as $s)
            <tr>
                <td>{{ $s->start_time }} - {{ $s->end_time }}</td>
                <td>
                    @if($s->photo_path)
                        <img src="{{ asset('storage/'.$s->photo_path) }}" style="height:50px;width:50px;border-radius:10px;object-fit:cover;">
                    @endif
                </td>
                <td>{{ $s->teacher_name }}</td>
                <td>{{ $s->subject }}</td>
                <td>{{ $s->type }}</td>
                <td>
                    <a href="{{ route('schedules.edit',$s) }}" class="btn" style="background:#0ea5e9;">Edit</a>
                    <form action="{{ route('schedules.destroy',$s) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn" style="background:#dc2626;">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>

@endsection
