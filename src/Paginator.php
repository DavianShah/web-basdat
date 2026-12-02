<?php

/**
 * Paginasi sisi server berbasis parameter GET (?page=N).
 */
final class Paginator
{
    public const PER_PAGE = 10;

    public readonly int $page;
    public readonly int $total;
    public readonly int $totalPages;
    /** @var array<int, array<string, mixed>> */
    public readonly array $rows;

    /**
     * @param array<int, array<string, mixed>> $allRows Baris yang sudah difilter/dicari.
     */
    public function __construct(array $allRows, int $page)
    {
        $this->total = count($allRows);
        $this->totalPages = max(1, (int) ceil($this->total / self::PER_PAGE));
        $this->page = min(max(1, $page), $this->totalPages);
        $offset = ($this->page - 1) * self::PER_PAGE;
        $this->rows = array_slice($allRows, $offset, self::PER_PAGE);
    }

    /** Kueri URL halaman ini dengan nomor halaman baru, mempertahankan filter. */
    public function urlFor(int $page): string
    {
        $params = $_GET;
        $params['page'] = $page;
        $qs = http_build_query($params);
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
        return $path . ($qs !== '' ? '?' . $qs : '');
    }

    /** Partial paginasi: sebelumnya/berikutnya + "Halaman X dari Y". */
    public function render(): string
    {
        if ($this->totalPages <= 1) {
            return '';
        }
        $prev = $this->page > 1 ? $this->urlFor($this->page - 1) : null;
        $next = $this->page < $this->totalPages ? $this->urlFor($this->page + 1) : null;
        $html = '<nav class="pager">';
        $html .= $prev !== null
            ? '<a class="btn btn-ghost" href="' . htmlspecialchars($prev, ENT_QUOTES) . '">Sebelumnya</a>'
            : '<span class="btn btn-ghost is-disabled">Sebelumnya</span>';
        $html .= '<span class="pager-info">Halaman ' . (int) $this->page . ' dari ' . (int) $this->totalPages . '</span>';
        $html .= $next !== null
            ? '<a class="btn btn-ghost" href="' . htmlspecialchars($next, ENT_QUOTES) . '">Berikutnya</a>'
            : '<span class="btn btn-ghost is-disabled">Berikutnya</span>';
        $html .= '</nav>';
        return $html;
    }
}
