@extends('layouts.app')
@section('title','Tambah Jadwal')

@section('content')
<div class="card" style="max-width:900px;margin:0 auto;">

  {{-- Header atas --}}
  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
    <div>
      @php $labels=[1=>'Senin',2=>'Selasa',3=>'Rabu',4=>'Kamis',5=>'Jumat']; @endphp
      <div style="font-size:22px;font-weight:700;margin-bottom:4px;">
        Tambah Jadwal Hari {{ $labels[$day] ?? $day }}
      </div>
      <div style="font-size:13px;color:#9ca3af;">
        Lengkapi data slot pelajaran atau istirahat.
      </div>
    </div>

    <div style="display:flex;gap:8px;">
      <a href="{{ route('screen.lab.dark') }}" class="btn" style="background:#1d4ed8;">Layar</a>
      <a href="{{ route('schedules.index',['day'=>$day]) }}" class="btn" style="background:#4b5563;">
        kembali
      </a>
    </div>
  </div>

  {{-- Tombol hari (biar sama dengan index) --}}
  <div style="margin-bottom:16px;display:flex;flex-wrap:wrap;gap:10px;">
    @foreach([1=>'Senin',2=>'Selasa',3=>'Rabu',4=>'Kamis',5=>'Jumat'] as $d=>$label)
      <a href="{{ route('schedules.create',['day'=>$d]) }}"
         style="
           padding:8px 14px;
           border-radius:999px;
           border:1px solid #60a5fa;
           font-size:13px;
           font-weight:600;
           text-decoration:none;
           {{ $day==$d ? 'background:#2563eb;color:#fff;' : 'background:transparent;color:#bfdbfe;' }}
         ">
        {{ $label }}
      </a>
    @endforeach
  </div>

  {{-- Error --}}
  @if ($errors->any())
    <div style="margin-bottom:16px;padding:10px;background:rgba(248,113,113,.15);color:#fecaca;border-radius:10px;border:1px solid rgba(248,113,113,.6);">
      <div style="font-weight:600;margin-bottom:4px;">Terjadi kesalahan:</div>
      <ul style="margin:0;padding-left:20px;font-size:13px;">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  {{-- FORM --}}
  <form method="POST" action="{{ route('schedules.store') }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="day" value="{{ $day }}">

    @php
      $opts=['Jam ke-1','Jam ke-2','Jam ke-3','Jam ke-4','Jam ke-5','Jam ke-6','Jam ke-7','Jam ke-8','Jam ke-9','Jam ke-10','ISHT 1','ISHT 2'];
    @endphp

    <div style="display:grid;grid-template-columns:1.4fr 1fr;gap:16px;align-items:flex-start;">

      {{-- Kolom kiri --}}
      <div>
        <div style="margin-bottom:12px;">
          <label style="display:block;font-weight:600;margin-bottom:4px;">Slot / Jam Ke</label>
          <select name="slot_label"
                  style="width:100%;padding:8px 10px;border-radius:10px;border:1px solid rgba(148,163,184,.6);background:rgba(15,23,42,.8);color:#e5e7eb;">
            @foreach($opts as $opt)
              <option value="{{ $opt }}" @selected(old('slot_label')==$opt)>{{ $opt }}</option>
            @endforeach
          </select>
        </div>

        <div style="margin-bottom:12px;">
          <label style="display:block;font-weight:600;margin-bottom:4px;">Tipe</label>
          <select name="type" id="type-select"
                  style="width:100%;padding:8px 10px;border-radius:10px;border:1px solid rgba(148,163,184,.6);background:rgba(15,23,42,.8);color:#e5e7eb;">
            <option value="lesson" @selected(old('type')=='lesson')>Pelajaran</option>
            <option value="break"  @selected(old('type')=='break')>Istirahat</option>
          </select>
          <div style="font-size:12px;color:#9ca3af;margin-top:4px;">
            Pilih <b>Istirahat</b> untuk ISHT 1 / ISHT 2.
          </div>
        </div>

        <div style="display:flex;gap:10px;margin-bottom:12px;">
          <div style="flex:1;">
            <label style="display:block;font-weight:600;margin-bottom:4px;">Jam Mulai</label>
            <input type="time" name="start_time" value="{{ old('start_time') }}"
                   style="width:100%;padding:8px 10px;border-radius:10px;border:1px solid rgba(148,163,184,.6);background:rgba(15,23,42,.8);color:#e5e7eb;">
          </div>
          <div style="flex:1;">
            <label style="display:block;font-weight:600;margin-bottom:4px;">Jam Selesai</label>
            <input type="time" name="end_time" value="{{ old('end_time') }}"
                   style="width:100%;padding:8px 10px;border-radius:10px;border:1px solid rgba(148,163,184,.6);background:rgba(15,23,42,.8);color:#e5e7eb;">
          </div>
        </div>
      </div>

      {{-- Kolom kanan --}}
      <div>
        <div style="margin-bottom:12px;">
          <label style="display:block;font-weight:600;margin-bottom:4px;">Nama Guru</label>
          <input type="text" name="teacher_name" value="{{ old('teacher_name') }}"
                 style="width:100%;padding:8px 10px;border-radius:10px;border:1px solid rgba(148,163,184,.6);background:rgba(15,23,42,.8);color:#e5e7eb;">
        </div>

        <div style="margin-bottom:12px;">
          <label style="display:block;font-weight:600;margin-bottom:4px;">Mata Pelajaran</label>
          <input type="text" name="subject" value="{{ old('subject') }}"
                 style="width:100%;padding:8px 10px;border-radius:10px;border:1px solid rgba(148,163,184,.6);background:rgba(15,23,42,.8);color:#e5e7eb;">
        </div>

        <div style="margin-bottom:16px;">
          <label style="display:block;font-weight:600;margin-bottom:4px;">Foto Guru (opsional)</label>
          <input type="file" name="photo" accept="image/*"
                 style="font-size:12px;color:#e5e7eb;">
          <div style="font-size:11px;color:#9ca3af;margin-top:4px;">
            Disimpan ke <code>storage/app/public/teachers</code>.
          </div>
        </div>
      </div>

    </div>

    <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:10px;">
      <a href="{{ route('schedules.index',['day'=>$day]) }}"
         class="btn" style="background:#4b5563;">Batal</a>
      <button type="submit" class="btn" style="background:#2563eb;">
        Simpan
      </button>
    </div>
  </form>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function(){
    const typeSelect = document.getElementById('type-select');
    const teacherInput = document.querySelector('input[name="teacher_name"]');
    const subjectInput = document.querySelector('input[name="subject"]');

    function toggleLessonFields(){
      const isBreak = typeSelect.value === 'break';
      teacherInput.disabled = isBreak;
      subjectInput.disabled = isBreak;
      if(isBreak){
        teacherInput.style.opacity = .5;
        subjectInput.style.opacity = .5;
      }else{
        teacherInput.style.opacity = 1;
        subjectInput.style.opacity = 1;
      }
    }

    typeSelect.addEventListener('change', toggleLessonFields);
    toggleLessonFields();
  });
</script>
@endsection