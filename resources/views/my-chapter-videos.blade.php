@extends('layouts.app')

@section('title', $chapter->name . ' - ' . $subject->name . ' - ' . $class->name . ' - Schoolwala')
<link rel="stylesheet" href="{{ asset('css/style.css') }}" />

<style>
    .sticky-cta {
        display: none !important;
    }

    .cv-container {
        max-width: 1220px;
        margin: 26px auto 70px;
        padding: 0 18px;
        font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
    }

    /* Breadcrumb */
    .cv-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 22px;
    }

    .cv-crumb {
        display: inline-flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        font-size: 0.88rem;
        color: #6b7280;
        background: #ffffff;
        padding: 8px 16px;
        border-radius: 999px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    }

    .cv-crumb a {
        color: #6b7280;
        text-decoration: none;
        font-weight: 500;
    }

    .cv-crumb a:hover {
        color: #ff8a00;
    }

    .cv-crumb .current {
        color: #111827;
        font-weight: 700;
    }

    /* Chapter Header Banner */
    .cv-hero {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
        padding: 28px 30px;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 20px;
        border-left: 5px solid #ff8a00;
    }

    .cv-hero-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 8px;
    }

    .cv-chip {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 600;
    }

    .cv-chip-board {
        background: #f0f9ff;
        color: #0369a1;
        border: 1px solid #bae6fd;
    }

    .cv-chip-class {
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #dbeafe;
    }

    .cv-chip-subject {
        background: #fff7ed;
        color: #c2410c;
        border: 1px solid #fed7aa;
    }

    .cv-hero h1 {
        font-family: 'Baloo 2', cursive;
        font-size: 2rem;
        font-weight: 800;
        color: #111827;
        margin: 0 0 6px;
        line-height: 1.15;
    }

    .cv-hero p {
        margin: 0;
        color: #6b7280;
        font-size: 0.94rem;
    }

    .cv-hero-stats {
        display: flex;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
    }

    .cv-stat-pill {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 12px 18px;
        text-align: center;
        min-width: 115px;
    }

    .cv-stat-pill strong {
        display: block;
        font-family: 'Baloo 2', cursive;
        font-size: 1.55rem;
        font-weight: 800;
        color: #ff7a00;
        line-height: 1.1;
    }

    .cv-stat-pill span {
        font-size: 0.78rem;
        font-weight: 600;
        color: #64748b;
    }

    /* Section Heading */
    .cv-section-title {
        font-family: 'Baloo 2', cursive;
        font-size: 1.5rem;
        font-weight: 800;
        color: #111827;
        margin: 0 0 18px;
    }

    /* Video Grid */
    .cv-video-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 24px;
    }

    .cv-video-card {
        background: #ffffff;
        border-radius: 18px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform 0.22s ease, box-shadow 0.22s ease;
    }

    .cv-video-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 36px rgba(15, 23, 42, 0.1);
    }

    .cv-thumb-wrap {
        position: relative;
        aspect-ratio: 16 / 9;
        width: 100%;
        background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 50%, #ffd8a8 100%);
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .cv-thumb-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.3s ease;
    }

    .cv-video-card:hover .cv-thumb-wrap img {
        transform: scale(1.04);
    }

    .cv-lesson-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        background: rgba(15, 23, 42, 0.78);
        color: #ffffff;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 999px;
        backdrop-filter: blur(4px);
    }

    .cv-duration-badge {
        position: absolute;
        bottom: 12px;
        right: 12px;
        background: rgba(15, 23, 42, 0.82);
        color: #ffffff;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 8px;
        backdrop-filter: blur(4px);
    }

    .cv-play-btn {
        position: absolute;
        width: 58px;
        height: 58px;
        border-radius: 50%;
        background: linear-gradient(135deg, #ff7a00, #ff9f1c);
        color: #ffffff !important;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        text-decoration: none;
        box-shadow: 0 10px 24px rgba(255, 122, 0, 0.42);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .cv-play-btn:hover {
        transform: scale(1.1);
        box-shadow: 0 14px 28px rgba(255, 122, 0, 0.55);
    }

    .cv-card-body {
        padding: 18px 20px 20px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .cv-video-title {
        font-family: 'Baloo 2', cursive;
        font-size: 1.15rem;
        font-weight: 700;
        color: #111827;
        margin: 0 0 8px;
        line-height: 1.3;
    }

    .cv-video-title a {
        color: inherit;
        text-decoration: none;
    }

    .cv-video-title a:hover {
        color: #ff7a00;
    }

    .cv-video-desc {
        font-size: 0.87rem;
        color: #6b7280;
        line-height: 1.5;
        margin: 0 0 16px;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        overflow: hidden;
        flex: 1;
    }

    .cv-actions {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        padding-top: 12px;
        border-top: 1px solid #f1f5f9;
    }

    .cv-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 12px;
        border-radius: 10px;
        font-size: 0.84rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.18s ease;
    }

    .cv-btn-watch {
        grid-column: 1 / -1;
        background: linear-gradient(135deg, #ff7a00, #ff9f1c);
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(255, 122, 0, 0.25);
    }

    .cv-btn-watch:hover {
        box-shadow: 0 8px 18px rgba(255, 122, 0, 0.35);
    }

    .cv-btn-notes {
        background: #eff6ff;
        color: #1d4ed8 !important;
        border: 1px solid #bfdbfe;
    }

    .cv-btn-notes:hover {
        background: #dbeafe;
    }

    .cv-btn-notes.disabled {
        background: #f8fafc;
        color: #94a3b8 !important;
        border-color: #e2e8f0;
        pointer-events: none;
    }

    .cv-btn-practice {
        background: #ecfdf5;
        color: #15803d !important;
        border: 1px solid #bbf7d0;
    }

    .cv-btn-practice:hover {
        background: #dcfce7;
    }

    .cv-empty {
        background: #ffffff;
        border-radius: 18px;
        border: 1px solid #e5e7eb;
        padding: 48px 20px;
        text-align: center;
        color: #6b7280;
    }

    @media (max-width: 640px) {
        .cv-hero {
            padding: 20px 18px;
        }

        .cv-hero h1 {
            font-size: 1.6rem;
        }

        .cv-video-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

@section('content')
<div class="cv-container">
    <!-- Breadcrumb -->
    <div class="cv-topbar">
        <div class="cv-crumb">
            <a href="{{ url('/') }}">Home</a>
            <span>/</span>
            <a href="{{ route('student.my-class') }}">My Class</a>
            <span>/</span>
            <a href="{{ route('student.my-class-content', [$class->id, $subject->id]) }}">{{ $subject->name }}</a>
            <span>/</span>
            <span class="current">{{ $chapter->name }}</span>
        </div>
    </div>

    <!-- Chapter Header -->
    <div class="cv-hero">
        <div>
            <div class="cv-hero-meta">
                @if($class->board)
                    <span class="cv-chip cv-chip-board">{{ $class->board->name }}</span>
                @endif
                <span class="cv-chip cv-chip-class">{{ $class->name }}</span>
                <span class="cv-chip cv-chip-subject">{{ $subject->name }}</span>
            </div>
            <h1>{{ $chapter->name }}</h1>
            <p>Watch video lessons, download chapter notes, and test your understanding with practice questions.</p>
        </div>

        <div class="cv-hero-stats">
            <div class="cv-stat-pill">
                <strong>{{ $chapter->videos->count() }}</strong>
                <span>Video Lessons</span>
            </div>
            <div class="cv-stat-pill">
                <strong>{{ $chapter->videos->filter(fn($v) => !empty($v->questions))->count() }}</strong>
                <span>Practice Tests</span>
            </div>
        </div>
    </div>

    <!-- Videos Grid -->
    <h2 class="cv-section-title">Video Lessons</h2>

    @if($chapter->videos->count() > 0)
        <div class="cv-video-grid">
            @foreach ($chapter->videos as $video)
                @php
                    $studentId = auth()->guard('student')->id();
                    $submittedTest = \App\Models\StudentTest::where('student_id', $studentId)
                        ->where('video_id', $video->id)
                        ->first();
                @endphp
                <div class="cv-video-card">
                    <div class="cv-thumb-wrap">
                        @if($video->video_thumbnail)
                            <img src="{{ asset('storage/' . $video->video_thumbnail) }}" alt="{{ $video->video_title }}" />
                        @endif

                        <span class="cv-lesson-badge">Lesson {{ $loop->iteration }}</span>

                        @if(!empty($video->duration))
                            <span class="cv-duration-badge">
                                <i class="fas fa-clock me-1"></i>{{ $video->duration }}
                            </span>
                        @endif

                        <a
                            href="{{ route('student.my-video-play', [$class->id, $subject->id, $chapter->id, $video->id]) }}"
                            class="cv-play-btn"
                            title="Play Video">
                            <i class="fas fa-play" style="margin-left: 3px;"></i>
                        </a>
                    </div>

                    <div class="cv-card-body">
                        <h3 class="cv-video-title">
                            <a href="{{ route('student.my-video-play', [$class->id, $subject->id, $chapter->id, $video->id]) }}">
                                {{ $video->video_title }}
                            </a>
                        </h3>

                        <p class="cv-video-desc">
                            {{ $video->video_description ?: 'Watch this lesson to learn the core concepts of ' . $chapter->name . '.' }}
                        </p>

                        <div class="cv-actions">
                            <a href="{{ route('student.my-video-play', [$class->id, $subject->id, $chapter->id, $video->id]) }}"
                               class="cv-action-btn cv-btn-watch">
                                <i class="fas fa-play-circle"></i> Watch Lesson
                            </a>

                            @if(!empty($video->note_link))
                                <a href="{{ $video->note_link }}" target="_blank" rel="noopener noreferrer" class="cv-action-btn cv-btn-notes">
                                    <i class="fas fa-download"></i> Notes
                                </a>
                            @else
                                <span class="cv-action-btn cv-btn-notes disabled">
                                    <i class="fas fa-file-alt"></i> No Notes
                                </span>
                            @endif

                            @if(!$submittedTest)
                                <a href="{{ route('student.my-video-practice-test', [$class->id, $subject->id, $chapter->id, $video->id]) }}"
                                   class="cv-action-btn cv-btn-practice">
                                    <i class="fas fa-pencil-alt"></i> Practice
                                </a>
                            @else
                                <a href="{{ route('student.my-video-practice-test.result', [$class->id, $subject->id, $chapter->id, $video->id]) }}"
                                   class="cv-action-btn cv-btn-practice">
                                    <i class="fas fa-chart-bar"></i> Test Result
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="cv-empty">
            <i class="fas fa-video-slash fa-2x mb-2" style="color: #9ca3af;"></i>
            <p class="mb-0">No video lessons have been added to this chapter yet.</p>
        </div>
    @endif
</div>
@endsection
