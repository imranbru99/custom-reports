@extends('layouts.app')

@section('title', 'Reportbuilder')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Edinburgh</p>
        <h1>Reportbuilder</h1>
        <p>Reportbuilder stores a report you defined: the name, the filter, and who it is for.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Custom reports</a>
        </div>
        <ul><li><strong>Report</strong> — stored on each Custom Reports record.</li><li><strong>Filter</strong> — stored on each Custom Reports record.</li><li><strong>For</strong> — stored on each Custom Reports record.</li><li><strong>Saved</strong> — stored on each Custom Reports record.</li></ul>
    </div>
</section>
@endsection
