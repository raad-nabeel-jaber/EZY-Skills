@extends('layouts.pagenavbar')

@section('content')

    <div class="container">
        <div class="left-content">
            <h1>Skill Your Way<br>Up To Success<br>With Us</h1>
            <p class="subtitle">Get the skills you need for the future of work.</p>
            
            <div class="search-box">
                <input type="text" placeholder="Search the course you want">
                <button>Search</button>
            </div>

            <div class="tags-container">
                <div class="tag orange">Cloud Computing</div>
                <div class="tag gray">Cyber Security</div>
                <div class="tag gray">DevOps</div>
                <div class="tag gray">Data Science</div>
                <div class="tag gray">Software Testing</div>
            </div>
        </div>

        <div class="right-visuals">
            <div class="ring-orange"></div>
            <div class="circle-blue"></div>

            <div class="image-placeholder-area">
                <span>
                    <img src="img/home/pretty-woman.png" class="img1" alt="image">
                </span>
            </div>

<div class="card-container">
        <div class="badge">Best seller</div>

        <div class="list-item">
            <div class="icon-box blue-bg">
                <i class="fa-solid fa-chart-simple"></i> 
            </div>
            <div class="content">
                <h3>Data Analyst</h3>
                <div class="reviews">
                    <i class="fa-regular fa-star"></i>
                    <span>2145 Reviews</span>
                </div>
            </div>
        </div>

        <div class="list-item">
            <div class="icon-box orange-bg">
                <i class="fa-solid fa-paintbrush"></i>
            </div>
            <div class="content">
                <h3>Website Design</h3>
                <div class="reviews">
                    <i class="fa-regular fa-star"></i>
                    <span>2145 Reviews</span>
                </div>
            </div>
        </div>
    </div>
        </div>
    </div>

    <div class="container">
    <div class="main-container">
        <div class="left-content">
            <h1>
                <span class="text-dark">World’s<br>First AI Based</span>
                <span class="text-orange">Online Learning Platform</span>
            </h1>
            
            <div class="dots-decoration">
                <div class="dot-dec"></div><div class="dot-dec"></div><div class="dot-dec"></div><div class="dot-dec"></div>
                <div class="dot-dec"></div><div class="dot-dec"></div><div class="dot-dec"></div><div class="dot-dec"></div>
                <div class="dot-dec"></div><div class="dot-dec"></div><div class="dot-dec"></div><div class="dot-dec"></div>
                <div class="dot-dec"></div><div class="dot-dec"></div><div class="dot-dec"></div><div class="dot-dec"></div>
                 <div class="dot-dec"></div><div class="dot-dec"></div><div class="dot-dec"></div><div class="dot-dec"></div>
            </div>
        </div>

        <div class="right-slideshow">
            <div class="card-frame">
                
                <div class="slides-wrapper">
                    <div class="slide active">
                        <img src="img/home/slider1.png" alt="Slide 1">
                    </div>
                    <div class="slide">
                        <img src="img/home/slider2.png" alt="Slide 2">
                    </div>
                    <div class="slide">
                        <img src="img/home/slider3.png" alt="Slide 3">
                    </div>
                    <div class="slide">
                        <img src="img/home/slider4.png" alt="Slide 4">
                    </div>
                </div>
            </div>
            
            <div class="indicators">
                <div class="indicator-dot active"></div>
                <div class="indicator-dot"></div>
                <div class="indicator-dot"></div>
                <div class="indicator-dot"></div>
            </div>
        </div>
    </div>
    </div>


    <!-- Skill Development Section -->
       <section class="skill-section" id="skill-development">
        <div class="skill-container">
            <div class="skill-content-wrapper">
                <div class="skill-left-section">
                    <div class="skill-header-tag">WHO CAN JOIN</div>
                    <h2 class="skill-main-title">Skill Development Schemes For All</h2>
                    
                    <div class="skill-options-grid">
                        <div class="skill-option-card">
                            <div class="skill-option-header">
                                <div class="skill-option-number">01</div>
                                <div class="skill-icon-box">
                                    <img src="img/home/skill1.png" alt="icon" class="university-icon">
                                </div>
                            </div>
                            <div class="skill-option-title">Colleges/Universities</div>
                        </div>

                        <div class="skill-option-card">
                            <div class="skill-option-header">
                                <div class="skill-option-number">02</div>
                                <div class="skill-icon-box">
                                    <img src="img/home/skill2.png" alt="icon" class="individual-icon">
                                </div>
                            </div>
                            <div class="skill-option-title">Individuals/Working<br>Professionals</div>
                        </div>

                        <div class="skill-option-card">
                            <div class="skill-option-header">
                                <div class="skill-option-number">03</div>
                                <div class="skill-icon-box">
                                    <img src="img/home/skill3.png" alt="icon" class="startup-icon">
                                </div>
                            </div>
                            <div class="skill-option-title">Startups</div>
                        </div>

                        <div class="skill-option-card">
                            <div class="skill-option-header">
                                <div class="skill-option-number">04</div>
                                <div class="skill-icon-box">
                                    <img src="img/home/skill4.png" alt="icon" class="corporate-icon">
                                </div>
                            </div>
                            <div class="skill-option-title">Corporates</div>
                        </div>
                    </div>
                </div>

                <div class="skill-right-section">
                    <div class="skill-illustration-container">
                        <img src="img/home/skill-image.png" alt="Skill Development Illustration" class="skill-illustration-image">

                    </div>
                </div>
            </div>
        </div>
    </section>

 <section class="works-section" id="how-it-works">
        <div class="works-container">
            <!-- Decorative Circle -->
            <div class="riing-orange"></div>

            <!-- Header -->
            <div class="works-header">
                <h2 class="works-title">How It Works</h2>
            </div>

            <!-- Main Content Box -->
            <div class="works-main-box">
                <div class="works-image-container">
                    
                    <img src="img/home/work-image.png" alt="How It Works Process" class="works-main-image">
                </div>

                <!-- Decorative Dots -->
                <div class="works-decorative-dots">
                    <span></span><span></span><span></span><span></span>
                    <span></span><span></span><span></span><span></span>
                    <span></span><span></span><span></span><span></span>
                </div>
            </div>
        </div>
    </section>


    <section>

                <div class="header">
            <h1>
                <span class="courses">Courses</span>
                <span class="list">List</span>
            </h1>
        </div>
<div class="courses-grid">
            @foreach ($courses->take(8) as $course)
            <div class="course-card" data-id="{{ $course->id }}" data-status="{{ $course->status }}">
                <div class="course-header">
                    <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->name }}" class="course-image">
                </div>
                <div class="course-body">
                    <h3 class="course-title">{{ $course->name }}</h3>
                    <p class="course-description">{{ $course->description }}</p>
                    <div class="course-actions">
                        <button class="btn-action">📄 Live Demo</button>
                        <button class="btn-action">📧 Enroll Now</button>
                    </div>
                    <button class="btn-download">
                        <span>☁️</span>
                        Download Curriculum
                    </button>
                </div>
            </div>
            @endforeach
        </div>

        <div class="view-all-courses-wrap" style="text-align:center; margin-top:18px;">
            <a href="{{ route('courses') }}" class="view-courses-btn">View All Courses</a>
        </div>
    </div>

    </section>

     <section class="achievements-section" id="achievements">
        <div class="achievements-container">
            <!-- Title -->
            <h2 class="achievements-title">Our <span>Achievements</span></h2>

            <!-- Content -->
            <div class="achievements-content">
                <!-- Left Side - Illustration -->
                <div class="achievements-left">
                    <img src="img/home/achiev-image.png" alt="Achievements" class="achievements-illustration">
                </div>

                <!-- Right Side - Stats Cards -->
                <div class="achievements-right">
                    <!-- Card 1: Students Trained -->
                    <div class="achievement-card">
                        <div class="achievement-number">100</div>
                        <div class="achievement-icon-text">
                            <div class="achievement-icon">
                            <img src="img/home/achive2.svg" alt="">
                            </div>
                            <div class="achievement-text">Students<br>Trained</div>
                        </div>
                    </div>

                    <!-- Card 2: Courses Available -->
                    <div class="achievement-card">
                        <div class="achievement-number">50</div>
                        <div class="achievement-icon-text">
                            <div class="achievement-icon">
                            <img src="img/home/achirv1.svg" alt="">
                            </div>
                            <div class="achievement-text">Courses<br>Available</div>
                        </div>
                    </div>

                    <!-- Card 3: Students Secured Jobs (Large) -->
                    <div class="achievement-card achievement-card-large">
                        <div class="achievement-content">
                            <div class="achievement-number">70%</div>
                            <div class="achievement-text">Students Secured<br>Jobs in Level 1<br>Companies</div>
                        </div>
                    </div>

                    <!-- Decorative Dots -->
                    <div class="achievements-decorative-dots">
                        <span></span><span></span><span></span><span></span><span></span><span></span>
                        <span></span><span></span><span></span><span></span><span></span><span></span>
                        <span></span><span></span><span></span><span></span><span></span><span></span>
                        <span></span><span></span><span></span><span></span><span></span><span></span>
                        <span></span><span></span><span></span><span></span><span></span><span></span>
                        <span></span><span></span><span></span><span></span><span></span><span></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

     <section class="mentors-section" id="mentors">
        <div class="mentors-container">
            <!-- Title -->
            <h2 class="mentors-title">
                <span class="mentors-title-line1">Meet Our Professional</span>
                <span class="mentors-title-line2">Mentors & Trainers</span>
            </h2>

            <!-- Content -->
            <div class="mentors-content">
                <!-- Decorative Circle -->
                <div class="mentors-decorative-circle"></div>

                <!-- Mentors Grid -->
                <div class="mentors-grid">
                    <!-- Mentor Card 1: Sandeep -->
                    <div class="mentor-card">
                        <div class="mentor-badge">
                            <svg viewBox="0 0 24 24">
                                <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/>
                            </svg>
                            BEST TRAINER
                        </div>

                        <div class="mentor-header">
                            <div class="mentor-avatar">
                                <img src="img/home/meet1.png" alt="Sandeep">
                            </div>

                            <div class="mentor-info">
                                <h3 class="mentor-name">Sandeep</h3>
                                <div class="mentor-specialty">.Net & Azure</div>

                                <div class="mentor-rating">
                                    <div class="mentor-stars">
                                        <svg class="star-filled" viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                                        <svg class="star-filled" viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                                        <svg class="star-filled" viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                                        <svg class="star-filled" viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                                        <svg class="star-empty" viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                                    </div>
                                    <span class="mentor-reviews">72 Reviews</span>
                                </div>

                                <div class="mentor-stats">
                                    <div class="mentor-stat">
                                        <svg viewBox="0 0 24 24" stroke-width="2">
                                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                            <line x1="16" y1="2" x2="16" y2="6"></line>
                                            <line x1="8" y1="2" x2="8" y2="6"></line>
                                            <line x1="3" y1="10" x2="21" y2="10"></line>
                                        </svg>
                                        39 Modules
                                    </div>
                                    <div class="mentor-stat">
                                        <svg viewBox="0 0 24 24" stroke-width="2">
                                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="9" cy="7" r="4"></circle>
                                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                        </svg>
                                        375 Students
                                    </div>
                                </div>
                            </div>
                        </div>

                        <p class="mentor-description">
                            Sandeep is a Software Developer who expertised in .NET & Azure for more than 24 years and training 100's of students to accomplish their goals & dreams.
                        </p>
                    </div>

                    <!-- Mentor Card 2: Sudhansu -->
                    <div class="mentor-card">
                        <div class="mentor-header">
                            <div class="mentor-avatar">
                                <img src="img/home/meet2.png" alt="Sudhansu">
                            </div>

                            <div class="mentor-info">
                                <h3 class="mentor-name">Sudhansu</h3>
                                <div class="mentor-specialty">Cloud & Cyber Security, Forensic</div>

                                <div class="mentor-rating">
                                    <div class="mentor-stars">
                                        <svg class="star-filled" viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                                        <svg class="star-filled" viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                                        <svg class="star-filled" viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                                        <svg class="star-filled" viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                                        <svg class="star-empty" viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                                    </div>
                                    <span class="mentor-reviews">38 Reviews</span>
                                </div>

                                <div class="mentor-stats">
                                    <div class="mentor-stat">
                                        <svg viewBox="0 0 24 24" stroke-width="2">
                                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                            <line x1="16" y1="2" x2="16" y2="6"></line>
                                            <line x1="8" y1="2" x2="8" y2="6"></line>
                                            <line x1="3" y1="10" x2="21" y2="10"></line>
                                        </svg>
                                        27 Modules
                                    </div>
                                    <div class="mentor-stat">
                                        <svg viewBox="0 0 24 24" stroke-width="2">
                                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="9" cy="7" r="4"></circle>
                                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                        </svg>
                                        169 Students
                                    </div>
                                </div>
                            </div>
                        </div>

                        <p class="mentor-description">
                            Sudhansu is a Software Developer who expertised in Cloud security, Cyber Security, Data Center & Forensic for more than 22 years and training 100's of students to accomplish their goals & dreams.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="certifications-section" id="certifications">
        <div class="certifications-container">
            <!-- Title -->
            <h2 class="certifications-title">
                <span class="certifications-title-text">Our </span>
                <span class="certifications-title-highlight">Certifications</span>
            </h2>

            <!-- Certifications Grid -->
            <div class="certifications-grid">
                <div class="certification-item">
                    <img src="img/home/ios1.png" alt="ISO 27001 Certified">
                </div>
                <div class="certification-item">
                    <img src="img/home/ios2.png" alt="ISO 9001 Certified">
                </div>
                <div class="certification-item">
                    <img src="img/home/ios3.png" alt="ISO 20000-1 Certified">
                </div>
                <div class="certification-item">
                    <img src="img/home/ios4.png" alt="ISO 29993 Certified">
                </div>
            </div>
        </div>
    </section>

    <!-- Collaborations Section -->
    <section class="collaborations-section" id="collaborations">
        <div class="certifications-container">
            <!-- Decorative Dots -->
            <div class="collaborations-decorative-dots">
                <span></span><span></span><span></span><span></span>
                <span></span><span></span><span></span><span></span>
                <span></span><span></span><span></span><span></span>
            </div>

            <!-- Title -->
            <h2 class="collaborations-title">
                <span class="collaborations-title-text">Our </span>
                <span class="collaborations-title-highlight">Collaborations</span>
            </h2>

            <!-- Collaborations Grid -->
            <div class="collaborations-grid">
                <img src="img/home/collaborations.png" alt="Collaboration 1" class="collaboration-logo">
                
            </div>
        </div>
    </section>
@endsection

@section('script')
    <script>
// نختار جميع الشرائح وجميع نقاط المؤشر
        const slides = document.querySelectorAll('.slide');
        const dots = document.querySelectorAll('.indicator-dot');
        let currentSlide = 0;
        const slideInterval = 3000; // المدة بالمللي ثانية (3000 = 3 ثواني)

        function nextSlide() {
            // 1. إزالة كلاس النشاط من الشريحة والنقطة الحالية
            slides[currentSlide].classList.remove('active');
            dots[currentSlide].classList.remove('active');

            // 2. الانتقال للشريحة التالية (إذا وصلنا للأخيرة نعود للأولى)
            currentSlide = (currentSlide + 1) % slides.length;

            // 3. إضافة كلاس النشاط للشريحة والنقطة الجديدة
            slides[currentSlide].classList.add('active');
            dots[currentSlide].classList.add('active');
        }

        // تشغيل الدالة كل 3 ثواني
        setInterval(nextSlide, slideInterval);
    </script>
@endsection