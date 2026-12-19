<?php
declare(strict_types=1);

namespace App\Support;

use Dom\Element;
use Dom\HTMLDocument;
use Dom\Node;

/**
 * Limpia el HTML que llega del editor del panel (noticias, trámites, zonas).
 * Lista blanca de etiquetas y atributos; el resto se descarta.
 */
final class Html
{
    private const array PERMITIDAS = [
        'p' => [], 'br' => [], 'strong' => [], 'b' => [], 'em' => [], 'i' => [], 'u' => [],
        'h2' => [], 'h3' => [], 'h4' => [], 'ul' => [], 'ol' => [], 'li' => [], 'blockquote' => [],
        'a' => ['href', 'title'], 'img' => ['src', 'alt', 'width', 'height'],
        'figure' => [], 'figcaption' => [], 'table' => [], 'thead' => [], 'tbody' => [],
        'tr' => [], 'th' => [], 'td' => [],
    ];

    /** Se borran con todo su contenido. */
    private const array PELIGROSAS = ['script', 'style', 'iframe', 'object', 'embed', 'form',
        'input', 'button', 'textarea', 'select', 'svg', 'math', 'template', 'noscript', 'link', 'meta'];

    public static function limpiar(string $html): string
    {
        $doc = HTMLDocument::createFromString(
            '<!doctype html><html><body>' . $html . '</body></html>',
            LIBXML_NOERROR
        );
        self::limpiarHijos($doc->body);
        return trim($doc->body->innerHTML);
    }

    private static function limpiarHijos(Node $padre): void
    {
        foreach (iterator_to_array($padre->childNodes) as $nodo) {
            if ($nodo instanceof Element) {
                $tag = strtolower($nodo->localName);
                if (in_array($tag, self::PELIGROSAS, true)) {
                    $nodo->remove();
                    continue;
                }
                self::limpiarHijos($nodo);
                if (!isset(self::PERMITIDAS[$tag])) {
                    $nodo->replaceWith(...iterator_to_array($nodo->childNodes)); // se queda el contenido
                    continue;
                }
                self::limpiarAtributos($nodo, self::PERMITIDAS[$tag]);
            } elseif ($nodo->nodeType !== XML_TEXT_NODE) {
                $nodo->parentNode?->removeChild($nodo); // comentarios, etc.
            }
        }
    }

    private static function limpiarAtributos(Element $el, array $permitidos): void
    {
        foreach (iterator_to_array($el->attributes) as $attr) {
            $nombre = strtolower($attr->name);
            if (!in_array($nombre, $permitidos, true)) {
                $el->removeAttribute($attr->name);
                continue;
            }
            if (in_array($nombre, ['href', 'src'], true) && !self::urlSegura($attr->value, $nombre === 'href')) {
                $el->removeAttribute($attr->name);
            }
        }
        if ($el->localName === 'a' && $el->hasAttribute('href') && preg_match('#^https?://#i', $el->getAttribute('href'))) {
            $el->setAttribute('rel', 'noopener noreferrer');
            $el->setAttribute('target', '_blank');
        }
    }

    private static function urlSegura(string $url, bool $permiteMailto): bool
    {
        $url = trim($url);
        if (str_starts_with($url, '/') && !str_starts_with($url, '//')) {
            return true;
        }
        if (str_starts_with($url, '#')) {
            return true;
        }
        $esquema = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        return in_array($esquema, $permiteMailto ? ['http', 'https', 'mailto'] : ['https'], true);
    }
}
