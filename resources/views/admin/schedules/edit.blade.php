@extends('layouts.app')
@section('title','Edit Jadwal')

@section('content')
<div style="max-width:900px;margin:40px auto;padding:0 8px;">

  {{-- Header kecil --}}
  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;">
    <div style="font-weight:700;font-size:20px;color:white;">
      Edit Jadwal
    </div>
<a href="{{ route('schedules.index',['day'=>$day]) }}" class="btn" style="background:#4b5563;">
      ‹ Kembali
    </a>
  </div>

  {{-- Error box --}}
  @if ($errors->any())
    <div style="
      margin-bottom:18px;
      padding:12px 14px;
      border-radius:12px;
      background:rgba(127,29,29,0.35);
      border:1px solid #fecaca;
      color:#fee2e2;
      font-size:14px;">
      <div style="font-weight:600;margin-bottom:6px;">Terjadi kesalahan:</div>
      <ul style="margin:0;padding-left:18px;">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  {{-- CARD FORM --}}
  <form method="POST"
        action="{{ route('schedules.update',$schedule) }}"
        enctype="multipart/form-data"
        style="
          background:rgba(15,23,42,0.92);
          border-radius:24px;
          padding:24px 28px;
          border:1px solid rgba(148,163,184,0.4);
          color:#e5e7eb;
        ">
    @csrf
    @method('PUT')

    <input type="hidden" name="day" value="{{ $schedule->day }}">

    @php
      $opts=['Jam ke-1','Jam ke-2','Jam ke-3','Jam ke-4','Jam ke-5','Jam ke-6','Jam ke-7','Jam ke-8','Jam ke-9','Jam ke-10','ISHT 1','ISHT 2'];
    @endphp

    {{-- Slot / Jam ke --}}
    <div style="margin-bottom:14px;">
      <label style="display:block;font-weight:600;margin-bottom:6px;font-size:14px;">Slot / Jam Ke</label>
      <select name="slot_label"
              style="
                width:100%;padding:9px 12px;border-radius:10px;
                border:1px solid #4b5563;background:#020617;
                color:#e5e7eb;font-size:14px;">
        @foreach($opts as $opt)
          <option value="{{ $opt }}" @selected(old('slot_label',$schedule->slot_label)==$opt)>
            {{ $opt }}
          </option>
        @endforeach
      </select>
    </div>

    {{-- Tipe --}}
    <div style="margin-bottom:14px;">
      <label style="display:block;font-weight:600;margin-bottom:6px;font-size:14px;">Tipe</label>
      <select name="type" id="type-select"
              style="
                width:100%;padding:9px 12px;border-radius:10px;
                border:1px solid #4b5563;background:#020617;
                color:#e5e7eb;font-size:14px;">
        <option value="lesson" @selected(old('type',$schedule->type)=='lesson')>Pelajaran</option>
        <option value="break"  @selected(old('type',$schedule->type)=='break')>Istirahat</option>
      </select>
    </div>

    {{-- Jam mulai & selesai --}}
    <div style="display:flex;gap:12px;margin-bottom:14px;flex-wrap:wrap;">
      <div style="flex:1;min-width:180px;">
        <label style="display:block;font-weight:600;margin-bottom:6px;font-size:14px;">Jam Mulai</label>
        <input type="time" name="start_time" value="{{ old('start_time',$schedule->start_time) }}"
               style="
                 width:100%;padding:9px 12px;border-radius:10px;
                 border:1px solid #4b5563;background:#020617;
                 color:#e5e7eb;font-size:14px;">
      </div>
      <div style="flex:1;min-width:180px;">
        <label style="display:block;font-weight:600;margin-bottom:6px;font-size:14px;">Jam Selesai</label>
        <input type="time" name="end_time" value="{{ old('end_time',$schedule->end_time) }}"
               style="
                 width:100%;padding:9px 12px;border-radius:10px;
                 border:1px solid #4b5563;background:#020617;
                 color:#e5e7eb;font-size:14px;">
      </div>
    </div>

    {{-- Nama guru --}}
    <div style="margin-bottom:14px;">
      <label style="display:block;font-weight:600;margin-bottom:6px;font-size:14px;">Nama Guru</label>
      <input type="text" name="teacher_name" value="{{ old('teacher_name',$schedule->teacher_name) }}"
             style="
               width:100%;padding:9px 12px;border-radius:10px;
               border:1px solid #4b5563;background:#020617;
               color:#e5e7eb;font-size:14px;">
    </div>

    {{-- Mata pelajaran --}}
    <div style="margin-bottom:14px;">
      <label style="display:block;font-weight:600;margin-bottom:6px;font-size:14px;">Mata Pelajaran</label>
      <input type="text" name="subject" value="{{ old('subject',$schedule->subject) }}"
             style="
               width:100%;padding:9px 12px;border-radius:10px;
               border:1px solid #4b5563;background:#020617;
               color:#e5e7eb;font-size:14px;">
    </div>

    {{-- Foto --}}
    <div style="margin-bottom:18px;">
      <label style="display:block;font-weight:600;margin-bottom:6px;font-size:14px;">Foto Guru (opsional)</label>
      @if($schedule->photo_path)
        <div style="margin-bottom:8px;">
          <img src="{{ asset('storage/'.$schedule->photo_path) }}"
               style="height:52px;width:52px;object-fit:cover;border-radius:10px;border:1px solid #4b5563;">
        </div>
      @endif
      <input type="file" name="photo" accept="image/*"
             style="font-size:13px;color:#e5e7eb;">
    </div>

    {{-- Tombol --}}
    <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:6px;">
      <a href="{{ route('schedules.index',['day'=>$day]) }}"
         class="btn" style="background:#4b5563;">
        Batal
      </a>
      <button type="submit"
              style="
                padding:8px 18px;border-radius:10px;border:none;
                background:#2563eb;color:#fff;
                font-weight:600;font-size:13px;cursor:pointer;
                box-shadow:0 0 16px rgba(37,99,235,0.55);">
        Simpan
      </button>
    </div>
  </form>
</div>
@endsection