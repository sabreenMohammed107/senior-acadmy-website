{{-- An article's own page (/blog/slug). Its text is drawn here, on the server, so search engines read all of it. --}}
@extends('site.layout')

@include('site.partials.blog-style')

@section('content')
<main>
 <section class="phero band"><div class="wrap">
  <div class="post" style="max-width:none">
   <nav class="crumbs" aria-label="مسار الصفحة"><a href="{{ url('/') }}">الرئيسية</a>/<a href="{{ url('/blog') }}">المقالات التقنية</a>/<span>{{ $article->tag }}</span></nav>
   <h1 style="max-width:26ch">{{ $article->title }}</h1>
   <div class="meta" style="margin-top:14px"><span>{{ $article->kindLabel() }}</span>@if ($article->published_at)<time datetime="{{ $article->published_at->toDateString() }}">{{ $article->published_at->locale('ar_EG')->translatedFormat('j F Y') }}</time>@endif<span>{{ $article->read_minutes }} دقايق قراءة</span><span>فريق Senior</span></div>
  </div></div></section>
 <section class="band"><div class="wrap tlay">
  <article class="post">
   @if ($article->cover_image)
   <img class="cover" src="{{ media_url($article->cover_image) }}" alt="{{ $article->title }}" width="1200" height="630" fetchpriority="high">
   @endif
   <p class="lead">{{ $article->excerpt }}</p>
   @if (count($body['toc']) > 2)
   {{-- on a phone the contents come before the text; on a wide screen they are beside it --}}
   <details class="toc toc-m"><summary>في المقال ده</summary><ol>@foreach ($body['toc'] as $h)<li><a href="#{{ $h['id'] }}">{{ $h['text'] }}</a></li>@endforeach</ol></details>
   @endif
   <div class="md">{!! $body['html'] !!}</div>
   <div class="panel" style="background:var(--soft);display:flex;gap:16px;align-items:center;flex-wrap:wrap;margin-top:34px"><div style="flex:1;min-width:220px"><b style="font-size:18px">عايز تتعلم ده عملي مع منتور؟</b><p style="font-size:16px;margin:4px 0 0">دبلومة DevOps Engineer من Senior Academy: من Linux لحد Kubernetes و GitOps، بمشاريع حقيقية.</p></div><a class="btn btn-red" href="{{ url('/courses/devops-diploma') }}">تفاصيل دبلومة DevOps</a></div>
  </article>
  <aside class="sticky">
   @if (count($body['toc']) > 2)
   <nav class="toc toc-s" aria-label="محتويات المقال"><b>في المقال ده</b><ol>@foreach ($body['toc'] as $h)<li><a href="#{{ $h['id'] }}">{{ $h['text'] }}</a></li>@endforeach</ol></nav>
   @endif
   <div id="side1"></div>
  </aside>
 </div></section>
 @if ($more->isNotEmpty())
 <section class="band soft"><div class="wrap"><div class="sec-head"><h2>كمّل قراءة</h2><a class="btn btn-ghost" href="{{ url('/blog') }}">كل المقالات</a></div><div class="more3">
  @foreach ($more as $a)
   @include('site.partials.article-card', ['a' => $a])
  @endforeach
 </div></div></section>
 @endif
</main>
@endsection

@push('scripts')
@verbatim
<script>
{
const side = document.querySelector('#side1');
side.innerHTML = UI.coursesBox(); UI.wirePlayer(side);
document.querySelectorAll('.post pre').forEach(pre => {
  const b = document.createElement('button');
  b.className = 'cp'; b.type = 'button'; b.textContent = 'نسخ';
  b.onclick = () => navigator.clipboard.writeText(pre.querySelector('code').textContent).then(() => { b.textContent = 'اتنسخ'; setTimeout(() => b.textContent = 'نسخ', 1600); });
  pre.append(b);
});
}
</script>
@endverbatim
@endpush
