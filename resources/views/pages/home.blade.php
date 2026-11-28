@extends('layouts.app')

@section('title', 'Baskethollow U-Pick')
@section('meta_description', 'Seasonal u-pick berries, cherries, peaches, and apples near South Haven — morning field maps, flat pricing, and ERP-tracked flats from gate to checkout.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Baskethollow<br>U-Pick</h1>
        <p>Seasonal u-pick berries, cherries, peaches, and apples near South Haven — morning field maps, flat pricing, and ERP-tracked flats from gate to checkout.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Check today\'s open rows</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View u-pick seasons</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Baskethollow runs u-pick strawberries, blueberries, cherries, peaches, apples, and group picking days across western Michigan orchards.</p>
        <div class="grid-3">
            @foreach([
                ['strawberry-u-pick','Strawberry U-Pick','June beds with morning open-row maps.','https://images.unsplash.com/photo-1601004890684-d8cbf643f5f2?auto=format&fit=crop&w=1600&q=80'],
                ['blueberry-u-pick','Blueberry U-Pick','Highbush midsummer with shade stops.','https://images.unsplash.com/photo-1498557850523-fd3d11862cc4?auto=format&fit=crop&w=1600&q=80'],
                ['apple-u-pick','Apple U-Pick','Fall varieties labeled for bake vs fresh.','https://images.unsplash.com/photo-1559181567-c3190ca9959b?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why pickers choose Baskethollow</h2>
        <p class="lede">Orchard crews who open ripe rows first, post honest conditions, and keep checkout scales calibrated.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Morning field maps</h3>
                <p>Open varieties and muddy lanes posted before you drive.</p>
            </div>
            <div class="panel">
                <h3>Flat & weight clarity</h3>
                <p>Berry flats and tree-fruit weight rules explained at the gate.</p>
            </div>
            <div class="panel">
                <h3>ERP seasons</h3>
                <p>Crop windows, containers, and group bookings stay in sync.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Baskethollow ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>7</strong> Open varieties</div>
                    <div class="metric"><strong>$88k</strong> Season pipeline</div>
                    <div class="metric"><strong>640</strong> Flats ready</div>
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
