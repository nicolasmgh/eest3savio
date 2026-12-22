-- Pantalla Configuración del panel: claves que faltaban en config (el panel solo guarda claves conocidas).
-- NULL = sin cargar (el sitio usa su valor por defecto: busca la dirección en el mapa, no muestra la red, etc.).
INSERT IGNORE INTO config (clave, valor) VALUES
 ('mapa_url', NULL),
 ('instagram_url', NULL),
 ('facebook_url', NULL),
 ('youtube_url', NULL),
 ('home_video_poster', NULL);
