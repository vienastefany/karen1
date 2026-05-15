<?php
if(!function_exists('e')){
    function e($valor): string{
        return htmlspecialchars((string)($valor ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if(!function_exists('selectedOption')){
    function selectedOption($actual, $esperado): string{
        return (string)$actual === (string)$esperado ? 'selected' : '';
    }
}

if(!function_exists('formDate')){
    function formDate($valor): string{
        return e($valor ?: date('Y-m-d'));
    }
}

if(!function_exists('money')){
    function money($valor): string{
        return 'S/ ' . number_format((float)$valor, 2);
    }
}

if(!function_exists('badgeClass')){
    function badgeClass(string $estado): string{
        $estado = strtolower($estado);
        
        // Estados activos/positivos para restaurante
        if(in_array($estado, ['activo', 'pagado', 'entregado', 'confirmado', 'disponible'], true)){
            return 'badge success';
        }
        
        // Estados pendientes/en proceso
        if(in_array($estado, ['pendiente', 'en proceso', 'preparando', 'reservado', 'ocupado'], true)){
            return 'badge warning';
        }
        
        // Estados inactivos/negativos
        if(in_array($estado, ['inactivo', 'cancelado', 'anulado', 'no disponible', 'libre'], true)){
            return 'badge danger';
        }
        
        return 'badge secondary';
    }
}

// Función adicional para formatear el estado de pedidos
if(!function_exists('pedidoBadge')){
    function pedidoBadge(string $estado): string{
        $estado = strtolower($estado);
        switch($estado){
            case 'pendiente':
                return 'badge warning';
            case 'preparando':
                return 'badge info';
            case 'listo':
                return 'badge primary';
            case 'entregado':
                return 'badge success';
            case 'cancelado':
                return 'badge danger';
            default:
                return 'badge secondary';
        }
    }
}

// Función para formatear el estado de mesas
if(!function_exists('mesaBadge')){
    function mesaBadge(string $estado): string{
        $estado = strtolower($estado);
        switch($estado){
            case 'disponible':
                return 'badge success';
            case 'ocupado':
                return 'badge danger';
            case 'reservado':
                return 'badge warning';
            case 'mantenimiento':
                return 'badge secondary';
            default:
                return 'badge secondary';
        }
    }
}

// Función para formatear moneda sin el símbolo (solo número)
if(!function_exists('moneyRaw')){
    function moneyRaw($valor): string{
        return number_format((float)$valor, 2);
    }
}

// Función para obtener el nombre del día de la semana
if(!function_exists('diaSemana')){
    function diaSemana($fecha){
        $dias = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
        return $dias[date('w', strtotime($fecha))];
    }
}
?>