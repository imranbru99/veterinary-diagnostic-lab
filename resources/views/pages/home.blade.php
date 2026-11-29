@extends('layouts.app')

@section('title', 'Pathlane Vet Diagnostics')
@section('meta_description', 'Boston veterinary reference lab with accession notes, panel TAT, and courier boards on one chart - not a fax report that loses the next add-on test.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Pathlane<br>Vet Diagnostics</h1>
        <p>Boston veterinary reference lab with accession notes, panel TAT, and courier boards on one chart - not a fax report that loses the next add-on test.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a lab pickup</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse lab panels</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pathlane provides chemistry panels, hematology, cytology, histopathology, STAT pathways, and clinic courier logistics across Metro Massachusetts.</p>
        <div class="grid-3">
            @foreach([
                ['chemistry-panel','Chemistry Panel','Organ chemistry with TAT windows.','https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1600&q=80'],
                ['stat-pathway','STAT Pathway','Same-day critical alerts.','https://images.unsplash.com/photo-1582719471384-894fbb16e074?auto=format&fit=crop&w=1600&q=80'],
                ['courier-pickup','Courier Pickup','Route stops with custody notes.','https://images.unsplash.com/photo-1581594693702-fbdc51b2763b?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Metro Mass chooses Pathlane</h2>
        <p class="lede">A diagnostic lab that treats accessions, panels, and courier routes as one continuum clinics can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Accession boards that stick</h3>
                <p>Draw notes and panel codes live with the sample.</p>
            </div>
            <div class="panel">
                <h3>TAT windows that do not drift</h3>
                <p>STAT and routine dates sit beside the report.</p>
            </div>
            <div class="panel">
                <h3>ERP-run lab ops</h3>
                <p>Courier, inventory, invoices, and report alerts stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Pathlane ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>420</strong> Accessions this week</div>
                    <div class="metric"><strong>$142k</strong> Panel pipeline</div>
                    <div class="metric"><strong>28</strong> Courier stops today</div>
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
