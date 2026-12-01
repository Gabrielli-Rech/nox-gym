-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 01/12/2026 às 22:05
-- Versão do servidor: 10.11.16-MariaDB
-- Versão do PHP: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `nox_gym`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `administradores`
--

CREATE TABLE `administradores` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('ativo','inativo') NOT NULL DEFAULT 'ativo',
  `ultimo_acesso` datetime DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `administradores`
--

INSERT INTO `administradores` (`id`, `nome`, `email`, `senha`, `foto`, `status`, `ultimo_acesso`, `criado_em`, `atualizado_em`) VALUES
(1, 'Admin Original', 'admin@noxgym.com', '$2y$12$8lC0CBh19V/N4p3ag8rXeucfkpFBbOXxsLY3jH5l7m/2S7kY6g9Pu', 'assets/img/nox-5f005395efd846391af29b5df1065d59.jpg', 'ativo', NULL, '2026-11-23 17:01:23', '2026-12-01 16:10:11'),
(3, 'Gabrielli Rech dos Reis', 'gabi@noxgym.com', '$2y$12$L.nahMmBwK2SBxBHn/XCMu4.J1.1Y2Yitm8g3MCLR2Wj.SOjgBHRq', NULL, 'ativo', NULL, '2026-11-23 18:06:59', '2026-11-23 18:06:59'),
(4, 'Gabrielli Rech dos Reis', 'gabriellirech78@gmail.com', '$2y$12$HnkQLrcvHeAveLyz4ImaMuBQp42yVB8xT1zqC0.VWvGTn1uOGzEGS', NULL, 'inativo', NULL, '2026-11-26 14:14:27', '2026-12-01 16:07:39'),
(5, 'Matheus Henrique', 'matheusemicem@gmail.com', '$2y$12$h3lrcWcFPD65IDj1FJWc6O3eHTHVXIW.rTNgGh2jM4H66FZwycB6e', NULL, 'ativo', NULL, '2026-11-27 19:10:22', '2026-11-27 19:10:22'),
(6, 'Gabrielli Rech', 'gab@gmail.com', '$2y$12$ldM7VakA8dtlL4/2DIwjv.Txbu7e4ZFBBDw3FXijIXvxuGEJHZlxS', 'assets/img/nox-b9056e629ce8f8b1eae6788a52bec3bb.jpg', 'ativo', NULL, '2026-12-01 16:02:52', '2026-12-01 16:02:52');

-- --------------------------------------------------------

--
-- Estrutura para tabela `assinaturas`
--

CREATE TABLE `assinaturas` (
  `id` int(10) UNSIGNED NOT NULL,
  `usuario_id` int(10) UNSIGNED NOT NULL,
  `plano_id` int(10) UNSIGNED NOT NULL,
  `criado_por_admin` int(10) UNSIGNED DEFAULT NULL,
  `data_inicio` date NOT NULL,
  `data_aprovacao` datetime DEFAULT NULL,
  `data_fim` date NOT NULL,
  `valor_contratado` decimal(10,2) NOT NULL,
  `status` enum('pendente','ativa','expirada','cancelada') NOT NULL DEFAULT 'pendente',
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `assinaturas`
--

INSERT INTO `assinaturas` (`id`, `usuario_id`, `plano_id`, `criado_por_admin`, `data_inicio`, `data_aprovacao`, `data_fim`, `valor_contratado`, `status`, `criado_em`, `atualizado_em`) VALUES
(1, 1, 1, 3, '2026-11-27', '2026-11-27 00:00:00', '2026-12-10', 50.00, 'ativa', '2026-11-27 18:12:04', '2026-11-30 14:52:40'),
(2, 4, 1, 1, '2026-11-30', '2026-11-30 14:56:47', '2026-12-31', 99.90, 'ativa', '2026-11-30 14:54:35', '2026-11-30 14:56:47'),
(3, 3, 3, 1, '2026-11-30', NULL, '2027-11-30', 179.90, 'ativa', '2026-11-30 15:49:47', '2026-11-30 15:49:47');

-- --------------------------------------------------------

--
-- Estrutura para tabela `assinaturas_extras`
--

CREATE TABLE `assinaturas_extras` (
  `id` int(10) UNSIGNED NOT NULL,
  `usuario_id` int(10) UNSIGNED NOT NULL,
  `modalidade_id` int(10) UNSIGNED NOT NULL,
  `aprovado_por` int(10) UNSIGNED DEFAULT NULL,
  `valor_contratado` decimal(10,2) NOT NULL,
  `data_solicitacao` datetime NOT NULL DEFAULT current_timestamp(),
  `data_aprovacao` datetime DEFAULT NULL,
  `status` enum('pendente','aprovada','rejeitada','cancelada') NOT NULL DEFAULT 'pendente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `assinaturas_extras`
--

INSERT INTO `assinaturas_extras` (`id`, `usuario_id`, `modalidade_id`, `aprovado_por`, `valor_contratado`, `data_solicitacao`, `data_aprovacao`, `status`) VALUES
(1, 3, 2, 1, 79.90, '2026-11-30 15:59:33', '2026-11-30 16:15:43', 'aprovada'),
(2, 3, 1, 1, 89.90, '2026-11-30 16:18:41', '2026-11-30 16:19:10', 'aprovada'),
(3, 3, 3, 1, 99.90, '2026-11-30 16:18:43', '2026-11-30 16:19:08', 'aprovada'),
(4, 3, 4, NULL, 59.90, '2026-11-30 16:20:35', NULL, 'rejeitada'),
(5, 3, 7, 1, 69.90, '2026-11-30 20:34:14', '2026-11-30 20:43:56', 'aprovada'),
(6, 3, 4, 1, 59.90, '2026-12-01 13:01:25', '2026-12-01 13:01:54', 'aprovada');

-- --------------------------------------------------------

--
-- Estrutura para tabela `conteudos`
--

CREATE TABLE `conteudos` (
  `id` int(10) UNSIGNED NOT NULL,
  `chave` varchar(100) NOT NULL,
  `titulo` varchar(200) DEFAULT NULL,
  `subtitulo` varchar(255) DEFAULT NULL,
  `texto` text DEFAULT NULL,
  `imagem` varchar(255) DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `conteudos`
--

INSERT INTO `conteudos` (`id`, `chave`, `titulo`, `subtitulo`, `texto`, `imagem`, `criado_em`, `atualizado_em`) VALUES
(1, 'home_banner', 'NOX GYM', 'SUPERE SEUS LIMITES', 'Disciplina, força e evolução. Supere seus limites.', NULL, '2026-11-23 14:13:48', '2026-12-01 16:23:03'),
(2, 'home_sobre', 'Mais que uma academia', 'Sua evolução começa aqui', 'Conteúdo institucional da Nox Gym. Edite este texto pelo painel administrativo.', NULL, '2026-11-23 14:13:48', '2026-11-23 14:13:48'),
(3, 'home_diferenciais', 'Por que treinar na Nox Gym?', 'Estrutura para sua melhor performance', 'Apresente aqui os principais diferenciais da academia.', NULL, '2026-11-23 14:13:48', '2026-11-23 14:13:48'),
(4, 'sobre_historia', 'Uma história construída pela evolução', 'Nossa essência, seu próximo nível', 'A Nox Gym nasceu com o propósito de transformar a experiência de treinamento em uma jornada de disciplina, saúde e superação. Acreditamos que cada pessoa possui objetivos únicos e merece um ambiente preparado para alcançá-los.\r\n\r\nNossa estrutura reúne diferentes modalidades, equipamentos e profissionais comprometidos em incentivar hábitos saudáveis, respeitando os limites e valorizando cada conquista.', NULL, '2026-11-23 14:13:48', '2026-12-01 16:23:29'),
(5, 'estrutura_apresentacao', 'Nossa estrutura', 'Um ambiente preparado para sua evolução', 'Apresente aqui os ambientes e equipamentos da academia.', NULL, '2026-11-23 14:13:48', '2026-11-23 14:13:48');

-- --------------------------------------------------------

--
-- Estrutura para tabela `exercicios`
--

CREATE TABLE `exercicios` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(120) NOT NULL,
  `grupo_muscular` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `instrucoes` text DEFAULT NULL,
  `imagem` varchar(255) DEFAULT NULL,
  `status` enum('ativo','inativo') NOT NULL DEFAULT 'ativo',
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `exercicios`
--

INSERT INTO `exercicios` (`id`, `nome`, `grupo_muscular`, `descricao`, `instrucoes`, `imagem`, `status`, `criado_em`, `atualizado_em`) VALUES
(1, 'Base', 'braço', 'bota pra trabalhar', 'preste atenção', NULL, 'ativo', '2026-11-27 18:13:42', '2026-11-27 18:13:42');

-- --------------------------------------------------------

--
-- Estrutura para tabela `instrutores`
--

CREATE TABLE `instrutores` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(120) NOT NULL,
  `cpf` char(11) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `status` enum('ativo','inativo') NOT NULL DEFAULT 'ativo',
  `criado_por_admin` int(10) UNSIGNED NOT NULL,
  `ultimo_acesso` datetime DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `instrutores`
--

INSERT INTO `instrutores` (`id`, `nome`, `cpf`, `senha`, `email`, `telefone`, `status`, `criado_por_admin`, `ultimo_acesso`, `criado_em`, `atualizado_em`) VALUES
(1, 'Gabi Rech', '52998224725', '$2y$12$qNYtEalAujc4qj5nsjBzzuP6xK79yt3C9M9xMRsdaBu8WR4Mpg2ZW', 'bibizinharech@gmail.com', '51989525730', 'ativo', 1, '2026-12-01 15:13:44', '2026-11-26 14:51:15', '2026-12-01 15:13:44'),
(2, 'Arthur', '12910772780', '$2y$12$qZuEelo5K4xlZPylwwJ6eu94AWZl7eLqZWL7eKviE6.VlAefhHH.W', 'artreis@gmail.com', '(51) 98952-5741', 'ativo', 3, NULL, '2026-11-27 18:08:46', '2026-11-27 18:08:46');

-- --------------------------------------------------------

--
-- Estrutura para tabela `instrutor_alunos`
--

CREATE TABLE `instrutor_alunos` (
  `instrutor_id` int(10) UNSIGNED NOT NULL,
  `usuario_id` int(10) UNSIGNED NOT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  `desvinculado_em` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `instrutor_alunos`
--

INSERT INTO `instrutor_alunos` (`instrutor_id`, `usuario_id`, `criado_em`, `desvinculado_em`) VALUES
(1, 3, '2026-11-30 11:48:09', NULL),
(1, 4, '2026-11-30 13:11:59', NULL),
(2, 1, '2026-11-27 18:15:32', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `logs_admin`
--

CREATE TABLE `logs_admin` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `administrador_id` int(10) UNSIGNED DEFAULT NULL,
  `acao` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `logs_admin`
--

INSERT INTO `logs_admin` (`id`, `administrador_id`, `acao`, `descricao`, `criado_em`) VALUES
(1, NULL, 'administrador_excluido', 'O administrador Gabi Rech (gabi@noxgym.com) foi excluído por Admin Original.', '2026-11-23 18:06:41'),
(2, 1, 'planos_criado', 'Registro #1', '2026-11-26 14:12:35'),
(3, 1, 'administrador_criado', 'Registro #4', '2026-11-26 14:14:27'),
(4, 4, 'administrador_editado', 'Registro #4', '2026-11-26 14:28:45'),
(5, 4, 'administrador_editado', 'Registro #4', '2026-11-26 14:28:59'),
(6, 4, 'administrador_editado', 'Registro #4', '2026-11-26 14:29:27'),
(7, 4, 'administrador_editado', 'Registro #4', '2026-11-26 14:29:45'),
(8, 1, 'instrutores_criado', 'Registro #1', '2026-11-26 14:51:15'),
(9, 1, 'mensagem_lida', 'Registro #1', '2026-11-27 18:02:45'),
(10, 1, 'mensagem_respondida', 'Registro #1', '2026-11-27 18:02:46'),
(11, 3, 'administrador_editado', 'Registro #4', '2026-11-27 18:06:09'),
(12, 3, 'instrutores_criado', 'Registro #2', '2026-11-27 18:08:46'),
(13, 3, 'planos_editado', 'Registro #1', '2026-11-27 18:10:24'),
(14, 3, 'planos_editado', 'Registro #1', '2026-11-27 18:11:02'),
(15, 3, 'assinaturas_criado', 'Registro #1', '2026-11-27 18:12:04'),
(16, 3, 'exercicios_criado', 'Registro #1', '2026-11-27 18:13:42'),
(17, 1, 'treinos_criado', 'Registro #1', '2026-11-27 18:15:32'),
(18, 1, 'administrador_criado', 'Registro #5', '2026-11-27 19:10:22'),
(19, 1, 'instrutores_editado', 'Registro #1', '2026-11-30 11:54:38'),
(20, 1, 'mensagem_respondida', 'Registro #2', '2026-11-30 14:19:04'),
(21, 1, 'assinaturas_editado', 'Registro #1', '2026-11-30 14:52:33'),
(22, 1, 'assinaturas_editado', 'Registro #1', '2026-11-30 14:52:40'),
(23, 1, 'assinaturas_criado', 'Registro #2', '2026-11-30 14:54:35'),
(24, 1, 'assinaturas_editado', 'Registro #2', '2026-11-30 14:56:47'),
(25, 1, 'pagamentos_editado', 'Registro #1', '2026-11-30 15:05:45'),
(26, 1, 'pagamentos_editado', 'Registro #2', '2026-11-30 15:05:53'),
(27, 1, 'assinaturas_criado', 'Registro #3', '2026-11-30 15:49:47'),
(28, 1, 'modalidade_extra_aprovada', 'Registro #1', '2026-11-30 16:15:43'),
(29, 1, 'modalidade_extra_aprovada', 'Registro #3', '2026-11-30 16:19:08'),
(30, 1, 'modalidade_extra_aprovada', 'Registro #2', '2026-11-30 16:19:10'),
(31, 1, 'mensagem_lida', 'Registro #3', '2026-11-30 17:35:11'),
(32, 1, 'mensagem_lida', 'Registro #4', '2026-11-30 17:41:21'),
(33, 1, 'mensagem_respondida', 'Registro #4', '2026-11-30 17:54:07'),
(34, 1, 'mensagem_lida', 'Registro #5', '2026-11-30 20:38:55'),
(35, 1, 'mensagem_respondida', 'Registro #5', '2026-11-30 20:39:10'),
(36, 1, 'pagamentos_editado', 'Registro #2', '2026-11-30 20:42:10'),
(37, 1, 'modalidade_extra_rejeitada', 'Registro #4', '2026-11-30 20:43:53'),
(38, 1, 'modalidade_extra_aprovada', 'Registro #5', '2026-11-30 20:43:56'),
(39, 1, 'modalidade_extra_aprovada', 'Registro #6', '2026-12-01 13:01:54'),
(40, 1, 'administrador_desativado', 'Registro #4', '2026-12-01 16:01:38'),
(41, 1, 'administrador_desativado', 'Registro #4', '2026-12-01 16:01:47'),
(42, 1, 'administrador_criado', 'Registro #6', '2026-12-01 16:02:52'),
(43, 1, 'administrador_editado', 'Registro #4', '2026-12-01 16:06:44'),
(44, 1, 'administrador_editado', 'Registro #4', '2026-12-01 16:07:39'),
(45, 1, 'administrador_editado', 'Registro #1', '2026-12-01 16:07:48'),
(46, 1, 'administrador_editado', 'Registro #1', '2026-12-01 16:10:11'),
(47, 1, 'conteudos_editado', 'Registro #1', '2026-12-01 16:19:12'),
(48, 1, 'conteudos_editado', 'Registro #1', '2026-12-01 16:19:40'),
(49, 1, 'conteudos_editado', 'Registro #4', '2026-12-01 16:20:25'),
(50, 1, 'conteudos_editado', 'Registro #4', '2026-12-01 16:20:43'),
(51, 1, 'conteudos_editado', 'Registro #1', '2026-12-01 16:23:03'),
(52, 1, 'conteudos_editado', 'Registro #4', '2026-12-01 16:23:29'),
(53, 1, 'assinaturas_editado', 'Registro #3', '2026-12-01 17:39:37'),
(54, 1, 'pagamentos_editado', 'Registro #3', '2026-12-01 17:43:02'),
(55, 1, 'pagamentos_editado', 'Registro #3', '2026-12-01 17:43:13'),
(56, 1, 'pagamentos_editado', 'Registro #3', '2026-12-01 17:54:39'),
(57, 1, 'pagamentos_editado', 'Registro #3', '2026-12-01 17:57:46'),
(58, 1, 'pagamentos_editado', 'Registro #3', '2026-12-01 17:58:14'),
(59, 1, 'planos_editado', 'Registro #2', '2026-12-01 18:03:18'),
(60, 1, 'assinaturas_editado', 'Registro #2', '2026-12-01 18:03:36'),
(61, 1, 'pagamentos_editado', 'Registro #2', '2026-12-01 18:03:43');

-- --------------------------------------------------------

--
-- Estrutura para tabela `mensagens_contato`
--

CREATE TABLE `mensagens_contato` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(120) NOT NULL,
  `telefone` varchar(20) NOT NULL,
  `email` varchar(150) NOT NULL,
  `mensagem` text NOT NULL,
  `status` enum('nova','lida','respondida') NOT NULL DEFAULT 'nova',
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `mensagens_contato`
--

INSERT INTO `mensagens_contato` (`id`, `nome`, `telefone`, `email`, `mensagem`, `status`, `criado_em`, `atualizado_em`) VALUES
(1, 'Gabi', '519845747531', 'gabbyrech133@gmail.com', 'Teste 01', 'respondida', '2026-11-27 18:02:26', '2026-11-27 18:02:46'),
(2, 'matheus henrique', '51984798724', 'matheusemicem@gmail.com', 'Oi pessoas', 'respondida', '2026-11-27 19:07:50', '2026-11-30 14:19:04'),
(3, 'Teste', '51989525732', 'rechreis49@gmail.com', 'Teste teste teste', 'lida', '2026-11-30 17:34:34', '2026-11-30 17:35:11'),
(4, 'bah', '51984798724', 'gabbyrech133@gmail.com', 'habahbahbahb', 'respondida', '2026-11-30 17:41:14', '2026-11-30 17:54:07'),
(5, 'matheus henrique', '519845747531', 'gabi@noxgym.com', 'bahbahbhabhahbahsfhsdd', 'respondida', '2026-11-30 20:36:54', '2026-11-30 20:39:10');

-- --------------------------------------------------------

--
-- Estrutura para tabela `modalidades`
--

CREATE TABLE `modalidades` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `valor` decimal(10,2) NOT NULL,
  `status` enum('ativo','inativo') NOT NULL DEFAULT 'ativo',
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `modalidades`
--

INSERT INTO `modalidades` (`id`, `nome`, `descricao`, `valor`, `status`, `criado_em`, `atualizado_em`) VALUES
(1, 'Muay Thai', 'Treinamento de luta com técnicas de socos, chutes, joelhadas e cotoveladas.', 89.90, 'ativo', '2026-11-30 13:58:28', '2026-11-30 13:58:28'),
(2, 'Boxe', 'Aulas de boxe para desenvolver condicionamento, agilidade e técnica.', 79.90, 'ativo', '2026-11-30 13:58:28', '2026-11-30 13:58:28'),
(3, 'Jiu-jitsu', 'Arte marcial focada em técnicas de defesa pessoal, imobilizações e finalizações.', 99.90, 'ativo', '2026-11-30 13:58:28', '2026-11-30 13:58:28'),
(4, 'Dança', 'Aulas de dança para trabalhar coordenação, ritmo e condicionamento físico.', 59.90, 'ativo', '2026-11-30 13:58:28', '2026-11-30 13:58:28'),
(5, 'Zumba', 'Atividades aeróbicas com coreografias e ritmos variados.', 59.90, 'ativo', '2026-11-30 13:58:28', '2026-11-30 13:58:28'),
(6, 'Pilates', 'Exercícios voltados à postura, flexibilidade, equilíbrio e fortalecimento muscular.', 89.90, 'ativo', '2026-11-30 13:58:28', '2026-11-30 13:58:28'),
(7, 'Spinning', 'Aulas de ciclismo indoor com foco em resistência cardiovascular.', 69.90, 'ativo', '2026-11-30 13:58:28', '2026-11-30 13:58:28');

-- --------------------------------------------------------

--
-- Estrutura para tabela `pagamentos`
--

CREATE TABLE `pagamentos` (
  `id` int(10) UNSIGNED NOT NULL,
  `assinatura_id` int(10) UNSIGNED NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `data_vencimento` date NOT NULL,
  `data_pagamento` datetime DEFAULT NULL,
  `forma_pagamento` enum('pix','cartao','dinheiro') DEFAULT NULL,
  `status` enum('pendente','pago','atrasado','cancelado') NOT NULL DEFAULT 'pendente',
  `observacao` varchar(255) DEFAULT NULL,
  `confirmado_por` int(10) UNSIGNED DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `pagamentos`
--

INSERT INTO `pagamentos` (`id`, `assinatura_id`, `valor`, `data_vencimento`, `data_pagamento`, `forma_pagamento`, `status`, `observacao`, `confirmado_por`, `criado_em`, `atualizado_em`) VALUES
(1, 1, 50.00, '2026-11-27', '2026-11-30 19:05:45', 'cartao', 'pago', NULL, 1, '2026-11-30 14:36:26', '2026-11-30 15:05:45'),
(2, 2, 99.90, '2026-11-30', '2026-12-01 22:03:43', 'pix', 'pago', NULL, 1, '2026-11-30 14:56:47', '2026-12-01 18:03:43'),
(3, 3, 179.90, '2026-11-30', '2026-12-01 21:58:14', 'pix', 'pago', NULL, 1, '2026-12-01 17:39:37', '2026-12-01 17:58:14');

-- --------------------------------------------------------

--
-- Estrutura para tabela `planos`
--

CREATE TABLE `planos` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `valor` decimal(10,2) NOT NULL,
  `duracao_dias` int(10) UNSIGNED NOT NULL,
  `beneficios` text DEFAULT NULL,
  `status` enum('ativo','inativo') NOT NULL DEFAULT 'ativo',
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `planos`
--

INSERT INTO `planos` (`id`, `nome`, `descricao`, `valor`, `duracao_dias`, `beneficios`, `status`, `criado_em`, `atualizado_em`) VALUES
(1, 'Nox Base', 'Plano mensal essencial para quem deseja iniciar ou manter uma rotina de treinamento.', 99.90, 30, 'Acesso à musculação\r\nFicha de treino inicial\r\nAcompanhamento dos instrutores\r\nUso dos equipamentos', 'ativo', '2026-11-26 14:12:35', '2026-11-30 14:24:22'),
(2, 'Nox Performance', 'Plano mensal para quem busca evolução constante e acompanhamento mais completo.', 139.90, 30, 'Todos os benefícios do Nox Base\r\nTreino personalizado\r\nAvaliação física\r\nReavaliação mensal', 'ativo', '2026-11-30 14:24:22', '2026-11-30 14:24:22'),
(3, 'Nox Premium', 'Plano mensal completo para quem busca acompanhamento individualizado e uma experiência diferenciada.', 179.90, 30, 'Todos os benefícios do Nox Performance\r\nAcompanhamento individualizado\r\nAjustes de treino conforme evolução\r\nAvaliações físicas mensais\r\nPrioridade no agendamento de avaliações', 'ativo', '2026-11-30 14:24:22', '2026-11-30 14:24:22');

-- --------------------------------------------------------

--
-- Estrutura para tabela `respostas_mensagens`
--

CREATE TABLE `respostas_mensagens` (
  `id` int(10) UNSIGNED NOT NULL,
  `mensagem_id` int(10) UNSIGNED NOT NULL,
  `administrador_id` int(10) UNSIGNED DEFAULT NULL,
  `resposta` text NOT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `respostas_mensagens`
--

INSERT INTO `respostas_mensagens` (`id`, `mensagem_id`, `administrador_id`, `resposta`, `criado_em`) VALUES
(1, 4, 1, 'teste', '2026-11-30 17:54:07'),
(2, 5, 1, 'dakdjaksdjaskdjasd', '2026-11-30 20:39:10');

-- --------------------------------------------------------

--
-- Estrutura para tabela `treinos`
--

CREATE TABLE `treinos` (
  `id` int(10) UNSIGNED NOT NULL,
  `usuario_id` int(10) UNSIGNED NOT NULL,
  `instrutor_id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(120) NOT NULL,
  `descricao` text DEFAULT NULL,
  `objetivo` varchar(150) DEFAULT NULL,
  `data_inicio` date NOT NULL,
  `data_fim` date DEFAULT NULL,
  `status` enum('rascunho','ativo','concluido','arquivado') NOT NULL DEFAULT 'rascunho',
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `treinos`
--

INSERT INTO `treinos` (`id`, `usuario_id`, `instrutor_id`, `nome`, `descricao`, `objetivo`, `data_inicio`, `data_fim`, `status`, `criado_em`, `atualizado_em`) VALUES
(1, 1, 2, 'Base', 'Treine muito', 'Ganhar massa', '2026-11-27', '2026-12-04', 'rascunho', '2026-11-27 18:15:32', '2026-11-27 18:15:32'),
(2, 3, 1, 'Braço', 'Treino direcionado ao ganho de musculos', 'Ganhar massa muscular', '2026-11-30', '2026-12-04', 'ativo', '2026-11-30 11:50:38', '2026-11-30 11:50:38'),
(3, 4, 1, 'Base', 'wsdfwegzwsdrf gzrfgbvz', 'Ganhar massa muscular', '2026-12-01', '2026-12-28', 'ativo', '2026-11-30 20:45:21', '2026-11-30 20:45:21');

-- --------------------------------------------------------

--
-- Estrutura para tabela `treino_exercicios`
--

CREATE TABLE `treino_exercicios` (
  `id` int(10) UNSIGNED NOT NULL,
  `treino_id` int(10) UNSIGNED NOT NULL,
  `exercicio_id` int(10) UNSIGNED NOT NULL,
  `ordem` int(10) UNSIGNED NOT NULL,
  `series` int(10) UNSIGNED NOT NULL,
  `repeticoes` varchar(30) NOT NULL,
  `carga_sugerida` varchar(60) DEFAULT NULL,
  `descanso_segundos` int(10) UNSIGNED DEFAULT NULL,
  `observacoes` text DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `treino_exercicios`
--

INSERT INTO `treino_exercicios` (`id`, `treino_id`, `exercicio_id`, `ordem`, `series`, `repeticoes`, `carga_sugerida`, `descanso_segundos`, `observacoes`, `criado_em`) VALUES
(1, 2, 1, 2, 5, '4', '20kg', 1000, NULL, '2026-11-30 14:21:27');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `data_nascimento` date DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('ativo','inativo','bloqueado') NOT NULL DEFAULT 'ativo',
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `telefone`, `data_nascimento`, `foto`, `status`, `criado_em`, `atualizado_em`) VALUES
(1, 'Gab', 'gabbyrech133@gmail.com', '$2y$10$P53AdNq/670L6N857OhQ2OUSxHdQXJpAwd8HcOfu.RKu75GFcc2xO', '51989525730', '2004-04-28', 'assets/img/nox-1be3f4e8460983f51940752695bc08d4.jpg', 'ativo', '2026-11-23 14:39:41', '2026-11-26 14:31:22'),
(3, 'Gabrielli Rech dos Reis', 'rechreis49@gmail.com', '$2y$12$n4UsTGwxkogvK1wn3DOnY.di6TlRNOjgcOznrAf58Jc0ytimuvY5.', '51989525730', '2004-04-28', 'assets/img/nox-55c2aa668295340f994eaa8aa67569b9.jpg', 'ativo', '2026-11-30 11:48:09', '2026-11-30 13:13:02'),
(4, 'Matheus Henrique', 'mcteteu@gmail.com', '$2y$12$FLTZoRh84S2nwYBRMDzpiuNB9BJT4SL4TQibK5Y2QGMylVLJ9ARdO', '519845747531', '2000-05-24', NULL, 'ativo', '2026-11-30 13:11:59', '2026-11-30 13:11:59');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `administradores`
--
ALTER TABLE `administradores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_administradores_email` (`email`),
  ADD KEY `idx_administradores_status` (`status`);

--
-- Índices de tabela `assinaturas`
--
ALTER TABLE `assinaturas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_assinaturas_usuario` (`usuario_id`),
  ADD KEY `idx_assinaturas_plano` (`plano_id`),
  ADD KEY `idx_assinaturas_status` (`status`),
  ADD KEY `fk_assinatura_admin` (`criado_por_admin`);

--
-- Índices de tabela `assinaturas_extras`
--
ALTER TABLE `assinaturas_extras`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_extra_usuario` (`usuario_id`),
  ADD KEY `idx_extra_modalidade` (`modalidade_id`),
  ADD KEY `idx_extra_admin` (`aprovado_por`),
  ADD KEY `idx_extra_status` (`status`);

--
-- Índices de tabela `conteudos`
--
ALTER TABLE `conteudos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_conteudos_chave` (`chave`);

--
-- Índices de tabela `exercicios`
--
ALTER TABLE `exercicios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_exercicios_nome` (`nome`),
  ADD KEY `idx_exercicios_grupo` (`grupo_muscular`),
  ADD KEY `idx_exercicios_status` (`status`);

--
-- Índices de tabela `instrutores`
--
ALTER TABLE `instrutores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cpf` (`cpf`),
  ADD KEY `idx_instrutores_nome` (`nome`),
  ADD KEY `idx_instrutores_status` (`status`),
  ADD KEY `fk_instrutor_admin` (`criado_por_admin`);

--
-- Índices de tabela `instrutor_alunos`
--
ALTER TABLE `instrutor_alunos`
  ADD PRIMARY KEY (`instrutor_id`,`usuario_id`),
  ADD KEY `idx_instrutor_alunos_usuario` (`usuario_id`,`desvinculado_em`);

--
-- Índices de tabela `logs_admin`
--
ALTER TABLE `logs_admin`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_logs_administrador_data` (`administrador_id`,`criado_em`);

--
-- Índices de tabela `mensagens_contato`
--
ALTER TABLE `mensagens_contato`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_mensagens_status_data` (`status`,`criado_em`),
  ADD KEY `idx_mensagens_email` (`email`);

--
-- Índices de tabela `modalidades`
--
ALTER TABLE `modalidades`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_modalidades_nome` (`nome`);

--
-- Índices de tabela `pagamentos`
--
ALTER TABLE `pagamentos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pagamento_assinatura` (`assinatura_id`),
  ADD KEY `idx_pagamento_status` (`status`),
  ADD KEY `idx_pagamento_vencimento` (`data_vencimento`),
  ADD KEY `idx_pagamento_admin` (`confirmado_por`);

--
-- Índices de tabela `planos`
--
ALTER TABLE `planos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_planos_status` (`status`);

--
-- Índices de tabela `respostas_mensagens`
--
ALTER TABLE `respostas_mensagens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_resposta_mensagem` (`mensagem_id`),
  ADD KEY `fk_resposta_administrador` (`administrador_id`);

--
-- Índices de tabela `treinos`
--
ALTER TABLE `treinos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_treinos_usuario` (`usuario_id`),
  ADD KEY `idx_treinos_instrutor` (`instrutor_id`),
  ADD KEY `idx_treinos_status` (`status`);

--
-- Índices de tabela `treino_exercicios`
--
ALTER TABLE `treino_exercicios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_treino_ordem` (`treino_id`,`ordem`),
  ADD KEY `idx_treino_exercicio` (`exercicio_id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_usuarios_status` (`status`),
  ADD KEY `idx_usuarios_nome` (`nome`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `administradores`
--
ALTER TABLE `administradores`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `assinaturas`
--
ALTER TABLE `assinaturas`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `assinaturas_extras`
--
ALTER TABLE `assinaturas_extras`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `conteudos`
--
ALTER TABLE `conteudos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `exercicios`
--
ALTER TABLE `exercicios`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `instrutores`
--
ALTER TABLE `instrutores`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `logs_admin`
--
ALTER TABLE `logs_admin`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT de tabela `mensagens_contato`
--
ALTER TABLE `mensagens_contato`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `modalidades`
--
ALTER TABLE `modalidades`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `pagamentos`
--
ALTER TABLE `pagamentos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `planos`
--
ALTER TABLE `planos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `respostas_mensagens`
--
ALTER TABLE `respostas_mensagens`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `treinos`
--
ALTER TABLE `treinos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `treino_exercicios`
--
ALTER TABLE `treino_exercicios`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `assinaturas`
--
ALTER TABLE `assinaturas`
  ADD CONSTRAINT `fk_assinatura_admin` FOREIGN KEY (`criado_por_admin`) REFERENCES `administradores` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_assinatura_plano` FOREIGN KEY (`plano_id`) REFERENCES `planos` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_assinatura_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON UPDATE CASCADE;

--
-- Restrições para tabelas `assinaturas_extras`
--
ALTER TABLE `assinaturas_extras`
  ADD CONSTRAINT `fk_extra_admin` FOREIGN KEY (`aprovado_por`) REFERENCES `administradores` (`id`),
  ADD CONSTRAINT `fk_extra_modalidade` FOREIGN KEY (`modalidade_id`) REFERENCES `modalidades` (`id`),
  ADD CONSTRAINT `fk_extra_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Restrições para tabelas `instrutores`
--
ALTER TABLE `instrutores`
  ADD CONSTRAINT `fk_instrutor_admin` FOREIGN KEY (`criado_por_admin`) REFERENCES `administradores` (`id`) ON UPDATE CASCADE;

--
-- Restrições para tabelas `instrutor_alunos`
--
ALTER TABLE `instrutor_alunos`
  ADD CONSTRAINT `fk_instrutor_alunos_instrutor` FOREIGN KEY (`instrutor_id`) REFERENCES `instrutores` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_instrutor_alunos_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON UPDATE CASCADE;

--
-- Restrições para tabelas `logs_admin`
--
ALTER TABLE `logs_admin`
  ADD CONSTRAINT `fk_logs_administrador` FOREIGN KEY (`administrador_id`) REFERENCES `administradores` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Restrições para tabelas `pagamentos`
--
ALTER TABLE `pagamentos`
  ADD CONSTRAINT `fk_pagamento_admin` FOREIGN KEY (`confirmado_por`) REFERENCES `administradores` (`id`),
  ADD CONSTRAINT `fk_pagamento_assinatura` FOREIGN KEY (`assinatura_id`) REFERENCES `assinaturas` (`id`);

--
-- Restrições para tabelas `respostas_mensagens`
--
ALTER TABLE `respostas_mensagens`
  ADD CONSTRAINT `fk_resposta_administrador` FOREIGN KEY (`administrador_id`) REFERENCES `administradores` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_resposta_mensagem` FOREIGN KEY (`mensagem_id`) REFERENCES `mensagens_contato` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `treinos`
--
ALTER TABLE `treinos`
  ADD CONSTRAINT `fk_treino_instrutor` FOREIGN KEY (`instrutor_id`) REFERENCES `instrutores` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_treino_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON UPDATE CASCADE;

--
-- Restrições para tabelas `treino_exercicios`
--
ALTER TABLE `treino_exercicios`
  ADD CONSTRAINT `fk_te_exercicio` FOREIGN KEY (`exercicio_id`) REFERENCES `exercicios` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_te_treino` FOREIGN KEY (`treino_id`) REFERENCES `treinos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
