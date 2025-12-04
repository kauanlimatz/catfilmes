-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 04/12/2025 às 02:41
-- Versão do servidor: 8.0.41
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `filmes25`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_agendamentos`
--

CREATE TABLE `tb_agendamentos` (
  `id_agendamento` int NOT NULL,
  `id_user` int NOT NULL,
  `nome_filme` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `genero` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `classificacao` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `duracao` int NOT NULL,
  `cinema` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nome_usuario` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `horario` time NOT NULL,
  `data_agendamento` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_catalogo_filmes`
--

CREATE TABLE `tb_catalogo_filmes` (
  `id_filme` int NOT NULL,
  `nome_filme` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `genero` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `classificacao` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `duracao` int NOT NULL,
  `status_filme` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'Disponível',
  `poster` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT 'default.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `tb_catalogo_filmes`
--

INSERT INTO `tb_catalogo_filmes` (`id_filme`, `nome_filme`, `genero`, `classificacao`, `duracao`, `status_filme`, `poster`) VALUES
(1, 'F1', 'Ação, Aventura', '12 anos', 135, 'Disponível', 'F1.jpeg'),
(2, 'O Brutalista', 'Ficção Científica, Ação', '14 anos', 125, 'Disponível', 'OBrutalista.jpeg'),
(3, 'Pecadores', 'Terror, Suspense', '18 anos', 108, 'Disponível', 'Pecadores.jpg'),
(4, 'Anora', 'Drama, Romance', '18 anos', 115, 'Disponível', 'Anora.jpg'),
(5, 'Ainda Estou Aqui', 'Drama, Suspense', '14 anos', 120, 'Disponível', 'AindaEstouAqui.jpg'),
(6, 'Bailarina', 'Ação', '12 anos', 110, 'Disponível', 'Bailarina.jpeg');

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_contatos`
--

CREATE TABLE `tb_contatos` (
  `id_contatos` int NOT NULL,
  `nome_contatos` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `fone_contatos` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email_contatos` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `foto_contatos` varchar(254) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `id_user` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_filmes`
--

CREATE TABLE `tb_filmes` (
  `id_filmes` int NOT NULL,
  `id_user` int NOT NULL,
  `nome_usuario` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nome_filmes` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `genero_filmes` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `classificacao_filmes` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cinema_filmes` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `horario_filmes` time NOT NULL,
  `duracao_filmes` int NOT NULL,
  `poster_filmes` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `data_cadastro` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_user`
--

CREATE TABLE `tb_user` (
  `id_user` int NOT NULL,
  `foto_user` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nome_user` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email_user` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `senha_user` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_user`
--

INSERT INTO `tb_user` (`id_user`, `foto_user`, `nome_user`, `email_user`, `senha_user`) VALUES
(21, '692884750893e.jpg', 'kauan', 'kauanlima6547@gmail.com', '$2y$10$d9YqlRTj7WqRDLjhmS5eee0YOgMyp9UkA4HtF5T9FBbV/re23X5Tq'),
(22, 'avatar-padrao.png', 'maria', 'maria@gmail.com', '$2y$10$Fv7.MPW6DOdCbnyOurczO.3RZ2jpOhS66lNxXYm2udstljjHZnWfy'),
(23, 'avatar-padrao.png', 'andre', 'andre@gmail.com', '$2y$10$1jG.7pcjKbqopCvFWt9G6uIVwX7sDarj8pD3sEeUm8s8FI1Hfzgw6');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `tb_agendamentos`
--
ALTER TABLE `tb_agendamentos`
  ADD PRIMARY KEY (`id_agendamento`),
  ADD KEY `idx_user` (`id_user`),
  ADD KEY `idx_data` (`data_agendamento`);

--
-- Índices de tabela `tb_catalogo_filmes`
--
ALTER TABLE `tb_catalogo_filmes`
  ADD PRIMARY KEY (`id_filme`);

--
-- Índices de tabela `tb_contatos`
--
ALTER TABLE `tb_contatos`
  ADD PRIMARY KEY (`id_contatos`),
  ADD KEY `fk_id_usuario` (`id_user`);

--
-- Índices de tabela `tb_filmes`
--
ALTER TABLE `tb_filmes`
  ADD PRIMARY KEY (`id_filmes`);

--
-- Índices de tabela `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `tb_agendamentos`
--
ALTER TABLE `tb_agendamentos`
  MODIFY `id_agendamento` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=96;

--
-- AUTO_INCREMENT de tabela `tb_catalogo_filmes`
--
ALTER TABLE `tb_catalogo_filmes`
  MODIFY `id_filme` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `tb_contatos`
--
ALTER TABLE `tb_contatos`
  MODIFY `id_contatos` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT de tabela `tb_filmes`
--
ALTER TABLE `tb_filmes`
  MODIFY `id_filmes` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `tb_contatos`
--
ALTER TABLE `tb_contatos`
  ADD CONSTRAINT `fk_id_usuario` FOREIGN KEY (`id_user`) REFERENCES `tb_user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
