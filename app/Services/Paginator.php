<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Простой пагинатор: общее число записей, текущая страница, per_page.
 */
class Paginator
{
    public function __construct(
        private int $total,
        private int $currentPage,
        private int $perPage
    ) {}

    public function total(): int
    {
        return $this->total;
    }

    public function currentPage(): int
    {
        return $this->currentPage;
    }

    public function perPage(): int
    {
        return $this->perPage;
    }

    public function totalPages(): int
    {
        if ($this->perPage <= 0) {
            return 0;
        }
        return (int) ceil($this->total / $this->perPage);
    }

    public function offset(): int
    {
        return max(0, ($this->currentPage - 1) * $this->perPage);
    }

    public function hasPrev(): bool
    {
        return $this->currentPage > 1;
    }

    public function hasNext(): bool
    {
        return $this->currentPage < $this->totalPages();
    }

    public function prevPage(): int
    {
        return max(1, $this->currentPage - 1);
    }

    public function nextPage(): int
    {
        return min($this->totalPages(), $this->currentPage + 1);
    }
}
