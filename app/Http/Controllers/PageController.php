<?php

namespace App\Http\Controllers;

use App\Support\LocalizedUrl;
use Digbly\Core\Enums\PageStatus;
use Digbly\Core\Facades\PageTemplate;
use Digbly\Core\Models\Pages\Page;
use Digbly\Core\Support\HtmlSanitizer;
use Digbly\Core\Support\PageBlockRenderer;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;

class PageController extends FrontendController
{
    public function show(string $slug): View|RedirectResponse
    {
        $page = Page::query()
            ->with('translations')
            ->where('status', PageStatus::Published)
            ->whereHas('translations', fn (Builder $query) => $query->where('slug', $slug))
            ->firstOrFail();

        $matched = $page->translations->firstWhere('slug', $slug);
        $currentLocale = app()->getLocale();
        $current = $page->translations->firstWhere('locale', $currentLocale);

        if ($matched !== null && $matched->locale !== $currentLocale) {
            if ($current !== null && $currentLocale !== LocalizedUrl::defaultLocale()) {
                return redirect()->to(home_url($current->slug, $currentLocale), 301);
            }

            if ($current !== null && $matched->locale !== LocalizedUrl::defaultLocale()) {
                return redirect()->to(home_url($matched->slug, $matched->locale), 301);
            }
        }

        if ($matched !== null && $current !== null && $current->slug !== $slug && $currentLocale !== LocalizedUrl::defaultLocale()) {
            return redirect()->to(home_url($current->slug, $currentLocale), 301);
        }

        $translation = $current ?? $page->translations()->first();

        $template = $page->template !== null ? PageTemplate::get($page->template) : null;
        $blocks = $template !== null ? app(PageBlockRenderer::class)->payload($page) : [];

        return $this->render('frontend.pages.page', [
            'heading' => $translation?->title,
            'metaDescription' => $translation?->description,
            'content' => $translation?->content === null
                ? null
                : app(HtmlSanitizer::class)->sanitize($translation->content),
            'template' => $template !== null ? [
                'key' => $template->key,
                'label' => $template->get('label'),
                'blocks' => $template->get('blocks') ?? [],
            ] : null,
            'blocks' => $blocks,
        ]);
    }
}
