<?php
function paging($totalItems, $basePath, $currentPage, $perPage = LIMIT)
{
    $perPage = (int)$perPage;
    if ($perPage < 1) $perPage = LIMIT;

    $totalPages = (int)ceil($totalItems / $perPage);
    if ($totalPages < 1) $totalPages = 1;

    $currentPage = (int)$currentPage;
    $currentPage = max(1, min($currentPage, $totalPages));

    $basePath = preg_replace('/([&?])page=\d+&?/', '$1', $basePath);
    $basePath = rtrim($basePath, '&?');
    $separator = (strpos($basePath, '?') !== false) ? '&' : '?';

    $html = '<div class="pagination">';

    if ($currentPage > 1) {
        $html .= '<a href="' . $basePath . $separator . 'page=1">First</a>';
        $html .= '<a href="' . $basePath . $separator . 'page=' . ($currentPage - 1) . '">Previous</a>';
    }

    $startPage = max(1, $currentPage - 3);
    $endPage   = min($totalPages, $currentPage + 3);

    for ($p = $startPage; $p <= $endPage; $p++) {
        if ($p == $currentPage) {
            $html .= '<span class="current">' . $p . '</span>';
        } else {
            $html .= '<a href="' . $basePath . $separator . 'page=' . $p . '">' . $p . '</a>';
        }
    }

    if ($currentPage < $totalPages) {
        $html .= '<a href="' . $basePath . $separator . 'page=' . ($currentPage + 1) . '">Next</a>';
        $html .= '<a href="' . $basePath . $separator . 'page=' . $totalPages . '">Last</a>';
    }

    $html .= '</div>';
    return $html;
}
?>