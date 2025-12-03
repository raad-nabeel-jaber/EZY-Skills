@extends('layouts.pagenavbar')
@section('css')
<link rel="stylesheet" href="{{ asset('css/faq.css') }}">
@endsection
@section('title', 'FAQ - Frequently Asked Questions')
@section('content')
 <div class="decorative-dots">
        <div class="dot-row">
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
        </div>
        <div class="dot-row">
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
        </div>
        <div class="dot-row">
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
        </div>
        <div class="dot-row">
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
        </div>
        <div class="dot-row">
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
        </div>
    </div>

    <div class="loading-icon"></div>

    <div class="hero-section">
        <h1>Frequently Asked Questions</h1>
    </div>

    <div class="container">
        
        <div class="faq-container">
            <div class="faq-item">
                <div class="faq-question">
                    <span>Who is eligible for this program?</span>
                    <span class="faq-icon">+</span>
                </div>
                <div class="faq-answer">
                    Any Doctors/Nurses/Midwives/Nurse care, Paramedical care, Individuals, employees are eligible for this program.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>What is the duration of the program?</span>
                    <span class="faq-icon">+</span>
                </div>
                <div class="faq-answer">
                    The program duration varies depending on the course selected. Please contact us for specific details.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>Do I get the onward placement?</span>
                    <span class="faq-icon">+</span>
                </div>
                <div class="faq-answer">
                    Yes, we provide placement assistance to help you find suitable opportunities after completing the program.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>What is the basic academic percentage required to enroll for the course?</span>
                    <span class="faq-icon">+</span>
                </div>
                <div class="faq-answer">
                    The minimum academic percentage requirements depend on the specific course. Please check the course details or contact us.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>What is the execution plan of the program?</span>
                    <span class="faq-icon">+</span>
                </div>
                <div class="faq-answer">
                    Our program follows a structured curriculum with theoretical and practical components designed to maximize learning outcomes.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>Can we take this course online?</span>
                    <span class="faq-icon">+</span>
                </div>
                <div class="faq-answer">
                    Yes, we offer online course options to provide flexibility for our students.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>I am already employed, will I be eligible for the program?</span>
                    <span class="faq-icon">+</span>
                </div>
                <div class="faq-answer">
                    Yes, employed individuals are eligible and we offer flexible schedules to accommodate working professionals.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>What if I miss the session due to an emergency?</span>
                    <span class="faq-icon">+</span>
                </div>
                <div class="faq-answer">
                    We understand emergencies happen. Recorded sessions are available and makeup sessions can be arranged.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>Can we take this course online?</span>
                    <span class="faq-icon">+</span>
                </div>
                <div class="faq-answer">
                    Yes, online learning options are available for most of our courses.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>Do you provide any certificate after the program?</span>
                    <span class="faq-icon">+</span>
                </div>
                <div class="faq-answer">
                    Yes, upon successful completion of the program, you will receive a recognized certificate.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>Have suggestions for us?</span>
                    <span class="faq-icon">+</span>
                </div>
                <div class="faq-answer">
                    We welcome your feedback! Please reach out to us through our contact page with your suggestions.
                </div>
            </div>
        </div>
    </div>
    @endsection
    @section('script')
    <script>
        const faqItems = document.querySelectorAll('.faq-item');

        faqItems.forEach(item => {
            item.addEventListener('click', () => {
                const isActive = item.classList.contains('active');
                
                faqItems.forEach(i => i.classList.remove('active'));
                
                if (!isActive) {
                    item.classList.add('active');
                }
            });
        });
    </script>
@endsection