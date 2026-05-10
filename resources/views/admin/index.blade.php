@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Announcements</h1>
        <p class="page-subtitle">Manage natural language translations and board status</p>
    </div>
    <a href="{{ route('admin.create') }}" class="btn btn-primary">New Announcement</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Announcement</th>
                <th style="width: 120px;">Status</th>
                <th style="width: 180px;">Expires At</th>
                <th style="width: 180px; text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($announcements as $ann)
                <tr>
                    <td>
                        <div style="font-weight: 500;">{{ $ann->original_text }}</div>
                        <div style="margin-top: 0.25rem;">
                            @foreach($ann->translations as $tr)
                                <span class="badge badge-dark">{{ $tr->language_code }}</span>
                            @endforeach
                        </div>
                    </td>
                    <td>
                        @if($ann->is_active)
                            <span class="badge" style="background: #dcfce7; color: #166534;">Active</span>
                        @else
                            <span class="badge" style="background: #f1f5f9; color: #475569;">Inactive</span>
                        @endif
                    </td>
                    <td>
                        @if($ann->expires_at)
                            <div style="font-size: 0.85rem;">{{ $ann->expires_at->format('H:i:s') }}</div>
                            <div style="font-size: 0.75rem; color: var(--gray-400);">{{ $ann->expires_at->diffForHumans() }}</div>
                        @else
                            <span style="color: var(--gray-400); font-size: 0.85rem;">Permanent</span>
                        @endif
                    </td>
                    <td>
                        <div style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                            <form action="{{ route('admin.announcements.toggle', $ann) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-ghost btn-sm">
                                    {{ $ann->is_active ? 'Deactivate' : 'Activate' }}
                                </button>
                            </form>
                            <form action="{{ route('admin.announcements.destroy', $ann) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center; padding: 3rem; color: var(--gray-400);">
                        No announcements found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
