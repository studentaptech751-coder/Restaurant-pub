<?php
declare(strict_types=1);

if (!defined('ROOT_PATH')) {
    exit;
}

function perf_lazy_loading_enabled(): bool
{
    return setting('perf_lazy_loading', '1') === '1';
}

function perf_image_optimization_enabled(): bool
{
    return setting('perf_image_optimization', '1') === '1';
}

function perf_browser_caching_enabled(): bool
{
    return setting('perf_browser_caching', '1') === '1';
}

function perf_cache_duration(): int
{
    return (int)setting('perf_cache_duration', '7');
}

function perf_minify_css_enabled(): bool
{
    return setting('perf_minify_css', '0') === '1';
}

function perf_minify_js_enabled(): bool
{
    return setting('perf_minify_js', '0') === '1';
}

function perf_compress_html_enabled(): bool
{
    return setting('perf_compress_html', '1') === '1';
}

function perf_defer_js_enabled(): bool
{
    return setting('perf_defer_js', '1') === '1';
}

function perf_async_js_enabled(): bool
{
    return setting('perf_async_js', '1') === '1';
}

function perf_preconnect_cdn_enabled(): bool
{
    return setting('perf_preconnect_cdn', '1') === '1';
}

function perf_gzip_compression_enabled(): bool
{
    return setting('perf_gzip_compression', '1') === '1';
}

function perf_query_caching_enabled(): bool
{
    return setting('perf_query_caching', '1') === '1';
}

function perf_lazy_attr(): string
{
    return perf_lazy_loading_enabled() ? ' loading="lazy"' : '';
}