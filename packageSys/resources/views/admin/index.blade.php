@extends('layouts.admin')

@section('title', 'Package Management')

@section('content')

<div class="dashboard-header">
    <h1><i class="fas fa-box-open"></i> Package Management</h1>
    <div class="header-actions">
        <a href="{{ route('packages.create') }}">
            + Add New Package
        </a>
    </div>
</div>

@if(session('success'))
    <div class="success-message">
        {{ session('success') }}
    </div>
@endif

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Price</th>
                <th>Description</th>
                <th>Limitation & Details</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($packages as $package)
            <tr>
                <td>{{ $package->name }}</td>
                <td>${{ number_format($package->price, 2) }}</td>
                <td>{{ $package->description }}</td>
                
                <td>
                    <div class="limit-detail">
                        Limit Type: <strong>{{ ucfirst($package->limit_type) }}</strong>
                    </div>
                    
                    @if($package->quantity)
                        <div class="limit-detail">
                            Quantity: {{ $package->quantity }}
                        </div>
                    @endif
                    
              @if($package->time_period)
                    <div class="limit-detail">
                        Time Period: {{ $package->time_period }} {{ $package->time_unit ?? 'days' }}
                    </div>
                @endif

                    @if($package->subcategories->count() > 0)
                        <hr>
                        <strong>Subcategories:</strong>
                        <ul class="subcategories">
                            @foreach($package->subcategories as $sub)
                                <li>
                                    {{ $sub->name }} - ${{ number_format($sub->price, 2) }}
                                    @if($sub->quantity || $sub->time_period)
                                        (
                                        @if($sub->quantity) Qty: {{ $sub->quantity }} @endif
                                        @if($sub->time_period && $sub->quantity) | @endif
                                        @if($sub->time_period) Time: {{ $sub->time_period }} {{ $sub->time_unit ?? 'days' }} @endif
                                        )
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </td>
                
                <td class="actions">
                    <a href="{{ route('packages.edit', $package->id) }}">Edit</a>
                    <form action="{{ route('packages.destroy', $package->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this package? This action cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection