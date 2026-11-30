-- Execute no banco existente antes de publicar o PHP.
-- A data do primeiro treino representa o início de cada vínculo legado.
-- Reexecutar o script preserva os vínculos já registrados, inclusive os removidos.
CREATE TABLE IF NOT EXISTS instrutor_alunos (
    instrutor_id INT UNSIGNED NOT NULL,
    usuario_id INT UNSIGNED NOT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    desvinculado_em DATETIME DEFAULT NULL,
    PRIMARY KEY (instrutor_id, usuario_id),
    KEY idx_instrutor_alunos_usuario (usuario_id, desvinculado_em),
    CONSTRAINT fk_instrutor_alunos_instrutor FOREIGN KEY (instrutor_id) REFERENCES instrutores (id) ON UPDATE CASCADE,
    CONSTRAINT fk_instrutor_alunos_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO instrutor_alunos (instrutor_id, usuario_id, criado_em)
SELECT instrutor_id, usuario_id, MIN(criado_em)
FROM treinos
GROUP BY instrutor_id, usuario_id
ON DUPLICATE KEY UPDATE desvinculado_em = instrutor_alunos.desvinculado_em;
