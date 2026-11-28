@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Shieldroot offers quarterly exterior barriers, interior treatments, rodent exclusion, wasp and nest removal, termite inspections, and commercial kitchen IPM across Tampa Bay.</p>
        <div class="grid-3">
            @foreach([
                ['quarterly-barrier','Quarterly Exterior Barrier','https://images.unsplash.com/photo-1632935254449-e999e5f4c1c0?auto=format&fit=crop&w=1600&q=80'],
                ['interior-treatment','Interior Treatment','https://images.unsplash.com/photo-1563453392212-326f5e854473?auto=format&fit=crop&w=1600&q=80'],
                ['rodent-exclusion','Rodent Exclusion','https://images.unsplash.com/photo-1584622781867-64310d961c86?auto=format&fit=crop&w=1600&q=80'],
                ['wasp-nest-removal','Wasp / Nest Removal','https://images.unsplash.com/photo-1600585154526-990dced4db0d?auto=format&fit=crop&w=1600&q=80'],
                ['termite-inspection','Termite Inspection','https://images.unsplash.com/photo-1556912173-46c336c7fd55?auto=format&fit=crop&w=1600&q=80'],
                ['commercial-kitchen-ipm','Commercial Kitchen IPM','https://images.unsplash.com/photo-1556911220-bff31c5750ea?auto=format&fit=crop&w=1600&q=80'],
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
