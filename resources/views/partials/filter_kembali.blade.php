<form class="filter">
    <input name="q" value="{{ request('q') }}" placeholder="Cari kode pinjam atau peminjam...">
    <select name="status" data-kirim aria-label="Status">
        <option value="">Status</option>
        <option value="proses" @selected(request('status') == 'proses')>Proses</option>
        <option value="selesai" @selected(request('status') == 'selesai')>Selesai</option>
    </select>
    <input type="date" name="tanggal" value="{{ request('tanggal') }}" data-kirim aria-label="Tanggal kembali">
</form>
