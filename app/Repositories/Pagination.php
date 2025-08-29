<?php

namespace App\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class Pagination
{
    const PAGINATION = 20;
    protected array|LengthAwarePaginator $items = [];
    protected int $total = 0;
    protected int $size = 0;


    /**
     * Pagination constructor.
     *
     * @param LengthAwarePaginator $paginator
     */
    public function __construct(LengthAwarePaginator $paginator)
    {
        $this->items = $paginator;
        $this->total = $paginator->total();
        $this->size = $paginator->perPage();
    }

    /**
     * @return LengthAwarePaginator|array
     */
    public function getItems(): LengthAwarePaginator|array
    {
        return $this->items;
    }

    /**
     * @return array
     */
    public function getMeta(): array
    {
        return ['total' => $this->total, 'size' => $this->size];
    }
}
