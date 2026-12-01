@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Edexcelwell offers GCSE Skills Diagnostic, GCSE Math Coaching, English Language Block, Holborn Study Lab, Qualification Pathway Cohort, and Exam Officer Progress Review across London, Holborn, Bloomsbury, Camden & Central London.</p>
        <div class="grid-3">
            @foreach([
                ['gcse-skills-diagnostic','GCSE Skills Diagnostic','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
                ['gcse-math-coaching','GCSE Math Coaching','https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80'],
                ['english-language-block','English Language Block','https://images.unsplash.com/photo-1504384308090-c434fd89e95f?auto=format&fit=crop&w=1600&q=80'],
                ['holborn-study-lab','Holborn Study Lab','https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1600&q=80'],
                ['qualification-pathway-cohort','Qualification Pathway Cohort','https://images.unsplash.com/photo-1573164713704-8395c97db3c7?auto=format&fit=crop&w=1600&q=80'],
                ['exam-officer-progress-review','Exam Officer Progress Review','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
