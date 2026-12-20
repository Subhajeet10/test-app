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
                        @php
                            $color = match ($log->action) {
                                'created' => 'success', 'updated' => 'primary', 'deleted' => 'danger',
                                'visited' => 'secondary', 'no_change' => 'warning', default => 'dark',
                            };
                        @endphp
                        <td><span class="badge text-bg-{{ $color }}">{{ str_replace('_', ' ', $log->action) }}</span></td>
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