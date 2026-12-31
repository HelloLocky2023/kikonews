@extends('layouts.admin')
@section('title','Operation logs')
@section('content')
<div class="admin-title"><h1>Admin operation logs</h1></div>
<div class="admin-card"><table class="admin-table"><thead><tr><th>When</th><th>User</th><th>Action</th><th>Model</th><th>Detail</th></tr></thead><tbody>
@forelse($logs as $l)<tr><td>{{ $l->created_at }}</td><td>{{ $l->user->email ?? '—' }}</td><td>{{ $l->action }}</td><td>{{ $l->model }} #{{ $l->model_id }}</td><td>{{ \Illuminate\Support\Str::limit($l->description,80) }}</td></tr>
@empty<tr><td colspan="5">No operations logged yet.</td></tr>@endforelse</tbody></table>
<div class="pagination">{{ $logs->links('pagination::simple-default') }}</div></div>
@endsection
