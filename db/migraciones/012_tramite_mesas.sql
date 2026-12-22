-- El trámite "Anotarse a mesas" (/tramites/anotarse-mesas) es la puerta de la inscripción online,
-- pero hasta acá solo lo creaba el seed: en una base cargada antes del 20/12 no existía y daba 404.
-- Lo crea si falta, con los textos de la 011. Si ya está, no lo toca.

INSERT IGNORE INTO tramite (titulo, slug, bajada, etiqueta, publico, quien, plazo, como, enlace, pasos, requisitos, donde_ir, destacado, orden)
VALUES ('Anotarse a mesas de examen',
  'anotarse-mesas',
  'Para rendir materias previas o pendientes.',
  'Mesas',
  'alumnos',
  'Quien debe materias',
  'Hasta la fecha de cierre de inscripción',
  'Online o en preceptoría',
  '/mesas/anotarse',
  '<ol><li><strong>Fijate qué materias debés</strong> Si no te acordás, preguntá en preceptoría.</li><li><strong>Anotate</strong> Online o en preceptoría, antes de que cierre la fecha.</li><li><strong>Mirá el día y la hora</strong> Están en tu comprobante. Si algo cambia, te avisamos por correo.</li><li><strong>Vení con tu DNI</strong> [Libreta y permiso de examen: a definir con la escuela.]</li></ol>',
  NULL,
  'Preceptoría',
  1,
  6);
