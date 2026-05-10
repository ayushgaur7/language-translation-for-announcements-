@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">New Announcement</h1>
        <p class="page-subtitle">Publish a translated message to the display board</p>
    </div>
    <a href="{{ route('admin.index') }}" class="btn btn-ghost">Back</a>
</div>

<div class="card" style="max-width: 800px;">
    <div style="padding: 2rem;">
        <form action="{{ route('admin.store') }}" method="POST" id="publish-form">
            @csrf
            
            <div class="form-group">
                <label class="field-label" for="original_text">Announcement Text (English)</label>
                <textarea name="original_text" id="original_text" placeholder="e.g. Train to London is departing from platform 1..." required autofocus></textarea>
            </div>

            <div class="form-group">
                <label class="field-label">Target Languages</label>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 0.75rem;">
                    @foreach($languages as $lang)
                        <label style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.85rem; cursor: pointer;">
                            <input type="checkbox" name="languages[]" value="{{ $lang->code }}" checked>
                            {{ $lang->name }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="form-group" style="max-width: 300px;">
                <label class="field-label" for="duration">Display Duration</label>
                <select name="duration" id="duration">
                    <option value="30">30 Seconds</option>
                    <option value="60" selected>1 Minute</option>
                    <option value="120">2 Minutes</option>
                    <option value="300">5 Minutes</option>
                    <option value="600">10 Minutes</option>
                    <option value="">Permanent</option>
                </select>
            </div>

            <div class="divider"></div>

            <div style="display: flex; align-items: center; gap: 1rem;">
                <button type="submit" class="btn btn-primary" id="submit-btn">Publish Announcement</button>
                <div id="loading-state" style="display: none; font-size: 0.85rem; color: var(--gray-600);">
                    Translating... please wait.
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('publish-form').addEventListener('submit', function() {
        document.getElementById('submit-btn').style.display = 'none';
        document.getElementById('loading-state').style.display = 'block';
    });
</script>
@endsection
