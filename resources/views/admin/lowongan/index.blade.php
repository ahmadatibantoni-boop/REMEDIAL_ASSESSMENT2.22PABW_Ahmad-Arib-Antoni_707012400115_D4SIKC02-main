@extends('layouts.main')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Lowongan</h4>
    <a href="{{ route('lowongan.create') }}" class="btn btn-primary">Tambah Lowongan</a>
</div>

<div class="table-responsive border rounded">
    <table class="table table-striped mb-0">
        <thead>
            <tr>
                <th>#</th>
                <th>Posisi</th>
                <th>Perusahaan</th>
                <th>Lokasi</th>
                <th>Gaji</th>
                <th width="220">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->posisi }}</td>
                <td>{{ $item->perusahaan }}</td>
                <td>{{ $item->lokasi_kerja }}</td>
                <td>{{ $item->gaji ? 'Rp '.number_format($item->gaji,0,',','.') : '-' }}</td>
                <td>
                    <a class="btn btn-warning btn-sm" href="{{ route('lowongan.edit',$item->id) }}">Edit</a>

                    <form class="d-inline" method="POST" action="{{ route('lowongan.destroy',$item->id) }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" type="submit" onclick="return confirm('Hapus via form biasa?')">Hapus</button>
                    </form>

                    <button class="btn btn-dark btn-sm" onclick="hapusLowonganAjax"({{ $item->id }})">Hapus AJAX</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
    async function hapusLowonganAjax(id) {
        if (!confirm('Yakin hapus (AJAX)?')) return;

        const res = await fetch(`/admin/lowongan/${id}/ajax`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });

        const data = await res.json();
        if (!res.ok) {
            alert('Gagal menghapus.');
            return;
        }
        alert(data.message);
        location.reload();
    }
</script>
@endsection