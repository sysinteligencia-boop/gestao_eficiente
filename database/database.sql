-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Tempo de geração: 01/04/2026 às 15:58
-- Versão do servidor: 10.11.14-MariaDB-cll-lve
-- Versão do PHP: 8.4.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `sistemas_helpdesk`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `anexos`
--

CREATE TABLE `anexos` (
  `id` int(10) UNSIGNED NOT NULL,
  `demanda_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `stored_name` varchar(255) NOT NULL,
  `mime_type` varchar(120) NOT NULL,
  `size_bytes` bigint(20) UNSIGNED NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `categorias`
--

CREATE TABLE `categorias` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(160) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `categorias`
--

INSERT INTO `categorias` (`id`, `name`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Informatica e Equipamentos', 1, '2026-03-28 17:13:04', '2026-03-30 19:48:07'),
(2, 'Manutenção Hidraúlica', 1, '2026-03-28 17:13:04', '2026-03-30 19:47:37'),
(3, 'Manutenção Elétrica', 1, '2026-03-28 17:13:04', '2026-03-30 19:47:28'),
(4, 'Manutenção Predial', 1, '2026-03-28 17:13:04', '2026-03-30 19:47:19'),
(5, 'Manutenção Ar-condicionado', 1, '2026-03-30 19:47:47', NULL),
(6, 'Solicitação de Material', 1, '2026-03-30 19:48:16', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `comentarios`
--

CREATE TABLE `comentarios` (
  `id` int(10) UNSIGNED NOT NULL,
  `demanda_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `comentarios`
--

INSERT INTO `comentarios` (`id`, `demanda_id`, `user_id`, `message`, `created_at`) VALUES
(1, 2, 5, 'Será encaminhado para secretaria de obras, a cor é a #2f0370 o roxo esmeralda , padrão da gestão, 2026, tinta acrilica semibrilho, a sala o Subsecretario passou que é de 20m² tem forro, e piso de cerâmica.', '2026-03-30 20:22:46');

-- --------------------------------------------------------

--
-- Estrutura para tabela `demandas`
--

CREATE TABLE `demandas` (
  `id` int(10) UNSIGNED NOT NULL,
  `code` varchar(30) NOT NULL,
  `opened_by_user_id` int(10) UNSIGNED NOT NULL,
  `secretaria_id` int(10) UNSIGNED DEFAULT NULL,
  `setor_id` int(10) UNSIGNED DEFAULT NULL,
  `unidade_id` int(10) UNSIGNED DEFAULT NULL,
  `categoria_id` int(10) UNSIGNED DEFAULT NULL,
  `subcategoria_id` int(10) UNSIGNED DEFAULT NULL,
  `title` varchar(220) NOT NULL,
  `description` text NOT NULL,
  `status` varchar(40) NOT NULL,
  `priority` varchar(20) NOT NULL DEFAULT 'SEM',
  `assigned_user_id` int(10) UNSIGNED DEFAULT NULL,
  `secretaria_dispatch_user_id` int(10) UNSIGNED DEFAULT NULL,
  `secretaria_dispatch_text` text DEFAULT NULL,
  `secretaria_dispatch_at` datetime DEFAULT NULL,
  `sla_due_at` datetime DEFAULT NULL,
  `sla_status` varchar(20) NOT NULL DEFAULT 'SEM_SLA',
  `resolution_tag` varchar(40) DEFAULT NULL,
  `resolved_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `demandas`
--

INSERT INTO `demandas` (`id`, `code`, `opened_by_user_id`, `secretaria_id`, `setor_id`, `unidade_id`, `categoria_id`, `subcategoria_id`, `title`, `description`, `status`, `priority`, `assigned_user_id`, `secretaria_dispatch_user_id`, `secretaria_dispatch_text`, `secretaria_dispatch_at`, `sla_due_at`, `sla_status`, `resolution_tag`, `resolved_at`, `created_at`, `updated_at`) VALUES
(1, '20260330-0001', 10, 1, NULL, 1, 5, 4, 'Solicitação de Instalação do Ar-condicionado', 'Solicito a instalação de 1 arcondicionado na sala do 1º ano A, com urgencia', 'RESOLVIDA', 'ALTA', NULL, 4, 'resolvido', '2026-03-30 20:17:16', '2026-03-31 15:51:52', 'CUMPRIDO', NULL, '2026-03-30 16:17:56', '2026-03-30 15:51:52', '2026-03-30 20:17:56'),
(2, '20260330-0002', 10, 1, NULL, 1, 4, 6, 'Pintura da Sala no 9º', 'Preciso urgente da pintura da sala', 'RESOLVIDA', 'BAIXA', NULL, 4, 'Recebido pela secretaria', '2026-03-30 20:25:16', '2026-03-31 16:19:23', 'CUMPRIDO', 'RESOLVIDO', '2026-03-30 16:28:29', '2026-03-30 16:19:23', '2026-03-31 16:10:30'),
(3, '20260331-0001', 3, 2, NULL, NULL, 4, 6, 'Pintura do prédio da emater sala do meio ambiente', 'Preciso da pintura da sala do meio ambiente nas cores branco neve, uma sala de 10m²', 'ABERTA', 'MEDIA', NULL, NULL, NULL, NULL, '2026-04-03 17:56:40', 'NO_PRAZO', NULL, NULL, '2026-03-31 17:56:40', '2026-03-31 17:56:40'),
(4, '20260331-0002', 6, 4, NULL, NULL, 1, 2, 'TESTE SOM', 'TESTE', 'RECEBIDA_SECRETARIA', 'URGENTE', NULL, NULL, NULL, NULL, '2026-04-02 18:14:05', 'NO_PRAZO', NULL, NULL, '2026-03-31 18:14:05', '2026-03-31 18:26:16');

-- --------------------------------------------------------

--
-- Estrutura para tabela `historico`
--

CREATE TABLE `historico` (
  `id` int(10) UNSIGNED NOT NULL,
  `demanda_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `action` varchar(80) NOT NULL,
  `meta_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta_json`)),
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `historico`
--

INSERT INTO `historico` (`id`, `demanda_id`, `user_id`, `action`, `meta_json`, `created_at`) VALUES
(1, 1, 10, 'DEMANDA_CRIADA', '{\"title\":\"Solicitação de Instalação do Ar-condicionado\",\"priority\":\"ALTA\",\"origin\":{\"user_id\":10,\"secretaria_id\":1,\"setor_id\":null,\"unidade_id\":1}}', '2026-03-30 19:51:52'),
(2, 1, 5, 'STATUS', '{\"from\":\"ABERTA\",\"to\":\"RECEBIDA_SECRETARIA\",\"resolution_tag\":null}', '2026-03-30 20:05:48'),
(3, 1, 5, 'ROTEAMENTO', '{\"to_secretaria_id\":2}', '2026-03-30 20:06:15'),
(4, 1, 5, 'ROTEAMENTO', '{\"to_secretaria_id\":2}', '2026-03-30 20:07:49'),
(5, 1, 5, 'ROTEAMENTO', '{\"to_secretaria_id\":2}', '2026-03-30 20:08:00'),
(6, 1, 5, 'DESPACHO_SECRETARIA', '{\"text\":\"encaminhar pra obras\"}', '2026-03-30 20:08:10'),
(7, 1, 5, 'PRIORIDADE', '{\"priority\":\"ALTA\"}', '2026-03-30 20:08:12'),
(8, 1, 5, 'ROTEAMENTO', '{\"to_secretaria_id\":2}', '2026-03-30 20:08:16'),
(9, 1, 4, 'ATRIBUICAO_TECNICO', '{\"assigned_user_id\":null,\"info\":\"Secretaria sem técnicos. Encaminhado sem atribuição.\"}', '2026-03-30 20:08:48'),
(10, 1, 4, 'DESPACHO_SECRETARIA', '{\"text\":\"encaminhar pra obras\"}', '2026-03-30 20:09:19'),
(11, 1, 4, 'DESPACHO_SECRETARIA', '{\"text\":\"encaminhar pra obras\"}', '2026-03-30 20:09:32'),
(12, 1, 5, 'ROTEAMENTO', '{\"to_secretaria_id\":2}', '2026-03-30 20:10:57'),
(13, 1, 4, 'DESPACHO_SECRETARIA', '{\"text\":\"resolvido\"}', '2026-03-30 20:11:41'),
(14, 1, 4, 'STATUS', '{\"from\":\"EM_ANALISE\",\"to\":\"ENCAMINHADA\",\"resolution_tag\":null}', '2026-03-30 20:16:12'),
(15, 1, 4, 'DESPACHO_SECRETARIA', '{\"text\":\"resolvido\"}', '2026-03-30 20:16:29'),
(16, 1, 4, 'STATUS', '{\"from\":\"EM_ANALISE\",\"to\":\"RECEBIDA_SECRETARIA\",\"resolution_tag\":null}', '2026-03-30 20:16:44'),
(17, 1, 4, 'STATUS', '{\"from\":\"RECEBIDA_SECRETARIA\",\"to\":\"EM_ANALISE\",\"resolution_tag\":null}', '2026-03-30 20:16:49'),
(18, 1, 4, 'STATUS', '{\"from\":\"EM_ANALISE\",\"to\":\"EM_ANALISE\",\"resolution_tag\":\"RESOLVIDO\"}', '2026-03-30 20:16:50'),
(19, 1, 4, 'STATUS', '{\"from\":\"EM_ANALISE\",\"to\":\"EM_ANALISE\",\"resolution_tag\":\"RESOLVIDO\"}', '2026-03-30 20:17:05'),
(20, 1, 4, 'DESPACHO_SECRETARIA', '{\"text\":\"resolvido\"}', '2026-03-30 20:17:16'),
(21, 1, 4, 'STATUS', '{\"from\":\"EM_ANALISE\",\"to\":\"EM_EXECUCAO\",\"resolution_tag\":null}', '2026-03-30 20:17:43'),
(22, 1, 4, 'STATUS', '{\"from\":\"EM_EXECUCAO\",\"to\":\"PARCIALMENTE_RESOLVIDA\",\"resolution_tag\":null}', '2026-03-30 20:17:52'),
(23, 1, 4, 'STATUS', '{\"from\":\"PARCIALMENTE_RESOLVIDA\",\"to\":\"RESOLVIDA\",\"resolution_tag\":null}', '2026-03-30 20:17:56'),
(24, 2, 10, 'DEMANDA_CRIADA', '{\"title\":\"Pintura da Sala no 9º\",\"priority\":\"URGENTE\",\"origin\":{\"user_id\":10,\"secretaria_id\":1,\"setor_id\":null,\"unidade_id\":1}}', '2026-03-30 20:19:23'),
(25, 2, 5, 'COMENTARIO', '{\"message\":\"Será encaminhado para secretaria de obras, a cor é a #2f0370 o roxo esmeralda , padrão da gestão, 2026, tinta acrilica semibrilho, a sala o Subsecretario passou que é de 20m² tem forro, e piso de cerâmica.\"}', '2026-03-30 20:22:46'),
(26, 2, 5, 'DESPACHO_SECRETARIA', '{\"text\":\"Encaminho para o setor competente\"}', '2026-03-30 20:22:57'),
(27, 2, 5, 'ROTEAMENTO', '{\"to_secretaria_id\":2}', '2026-03-30 20:23:00'),
(28, 2, 4, 'DESPACHO_SECRETARIA', '{\"text\":\"Encaminho para o setor competente\"}', '2026-03-30 20:23:58'),
(29, 2, 4, 'STATUS', '{\"from\":\"EM_ANALISE\",\"to\":\"EM_ANALISE\",\"resolution_tag\":\"Recebido pela Secretaria\"}', '2026-03-30 20:24:26'),
(30, 2, 4, 'DESPACHO_SECRETARIA', '{\"text\":\"Recebido pela secretaria\"}', '2026-03-30 20:25:16'),
(31, 2, 4, 'STATUS', '{\"from\":\"EM_ANALISE\",\"to\":\"EM_ANALISE\",\"resolution_tag\":null}', '2026-03-30 20:25:52'),
(32, 2, 4, 'STATUS', '{\"from\":\"EM_ANALISE\",\"to\":\"EM_ANALISE\",\"resolution_tag\":\"FALTA_MATERIAL\"}', '2026-03-30 20:26:08'),
(33, 2, 4, 'STATUS', '{\"from\":\"EM_ANALISE\",\"to\":\"PARCIALMENTE_RESOLVIDA\",\"resolution_tag\":\"FALTA_MATERIAL\"}', '2026-03-30 20:27:03'),
(34, 2, 4, 'STATUS', '{\"from\":\"PARCIALMENTE_RESOLVIDA\",\"to\":\"RESOLVIDA\",\"resolution_tag\":\"RESOLVIDO\"}', '2026-03-30 20:28:29'),
(35, 2, 10, 'PRIORIDADE', '{\"priority\":\"BAIXA\"}', '2026-03-31 16:10:30'),
(36, 3, 3, 'DEMANDA_CRIADA', '{\"title\":\"Pintura do prédio da emater sala do meio ambiente\",\"priority\":\"MEDIA\",\"origin\":{\"user_id\":3,\"secretaria_id\":2,\"setor_id\":null,\"unidade_id\":null}}', '2026-03-31 17:56:40'),
(37, 4, 6, 'DEMANDA_CRIADA', '{\"title\":\"TESTE SOM\",\"priority\":\"MEDIA\",\"origin\":{\"user_id\":6,\"secretaria_id\":4,\"setor_id\":null,\"unidade_id\":null}}', '2026-03-31 18:14:05'),
(38, 4, 6, 'PRIORIDADE', '{\"priority\":\"URGENTE\"}', '2026-03-31 18:22:40'),
(39, 4, 6, 'STATUS', '{\"from\":\"ABERTA\",\"to\":\"RECEBIDA_SECRETARIA\",\"resolution_tag\":null}', '2026-03-31 18:26:16');

-- --------------------------------------------------------

--
-- Estrutura para tabela `roles`
--

CREATE TABLE `roles` (
  `id` int(10) UNSIGNED NOT NULL,
  `key` varchar(40) NOT NULL,
  `name` varchar(120) NOT NULL,
  `level` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `roles`
--

INSERT INTO `roles` (`id`, `key`, `name`, `level`, `created_at`, `updated_at`) VALUES
(1, 'ADMINISTRADOR', 'Administrador', 100, '2026-03-28 17:13:04', NULL),
(2, 'PREFEITO', 'Prefeito/Gestor', 90, '2026-03-28 17:13:04', NULL),
(3, 'SECRETARIO', 'Secretário', 70, '2026-03-28 17:13:04', NULL),
(4, 'DIRETOR', 'Diretor/Setor', 50, '2026-03-28 17:13:04', NULL),
(5, 'TECNICO', 'Técnico', 40, '2026-03-28 17:13:04', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `secretarias`
--

CREATE TABLE `secretarias` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(160) NOT NULL,
  `secretary_user_id` int(10) UNSIGNED DEFAULT NULL,
  `email` varchar(190) DEFAULT NULL,
  `phone` varchar(40) DEFAULT NULL,
  `address_full` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `sla_hours_default` int(11) NOT NULL DEFAULT 48,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `secretarias`
--

INSERT INTO `secretarias` (`id`, `name`, `secretary_user_id`, `email`, `phone`, `address_full`, `latitude`, `longitude`, `sla_hours_default`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Secretaria Municipal de Educação', 5, 'educacao@traipu.al.gov.br', '(00) 0000-0001', 'Centro, Rua Principal, 100 - Município/UF', -23.5505200, -46.6333080, 24, 1, '2026-03-28 17:13:04', '2026-03-30 19:23:58'),
(2, 'Secretaria Municipal de Urbanismo, Viação, Obras e Iluminação', 4, 'obras@traipu.al.gov.br', '(00) 0000-0002', 'Centro, Rua das Obras, 200 - Município/UF', -23.5510000, -46.6340000, 72, 1, '2026-03-28 17:13:04', '2026-03-30 19:21:31'),
(3, 'Secretaria Municipal de Saúde', 2, 'saude@traipu.al.gov.br', '(00) 0000-0003', 'Centro, Av. da Saúde, 300 - Município/UF', -23.5520000, -46.6350000, 48, 1, '2026-03-28 17:13:04', '2026-03-30 19:22:02'),
(4, 'Secretaria Municipal de Governo', 3, 'geraldegoverno@traipu.al.gov.br', '(00) 0000-0004', 'Centro, Av. da Educação, 400 - Município/UF', -23.5530000, -46.6360000, 48, 1, '2026-03-28 17:13:04', '2026-03-30 19:19:00'),
(5, 'Secretaria Municipal de Administração', 7, 'adm@traipu.al.gov.br', NULL, NULL, NULL, NULL, 48, 1, '2026-03-30 19:24:23', '2026-03-30 19:25:31'),
(6, 'Gabinete do Prefeito', NULL, 'prefeito@traipu.al.gov.br', NULL, NULL, NULL, NULL, 48, 1, '2026-03-30 19:27:46', NULL),
(7, 'Secretaria Municipal de Ciência e Tecnologia', NULL, 'secti@traipu.al.gov.br', NULL, NULL, NULL, NULL, 48, 1, '2026-03-30 19:51:02', NULL),
(8, 'Secretaria Municipal de Meio Ambiente', 6, 'semam.traipu@gmail.com', 'NULL', NULL, NULL, NULL, 48, 1, '2026-03-31 18:19:25', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `setores`
--

CREATE TABLE `setores` (
  `id` int(10) UNSIGNED NOT NULL,
  `secretaria_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(160) NOT NULL,
  `responsible_user_id` int(10) UNSIGNED DEFAULT NULL,
  `email` varchar(190) DEFAULT NULL,
  `phone` varchar(40) DEFAULT NULL,
  `address_full` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `setores`
--

INSERT INTO `setores` (`id`, `secretaria_id`, `name`, `responsible_user_id`, `email`, `phone`, `address_full`, `latitude`, `longitude`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 2, 'Manutenção Hidraúlica', NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-03-28 17:13:04', '2026-03-30 19:34:00'),
(2, 2, 'Iluminação', NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-03-28 17:13:04', '2026-03-30 19:33:22'),
(3, 2, 'Manutenção Predial', NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-03-28 17:13:04', '2026-03-30 19:33:40'),
(4, 4, 'Transporte Escolar', NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-03-28 17:13:04', '2026-03-30 19:33:28');

-- --------------------------------------------------------

--
-- Estrutura para tabela `sla`
--

CREATE TABLE `sla` (
  `id` int(10) UNSIGNED NOT NULL,
  `secretaria_id` int(10) UNSIGNED DEFAULT NULL,
  `categoria_id` int(10) UNSIGNED DEFAULT NULL,
  `subcategoria_id` int(10) UNSIGNED DEFAULT NULL,
  `hours` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `sla`
--

INSERT INTO `sla` (`id`, `secretaria_id`, `categoria_id`, `subcategoria_id`, `hours`, `created_at`) VALUES
(1, 1, 3, NULL, 12, '2026-03-28 17:13:04'),
(2, 1, NULL, NULL, 24, '2026-03-28 17:13:04');

-- --------------------------------------------------------

--
-- Estrutura para tabela `subcategorias`
--

CREATE TABLE `subcategorias` (
  `id` int(10) UNSIGNED NOT NULL,
  `categoria_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(160) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `subcategorias`
--

INSERT INTO `subcategorias` (`id`, `categoria_id`, `name`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Substituição de HD e Memoria RAM', 1, '2026-03-28 17:13:04', '2026-03-30 19:48:46'),
(2, 1, 'Solicitação de Som', 1, '2026-03-28 17:13:04', '2026-03-30 19:48:58'),
(3, 5, 'Solicitação de Limpeza de Ar-condicionado', 1, '2026-03-28 17:13:04', '2026-03-30 19:49:43'),
(4, 5, 'Solicitação de Instalação de Ar-condicionado', 1, '2026-03-28 17:13:04', '2026-03-30 19:49:29'),
(5, 1, 'Solicitação de Instalação de Internet', 1, '2026-03-28 17:13:04', '2026-03-30 19:50:05'),
(6, 4, 'Solicitação de Pintura', 1, '2026-03-28 17:13:04', '2026-03-30 19:49:56');

-- --------------------------------------------------------

--
-- Estrutura para tabela `unidades`
--

CREATE TABLE `unidades` (
  `id` int(10) UNSIGNED NOT NULL,
  `secretaria_id` int(10) UNSIGNED DEFAULT NULL,
  `setor_id` int(10) UNSIGNED DEFAULT NULL,
  `name` varchar(200) NOT NULL,
  `type` varchar(80) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `unidades`
--

INSERT INTO `unidades` (`id`, `secretaria_id`, `setor_id`, `name`, `type`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 'Escola Municipal de Ed. Básica Joquim Gomes', 'Escola', 1, '2026-03-30 19:32:46', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `role_id` int(10) UNSIGNED NOT NULL,
  `secretaria_id` int(10) UNSIGNED DEFAULT NULL,
  `setor_id` int(10) UNSIGNED DEFAULT NULL,
  `unidade_id` int(10) UNSIGNED DEFAULT NULL,
  `name` varchar(160) NOT NULL,
  `email` varchar(190) NOT NULL,
  `phone` varchar(40) DEFAULT NULL,
  `address_full` varchar(255) DEFAULT NULL,
  `job_title` varchar(120) DEFAULT NULL,
  `photo` text NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `users`
--

INSERT INTO `users` (`id`, `role_id`, `secretaria_id`, `setor_id`, `unidade_id`, `name`, `email`, `phone`, `address_full`, `job_title`, `photo`, `password_hash`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, NULL, NULL, 'Admin', 'admin@localhost', '(00) 0000-9999', 'Centro, Prefeitura, 1 - Município/UF', 'Administrador do Sistema', '', '$2y$10$EfTlxjAKFKhevhSHej24BedRcnsqgy8M6M.ZJjlsHz273HHrnUmRe', 1, '2026-03-28 17:13:04', NULL),
(2, 3, 3, NULL, NULL, 'Haroldo José Barbosa Canuto', 'saude@traipu.al.gov.br', '(00) 90000-0001', 'Centro, Av. da Educação, 400 - Município/UF', 'Secretário', '', '$2y$10$EfTlxjAKFKhevhSHej24BedRcnsqgy8M6M.ZJjlsHz273HHrnUmRe', 1, '2026-03-28 17:13:04', '2026-03-30 19:22:39'),
(3, 1, 4, NULL, NULL, 'Roberto Olindino Matos Neto', 'governo@traipu.al.gov.br', '(00) 90000-0002', 'Bairro Escola, Rua da Escola, 10 - Município/UF', 'Secretário', '', '$2y$10$Xe.eb8ilmdbi.CU4M4I4J.hRoShWsMMQwXhYjv5Mx2rZ4Xfbf5wu.', 1, '2026-03-28 17:13:04', '2026-03-31 22:17:44'),
(4, 3, 2, NULL, NULL, 'Marcondes dos Santos Tavares', 'obras@traipu.al.gov.br', '(00) 90000-0101', 'Centro, Rua Principal, 100 - Município/UF', 'Secretário', '', '$2y$10$aARUZ5/CEmChfEL1yBE49OFC/UBNq8bnrmhChRpL.macSahr3DuDy', 1, '2026-03-28 17:13:04', '2026-03-31 18:03:11'),
(5, 3, 1, NULL, NULL, 'Reginaldo Farias Gomes dos Santos', 'educacao@traipu.al.gov.br', '(00) 90000-0102', 'Centro, Rua Principal, 100 - Sala TI', 'Secretário', '', '$2y$10$pVw8Je43MxAIg8nEZW38HeeIerQ29rABuk/buBdajZeEpUNh4KjLm', 1, '2026-03-28 17:13:04', '2026-03-30 20:04:57'),
(6, 1, 8, NULL, NULL, 'Mauricio Maciel Vaz Cavalcante Machado', 'mauricio.machado@traipu.al.gov.br', '82-982313029', 'Rodovia Governador José Tavares, 01', 'Secretário', 'user_6_1774895711.png', '$2y$10$WZnjhjgBOWZmy1DRX2GLQuRERIC3wgWowF74vIFDwLa8v5CpoPT6S', 1, '2026-03-28 17:21:18', '2026-03-31 22:30:50'),
(7, 3, 5, NULL, NULL, 'José Mauricio de Mello Neves Júnior', 'adm@traipu.al.gov.br', NULL, NULL, 'Secretário', '', '$2y$10$mj4U.EJ6NvGKmyVyJzdONe0/9w8Umb21zIeIbcF/72tAmoO43zCL.', 1, '2026-03-30 19:25:12', NULL),
(8, 2, 6, NULL, NULL, 'Manuel Lucas Kummer Freitas dos Santos', 'prefeito@traipu.al.gov.br', NULL, NULL, 'Prefeito', '', '$2y$10$gT8NkovqcurxoDZOAGOZxOo3uneLGWnyCPFbIFneov4qrtKbkijz.', 1, '2026-03-30 19:28:16', NULL),
(9, 2, NULL, NULL, NULL, 'Marcos Antonio dos Santos', 'marcos.santos@traipu.al.gov.br', NULL, NULL, 'Auditor', '', '$2y$10$Xn0HkH0eKPQPPLTm9Izs6ulXMLG8r/HO2oQULqgJnrgmJ6DDtFzxe', 1, '2026-03-30 19:28:44', NULL),
(10, 1, 1, NULL, 1, 'Erinaldo dos Santos Oliveira', 'erinaldo@educacaotraipu', '82 993742029', 'Povoado Lagoinha, Sn, Zona Rural', 'Diretor', '', '$2y$10$fFRfuYKQEQK7Vemm8ovb8.1idBJc77I5J7bo0/ooR0.6Fj42hZcdu', 1, '2026-03-30 19:33:00', '2026-03-31 20:09:12'),
(11, 3, 7, NULL, NULL, 'Carlos Alberto', 'carlos@secti', NULL, NULL, 'Secretário', '', '$2y$10$poF.WpxtTQfoE2Sw3HWHW.YVY3oNbKcGdZvbLBCdLvjSEer0RGHN6', 1, '2026-03-30 19:51:28', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `user_audit_log`
--

CREATE TABLE `user_audit_log` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `action` varchar(60) NOT NULL,
  `method` varchar(10) DEFAULT NULL,
  `path` varchar(255) DEFAULT NULL,
  `ip_address` varchar(64) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `user_audit_log`
--

INSERT INTO `user_audit_log` (`id`, `user_id`, `action`, `method`, `path`, `ip_address`, `created_at`) VALUES
(1, 10, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 18:27:22'),
(2, 10, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:27:22'),
(3, 10, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:27:25'),
(4, 10, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 18:27:30'),
(5, 10, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:27:40'),
(6, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:27:45'),
(7, 10, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 18:27:50'),
(8, 10, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:27:55'),
(9, 10, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:28:10'),
(10, 10, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 18:28:10'),
(11, 10, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:28:25'),
(12, 10, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:28:45'),
(13, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:28:45'),
(14, 10, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 18:28:45'),
(15, 10, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 18:29:13'),
(16, 10, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:29:14'),
(17, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:29:18'),
(18, 5, 'REQUEST', 'GET', '/demandas/2', '170.247.196.97', '2026-03-31 18:29:20'),
(19, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:29:20'),
(20, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:29:21'),
(21, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:29:22'),
(22, 10, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:29:25'),
(23, 5, 'REQUEST', 'GET', '/relatorios/demandas', '170.247.196.97', '2026-03-31 18:29:26'),
(24, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:29:26'),
(25, 5, 'REQUEST', 'GET', '/demandas/relatorio/pdf', '170.247.196.97', '2026-03-31 18:29:27'),
(26, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:29:29'),
(27, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:29:29'),
(28, 10, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 18:29:30'),
(29, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:29:32'),
(30, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:29:32'),
(31, 5, 'REQUEST', 'GET', '/monitoramento/operadores/acoes', '170.247.196.97', '2026-03-31 18:29:35'),
(32, 10, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:29:40'),
(33, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:29:40'),
(34, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:29:40'),
(35, 5, 'REQUEST', 'GET', '/monitoramento/operadores/acoes', '170.247.196.97', '2026-03-31 18:29:41'),
(36, 10, 'REQUEST', 'GET', '/demandas', '170.247.196.97', '2026-03-31 18:29:45'),
(37, 10, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:29:46'),
(38, 10, 'REQUEST', 'GET', '/demandas', '170.247.196.97', '2026-03-31 18:29:46'),
(39, 10, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:29:46'),
(40, 10, 'REQUEST', 'GET', '/', '170.247.196.97', '2026-03-31 18:29:46'),
(41, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:29:50'),
(42, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:29:51'),
(43, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:30:07'),
(44, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:30:22'),
(45, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:30:22'),
(46, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:30:22'),
(47, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:30:38'),
(48, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:30:53'),
(49, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:30:53'),
(50, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:30:53'),
(51, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:31:09'),
(52, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:31:24'),
(53, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:31:24'),
(54, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:31:24'),
(55, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:31:40'),
(56, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:31:55'),
(57, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:31:55'),
(58, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:31:55'),
(59, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:32:11'),
(60, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:32:26'),
(61, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:32:26'),
(62, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:32:26'),
(63, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:32:42'),
(64, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:32:57'),
(65, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:32:57'),
(66, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:32:57'),
(67, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:33:13'),
(68, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:33:28'),
(69, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:33:28'),
(70, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:33:29'),
(71, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:33:44'),
(72, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:33:59'),
(73, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:33:59'),
(74, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:33:59'),
(75, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:34:15'),
(76, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:34:40'),
(77, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:34:40'),
(78, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:34:41'),
(79, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:34:56'),
(80, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:35:11'),
(81, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:35:11'),
(82, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:35:11'),
(83, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:35:27'),
(84, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:35:42'),
(85, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:35:42'),
(86, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:35:42'),
(87, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:35:58'),
(88, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:36:13'),
(89, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:36:13'),
(90, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:36:13'),
(91, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:36:29'),
(92, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:36:44'),
(93, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:36:44'),
(94, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:36:44'),
(95, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:37:00'),
(96, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:37:15'),
(97, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:37:15'),
(98, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:37:15'),
(99, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:37:31'),
(100, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:37:46'),
(101, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:37:46'),
(102, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:37:46'),
(103, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:38:02'),
(104, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:38:17'),
(105, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:38:17'),
(106, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:38:17'),
(107, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:38:33'),
(108, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:38:48'),
(109, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:38:48'),
(110, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:38:48'),
(111, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:39:04'),
(112, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:39:19'),
(113, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:39:19'),
(114, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:39:19'),
(115, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:39:35'),
(116, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:39:50'),
(117, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:39:50'),
(118, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:39:50'),
(119, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:40:06'),
(120, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:40:21'),
(121, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:40:21'),
(122, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:40:21'),
(123, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:40:37'),
(124, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:40:52'),
(125, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:40:52'),
(126, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:40:52'),
(127, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:41:08'),
(128, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:41:23'),
(129, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:41:23'),
(130, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:41:23'),
(131, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:41:39'),
(132, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:41:54'),
(133, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:41:54'),
(134, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:41:54'),
(135, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:42:10'),
(136, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:42:25'),
(137, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:42:25'),
(138, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:42:25'),
(139, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:42:41'),
(140, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:42:56'),
(141, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:42:56'),
(142, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:42:56'),
(143, 10, 'REQUEST', 'GET', '/', '170.247.196.97', '2026-03-31 18:48:17'),
(144, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:48:20'),
(145, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:48:21'),
(146, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:48:21'),
(147, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:48:21'),
(148, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:48:22'),
(149, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:48:22'),
(150, 10, 'REQUEST', 'POST', '/logout', '170.247.196.97', '2026-03-31 18:48:26'),
(151, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:48:27'),
(152, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:48:28'),
(153, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:48:28'),
(154, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:48:29'),
(155, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:48:30'),
(156, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:48:30'),
(157, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:48:31'),
(158, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:48:32'),
(159, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:48:32'),
(160, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:48:33'),
(161, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:48:48'),
(162, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:48:54'),
(163, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:48:54'),
(164, 6, 'REQUEST', 'GET', '/', '170.247.196.97', '2026-03-31 18:48:59'),
(165, 6, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:49:02'),
(166, 6, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:49:03'),
(167, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:49:10'),
(168, 6, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:49:18'),
(169, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:49:25'),
(170, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:49:25'),
(171, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:49:25'),
(172, 6, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:49:33'),
(173, 6, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:49:33'),
(174, 6, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:49:33'),
(175, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:49:41'),
(176, 6, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:49:49'),
(177, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:49:56'),
(178, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:49:56'),
(179, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:49:56'),
(180, 6, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:50:04'),
(181, 6, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:50:04'),
(182, 6, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:50:04'),
(183, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:50:12'),
(184, 6, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:50:20'),
(185, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:50:27'),
(186, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:50:27'),
(187, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:50:27'),
(188, 5, 'REQUEST', 'GET', '/monitoramento/operadores/acoes', '170.247.196.97', '2026-03-31 18:50:34'),
(189, 6, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:50:35'),
(190, 6, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:50:35'),
(191, 6, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:50:35'),
(192, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:50:38'),
(193, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:50:38'),
(194, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:50:41'),
(195, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:50:41'),
(196, 6, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:50:51'),
(197, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:50:57'),
(198, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:51:00'),
(199, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:51:00'),
(200, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:51:16'),
(201, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:51:31'),
(202, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:51:31'),
(203, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:51:31'),
(204, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:51:47'),
(205, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:52:02'),
(206, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:52:02'),
(207, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:52:02'),
(208, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:52:18'),
(209, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:52:33'),
(210, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:52:33'),
(211, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:52:33'),
(212, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:52:49'),
(213, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:53:04'),
(214, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:53:04'),
(215, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:53:04'),
(216, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:53:20'),
(217, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:53:35'),
(218, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:53:35'),
(219, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:53:35'),
(220, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:53:51'),
(221, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:54:06'),
(222, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:54:06'),
(223, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:54:06'),
(224, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:54:22'),
(225, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:54:37'),
(226, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:54:37'),
(227, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:54:37'),
(228, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:54:53'),
(229, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:55:08'),
(230, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:55:08'),
(231, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:55:08'),
(232, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:55:24'),
(233, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:55:39'),
(234, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:55:39'),
(235, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:55:39'),
(236, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:55:55'),
(237, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:56:10'),
(238, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:56:10'),
(239, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:56:10'),
(240, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:56:26'),
(241, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:56:41'),
(242, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:56:41'),
(243, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:56:41'),
(244, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:56:57'),
(245, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:57:12'),
(246, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:57:12'),
(247, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:57:12'),
(248, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:57:28'),
(249, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:57:43'),
(250, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:57:43'),
(251, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:57:43'),
(252, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:57:59'),
(253, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:58:14'),
(254, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:58:14'),
(255, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:58:14'),
(256, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:58:30'),
(257, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:58:45'),
(258, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:58:45'),
(259, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:58:45'),
(260, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:59:01'),
(261, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:59:16'),
(262, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:59:16'),
(263, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:59:16'),
(264, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:59:32'),
(265, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 18:59:47'),
(266, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:59:47'),
(267, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:59:47'),
(268, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:00:03'),
(269, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:00:18'),
(270, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:00:18'),
(271, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:00:18'),
(272, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:00:34'),
(273, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:00:49'),
(274, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:00:49'),
(275, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:00:49'),
(276, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:01:05'),
(277, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:01:20'),
(278, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:01:20'),
(279, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:01:20'),
(280, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:01:36'),
(281, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:01:51'),
(282, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:01:51'),
(283, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:01:51'),
(284, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:02:02'),
(285, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:02:02'),
(286, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:02:03'),
(287, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:02:03'),
(288, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:02:19'),
(289, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:02:34'),
(290, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:02:34'),
(291, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:02:34'),
(292, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:02:50'),
(293, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:03:05'),
(294, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:03:05'),
(295, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:03:05'),
(296, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:03:21'),
(297, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:03:36'),
(298, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:03:36'),
(299, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:03:36'),
(300, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:03:52'),
(301, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:04:07'),
(302, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:04:07'),
(303, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:04:07'),
(304, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:04:23'),
(305, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:04:38'),
(306, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:04:38'),
(307, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:04:38'),
(308, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:04:54'),
(309, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:05:09'),
(310, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:05:09'),
(311, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:05:09'),
(312, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:05:25'),
(313, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:05:40'),
(314, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:05:40'),
(315, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:05:40'),
(316, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:05:56'),
(317, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:06:11'),
(318, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:06:11'),
(319, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:06:11'),
(320, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:06:27'),
(321, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:06:42'),
(322, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:06:42'),
(323, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:06:42'),
(324, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:06:58'),
(325, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:07:13'),
(326, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:07:13'),
(327, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:07:13'),
(328, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:07:29'),
(329, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:07:44'),
(330, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:07:44'),
(331, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:07:44'),
(332, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:08:00'),
(333, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:08:15'),
(334, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:08:15'),
(335, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:08:15'),
(336, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:08:31'),
(337, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:08:45'),
(338, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:08:45'),
(339, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:08:45'),
(340, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:08:46'),
(341, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:08:46'),
(342, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:08:47'),
(343, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:08:47'),
(344, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:08:48'),
(345, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:08:48'),
(346, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:08:48'),
(347, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:08:48'),
(348, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:09:04'),
(349, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:09:19'),
(350, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:09:19'),
(351, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:09:19'),
(352, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:09:35'),
(353, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:09:50'),
(354, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:09:50'),
(355, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:09:50'),
(356, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:10:06'),
(357, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:10:21'),
(358, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:10:21'),
(359, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:10:21'),
(360, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:10:37'),
(361, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:10:52'),
(362, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:10:52'),
(363, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:10:52'),
(364, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:11:08'),
(365, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:11:23'),
(366, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:11:23'),
(367, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:11:23'),
(368, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:11:39'),
(369, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:11:54'),
(370, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:11:54'),
(371, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:11:54'),
(372, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:12:10'),
(373, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:12:25'),
(374, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:12:25'),
(375, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:12:25'),
(376, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:12:41'),
(377, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:12:56'),
(378, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:12:56'),
(379, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:12:56'),
(380, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:13:12'),
(381, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:13:27'),
(382, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:13:27'),
(383, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:13:27'),
(384, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:13:43'),
(385, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:13:58'),
(386, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:13:58'),
(387, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:13:58'),
(388, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:14:14'),
(389, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:14:29'),
(390, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:14:29'),
(391, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:14:29'),
(392, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:14:45'),
(393, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:15:00'),
(394, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:15:00'),
(395, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:15:00'),
(396, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:15:16'),
(397, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:15:31'),
(398, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:15:31'),
(399, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:15:31'),
(400, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:15:47'),
(401, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:16:02'),
(402, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:16:02'),
(403, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:16:02'),
(404, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:16:18'),
(405, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:16:33'),
(406, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:16:33'),
(407, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:16:33'),
(408, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:16:49'),
(409, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:17:04'),
(410, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:17:04'),
(411, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:17:04'),
(412, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:17:20'),
(413, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:17:35'),
(414, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:17:35'),
(415, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:17:35'),
(416, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:17:51'),
(417, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:18:06'),
(418, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:18:06'),
(419, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:18:06'),
(420, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:18:22'),
(421, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:18:37'),
(422, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:18:37'),
(423, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:18:37'),
(424, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:18:53'),
(425, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:19:08'),
(426, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:19:08'),
(427, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:19:08'),
(428, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:19:24'),
(429, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:19:39'),
(430, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:19:39'),
(431, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:19:39'),
(432, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:19:55'),
(433, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:20:10'),
(434, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:20:10'),
(435, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:20:10'),
(436, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:20:26'),
(437, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:20:41'),
(438, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:20:41'),
(439, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:20:41'),
(440, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:20:57'),
(441, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:21:12'),
(442, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:21:12'),
(443, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:21:12'),
(444, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:21:28'),
(445, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:21:43'),
(446, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:21:43'),
(447, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:21:43'),
(448, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:21:59'),
(449, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:22:14'),
(450, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:22:14'),
(451, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:22:14'),
(452, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:22:30'),
(453, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:22:45'),
(454, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:22:45'),
(455, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:22:45'),
(456, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:23:01'),
(457, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:23:16'),
(458, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:23:16'),
(459, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:23:16'),
(460, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:23:24'),
(461, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:23:25'),
(462, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:23:25'),
(463, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:23:25'),
(464, 5, 'REQUEST', 'GET', '/monitoramento/operadores/acoes', '170.247.196.97', '2026-03-31 19:23:27'),
(465, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:23:29'),
(466, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:23:29'),
(467, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:23:29'),
(468, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:23:29'),
(469, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:23:45'),
(470, 10, 'LOGIN', 'POST', '/login', '170.247.196.97', '2026-03-31 19:23:45'),
(471, 10, 'REQUEST', 'POST', '/login', '170.247.196.97', '2026-03-31 19:23:45'),
(472, 10, 'REQUEST', 'GET', '/', '170.247.196.97', '2026-03-31 19:23:46'),
(473, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:23:50'),
(474, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:23:50'),
(475, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:23:51'),
(476, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:23:51'),
(477, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:23:52'),
(478, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:23:52'),
(479, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:23:53'),
(480, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:23:53'),
(481, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:23:53'),
(482, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:23:53'),
(483, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:23:53'),
(484, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:23:54'),
(485, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:23:55'),
(486, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:23:56'),
(487, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:23:56'),
(488, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:23:56'),
(489, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:24:12'),
(490, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:24:27'),
(491, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:24:27'),
(492, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:24:27'),
(493, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:24:43'),
(494, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:24:58'),
(495, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:24:58'),
(496, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:24:58'),
(497, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:25:15'),
(498, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:25:29'),
(499, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:25:29'),
(500, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:25:29'),
(501, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:25:45'),
(502, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 19:26:00'),
(503, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:26:00'),
(504, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:26:00'),
(505, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:26:16'),
(506, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 15:26:31'),
(507, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:26:31'),
(508, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:26:31'),
(509, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:26:47'),
(510, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 15:27:02'),
(511, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:27:02'),
(512, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:27:02'),
(513, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:27:18'),
(514, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 15:27:33'),
(515, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:27:33'),
(516, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:27:33'),
(517, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:27:49'),
(518, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:28:04'),
(519, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 15:28:04'),
(520, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:28:04'),
(521, 10, 'REQUEST', 'GET', '/', '170.247.196.97', '2026-03-31 15:28:05'),
(522, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 15:28:07'),
(523, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:28:07'),
(524, 10, 'REQUEST', 'GET', '/demandas', '170.247.196.97', '2026-03-31 15:28:11'),
(525, 10, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:28:11'),
(526, 10, 'REQUEST', 'POST', '/logout', '170.247.196.97', '2026-03-31 15:28:12'),
(527, 10, 'LOGOUT', 'POST', '/logout', '170.247.196.97', '2026-03-31 15:28:12'),
(528, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 15:28:13'),
(529, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:28:14'),
(530, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 15:28:15'),
(531, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:28:15'),
(532, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 15:28:15'),
(533, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:28:15'),
(534, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 15:28:20'),
(535, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:28:21'),
(536, 5, 'REQUEST', 'GET', '/monitoramento/operadores/acoes', '170.247.196.97', '2026-03-31 15:28:22'),
(537, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 15:28:31'),
(538, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:28:31'),
(539, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:28:46');
INSERT INTO `user_audit_log` (`id`, `user_id`, `action`, `method`, `path`, `ip_address`, `created_at`) VALUES
(540, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 15:28:48'),
(541, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:28:48'),
(542, 5, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 15:28:48'),
(543, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:28:49'),
(544, 5, 'REQUEST', 'GET', '/relatorios/demandas', '170.247.196.97', '2026-03-31 15:28:53'),
(545, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:28:53'),
(546, 5, 'REQUEST', 'GET', '/demandas/relatorio/pdf', '170.247.196.97', '2026-03-31 15:28:54'),
(547, 6, 'LOGIN', 'POST', '/login', '170.247.196.97', '2026-03-31 15:29:03'),
(548, 6, 'REQUEST', 'POST', '/login', '170.247.196.97', '2026-03-31 15:29:03'),
(549, 6, 'REQUEST', 'GET', '/', '170.247.196.97', '2026-03-31 15:29:03'),
(550, 6, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 15:29:05'),
(551, 6, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:29:06'),
(552, 6, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 15:29:07'),
(553, 6, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:29:07'),
(554, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:29:08'),
(555, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 15:29:14'),
(556, 6, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 15:29:20'),
(557, 6, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:29:21'),
(558, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:29:24'),
(559, 6, 'REQUEST', 'GET', '/monitoramento/operadores/acoes', '170.247.196.97', '2026-03-31 15:29:28'),
(560, 6, 'REQUEST', 'GET', '/monitoramento/operadores/acoes', '170.247.196.97', '2026-03-31 15:29:29'),
(561, 6, 'REQUEST', 'GET', '/monitoramento/operadores/acoes', '170.247.196.97', '2026-03-31 15:29:31'),
(562, 6, 'REQUEST', 'GET', '/monitoramento/operadores/acoes', '170.247.196.97', '2026-03-31 15:29:33'),
(563, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 15:29:34'),
(564, 6, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:29:36'),
(565, 6, 'REQUEST', 'GET', '/monitoramento/operadores/acoes', '170.247.196.97', '2026-03-31 15:29:36'),
(566, 6, 'REQUEST', 'GET', '/monitoramento/operadores/acoes', '170.247.196.97', '2026-03-31 15:29:38'),
(567, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:29:39'),
(568, 6, 'REQUEST', 'GET', '/monitoramento/operadores/acoes', '170.247.196.97', '2026-03-31 15:29:40'),
(569, 6, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:29:51'),
(570, 6, 'REQUEST', 'GET', '/monitoramento/operadores', '170.247.196.97', '2026-03-31 15:29:51'),
(571, 6, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:29:51'),
(572, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:29:54'),
(573, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 15:29:54'),
(574, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:30:09'),
(575, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 15:30:14'),
(576, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:30:24'),
(577, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:36:30'),
(578, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 15:36:30'),
(579, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 15:36:35'),
(580, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:36:46'),
(581, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:37:46'),
(582, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 15:37:46'),
(583, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 15:38:46'),
(584, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:38:46'),
(585, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:39:46'),
(586, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 15:39:46'),
(587, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:40:46'),
(588, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 15:40:46'),
(589, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 15:41:46'),
(590, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:41:46'),
(591, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 15:42:46'),
(592, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:42:46'),
(593, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:43:46'),
(594, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 15:43:46'),
(595, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:44:46'),
(596, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 15:44:46'),
(597, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 15:45:46'),
(598, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:45:46'),
(599, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 15:46:46'),
(600, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:46:46'),
(601, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:47:46'),
(602, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 15:47:46'),
(603, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 15:48:46'),
(604, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:48:46'),
(605, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 15:49:46'),
(606, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:49:46'),
(607, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 15:50:46'),
(608, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:50:46'),
(609, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:51:46'),
(610, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 15:51:46'),
(611, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:52:46'),
(612, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 15:52:46'),
(613, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:53:46'),
(614, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 15:53:46'),
(615, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 15:54:46'),
(616, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:54:46'),
(617, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:55:46'),
(618, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 15:55:46'),
(619, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 15:56:46'),
(620, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:56:46'),
(621, 10, 'LOGIN', 'POST', '/login', '45.164.53.16', '2026-03-31 15:56:56'),
(622, 10, 'REQUEST', 'POST', '/login', '45.164.53.16', '2026-03-31 15:56:56'),
(623, 10, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 15:56:56'),
(624, 10, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 15:57:06'),
(625, 10, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 15:57:10'),
(626, 10, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 15:57:23'),
(627, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 15:57:46'),
(628, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:57:46'),
(629, 10, 'REQUEST', 'GET', '/demandas', '45.164.53.16', '2026-03-31 15:57:51'),
(630, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 15:57:51'),
(631, 10, 'REQUEST', 'GET', '/demandas/2', '45.164.53.16', '2026-03-31 15:57:54'),
(632, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 15:57:54'),
(633, 10, 'REQUEST', 'GET', '/demandas/2/editar', '45.164.53.16', '2026-03-31 15:57:58'),
(634, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 15:57:58'),
(635, 10, 'REQUEST', 'GET', '/demandas/2', '45.164.53.16', '2026-03-31 15:58:01'),
(636, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 15:58:01'),
(637, 10, 'REQUEST', 'GET', '/demandas/2/andamento/pdf', '45.164.53.16', '2026-03-31 15:58:03'),
(638, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 15:58:16'),
(639, 10, 'REQUEST', 'POST', '/demandas/2/status', '45.164.53.16', '2026-03-31 15:58:22'),
(640, 10, 'REQUEST', 'GET', '/demandas/2', '45.164.53.16', '2026-03-31 15:58:22'),
(641, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 15:58:23'),
(642, 10, 'REQUEST', 'GET', '/demandas/nova', '45.164.53.16', '2026-03-31 15:58:26'),
(643, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 15:58:26'),
(644, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 15:58:41'),
(645, 10, 'REQUEST', 'GET', '/api/v1/categorias/1/subcategorias', '45.164.53.16', '2026-03-31 15:58:42'),
(646, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 15:58:46'),
(647, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:58:46'),
(648, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 15:58:56'),
(649, 10, 'REQUEST', 'GET', '/demandas/nova', '45.164.53.16', '2026-03-31 15:58:57'),
(650, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 15:58:58'),
(651, 10, 'REQUEST', 'GET', '/relatorios/demandas', '45.164.53.16', '2026-03-31 15:58:59'),
(652, 10, 'REQUEST', 'GET', '/demandas/nova', '45.164.53.16', '2026-03-31 15:59:02'),
(653, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 15:59:05'),
(654, 10, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 15:59:07'),
(655, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 15:59:46'),
(656, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 15:59:46'),
(657, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:00:46'),
(658, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:00:46'),
(659, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:01:46'),
(660, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:01:46'),
(661, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:02:46'),
(662, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:02:46'),
(663, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:03:46'),
(664, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:03:46'),
(665, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:04:46'),
(666, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:04:46'),
(667, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:05:46'),
(668, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:05:46'),
(669, 10, 'REQUEST', 'GET', '/demandas/2', '45.164.53.16', '2026-03-31 16:06:02'),
(670, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 16:06:05'),
(671, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 16:06:20'),
(672, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 16:06:35'),
(673, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:06:46'),
(674, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:06:46'),
(675, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 16:06:50'),
(676, 10, 'REQUEST', 'GET', '/demandas', '45.164.53.16', '2026-03-31 16:06:56'),
(677, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 16:06:56'),
(678, 10, 'REQUEST', 'GET', '/demandas/1', '45.164.53.16', '2026-03-31 16:07:03'),
(679, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 16:07:04'),
(680, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 16:07:19'),
(681, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 16:07:34'),
(682, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:07:46'),
(683, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:07:46'),
(684, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 16:07:49'),
(685, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 16:08:04'),
(686, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 16:08:19'),
(687, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 16:08:34'),
(688, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:08:46'),
(689, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:08:46'),
(690, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 16:08:49'),
(691, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 16:09:04'),
(692, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 16:09:19'),
(693, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 16:09:34'),
(694, 10, 'REQUEST', 'GET', '/demandas/1', '45.164.53.16', '2026-03-31 16:09:42'),
(695, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 16:09:42'),
(696, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:09:46'),
(697, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:09:46'),
(698, 10, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 16:09:54'),
(699, 10, 'REQUEST', 'GET', '/demandas', '45.164.53.16', '2026-03-31 16:10:01'),
(700, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 16:10:01'),
(701, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 16:10:16'),
(702, 10, 'REQUEST', 'GET', '/demandas/2', '45.164.53.16', '2026-03-31 16:10:18'),
(703, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 16:10:19'),
(704, 10, 'REQUEST', 'POST', '/demandas/2/prioridade', '45.164.53.16', '2026-03-31 16:10:30'),
(705, 10, 'REQUEST', 'GET', '/demandas/2', '45.164.53.16', '2026-03-31 16:10:31'),
(706, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 16:10:31'),
(707, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:10:46'),
(708, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:10:46'),
(709, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 16:10:46'),
(710, 10, 'REQUEST', 'GET', '/admin/sla', '45.164.53.16', '2026-03-31 16:10:59'),
(711, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 16:11:00'),
(712, 10, 'REQUEST', 'GET', '/admin/sla/novo', '45.164.53.16', '2026-03-31 16:11:07'),
(713, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 16:11:07'),
(714, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 16:11:22'),
(715, 10, 'REQUEST', 'GET', '/admin/setores', '45.164.53.16', '2026-03-31 16:11:33'),
(716, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 16:11:33'),
(717, 10, 'REQUEST', 'GET', '/admin/usuarios', '45.164.53.16', '2026-03-31 16:11:35'),
(718, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 16:11:35'),
(719, 10, 'REQUEST', 'GET', '/monitoramento/operadores', '45.164.53.16', '2026-03-31 16:11:36'),
(720, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 16:11:37'),
(721, 10, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 16:11:40'),
(722, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:11:46'),
(723, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:11:46'),
(724, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:12:46'),
(725, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:12:46'),
(726, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:13:46'),
(727, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:13:46'),
(728, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:14:46'),
(729, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:14:46'),
(730, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:15:46'),
(731, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:15:46'),
(732, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:16:46'),
(733, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:16:46'),
(734, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:17:46'),
(735, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:17:46'),
(736, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:18:46'),
(737, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:18:46'),
(738, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:19:46'),
(739, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:19:46'),
(740, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:20:46'),
(741, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:20:46'),
(742, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:21:46'),
(743, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:21:46'),
(744, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:22:46'),
(745, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:22:46'),
(746, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:23:46'),
(747, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:23:46'),
(748, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:24:46'),
(749, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:24:46'),
(750, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:25:46'),
(751, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:25:46'),
(752, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:26:46'),
(753, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:26:46'),
(754, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:27:46'),
(755, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:27:46'),
(756, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:28:46'),
(757, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:28:46'),
(758, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:29:46'),
(759, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:29:46'),
(760, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:30:46'),
(761, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:30:46'),
(762, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:31:46'),
(763, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:31:46'),
(764, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:32:46'),
(765, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:32:46'),
(766, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:33:46'),
(767, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:33:46'),
(768, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:34:46'),
(769, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:34:46'),
(770, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:35:46'),
(771, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:35:46'),
(772, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:36:46'),
(773, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:36:46'),
(774, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:37:46'),
(775, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:37:46'),
(776, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:38:46'),
(777, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:38:46'),
(778, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:39:46'),
(779, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:39:46'),
(780, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:40:46'),
(781, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:40:46'),
(782, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:41:46'),
(783, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:41:46'),
(784, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:42:46'),
(785, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:42:46'),
(786, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:43:46'),
(787, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:43:46'),
(788, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:44:46'),
(789, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:44:46'),
(790, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:45:46'),
(791, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:45:46'),
(792, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:46:46'),
(793, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:46:46'),
(794, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:47:46'),
(795, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:47:46'),
(796, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:48:46'),
(797, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:48:46'),
(798, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:49:46'),
(799, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:49:46'),
(800, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:50:46'),
(801, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:50:46'),
(802, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:51:46'),
(803, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:51:46'),
(804, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:52:46'),
(805, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:52:46'),
(806, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:53:46'),
(807, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:53:46'),
(808, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:54:46'),
(809, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:54:46'),
(810, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:55:46'),
(811, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:55:46'),
(812, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:56:46'),
(813, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:56:46'),
(814, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:57:46'),
(815, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:57:46'),
(816, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:58:46'),
(817, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:58:46'),
(818, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 16:59:46'),
(819, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 16:59:46'),
(820, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:00:46'),
(821, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:00:46'),
(822, 10, 'REQUEST', 'GET', '/monitoramento/operadores', '45.164.53.16', '2026-03-31 17:01:36'),
(823, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:01:37'),
(824, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:01:46'),
(825, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:01:46'),
(826, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:01:52'),
(827, 10, 'REQUEST', 'GET', '/monitoramento/operadores', '45.164.53.16', '2026-03-31 17:02:07'),
(828, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:02:07'),
(829, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:02:07'),
(830, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:02:22'),
(831, 10, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 17:02:25'),
(832, 10, 'REQUEST', 'GET', '/demandas/nova', '45.164.53.16', '2026-03-31 17:02:30'),
(833, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:02:31'),
(834, 10, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 17:02:39'),
(835, 10, 'REQUEST', 'GET', '/demandas/2', '45.164.53.16', '2026-03-31 17:02:45'),
(836, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:02:46'),
(837, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:02:46'),
(838, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:02:46'),
(839, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:03:01'),
(840, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:03:16'),
(841, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:03:31'),
(842, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:03:46'),
(843, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:03:46'),
(844, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:03:46'),
(845, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:04:01'),
(846, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:04:16'),
(847, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:04:31'),
(848, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:04:46'),
(849, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:04:46'),
(850, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:04:46'),
(851, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:05:01'),
(852, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:05:16'),
(853, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:05:31'),
(854, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:05:46'),
(855, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:05:46'),
(856, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:05:46'),
(857, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:06:01'),
(858, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:06:16'),
(859, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:06:31'),
(860, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:06:46'),
(861, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:06:46'),
(862, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:06:46'),
(863, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:07:01'),
(864, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:07:16'),
(865, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:07:31'),
(866, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:07:46'),
(867, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:07:46'),
(868, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:07:46'),
(869, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:08:01'),
(870, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:08:16'),
(871, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:08:31'),
(872, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:08:46'),
(873, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:08:46'),
(874, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:08:46'),
(875, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:09:01'),
(876, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:09:16'),
(877, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:09:31'),
(878, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:09:46'),
(879, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:09:46'),
(880, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:09:46'),
(881, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:10:01'),
(882, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:10:16'),
(883, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:10:31'),
(884, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:10:46'),
(885, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:10:46'),
(886, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:10:46'),
(887, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:11:01'),
(888, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:11:16'),
(889, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:11:31'),
(890, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:11:46'),
(891, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:11:46'),
(892, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:11:46'),
(893, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:12:01'),
(894, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:12:16'),
(895, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:12:31'),
(896, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:12:46'),
(897, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:12:46'),
(898, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:12:46'),
(899, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:13:01'),
(900, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:13:16'),
(901, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:13:31'),
(902, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:13:46'),
(903, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:13:46'),
(904, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:13:46'),
(905, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:14:01'),
(906, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:14:16'),
(907, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:14:31'),
(908, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:14:46'),
(909, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:14:46'),
(910, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:14:46'),
(911, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:15:01'),
(912, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:15:16'),
(913, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:15:31'),
(914, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:15:46'),
(915, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:15:46'),
(916, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:15:46'),
(917, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:16:01'),
(918, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:16:16'),
(919, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:16:31'),
(920, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:16:46'),
(921, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:16:46'),
(922, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:16:46'),
(923, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:17:01'),
(924, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:17:16'),
(925, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:17:31'),
(926, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:17:46'),
(927, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:17:46'),
(928, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:17:46'),
(929, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:18:01'),
(930, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:18:16'),
(931, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:18:31'),
(932, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:18:46'),
(933, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:18:46'),
(934, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:18:46'),
(935, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:19:01'),
(936, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:19:16'),
(937, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:19:31'),
(938, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:19:46'),
(939, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:19:46'),
(940, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:19:46'),
(941, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:20:01'),
(942, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:20:16'),
(943, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:20:31'),
(944, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:20:46'),
(945, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:20:46'),
(946, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:20:46'),
(947, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:21:01'),
(948, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:21:16'),
(949, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:21:31'),
(950, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:21:46'),
(951, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:21:46'),
(952, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:21:46'),
(953, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:22:01'),
(954, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:22:16'),
(955, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:22:31'),
(956, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:22:46'),
(957, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:22:46'),
(958, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:22:46'),
(959, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:23:01'),
(960, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:23:16'),
(961, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:23:31'),
(962, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:23:46'),
(963, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:23:46'),
(964, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:23:46'),
(965, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:24:01'),
(966, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:24:16'),
(967, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:24:31'),
(968, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:24:46'),
(969, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:24:46'),
(970, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:24:46'),
(971, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:25:01'),
(972, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:25:16'),
(973, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:25:31'),
(974, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:25:46'),
(975, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:25:46'),
(976, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:25:46'),
(977, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:26:01'),
(978, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:26:16'),
(979, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:26:31'),
(980, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:26:46'),
(981, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:26:46'),
(982, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:26:46'),
(983, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:27:01'),
(984, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:27:16'),
(985, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:27:31'),
(986, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:27:46'),
(987, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:27:46'),
(988, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:27:46'),
(989, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:28:01'),
(990, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:28:16'),
(991, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:28:31'),
(992, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:28:46'),
(993, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:28:46'),
(994, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:28:46'),
(995, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:29:01'),
(996, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:29:16'),
(997, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:29:31'),
(998, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:29:46'),
(999, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:29:46'),
(1000, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:29:46'),
(1001, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:30:01'),
(1002, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:30:16'),
(1003, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:30:31'),
(1004, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:30:46'),
(1005, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:30:46'),
(1006, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:30:46'),
(1007, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:31:01'),
(1008, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:31:16'),
(1009, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:31:31'),
(1010, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:31:46'),
(1011, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:31:46'),
(1012, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:31:46'),
(1013, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:32:01'),
(1014, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:32:16'),
(1015, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:32:31'),
(1016, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:32:46'),
(1017, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:32:46'),
(1018, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:32:46'),
(1019, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:33:01'),
(1020, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:33:16'),
(1021, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:33:31'),
(1022, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:33:46'),
(1023, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:33:46'),
(1024, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:33:46'),
(1025, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:34:01'),
(1026, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:34:16'),
(1027, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:34:31'),
(1028, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:34:46'),
(1029, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:34:46'),
(1030, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:34:46'),
(1031, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:35:01'),
(1032, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:35:16'),
(1033, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:35:31'),
(1034, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:35:46'),
(1035, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:35:46'),
(1036, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:35:46'),
(1037, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:36:01'),
(1038, 10, 'REQUEST', 'GET', '/demandas/2', '45.164.53.16', '2026-03-31 17:36:03'),
(1039, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:36:04'),
(1040, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:36:19'),
(1041, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:36:34'),
(1042, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:36:46'),
(1043, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:36:46'),
(1044, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:36:49'),
(1045, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:37:04'),
(1046, 10, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 17:37:04'),
(1047, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:37:46'),
(1048, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:37:46'),
(1049, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:38:46'),
(1050, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:38:46'),
(1051, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:39:46'),
(1052, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:39:46'),
(1053, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:40:46'),
(1054, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:40:46'),
(1055, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:41:46'),
(1056, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:41:46'),
(1057, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:42:46'),
(1058, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:42:46'),
(1059, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:43:46'),
(1060, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:43:46'),
(1061, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:44:46'),
(1062, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:44:46'),
(1063, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:45:46'),
(1064, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:45:46'),
(1065, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:46:46'),
(1066, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:46:46'),
(1067, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:47:46'),
(1068, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:47:46'),
(1069, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:48:46'),
(1070, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:48:46'),
(1071, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:49:46'),
(1072, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:49:46'),
(1073, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:50:46'),
(1074, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:50:46'),
(1075, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:51:46'),
(1076, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:51:46'),
(1077, 10, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 17:52:29'),
(1078, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:52:46'),
(1079, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:52:46'),
(1080, 10, 'REQUEST', 'GET', '/admin/secretarias', '45.164.53.16', '2026-03-31 17:53:01'),
(1081, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:53:02'),
(1082, 10, 'REQUEST', 'GET', '/admin/usuarios', '45.164.53.16', '2026-03-31 17:53:02'),
(1083, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:53:03'),
(1084, 10, 'REQUEST', 'GET', '/admin/usuarios/3/editar', '45.164.53.16', '2026-03-31 17:53:09'),
(1085, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:53:10'),
(1086, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:53:25'),
(1087, 10, 'REQUEST', 'POST', '/admin/usuarios/3/senha', '45.164.53.16', '2026-03-31 17:53:35'),
(1088, 10, 'REQUEST', 'GET', '/admin/usuarios/3/editar', '45.164.53.16', '2026-03-31 17:53:35'),
(1089, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:53:35'),
(1090, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:53:46'),
(1091, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:53:46'),
(1092, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:53:51'),
(1093, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:54:06'),
(1094, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:54:21');
INSERT INTO `user_audit_log` (`id`, `user_id`, `action`, `method`, `path`, `ip_address`, `created_at`) VALUES
(1095, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:54:36'),
(1096, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:54:46'),
(1097, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:54:46'),
(1098, 10, 'REQUEST', 'POST', '/admin/usuarios/3', '45.164.53.16', '2026-03-31 17:54:47'),
(1099, 10, 'REQUEST', 'GET', '/admin/usuarios/3/editar', '45.164.53.16', '2026-03-31 17:54:47'),
(1100, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:54:47'),
(1101, 3, 'LOGIN', 'POST', '/login', '45.164.53.16', '2026-03-31 17:54:51'),
(1102, 3, 'REQUEST', 'POST', '/login', '45.164.53.16', '2026-03-31 17:54:51'),
(1103, 3, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 17:54:52'),
(1104, 3, 'REQUEST', 'GET', '/perfil/editar', '45.164.53.16', '2026-03-31 17:55:00'),
(1105, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:55:00'),
(1106, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:55:03'),
(1107, 3, 'REQUEST', 'GET', '/demandas', '45.164.53.16', '2026-03-31 17:55:04'),
(1108, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:55:04'),
(1109, 3, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 17:55:05'),
(1110, 3, 'REQUEST', 'GET', '/demandas/nova', '45.164.53.16', '2026-03-31 17:55:11'),
(1111, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:55:11'),
(1112, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:55:18'),
(1113, 3, 'REQUEST', 'GET', '/api/v1/secretarias/2/setores', '45.164.53.16', '2026-03-31 17:55:19'),
(1114, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:55:26'),
(1115, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:55:33'),
(1116, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:55:41'),
(1117, 3, 'REQUEST', 'GET', '/api/v1/secretarias/2/setores', '45.164.53.16', '2026-03-31 17:55:42'),
(1118, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:55:46'),
(1119, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:55:46'),
(1120, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:55:48'),
(1121, 3, 'REQUEST', 'GET', '/api/v1/categorias/4/subcategorias', '45.164.53.16', '2026-03-31 17:55:55'),
(1122, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:55:56'),
(1123, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:56:03'),
(1124, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:56:11'),
(1125, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:56:18'),
(1126, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:56:26'),
(1127, 3, 'REQUEST', 'POST', '/api/v1/categorias/sugerir', '45.164.53.16', '2026-03-31 17:56:28'),
(1128, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:56:33'),
(1129, 3, 'REQUEST', 'POST', '/api/v1/categorias/sugerir', '45.164.53.16', '2026-03-31 17:56:33'),
(1130, 3, 'REQUEST', 'POST', '/api/v1/categorias/sugerir', '45.164.53.16', '2026-03-31 17:56:36'),
(1131, 3, 'REQUEST', 'POST', '/api/v1/categorias/sugerir', '45.164.53.16', '2026-03-31 17:56:38'),
(1132, 3, 'REQUEST', 'POST', '/api/v1/categorias/sugerir', '45.164.53.16', '2026-03-31 17:56:38'),
(1133, 3, 'REQUEST', 'POST', '/demandas', '45.164.53.16', '2026-03-31 17:56:40'),
(1134, 3, 'REQUEST', 'GET', '/demandas/3', '45.164.53.16', '2026-03-31 17:56:40'),
(1135, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:56:41'),
(1136, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:56:46'),
(1137, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:56:46'),
(1138, 3, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 17:56:46'),
(1139, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:56:55'),
(1140, 10, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 17:56:57'),
(1141, 3, 'REQUEST', 'GET', '/demandas/relatorio/pdf', '45.164.53.16', '2026-03-31 17:57:09'),
(1142, 3, 'REQUEST', 'GET', '/demandas/relatorio/pdf', '45.164.53.16', '2026-03-31 17:57:11'),
(1143, 3, 'REQUEST', 'GET', '/demandas/nova', '45.164.53.16', '2026-03-31 17:57:12'),
(1144, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:57:12'),
(1145, 3, 'REQUEST', 'GET', '/api/v1/secretarias/5/setores', '45.164.53.16', '2026-03-31 17:57:16'),
(1146, 3, 'REQUEST', 'GET', '/api/v1/secretarias/1/setores', '45.164.53.16', '2026-03-31 17:57:19'),
(1147, 3, 'REQUEST', 'GET', '/api/v1/secretarias/7/setores', '45.164.53.16', '2026-03-31 17:57:19'),
(1148, 3, 'REQUEST', 'GET', '/api/v1/secretarias/7/setores', '45.164.53.16', '2026-03-31 17:57:20'),
(1149, 3, 'REQUEST', 'GET', '/api/v1/secretarias/5/setores', '45.164.53.16', '2026-03-31 17:57:20'),
(1150, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:57:27'),
(1151, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:57:43'),
(1152, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:57:46'),
(1153, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:57:46'),
(1154, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:57:57'),
(1155, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:58:12'),
(1156, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:58:27'),
(1157, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:58:42'),
(1158, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:58:46'),
(1159, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:58:46'),
(1160, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:58:57'),
(1161, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:59:12'),
(1162, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:59:27'),
(1163, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:59:42'),
(1164, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 17:59:46'),
(1165, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 17:59:46'),
(1166, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 17:59:57'),
(1167, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:00:12'),
(1168, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:00:27'),
(1169, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:00:42'),
(1170, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:00:46'),
(1171, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 18:00:46'),
(1172, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:00:57'),
(1173, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:01:12'),
(1174, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:01:27'),
(1175, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:01:42'),
(1176, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:01:46'),
(1177, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 18:01:46'),
(1178, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:01:57'),
(1179, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:02:13'),
(1180, 3, 'LOGIN', 'POST', '/login', '177.173.225.238', '2026-03-31 18:02:25'),
(1181, 3, 'REQUEST', 'POST', '/login', '177.173.225.238', '2026-03-31 18:02:25'),
(1182, 3, 'REQUEST', 'GET', '/', '177.173.225.238', '2026-03-31 18:02:25'),
(1183, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:02:27'),
(1184, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:02:42'),
(1185, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:02:46'),
(1186, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 18:02:46'),
(1187, 3, 'REQUEST', 'POST', '/logout', '45.164.53.16', '2026-03-31 18:02:48'),
(1188, 3, 'LOGOUT', 'POST', '/logout', '45.164.53.16', '2026-03-31 18:02:48'),
(1189, 10, 'REQUEST', 'GET', '/admin/unidades', '45.164.53.16', '2026-03-31 18:02:54'),
(1190, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:02:54'),
(1191, 10, 'REQUEST', 'GET', '/admin/usuarios', '45.164.53.16', '2026-03-31 18:02:55'),
(1192, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:02:55'),
(1193, 10, 'REQUEST', 'GET', '/admin/usuarios/4/editar', '45.164.53.16', '2026-03-31 18:03:00'),
(1194, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:03:00'),
(1195, 10, 'REQUEST', 'POST', '/admin/usuarios/4/senha', '45.164.53.16', '2026-03-31 18:03:11'),
(1196, 10, 'REQUEST', 'GET', '/admin/usuarios/4/editar', '45.164.53.16', '2026-03-31 18:03:12'),
(1197, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:03:12'),
(1198, 4, 'LOGIN', 'POST', '/login', '45.164.53.16', '2026-03-31 18:03:16'),
(1199, 4, 'REQUEST', 'POST', '/login', '45.164.53.16', '2026-03-31 18:03:16'),
(1200, 4, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 18:03:16'),
(1201, 3, 'REQUEST', 'GET', '/', '177.173.225.238', '2026-03-31 18:03:17'),
(1202, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:03:27'),
(1203, 4, 'REQUEST', 'GET', '/demandas', '45.164.53.16', '2026-03-31 18:03:28'),
(1204, 4, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:03:28'),
(1205, 4, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 18:03:39'),
(1206, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:03:42'),
(1207, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:03:46'),
(1208, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 18:03:46'),
(1209, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:03:57'),
(1210, 4, 'REQUEST', 'GET', '/demandas/2', '45.164.53.16', '2026-03-31 18:04:10'),
(1211, 4, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:04:11'),
(1212, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:04:12'),
(1213, 4, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 18:04:13'),
(1214, 4, 'REQUEST', 'GET', '/demandas/1', '45.164.53.16', '2026-03-31 18:04:14'),
(1215, 4, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:04:15'),
(1216, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:04:27'),
(1217, 4, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:04:30'),
(1218, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:04:42'),
(1219, 4, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:04:45'),
(1220, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:04:46'),
(1221, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 18:04:46'),
(1222, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:04:57'),
(1223, 4, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:05:00'),
(1224, 4, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:05:15'),
(1225, 3, 'REQUEST', 'GET', '/', '177.173.225.238', '2026-03-31 18:05:19'),
(1226, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:05:24'),
(1227, 4, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:05:30'),
(1228, 4, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 18:05:32'),
(1229, 3, 'REQUEST', 'GET', '/', '177.173.225.238', '2026-03-31 18:05:33'),
(1230, 4, 'REQUEST', 'GET', '/demandas', '45.164.53.16', '2026-03-31 18:05:41'),
(1231, 4, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:05:41'),
(1232, 4, 'REQUEST', 'GET', '/monitoramento/operadores', '45.164.53.16', '2026-03-31 18:05:45'),
(1233, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:05:46'),
(1234, 4, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:05:46'),
(1235, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 18:05:46'),
(1236, 4, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 18:05:46'),
(1237, 3, 'REQUEST', 'GET', '/', '177.173.225.238', '2026-03-31 18:06:05'),
(1238, 3, 'REQUEST', 'GET', '/', '177.173.225.238', '2026-03-31 18:06:07'),
(1239, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:06:24'),
(1240, 3, 'REQUEST', 'GET', '/', '177.173.225.238', '2026-03-31 18:06:27'),
(1241, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:06:28'),
(1242, 10, 'REQUEST', 'GET', '/admin/usuarios', '45.164.53.16', '2026-03-31 18:06:29'),
(1243, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:06:30'),
(1244, 10, 'REQUEST', 'GET', '/admin/usuarios/4/editar', '45.164.53.16', '2026-03-31 18:06:33'),
(1245, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:06:33'),
(1246, 10, 'REQUEST', 'GET', '/admin/secretarias', '45.164.53.16', '2026-03-31 18:06:41'),
(1247, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:06:42'),
(1248, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:06:46'),
(1249, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 18:06:46'),
(1250, 3, 'REQUEST', 'GET', '/', '177.173.225.238', '2026-03-31 18:06:50'),
(1251, 10, 'REQUEST', 'GET', '/admin/setores', '45.164.53.16', '2026-03-31 18:06:50'),
(1252, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:06:50'),
(1253, 3, 'REQUEST', 'GET', '/', '177.173.225.238', '2026-03-31 18:06:52'),
(1254, 10, 'REQUEST', 'GET', '/admin/unidades', '45.164.53.16', '2026-03-31 18:06:54'),
(1255, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:06:54'),
(1256, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:07:09'),
(1257, 10, 'REQUEST', 'GET', '/admin/categorias', '45.164.53.16', '2026-03-31 18:07:11'),
(1258, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:07:12'),
(1259, 3, 'REQUEST', 'GET', '/', '177.173.225.238', '2026-03-31 18:07:12'),
(1260, 10, 'REQUEST', 'GET', '/admin/subcategorias', '45.164.53.16', '2026-03-31 18:07:12'),
(1261, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:07:13'),
(1262, 10, 'REQUEST', 'GET', '/admin/sla', '45.164.53.16', '2026-03-31 18:07:13'),
(1263, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:07:13'),
(1264, 10, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 18:07:14'),
(1265, 3, 'REQUEST', 'GET', '/demandas', '177.173.225.238', '2026-03-31 18:07:32'),
(1266, 3, 'REQUEST', 'GET', '/api/v1/notifications', '177.173.225.238', '2026-03-31 18:07:33'),
(1267, 4, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 18:07:34'),
(1268, 4, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 18:07:36'),
(1269, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:07:46'),
(1270, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 18:07:46'),
(1271, 3, 'REQUEST', 'GET', '/api/v1/notifications', '177.173.225.238', '2026-03-31 18:07:48'),
(1272, 3, 'REQUEST', 'GET', '/api/v1/demandas', '177.173.225.238', '2026-03-31 18:07:53'),
(1273, 3, 'REQUEST', 'GET', '/api/v1/notifications', '177.173.225.238', '2026-03-31 18:08:04'),
(1274, 3, 'REQUEST', 'GET', '/api/v1/demandas', '177.173.225.238', '2026-03-31 18:08:13'),
(1275, 10, 'REQUEST', 'POST', '/logout', '45.164.53.16', '2026-03-31 18:08:14'),
(1276, 10, 'LOGOUT', 'POST', '/logout', '45.164.53.16', '2026-03-31 18:08:14'),
(1277, 3, 'REQUEST', 'GET', '/demandas', '177.173.225.238', '2026-03-31 18:08:17'),
(1278, 3, 'REQUEST', 'GET', '/api/v1/notifications', '177.173.225.238', '2026-03-31 18:08:17'),
(1279, 3, 'REQUEST', 'GET', '/api/v1/notifications', '177.173.225.238', '2026-03-31 18:08:32'),
(1280, 3, 'REQUEST', 'GET', '/demandas', '177.173.225.238', '2026-03-31 18:08:33'),
(1281, 3, 'REQUEST', 'GET', '/api/v1/notifications', '177.173.225.238', '2026-03-31 18:08:33'),
(1282, 3, 'REQUEST', 'GET', '/demandas', '177.173.225.238', '2026-03-31 18:08:45'),
(1283, 3, 'REQUEST', 'GET', '/api/v1/notifications', '177.173.225.238', '2026-03-31 18:08:45'),
(1284, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 18:08:46'),
(1285, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:08:46'),
(1286, 3, 'REQUEST', 'GET', '/demandas', '177.173.225.238', '2026-03-31 18:08:55'),
(1287, 3, 'REQUEST', 'GET', '/api/v1/notifications', '177.173.225.238', '2026-03-31 18:08:55'),
(1288, 3, 'REQUEST', 'GET', '/api/v1/notifications', '177.173.225.238', '2026-03-31 18:09:10'),
(1289, 3, 'REQUEST', 'GET', '/api/v1/demandas', '177.173.225.238', '2026-03-31 18:09:15'),
(1290, 4, 'LOGIN', 'POST', '/login', '45.164.53.16', '2026-03-31 18:09:16'),
(1291, 4, 'REQUEST', 'POST', '/login', '45.164.53.16', '2026-03-31 18:09:16'),
(1292, 4, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 18:09:16'),
(1293, 3, 'REQUEST', 'GET', '/demandas', '177.173.225.238', '2026-03-31 18:09:16'),
(1294, 3, 'REQUEST', 'GET', '/api/v1/notifications', '177.173.225.238', '2026-03-31 18:09:17'),
(1295, 3, 'REQUEST', 'GET', '/demandas', '177.173.225.238', '2026-03-31 18:09:24'),
(1296, 3, 'REQUEST', 'GET', '/api/v1/notifications', '177.173.225.238', '2026-03-31 18:09:24'),
(1297, 3, 'REQUEST', 'GET', '/demandas', '177.173.225.238', '2026-03-31 18:09:35'),
(1298, 3, 'REQUEST', 'GET', '/api/v1/notifications', '177.173.225.238', '2026-03-31 18:09:35'),
(1299, 3, 'REQUEST', 'GET', '/demandas', '177.173.225.238', '2026-03-31 18:09:44'),
(1300, 3, 'REQUEST', 'GET', '/api/v1/notifications', '177.173.225.238', '2026-03-31 18:09:44'),
(1301, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:09:46'),
(1302, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 18:09:46'),
(1303, 3, 'REQUEST', 'GET', '/api/v1/notifications', '177.173.225.238', '2026-03-31 18:09:59'),
(1304, 3, 'REQUEST', 'GET', '/api/v1/demandas', '177.173.225.238', '2026-03-31 18:10:04'),
(1305, 3, 'REQUEST', 'GET', '/api/v1/notifications', '177.173.225.238', '2026-03-31 18:10:14'),
(1306, 3, 'REQUEST', 'GET', '/api/v1/demandas', '177.173.225.238', '2026-03-31 18:10:24'),
(1307, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 18:10:46'),
(1308, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:10:46'),
(1309, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:11:46'),
(1310, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 18:11:46'),
(1311, 4, 'REQUEST', 'POST', '/logout', '45.164.53.16', '2026-03-31 18:11:54'),
(1312, 4, 'LOGOUT', 'POST', '/logout', '45.164.53.16', '2026-03-31 18:11:54'),
(1313, 10, 'LOGIN', 'POST', '/login', '45.164.53.16', '2026-03-31 18:12:10'),
(1314, 10, 'REQUEST', 'POST', '/login', '45.164.53.16', '2026-03-31 18:12:10'),
(1315, 10, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 18:12:10'),
(1316, 10, 'REQUEST', 'GET', '/admin/usuarios', '45.164.53.16', '2026-03-31 18:12:15'),
(1317, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:12:15'),
(1318, 10, 'REQUEST', 'GET', '/admin/usuarios/6/editar', '45.164.53.16', '2026-03-31 18:12:18'),
(1319, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:12:18'),
(1320, 10, 'REQUEST', 'POST', '/admin/usuarios/6/senha', '45.164.53.16', '2026-03-31 18:12:25'),
(1321, 10, 'REQUEST', 'GET', '/admin/usuarios/6/editar', '45.164.53.16', '2026-03-31 18:12:25'),
(1322, 10, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:12:25'),
(1323, 3, 'REQUEST', 'GET', '/api/v1/notifications', '177.173.225.238', '2026-03-31 18:12:26'),
(1324, 3, 'REQUEST', 'GET', '/api/v1/demandas', '177.173.225.238', '2026-03-31 18:12:26'),
(1325, 10, 'REQUEST', 'POST', '/logout', '45.164.53.16', '2026-03-31 18:12:31'),
(1326, 10, 'LOGOUT', 'POST', '/logout', '45.164.53.16', '2026-03-31 18:12:31'),
(1327, 6, 'LOGIN', 'POST', '/login', '45.164.53.16', '2026-03-31 18:12:35'),
(1328, 6, 'REQUEST', 'POST', '/login', '45.164.53.16', '2026-03-31 18:12:35'),
(1329, 6, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 18:12:36'),
(1330, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 18:12:46'),
(1331, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:12:46'),
(1332, 6, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 18:13:01'),
(1333, 6, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 18:13:11'),
(1334, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 18:13:46'),
(1335, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 18:13:46'),
(1336, 6, 'REQUEST', 'GET', '/demandas/nova', '45.164.53.16', '2026-03-31 18:13:47'),
(1337, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:13:48'),
(1338, 6, 'REQUEST', 'GET', '/api/v1/secretarias/4/setores', '45.164.53.16', '2026-03-31 18:13:51'),
(1339, 6, 'REQUEST', 'GET', '/api/v1/categorias/1/subcategorias', '45.164.53.16', '2026-03-31 18:13:53'),
(1340, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:14:03'),
(1341, 6, 'REQUEST', 'POST', '/demandas', '45.164.53.16', '2026-03-31 18:14:05'),
(1342, 6, 'REQUEST', 'GET', '/demandas/4', '45.164.53.16', '2026-03-31 18:14:06'),
(1343, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:14:06'),
(1344, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:14:21'),
(1345, 3, 'LOGIN', 'POST', '/login', '45.164.53.16', '2026-03-31 18:14:36'),
(1346, 3, 'REQUEST', 'POST', '/login', '45.164.53.16', '2026-03-31 18:14:36'),
(1347, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:14:36'),
(1348, 3, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 18:14:36'),
(1349, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:14:51'),
(1350, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:15:06'),
(1351, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:15:21'),
(1352, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:15:36'),
(1353, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:15:51'),
(1354, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:16:24'),
(1355, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:17:17'),
(1356, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:17:21'),
(1357, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:17:36'),
(1358, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:17:51'),
(1359, 3, 'REQUEST', 'GET', '/api/v1/notifications', '177.173.225.238', '2026-03-31 18:17:56'),
(1360, 3, 'REQUEST', 'GET', '/api/v1/demandas', '177.173.225.238', '2026-03-31 18:17:56'),
(1361, 3, 'REQUEST', 'GET', '/demandas', '177.173.225.238', '2026-03-31 18:17:57'),
(1362, 3, 'REQUEST', 'GET', '/api/v1/notifications', '177.173.225.238', '2026-03-31 18:17:58'),
(1363, 3, 'REQUEST', 'GET', '/', '177.173.225.238', '2026-03-31 18:18:00'),
(1364, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:18:06'),
(1365, 3, 'REQUEST', 'GET', '/', '177.173.225.238', '2026-03-31 18:18:11'),
(1366, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:18:24'),
(1367, 3, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 18:18:27'),
(1368, 3, 'REQUEST', 'GET', '/admin/usuarios', '45.164.53.16', '2026-03-31 18:18:53'),
(1369, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:18:54'),
(1370, 3, 'REQUEST', 'GET', '/admin/secretarias', '45.164.53.16', '2026-03-31 18:18:56'),
(1371, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:18:56'),
(1372, 3, 'REQUEST', 'GET', '/admin/secretarias/novo', '45.164.53.16', '2026-03-31 18:18:57'),
(1373, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:18:58'),
(1374, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:19:13'),
(1375, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:19:24'),
(1376, 3, 'REQUEST', 'POST', '/admin/secretarias', '45.164.53.16', '2026-03-31 18:19:25'),
(1377, 3, 'REQUEST', 'GET', '/admin/secretarias', '45.164.53.16', '2026-03-31 18:19:26'),
(1378, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:19:26'),
(1379, 3, 'REQUEST', 'GET', '/admin/usuarios', '45.164.53.16', '2026-03-31 18:19:28'),
(1380, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:19:28'),
(1381, 3, 'REQUEST', 'GET', '/admin/usuarios/6/editar', '45.164.53.16', '2026-03-31 18:19:34'),
(1382, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:19:34'),
(1383, 3, 'REQUEST', 'POST', '/admin/usuarios/6', '45.164.53.16', '2026-03-31 18:19:38'),
(1384, 3, 'REQUEST', 'GET', '/admin/usuarios/6/editar', '45.164.53.16', '2026-03-31 18:19:38'),
(1385, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:19:39'),
(1386, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:19:42'),
(1387, 6, 'REQUEST', 'GET', '/demandas/4', '45.164.53.16', '2026-03-31 18:19:43'),
(1388, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:19:43'),
(1389, 6, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 18:19:46'),
(1390, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:19:54'),
(1391, 6, 'REQUEST', 'GET', '/demandas', '45.164.53.16', '2026-03-31 18:20:01'),
(1392, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:20:02'),
(1393, 6, 'REQUEST', 'GET', '/demandas/4', '45.164.53.16', '2026-03-31 18:20:09'),
(1394, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:20:09'),
(1395, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:20:09'),
(1396, 6, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 18:20:23'),
(1397, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:20:24'),
(1398, 6, 'REQUEST', 'GET', '/demandas', '45.164.53.16', '2026-03-31 18:20:26'),
(1399, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:20:27'),
(1400, 6, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 18:20:27'),
(1401, 6, 'REQUEST', 'GET', '/demandas', '45.164.53.16', '2026-03-31 18:20:32'),
(1402, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:20:32'),
(1403, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:20:39'),
(1404, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:20:47'),
(1405, 6, 'REQUEST', 'GET', '/api/v1/demandas', '45.164.53.16', '2026-03-31 18:20:52'),
(1406, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:20:54'),
(1407, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:21:02'),
(1408, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:21:09'),
(1409, 6, 'REQUEST', 'GET', '/api/v1/demandas', '45.164.53.16', '2026-03-31 18:21:12'),
(1410, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:21:17'),
(1411, 6, 'REQUEST', 'GET', '/demandas/nova', '45.164.53.16', '2026-03-31 18:21:21'),
(1412, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:21:22'),
(1413, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:21:24'),
(1414, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:21:37'),
(1415, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:21:52'),
(1416, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:22:07'),
(1417, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:22:22'),
(1418, 6, 'REQUEST', 'GET', '/demandas', '45.164.53.16', '2026-03-31 18:22:22'),
(1419, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:22:23'),
(1420, 6, 'REQUEST', 'GET', '/demandas/4', '45.164.53.16', '2026-03-31 18:22:24'),
(1421, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:22:24'),
(1422, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:22:24'),
(1423, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:22:39'),
(1424, 6, 'REQUEST', 'POST', '/demandas/4/prioridade', '45.164.53.16', '2026-03-31 18:22:40'),
(1425, 6, 'REQUEST', 'GET', '/demandas/4', '45.164.53.16', '2026-03-31 18:22:40'),
(1426, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:22:40'),
(1427, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:22:52'),
(1428, 3, 'REQUEST', 'GET', '/admin/sla', '45.164.53.16', '2026-03-31 18:22:53'),
(1429, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:22:54'),
(1430, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:22:54'),
(1431, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:22:56'),
(1432, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:23:09'),
(1433, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:23:11'),
(1434, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:23:24'),
(1435, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:23:25'),
(1436, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:23:39'),
(1437, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:23:40'),
(1438, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:23:54'),
(1439, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:23:55'),
(1440, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:24:09'),
(1441, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:24:10'),
(1442, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:24:24'),
(1443, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:24:25'),
(1444, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:24:39'),
(1445, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:24:40'),
(1446, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:24:55'),
(1447, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:25:10'),
(1448, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:25:24'),
(1449, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:25:26'),
(1450, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:25:41'),
(1451, 6, 'REQUEST', 'POST', '/demandas/4/rotear', '45.164.53.16', '2026-03-31 18:25:55'),
(1452, 6, 'REQUEST', 'GET', '/demandas/4', '45.164.53.16', '2026-03-31 18:25:55'),
(1453, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:25:55'),
(1454, 6, 'REQUEST', 'POST', '/demandas/4/rotear', '45.164.53.16', '2026-03-31 18:26:07'),
(1455, 6, 'REQUEST', 'GET', '/demandas/4', '45.164.53.16', '2026-03-31 18:26:07'),
(1456, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:26:07'),
(1457, 6, 'REQUEST', 'POST', '/demandas/4/status', '45.164.53.16', '2026-03-31 18:26:16'),
(1458, 6, 'REQUEST', 'GET', '/demandas/4', '45.164.53.16', '2026-03-31 18:26:16'),
(1459, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:26:16'),
(1460, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:26:24'),
(1461, 6, 'REQUEST', 'GET', '/monitoramento/operadores', '45.164.53.16', '2026-03-31 18:26:28'),
(1462, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:26:28'),
(1463, 6, 'REQUEST', 'GET', '/relatorios/demandas', '45.164.53.16', '2026-03-31 18:26:30'),
(1464, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:26:30'),
(1465, 6, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 18:26:31'),
(1466, 6, 'REQUEST', 'GET', '/demandas/nova', '45.164.53.16', '2026-03-31 18:26:35'),
(1467, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:26:35'),
(1468, 6, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 18:26:36'),
(1469, 6, 'REQUEST', 'GET', '/monitoramento/operadores', '45.164.53.16', '2026-03-31 18:26:38'),
(1470, 6, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:26:38'),
(1471, 6, 'REQUEST', 'GET', '/', '45.164.53.16', '2026-03-31 18:26:39'),
(1472, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:26:45'),
(1473, 3, 'REQUEST', 'GET', '/monitoramento/operadores', '45.164.53.16', '2026-03-31 18:26:47'),
(1474, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:26:47'),
(1475, 3, 'REQUEST', 'GET', '/monitoramento/operadores/acoes', '45.164.53.16', '2026-03-31 18:26:55'),
(1476, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:27:02'),
(1477, 3, 'REQUEST', 'GET', '/monitoramento/operadores', '45.164.53.16', '2026-03-31 18:27:17'),
(1478, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:27:17'),
(1479, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:27:17'),
(1480, 3, 'REQUEST', 'GET', '/monitoramento/operadores/acoes', '45.164.53.16', '2026-03-31 18:27:19'),
(1481, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:27:33'),
(1482, 3, 'REQUEST', 'GET', '/monitoramento/operadores/acoes', '45.164.53.16', '2026-03-31 18:27:33'),
(1483, 3, 'REQUEST', 'GET', '/monitoramento/operadores', '45.164.53.16', '2026-03-31 18:27:47'),
(1484, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:27:48'),
(1485, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:27:49'),
(1486, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:28:04'),
(1487, 3, 'REQUEST', 'GET', '/monitoramento/operadores', '45.164.53.16', '2026-03-31 18:28:19'),
(1488, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:28:19'),
(1489, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:28:19'),
(1490, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:28:34'),
(1491, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:28:49'),
(1492, 3, 'REQUEST', 'GET', '/monitoramento/operadores', '45.164.53.16', '2026-03-31 18:28:49'),
(1493, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:28:49'),
(1494, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:29:04'),
(1495, 3, 'REQUEST', 'GET', '/monitoramento/operadores', '45.164.53.16', '2026-03-31 18:29:19'),
(1496, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:29:19'),
(1497, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:29:20'),
(1498, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:29:35'),
(1499, 3, 'REQUEST', 'GET', '/monitoramento/operadores', '45.164.53.16', '2026-03-31 18:29:50'),
(1500, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:29:50'),
(1501, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:29:50'),
(1502, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:30:06'),
(1503, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:30:21'),
(1504, 3, 'REQUEST', 'GET', '/monitoramento/operadores', '45.164.53.16', '2026-03-31 18:30:21'),
(1505, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:30:21'),
(1506, 3, 'REQUEST', 'GET', '/api/v1/notifications', '45.164.53.16', '2026-03-31 18:30:36'),
(1507, 6, 'REQUEST', 'POST', '/logout', '45.164.53.16', '2026-03-31 18:30:43'),
(1508, 6, 'LOGOUT', 'POST', '/logout', '45.164.53.16', '2026-03-31 18:30:43'),
(1509, 5, 'REQUEST', 'GET', '/api/v1/demandas', '170.247.196.97', '2026-03-31 19:07:47'),
(1510, 5, 'REQUEST', 'GET', '/api/v1/notifications', '170.247.196.97', '2026-03-31 19:07:47'),
(1511, 3, 'LOGIN', 'POST', '/login', '177.173.224.215', '2026-04-01 11:27:37'),
(1512, 3, 'REQUEST', 'POST', '/login', '177.173.224.215', '2026-04-01 11:27:37'),
(1513, 3, 'REQUEST', 'GET', '/', '177.173.224.215', '2026-04-01 11:27:37');

-- --------------------------------------------------------

--
-- Estrutura para tabela `user_presence`
--

CREATE TABLE `user_presence` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `last_seen_at` datetime NOT NULL,
  `last_ip` varchar(64) DEFAULT NULL,
  `last_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `user_presence`
--

INSERT INTO `user_presence` (`user_id`, `last_seen_at`, `last_ip`, `last_path`) VALUES
(3, '2026-04-01 11:27:37', '177.173.224.215', '/'),
(5, '2026-03-31 19:07:47', '170.247.196.97', '/api/v1/notifications');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `anexos`
--
ALTER TABLE `anexos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ix_anexos_demanda` (`demanda_id`),
  ADD KEY `ix_anexos_user` (`user_id`);

--
-- Índices de tabela `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_categorias_name` (`name`),
  ADD KEY `ix_categorias_active` (`is_active`);

--
-- Índices de tabela `comentarios`
--
ALTER TABLE `comentarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ix_comentarios_demanda` (`demanda_id`),
  ADD KEY `fk_comentarios_users` (`user_id`);

--
-- Índices de tabela `demandas`
--
ALTER TABLE `demandas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_demandas_code` (`code`),
  ADD KEY `ix_demandas_status` (`status`),
  ADD KEY `ix_demandas_priority` (`priority`),
  ADD KEY `ix_demandas_sla_status` (`sla_status`),
  ADD KEY `ix_demandas_created_at` (`created_at`),
  ADD KEY `ix_demandas_secretaria` (`secretaria_id`),
  ADD KEY `ix_demandas_assigned` (`assigned_user_id`),
  ADD KEY `fk_demandas_opened_by` (`opened_by_user_id`),
  ADD KEY `fk_demandas_setores` (`setor_id`),
  ADD KEY `fk_demandas_unidades` (`unidade_id`),
  ADD KEY `fk_demandas_categorias` (`categoria_id`),
  ADD KEY `fk_demandas_subcategorias` (`subcategoria_id`),
  ADD KEY `fk_demandas_dispatch_user` (`secretaria_dispatch_user_id`);

--
-- Índices de tabela `historico`
--
ALTER TABLE `historico`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ix_historico_demanda` (`demanda_id`),
  ADD KEY `ix_historico_user` (`user_id`),
  ADD KEY `ix_historico_action` (`action`);

--
-- Índices de tabela `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_roles_key` (`key`),
  ADD KEY `ix_roles_level` (`level`);

--
-- Índices de tabela `secretarias`
--
ALTER TABLE `secretarias`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_secretarias_name` (`name`),
  ADD KEY `ix_secretarias_active` (`is_active`),
  ADD KEY `ix_secretarias_secretary_user` (`secretary_user_id`);

--
-- Índices de tabela `setores`
--
ALTER TABLE `setores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_setores_secretaria_name` (`secretaria_id`,`name`),
  ADD KEY `ix_setores_active` (`is_active`),
  ADD KEY `ix_setores_responsible_user` (`responsible_user_id`);

--
-- Índices de tabela `sla`
--
ALTER TABLE `sla`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ix_sla_secretaria` (`secretaria_id`),
  ADD KEY `ix_sla_categoria` (`categoria_id`),
  ADD KEY `ix_sla_subcategoria` (`subcategoria_id`);

--
-- Índices de tabela `subcategorias`
--
ALTER TABLE `subcategorias`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_subcategorias_cat_name` (`categoria_id`,`name`),
  ADD KEY `ix_subcategorias_active` (`is_active`);

--
-- Índices de tabela `unidades`
--
ALTER TABLE `unidades`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ix_unidades_secretaria` (`secretaria_id`),
  ADD KEY `ix_unidades_setor` (`setor_id`),
  ADD KEY `ix_unidades_active` (`is_active`);

--
-- Índices de tabela `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_users_email` (`email`),
  ADD KEY `ix_users_role` (`role_id`),
  ADD KEY `ix_users_secretaria` (`secretaria_id`),
  ADD KEY `ix_users_setor` (`setor_id`),
  ADD KEY `ix_users_unidade` (`unidade_id`),
  ADD KEY `ix_users_active` (`is_active`);

--
-- Índices de tabela `user_audit_log`
--
ALTER TABLE `user_audit_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ix_user_audit_user` (`user_id`),
  ADD KEY `ix_user_audit_created` (`created_at`);

--
-- Índices de tabela `user_presence`
--
ALTER TABLE `user_presence`
  ADD PRIMARY KEY (`user_id`),
  ADD KEY `ix_user_presence_seen` (`last_seen_at`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `anexos`
--
ALTER TABLE `anexos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `comentarios`
--
ALTER TABLE `comentarios`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `demandas`
--
ALTER TABLE `demandas`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `historico`
--
ALTER TABLE `historico`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT de tabela `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `secretarias`
--
ALTER TABLE `secretarias`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de tabela `setores`
--
ALTER TABLE `setores`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `sla`
--
ALTER TABLE `sla`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `subcategorias`
--
ALTER TABLE `subcategorias`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `unidades`
--
ALTER TABLE `unidades`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de tabela `user_audit_log`
--
ALTER TABLE `user_audit_log`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1514;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `anexos`
--
ALTER TABLE `anexos`
  ADD CONSTRAINT `fk_anexos_demandas` FOREIGN KEY (`demanda_id`) REFERENCES `demandas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_anexos_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Restrições para tabelas `comentarios`
--
ALTER TABLE `comentarios`
  ADD CONSTRAINT `fk_comentarios_demandas` FOREIGN KEY (`demanda_id`) REFERENCES `demandas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_comentarios_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Restrições para tabelas `demandas`
--
ALTER TABLE `demandas`
  ADD CONSTRAINT `fk_demandas_assigned` FOREIGN KEY (`assigned_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_demandas_categorias` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_demandas_dispatch_user` FOREIGN KEY (`secretaria_dispatch_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_demandas_opened_by` FOREIGN KEY (`opened_by_user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_demandas_secretarias` FOREIGN KEY (`secretaria_id`) REFERENCES `secretarias` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_demandas_setores` FOREIGN KEY (`setor_id`) REFERENCES `setores` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_demandas_subcategorias` FOREIGN KEY (`subcategoria_id`) REFERENCES `subcategorias` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_demandas_unidades` FOREIGN KEY (`unidade_id`) REFERENCES `unidades` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Restrições para tabelas `historico`
--
ALTER TABLE `historico`
  ADD CONSTRAINT `fk_historico_demandas` FOREIGN KEY (`demanda_id`) REFERENCES `demandas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_historico_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Restrições para tabelas `secretarias`
--
ALTER TABLE `secretarias`
  ADD CONSTRAINT `fk_secretarias_secretary_user` FOREIGN KEY (`secretary_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Restrições para tabelas `setores`
--
ALTER TABLE `setores`
  ADD CONSTRAINT `fk_setores_responsible_user` FOREIGN KEY (`responsible_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_setores_secretarias` FOREIGN KEY (`secretaria_id`) REFERENCES `secretarias` (`id`) ON UPDATE CASCADE;

--
-- Restrições para tabelas `sla`
--
ALTER TABLE `sla`
  ADD CONSTRAINT `fk_sla_categorias` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_sla_secretarias` FOREIGN KEY (`secretaria_id`) REFERENCES `secretarias` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_sla_subcategorias` FOREIGN KEY (`subcategoria_id`) REFERENCES `subcategorias` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Restrições para tabelas `subcategorias`
--
ALTER TABLE `subcategorias`
  ADD CONSTRAINT `fk_subcategorias_categorias` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON UPDATE CASCADE;

--
-- Restrições para tabelas `unidades`
--
ALTER TABLE `unidades`
  ADD CONSTRAINT `fk_unidades_secretarias` FOREIGN KEY (`secretaria_id`) REFERENCES `secretarias` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_unidades_setores` FOREIGN KEY (`setor_id`) REFERENCES `setores` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Restrições para tabelas `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_roles` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_users_secretarias` FOREIGN KEY (`secretaria_id`) REFERENCES `secretarias` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_users_setores` FOREIGN KEY (`setor_id`) REFERENCES `setores` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_users_unidades` FOREIGN KEY (`unidade_id`) REFERENCES `unidades` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
