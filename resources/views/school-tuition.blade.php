@extends('layouts.app')

@section('title', 'School Tuition | Schoolwala | Education For All')
<link rel="stylesheet" href="{{ asset('css/style.css') }}" />
<style>
    .hero-gif {
        max-width: 120%;
        width: 120%;
        height: auto;
        will-change: transform;
        opacity: 0;
        animation: zoomBoomFadeIn 1.2s cubic-bezier(0.34, 1.56, 0.64, 1) forwards,
            floatAnimation 6s ease-in-out infinite 1.2s;
    }

    @keyframes zoomBoomFadeIn {
        0% {
            opacity: 0;
            transform: scale(0.3) rotate(-5deg);
        }

        60% {
            opacity: 1;
            transform: scale(1.15) rotate(2deg);
        }

        100% {
            opacity: 1;
            transform: scale(1) rotate(0deg);
        }
    }

    @keyframes floatAnimation {

        0%,
        100% {
            transform: translateY(0px) translateX(0px) rotate(0deg);
        }

        25% {
            transform: translateY(-15px) translateX(10px) rotate(1deg);
        }

        50% {
            transform: translateY(-8px) translateX(-8px) rotate(-1deg);
        }

        75% {
            transform: translateY(-20px) translateX(5px) rotate(0.5deg);
        }
    }
</style>

@section('content')

    <!-- HERO -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Tuition classes from class 8 to professional <br> — <span>Bengali medium</span> <br> — <span>English
                        medium</span></h1>
                <p>
                    Schoolwala, save your time & energy, for your good learning. So let's start the learning.
                </p>

                <div class="hero-actions">
                    @guest
                        <a class="btn-primary" href="{{route('student.contact-us')}}">Book Demo Session</a>
                    @endguest
                    @auth
                        <a class="btn-primary" href="{{route('student.contact-us.view')}}">Book Demo Session</a>
                    @endauth
                    <a class="btn-secondary" href="#coursessss">Browse Courses</a>
                </div>

                <div class="hero-features">
                    <div class="feature">
                        <div class="feature-icon">🎯</div>
                        <div>
                            <div class="feature-title">Class-wise roadmap</div>
                            <div>Clear path for each grade</div>
                        </div>
                    </div>

                    <div class="feature">
                        <div class="feature-icon">🧪</div>
                        <div>
                            <div class="feature-title">Hands-on activities</div>
                            <div>Downloadable Notes</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hero-image">
                <img src="{{ asset('img/hero-video.gif') }}" alt="Schoolwala Animation" class="hero-gif" id="heroGif">
            </div>
        </div>
    </section>


    <!-- CLASS PILL NAV -->
    <section class="class-pills">
        <div class="container">
            @if(isset($boards) && $boards->count() > 0)
            <style>
                .board-pill-bar {
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    flex-wrap: wrap;
                    gap: 10px;
                    margin-bottom: 22px;
                }
                .board-pill-btn {
                    padding: 8px 20px;
                    border-radius: 999px;
                    border: 1.5px solid #e5e7eb;
                    background: #ffffff;
                    color: #4b5563;
                    font-size: 0.9rem;
                    font-weight: 600;
                    cursor: pointer;
                    transition: all 0.2s ease;
                    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
                }
                .board-pill-btn:hover {
                    border-color: #ff8a00;
                    color: #ff8a00;
                }
                .board-pill-btn.active {
                    background: #1f2937;
                    border-color: #1f2937;
                    color: #ffffff;
                    box-shadow: 0 6px 14px rgba(31, 41, 55, 0.18);
                }
            </style>
            <div class="board-pill-bar" id="boardPills">
                <button type="button" class="board-pill-btn active" data-board-id="">
                    All Boards
                </button>
                @foreach($boards as $board)
                    <button type="button" class="board-pill-btn" data-board-id="{{ $board->id }}">
                        {{ $board->name }}
                    </button>
                @endforeach
            </div>
            @endif
            <div class="pill-container" id="classPills" style="gap: 12px; margin-bottom: 10px;">
                @foreach($classes as $class)
                    <div class="class-pill" data-id="{{ $class->id }}" data-board-id="{{ $class->board_id ?? 'none' }}">
                        {{ $class->name }}{{ $class->board ? ' (' . $class->board->name . ')' : '' }}
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CURRICULUM -->
    <section class="curriculum" id="coursessss">
        <div class="container">
            <div class="section-header">
                <h2>Personalise - Curriculum for Every Subject</h2>
                <p>Select a class to see subjects and chapters.</p>
            </div>
            <div class="curriculum-grid" id="curriculumCards">
                <p class="text-muted">👉 Please select a class pill above.</p>
            </div>
        </div>
    </section>

    <!-- COURSE ABOUT -->
    <section class="course-about" id="courseAbout">
        <div class="container">
            <div class="section-header text-center">
                <h2 id="aboutTitle">About Online Tuition</h2>
                <p id="aboutDescription">Choose a class to see details.</p>
            </div>
        </div>
    </section>

    <!-- HOW IT WORKS -->
    <section id="how" class="how-it-works">
        <div class="container">
            <div class="section-header">
                <h2>How our classes work</h2>
                <p>A short, engaging format — learn, play, and practice.</p>
            </div>

            <div class="steps">
                <div class="step">
                    <div class="step-icon">📚</div>
                    <h3>Choose a roadmap</h3>
                    <p>Pick your class and subject. Start from fundamentals.</p>
                </div>
                <div class="step">
                    <div class="step-icon">🎬</div>
                    <h3>Watch classes</h3>
                    <p>Animated 10–20 minute lessons with examples.</p>
                </div>
                <div class="step">
                    <div class="step-icon">🧩</div>
                    <h3>Practice & play</h3>
                    <p>Interactive quizzes and printable activities.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section id="faq" class="faq">
        <div class="container">
            <div class="section-header">
                <h2>Tuition Curriculum FAQ</h2>
                <p>Common questions from parents</p>
            </div>
            <div class="accordion" id="faqAcc">
                <p class="text-muted">👉 Select a class to see FAQs.</p>
            </div>
        </div>
    </section>


    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const readMoreBtn = document.querySelector(".read-more-btn");
            const extraContent = document.querySelector(".extra-content");
            let isExpanded = false;

            readMoreBtn.addEventListener("click", function (e) {
                e.preventDefault();
                isExpanded = !isExpanded;
                extraContent.style.display = isExpanded ? "block" : "none";
                readMoreBtn.innerHTML = isExpanded ?
                    'Read Less <span style="transform: rotate(180deg);">&#9660;</span>' :
                    "Read More <span>&#9660;</span>";
            });
        });
    </script>


    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const boardPills = document.querySelectorAll("#boardPills .board-pill-btn");
            const pills = document.querySelectorAll("#classPills .class-pill");
            const curriculumCards = document.getElementById("curriculumCards");
            const aboutTitle = document.getElementById("aboutTitle");
            const aboutDescription = document.getElementById("aboutDescription");
            const faqAcc = document.getElementById("faqAcc");

            boardPills.forEach(bPill => {
                bPill.addEventListener("click", function () {
                    boardPills.forEach(bp => bp.classList.remove("active"));
                    this.classList.add("active");

                    const selectedBoard = this.getAttribute("data-board-id");
                    let firstVisible = null;
                    pills.forEach(p => {
                        const match = !selectedBoard || p.getAttribute("data-board-id") === selectedBoard;
                        p.style.display = match ? "" : "none";
                        if (match && !firstVisible) firstVisible = p;
                    });
                    if (firstVisible) firstVisible.click();
                });
            });

            function initAccordions() {
                const buttons = faqAcc.querySelectorAll(".accordion-button");
                buttons.forEach(btn => {
                    btn.addEventListener("click", function () {
                        const content = this.nextElementSibling;
                        const isOpen = content.classList.contains("open");

                        // Toggle this accordion
                        if (isOpen) {
                            content.classList.remove("open");
                            content.style.maxHeight = null;
                        } else {
                            content.classList.add("open");
                            content.style.maxHeight = content.scrollHeight + "px";
                        }
                    });
                });
            }

            pills.forEach(pill => {
                pill.addEventListener("click", function () {
                    pills.forEach(p => p.classList.remove("active"));
                    this.classList.add("active");

                    const classId = this.getAttribute("data-id");
                    curriculumCards.innerHTML = "<p>Loading...</p>";
                    faqAcc.innerHTML = "<p>Loading FAQs...</p>";

                    fetch(`/get-class-curriculum/${classId}`)
                        .then(res => res.json())
                        .then(data => {
                            // Curriculum
                            let html = "";
                            data.subjects.forEach(subject => {
                                let chaptersHtml = subject.chapters.slice(0, 4).map(ch => `<li>${ch.name}</li>`).join('');
                                if (subject.chapters.length > 4) {
                                    chaptersHtml += `<li>...</li>`;
                                }
                                html += `<div class="subject-box">
                                    <h3>${subject.name}</h3>
                                    <ul>${chaptersHtml}</ul>
                                </div>`;
                            });
                            curriculumCards.innerHTML = html || "<p>No subjects found</p>";

                            // About
                            const boardLabel = data.board ? ` (${data.board.name})` : '';
                            aboutTitle.textContent = `About Online Tuition For ${data.name}${boardLabel}`;
                            aboutDescription.textContent = data.description || "No description available.";

                            // FAQs
                            if (data.faqs.length > 0) {
                                let faqHtml = "";
                                data.faqs.forEach(faq => {
                                    faqHtml += `<div class="accordion-item">
                                        <button class="accordion-button">${faq.question}</button>
                                        <div class="accordion-content" style="max-height:0; overflow:hidden; transition: max-height 0.3s ease;">
                                            <p>${faq.answer}</p>
                                        </div>
                                    </div>`;
                                });
                                faqAcc.innerHTML = faqHtml;
                                initAccordions();
                            } else {
                                faqAcc.innerHTML = "<p>No FAQs available.</p>";
                            }
                        })
                        .catch(err => {
                            curriculumCards.innerHTML = "<p style='color:red'>Error loading data</p>";
                            faqAcc.innerHTML = "<p style='color:red'>Error loading FAQs</p>";
                        });
                });
            });

            if (pills.length > 0) pills[0].click();
        });
    </script>



@endsection