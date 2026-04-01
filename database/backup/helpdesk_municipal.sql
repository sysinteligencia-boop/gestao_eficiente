-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 27/03/2026 às 14:08
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `helpdesk_municipal`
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `anexos`
--

INSERT INTO `anexos` (`id`, `demanda_id`, `user_id`, `original_name`, `stored_name`, `mime_type`, `size_bytes`, `created_at`) VALUES
(1, 2, 2, '9bd0307e-bb8c-48bf-952a-06d1811179df.png', 'afa5d9b1136e6fe7bf0c8d04fce7aa12.png', 'image/png', 1873245, '2026-03-25 21:33:17'),
(2, 2, 2, '9bd0307e-bb8c-48bf-952a-06d1811179df.png', '7a7a600cd459cdd916019338ad7f1a6f.png', 'image/png', 1873245, '2026-03-25 21:33:22'),
(3, 2, 2, 'Gmail - Ofício nº 29_2025_SEMAM_PMT.pdf', 'c87aa0fe01a649d8822b01f38802fa20.pdf', 'application/pdf', 877587, '2026-03-25 21:33:31'),
(4, 12, 7, 'WhatsApp Image 2026-03-26 at 10.57.53.jpeg', '89216288253c19b4c2ec023cb845a836.jpeg', 'image/jpeg', 277501, '2026-03-26 15:03:49'),
(5, 12, 7, 'relatorio-demandas-20260325-223806.xls', '9109d9fff1c0a447c67971b2f0d6f73a.xls', 'text/plain', 479, '2026-03-26 15:03:54');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `categorias`
--

INSERT INTO `categorias` (`id`, `name`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Hardware', 1, '2026-03-25 20:59:04', NULL),
(2, 'Software', 1, '2026-03-25 20:59:04', NULL),
(3, 'Rede', 1, '2026-03-25 20:59:04', NULL),
(4, 'Infraestrutura', 1, '2026-03-25 20:59:04', NULL),
(5, 'Manutenção Predial', 1, '2026-03-25 22:02:22', NULL);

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `comentarios`
--

INSERT INTO `comentarios` (`id`, `demanda_id`, `user_id`, `message`, `created_at`) VALUES
(1, 1, 2, 'Estamos encaminhando pro setor de T.I resolver o problema', '2026-03-25 21:25:48'),
(2, 1, 7, 'foi atribuido pra o tencico de informatica', '2026-03-25 21:48:52'),
(3, 1, 8, 'Roberto consertou o computador', '2026-03-25 21:50:01'),
(4, 2, 1, 'Informo que podemos concluir pois é o gabinete do seceetario autorizou', '2026-03-25 22:15:52');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `demandas`
--

INSERT INTO `demandas` (`id`, `code`, `opened_by_user_id`, `secretaria_id`, `setor_id`, `unidade_id`, `categoria_id`, `subcategoria_id`, `title`, `description`, `status`, `priority`, `assigned_user_id`, `secretaria_dispatch_user_id`, `secretaria_dispatch_text`, `secretaria_dispatch_at`, `sla_due_at`, `sla_status`, `resolution_tag`, `resolved_at`, `created_at`, `updated_at`) VALUES
(1, '20260325-0001', 5, 4, NULL, NULL, 1, NULL, 'computador quebrado', 'querbrou a tela do computador', 'RESOLVIDA', 'URGENTE', 8, 2, 'Encaminhado pra o TI', '2026-03-25 21:46:47', '2026-03-27 21:19:44', 'CUMPRIDO', 'RESOLVIDO', '2026-03-25 21:49:42', '2026-03-25 21:19:44', '2026-03-25 21:49:42'),
(2, '20260325-0002', 1, 4, NULL, NULL, 4, NULL, 'Solicitação do espaço pra reuniaõa', 'preciso do espaço para reunião', 'RESOLVIDA', 'BAIXA', NULL, 1, 'Informo que podemos concluir pois é o gabinete do seceetario autorizou', '2026-03-25 22:15:47', '2026-03-27 21:32:04', 'CUMPRIDO', 'RESOLVIDO', '2026-03-25 22:16:03', '2026-03-25 21:32:04', '2026-03-25 22:16:03'),
(3, '20260325-0003', 1, 2, NULL, NULL, 5, NULL, 'Pintura da Sala do Meio Ambiente', 'Solicito a pintura da sala do meio ambiente na cor branco neve', 'RESOLVIDA', 'ALTA', 9, 6, 'Encaminhado para Jucivaldo providenciar tintas e a pintura', '2026-03-25 22:07:04', '2026-03-28 22:03:15', 'CUMPRIDO', 'RESOLVIDO', '2026-03-25 22:08:44', '2026-03-25 22:03:15', '2026-03-25 22:08:44'),
(4, '20260326-0001', 1, 2, 5, NULL, 1, 2, 'teste', 'teste', 'EM_ANALISE', 'SEM', NULL, 6, 'encaminhado pra joão marcos', '2026-03-26 14:30:44', '2026-03-29 14:30:10', 'NO_PRAZO', NULL, NULL, '2026-03-26 14:30:10', '2026-03-26 14:30:44'),
(5, '20260326-0002', 1, 2, NULL, NULL, 1, 1, 'teste', 'teste', 'CANCELADA', 'SEM', NULL, NULL, NULL, NULL, '2026-03-29 14:30:20', 'CUMPRIDO', 'FALTA_MATERIAL', '2026-03-26 14:46:49', '2026-03-26 14:30:20', '2026-03-26 14:46:49'),
(6, '20260326-0003', 6, NULL, 4, NULL, 1, 2, 'teste', 'teste', 'ABERTA', 'SEM', NULL, NULL, NULL, NULL, NULL, 'SEM_SLA', NULL, NULL, '2026-03-26 14:32:19', '2026-03-26 14:32:19'),
(7, '20260326-0004', 6, NULL, 4, NULL, 1, NULL, 'teste', 'teste', 'ABERTA', 'SEM', NULL, NULL, NULL, NULL, NULL, 'SEM_SLA', NULL, NULL, '2026-03-26 14:32:28', '2026-03-26 14:32:28'),
(8, '20260326-0005', 6, NULL, 4, NULL, 1, 2, 'teste', 'tedte', 'ABERTA', 'SEM', NULL, NULL, NULL, NULL, NULL, 'SEM_SLA', NULL, NULL, '2026-03-26 14:32:51', '2026-03-26 14:32:51'),
(9, '20260326-0006', 6, NULL, 4, NULL, 1, NULL, 'teste', 'tedte', 'ABERTA', 'SEM', NULL, NULL, NULL, NULL, NULL, 'SEM_SLA', NULL, NULL, '2026-03-26 14:33:12', '2026-03-26 14:33:12'),
(10, '20260326-0007', 6, 5, NULL, NULL, 4, 6, 'teste', 'teste', 'ABERTA', 'SEM', NULL, NULL, NULL, NULL, '2026-03-28 14:33:20', 'NO_PRAZO', NULL, NULL, '2026-03-26 14:33:20', '2026-03-26 14:33:20'),
(11, '20260326-0008', 6, 5, NULL, NULL, 1, 2, 'teste', 'teste', 'ABERTA', 'SEM', NULL, NULL, NULL, NULL, '2026-03-28 14:33:31', 'NO_PRAZO', NULL, NULL, '2026-03-26 14:33:31', '2026-03-26 14:33:31'),
(12, '20260326-0009', 1, 1, 3, NULL, 1, 2, 'teste', 'teste', 'ABERTA', 'SEM', NULL, NULL, NULL, NULL, '2026-03-27 14:38:05', 'NO_PRAZO', NULL, NULL, '2026-03-26 14:38:05', '2026-03-26 14:38:05'),
(13, '20260326-0010', 2, 1, NULL, NULL, 1, 2, 'teste', 'teste', 'CANCELADA', 'SEM', NULL, NULL, NULL, NULL, '2026-03-27 14:41:53', 'CUMPRIDO', NULL, '2026-03-26 14:46:19', '2026-03-26 14:41:53', '2026-03-26 14:46:19'),
(14, '20260326-0011', 2, 2, NULL, NULL, 1, NULL, 'teste', 'teste', 'ABERTA', 'SEM', NULL, NULL, NULL, NULL, '2026-03-29 14:42:12', 'NO_PRAZO', NULL, NULL, '2026-03-26 14:42:12', '2026-03-26 14:42:12'),
(15, '20260326-0012', 1, 4, 1, NULL, 4, 6, 'teste', 'tedte', 'ABERTA', 'SEM', NULL, NULL, NULL, NULL, '2026-03-28 14:42:46', 'NO_PRAZO', NULL, NULL, '2026-03-26 14:42:46', '2026-03-26 14:42:46'),
(16, '20260326-0013', 2, 5, NULL, NULL, 1, 2, 'teste', 'tete', 'ABERTA', 'SEM', NULL, NULL, NULL, NULL, '2026-03-28 14:43:55', 'NO_PRAZO', NULL, NULL, '2026-03-26 14:43:55', '2026-03-26 14:43:55'),
(17, '20260326-0014', 2, 3, NULL, NULL, 1, NULL, 'teste', 'teste', 'ABERTA', 'SEM', NULL, NULL, NULL, NULL, '2026-03-28 14:44:10', 'NO_PRAZO', NULL, NULL, '2026-03-26 14:44:10', '2026-03-26 14:44:10'),
(18, '20260326-0015', 2, NULL, NULL, NULL, 1, 2, 'teste', 'teste', 'ABERTA', 'SEM', NULL, NULL, NULL, NULL, NULL, 'SEM_SLA', NULL, NULL, '2026-03-26 14:48:45', '2026-03-26 14:48:45'),
(19, '20260326-0016', 2, 1, NULL, NULL, 1, NULL, 'teste', 'teste', 'RESOLVIDA', 'SEM', 8, 7, 'encaminhaod', '2026-03-26 15:00:56', '2026-03-27 02:58:55', 'CUMPRIDO', NULL, '2026-03-26 15:01:23', '2026-03-26 14:58:55', '2026-03-26 15:01:23');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `historico`
--

INSERT INTO `historico` (`id`, `demanda_id`, `user_id`, `action`, `meta_json`, `created_at`) VALUES
(1, 1, 5, 'DEMANDA_CRIADA', '{\"title\":\"computador quebrado\",\"priority\":\"URGENTE\"}', '2026-03-25 21:19:44'),
(2, 1, 2, 'STATUS', '{\"from\":\"ABERTA\",\"to\":\"RECEBIDA_SECRETARIA\",\"resolution_tag\":\"\"}', '2026-03-25 21:21:53'),
(3, 1, 2, 'COMENTARIO', '{\"message\":\"Estamos encaminhando pro setor de T.I resolver o problema\"}', '2026-03-25 21:25:48'),
(4, 1, 2, 'ROTEAMENTO', '{\"secretaria_id\":2,\"setor_id\":1}', '2026-03-25 21:26:16'),
(5, 1, 6, 'ROTEAMENTO', '{\"secretaria_id\":4,\"setor_id\":null}', '2026-03-25 21:28:25'),
(6, 2, 1, 'DEMANDA_CRIADA', '{\"title\":\"Solicitação do espaço pra reuniaõa\",\"priority\":\"SEM\"}', '2026-03-25 21:32:04'),
(7, 2, 2, 'STATUS', '{\"from\":\"ABERTA\",\"to\":\"RECEBIDA_SECRETARIA\",\"resolution_tag\":\"\"}', '2026-03-25 21:32:58'),
(8, 2, 2, 'ANEXO', '{\"file\":\"afa5d9b1136e6fe7bf0c8d04fce7aa12.png\",\"mime\":\"image/png\",\"size\":1873245}', '2026-03-25 21:33:17'),
(9, 2, 2, 'ANEXO', '{\"file\":\"7a7a600cd459cdd916019338ad7f1a6f.png\",\"mime\":\"image/png\",\"size\":1873245}', '2026-03-25 21:33:22'),
(10, 2, 2, 'ANEXO', '{\"file\":\"c87aa0fe01a649d8822b01f38802fa20.pdf\",\"mime\":\"application/pdf\",\"size\":877587}', '2026-03-25 21:33:31'),
(11, 2, 2, 'ROTEAMENTO', '{\"secretaria_id\":1,\"setor_id\":null}', '2026-03-25 21:35:15'),
(12, 1, 1, 'ROTEAMENTO', '{\"secretaria_id\":4,\"setor_id\":null}', '2026-03-25 21:35:31'),
(13, 2, 1, 'ROTEAMENTO', '{\"secretaria_id\":4,\"setor_id\":null}', '2026-03-25 21:35:44'),
(14, 1, 1, 'ROTEAMENTO', '{\"secretaria_id\":1,\"setor_id\":null}', '2026-03-25 21:40:29'),
(15, 1, 1, 'ROTEAMENTO', '{\"secretaria_id\":4,\"setor_id\":null}', '2026-03-25 21:40:55'),
(16, 2, 2, 'PRIORIDADE', '{\"priority\":\"BAIXA\"}', '2026-03-25 21:45:35'),
(17, 2, 2, 'STATUS', '{\"from\":\"RECEBIDA_SECRETARIA\",\"to\":\"RECEBIDA_SECRETARIA\",\"resolution_tag\":\"\"}', '2026-03-25 21:45:52'),
(18, 1, 2, 'ROTEAMENTO', '{\"to_secretaria_id\":1}', '2026-03-25 21:46:20'),
(19, 1, 2, 'DESPACHO_SECRETARIA', '{\"text\":\"Encaminhado pra o TI\"}', '2026-03-25 21:46:47'),
(20, 1, 2, 'STATUS', '{\"from\":\"EM_ANALISE\",\"to\":\"ENCAMINHADA\",\"resolution_tag\":\"\"}', '2026-03-25 21:46:54'),
(21, 1, 7, 'ATRIBUICAO_TECNICO', '{\"assigned_user_id\":8}', '2026-03-25 21:48:38'),
(22, 1, 7, 'COMENTARIO', '{\"message\":\"foi atribuido pra o tencico de informatica\"}', '2026-03-25 21:48:52'),
(23, 1, 8, 'STATUS', '{\"from\":\"ENCAMINHADA\",\"to\":\"RESOLVIDA\",\"resolution_tag\":\"RESOLVIDO\"}', '2026-03-25 21:49:42'),
(24, 1, 8, 'COMENTARIO', '{\"message\":\"Roberto consertou o computador\"}', '2026-03-25 21:50:01'),
(25, 3, 1, 'DEMANDA_CRIADA', '{\"title\":\"Pintura da Sala do Meio Ambiente\",\"priority\":\"ALTA\",\"origin\":{\"user_id\":1,\"secretaria_id\":2,\"setor_id\":null,\"unidade_id\":null}}', '2026-03-25 22:03:15'),
(26, 3, 6, 'DESPACHO_SECRETARIA', '{\"text\":\"Encaminhado para Jucivaldo providenciar tintas e a pintura\"}', '2026-03-25 22:07:04'),
(27, 3, 1, 'ATRIBUICAO_TECNICO', '{\"assigned_user_id\":9}', '2026-03-25 22:08:13'),
(28, 3, 9, 'STATUS', '{\"from\":\"ENCAMINHADA\",\"to\":\"RESOLVIDA\",\"resolution_tag\":\"RESOLVIDO\"}', '2026-03-25 22:08:44'),
(29, 2, 1, 'DESPACHO_SECRETARIA', '{\"text\":\"Informo que podemos concluir pois é o gabinete do seceetario autorizou\"}', '2026-03-25 22:15:47'),
(30, 2, 1, 'COMENTARIO', '{\"message\":\"Informo que podemos concluir pois é o gabinete do seceetario autorizou\"}', '2026-03-25 22:15:52'),
(31, 2, 1, 'STATUS', '{\"from\":\"EM_ANALISE\",\"to\":\"RESOLVIDA\",\"resolution_tag\":\"RESOLVIDO\"}', '2026-03-25 22:16:03'),
(32, 4, 1, 'DEMANDA_CRIADA', '{\"title\":\"teste\",\"priority\":\"SEM\",\"origin\":{\"user_id\":1,\"secretaria_id\":2,\"setor_id\":5,\"unidade_id\":null}}', '2026-03-26 14:30:10'),
(33, 5, 1, 'DEMANDA_CRIADA', '{\"title\":\"teste\",\"priority\":\"SEM\",\"origin\":{\"user_id\":1,\"secretaria_id\":2,\"setor_id\":null,\"unidade_id\":null}}', '2026-03-26 14:30:20'),
(34, 4, 6, 'DESPACHO_SECRETARIA', '{\"text\":\"encaminhado pra joão marcos\"}', '2026-03-26 14:30:44'),
(35, 6, 6, 'DEMANDA_CRIADA', '{\"title\":\"teste\",\"priority\":\"SEM\",\"origin\":{\"user_id\":6,\"secretaria_id\":null,\"setor_id\":4,\"unidade_id\":null}}', '2026-03-26 14:32:19'),
(36, 7, 6, 'DEMANDA_CRIADA', '{\"title\":\"teste\",\"priority\":\"SEM\",\"origin\":{\"user_id\":6,\"secretaria_id\":null,\"setor_id\":4,\"unidade_id\":null}}', '2026-03-26 14:32:28'),
(37, 8, 6, 'DEMANDA_CRIADA', '{\"title\":\"teste\",\"priority\":\"SEM\",\"origin\":{\"user_id\":6,\"secretaria_id\":null,\"setor_id\":4,\"unidade_id\":null}}', '2026-03-26 14:32:51'),
(38, 9, 6, 'DEMANDA_CRIADA', '{\"title\":\"teste\",\"priority\":\"SEM\",\"origin\":{\"user_id\":6,\"secretaria_id\":null,\"setor_id\":4,\"unidade_id\":null}}', '2026-03-26 14:33:12'),
(39, 10, 6, 'DEMANDA_CRIADA', '{\"title\":\"teste\",\"priority\":\"SEM\",\"origin\":{\"user_id\":6,\"secretaria_id\":5,\"setor_id\":null,\"unidade_id\":null}}', '2026-03-26 14:33:20'),
(40, 11, 6, 'DEMANDA_CRIADA', '{\"title\":\"teste\",\"priority\":\"SEM\",\"origin\":{\"user_id\":6,\"secretaria_id\":5,\"setor_id\":null,\"unidade_id\":null}}', '2026-03-26 14:33:31'),
(41, 12, 1, 'DEMANDA_CRIADA', '{\"title\":\"teste\",\"priority\":\"SEM\",\"origin\":{\"user_id\":1,\"secretaria_id\":1,\"setor_id\":3,\"unidade_id\":null}}', '2026-03-26 14:38:05'),
(42, 13, 2, 'DEMANDA_CRIADA', '{\"title\":\"teste\",\"priority\":\"SEM\",\"origin\":{\"user_id\":2,\"secretaria_id\":1,\"setor_id\":null,\"unidade_id\":null}}', '2026-03-26 14:41:53'),
(43, 14, 2, 'DEMANDA_CRIADA', '{\"title\":\"teste\",\"priority\":\"SEM\",\"origin\":{\"user_id\":2,\"secretaria_id\":2,\"setor_id\":null,\"unidade_id\":null}}', '2026-03-26 14:42:12'),
(44, 15, 1, 'DEMANDA_CRIADA', '{\"title\":\"teste\",\"priority\":\"SEM\",\"origin\":{\"user_id\":1,\"secretaria_id\":4,\"setor_id\":1,\"unidade_id\":null}}', '2026-03-26 14:42:46'),
(45, 16, 2, 'DEMANDA_CRIADA', '{\"title\":\"teste\",\"priority\":\"SEM\",\"origin\":{\"user_id\":2,\"secretaria_id\":5,\"setor_id\":null,\"unidade_id\":null}}', '2026-03-26 14:43:55'),
(46, 17, 2, 'DEMANDA_CRIADA', '{\"title\":\"teste\",\"priority\":\"SEM\",\"origin\":{\"user_id\":2,\"secretaria_id\":3,\"setor_id\":null,\"unidade_id\":null}}', '2026-03-26 14:44:10'),
(47, 13, 2, 'STATUS', '{\"from\":\"ABERTA\",\"to\":\"CANCELADA\",\"resolution_tag\":null}', '2026-03-26 14:46:19'),
(48, 5, 1, 'STATUS', '{\"from\":\"ABERTA\",\"to\":\"CANCELADA\",\"resolution_tag\":\"FALTA_MATERIAL\"}', '2026-03-26 14:46:49'),
(49, 18, 2, 'DEMANDA_CRIADA', '{\"title\":\"teste\",\"priority\":\"SEM\",\"origin\":{\"user_id\":2,\"secretaria_id\":null,\"setor_id\":null,\"unidade_id\":null}}', '2026-03-26 14:48:45'),
(50, 19, 2, 'DEMANDA_CRIADA', '{\"title\":\"teste\",\"priority\":\"SEM\",\"origin\":{\"user_id\":2,\"secretaria_id\":1,\"setor_id\":null,\"unidade_id\":null}}', '2026-03-26 14:58:55'),
(51, 19, 7, 'STATUS', '{\"from\":\"ABERTA\",\"to\":\"RECEBIDA_SECRETARIA\",\"resolution_tag\":null}', '2026-03-26 15:00:34'),
(52, 19, 7, 'DESPACHO_SECRETARIA', '{\"text\":\"encaminhaod\"}', '2026-03-26 15:00:56'),
(53, 19, 7, 'ATRIBUICAO_TECNICO', '{\"assigned_user_id\":8}', '2026-03-26 15:01:01'),
(54, 19, 8, 'STATUS', '{\"from\":\"ENCAMINHADA\",\"to\":\"EM_EXECUCAO\",\"resolution_tag\":null}', '2026-03-26 15:01:16'),
(55, 19, 8, 'STATUS', '{\"from\":\"EM_EXECUCAO\",\"to\":\"PARCIALMENTE_RESOLVIDA\",\"resolution_tag\":null}', '2026-03-26 15:01:20'),
(56, 19, 8, 'STATUS', '{\"from\":\"PARCIALMENTE_RESOLVIDA\",\"to\":\"RESOLVIDA\",\"resolution_tag\":null}', '2026-03-26 15:01:23'),
(57, 12, 7, 'ANEXO', '{\"file\":\"89216288253c19b4c2ec023cb845a836.jpeg\",\"mime\":\"image/jpeg\",\"size\":277501}', '2026-03-26 15:03:49'),
(58, 12, 7, 'ANEXO', '{\"file\":\"9109d9fff1c0a447c67971b2f0d6f73a.xls\",\"mime\":\"text/plain\",\"size\":479}', '2026-03-26 15:03:54');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `roles`
--

INSERT INTO `roles` (`id`, `key`, `name`, `level`, `created_at`, `updated_at`) VALUES
(1, 'ADMINISTRADOR', 'Administrador', 100, '2026-03-25 20:59:03', NULL),
(2, 'PREFEITO', 'Prefeito/Gestor', 90, '2026-03-25 20:59:03', NULL),
(3, 'SECRETARIO', 'Secretário', 70, '2026-03-25 20:59:03', NULL),
(4, 'DIRETOR', 'Diretor/Setor', 50, '2026-03-25 20:59:03', NULL),
(5, 'TECNICO', 'Técnico', 40, '2026-03-25 20:59:03', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `secretarias`
--

CREATE TABLE `secretarias` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(160) NOT NULL,
  `sla_hours_default` int(11) NOT NULL DEFAULT 48,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `secretary_user_id` int(11) DEFAULT NULL,
  `email` varchar(190) DEFAULT NULL,
  `phone` varchar(40) DEFAULT NULL,
  `address_full` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `secretarias`
--

INSERT INTO `secretarias` (`id`, `name`, `sla_hours_default`, `is_active`, `created_at`, `updated_at`, `secretary_user_id`, `email`, `phone`, `address_full`, `latitude`, `longitude`) VALUES
(1, 'Secretaria de Tecnologia', 24, 1, '2026-03-25 20:59:04', '2026-03-25 22:14:16', NULL, NULL, NULL, NULL, NULL, NULL),
(2, 'Secretaria Municipal de Obras', 72, 1, '2026-03-25 20:59:04', '2026-03-25 22:14:22', NULL, NULL, NULL, NULL, NULL, NULL),
(3, 'Secretaria Municipal de Saude', 48, 1, '2026-03-25 20:59:04', '2026-03-25 22:14:29', NULL, NULL, NULL, NULL, NULL, NULL),
(4, 'Secretaria Municipal de Educação', 48, 1, '2026-03-25 20:59:04', '2026-03-25 22:14:35', NULL, NULL, NULL, NULL, NULL, NULL),
(5, 'Secretaria Municipal de Meio Ambiente', 48, 1, '2026-03-25 21:09:10', NULL, NULL, NULL, NULL, NULL, NULL, NULL);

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `setores`
--

INSERT INTO `setores` (`id`, `secretaria_id`, `name`, `responsible_user_id`, `email`, `phone`, `address_full`, `latitude`, `longitude`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 4, 'Escola Municipal José Medeiros Neto', NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-03-25 21:12:52', NULL),
(2, 1, 'Refrigeração', NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-03-25 21:43:16', NULL),
(3, 1, 'Informática', NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-03-25 21:43:25', NULL),
(4, 2, 'Eletricidade', NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-03-25 21:43:31', NULL),
(5, 2, 'Limpeza Urbana', NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-03-25 21:43:38', NULL),
(6, 2, 'Infraestrutura', NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-03-25 21:43:44', NULL);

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `sla`
--

INSERT INTO `sla` (`id`, `secretaria_id`, `categoria_id`, `subcategoria_id`, `hours`, `created_at`) VALUES
(1, 1, 3, NULL, 12, '2026-03-25 20:59:04'),
(2, 1, NULL, NULL, 24, '2026-03-25 20:59:04');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `subcategorias`
--

INSERT INTO `subcategorias` (`id`, `categoria_id`, `name`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Memória', 1, '2026-03-25 20:59:04', NULL),
(2, 1, 'HD/SSD', 1, '2026-03-25 20:59:04', NULL),
(3, 2, 'Instalação', 1, '2026-03-25 20:59:04', NULL),
(4, 2, 'Erro', 1, '2026-03-25 20:59:04', NULL),
(5, 3, 'Internet', 1, '2026-03-25 20:59:04', NULL),
(6, 4, 'Elétrica', 1, '2026-03-25 20:59:04', NULL),
(7, 5, 'Pintura', 1, '2026-03-25 22:02:28', NULL),
(8, 5, 'Instalação Elétrica', 1, '2026-03-25 22:02:39', NULL);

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  `password_hash` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `phone` varchar(20) DEFAULT NULL,
  `address_full` varchar(255) DEFAULT NULL,
  `job_title` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `users`
--

INSERT INTO `users` (`id`, `role_id`, `secretaria_id`, `setor_id`, `unidade_id`, `name`, `email`, `password_hash`, `is_active`, `created_at`, `updated_at`, `phone`, `address_full`, `job_title`) VALUES
(1, 1, NULL, NULL, NULL, 'Admin', 'admin@localhost', '$2y$10$FF.ukhi0LzUBxt4nodn0deMEp125FjyY7z8gDWuc.oKFiVxRuuBKy', 1, '2026-03-25 20:59:04', NULL, NULL, NULL, NULL),
(2, 3, 4, NULL, NULL, 'Mauricio Machado', 'mauricio@localhost', '$2y$10$xlfItVrrVm1lHweYawAI6.4cdpScSqAE4nHuikVhcVkEP36j32ucy', 1, '2026-03-25 21:09:44', '2026-03-25 21:21:19', NULL, NULL, NULL),
(3, 5, 2, 4, NULL, 'João Marcos', 'joao@localhost.com', '$2y$10$nIRO9I6zOavg4ymUC7KJxOoa9nADaBOE1amzo7iQCH2ATGUYrCOIe', 1, '2026-03-25 21:11:19', '2026-03-25 21:43:57', NULL, NULL, NULL),
(4, 2, NULL, NULL, NULL, 'Marcos Santos', 'ms@localhost', '$2y$10$ZnzD9FQqq/DwiJ2ikpVAvO8ndQSOqWCRKfTrg24Zmp/3YCd54T20.', 1, '2026-03-25 21:11:46', NULL, NULL, NULL, NULL),
(5, 4, 4, 1, NULL, 'Roberto Souza', 'roberto@localhost', '$2y$10$mXTIQdSZMZIy4v8nPAewD.hp7h5xW5pqvAYgwDflahTWklO3ZVl6G', 1, '2026-03-25 21:12:28', '2026-03-25 21:19:18', NULL, NULL, NULL),
(6, 3, 2, NULL, NULL, 'Marcondes', 'marcondes@localhost', '$2y$10$RFEmSwS7lAK3y/oKO.WpROTVs0XYd/VizXz.FT1.Ls4jOp5wnjFHm', 1, '2026-03-25 21:27:33', NULL, NULL, NULL, NULL),
(7, 3, 1, NULL, NULL, 'NETO', 'neto@localhost', '$2y$10$iZLQleNEEYijYimQKtQo9ewhnUshCNiwmgOJLN1Q7N942XH.cH1W.', 1, '2026-03-25 21:47:42', NULL, NULL, NULL, NULL),
(8, 5, 1, 3, NULL, 'felipe', 'felipe@localhost', '$2y$10$gmEJCu74808mbDR78VfLt.Tnm8aWGHzW5bU.tKGOX6aD3Imlx1ZUK', 1, '2026-03-25 21:48:01', NULL, NULL, NULL, NULL),
(9, 5, 2, 6, NULL, 'Jucivaldo', 'jucivaldo@localhost', '$2y$10$wv5xdKG6D41Ug8jVCahw7ejSSJQj3/vIB0tFHeFtFACdZ41.D8RbW', 1, '2026-03-25 22:05:28', '2026-03-25 22:06:37', NULL, NULL, NULL);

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
  ADD KEY `ix_secretarias_active` (`is_active`);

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
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `anexos`
--
ALTER TABLE `anexos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `comentarios`
--
ALTER TABLE `comentarios`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `demandas`
--
ALTER TABLE `demandas`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de tabela `historico`
--
ALTER TABLE `historico`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT de tabela `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `secretarias`
--
ALTER TABLE `secretarias`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `setores`
--
ALTER TABLE `setores`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `sla`
--
ALTER TABLE `sla`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `subcategorias`
--
ALTER TABLE `subcategorias`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de tabela `unidades`
--
ALTER TABLE `unidades`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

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
