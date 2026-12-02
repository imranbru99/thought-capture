@extends('layouts.app')

@section('title', 'Thoughtbin')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Nairobi</p>
        <h1>Thoughtbin</h1>
        <p>Thoughtbin catches a thought before you judge it, then marks it kept or released.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Thoughts</a>
        </div>
        <ul><li><strong>Thought</strong> — stored on each Thought Capture record.</li><li><strong>Kind</strong> — stored on each Thought Capture record.</li><li><strong>Kept</strong> — stored on each Thought Capture record.</li><li><strong>If released</strong> — stored on each Thought Capture record.</li></ul>
    </div>
</section>
@endsection
