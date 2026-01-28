@csrf
<input type="hidden" name="day" value="{{ $day ?? $schedule->day ?? request('day',1) }}">
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
  <div>
    <label class="block text-sm font-medium">Label Slot</label>
    <input type="text" name="slot_label" value="{{ old('slot_label', $schedule->slot_label ?? '') }}" class="mt-1 w-full border rounded px-3 py-2" placeholder="Jam ke-1 / ISHT 1">
    @error('slot_label')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
  </div>
  <div>
    <label class="block text-sm font-medium">Tipe</label>
    <select name="type" class="mt-1 w-full border rounded px-3 py-2">
      <option value="lesson" {{ old('type', $schedule->type ?? '')==='lesson'?'selected':'' }}>Pelajaran</option>
      <option value="break"  {{ old('type', $schedule->type ?? '')==='break' ?'selected':'' }}>Istirahat</option>
    </select>
    @error('type')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
  </div>
  <div>
    <label class="block text-sm font-medium">Mulai (HH:MM)</label>
    <input type="text" name="start_time" value="{{ old('start_time', $schedule->start_time ?? '') }}" class="mt-1 w-full border rounded px-3 py-2" placeholder="07:15">
    @error('start_time')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
  </div>
  <div>
    <label class="block text-sm font-medium">Selesai (HH:MM)</label>
    <input type="text" name="end_time" value="{{ old('end_time', $schedule->end_time ?? '') }}" class="mt-1 w-full border rounded px-3 py-2" placeholder="07:55">
    @error('end_time')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
  </div>
  <div>
    <label class="block text-sm font-medium">Nama Guru</label>
    <input type="text" name="teacher_name" value="{{ old('teacher_name', $schedule->teacher_name ?? '') }}" class="mt-1 w-full border rounded px-3 py-2">
    @error('teacher_name')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
  </div>
  <div>
    <label class="block text-sm font-medium">Mata Pelajaran</label>
    <input type="text" name="subject" value="{{ old('subject', $schedule->subject ?? '') }}" class="mt-1 w-full border rounded px-3 py-2">
    @error('subject')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
  </div>
  <div class="md:col-span-2">
    <label class="block text-sm font-medium">Foto</label>
    <input type="file" name="photo" class="mt-1 w-full">
    @error('photo')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
    @isset($schedule)
      @if($schedule->photo_path)
        <img class="h-20 w-20 mt-2 rounded object-cover" src="{{ asset('storage/'.$schedule->photo_path) }}">
      @endif
    @endisset
  </div>
</div>
<div class="mt-4">
  <button class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
  <a href="{{ route('schedules.index',['day'=>$day ?? $schedule->day ?? 1]) }}" class="ml-2 px-4 py-2 bg-gray-100 rounded">Batal</a>
</div>
