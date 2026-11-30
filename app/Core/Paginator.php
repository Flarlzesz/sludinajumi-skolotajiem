<?php
declare(strict_types=1);

namespace App\Core;

final class Paginator
{
    public readonly int $pages;
    public readonly int $offset;

    public function __construct(public readonly int $total, public readonly int $perPage, public readonly int $page)
    {
        $this->pages = max(1, (int) ceil($total / max(1, $perPage)));
        $this->offset = ($this->clampedPage() - 1) * $perPage;
    }

    public function clampedPage(): int
    {
        return max(1, min($this->page, $this->pages));
    }

    /** Lapu numuri ar "…" (null) starp tiem: 1 … 4 5 6 … 22 */
    public function window(): array
    {
        $p = $this->clampedPage();
        $out = [];
        for ($i = 1; $i <= $this->pages; $i++) {
            if ($i === 1 || $i === $this->pages || abs($i - $p) <= 1) {
                $out[] = $i;
            } elseif (end($out) !== null) {
                $out[] = null;
            }
        }
        return $out;
    }

    public function url(int $page): string
    {
        $q = Request::current()->query();
        unset($q['lapa']);
        if ($page > 1) {
            $q['lapa'] = $page;
        }
        return Request::current()->path . ($q ? '?' . build_query($q) : '');
    }
}
