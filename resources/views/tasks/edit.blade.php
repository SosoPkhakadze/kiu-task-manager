@extends('layouts.app')
@section('title', 'Edit — ' . $task->title)

@section('content')

@php
    use App\Helpers\TaskHelper;
    $icon   = TaskHelper::icon($task->title);
    $color  = TaskHelper::color($task->title);
    $bgRgba = TaskHelper::bgRgba($task->title);
    $state  = $task->isDone() ? 'done' : ($task->isOverdue() ? 'overdue' : 'pending');
@endphp

<div class="bc">
    <a href="{{ route('tasks.index') }}">My Goals</a>
    <span class="sep"><i class="bi bi-chevron-right"></i></span>
    <a href="{{ route('tasks.show', $task) }}">{{ Str::limit($task->title, 30) }}</a>
    <span class="sep"><i class="bi bi-chevron-right"></i></span>
    <span class="cur">Edit</span>
</div>

<div class="page-hdr">
    <div>
        <h1 class="page-title">✏️ Edit Goal</h1>
        <p class="page-sub">Last updated {{ $task->updated_at->diffForHumans() }}</p>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 300px;gap:20px;align-items:start;" class="form-grid">

    {{-- ── Left: Form ── --}}
    <div>
        <div class="g-card">
            {{-- Dynamic header based on task's category color --}}
            <div style="background:linear-gradient(135deg, {{ $color }} 0%, {{ $color }}BB 100%);padding:22px 24px 18px;">
                <div style="display:flex;align-items:center;gap:13px;">
                    <div style="width:48px;height:48px;border-radius:14px;background:rgba(255,255,255,.2);backdrop-filter:blur(4px);display:flex;align-items:center;justify-content:center;font-size:24px;color:#fff;">
                        <i class="bi {{ $icon }}"></i>
                    </div>
                    <div>
                        <div style="font-size:16px;font-weight:800;color:#fff;letter-spacing:-.3px;line-height:1.25;">
                            {{ Str::limit($task->title, 44) }}
                        </div>
                        <div style="margin-top:5px;">
                            <span style="display:inline-flex;align-items:center;gap:5px;background:rgba(255,255,255,.2);color:#fff;font-size:11px;font-weight:700;padding:2px 10px;border-radius:20px;">
                                @if($state === 'done') ✅ Achieved
                                @elseif($state === 'overdue') ⚠️ Overdue
                                @else ⏳ In Progress @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="g-card-body">
                <form method="POST" action="{{ route('tasks.update', $task) }}" novalidate>
                    @csrf
                    @method('PUT')
                    @include('tasks._form')

                    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:26px;padding-top:20px;border-top:1.5px solid var(--border);">
                        <a href="{{ route('tasks.show', $task) }}" class="btn-sec">
                            <i class="bi bi-arrow-left"></i> Back
                        </a>
                        <button type="submit" class="btn-prim"
                                style="background:linear-gradient(135deg,{{ $color }},{{ $color }}BB);">
                            <i class="bi bi-check-lg"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ── Right: Danger zone + info ── --}}
    <div style="display:flex;flex-direction:column;gap:16px;position:sticky;top:74px;">

        {{-- Quick info --}}
        <div class="g-card">
            <div class="g-card-header">
                <div class="g-card-icon" style="background:{{ $bgRgba }};color:{{ $color }};">
                    <i class="bi {{ $icon }}"></i>
                </div>
                <div>
                    <div class="g-card-title">Goal Info</div>
                </div>
            </div>
            <div class="g-card-body" style="padding:0 20px 4px;">
                <div style="padding:12px 0;border-bottom:1px solid var(--border);">
                    <div style="font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:var(--t3);margin-bottom:4px;">Created</div>
                    <div style="font-size:13.5px;font-weight:500;color:var(--t1);">{{ $task->created_at->format('M d, Y') }}</div>
                </div>
                <div style="padding:12px 0;border-bottom:1px solid var(--border);">
                    <div style="font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:var(--t3);margin-bottom:4px;">Deadline</div>
                    <div style="font-size:13.5px;font-weight:500;color:{{ $task->isOverdue() ? 'var(--red)' : 'var(--t1)' }};">
                        {{ $task->deadline ? $task->deadline->format('M d, Y') : 'Not set' }}
                    </div>
                </div>
                <div style="padding:12px 0;">
                    <div style="font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:var(--t3);margin-bottom:4px;">Status</div>
                    <span class="spill sp-{{ $state }}">
                        <span class="dot"></span>
                        @if($state === 'done') Achieved
                        @elseif($state === 'overdue') Overdue
                        @else In Progress @endif
                    </span>
                </div>
            </div>
        </div>

        {{-- Quick toggle --}}
        <div class="g-card">
            <div class="g-card-body" style="padding:18px 20px;">
                <div style="font-size:13px;font-weight:700;color:var(--t1);margin-bottom:4px;">
                    Quick Status Toggle
                </div>
                <div style="font-size:12px;color:var(--t3);margin-bottom:12px;">
                    Skip the form — flip the status instantly
                </div>
                <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="{{ $task->isDone() ? 'btn-sec' : 'btn-prim' }}"
                            style="width:100%;justify-content:center;{{ $task->isDone() ? '' : 'background:linear-gradient(135deg,var(--green),var(--green-d));' }}">
                        <i class="bi {{ $task->isDone() ? 'bi-arrow-counterclockwise' : 'bi-check2-circle' }}"></i>
                        {{ $task->isDone() ? 'Mark as Pending' : 'Mark as Achieved' }}
                    </button>
                </form>
            </div>
        </div>

        {{-- Danger zone --}}
        <div class="g-card" style="border-color:rgba(239,68,68,.25);">
            <div style="padding:16px 20px;background:var(--red-bg);border-bottom:1.5px solid rgba(239,68,68,.15);">
                <div style="font-size:13px;font-weight:700;color:var(--red);">
                    <i class="bi bi-exclamation-triangle me-1"></i> Danger Zone
                </div>
            </div>
            <div style="padding:16px 20px;">
                <div style="font-size:12px;color:var(--t2);margin-bottom:12px;">
                    Permanently remove this goal. This action cannot be undone.
                </div>
                <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                      onsubmit="return confirm('Delete «{{ addslashes($task->title) }}»?\n\nThis cannot be undone.')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-danger" style="width:100%;justify-content:center;">
                        <i class="bi bi-trash3-fill"></i> Delete Goal
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<style>
    @media (max-width: 768px) {
        .form-grid { grid-template-columns: 1fr !important; }
    }
</style>
@endpush

@endsection
