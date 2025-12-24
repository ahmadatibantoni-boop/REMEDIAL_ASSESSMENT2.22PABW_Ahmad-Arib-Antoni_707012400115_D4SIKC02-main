@extends('layouts.main')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Job Vacancies</h4>
    <a href="{{ route('lowongan.create') }}" class="btn btn-primary">Add Vacancy</a>
</div>

<div class="table-responsive">
    <table class="table table-striped table-bordered mb-0 rounded-4 overflow-hidden shadow-sm">
        <thead class="table-primary">
            <tr>
                <th style="width:50px;">No</th>
                <th>Position</th>
                <th>Company</th>
                <th>Location</th>
                <th>Salary</th>
                <th width="220">Actions</th>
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
                    <a class="btn btn-warning btn-sm rounded-pill" href="{{ route('lowongan.edit',$item->id) }}">Edit</a>

                    <form class="d-inline" method="POST" action="{{ route('lowongan.destroy',$item->id) }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm rounded-pill" type="submit" onclick="return confirm('Delete via normal form?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
    async function deleteVacancyAjax(id) {
        if (!confirm('Are you sure you want to delete (AJAX)?')) return;

        const res = await fetch(`/admin/lowongan/${id}/ajax`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });

        const data = await res.json();
        if (!res.ok) {
            alert('Failed to delete.');
            return;
        }
        alert(data.message);
        location.reload();
    }
</script>
@endsection