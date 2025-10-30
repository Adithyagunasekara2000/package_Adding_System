@extends('layouts.admin')

@section('title', 'User Management')

@section('content')

<div class="dashboard-header">
    <h1><i class="fas fa-users"></i> Registered Users</h1>
</div>

@if(session('success'))
    <div class="success-message">
        {{ session('success') }}
    </div>
@endif

<div class="table-wrapper">
    @if($users->isEmpty())
        <p>No users registered yet.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Registered At</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <span class="role-badge {{ $user->role === 'admin' ? 'role-admin' : 'role-user' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td>{{ $user->created_at->format('Y-m-d') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

{{-- ============================= --}}
{{-- SECTION 2: PURCHASE DETAILS --}}
{{-- ============================= --}}

<div class="dashboard-header" style="margin-top: 40px;">
    <h1><i class="fas fa-shopping-cart"></i> Package Purchases</h1>
</div>

<div class="table-wrapper">
    @if($purchases->isEmpty())
        <p>No packages purchased yet.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>User</th>
                    <th>Package</th>
                    <th>Amount</th>
                    <th>Purchased At</th>
                    <th>Expires At</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($purchases as $purchase)
                    <tr>
                        <td>{{ $purchase->id }}</td>
                        <td>{{ $purchase->user->name ?? 'N/A' }}</td>
                        <td>{{ $purchase->package->name ?? 'N/A' }}</td>
                        <td>${{ number_format($purchase->package->price ?? 0, 2) }}</td>
                        <td>{{ $purchase->created_at->format('Y-m-d') }}</td>
                        <td>
                            @if($purchase->expires_at)
                                {{ \Carbon\Carbon::parse($purchase->expires_at)->format('Y-m-d') }}
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                        <td>
                            @if($purchase->expires_at && \Carbon\Carbon::now()->lessThan($purchase->expires_at))
                                <span class="status-active">Active</span>
                            @else
                                <span class="status-expired">Expired</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

@endsection
