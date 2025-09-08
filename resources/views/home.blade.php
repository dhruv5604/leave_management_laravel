@extends('layouts.app')

@section('content')
<div class="dashboard-header mb-4">
    <h2>Welcome, {{ Auth::user()->name }} 👋</h2>
    <p class="mb-0">Manage your leaves efficiently and keep track of your requests.</p>
</div>

<div class="row g-4">
    <!-- Leave Balance Cards -->
    @foreach($leaveBalances as $balance)
    <div class="col-md-4">
        <div class="card text-center p-3">
            <h5 class="fw-bold">{{ $balance['type'] }}</h5>
            <p class="mb-1">Total Allowed: <strong>{{ $balance['total'] }}</strong></p>
            <p class="mb-1 text-success">Used: <strong>{{ $balance['used'] }}</strong></p>
            <p class="mb-0 text-primary">Remaining: <strong>{{ $balance['remaining'] }}</strong></p>
        </div>
    </div>
    @endforeach
</div>

<!-- Quick Actions -->
<div class="mt-4">
    <h4 class="mb-3">Quick Actions</h4>
    <div class="d-flex gap-3">
        <a href="{{ route('leaves.apply') }}" class="btn btn-primary btn-custom">
            <i class="fa-solid fa-paper-plane me-1"></i> Apply Leave
        </a>
        <a href="{{ route('leaves.index') }}" class="btn btn-success btn-custom">
            <i class="fa-solid fa-list me-1"></i> My Leave Requests
        </a>
    </div>
</div>

<!-- Recent Leave Requests -->
<div class="mt-5">
    <h4 class="mb-3">Recent Leave Requests</h4>
    <div class="card p-3">
        <table class="table table-bordered table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Leave Type</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Days</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentLeaves as $leave)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $leave->leaveType->name }}</td>
                        <td>{{ $leave->start_date }}</td>
                        <td>{{ $leave->end_date }}</td>
                        <td>{{ $leave->total_days }}</td>
                        <td>
                            @if($leave->status === 'approved')
                                <span class="badge bg-success">Approved</span>
                            @elseif($leave->status === 'rejected')
                                <span class="badge bg-danger">Rejected</span>
                            @else
                                <span class="badge bg-warning text-dark">Pending</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No recent leave requests.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
