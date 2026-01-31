<?php

/**
 * Genera un slug URL-friendly a partir de un string
 * Ejemplo: "¡Le cayó un BALDE en la cabeza!" → "le-cayo-un-balde-en-la-cabeza"
 */
function generarSlug(string $texto): string
{
    // Convertir a minúsculas
    $slug = mb_strtolower($texto, 'UTF-8');
    
    // Reemplazar caracteres acentuados
    $slug = str_replace(
        ['á', 'é', 'í', 'ó', 'ú', 'ü', 'ñ'],
        ['a', 'e', 'i', 'o', 'u', 'u', 'n'],
        $slug
    );
    
    // Eliminar todo excepto letras, números y espacios
    $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
    
    // Reemplazar espacios y guiones múltiples por un solo guion
    $slug = preg_replace('/[\s-]+/', '-', $slug);
    
    // Eliminar guiones al inicio y final
    $slug = trim($slug, '-');
    
    return $slug;
}
