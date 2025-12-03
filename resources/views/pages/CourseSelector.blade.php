@extends('layouts.pagenavbar')

@section('css')
<link rel="stylesheet" href="{{ asset('css/select.css') }}">
@endsection
@section('title', 'Select a Course')
@section('content')
<div class="container">
        <h1 class="main-title">Choose The <span>Course</span></h1>

        <div class="content-grid">
            
            <div class="selection-card">
                <h2>Ok, Let me help you</h2>
                
                <div class="buttons-wrapper">
                    <a href="{{ route('courses') }}"><div class="choice-btn btn-filled">
                        Discover<br>Course
                    </div></a>

                    <a href="{{ route('chat') }}"><div class="choice-btn btn-outlined">
                        Chat<br>Bot
                    </div></a>
                </div>
            </div>

            <div class="illustration-container">
                <img src="img/course/Group.png" alt="Student Learning Illustration">
                
                </div>

        </div>
    </div>
@endsection

@section('script')

@endsection