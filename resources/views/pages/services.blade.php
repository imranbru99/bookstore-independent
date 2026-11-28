@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Boundleaf handles special orders, author events, book clubs, school bulk orders, and gift wrapping across metro Seattle.</p>
        <div class="grid-3">
            @foreach([
                ['special-order','Special Order','https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=1600&q=80'],
                ['author-event','Author Event Tickets','https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=1600&q=80'],
                ['book-club-kit','Book Club Kit','https://images.unsplash.com/photo-1495446815901-a7297e633e8d?auto=format&fit=crop&w=1600&q=80'],
                ['school-bulk','School Bulk Order','https://images.unsplash.com/photo-1456513080405-487762adb570?auto=format&fit=crop&w=1600&q=80'],
                ['gift-wrap','Gift Wrap Desk','https://images.unsplash.com/photo-1476275466078-4007374efbbe?auto=format&fit=crop&w=1600&q=80'],
                ['title-search','Title Search Help','https://images.unsplash.com/photo-1516979187457-637abb4f9353?auto=format&fit=crop&w=1600&q=80'],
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
