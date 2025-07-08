@extends('layouts.admin')

@section('content')
    <main class="content" id="mainContent">
        <div class="content-header">
            <h1 class="content-title">Data Mata Pelajaran</h1>
        </div>

        <div class="action-buttons">
            <a href="{{ url('admin/panel/matapelajarantambah') }}" class="btn btn-primary animated delay-1">
                <i class="fas fa-plus"></i> Tambah Mata Pelajaran
            </a>
        </div>

        {{-- Alert Messages --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="table-container table-responsive">
            <div class="horizontal-scroll">
                <div class="vertical-scroll">
                    <table id="datatable" class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIG</th>
                                <th>Guru</th>
                                <th>Mata Pelajaran</th>
                                <th>Kelas/Jurusan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($key as $index => $row)
                            <tr class="animated delay-1">
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $row->nig ?? '-' }}</td>
                                <td>{{ $row->namaguru ?? '-' }}</td>
                                <td>{{ $row->mapel ?? '-' }}</td>
                                <td>{{ $row->kelas ?? '-' }}</td>
                                <td class="action-cell">
                                    <div class="btn-group" role="group">
                                        {{-- <a href=""
                                           class="btn-action btn-view" title="Lihat">
                                            <i class="fas fa-eye"></i>
                                        </a> --}}
                                        <a href="/admin/panel/matapelajaranedit/{{ $row->id }}"
                                           class="btn-action btn-edit" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="/admin/panel/matapelajaranhapus/{{ $row->id }}"
                                              method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action btn-delete" title="Hapus"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus mata pelajaran {{ $row->id }}?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">
                                    <div class="empty-state">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Belum ada data mata pelajaran</p>
                                        <a href="/admin/panel/matapelajarantambah" class="btn btn-primary">
                                            <i class="fas fa-plus"></i> Tambah Mata Pelajaran Pertama
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Pagination --}}
        @if(method_exists($key, 'links'))
            <div class="pagination-container">
                {{ $key->links() }}
            </div>
        @endif
    </main>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#datatable').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
            }
        });
    });
</script>
@endpush
