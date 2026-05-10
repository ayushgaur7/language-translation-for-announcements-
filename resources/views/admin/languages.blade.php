@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Languages</h1>
        <p class="page-subtitle">Enable or disable target languages for translations</p>
    </div>
</div>

<div class="card" style="max-width: 700px;">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th style="width: 120px;">Code</th>
                <th style="width: 150px;">Status</th>
                <th style="width: 120px; text-align: right;">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($languages as $lang)
                <tr>
                    <td style="font-weight: 500;">{{ $lang->name }}</td>
                    <td><span class="badge badge-dark">{{ $lang->code }}</span></td>
                    <td>
                        @if($lang->is_active)
                            <span class="badge" style="background: #dcfce7; color: #166534;">Enabled</span>
                        @else
                            <span class="badge" style="background: #f1f5f9; color: #475569;">Disabled</span>
                        @endif
                    </td>
                    <td style="text-align: right;">
                        <form action="{{ route('admin.languages.toggle', $lang) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-ghost btn-sm">
                                {{ $lang->is_active ? 'Disable' : 'Enable' }}
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
