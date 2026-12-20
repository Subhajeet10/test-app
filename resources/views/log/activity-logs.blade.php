@extends('layouts.app')

@section('title', 'Activity Logs')

@section('content')
    <div class="panel">
        <div class="table-responsive">
            <table class="table table-hover w-100">
                <thead>
                    <tr>
                        <th>Date and time</th>
                        <th>User</th>
                        <th>Module</th>
                        <th>Action</th>
                        <th>Details</th>
                        <th>IP address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td>{{ $log->created_at->format('d M Y, H:i') }}</td>
                        <td>{{ $log->user_name ?? 'System' }}</td>
                        <td>{{ $log->module }}</td>
                        <td><span class="badge text-bg-light border">{{ $log->action }}</span></td>
                        <td>{{ $log->description }}</td>
                        <td>{{ $log->ip_address }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted">No activity yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection