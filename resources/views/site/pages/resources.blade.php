@extends('layouts.site')
@section('title', __('Resources'))
@section('description', __('Short, practical guides on speed to lead, enquiry scoring and signing webhooks. No gated downloads and no email wall.'))

@section('content')
@php($lead = $articles[0])
@php($rest = array_slice($articles, 1))
@include('site.partials.page-hero', [
    'label' => __('Resources'),
    'title' => __('Guides written to be useful on their own'),
    'lede' => __('No gated downloads and no email wall. A few short pieces on the problems HizFlow is built around.'),
    'ctas' => false,
])

<section class="section">
    <div class="wrap">
        <a class="feature-article pv-reveal" href="{{ route('site.article', $lead['slug']) }}" style="text-decoration:none">
            <div>
                <p class="label">{{ __('Start here · :minutes min read', ['minutes' => $lead['minutes']]) }}</p>
                <h2 style="margin-top:0.875rem;color:var(--ink)">{{ __($lead['title']) }}</h2>
            </div>
            <div>
                <p class="lede">{{ __($lead['summary']) }}</p>
                <span class="hz-link">{{ __('Read the guide') }}</span>
            </div>
        </a>

        <div class="split-head pv-reveal" style="margin-top:clamp(3.5rem,7vw,5rem)">
            <div><p class="label">{{ __('Library') }}</p><h2 class="h3" style="margin-top:0.75rem">{{ __('All guides') }}</h2></div>
        </div>
        <div class="article-grid pv-reveal">
            @foreach($articles as $a)
                <a class="article-card" href="{{ route('site.article', $a['slug']) }}">
                    <span class="meta">{{ __(':minutes min read', ['minutes' => $a['minutes']]) }}</span>
                    <h3>{{ __($a['title']) }}</h3>
                    <p>{{ __($a['summary']) }}</p>
                    <span class="hz-link">{{ __('Read the guide') }}</span>
                </a>
            @endforeach
        </div>
        <p class="fine" style="margin-top:2rem">{{ __('This is the whole library today. We add a guide when we have something worth saying, not to fill a page.') }}</p>
    </div>
</section>
@include('site.partials.closing')
@endsection
