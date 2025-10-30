@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h1>Package Extension Requests</h1>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>User</th>
                <th>Package</th>
                <th>Extend Type</th>
                <th>Quantity</th>
                <th>Time</th>
                <th>Time Unit</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($requests as $r)
            <tr>
                <td>{{ $r->user->name ?? 'Unknown' }}</td>
                <td>{{ $r->userPackageLimitation->package->name ?? 'N/A' }}</td>
                <td>{{ ucfirst($r->extend_type) }}</td>
                <td>{{ $r->additional_quantity ?? '—' }}</td>
                <td>{{ $r->additional_time ?? '—' }}</td>
                <td>{{ $r->time_unit ?? '—' }}</td>
                <td>
                    <span class="badge 
                        @if($r->status=='pending') bg-warning 
                        @elseif($r->status=='approved') bg-success 
                        @else bg-danger @endif">
                        {{ ucfirst($r->status) }}
                    </span>
                </td>
                <td>
                    @if($r->status=='pending')
                        <form action="{{ route('extensions.approve', $r->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button class="btn btn-success btn-sm">Approve</button>
                        </form>
                        <form action="{{ route('extensions.reject', $r->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button class="btn btn-danger btn-sm">Reject</button>
                        </form>
                    @else
                        <em>No Actions</em>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
