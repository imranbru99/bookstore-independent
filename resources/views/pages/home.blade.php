@extends('layouts.app')

@section('title', 'Boundleaf Books')
@section('meta_description', 'Staff picks, author nights, and special orders for Seattle readers — an independent bookstore that tracks titles, holds, and event tickets without losing the plot.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Boundleaf<br>Books</h1>
        <p>Staff picks, author nights, and special orders for Seattle readers — an independent bookstore that tracks titles, holds, and event tickets without losing the plot.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Place a special order</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore bookstore services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Boundleaf handles special orders, author events, book clubs, school bulk orders, and gift wrapping across metro Seattle.</p>
        <div class="grid-3">
            @foreach([
                ['special-order','Special Order','Titles tracked to your hold.','https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=1600&q=80'],
                ['author-event','Author Events','Readings with seat counts.','https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=1600&q=80'],
                ['school-bulk','School Orders','Classroom sets, invoiced cleanly.','https://images.unsplash.com/photo-1495446815901-a7297e633e8d?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Seattle reads Boundleaf</h2>
        <p class="lede">Booksellers who treat holds, events, and school orders as part of the craft — not a sticky-note graveyard.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Staff-led shelves</h3>
                <p>Picks with notes you can trust, not algorithm noise.</p>
            </div>
            <div class="panel">
                <h3>Events with seats</h3>
                <p>Author nights ticketed and inventoried cleanly.</p>
            </div>
            <div class="panel">
                <h3>ERP-run counter</h3>
                <p>Special orders, schools, and invoices stay in one stack.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Boundleaf ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>8.2k</strong> Titles</div>
                    <div class="metric"><strong>$19k</strong> Pipeline</div>
                    <div class="metric"><strong>6</strong> Events</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
