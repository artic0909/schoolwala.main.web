@extends('layouts.app')

@section('title', $class->name  . ' - ' . 'My Class - Schoolwala')
<link rel="stylesheet" href="{{ asset('css/style.css') }}" />
<link rel="stylesheet" href="{{ asset('./css/my-class.css') }}" />

<link
    href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;700;800&family=Inter:wght@300;400;500;600;700&display=swap"
    rel="stylesheet" />

<style>
    .sticky-cta {
        display: none !important;
    }
</style>


@section('content')
<!-- BREADCRUMB -->
<div class="container">
    <div class="breadcrumb">
        <a href="#"><i class="fas fa-home"></i> Home</a>
        <span>/</span>
        <a href="#"><i class="fas fa-book-open"></i> Learning</a>
        <span>/</span>
        <span><i class="fas fa-graduation-cap"></i> MY Class</span>
    </div>
</div>


<!-- Class Navigation -->
<div class="container">
    <div class="class-navigation">
        <div class="class-tabs">
            <div class="class-tab active">
                {{ $class->name }}{{ $class->board ? ' — ' . $class->board->name : '' }}
            </div>
        </div>
    </div>
</div>

<!-- Subject Cards -->
<div class="container">
    <div class="subjects-section">
        <h2 class="section-title">Subjects We Cover</h2>
        <div class="subject-cards">
            <!-- Subjects Cards -->
            @foreach($class->subjects as $subject)
            <div class="subject-card">
                <div class="subject-icon {{ $subject->bg_color_txt }}">
                    <i class="{{ $subject->icon_txt }}"></i>
                </div>
                <div class="subject-content">
                    <h3 class="subject-title">{{ $subject->name }}</h3>
                    <p class="subject-description">
                        Build strong foundation in concepts with interactive problems
                        and visual learning.
                    </p>
                    <div class="subject-topics">
                        <h4>Key Topics:</h4>
                        <div class="topics-list">
                            @foreach($subject->chapters->take(4) as $chapter)
                            <span class="topic-pill">{{ $chapter->name }}</span>
                            @endforeach
                            @if($subject->chapters->count() > 4)
                            <span class="topic-pill">...</span>
                            @endif
                        </div>
                    </div>
                    <a
                        href="{{ route('student.my-class-content', ['classId' => $class->id, 'subjectId' => $subject->id]) }}"
                        class="btn-view"
                        style="margin-top: 20px">Let's Learn</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- COURSE ABOUT -->
<section class="course-about" id="courseAbout">
    <div class="container">
        <div class="section-header text-center">
            <h2>About Online Tuition For {{ $class->name }}{{ $class->board ? ' (' . $class->board->name . ')' : '' }}</h2>
            <p>
                {{ $class->name }} Online Tuition helps your child learn English, Math,
                Science, and Social Studies through live interactive classes and the
                support of two dedicated mentors.
            </p>
        </div>

        <div class="about-box">
            <p class="highlight-text">
                {{$class->description}}
            </p>

            <div class="extra-content" style="display: none">
                <p>
                    Through daily lessons, doubt clearing, and academic assistance, we
                    help students stay on track with their goals. Whether it’s
                    completing homework, preparing for exams, or understanding new
                    topics, CuriousJr ensures your child has help available at the
                    right time.
                </p>
            </div>

            <div class="read-more text-center">
                <a href="#" class="read-more-btn">Read More <span>&#9660;</span></a>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section id="faq" class="faq">
    <div class="container">
        <div class="section-header">
            <h2>School Curriculum FAQ</h2>
            <p>Common questions from parents</p>
        </div>

        <div class="accordion" id="faqAcc">
            @foreach($faqs as $faq)
            <div class="accordion-item">
                <button class="accordion-button">
                    {{$faq->question}}
                </button>
                <div class="accordion-content">
                    <p>
                        {{$faq->answer}}
                    </p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const readMoreBtn = document.querySelector(".read-more-btn");
        const extraContent = document.querySelector(".extra-content");
        let isExpanded = false;

        readMoreBtn.addEventListener("click", function(e) {
            e.preventDefault();
            isExpanded = !isExpanded;
            extraContent.style.display = isExpanded ? "block" : "none";
            readMoreBtn.innerHTML = isExpanded ?
                'Read Less <span style="transform: rotate(180deg);">&#9660;</span>' :
                "Read More <span>&#9660;</span>";
        });
    });
</script>


@endsection