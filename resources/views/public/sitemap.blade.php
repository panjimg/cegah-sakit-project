{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @foreach ([
        route('home'),
        route('diseases.index'),
        route('articles.index'),
        route('quizzes.index'),
        route('tools.bmi'),
        route('tools.immunization'),
        route('pages.about'),
        route('pages.contact'),
        route('pages.disclaimer'),
    ] as $location)
        <url><loc>{{ $location }}</loc></url>
    @endforeach
    @foreach ($diseases as $disease)
        <url><loc>{{ route('diseases.show', $disease->slug) }}</loc><lastmod>{{ $disease->updated_at->toAtomString() }}</lastmod></url>
    @endforeach
    @foreach ($articles as $article)
        <url><loc>{{ route('articles.show', $article->slug) }}</loc><lastmod>{{ $article->updated_at->toAtomString() }}</lastmod></url>
    @endforeach
</urlset>
