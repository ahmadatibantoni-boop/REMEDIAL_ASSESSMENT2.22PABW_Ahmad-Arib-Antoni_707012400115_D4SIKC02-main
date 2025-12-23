@extends('layouts.main')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Lamaran</h4>

    @if(auth()->user()->role === 'pelamar')
    <a href="{{ route('lamaran.create') }}" class="btn btn-primary">Buat Lamaran</a>
    @endif
</div>

<div class="table-responsive border rounded">
    <table class="table table-striped mb-0 align-middle">
        <thead>
            <tr>
                <th style="width: 60px;">#</th>

                @if(auth()->user()->role === 'admin')
                <th>Pelamar</th>
                <th>Email</th>
                @endif

                <th>Lowongan</th>
                <th>Deskripsi</th>
                <th style="width: 120px;">CV</th>
                <th style="width: 240px;">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($data as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>

                @if(auth()->user()->role === 'admin')
                <td>{{ $item->user?->name ?? '-' }}</td>
                <td>{{ $item->user?->email ?? '-' }}</td>
                @endif

                <td>
                    {{ $item->lowongan?->posisi ?? '-' }}
                    @if($item->lowongan)
                    - {{ $item->lowongan->perusahaan }}
                    @endif
                </td>

                <td>{{ \Illuminate\Support\Str::limit($item->deskripsi_lamaran, 60) }}</td>

                <td>
                    @if($item->cv_file)
                    <a href="{{ asset('storage/'.$item->cv_file) }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                        Lihat CV
                    </a>
                    @else
                    <span class="text-muted">-</span>
                    @endif
                </td>

                <td class="d-flex flex-wrap gap-2">
                    <a class="btn btn-info btn-sm" href="{{ route('lamaran.show', $item->id) }}">Detail</a>

                    @if(auth()->user()->role === 'pelamar')
                    <a class="btn btn-warning btn-sm" href="{{ route('lamaran.edit', $item->id) }}">Edit</a>
                    @endif

                    @if(auth()->user()->role === 'admin')
                    <form method="POST" action="{{ route('lamaran.destroy', $item->id) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" type="submit"
                            onclick="return confirm('Hapus lamaran?')">
                            Hapus
                        </button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td class="text-center text-muted py-4"
                    colspan="{{ auth()->user()->role === 'admin' ? 7 : 5 }}">
                    Belum ada data lamaran.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection