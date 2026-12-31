<?php

namespace App\Services;

/**
 * Small, dependency-free Markdown renderer for editorial content stored as Markdown.
 * Escapes raw HTML first, so stored content can never inject scripts.
 */
class MarkdownService
{
    public static function toHtml(?string $markdown): string
    {
        if (! $markdown) return '';
        $text = str_replace(["\r\n", "\r"], "\n", $markdown);
        $lines = explode("\n", $text);
        $out = [];
        $inList = null;
        $inTable = false;
        $tableRows = [];
        $para = [];

        $flushPara = function () use (&$para, &$out) {
            if ($para) { $out[] = '<p>' . self::inline(implode(' ', $para)) . '</p>'; $para = []; }
        };
        $flushList = function () use (&$inList, &$out) {
            if ($inList) { $out[] = '</' . $inList . '>'; $inList = null; }
        };
        $flushTable = function () use (&$inTable, &$tableRows, &$out) {
            if ($inTable) {
                $html = '<div class="table-wrap"><table><thead><tr>';
                $head = array_shift($tableRows) ?? [];
                foreach ($head as $c) $html .= '<th>' . self::inline($c) . '</th>';
                $html .= '</tr></thead><tbody>';
                foreach ($tableRows as $row) {
                    $html .= '<tr>';
                    foreach ($row as $c) $html .= '<td>' . self::inline($c) . '</td>';
                    $html .= '</tr>';
                }
                $out[] = $html . '</tbody></table></div>';
                $inTable = false; $tableRows = [];
            }
        };

        foreach ($lines as $line) {
            $trim = trim($line);
            if ($trim === '') { $flushPara(); $flushList(); $flushTable(); continue; }
            if (preg_match('/^\|(.+)\|$/', $trim, $m)) {
                $cells = array_map('trim', explode('|', trim($m[1], '|')));
                if (count($cells) > 1 && preg_match('/^:?-{2,}:?$/', str_replace(' ', '', $cells[0]))) continue;
                $flushPara(); $flushList();
                $inTable = true; $tableRows[] = $cells; continue;
            }
            $flushTable();
            if (preg_match('/^(#{2,4})\s+(.*)$/', $trim, $m)) {
                $flushPara(); $flushList();
                $level = strlen($m[1]);
                $title = self::inline($m[2]);
                $id = self::anchor($m[2]);
                $out[] = "<h{$level} id=\"{$id}\">{$title}</h{$level}>";
                continue;
            }
            if (preg_match('/^>\s?(.*)$/', $trim, $m)) {
                $flushPara(); $flushList();
                $out[] = '<blockquote>' . self::inline($m[1]) . '</blockquote>'; continue;
            }
            if (preg_match('/^(---|\*\*\*|___)$/', $trim)) { $flushPara(); $flushList(); $out[] = '<hr>'; continue; }
            if (preg_match('/^```(\w*)$/', $trim, $m)) {
                $flushPara(); $flushList();
                $out[] = '<pre><code>';
                continue;
            }
            if (preg_match('/^\d+\.\s+(.*)$/', $trim, $m)) {
                $flushPara();
                if ($inList !== 'ol') { $flushList(); $out[] = '<ol>'; $inList = 'ol'; }
                $out[] = '<li>' . self::inline($m[1]) . '</li>'; continue;
            }
            if (preg_match('/^[-*+]\s+(.*)$/', $trim, $m)) {
                $flushPara();
                if ($inList !== 'ul') { $flushList(); $out[] = '<ul>'; $inList = 'ul'; }
                $out[] = '<li>' . self::inline($m[1]) . '</li>'; continue;
            }
            $flushList();
            $para[] = $trim;
        }
        $flushPara(); $flushList(); $flushTable();
        return implode("\n", $out);
    }

    public static function inline(string $s): string
    {
        $s = e($s);
        $s = preg_replace('/`([^`]+)`/', '<code>$1</code>', $s);
        $s = preg_replace('/\*\*([^*]+)\*\*/', '<strong>$1</strong>', $s);
        $s = preg_replace('/(?<!\*)\*([^*\n]+)\*(?!\*)/', '<em>$1</em>', $s);
        $s = preg_replace('/\[([^\]]+)\]\((https?:\/\/[^)\s]+)\)/', '<a href="$2" rel="noopener nofollow">$1</a>', $s);
        return $s;
    }

    public static function anchor(string $title): string
    {
        $s = strtolower(preg_replace('/[^a-zA-Z0-9\s-]/', '', strip_tags($title)));
        return trim(preg_replace('/[\s-]+/', '-', $s), '-') ?: 'section';
    }

    /** Build a table-of-contents array from H2/H3 headings. */
    public static function toc(?string $markdown): array
    {
        $toc = [];
        if (! $markdown) return $toc;
        foreach (explode("\n", str_replace(["\r\n", "\r"], "\n", $markdown)) as $line) {
            if (preg_match('/^(#{2,3})\s+(.*)$/', trim($line), $m)) {
                $toc[] = ['level' => strlen($m[1]), 'title' => strip_tags($m[2]), 'id' => self::anchor($m[2])];
            }
        }
        return $toc;
    }
}
