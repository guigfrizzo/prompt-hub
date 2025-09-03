<?php

namespace App\Helpers;

class ColorHelper
{
    private static $colors = [
        '#2563EB', // Azul
        '#DC2626', // Vermelho
        '#059669', // Verde
        '#7C3AED', // Roxo
        '#D97706', // Laranja
        '#DB2777', // Rosa
        '#4F46E5', // Índigo
        '#0891B2', // Ciano
        '#EA580C', // Laranja escuro
        '#9333EA', // Roxo médio
    ];

    public static function getCategoryColor($category)
    {
        // Usar o nome da categoria como seed para garantir que a mesma categoria sempre tenha a mesma cor
        $index = crc32($category) % count(self::$colors);
        return self::$colors[$index];
    }

    public static function getTextColor($bgColor)
    {
        // Remove o # se existir
        $hex = ltrim($bgColor, '#');
        
        // Converte para RGB
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
        
        // Calcula a luminosidade
        $luminance = (0.299 * $r + 0.587 * $g + 0.114 * $b) / 255;
        
        // Retorna branco para cores escuras e preto para cores claras
        return $luminance > 0.5 ? '#000000' : '#FFFFFF';
    }
}
