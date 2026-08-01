-- Ejecutar primero en una copia de la base de datos y después de un respaldo.
-- Esta migración no elimina columnas ni datos existentes.

ALTER TABLE usuarios
  ADD UNIQUE KEY uq_usuarios_correo (Correo(191)),
  ADD KEY idx_usuarios_empresa (Empresa),
  ADD KEY idx_usuarios_estatus (Estatus);

ALTER TABLE articulos
  ADD KEY idx_articulos_empresa (empresa),
  ADD KEY idx_articulos_estatus_fecha (Estatus, Fecha),
  ADD KEY idx_articulos_categoria (Categoria(191)),
  ADD KEY idx_articulos_num_parte (numParte);

ALTER TABLE datosgenerales
  ADD UNIQUE KEY uq_datosgenerales_usuario (idusuario);

ALTER TABLE carrito
  ADD UNIQUE KEY uq_carrito_usuario (idUsuario);

ALTER TABLE gustosarticulos
  ADD UNIQUE KEY uq_gustos_usuario (idUsuario);

