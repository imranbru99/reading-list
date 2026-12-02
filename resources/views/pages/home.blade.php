@extends('layouts.app')

@section('title', 'Nextbook')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Edinburgh</p>
        <h1>Nextbook</h1>
        <p>Nextbook is a book you have not opened, who suggested it, and how badly you want it.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">To read</a>
        </div>
        <ul><li><strong>Book</strong> — stored on each Reading List record.</li><li><strong>Suggested by</strong> — stored on each Reading List record.</li><li><strong>Want</strong> — stored on each Reading List record.</li><li><strong>Note</strong> — stored on each Reading List record.</li></ul>
    </div>
</section>
@endsection
