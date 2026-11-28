@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Baskethollow runs u-pick strawberries, blueberries, cherries, peaches, apples, and group picking days across western Michigan orchards.</p>
        <div class="grid-3">
            @foreach([
                ['strawberry-u-pick','Strawberry U-Pick','https://images.unsplash.com/photo-1601004890684-d8cbf643f5f2?auto=format&fit=crop&w=1600&q=80'],
                ['blueberry-u-pick','Blueberry U-Pick','https://images.unsplash.com/photo-1498557850523-fd3d11862cc4?auto=format&fit=crop&w=1600&q=80'],
                ['cherry-u-pick','Cherry U-Pick','https://images.unsplash.com/photo-1559181567-c3190ca9959b?auto=format&fit=crop&w=1600&q=80'],
                ['peach-u-pick','Peach U-Pick','https://images.unsplash.com/photo-1598514982901-ae62764f74fd?auto=format&fit=crop&w=1600&q=80'],
                ['apple-u-pick','Apple U-Pick','https://images.unsplash.com/photo-1567306226416-28f0efdc88ce?auto=format&fit=crop&w=1600&q=80'],
                ['group-picking-day','Group Picking Day','https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=1600&q=80'],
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
