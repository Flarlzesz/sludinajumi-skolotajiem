<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Skatu renderētājs. Skata failā pieejams $this:
 *   $this->title = '...';  $this->description = '...';  $this->script('filters');
 *   $this->layout = 'dashboard';  $this->partial('tutor-card', ['t' => $t]);
 */
final class View
{
    public string $layout = 'main';
    public ?string $title = null;
    public ?string $description = null;
    public ?string $canonical = null;
    public ?string $ogImage = null;
    public string $bodyClass = '';
    public array $scripts = [];
    public array $styles = [];
    public array $head = [];
    public array $data = [];
    public bool $noindex = false;

    public function __construct(private readonly string $view, array $data = [])
    {
        $this->data = $data;
    }

    public static function make(string $view, array $data = [], ?string $layout = null): string
    {
        $v = new self($view, $data);
        if ($layout !== null) {
            $v->layout = $layout;
        }
        return $v->render();
    }

    public function render(): string
    {
        $content = $this->capture(APP_PATH . '/Views/' . $this->view . '.php', $this->data);
        if ($this->layout === '' || $this->layout === 'none') {
            return $content;
        }
        return $this->capture(APP_PATH . '/Views/layouts/' . $this->layout . '.php', $this->data + ['content' => $content]);
    }

    public function partial(string $name, array $data = []): string
    {
        return $this->capture(APP_PATH . '/Views/partials/' . $name . '.php', $data);
    }

    public function script(string ...$names): void
    {
        foreach ($names as $n) {
            $this->scripts[$n] = $n;
        }
    }

    private function capture(string $__file, array $__data): string
    {
        if (!is_file($__file)) {
            throw new \RuntimeException("Skats nav atrasts: $__file");
        }
        extract($__data, EXTR_SKIP);
        ob_start();
        try {
            include $__file;
        } catch (\Throwable $e) {
            ob_end_clean();
            throw $e;
        }
        return (string) ob_get_clean();
    }
}
