<?php

namespace App\Helpers;

class TicketContentHelper
{
    /**
     * Parse and render raw ticket content, automatically converting TipTap/ProseMirror JSON to clean HTML.
     */
    public static function render(?string $content): string
    {
        if (empty($content)) {
            return '';
        }

        $trimmed = trim($content);

        // Check if string is JSON from TipTap / ProseMirror
        if (str_starts_with($trimmed, '{') && str_ends_with($trimmed, '}')) {
            $json = json_decode($trimmed, true);
            if (json_last_error() === JSON_ERROR_NONE && isset($json['type']) && $json['type'] === 'doc') {
                return self::parseDoc($json);
            }
        }

        return $content;
    }

    /**
     * Recursively parse ProseMirror / TipTap doc nodes into clean HTML.
     */
    protected static function parseDoc(array $doc): string
    {
        if (!isset($doc['content']) || !is_array($doc['content'])) {
            return '';
        }

        $html = '';
        foreach ($doc['content'] as $node) {
            $html .= self::parseNode($node);
        }

        return $html;
    }

    protected static function parseNode(array $node): string
    {
        $type = $node['type'] ?? 'paragraph';
        $innerHtml = '';

        if (isset($node['content']) && is_array($node['content'])) {
            foreach ($node['content'] as $child) {
                if (($child['type'] ?? '') === 'text') {
                    $text = htmlspecialchars($child['text'] ?? '', ENT_QUOTES, 'UTF-8');

                    // Apply Marks (bold, italic, strike, link, etc.)
                    if (!empty($child['marks']) && is_array($child['marks'])) {
                        foreach ($child['marks'] as $mark) {
                            $markType = $mark['type'] ?? '';
                            if ($markType === 'bold') {
                                $text = "<strong>{$text}</strong>";
                            } elseif ($markType === 'italic') {
                                $text = "<em>{$text}</em>";
                            } elseif ($markType === 'underline') {
                                $text = "<u>{$text}</u>";
                            } elseif ($markType === 'strike') {
                                $text = "<s>{$text}</s>";
                            } elseif ($markType === 'code') {
                                $text = "<code style=\"background:#f1f5f9; padding:2px 6px; border-radius:4px;\">{$text}</code>";
                            } elseif ($markType === 'link') {
                                $href = htmlspecialchars($mark['attrs']['href'] ?? '#', ENT_QUOTES, 'UTF-8');
                                $text = "<a href=\"{$href}\" target=\"_blank\" style=\"color:#7c3aed; text-decoration:underline;\">{$text}</a>";
                            }
                        }
                    }

                    $innerHtml .= $text;
                } else {
                    $innerHtml .= self::parseNode($child);
                }
            }
        }

        switch ($type) {
            case 'paragraph':
                return "<p style=\"margin: 0 0 6px 0; line-height: 1.5;\">{$innerHtml}</p>";
            case 'heading':
                $level = $node['attrs']['level'] ?? 3;
                return "<h{$level} style=\"font-weight: 700; margin: 6px 0;\">{$innerHtml}</h{$level}>";
            case 'bulletList':
                return "<ul style=\"padding-left: 20px; margin: 6px 0;\">{$innerHtml}</ul>";
            case 'orderedList':
                return "<ol style=\"padding-left: 20px; margin: 6px 0;\">{$innerHtml}</ol>";
            case 'listItem':
                return "<li style=\"margin-bottom: 3px;\">{$innerHtml}</li>";
            case 'blockquote':
                return "<blockquote style=\"border-left: 3px solid #cbd5e1; padding-left: 10px; margin: 6px 0; color: #64748b;\">{$innerHtml}</blockquote>";
            case 'image':
                $src = htmlspecialchars($node['attrs']['src'] ?? '', ENT_QUOTES, 'UTF-8');
                $alt = htmlspecialchars($node['attrs']['alt'] ?? '', ENT_QUOTES, 'UTF-8');
                return "<img src=\"{$src}\" alt=\"{$alt}\" style=\"max-width: 100%; border-radius: 8px; margin: 6px 0; display: block;\" />";
            case 'hardBreak':
                return "<br />";
            default:
                return $innerHtml ?: '';
        }
    }
}
