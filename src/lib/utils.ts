import { clsx, type ClassValue } from 'clsx'
import { twMerge } from 'tailwind-merge'

/**
 * Merges Tailwind CSS class names efficiently without style conflicts.
 */
export function cn(...inputs: ClassValue[]) {
  return twMerge(clsx(inputs))
}

/**
 * Sanitizes CMS-sourced HTML and wraps tables in a responsive overflow container.
 */
export function sanitizeAndFormatHtml(html?: string): string {
  if (!html) return ''

  let sanitized = html
    .replace(/<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/gi, '')
    .replace(/<(iframe|object|embed)\b[^<]*(?:(?!<\/\1>)<[^<]*)*<\/\1>/gi, '')
    .replace(/\son\w+\s*=\s*"[^"]*"/gi, '')
    .replace(/\son\w+\s*=\s*'[^']*'/gi, '')
    .replace(/javascript:/gi, '')
    .replace(/data:text\/html/gi, '')

  sanitized = sanitized.replace(
    /(<table\b[^>]*>[\s\S]*?<\/table>)/gi,
    '<div class="article-table-wrapper">$1</div>'
  )

  return sanitized
}
