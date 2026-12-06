<section class="panel">
    <div class="panel-head">
        <span>Data Anggota</span>
        <button type="button" class="btn-pink" data-open="modal-tambah">+ Tambah Anggota</button>
    </div>
    <div class="panel-body">
        <div class="toolbar">
            <input type="text" id="search" placeholder="Cari nama anggota">
            <span>[<b id="count">{{ $anggotas->count() }}</b>] Anggota</span>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>NAMA PANGGUNG</th>
                    <th>NAMA LENGKAP</th>
                    <th>TANGGAL LAHIR</th>
                    <th class="center">AKSI</th>
                </tr>
            </thead>
            <tbody id="tbody">
            @forelse ($anggotas as $a)
                <tr data-search="{{ strtolower($a->nama_panggung . ' ' . $a->nama_lengkap) }}"
                    data-json="{{ json_encode($a->cardData(), JSON_UNESCAPED_UNICODE) }}"
                    data-update-url="{{ route('sekretaris.anggota.update', $a) }}">
                    <td>{{ $a->nama_panggung }}</td>
                    <td>{{ $a->nama_lengkap }}</td>
                    <td>{{ $a->tanggal_lahir->translatedFormat('d F Y') }}</td>
                    <td class="center">
                        <div class="aksi">
                            <button type="button" class="icon-btn" data-detail title="Lihat detail">
                                <iconify-icon icon="mdi:eye-outline"></iconify-icon>
                            </button>
                            <button type="button" class="icon-btn edit" data-edit title="Edit">
                                <iconify-icon icon="mdi:pencil-outline"></iconify-icon>
                            </button>
                            <form method="POST" action="{{ route('sekretaris.anggota.destroy', $a) }}"
                                  onsubmit="return confirm('Hapus anggota {{ addslashes($a->nama_panggung) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="icon-btn del" title="Hapus">
                                    <iconify-icon icon="mdi:trash-can-outline"></iconify-icon>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="center">Belum ada data anggota.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>