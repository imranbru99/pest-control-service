@extends('layouts.app')

@section('title', 'Shieldroot Pest Control')
@section('meta_description', 'Quarterly exterior barriers, interior follow-ups, and rodent exclusion with ticketed treatments — Tampa Bay homes get scheduled protection, not one-and-done sprays.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Shieldroot<br>Pest Control</h1>
        <p>Quarterly exterior barriers, interior follow-ups, and rodent exclusion with ticketed treatments — Tampa Bay homes get scheduled protection, not one-and-done sprays.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule a pest visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See treatment programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Shieldroot offers quarterly exterior barriers, interior treatments, rodent exclusion, wasp and nest removal, termite inspections, and commercial kitchen IPM across Tampa Bay.</p>
        <div class="grid-3">
            @foreach([
                ['quarterly-barrier','Quarterly Exterior Barrier','Published perimeter protection.','https://images.unsplash.com/photo-1632935254449-e999e5f4c1c0?auto=format&fit=crop&w=1600&q=80'],
                ['rodent-exclusion','Rodent Exclusion','Seal points plus station maps.','https://images.unsplash.com/photo-1563453392212-326f5e854473?auto=format&fit=crop&w=1600&q=80'],
                ['wasp-nest-removal','Wasp / Nest Removal','Safe nest treatments when slots open.','https://images.unsplash.com/photo-1584622781867-64310d961c86?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Tampa Bay chooses Shieldroot</h2>
        <p class="lede">Technicians who map entry points, label stations, and keep every treatment on a service ticket.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Quarterly cadence</h3>
                <p>Exterior barriers renew on a published schedule with reminders.</p>
            </div>
            <div class="panel">
                <h3>Rodent exclusion</h3>
                <p>Seal points and station maps before baiting alone.</p>
            </div>
            <div class="panel">
                <h3>ERP tickets</h3>
                <p>Products used and next due dates live with the invoice.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Shieldroot ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>51</strong> Active plans</div>
                    <div class="metric"><strong>$63k</strong> Recurring MRR</div>
                    <div class="metric"><strong>17</strong> Stations mapped</div>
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
