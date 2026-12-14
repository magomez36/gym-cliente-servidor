# Reglas del repositorio

- Sigue [el roadmap](plan.md), [la constitución](.specify/memory/constitution.md) y [la definición de terminado](CONTRIBUTING.md). Implementa exclusivamente requisitos aprobados.
- Conserva PHP, PostgreSQL, PDO, Composer, HTML, CSS y JavaScript. Mantén el MVC renderizado en servidor. Los modelos persisten, los controladores coordinan, los servicios concentran reglas entre entidades y las vistas presentan.
- Sigue PSR-12. Valida entradas en servidor, escapa HTML en su contexto, parametriza SQL y protege mutaciones con sesión, POST y CSRF. Configura secretos mediante entorno.
- Usa el [sistema de diseño](docs/sistema-de-diseno.md) para cada pantalla. Verifica español, 375 px, teclado, foco y contraste AA.
- Prueba primero, ejecuta integración con PostgreSQL y conserva evidencias reproducibles. Marca como pendientes las verificaciones sin resultado.
- Una spec, una rama y un PR. Trabaja sobre la última main. Usa commits tipo(spec-NNN): descripción. Publica exclusivamente en origin. Integra con squash tras revisión y controles verdes.
- Conserva permanentemente cada rama de especificación, local y remota, con sus commits y PR. Mantén desactivado el borrado automático después de fusionar.
- El integrador reserva rutas por agente, controla archivos compartidos y opera Git. Cada módulo posee su controlador, modelo, vistas, migración y pruebas. Router, configuración, diseño, esquemas compartidos y CI pertenecen al integrador. Las revisiones son de solo lectura.

## Autonomía operativa

- Resuelve dentro del alcance las decisiones de arquitectura, implementación, diseño, pruebas, documentación, Git y GitHub. Consulta este archivo, la constitución, el roadmap, el sistema de diseño, la arquitectura, la spec activa y el código.
- Ante una ambigüedad rutinaria, revisa el código y la documentación, evalúa alternativas, elige la solución más segura y mantenible y registra la decisión y sus supuestos. Avanza sin esperar confirmación para implementar, probar, corregir, publicar el PR o continuar tras su integración.
- Solicita intervención humana solo por credenciales indispensables, gasto, riesgo irreversible para datos reales, contradicción insalvable, restricción externa que impida avanzar o publicación sensible o modificación de producción sin autorización. Completa el trabajo independiente disponible y registra el bloqueo.
- Mantén exactamente las siete ramas previstas, una por spec. Crea cada rama desde la última `main` y abre un único PR por spec. Exige todos los controles, fusiona mediante squash y conserva la rama y sus commits. Publica cambios mediante PR a `main`.
