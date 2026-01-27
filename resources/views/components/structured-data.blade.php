<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "{{ $type ?? 'WebPage' }}",
    "name": "{{ $name ?? config('app.name') }}",
    "url": "{{ $url ?? request()->url() }}",
    "description": "{{ $description ?? config('seo.defaults.description') }}",
    @if(isset($image))
    "image": "{{ $image }}",
    @endif
    @if(isset($datePublished))
    "datePublished": "{{ $datePublished }}",
    @endif
    @if(isset($dateModified))
    "dateModified": "{{ $dateModified }}",
    @endif
    "publisher": {
        "@type": "Organization",
        "name": "{{ config('app.name') }}",
        "logo": {
        "@type": "ImageObject",
        "url": "{{ asset('images/logo.png') }}"
        }
    }
}
</script>