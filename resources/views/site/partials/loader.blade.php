{{-- Drawn with the page (not by app.js) so the half-built page never shows while the rest of the HTML and app.js load.
     First visit in a browser session: the branded loader. Later pages: html.boot-fast (set in the layout's <head><meta charset="utf-8">) shows only a plain cover.
     app.js (shell) fades it out once the header and page widgets are built. --}}
@php $lem = 'M100,50 C125,16 178,16 178,50 C178,84 125,84 100,50 C75,16 22,16 22,50 C22,84 75,84 100,50 Z'; @endphp
<div class="loader" id="loader"><div class="loader-in">
<svg class="inf big" viewBox="0 0 200 100" aria-hidden="true">
 <defs><linearGradient id="ig-loader" gradientUnits="userSpaceOnUse" x1="0" y1="0" x2="200" y2="0" spreadMethod="repeat">
  <stop offset="0" stop-color="#A50000"/><stop offset=".3" stop-color="#ff3d3d"/><stop offset=".5" stop-color="#ffffff"/><stop offset=".7" stop-color="#ff3d3d"/><stop offset="1" stop-color="#A50000"/>
  <animateTransform attributeName="gradientTransform" type="translate" from="0 0" to="200 0" dur="1.6s" repeatCount="indefinite"/></linearGradient></defs>
 <path d="{{ $lem }}" fill="none" stroke="currentColor" stroke-opacity=".14" stroke-width="9" stroke-linecap="round"/>
 <path class="run1" d="{{ $lem }}" pathLength="100" fill="none" stroke="url(#ig-loader)" stroke-width="9" stroke-linecap="round"/>
 <path class="run2" d="{{ $lem }}" pathLength="100" fill="none" stroke="url(#ig-loader)" stroke-width="9" stroke-linecap="round" stroke-opacity=".55"/>
</svg>
<img class="lg-d" src="{{ media_url(setting('general.logo_white')) }}" alt="{{ setting('general.site_name', 'Senior Academy') }}"><img class="lg-l" src="{{ media_url(setting('general.logo_dark')) }}" alt="{{ setting('general.site_name', 'Senior Academy') }}">
<span>{{ setting('general.tagline') }}</span>
</div></div>
