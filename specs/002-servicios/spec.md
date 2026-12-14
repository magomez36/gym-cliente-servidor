# 002 · Servicios

## Historias

1. P1 · Como personal de recepción quiero registrar y editar servicios complementarios para consultar su ficha, precio y duración.
2. P1 · Como operador quiero buscar y filtrar por categoría y estado para encontrar la oferta vigente y activar o desactivar registros.

## Requisitos y aceptación

- RF-002-01. Un servicio guarda nombre único sin distinción de mayúsculas, categoría, descripción, precio y duración opcionales. Una ficha conserva estos datos al editar y volver a cargar.
- RF-002-02. La desactivación mantiene la ficha y excluye el servicio del filtro de activos. Reactivar lo reintegra.
- RF-002-03. La búsqueda literal por nombre o categoría y los filtros por estado y categoría se combinan.
- RNF-002-01. Validación de servidor, POST con sesión y CSRF, presentación en español y compatible con 375 px.

## Casos límite

Nombre duplicado, precio negativo, duración cero, caracteres especiales en búsqueda y registro inexistente. Un precio vacío representa ausencia de tarifa y cero representa gratuidad.

## Entidad y éxito

Servicio complementario autónomo. Las clases y membresías conservan sus propios catálogos. Se verifican alta, edición, consulta y dos transiciones de disponibilidad en PostgreSQL. Aplica la definición de terminado de CONTRIBUTING.md.
