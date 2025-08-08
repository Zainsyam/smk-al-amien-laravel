<option value="" selected disabled>Pilih Mapel</option>
@foreach ($mapelList as $mapel)
    <option value="{{ $mapel->id }}">{{ sprintf('%s - %s', $mapel->guru->matapelajaran, $mapel->guru->name) }}
    </option>
@endforeach
