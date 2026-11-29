@extends('layouts.app')

@section('title', 'Stupawake Sacred Paths')
@section('meta_description', 'Berkeley Buddhist pilgrimages with stupa boards, teacher windows, and temple holds on one chart - not a sangha flyer that loses the next retreat stop.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Stupawake<br>Sacred Paths</h1>
        <p>Berkeley Buddhist pilgrimages with stupa boards, teacher windows, and temple holds on one chart - not a sangha flyer that loses the next retreat stop.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a pilgrimage</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse temple services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Stupawake provides stupa briefs, teacher-match desks, temple stacks, kit routing, lodging logistics, and journey-week support across Berkeley Buddhist pilgrimage corridors.</p>
        <div class="grid-3">
            @foreach([
                ['stupa-brief','Stupa Brief','Sites and dates captured first.','https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=1600&q=80'],
                ['teacher-match-desk','Teacher Match Desk','Temple notes before tickets.','https://images.unsplash.com/photo-1470071459601-9b1fc9afed56?auto=format&fit=crop&w=1600&q=80'],
                ['temple-stack','Temple Stack','Temples through last stop.','https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Berkeley practitioners choose Stupawake</h2>
        <p class="lede">A Buddhist pilgrimage tour operator that treats stupa briefs, teacher desks, and temple logistics as one continuum practitioners can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Stupa boards that stick</h3>
                <p>Stops and teacher notes live with the journey.</p>
            </div>
            <div class="panel">
                <h3>Teacher windows that do not drift</h3>
                <p>Temple holds sit beside lodging maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run pilgrimage ops</h3>
                <p>Journeys, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Stupawake ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>24</strong> Pilgrimages in pipeline</div>
                    <div class="metric"><strong>$410k</strong> Booking pipeline</div>
                    <div class="metric"><strong>9</strong> Open brief slots</div>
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
