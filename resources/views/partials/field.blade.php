<div class="field @error($nama) salah @enderror">
    <label for="{{ $nama }}">{{ $label }}</label>
    <input type="{{ $tipe ?? 'text' }}" id="{{ $nama }}" name="{{ $nama }}" placeholder="{{ $petunjuk ?? '' }}"
           value="{{ ($tipe ?? '') == 'password' ? '' : old($nama, $nilai ?? '') }}">
    @error($nama)<span class="pesan-salah">{{ $message }}</span>@enderror
</div>
