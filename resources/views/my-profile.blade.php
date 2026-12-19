@extends('layouts.app')

@section('title', Auth::user()->student_name . ' - Profile - Schoolwala')
<link rel="stylesheet" href="{{ asset('css/style.css') }}" />

<style>
    .sticky-cta {
        display: none !important;
    }

    .sp-container {
        max-width: 1200px;
        margin: 28px auto 70px;
        padding: 0 18px;
        font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
    }

    /* Two-column layout */
    .sp-grid {
        display: grid;
        grid-template-columns: 330px 1fr;
        gap: 24px;
        align-items: start;
    }

    /* Left Profile Card */
    .sp-left-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        padding: 24px 22px;
        position: sticky;
        top: 24px;
    }

    .sp-avatar-wrap {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 18px 14px 20px;
        border-radius: 16px;
        background: linear-gradient(180deg, #fff7ed 0%, #ffffff 100%);
        border: 1px solid #ffedd5;
        margin-bottom: 18px;
    }

    .sp-avatar {
        width: 92px;
        height: 92px;
        border-radius: 50%;
        border: 3px solid #ffffff;
        box-shadow: 0 0 0 2.5px #ff8a00, 0 10px 22px rgba(255, 138, 0, 0.18);
        background-color: #ff8a00;
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 2.2rem;
        margin-bottom: 14px;
    }

    .sp-name {
        font-family: 'Baloo 2', cursive;
        font-size: 1.55rem;
        font-weight: 800;
        color: #111827;
        margin: 0 0 6px;
        text-transform: capitalize;
        line-height: 1.15;
    }

    .sp-id-pill {
        display: inline-block;
        background: #ffffff;
        color: #c2410c;
        border: 1px solid #fed7aa;
        padding: 4px 10px;
        border-radius: 8px;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.2px;
        max-width: 100%;
        word-break: break-word;
        margin-bottom: 10px;
    }

    .sp-chip-row {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 6px;
        margin-bottom: 10px;
    }

    .sp-class-line {
        font-size: 0.78rem;
        font-weight: 600;
        color: #1d4ed8;
        background: #eff6ff;
        border: 1px solid #dbeafe;
        padding: 4px 11px;
        border-radius: 999px;
        display: inline-block;
    }

    .sp-board-line {
        font-size: 0.78rem;
        font-weight: 600;
        color: #0369a1;
        background: #f0f9ff;
        border: 1px solid #bae6fd;
        padding: 4px 11px;
        border-radius: 999px;
        display: inline-block;
    }

    .sp-access-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 600;
    }

    .sp-access-pill.active {
        background: #dcfce7;
        color: #15803d;
    }

    .sp-access-pill.warn {
        background: #fef3c7;
        color: #b45309;
    }

    /* Key-value info list */
    .sp-meta-list {
        list-style: none;
        padding: 0;
        margin: 0 0 22px;
    }

    .sp-meta-list li {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
        padding: 9px 0;
        border-bottom: 1px dashed #e5e7eb;
        font-size: 0.86rem;
    }

    .sp-meta-list li:last-child {
        border-bottom: none;
    }

    .sp-meta-label {
        color: #6b7280;
        font-weight: 500;
        flex-shrink: 0;
    }

    .sp-meta-value {
        color: #111827;
        font-weight: 600;
        text-align: right;
        word-break: break-word;
    }

    /* Sidebar buttons */
    .sp-btn-stack {
        display: flex;
        flex-direction: column;
        gap: 9px;
    }

    .sp-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 10px 14px;
        border-radius: 11px;
        font-size: 0.88rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
        border: 1.5px solid #e5e7eb;
        background: #ffffff;
        color: #374151;
    }

    .sp-btn:hover {
        border-color: #ff8a00;
        color: #ff8a00;
    }

    .sp-btn-primary {
        background: linear-gradient(135deg, #ff7a00, #ff9f1c);
        border-color: transparent;
        color: #ffffff !important;
        box-shadow: 0 6px 16px rgba(255, 122, 0, 0.26);
    }

    .sp-btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 22px rgba(255, 122, 0, 0.34);
    }

    .sp-btn-danger:hover {
        border-color: #dc3545;
        color: #dc3545;
    }

    /* Right Workspace */
    .sp-right-col {
        display: flex;
        flex-direction: column;
        gap: 22px;
        min-width: 0;
    }

    /* Stats Row */
    .sp-stats-row {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
    }

    .sp-stat-box {
        background: #ffffff;
        border-radius: 18px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
        padding: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        transition: transform 0.2s ease;
    }

    .sp-stat-box:hover {
        transform: translateY(-3px);
    }

    .sp-stat-num {
        font-family: 'Baloo 2', cursive;
        font-size: 1.9rem;
        font-weight: 800;
        color: #111827;
        line-height: 1;
        margin-bottom: 4px;
    }

    .sp-stat-lbl {
        font-size: 0.82rem;
        color: #6b7280;
        font-weight: 600;
    }

    .sp-stat-circle {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    .sp-stat-circle.c1 {
        background: #fff7ed;
        color: #ea580c;
    }

    .sp-stat-circle.c2 {
        background: #ecfdf5;
        color: #15803d;
    }

    .sp-stat-circle.c3 {
        background: #eff6ff;
        color: #2563eb;
    }

    /* Content Cards */
    .sp-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        padding: 22px 24px;
    }

    .sp-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
    }

    .sp-card-head h2 {
        font-family: 'Baloo 2', cursive;
        font-size: 1.35rem;
        font-weight: 800;
        color: #111827;
        margin: 0;
    }

    .sp-card-link {
        font-size: 0.84rem;
        font-weight: 600;
        color: #ff7a00;
        text-decoration: none;
    }

    .sp-card-link:hover {
        text-decoration: underline;
    }

    /* Interest Tags */
    .sp-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .sp-tag {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        border-radius: 999px;
        background: #fff7ed;
        border: 1px solid #fed7aa;
        color: #9a3412;
        font-size: 0.88rem;
        font-weight: 600;
    }

    .sp-tag i {
        color: #f97316;
    }

    /* Table */
    .sp-table-wrap {
        overflow-x: auto;
    }

    .sp-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px;
    }

    .sp-table th {
        background: #f8fafc;
        color: #475569;
        font-size: 0.76rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        padding: 11px 14px;
        border-bottom: 1.5px solid #e2e8f0;
        text-align: left;
    }

    .sp-table td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.88rem;
        color: #334155;
        vertical-align: middle;
    }

    .sp-table tr:last-child td {
        border-bottom: none;
    }

    .tx-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 600;
    }

    .tx-badge.success {
        background: #dcfce7;
        color: #15803d;
    }

    .tx-badge.pending {
        background: #fef3c7;
        color: #b45309;
    }

    .tx-badge.failed {
        background: #fee2e2;
        color: #b91c1c;
    }

    @media (max-width: 991.98px) {
        .sp-grid {
            grid-template-columns: 1fr;
        }

        .sp-left-card {
            position: static;
        }
    }

    @media (max-width: 640px) {
        .sp-stats-row {
            grid-template-columns: 1fr;
        }

        .sp-card,
        .sp-left-card {
            padding: 20px 18px;
        }
    }
</style>

@section('content')
@php
    $student = Auth::guard('student')->user();
    $hasFreeTrial = $student->hasActiveGpFreeAccess();
    $hasAccess = $student->hasClassAccess($class->id);
@endphp

<div class="sp-container">
    <div class="sp-grid">
        <!-- Left Sidebar Profile Card -->
        <aside class="sp-left-card">
            <div class="sp-avatar-wrap">
                <div
                    class="sp-avatar"
                    style="background-image:
                        @if($profile->profile_image)
                            url('{{ asset('storage/' . $profile->profile_image) }}')
                        @elseif($profile->profile_icon)
                            none
                        @else
                            url('{{ asset('img/profile.png') }}')
                        @endif;">
                    @if($profile->profile_icon && !$profile->profile_image)
                        <i class="{{ $profile->profile_icon }}"></i>
                    @endif
                </div>

                <h1 class="sp-name">{{ $student->student_name }}</h1>
                <span class="sp-id-pill">{{ $student->student_id }}</span>
                <div class="sp-chip-row">
                    <span class="sp-class-line">{{ $class->name }}</span>
                    @if($class->board)
                        <span class="sp-board-line">{{ $class->board->name }}</span>
                    @endif
                </div>

                @if($student->type === 'waiver')
                    <span class="sp-access-pill active">Waiver Account</span>
                @elseif($hasFreeTrial)
                    <span class="sp-access-pill active">
                        Free Access till {{ $student->gp_free_trial_end_date->format('d M Y') }}
                    </span>
                @elseif($hasAccess)
                    <span class="sp-access-pill active">Active Subscription</span>
                @else
                    <span class="sp-access-pill warn">Not Subscribed</span>
                @endif
            </div>

            <ul class="sp-meta-list">
                <li>
                    <span class="sp-meta-label">Parent</span>
                    <span class="sp-meta-value">{{ $student->parent_name ?? 'N/A' }}</span>
                </li>
                <li>
                    <span class="sp-meta-label">Email</span>
                    <span class="sp-meta-value">{{ $student->email ?? 'N/A' }}</span>
                </li>
                <li>
                    <span class="sp-meta-label">Mobile</span>
                    <span class="sp-meta-value">{{ $student->mobile ?? 'N/A' }}</span>
                </li>
                <li>
                    <span class="sp-meta-label">Age</span>
                    <span class="sp-meta-value">{{ $student->age }} yrs</span>
                </li>
                <li>
                    <span class="sp-meta-label">Joined</span>
                    <span class="sp-meta-value">{{ $student->created_at ? $student->created_at->format('d M Y') : '-' }}</span>
                </li>
            </ul>

            <div class="sp-btn-stack">
                <a href="{{ route('student.my-class') }}" class="sp-btn sp-btn-primary">
                    <i class="fas fa-book-open"></i> Go to My Class
                </a>
                <a href="{{ route('student.student-profile.update.view') }}" class="sp-btn">
                    <i class="fas fa-edit"></i> Update Profile
                </a>
                <a href="{{ route('student.student-logout') }}" class="sp-btn sp-btn-danger">
                    <i class="fas fa-power-off"></i> Logout
                </a>
            </div>
        </aside>

        <!-- Right Content Column -->
        <main class="sp-right-col">
            <!-- Metric Cards -->
            <div class="sp-stats-row">
                <div class="sp-stat-box">
                    <div>
                        <div class="sp-stat-num">{{ $profile->no_practise_test ?? 0 }}</div>
                        <div class="sp-stat-lbl">Videos Watched</div>
                    </div>
                    <div class="sp-stat-circle c1">
                        <i class="fas fa-video"></i>
                    </div>
                </div>

                <div class="sp-stat-box">
                    <div>
                        <div class="sp-stat-num">{{ $profile->total_practise_test_score ?? 0 }}</div>
                        <div class="sp-stat-lbl">Learning Points</div>
                    </div>
                    <div class="sp-stat-circle c2">
                        <i class="fas fa-medal"></i>
                    </div>
                </div>

                <div class="sp-stat-box">
                    <div>
                        <div class="sp-stat-num">{{ $profile->no_practise_test ?? 0 }}</div>
                        <div class="sp-stat-lbl">Practice Completed</div>
                    </div>
                    <div class="sp-stat-circle c3">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>

            <!-- Interests -->
            <div class="sp-card">
                <div class="sp-card-head">
                    <h2>My Interests</h2>
                    <a href="{{ route('student.student-profile.update.view') }}" class="sp-card-link">
                        Manage Interests &rarr;
                    </a>
                </div>

                <div class="sp-tags">
                    @forelse($interests as $interest)
                        <span class="sp-tag">
                            <i class="fas fa-star"></i> {{ $interest }}
                        </span>
                    @empty
                        <p class="text-muted mb-0 small">No interests added yet.</p>
                    @endforelse
                </div>
            </div>

            <!-- Transaction History -->
            <div class="sp-card">
                <div class="sp-card-head">
                    <h2>Transaction History</h2>
                </div>

                <div class="sp-table-wrap">
                    <table class="sp-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Class</th>
                                <th>Amount</th>
                                <th>Payment ID</th>
                                <th>Method</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $transaction)
                                @php
                                    $txStatus = strtolower($transaction->status ?? 'pending');
                                    $statusClass = $txStatus === 'success' ? 'success' : ($txStatus === 'failed' ? 'failed' : 'pending');
                                @endphp
                                <tr>
                                    <td>{{ $transaction->created_at ? $transaction->created_at->format('d M Y, h:i A') : '-' }}</td>
                                    <td>
                                        {{ $transaction->class->name ?? 'N/A' }}
                                        @if($transaction->class && $transaction->class->board)
                                            <small class="text-muted">({{ $transaction->class->board->name }})</small>
                                        @endif
                                    </td>
                                    <td><strong>₹{{ number_format($transaction->amount, 2) }}</strong></td>
                                    <td><code>{{ $transaction->razorpay_payment_id ?? 'N/A' }}</code></td>
                                    <td>{{ $transaction->payment_method ? ucfirst($transaction->payment_method) : 'Online' }}</td>
                                    <td>
                                        <span class="tx-badge {{ $statusClass }}">
                                            {{ ucfirst($transaction->status ?? 'Pending') }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="text-align: center; color: #6b7280; padding: 24px;">
                                        No transactions found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

@endsection
