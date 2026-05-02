@extends('layouts.app')
@section('title', $task->title)

@section('content')

@php
    use App\Helpers\TaskHelper;
    $state   = $task->isDone() ? 'done' : ($task->isOverdue() ? 'overdue' : 'pending');
    $icon    = TaskHelper::icon($task->title);
    $color   = TaskHelper::color($task->title);
    $bgRgba  = TaskHelper::bgRgba($task->title);
    $rgb     = TaskHelper::rgb($task->title);

    // Gradient based on state
    $heroGrad = match($state) {
        'done'    => 'linear-gradient(135deg, #10B981 0%, #34D399 50%, #6EE7B7 100%)',
        'overdue' => 'linear-gradient(135deg, #EF4444 0%, #F87171 50%, #FCA5A5 100%)',
        default   => "linear-gradient(135deg, {$color} 0%, {$color}BB 100%)",
    };

    $daysText = null;
    $daysClass = '';
    if ($task->deadline && !$task->isDone()) {
        $diff = now()->startOfDay()->diffInDays($task->deadline->startOfDay(), false);
        if ($diff < 0)     { $daysText = abs($diff).' day(s) overdue'; $daysClass = 'overdue'; }
        elseif ($diff === 0) { $daysText = 'Due today!'; $daysClass = 'soon'; }
        elseif ($diff <= 7) { $daysText = 'Due in '.$diff.' day(s)'; $daysClass = 'soon'; }
        else                 { $daysText = $diff.' days remaining'; $daysClass = 'ok'; }
    }
@endphp

<div class="bc">
    <a href="{{ route('tasks.index') }}">My Goals</a>
    <span class="sep"><i class="bi bi-chevron-right"></i></span>
    <span class="cur">{{ Str::limit($task->title, 44) }}</span>
</div>

{{-- ── Hero Header ── --}}
<div style="background:{{ $heroGrad }};border-radius:var(--radius-lg);padding:28px 28px 24px;margin-bottom:20px;position:relative;overflow:hidden;">
    {{-- Decorative circles --}}
    <div style="position:absolute;right:-30px;top:-30px;width:160px;height:160px;border-radius:50%;background:rgba(255,255,255,.1);"></div>
    <div style="position:absolute;right:60px;bottom:-40px;width:100px;height:100px;border-radius:50%;background:rgba(255,255,255,.07);"></div>

    <div style="position:relative;display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap;">
        <div style="display:flex;align-items:flex-start;gap:16px;">
            <div style="width:56px;height:56px;border-radius:16px;background:rgba(255,255,255,.22);backdrop-filter:blur(6px);display:flex;align-items:center;justify-content:center;font-size:26px;color:#fff;flex-shrink:0;">
                <i class="bi {{ $icon }}"></i>
            </div>
            <div>
                <div style="font-size:20px;font-weight:800;color:#fff;letter-spacing:-.4px;line-height:1.2;margin-bottom:8px;{{ $task->isDone() ? 'text-decoration:line-through;opacity:.7;' : '' }}">
                    {{ $task->title }}
                </div>
                <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
                    <span style="display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,.22);color:#fff;font-size:11.5px;font-weight:700;padding:4px 12px;border-radius:20px;backdrop-filter:blur(4px);">
                        @if($state === 'done') ✅ Achieved!
                        @elseif($state === 'overdue') ⚠️ Overdue
                        @else ⏳ In Progress @endif
                    </span>
                    @if($daysText)
                        <span style="display:inline-flex;align-items:center;background:rgba(0,0,0,.18);color:#fff;font-size:11.5px;font-weight:600;padding:4px 12px;border-radius:20px;">
                            <i class="bi bi-clock me-1"></i>{{ $daysText }}
                        </span>
                    @endif
                    @if($task->isDone())
                        <span style="display:inline-flex;align-items:center;background:rgba(0,0,0,.18);color:#fff;font-size:11.5px;font-weight:600;padding:4px 12px;border-radius:20px;">
                            🎉 Goal Achieved!
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Hero action buttons --}}
        <div style="display:flex;gap:8px;flex-shrink:0;flex-wrap:wrap;">
            <a href="{{ route('tasks.edit', $task) }}"
               style="display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,.2);backdrop-filter:blur(4px);color:#fff;border:1.5px solid rgba(255,255,255,.3);padding:9px 18px;border-radius:10px;font-size:13.5px;font-weight:600;text-decoration:none;transition:all .15s;"
               onmouseover="this.style.background='rgba(255,255,255,.35)'"
               onmouseout="this.style.background='rgba(255,255,255,.2)'">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                  onsubmit="return confirm('Delete «{{ addslashes($task->title) }}»?\n\nThis cannot be undone.')">
                @csrf @method('DELETE')
                <button type="submit"
                        style="display:inline-flex;align-items:center;gap:6px;background:rgba(0,0,0,.2);backdrop-filter:blur(4px);color:#fff;border:1.5px solid rgba(255,255,255,.15);padding:9px 18px;border-radius:10px;font-size:13.5px;font-weight:600;cursor:pointer;font-family:inherit;transition:all .15s;"
                        onmouseover="this.style.background='rgba(0,0,0,.35)'"
                        onmouseout="this.style.background='rgba(0,0,0,.2)'">
                    <i class="bi bi-trash3"></i> Delete
                </button>
            </form>
        </div>
    </div>
</div>

{{-- ── Two-column body ── --}}
<div style="display:grid;grid-template-columns:1fr 300px;gap:18px;" class="show-grid">

    {{-- Left column --}}
    <div style="display:flex;flex-direction:column;gap:16px;">

        {{-- Description --}}
        <div class="g-card">
            <div class="g-card-header">
                <div class="g-card-icon" style="background:{{ $bgRgba }};color:{{ $color }};">
                    <i class="bi bi-file-text-fill"></i>
                </div>
                <div>
                    <div class="g-card-title">Description</div>
                    <div class="g-card-sub">What this goal is about</div>
                </div>
            </div>
            <div class="g-card-body">
                @if($task->description)
                    <p style="margin:0;color:var(--t2);line-height:1.8;font-size:14.5px;">{{ $task->description }}</p>
                @else
                    <div style="display:flex;align-items:center;gap:10px;padding:16px;background:var(--surface-2);border-radius:10px;border:1.5px dashed var(--border);">
                        <i class="bi bi-info-circle" style="color:var(--t3);font-size:18px;"></i>
                        <p style="margin:0;color:var(--t3);font-style:italic;font-size:13.5px;">No description yet.
                            <a href="{{ route('tasks.edit', $task) }}" style="color:var(--indigo);">Add one →</a>
                        </p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Status toggle action --}}
        <div class="g-card">
            <div style="padding:20px 22px;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;">
                <div>
                    <div style="font-size:15px;font-weight:700;color:var(--t1);margin-bottom:3px;">
                        {{ $task->isDone() ? 'Reopen this goal' : 'Mark as Achieved' }}
                    </div>
                    <div style="font-size:13px;color:var(--t3);">
                        {{ $task->isDone()
                            ? 'Something changed? Reopen it and keep working.'
                            : 'Completed this goal? Celebrate and mark it done! 🎉' }}
                    </div>
                </div>
                <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn-prim"
                            style="{{ $task->isDone()
                                ? 'background:var(--surface-3);color:var(--t2);box-shadow:none;border:1.5px solid var(--border);'
                                : 'background:linear-gradient(135deg,var(--green),var(--green-d));box-shadow:0 2px 8px rgba(16,185,129,.35);' }}">
                        <i class="bi {{ $task->isDone() ? 'bi-arrow-counterclockwise' : 'bi-trophy-fill' }}"></i>
                        {{ $task->isDone() ? 'Reopen Goal' : 'Mark as Achieved' }}
                    </button>
                </form>
            </div>
        </div>

        {{-- Back link --}}
        <div>
            <a href="{{ route('tasks.index') }}" class="btn-sec">
                <i class="bi bi-arrow-left"></i> Back to All Goals
            </a>
        </div>
    </div>

    {{-- Right: metadata sidebar --}}
    <div>
        <div class="g-card" style="position:sticky;top:74px;">
            <div class="g-card-header">
                <div class="g-card-icon" style="background:var(--indigo-bg);color:var(--indigo);">
                    <i class="bi bi-info-circle-fill"></i>
                </div>
                <div class="g-card-title">Goal Details</div>
            </div>
            <div style="padding:0 20px 8px;" class="meta-list">
                <div class="meta-row">
                    <div class="meta-lbl">Status</div>
                    <div class="meta-val">
                        <span class="spill sp-{{ $state }}">
                            <span class="dot"></span>
                            @if($state === 'done') Achieved
                            @elseif($state === 'overdue') Overdue
                            @else In Progress @endif
                        </span>
                    </div>
                </div>

                <div class="meta-row">
                    <div class="meta-lbl">Target Date</div>
                    <div class="meta-val" style="{{ $task->isOverdue() ? 'color:var(--red);' : '' }}">
                        @if($task->deadline)
                            <i class="bi bi-calendar3" style="margin-right:5px;opacity:.7;"></i>
                            {{ $task->deadline->format('M d, Y') }}
                            @if($daysText)
                                <div style="font-size:12px;margin-top:3px;
                                    {{ $daysClass === 'overdue' ? 'color:var(--red);' : ($daysClass === 'soon' ? 'color:var(--amber);' : 'color:var(--green);') }}
                                    font-weight:600;">
                                    {{ $daysText }}
                                </div>
                            @endif
                        @else
                            <span style="color:var(--t3);">Not set</span>
                        @endif
                    </div>
                </div>

                <div class="meta-row">
                    <div class="meta-lbl">Created</div>
                    <div class="meta-val">{{ $task->created_at->format('M d, Y') }}</div>
                </div>

                <div class="meta-row">
                    <div class="meta-lbl">Last Updated</div>
                    <div class="meta-val">{{ $task->updated_at->diffForHumans() }}</div>
                </div>

                <div class="meta-row" style="border-bottom:none;">
                    <div class="meta-lbl">Goal ID</div>
                    <div class="meta-val" style="font-family:monospace;font-size:13px;color:var(--t3);">#{{ str_pad($task->id, 4, '0', STR_PAD_LEFT) }}</div>
                </div>
            </div>

            {{-- Quick actions in sidebar --}}
            <div style="padding:14px 20px;border-top:1.5px solid var(--border);display:flex;flex-direction:column;gap:8px;">
                <a href="{{ route('tasks.edit', $task) }}" class="btn-sec" style="justify-content:center;">
                    <i class="bi bi-pencil"></i> Edit Goal
                </a>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<style>
    @media (max-width: 680px) {
        .show-grid { grid-template-columns: 1fr !important; }
    }
</style>
@endpush

@endsection
