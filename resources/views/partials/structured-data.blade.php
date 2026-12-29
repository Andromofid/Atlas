@php
    $graph = app(\App\Services\StructuredDataService::class)->graph(
        $route->getName(), $origin, $localizedUrls[app()->getLocale()],
        html_entity_decode($__env->yieldContent('title'), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
        html_entity_decode($__env->yieldContent('description'), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
        $trip, $coverUrl, $excursions ?? [],
    );
@endphp
<script type="application/ld+json">{!! json_encode($graph, JSON_HEX_TAG | JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
