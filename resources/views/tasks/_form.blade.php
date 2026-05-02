{{-- Shared form fields ── used by create.blade.php and edit.blade.php --}}

<div class="fg">
    <label for="title" class="flbl">
        <i class="bi bi-pencil-square" style="color:var(--indigo);"></i>
        Goal Title <span class="req">*</span>
    </label>
    <input type="text" id="title" name="title"
           class="finput {{ $errors->has('title') ? 'err' : '' }}"
           value="{{ old('title', $task->title ?? '') }}"
           placeholder="e.g. Launch my first tech startup"
           maxlength="255"
           autofocus
           oninput="countChars('title','title-count',255)" />
    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:5px;">
        @error('title')
            <div class="ferr"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
        @else
            <div class="fhint">Be specific and actionable — clear goals get done</div>
        @enderror
        <div class="char-counter" id="title-count">
            {{ strlen(old('title', $task->title ?? '')) }}/255
        </div>
    </div>
</div>

<div class="fg">
    <label for="description" class="flbl">
        <i class="bi bi-text-paragraph" style="color:var(--indigo);"></i>
        Description <span class="badge-opt">Optional</span>
    </label>
    <textarea id="description" name="description" rows="5"
              class="finput {{ $errors->has('description') ? 'err' : '' }}"
              placeholder="Break down this goal — what steps will you take? What does success look like?"
              maxlength="2000"
              style="resize:vertical;min-height:110px;"
              oninput="countChars('description','desc-count',2000)">{{ old('description', $task->description ?? '') }}</textarea>
    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:5px;">
        @error('description')
            <div class="ferr"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
        @else
            <div class="fhint">Add milestones, sub-tasks, or motivation notes</div>
        @enderror
        <div class="char-counter" id="desc-count">
            {{ strlen(old('description', $task->description ?? '')) }}/2000
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
    <div class="fg" style="margin-bottom:0;">
        <label for="deadline" class="flbl">
            <i class="bi bi-calendar-event" style="color:var(--indigo);"></i>
            Target Date <span class="badge-opt">Optional</span>
        </label>
        <input type="date" id="deadline" name="deadline"
               class="finput {{ $errors->has('deadline') ? 'err' : '' }}"
               value="{{ old('deadline', isset($task->deadline) ? $task->deadline->format('Y-m-d') : '') }}" />
        @error('deadline')
            <div class="ferr"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
        @else
            <div class="fhint">When do you want this done?</div>
        @enderror
    </div>

    <div class="fg" style="margin-bottom:0;">
        <label for="status" class="flbl">
            <i class="bi bi-toggle-on" style="color:var(--indigo);"></i>
            Status <span class="req">*</span>
        </label>
        <select id="status" name="status"
                class="finput {{ $errors->has('status') ? 'err' : '' }}"
                onchange="previewStatus(this.value)">
            <option value="pending" {{ old('status', $task->status ?? 'pending') === 'pending' ? 'selected' : '' }}>
                ⏳ Pending
            </option>
            <option value="done" {{ old('status', $task->status ?? '') === 'done' ? 'selected' : '' }}>
                ✅ Done / Achieved
            </option>
        </select>
        @error('status')
            <div class="ferr"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
        @else
            <div class="fhint" id="status-hint">
                @if(old('status', $task->status ?? 'pending') === 'done')
                    Great work — this goal is complete!
                @else
                    Mark done once you've achieved it
                @endif
            </div>
        @enderror
    </div>
</div>

@push('scripts')
<script>
    function countChars(inputId, counterId, max) {
        const len = document.getElementById(inputId).value.length;
        const el  = document.getElementById(counterId);
        el.textContent = len + '/' + max;
        el.className = 'char-counter' + (len > max * .9 ? ' warn' : '') + (len >= max ? ' over' : '');
    }

    function previewStatus(val) {
        const hint = document.getElementById('status-hint');
        if (!hint) return;
        hint.textContent = val === 'done'
            ? '🎉 Great work — this goal is complete!'
            : '⏳ Mark done once you\'ve achieved it';
    }

    // Init counters on page load
    document.addEventListener('DOMContentLoaded', () => {
        ['title', 'description'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.dispatchEvent(new Event('input'));
        });
    });
</script>
@endpush
