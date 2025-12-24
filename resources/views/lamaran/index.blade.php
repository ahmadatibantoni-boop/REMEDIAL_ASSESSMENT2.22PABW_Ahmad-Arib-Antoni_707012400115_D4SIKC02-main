@extends('layouts.main')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Applications Data</h4>

    @if(auth()->user()->role === 'pelamar')
    <a href="{{ route('lamaran.create') }}" class="btn btn-primary">add vacacny</a>
    @endif
</div>

<div class="table-responsive">
    <table class="table table-striped table-bordered mb-0 align-middle rounded-4 overflow-hidden shadow-sm">
        <thead class="table-primary">
            <tr>
                <th style="width: 60px;">No</th>

                @if(auth()->user()->role === 'admin')
                <th>Applicant</th>
                <th>Email</th>
                @endif

                <th>Vacancy</th>
                <th>Description</th>
                <th style="width: 120px;">CV</th>
                <th style="width: 240px;">Actions</th>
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
                    <a href="{{ asset('storage/'.$item->cv_file) }}" target="_blank" class="btn btn-outline-secondary btn-sm rounded-pill">
                        View CV
                    </a>
                    @else
                    <span class="text-muted">-</span>
                    @endif
                </td>

                <td class="d-flex flex-wrap gap-2">
                    <a class="btn btn-info btn-sm rounded-pill" href="{{ route('lamaran.show', $item->id) }}">Details</a>

                    @if(auth()->user()->role === 'pelamar')
                    <a class="btn btn-warning btn-sm rounded-pill" href="{{ route('lamaran.edit', $item->id) }}">Edit</a>
                    @endif

                    @if(auth()->user()->role === 'admin')
                    <form method="POST" action="{{ route('lamaran.destroy', $item->id) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm rounded-pill" type="submit"
                            onclick="return confirm('Delete this application?')">
                            Delete
                        </button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td class="text-center text-muted py-4"
                    colspan="{{ auth()->user()->role === 'admin' ? 7 : 5 }}">
                    No applications available.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection