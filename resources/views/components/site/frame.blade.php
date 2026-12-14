{{-- A real product screen in the browser frame used across the site: three dots, the page name, the screenshot. --}}
@props(['image', 'alt', 'bar', 'eager' => false, 'sizes' => '(min-width: 992px) 720px, 100vw'])
<div {{ $attributes->class(['frame']) }}><div class="frame-bar"><i></i><i></i><i></i><span>{{ $bar }}</span></div><x-site.shot :image="$image" :alt="$alt" :eager="$eager" :sizes="$sizes"/></div>
