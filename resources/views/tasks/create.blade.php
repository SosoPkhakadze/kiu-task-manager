@extends('layouts.app')
@section('title', 'New Goal')

@section('content')

<div class="bc">
    <a href="{{ route('tasks.index') }}">My Goals</a>
    <span class="sep"><i class="bi bi-chevron-right"></i></span>
    <span class="cur">New Goal</span>
</div>

<div class="page-hdr">
    <div>
        <h1 class="page-title">🚀 Create New Goal</h1>
        <p class="page-sub">Set a clear target and start making it happen</p>
    </div>
</div>

{{-- Two-panel layout --}}
<div style="display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start;" class="form-grid">

    {{-- ── Left: Form ── --}}
    <div>
        <div class="g-card">
            {{-- Gradient header --}}
            <div style="background:linear-gradient(135deg,#6366F1 0%,#8B5CF6 50%,#EC4899 100%);padding:22px 24px 18px;">
                <div style="display:flex;align-items:center;gap:12px;">
                    <div style="width:44px;height:44px;border-radius:13px;background:rgba(255,255,255,.2);backdrop-filter:blur(4px);display:flex;align-items:center;justify-content:center;font-size:22px;">
                        ✨
                    </div>
                    <div>
                        <div style="font-size:17px;font-weight:800;color:#fff;letter-spacing:-.3px;">Goal Details</div>
                        <div style="font-size:12.5px;color:rgba(255,255,255,.7);margin-top:2px;">Fill in the form below to add a new life goal</div>
                    </div>
                </div>
            </div>

            <div class="g-card-body">
                <form method="POST" action="{{ route('tasks.store') }}" novalidate id="goalForm">
                    @csrf
                    @include('tasks._form')

                    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:26px;padding-top:20px;border-top:1.5px solid var(--border);">
                        <a href="{{ route('tasks.index') }}" class="btn-sec">
                            <i class="bi bi-arrow-left"></i> Cancel
                        </a>
                        <button type="submit" class="btn-prim">
                            <i class="bi bi-check-lg"></i> Create Goal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ── Right: Tips & Stats ── --}}
    <div style="display:flex;flex-direction:column;gap:16px;position:sticky;top:74px;">

        {{-- Pro Tips card --}}
        <div class="g-card">
            <div class="g-card-header" style="background:var(--amber-bg);">
                <div class="g-card-icon" style="background:var(--amber-bg);color:var(--amber);">
                    <i class="bi bi-lightbulb-fill"></i>
                </div>
                <div>
                    <div class="g-card-title" style="color:var(--amber-d);">Goal-Setting Tips</div>
                </div>
            </div>
            <div class="g-card-body" style="padding:18px 20px;">
                @php
                    $tips = [
                        ['bi-bullseye', 'Be Specific', 'Vague goals fail. "Launch an app" beats "do tech stuff".'],
                        ['bi-calendar-check', 'Set a Deadline', 'Goals without deadlines are just dreams.'],
                        ['bi-bar-chart-steps', 'Break It Down', 'Add subtasks in the description to track progress.'],
                        ['bi-stars', 'Dream Big', 'Then reverse-engineer it into daily actions.'],
                    ];
                @endphp
                @foreach($tips as [$ico, $title, $text])
                    <div style="display:flex;gap:10px;margin-bottom:14px;align-items:flex-start;">
                        <div style="width:30px;height:30px;border-radius:8px;background:var(--amber-bg);color:var(--amber);display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;">
                            <i class="bi {{ $ico }}"></i>
                        </div>
                        <div>
                            <div style="font-size:12.5px;font-weight:700;color:var(--t1);">{{ $title }}</div>
                            <div style="font-size:12px;color:var(--t3);margin-top:1px;">{{ $text }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Progress snapshot --}}
        @php
            $total = \App\Models\Task::count();
            $done  = \App\Models\Task::where('status','done')->count();
            $pct   = $total > 0 ? round(($done / $total) * 100) : 0;
        @endphp
        <div class="g-card">
            <div class="g-card-header">
                <div class="g-card-icon" style="background:var(--green-bg);color:var(--green);">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
                <div>
                    <div class="g-card-title">Your Progress</div>
                </div>
            </div>
            <div class="g-card-body" style="padding:16px 20px;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
                    <span style="font-size:13px;color:var(--t2);">{{ $done }} of {{ $total }} goals done</span>
                    <span style="font-size:22px;font-weight:800;color:var(--t1);">{{ $pct }}<span style="font-size:13px;font-weight:500;color:var(--t3);">%</span></span>
                </div>
                <div style="height:8px;background:var(--border);border-radius:4px;overflow:hidden;">
                    <div style="height:100%;width:{{ $pct }}%;background:linear-gradient(90deg,#10B981,#34D399);border-radius:4px;transition:width .6s ease;"></div>
                </div>
                <div style="font-size:12px;color:var(--t3);margin-top:8px;">
                    @if($pct >= 75) 🔥 You're crushing it! Almost there.
                    @elseif($pct >= 50) 💪 Halfway there — keep going!
                    @elseif($pct >= 25) 🌱 Good start — consistency is key.
                    @else 🎯 Every journey starts with a single goal.
                    @endif
                </div>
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
