@extends('admin.layout')

@section('title', 'Edit '.$page->title)

@section('actions')
    <a class="btn light" href="{{ url($page->slug) }}" target="_blank">View page ↗</a>
@endsection

@section('content')
<style>
    .toolbar { display: flex; flex-wrap: wrap; gap: 4px; padding: 6px; border: 1px solid #cfd9e2; border-bottom: 0; border-radius: 8px 8px 0 0; background: var(--soft); }
    .toolbar button { font: inherit; font-size: .85rem; padding: 4px 10px; border: 1px solid var(--line); border-radius: 6px; background: #fff; cursor: pointer; }
    .toolbar button:hover { border-color: var(--blue); color: var(--blue); }
    .editor { min-height: 420px; padding: 14px 18px; border: 1px solid #cfd9e2; border-radius: 0 0 8px 8px; background: #fff; overflow-wrap: anywhere; }
    .editor:focus { outline: 2px solid var(--aqua); }
    .editor table { width: auto; } .editor td, .editor th { border: 1px solid var(--line); }
    .editor h2 { font-size: 1.3rem; } .editor h3 { font-size: 1.1rem; }
    #source { min-height: 420px; font-family: monospace; font-size: .85rem; border-radius: 0 0 8px 8px; }
</style>
<form method="POST" action="{{ route('admin.pages.update', $page) }}" id="pageForm">
    @csrf
    @method('PUT')
    <div class="grid two">
        <div class="card">
            <h2>Content</h2>
            <div class="toolbar" id="toolbar">
                <button type="button" data-cmd="formatBlock" data-arg="h2">Heading</button>
                <button type="button" data-cmd="formatBlock" data-arg="h3">Subheading</button>
                <button type="button" data-cmd="formatBlock" data-arg="p">Paragraph</button>
                <button type="button" data-cmd="bold"><b>B</b></button>
                <button type="button" data-cmd="italic"><i>I</i></button>
                <button type="button" data-cmd="insertUnorderedList">• List</button>
                <button type="button" data-cmd="insertOrderedList">1. List</button>
                <button type="button" data-cmd="createLink">Link</button>
                <button type="button" data-cmd="unlink">Remove link</button>
                <button type="button" data-cmd="removeFormat">Clear formatting</button>
                <button type="button" id="toggleSource" style="margin-left:auto">Edit HTML</button>
            </div>
            <div class="editor prose" id="editor" contenteditable="true">{!! old('body', $page->body) !!}</div>
            <textarea id="source" name="body" hidden>{{ old('body', $page->body) }}</textarea>
            <p class="muted"><small>Scripts, styles and images are removed when you save. Link to other pages with addresses like <code>contact.php</code> or <code>warranty.php</code>.</small></p>
        </div>
        <div>
            <div class="card">
                <h2>Page details</h2>
                <div class="field"><label>Page heading</label><input name="title" value="{{ old('title', $page->title) }}" required maxlength="120"></div>
                <div class="field"><label>Browser tab / Google title</label><input name="meta_title" value="{{ old('meta_title', $page->meta_title) }}" required maxlength="160"></div>
                <div class="field"><label>Google description</label><textarea name="meta_description" rows="3" maxlength="300">{{ old('meta_description', $page->meta_description) }}</textarea></div>
                <p class="muted"><small>Last updated {{ $page->updated_at->format('j F Y') }}. Saving updates the date shown on the page.</small></p>
            </div>
            <div class="card actions">
                <button class="btn" type="submit">Save page</button>
                <a class="btn light" href="{{ route('admin.pages.index') }}">Back</a>
            </div>
        </div>
    </div>
</form>
<script>
(function () {
    var editor = document.getElementById('editor'), source = document.getElementById('source'), toggle = document.getElementById('toggleSource'), showingSource = false;
    document.getElementById('toolbar').addEventListener('click', function (e) {
        var button = e.target.closest('[data-cmd]');
        if (!button || showingSource) return;
        var arg = button.dataset.arg || null;
        if (button.dataset.cmd === 'createLink') {
            arg = prompt('Link address (e.g. contact.php or https://…)');
            if (!arg) return;
        }
        editor.focus();
        document.execCommand(button.dataset.cmd, false, arg);
    });
    toggle.onclick = function () {
        showingSource = !showingSource;
        if (showingSource) source.value = editor.innerHTML; else editor.innerHTML = source.value;
        source.hidden = !showingSource;
        editor.hidden = showingSource;
        toggle.textContent = showingSource ? 'Back to editor' : 'Edit HTML';
    };
    document.getElementById('pageForm').addEventListener('submit', function () {
        if (!showingSource) source.value = editor.innerHTML;
    });
})();
</script>
@endsection
