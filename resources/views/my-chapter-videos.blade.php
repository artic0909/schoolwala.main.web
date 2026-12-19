@extends('layouts.app')

@section('title',  $chapter->name . ' - ' . $subject->name . ' - ' . $class->name . ' - ')

<link rel="stylesheet" href="{{ asset('css/style.css') }}" />
<link rel="stylesheet" href="{{ asset('./css/my-chapter-videos.css') }}" />

<link
    href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;700;800&family=Inter:wght@300;400;500;600;700&display=swap"
    rel="stylesheet" />

<style>
    .video-description {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: 1.5em;
        max-height: 3em;
    }


    .sticky-cta {
        display: none !important;
    }

</style>

@section('content')

<!-- VIDEOS -->
<div class="container">
    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="#"><i class="fas fa-home"></i> Home</a>
        <span>/</span>
        <a href="{{ route('student.my-class', $class->id) }}"><i class="{{ $subject->icon_txt }}"></i> Subjects</a>
        <span>/</span>
        <a href="{{ route('student.my-class-content', [$class->id, $subject->id]) }}"><i class="fas fa-list-ol"></i> Chapters</a>
        <span>/</span>
        <span class="current"><i class="fas fa-play-circle"></i> Videos</span>
    </div>

    <!-- Chapter Hero -->
    <div class="chapter-hero">
        <svg
            class="math-elements"
            viewBox="0 0 100 100"
            xmlns="http://www.w3.org/2000/svg">
            <circle cx="30" cy="30" r="10" fill="white" opacity="0.2" />
            <rect
                x="60"
                y="20"
                width="20"
                height="20"
                fill="white"
                opacity="0.2" />
            <polygon points="40,70 60,70 50,50" fill="white" opacity="0.2" />
        </svg>

        <div class="chapter-header">
            <h1>{{ $chapter->name }}</h1>
            <p>
                Embark on a numerical adventure! Learn how to handle big numbers,
                compare them, and use them in real-life situations. This chapter
                will make you a number ninja!
            </p>

            <div class="chapter-stats">
                <div class="chapter-stat">
                    <div class="stat-number">{{ $chapter->videos->count() }}</div>
                    <div class="stat-label">Fun Video Lessons</div>
                </div>
                <div class="chapter-stat">
                    <div class="stat-number">{{ $chapter->videos->count() }}</div>
                    <div class="stat-label">Practice Activities</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Videos Section -->
    <div class="videos-section">
        <h2 class="section-title">Video Lessons</h2>

        <div class="video-grid">
            @foreach ($chapter->videos as $video)
            <!-- Video 1 -->
            <div class="video-card">
                <div
                    class="video-thumbnail"
                    style="
                background: url({{ asset('storage/' . $video->video_thumbnail) }});
                background-size: cover;
                background-position: center;
              ">
                    <a
                        href="{{ route('student.my-video-play', [$class->id, $subject->id, $chapter->id, $video->id]) }}"
                        class="play-btn"
                        style="text-decoration: none">
                        <i class="fas fa-play"></i>
                    </a>
                    <div class="video-duration">{{ $video->duration }}</div>
                </div>
                <div class="video-content">
                    <h3 class="video-title">{{ $video->video_title }}</h3>
                    <p class="video-description">
                        {{ $video->video_description }}
                    </p>
                    <div class="video-actions">
                        <a href="{{ $video->note_link }}" target="_blank" class="action-btn btn-notes">
                            <i class="fas fa-download"></i> Notes
                        </a>
                        @php
                        $studentId = auth()->guard('student')->id();
                        $submittedTest = \App\Models\StudentTest::where('student_id', $studentId)
                        ->where('video_id', $video->id)
                        ->first();
                        @endphp


                        @if(!$submittedTest)
                        <!-- Show Practice button -->
                        <a href="{{ route('student.my-video-practice-test', [$class->id, $subject->id, $chapter->id, $video->id]) }}"
                            class="action-btn btn-practice">
                            <i class="fas fa-pencil-alt"></i> Practice
                        </a>
                        @else
                        <!-- Show Test Result button -->
                        <a href="{{ route('student.my-video-practice-test.result', [$class->id, $subject->id, $chapter->id, $video->id]) }}"
                            class="action-btn btn-practice">
                            <i class="fas fa-pencil-alt"></i> Test Result
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Progress Section -->
    <!-- <div class="progress-section">
        <div class="progress-container">
            <div class="progress-header">
                <div class="progress-title">Your Chapter Progress</div>
                <div class="progress-percent">45%</div>
            </div>
            <div class="progress-bar">
                <div class="progress-fill"></div>
            </div>
            <div class="progress-stats">
                <div>3 of 8 videos completed</div>
                <div>2 of 5 activities done</div>
            </div>
        </div>
    </div> -->
</div>

@endsection