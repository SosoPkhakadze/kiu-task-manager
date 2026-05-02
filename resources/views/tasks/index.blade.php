@extends('layouts.app')
@section('title', 'My Goals')

@section('content')

@php
    use App\Helpers\TaskHelper;
    $overdue = \App\Models\Task::where('status','pending')
                ->whereNotNull('deadline')
                ->where('deadline','<', now()->toDateString())
                ->count();
    $total    = $counts['all'];
    $donePct  = $total > 0 ? round(($counts['done']  / $total) * 100) : 0;
    $pendPct  = $total > 0 ? round(($counts['pending']/ $total) * 100) : 0;
    $ovPct    = $total > 0 ? round(($overdue         / $total) * 100) : 0;
@endphp

{{-- ── Page Header ── --}}
<div class="page-hdr">
    <div>
        <h1 class="page-title">
            @if($filter === 'pending') ⏳ Pending Goals
            @elseif($filter === 'done') ✅ Completed Goals
            @else 🎯 My Life Goals @endif
        </h1>
        <p class="page-sub">
            Soso Pkhakadze &nbsp;·&nbsp;
            @if($search) Results for "<strong>{{ $search }}</strong>" &mdash; @endif
            <strong>{{ $tasks->total() }}</strong> goal{{ $tasks->total() !== 1 ? 's' : '' }}
            @if($filter !== 'all') filtered by <strong>{{ $filter }}</strong>@endif
        </p>
    </div>
    <a href="{{ route('tasks.create') }}" class="btn-prim">
        <i class="bi bi-plus-lg"></i> Add Goal
    </a>
</div>

{{-- ── Stats ── --}}
<div class="stats-grid">
    <div class="stat-card" style="--sc-color:#6366F1;">
        <div class="stat-icon" style="background:var(--indigo-bg);color:var(--indigo);">
            <i class="bi bi-stack"></i>
        </div>
        <div class="stat-num">{{ $counts['all'] }}</div>
        <div class="stat-lbl">Total Goals</div>
        <div class="stat-bar"><div class="stat-bar-fill" style="width:100%;background:var(--indigo);"></div></div>
    </div>

    <div class="stat-card" style="--sc-color:#F59E0B;">
        <div class="stat-icon" style="background:var(--amber-bg);color:var(--amber);">
            <i class="bi bi-hourglass-split"></i>
        </div>
        <div class="stat-num">{{ $counts['pending'] }}</div>
        <div class="stat-lbl">In Progress</div>
        <div class="stat-bar"><div class="stat-bar-fill" style="width:{{ $pendPct }}%;background:var(--amber);"></div></div>
    </div>

    <div class="stat-card" style="--sc-color:#10B981;">
        <div class="stat-icon" style="background:var(--green-bg);color:var(--green);">
            <i class="bi bi-trophy-fill"></i>
        </div>
        <div class="stat-num">{{ $counts['done'] }}</div>
        <div class="stat-lbl">Achieved</div>
        <div class="stat-bar"><div class="stat-bar-fill" style="width:{{ $donePct }}%;background:var(--green);"></div></div>
    </div>

    <div class="stat-card" style="--sc-color:#EF4444;">
        <div class="stat-icon" style="background:var(--red-bg);color:var(--red);">
            <i class="bi bi-exclamation-circle-fill"></i>
        </div>
        <div class="stat-num">{{ $overdue }}</div>
        <div class="stat-lbl">Overdue</div>
        <div class="stat-bar"><div class="stat-bar-fill" style="width:{{ $ovPct }}%;background:var(--red);"></div></div>
    </div>
</div>

{{-- ── Toolbar ── --}}
<div class="toolbar">
    <div class="filter-pills">
        @foreach(['all' => 'All', 'pending' => 'Pending', 'done' => 'Done'] as $k => $lbl)
            <a href="{{ route('tasks.index', array_filter(['filter' => $k === 'all' ? null : $k, 'search' => $search ?: null])) }}"
               class="fpill {{ $filter === $k ? 'active' : '' }}">
                {{ $lbl }}<span class="fpill-n">{{ $counts[$k] }}</span>
            </a>
        @endforeach
    </div>

    <div class="tb-search-wrap">
        <form method="GET" action="{{ route('tasks.index') }}" style="display:flex;gap:6px;align-items:center;">
            @if($filter !== 'all')<input type="hidden" name="filter" value="{{ $filter }}" />@endif
            <div class="tb-input">
                <i class="bi bi-search"></i>
                <input type="text" name="search" value="{{ $search }}" placeholder="Search goals…" />
            </div>
            <button type="submit" class="btn-search"><i class="bi bi-search"></i></button>
        </form>
        @if($search)
            <a href="{{ route('tasks.index', $filter !== 'all' ? ['filter' => $filter] : []) }}" class="btn-clear-x">
                <i class="bi bi-x-lg"></i>
            </a>
        @endif
    </div>
</div>

{{-- ── Task Grid ── --}}
@if($tasks->isEmpty())
    <div class="empty-box">
        <div class="empty-ico"><i class="bi bi-compass"></i></div>
        <h5>No goals found</h5>
        <p>
            @if($search)
                No results for "<strong>{{ $search }}</strong>".
                <a href="{{ route('tasks.index') }}" style="color:var(--indigo);">Clear search</a>
            @elseif($filter !== 'all')
                No <strong>{{ $filter }}</strong> goals yet.
                <a href="{{ route('tasks.index') }}" style="color:var(--indigo);">View all</a>
            @else
                <a href="{{ route('tasks.create') }}" style="color:var(--indigo);">Set your first goal →</a>
            @endif
        </p>
    </div>
@else
    <div class="tasks-grid">
        @foreach($tasks as $task)
            @php
                $state  = $task->isDone() ? 'done' : ($task->isOverdue() ? 'overdue' : 'pending');
                $icon   = TaskHelper::icon($task->title);
                $color  = TaskHelper::color($task->title);
                $bgRgba = TaskHelper::bgRgba($task->title);
                $rgb    = TaskHelper::rgb($task->title);

                // Status colors for the top strip
                $stripA = match($state) { 'done' => '#10B981', 'overdue' => '#EF4444', default => $color };
                $stripB = match($state) { 'done' => '#34D399', 'overdue' => '#F87171', default => $color.'BB' };

                // Days left / overdue
                $daysLeft = null;
                $daysClass = 'ok';
                if ($task->deadline && !$task->isDone()) {
                    $diff = now()->startOfDay()->diffInDays($task->deadline->startOfDay(), false);
                    if ($diff < 0) { $daysLeft = abs($diff).' d late'; $daysClass = 'overdue'; }
                    elseif ($diff <= 7) { $daysLeft = $diff.' d left'; $daysClass = 'soon'; }
                    else { $daysLeft = $diff.' d left'; $daysClass = 'ok'; }
                }
            @endphp

            <div class="task-card s-{{ $state }}"
                 data-color="{{ $color }}"
                 style="--tc:{{ $stripA }};--tc2:{{ $stripB }};--tc-rgb:{{ $rgb }};">

                {{-- Gradient accent strip --}}
                <div class="tc-strip"></div>

                <div class="tc-body">
                    {{-- Icon + Title --}}
                    <div class="tc-top">
                        <div class="tc-icon" style="background:{{ $bgRgba }};color:{{ $color }};">
                            <i class="bi {{ $icon }}"></i>
                        </div>
                        <div class="tc-title-wrap">
                            <div class="tc-title {{ $task->isDone() ? 'done' : '' }}">
                                {{ $task->title }}
                            </div>
                            <span class="spill sp-{{ $state }}">
                                <span class="dot"></span>
                                @if($state === 'done') Achieved
                                @elseif($state === 'overdue') Overdue
                                @else In Progress @endif
                            </span>
                        </div>
                    </div>

                    {{-- Description --}}
                    @if($task->description)
                        <p class="tc-desc">{{ $task->description }}</p>
                    @endif

                    {{-- Meta chips --}}
                    <div class="tc-meta">
                        @if($task->deadline)
                            <span class="tc-chip {{ $task->isOverdue() ? 'overdue' : '' }}">
                                <i class="bi bi-calendar3"></i>
                                {{ $task->deadline->format('M d, Y') }}
                            </span>
                        @else
                            <span class="tc-chip"><i class="bi bi-calendar3"></i> No deadline</span>
                        @endif

                        @if($daysLeft)
                            <span class="tc-days {{ $daysClass }}">{{ $daysLeft }}</span>
                        @endif

                        @if($task->isDone())
                            <span class="tc-days ok"><i class="bi bi-check2"></i> Done</span>
                        @endif
                    </div>
                </div>

                {{-- Footer actions --}}
                <div class="tc-foot">
                    {{-- AJAX toggle — no page reload --}}
                    <button type="button"
                            class="ca {{ $task->isDone() ? 'ca-gray' : 'ca-green' }}"
                            onclick="toggleTaskAjax({{ $task->id }}, this)">
                        <i class="bi {{ $task->isDone() ? 'bi-arrow-counterclockwise' : 'bi-check2' }}"></i>
                        {{ $task->isDone() ? 'Undo' : 'Achieve' }}
                    </button>

                    <a href="{{ route('tasks.edit', $task) }}" class="ca ca-amber">
                        <i class="bi bi-pencil"></i> Edit
                    </a>

                    <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                          onsubmit="return confirm('Delete «{{ addslashes($task->title) }}»?')"
                          style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="ca ca-red"><i class="bi bi-trash"></i></button>
                    </form>

                    <a href="{{ route('tasks.show', $task) }}" class="ca-view" title="View details">
                        <i class="bi bi-arrow-up-right-circle"></i>
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    @if($tasks->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $tasks->links('pagination::bootstrap-5') }}
        </div>
    @endif
@endif

@endsection
