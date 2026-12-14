@extends('layouts.site')
@section('title', __($article['title']))
@section('description', __($article['summary']))

@section('head')
<script type="application/ld+json">{!! \App\Site\StructuredData::article($article) !!}</script>
@endsection

@section('content')
@php($signup = config('hizflow.signup_enabled') && ! config('hizflow.public_demo'))
@php($others = collect(config('site.resources'))->where('slug', '!=', $article['slug'])->take(3))
<article>
    <header class="article-head">
        <div class="wrap">
            <div class="inner">
                <p class="label"><a href="{{ route('site.resources') }}" style="color:inherit">{{ __('Resources') }}</a></p>
                <h1>{{ __($article['title']) }}</h1>
                <p class="meta">{{ __(':minutes min read', ['minutes' => $article['minutes']]) }} · {{ __($article['summary']) }}</p>
            </div>
        </div>
    </header>
    <div class="wrap">
        <div class="article-body">
            <div class="prose">
                @yield('body')
            </div>
            <aside class="article-aside" aria-label="{{ __('Try it') }}">
                <h2>{{ __('Want to try this on your own leads?') }}</h2>
                <p>{{ __('HizFlow gives each new enquiry to the right person with a time to reply.') }}</p>
                <a class="btn btn-primary" style="width:100%" href="{{ $signup ? route('register') : route('site.contact', ['interest' => 'demo']) }}">{{ $signup ? __('Start free trial') : __('Book a walkthrough') }}</a>
                <p class="fine" style="margin:0.875rem 0 0"><a href="{{ route('site.pricing') }}">{{ __('See how the free trial works') }}</a></p>
            </aside>
        </div>
    </div>
</article>

@if($others->isNotEmpty())
<section class="section on-tint">
    <div class="wrap">
        <div class="split-head"><h2 class="h3">{{ __('More guides') }}</h2><a class="hz-link" href="{{ route('site.resources') }}">{{ __('All guides') }}</a></div>
        <div class="article-grid">
            @foreach($others as $a)
                <a class="article-card" href="{{ route('site.article', $a['slug']) }}">
                    <span class="meta">{{ __(':minutes min read', ['minutes' => $a['minutes']]) }}</span>
                    <h3>{{ __($a['title']) }}</h3>
                    <p>{{ __($a['summary']) }}</p>
                    <span class="hz-link">{{ __('Read the guide') }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
