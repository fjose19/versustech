-- phpMyAdmin SQL Dump
-- version 5.2.3-1.el10_1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Tempo de geração: 07/12/2026 às 19:23
-- Versão do servidor: 8.0.44
-- Versão do PHP: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `lider_mercado`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `caixa`
--

CREATE TABLE `caixa` (
  `controle` int NOT NULL,
  `franquia` varchar(30) NOT NULL,
  `filial_id` int NOT NULL,
  `operador_id` int NOT NULL,
  `dt_mov` date NOT NULL,
  `tipo_mov` varchar(10) DEFAULT '-' COMMENT 'Credito / Debito',
  `tipo_doc` varchar(5) DEFAULT '-' COMMENT 'RG / CNH / CPF / CNPJ',
  `doc` varchar(20) DEFAULT '0',
  `cliente_id` int DEFAULT '0',
  `nome` varchar(100) DEFAULT '-' COMMENT 'Nome do Favorecido',
  `valor` float NOT NULL,
  `dinheiro` float DEFAULT '0',
  `pix` float DEFAULT '0',
  `cartao` float DEFAULT '0',
  `deposito` float DEFAULT '0',
  `transferencia` float DEFAULT '0',
  `custo_id` int NOT NULL,
  `referente` varchar(400) DEFAULT '-',
  `dinheiro_compl` varchar(100) DEFAULT '-',
  `cartao_compl` varchar(100) DEFAULT '-',
  `transferencia_compl` varchar(100) DEFAULT '-',
  `deposito_compl` varchar(100) DEFAULT '-',
  `pix_compl` varchar(100) DEFAULT '-',
  `custo_controle` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `cartao_bandeira`
--

CREATE TABLE `cartao_bandeira` (
  `controle` int NOT NULL,
  `franquia` varchar(30) NOT NULL,
  `filial_id` int NOT NULL,
  `bandeira_id` int NOT NULL,
  `bandeira_descr` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `carta_correcao_nfe`
--

CREATE TABLE `carta_correcao_nfe` (
  `controle` int NOT NULL,
  `franquia` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `filial_id` int NOT NULL,
  `chave` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `protocolo` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '0',
  `dt_emissao` date NOT NULL,
  `sequencial` int NOT NULL,
  `operador_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `centro_custo`
--

CREATE TABLE `centro_custo` (
  `franquia` varchar(30) NOT NULL,
  `controle` int NOT NULL,
  `cod_reduzido` int NOT NULL,
  `codigo` varchar(30) NOT NULL,
  `ativo` varchar(1) NOT NULL,
  `categoria` varchar(1) NOT NULL,
  `descricao` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `cidades`
--

CREATE TABLE `cidades` (
  `cidade_id` varchar(11) NOT NULL,
  `cliente_nome` varchar(40) NOT NULL,
  `cidade_uf` varchar(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `classes_produtos`
--

CREATE TABLE `classes_produtos` (
  `controle` int NOT NULL,
  `franquia` varchar(30) NOT NULL,
  `filial_id` int DEFAULT '0',
  `classe_id` int NOT NULL,
  `classe_nome` varchar(30) NOT NULL,
  `classe_dt_cad` date NOT NULL,
  `classe_dt_altera` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `clientes`
--

CREATE TABLE `clientes` (
  `controle` int NOT NULL,
  `franquia` varchar(30) NOT NULL,
  `filial_id` int DEFAULT '0',
  `cliente_id` int NOT NULL,
  `cliente_cpf_cnpj` varchar(18) DEFAULT NULL,
  `cliente_rg_ie` varchar(20) DEFAULT NULL,
  `cliente_nome` varchar(100) DEFAULT NULL,
  `cliente_apelido` varchar(50) DEFAULT NULL,
  `cliente_email` varchar(100) DEFAULT NULL,
  `cliente_dt_nascimento` date DEFAULT NULL,
  `cliente_fone` varchar(20) DEFAULT NULL,
  `cliente_fone2` varchar(20) DEFAULT NULL,
  `cliente_uf` varchar(2) DEFAULT NULL,
  `cliente_cep` varchar(10) DEFAULT NULL,
  `cliente_cmunicipio` int DEFAULT NULL,
  `cliente_xmunicipio` varchar(35) DEFAULT NULL,
  `cliente_endereco` varchar(50) DEFAULT NULL,
  `cliente_bairro` varchar(30) DEFAULT NULL,
  `cliente_ativo` tinyint(1) DEFAULT '1',
  `cliente_motivo_ativo` varchar(200) DEFAULT NULL,
  `cliente_credito_liberado` float DEFAULT '0',
  `cliente_dt_credito` date DEFAULT NULL,
  `cliente_motivo_credito` varchar(200) DEFAULT NULL,
  `cliente_dt_alteracao` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `cliente_dt_cadastro` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `cliente_est_civil` varchar(30) DEFAULT NULL,
  `cliente_pai` varchar(50) DEFAULT NULL,
  `cliente_mae` varchar(50) DEFAULT NULL,
  `cliente_tipo` int DEFAULT NULL,
  `cliente_user_id_cad` int DEFAULT NULL,
  `cliente_tipo_endereco` varchar(30) DEFAULT '-',
  `cliente_endereco_compl` varchar(50) DEFAULT '-',
  `cliente_endereco_referencia` varchar(100) DEFAULT '-',
  `cliente_tabela_preco` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `clientes_enderecos`
--

CREATE TABLE `clientes_enderecos` (
  `controle` int NOT NULL,
  `franquia` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `cliente_id` int NOT NULL,
  `tipo_endereco` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `cep` varchar(15) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '00.000-000',
  `uf` varchar(2) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '-',
  `ibge` int DEFAULT '0',
  `cidade` varchar(35) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '-',
  `logradouro` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '-',
  `bairro` varchar(35) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '-',
  `complemento` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '-',
  `referencia` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '-'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `conta_corrente`
--

CREATE TABLE `conta_corrente` (
  `franquia` varchar(30) NOT NULL,
  `controle` int NOT NULL,
  `tipo_conta` int NOT NULL,
  `banco_numero` varchar(3) NOT NULL,
  `banco_nome` varchar(30) NOT NULL,
  `banco_agencia` varchar(10) NOT NULL,
  `banco_conta` varchar(20) NOT NULL,
  `banco_cta_dv` varchar(5) NOT NULL,
  `titular` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `controle_conta`
--

CREATE TABLE `controle_conta` (
  `franquia` varchar(30) NOT NULL,
  `controle` int NOT NULL,
  `filial_id` int NOT NULL,
  `dt_mov` date NOT NULL,
  `id_movimento` int DEFAULT NULL,
  `tipo_mov` int DEFAULT NULL,
  `controle_conta` int DEFAULT NULL,
  `historico` varchar(400) DEFAULT NULL,
  `operador_lcto` int DEFAULT NULL,
  `valor` float DEFAULT NULL,
  `tipo_origem` varchar(1) DEFAULT NULL,
  `origem_controle` int DEFAULT NULL,
  `destino_controle` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `controle_pagar`
--

CREATE TABLE `controle_pagar` (
  `franquia` varchar(30) NOT NULL,
  `filial_id` int NOT NULL,
  `controle` int NOT NULL,
  `fonte_pagadora_id` int DEFAULT NULL,
  `fornecedor_controle` int DEFAULT NULL,
  `dt_cadastro` date DEFAULT NULL,
  `dt_alteracao` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `dt_vcto` date DEFAULT NULL,
  `user_lcto` int DEFAULT NULL,
  `user_altera` int DEFAULT NULL,
  `valor` float DEFAULT NULL,
  `custo_controle` int DEFAULT NULL,
  `tipo_conta` varchar(10) DEFAULT NULL,
  `numero_conta` varchar(30) DEFAULT NULL,
  `situacao` int DEFAULT NULL,
  `user_baixa` int DEFAULT NULL,
  `dt_baixa` datetime DEFAULT NULL,
  `dt_quit` date DEFAULT NULL,
  `vlr_quit` float DEFAULT NULL,
  `ean` varchar(60) DEFAULT NULL,
  `observacao` varchar(400) DEFAULT NULL,
  `chave` varchar(50) DEFAULT '0',
  `num_nfe` int DEFAULT '0',
  `dt_emissao_nfe` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `controle_receber`
--

CREATE TABLE `controle_receber` (
  `franquia` varchar(30) NOT NULL,
  `controle` int NOT NULL,
  `filial_id` int NOT NULL,
  `dt_mov` date DEFAULT NULL,
  `dt_vcto` date DEFAULT NULL,
  `dt_pgto` date DEFAULT NULL,
  `cliente_id` int NOT NULL,
  `num_fat` varchar(11) DEFAULT NULL COMMENT 'Numero do Faturamento Geral da Franquia',
  `num_fat_filial` varchar(11) DEFAULT '0' COMMENT 'Numero do Faturamento na Filial',
  `vlr_fat` float NOT NULL,
  `vlr_parcela` float NOT NULL,
  `vlr_aberto` float NOT NULL,
  `vlr_juros` float DEFAULT NULL,
  `vlr_quitado` float DEFAULT NULL,
  `vlr_juros_rec` float DEFAULT NULL,
  `situacao` int NOT NULL COMMENT '1 = Ativo 0= Cancelada',
  `qtde_parcelas` int NOT NULL,
  `parcela` int NOT NULL,
  `dias_atraso` int DEFAULT NULL,
  `operador_id_lcto` int DEFAULT NULL,
  `operador_id_quit` int DEFAULT NULL,
  `operador_id_vinculado` int DEFAULT NULL,
  `nome_comprador` varchar(100) DEFAULT NULL,
  `custo_id` int DEFAULT NULL,
  `tipo_parcela` varchar(20) DEFAULT NULL,
  `plano` varchar(15) DEFAULT NULL,
  `financeira_id` int DEFAULT '0',
  `convenio_id` int DEFAULT '0',
  `natureza_id` int DEFAULT '0',
  `dt_quitacao` date DEFAULT NULL,
  `vlr_ult_pgto` float DEFAULT '0',
  `vlr_saldo_juros` float DEFAULT '0',
  `vendedor_id` int NOT NULL DEFAULT '0',
  `hostname` varchar(50) DEFAULT '-',
  `controle_ccx` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `controle_receber_haver`
--

CREATE TABLE `controle_receber_haver` (
  `franquia` varchar(30) NOT NULL,
  `controle` int NOT NULL,
  `filial_id` int NOT NULL,
  `dt_mov` date DEFAULT NULL,
  `dt_vcto` date DEFAULT NULL,
  `dt_pgto` date DEFAULT NULL,
  `cliente_id` int NOT NULL,
  `num_fat` varchar(11) DEFAULT NULL,
  `vlr_fat` float NOT NULL,
  `vlr_parcela` float NOT NULL,
  `vlr_aberto` float NOT NULL,
  `vlr_juros` float DEFAULT NULL,
  `vlr_quitado` float DEFAULT NULL,
  `vlr_juros_rec` float DEFAULT NULL,
  `dinheiro` float DEFAULT '0',
  `dinheiro_compl` varchar(100) DEFAULT '-',
  `cartao` float DEFAULT '0',
  `cartao_compl` varchar(100) DEFAULT '-',
  `pix` float DEFAULT '0',
  `pix_compl` varchar(100) DEFAULT '-',
  `deposito` float DEFAULT '0',
  `deposito_compl` varchar(100) DEFAULT '-',
  `transferencia` float DEFAULT '0',
  `transferencia_compl` varchar(100) DEFAULT '-',
  `situacao` int NOT NULL,
  `qtde_parcelas` int NOT NULL,
  `parcela` int NOT NULL,
  `dias_atraso` int DEFAULT NULL,
  `operador_id_lcto` int DEFAULT NULL,
  `operador_id_quit` int DEFAULT NULL,
  `operador_id_vinculado` int DEFAULT NULL,
  `nome_comprador` varchar(100) DEFAULT NULL,
  `custo_id` int DEFAULT NULL,
  `tipo_parcela` varchar(20) DEFAULT NULL,
  `plano` varchar(15) DEFAULT NULL,
  `controle_ccx` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `convenio`
--

CREATE TABLE `convenio` (
  `controle` int NOT NULL,
  `franquia` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `convenio_id` int NOT NULL,
  `convenio_descr` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `convenio_status` int DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `estoque`
--

CREATE TABLE `estoque` (
  `controle` int NOT NULL,
  `franquia` varchar(30) NOT NULL,
  `filial_id` int NOT NULL,
  `prod_id` int NOT NULL,
  `prod_cod_barra` varchar(15) NOT NULL,
  `qtde` float NOT NULL,
  `dt_saldo` timestamp NULL DEFAULT NULL,
  `user_saldo` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `estoque_entradas`
--

CREATE TABLE `estoque_entradas` (
  `franquia` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `controle` int NOT NULL,
  `filial_id` int NOT NULL,
  `tipo_entrada` varchar(15) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `id` int NOT NULL,
  `chave` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `dt_emissao` date NOT NULL,
  `dt_lcto` datetime NOT NULL,
  `operador_id` int NOT NULL,
  `valor` float DEFAULT NULL,
  `fornecedor_id` int NOT NULL,
  `razao` varchar(300) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT ' '
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `estoque_ent_itens`
--

CREATE TABLE `estoque_ent_itens` (
  `franquia` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `controle` int NOT NULL,
  `filial_id` int NOT NULL,
  `id_entrada` int NOT NULL,
  `dt_emissao` date NOT NULL,
  `dt_lcto` datetime NOT NULL,
  `fornecedor_id` int NOT NULL,
  `operador_id` int NOT NULL,
  `prod_id` int NOT NULL,
  `prod_descr` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `prod_grupo_id` int DEFAULT NULL,
  `prod_marca_id` int DEFAULT NULL,
  `preco_vv` float DEFAULT '0',
  `preco_vp` float DEFAULT '0',
  `preco_va` float DEFAULT '0',
  `preco_compras` float DEFAULT '0',
  `preco_c` float DEFAULT '0',
  `lucro_margem` float DEFAULT '0',
  `lucro_unit` float DEFAULT '0',
  `qtde` float DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `estoque_transferencia`
--

CREATE TABLE `estoque_transferencia` (
  `franquia` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `controle` int NOT NULL,
  `filial_id` int NOT NULL,
  `num_fat` int NOT NULL,
  `data` date NOT NULL,
  `hora` varchar(10) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `user_id` int NOT NULL,
  `itens_num` int NOT NULL,
  `itens_qtde` float NOT NULL,
  `filial_destino` int NOT NULL,
  `motorista` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `recebido_em` date DEFAULT NULL,
  `recebido_hora` varchar(10) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `recebido_por` int DEFAULT NULL,
  `valor` float NOT NULL,
  `obs` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `filial`
--

CREATE TABLE `filial` (
  `controle` int NOT NULL,
  `filial_id` int NOT NULL,
  `filial_razao_social` varchar(145) DEFAULT NULL,
  `filial_nome_fantasia` varchar(145) DEFAULT NULL,
  `filial_cnpj` varchar(25) DEFAULT NULL,
  `filial_ie` varchar(25) DEFAULT NULL,
  `filial_telefone_fixo` varchar(25) DEFAULT NULL,
  `filial_telefone_movel` varchar(25) NOT NULL,
  `filial_email` varchar(100) DEFAULT NULL,
  `filial_site_url` varchar(100) DEFAULT NULL,
  `filial_cep` varchar(25) DEFAULT NULL,
  `filial_endereco` varchar(145) DEFAULT NULL,
  `filial_numero` varchar(25) DEFAULT NULL,
  `filial_cidade` varchar(45) DEFAULT NULL,
  `filial_ibge` varchar(10) DEFAULT '0',
  `filial_bairro` varchar(30) NOT NULL,
  `filial_estado` varchar(2) DEFAULT NULL,
  `filial_txt_ordem_servico` tinytext,
  `filial_data_alteracao` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `franquia` varchar(30) NOT NULL,
  `filial_ativo` int DEFAULT '0',
  `filial_pesq_prod` int DEFAULT '0' COMMENT '0 = pesq. Global / 1 = pesq. Filial',
  `tipo_faturamento` varchar(30) DEFAULT 'crediario',
  `filial_regime` int NOT NULL,
  `filial_juros_rec` float DEFAULT '0',
  `filial_juros_carencia` int DEFAULT '0',
  `custo_venda` int DEFAULT '0',
  `filial_facebook` varchar(100) DEFAULT NULL,
  `filial_instagran` varchar(100) DEFAULT NULL,
  `segmento` varchar(30) DEFAULT NULL,
  `ean_13` char(1) DEFAULT NULL,
  `filial_certificado_pws` varchar(30) DEFAULT '0',
  `filial_certificado_vcto` date DEFAULT NULL,
  `filial_certificado_serial` varchar(50) DEFAULT '0',
  `token` varchar(100) DEFAULT '0',
  `csc_nfce_producao` varchar(100) DEFAULT '-',
  `csc_nfce_homologacao` varchar(100) DEFAULT '-',
  `sequencia_nfce` int DEFAULT '0',
  `sequencia_nfe` int DEFAULT '0',
  `sincronizado_em` datetime DEFAULT NULL,
  `confirma_balcao` char(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura para tabela `financeira`
--

CREATE TABLE `financeira` (
  `controle` int NOT NULL,
  `franquia` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `financeira_id` int NOT NULL,
  `financeira_descr` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `financeira_status` int DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `fonte_pagadora`
--

CREATE TABLE `fonte_pagadora` (
  `franquia` varchar(30) NOT NULL,
  `controle` int NOT NULL,
  `cpf_cnpj` varchar(20) NOT NULL,
  `nome_fonte` varchar(100) NOT NULL,
  `dt_alteracao` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `fornecedores`
--

CREATE TABLE `fornecedores` (
  `controle` int NOT NULL,
  `filial_id` int DEFAULT '0',
  `fornecedor_id` int NOT NULL,
  `fornecedor_data_cadastro` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `fornecedor_razao` varchar(200) DEFAULT NULL,
  `fornecedor_nome_fantasia` varchar(145) DEFAULT NULL,
  `fornecedor_cnpj` varchar(20) DEFAULT NULL,
  `fornecedor_ie` varchar(20) DEFAULT NULL,
  `fornecedor_telefone` varchar(20) DEFAULT NULL,
  `fornecedor_celular` varchar(20) DEFAULT NULL,
  `fornecedor_email` varchar(100) DEFAULT NULL,
  `fornecedor_contato` varchar(45) DEFAULT NULL,
  `fornecedor_cep` varchar(10) DEFAULT NULL,
  `fornecedor_endereco` varchar(145) DEFAULT NULL,
  `fornecedor_ccidade` int DEFAULT NULL,
  `fornecedor_bairro` varchar(45) DEFAULT NULL,
  `fornecedor_cidade` varchar(45) DEFAULT NULL,
  `fornecedor_estado` varchar(2) DEFAULT NULL,
  `fornecedor_ativo` tinyint(1) DEFAULT NULL,
  `fornecedor_obs` tinytext,
  `fornecedor_data_alteracao` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `franquia` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura para tabela `groups`
--

CREATE TABLE `groups` (
  `id` mediumint UNSIGNED NOT NULL,
  `name` varchar(20) NOT NULL,
  `description` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Estrutura para tabela `grupos_produtos`
--

CREATE TABLE `grupos_produtos` (
  `controle` int NOT NULL,
  `franquia` varchar(30) NOT NULL,
  `filial_id` int DEFAULT '0',
  `grupo_prod_id` int NOT NULL,
  `grupo_prod_nome` varchar(30) NOT NULL,
  `grupo_prod_ncm` varchar(10) DEFAULT NULL,
  `grupo_prod_cfop` varchar(4) DEFAULT NULL,
  `grupo_prod_aliq_cofins` float DEFAULT '0',
  `grupo_prod_cofins` varchar(3) DEFAULT NULL,
  `grupo_prod_aliq_pis` float DEFAULT '0',
  `grupo_prod_pis` varchar(3) DEFAULT NULL,
  `grupo_prod_aliq_ipi` float DEFAULT '0',
  `grupo_prod_ipi` varchar(3) DEFAULT NULL,
  `grupo_prod_aliq_icms` float DEFAULT '0',
  `grupo_prod_icms` varchar(3) DEFAULT NULL,
  `grupo_prod_lucro` float DEFAULT '0',
  `grupo_prod_dt_altera` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `grupo_prod_dt_cad` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `inutilizacao_nfe`
--

CREATE TABLE `inutilizacao_nfe` (
  `controle` int NOT NULL,
  `franquia` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `filial_id` int NOT NULL,
  `inicial` int NOT NULL,
  `final` int NOT NULL,
  `dt_emissao` date NOT NULL,
  `protocolo` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `justificativa` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `operador_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `LidesOperacional`
--

CREATE TABLE `LidesOperacional` (
  `controle` int NOT NULL,
  `nome` varchar(50) NOT NULL,
  `whatsapp` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `vendaCancelada` char(1) DEFAULT NULL,
  `vendaAlterada` char(1) DEFAULT NULL,
  `apontamentoCCx` char(1) DEFAULT NULL,
  `fechamentoCCx` char(1) DEFAULT NULL,
  `recebimentoSangrias` char(1) DEFAULT NULL,
  `sangriaAlterada` char(1) DEFAULT NULL,
  `situacao` int DEFAULT NULL,
  `dtSituacao` timestamp NULL DEFAULT NULL,
  `motivoSituacao` varchar(100) DEFAULT NULL,
  `criado_em` timestamp NULL DEFAULT NULL,
  `alterado_em` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` int UNSIGNED NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `login` varchar(100) NOT NULL,
  `time` int UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Estrutura para tabela `marca_produtos`
--

CREATE TABLE `marca_produtos` (
  `controle` int NOT NULL,
  `franquia` varchar(30) NOT NULL,
  `filial_id` int DEFAULT '0',
  `marca_id` int NOT NULL,
  `marca_nome` varchar(30) NOT NULL,
  `marca_dt_cad` date NOT NULL,
  `marca_dt_altera` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `meios_pgto`
--

CREATE TABLE `meios_pgto` (
  `controle` int NOT NULL,
  `franquia` varchar(30) NOT NULL,
  `id_pgto` int NOT NULL,
  `descr_pgto` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `natureza`
--

CREATE TABLE `natureza` (
  `controle` int NOT NULL,
  `franquia` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `natureza_id` int NOT NULL,
  `natureza_descr` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `natureza_status` int DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `ncm`
--

CREATE TABLE `ncm` (
  `ncm` varchar(10) NOT NULL,
  `data_inicio` date DEFAULT NULL,
  `data_fim` date DEFAULT NULL,
  `descricao` text NOT NULL,
  `alterado_em` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `nfce`
--

CREATE TABLE `nfce` (
  `controle` int NOT NULL,
  `franquia` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `filial_id` int NOT NULL,
  `nfce_id` int DEFAULT '0',
  `venda_id` int DEFAULT '0',
  `dt_emissao` date NOT NULL,
  `cliente_id` int NOT NULL,
  `cliente_nome` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `cliente_cpf_cnpj` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `chave` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '0',
  `protocolo` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '-',
  `nfe_valor` double DEFAULT '0',
  `nfe_cstat` int DEFAULT '0',
  `operador_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `nfe_saida`
--

CREATE TABLE `nfe_saida` (
  `controle` int NOT NULL,
  `franquia` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `filial_id` int NOT NULL,
  `nfe_id` int DEFAULT '0',
  `dt_emissao` date NOT NULL,
  `cliente_id` int NOT NULL,
  `cliente_nome` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `cliente_cpf_cnpj` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `chave` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '0',
  `protocolo` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '-',
  `nfe_valor` double DEFAULT '0',
  `nfe_cstat` int DEFAULT '0',
  `nfe_finalidade` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `nfe_tipo` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '-',
  `operador_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `nfe_saida_msg`
--

CREATE TABLE `nfe_saida_msg` (
  `controle` int NOT NULL,
  `franquia` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `filial` int NOT NULL,
  `aliquota` float DEFAULT '0',
  `msg` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `operador`
--

CREATE TABLE `operador` (
  `controle` int NOT NULL,
  `franquia` varchar(30) NOT NULL,
  `operador_id` int NOT NULL,
  `operador_nome` varchar(50) NOT NULL,
  `situacao` int NOT NULL,
  `dt_cadastro` date NOT NULL,
  `pws` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `orcamento`
--

CREATE TABLE `orcamento` (
  `controle` int NOT NULL,
  `franquia` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `filial_id` int NOT NULL,
  `orca_id` int NOT NULL,
  `orca_dt` date NOT NULL,
  `origem_fatura` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `tipo_crediario` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `orca_status` int NOT NULL,
  `orca_frete` float NOT NULL DEFAULT '0',
  `orca_total_prod` float NOT NULL,
  `orca_total_desc` float NOT NULL,
  `orca_total_pagar` float NOT NULL,
  `cliente_id` int DEFAULT '0',
  `cliente_nome` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `cliente_cpf_cnpj` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `orca_operador_id` int NOT NULL,
  `orca_vendedor_id` int NOT NULL,
  `orca_obs` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `orcamento_produtos`
--

CREATE TABLE `orcamento_produtos` (
  `controle` int NOT NULL,
  `franquia` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `filial_id` int NOT NULL,
  `orca_id` int NOT NULL,
  `prod_id` int NOT NULL,
  `prod_ean` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT ' ',
  `prod_descr` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `prod_und` varchar(3) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '',
  `vendedor_id` int NOT NULL,
  `qtde` float NOT NULL,
  `preco_unit` float NOT NULL,
  `tipo_preco` varchar(1) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT ' ',
  `desconto` float NOT NULL,
  `total` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `origem_vendas`
--

CREATE TABLE `origem_vendas` (
  `controle` int NOT NULL,
  `origem_vendas` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `produtos`
--

CREATE TABLE `produtos` (
  `controle` int NOT NULL,
  `franquia` varchar(30) NOT NULL,
  `filial_id` int DEFAULT '0',
  `prod_id` int NOT NULL,
  `prod_cod_barra` varchar(15) DEFAULT NULL,
  `prod_fornecedor` varchar(20) DEFAULT '',
  `prod_referencia` varchar(30) DEFAULT NULL,
  `prod_descr` varchar(100) NOT NULL,
  `prod_und_varejo` varchar(3) DEFAULT NULL,
  `prod_sessao` varchar(15) DEFAULT NULL,
  `prod_grupo_id` int DEFAULT NULL,
  `prod_subgrupo_id` int DEFAULT NULL,
  `prod_marca_id` int DEFAULT NULL,
  `prod_classe_id` int DEFAULT NULL,
  `prod_und_atacado` varchar(3) DEFAULT NULL,
  `prod_altera_descr` varchar(1) DEFAULT NULL,
  `prod_usa_balanca` varchar(1) DEFAULT NULL,
  `prod_ativo` varchar(1) DEFAULT NULL,
  `prod_ncm` varchar(10) DEFAULT NULL,
  `prod_cfop` int DEFAULT NULL,
  `prod_cst_icms` varchar(3) DEFAULT NULL,
  `prod_cst_pis` varchar(3) DEFAULT NULL,
  `prod_cst_cofins` varchar(3) DEFAULT NULL,
  `prod_cst_ipi` varchar(3) DEFAULT NULL,
  `prod_aliq_icms` float DEFAULT NULL,
  `prod_aliq_pis` float DEFAULT NULL,
  `prod_aliq_cofins` float DEFAULT NULL,
  `prod_aliq_ipi` float DEFAULT NULL,
  `prod_user_cad` int DEFAULT NULL,
  `prod_user_altera` int DEFAULT NULL,
  `prod_dt_cadastro` date NOT NULL,
  `prod_dt_altera` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `prod_tipo_cad` varchar(2) DEFAULT NULL,
  `prod_kit` int DEFAULT NULL,
  `prod_usa_serial` varchar(2) DEFAULT '-',
  `prod_usa_ean` char(2) NOT NULL DEFAULT 'S',
  `vende_sem_estoque` char(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `produtos_adicionais_food`
--

CREATE TABLE `produtos_adicionais_food` (
  `franquia` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `controle` int NOT NULL,
  `filial_id` int NOT NULL,
  `grupo_id` int NOT NULL,
  `adicional_id` int NOT NULL,
  `adicional_descr` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `adicional_vlr` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `produtos_precos`
--

CREATE TABLE `produtos_precos` (
  `controle` int NOT NULL,
  `franquia` varchar(30) NOT NULL,
  `filial_id` int NOT NULL,
  `prod_id` int NOT NULL,
  `prod_cod_barra` varchar(20) DEFAULT NULL,
  `preco_compras` float DEFAULT '0',
  `preco_c` float DEFAULT '0',
  `preco_vv` float DEFAULT '0',
  `preco_vp` float DEFAULT '0',
  `preco_va` float DEFAULT '0',
  `qtde_atacado` float DEFAULT '0',
  `lucro_margem` float DEFAULT '0',
  `lucro_unit` float DEFAULT '0',
  `alterado_em` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `produtos_sabores_food`
--

CREATE TABLE `produtos_sabores_food` (
  `franquia` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `controle` int NOT NULL,
  `grupo_id` int NOT NULL,
  `sabor_id` int NOT NULL,
  `sabor_descr` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `produtos_seriais`
--

CREATE TABLE `produtos_seriais` (
  `franquia` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `controle` int NOT NULL,
  `filial_id` int NOT NULL,
  `prod_id` int NOT NULL,
  `ean` varchar(15) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '',
  `serial` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `num_nfe_compras` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '0',
  `chave_nfe` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `fornecedor_id` int NOT NULL,
  `dt_nfe_entrada` date DEFAULT NULL,
  `pedido_id` int DEFAULT '0',
  `chave_nfe_sai` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `user_id_entrada` int DEFAULT '0',
  `user_id_saida` int DEFAULT '0',
  `dt_saida` date DEFAULT NULL,
  `tipo_saida` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `status` varchar(15) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'Disponivel',
  `motivo_status` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `obs` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `sangrias`
--

CREATE TABLE `sangrias` (
  `controle` int NOT NULL,
  `franquia` varchar(30) NOT NULL,
  `id_sangria_pdv` int DEFAULT '0',
  `filial_id` int NOT NULL,
  `tipo_sangria` varchar(30) DEFAULT '-',
  `valor` float NOT NULL,
  `dinheiro` float DEFAULT '0',
  `compl_dinheiro` varchar(100) DEFAULT '-',
  `cartao` float DEFAULT '0',
  `compl_cartao` varchar(100) DEFAULT '-',
  `pix` float DEFAULT '0',
  `compl_pix` varchar(100) DEFAULT '-',
  `deposito` float DEFAULT '0',
  `compl_deposito` varchar(100) DEFAULT '-',
  `transferencia` float DEFAULT '0',
  `compl_transferencia` varchar(100) DEFAULT '-',
  `dt_mov` date DEFAULT NULL,
  `horario` time DEFAULT '00:00:00',
  `operador_controle` int NOT NULL,
  `operador_nome` varchar(50) NOT NULL,
  `supervisor_controle` int NOT NULL,
  `supervisor_nome` varchar(50) NOT NULL,
  `vendedor_id` int DEFAULT '0',
  `referente` varchar(400) NOT NULL,
  `hostname` varchar(50) DEFAULT '-'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `site_novidades`
--

CREATE TABLE `site_novidades` (
  `controle` int NOT NULL,
  `site` varchar(30) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Estrutura para tabela `subgrupo_produtos`
--

CREATE TABLE `subgrupo_produtos` (
  `controle` int NOT NULL,
  `franquia` varchar(30) NOT NULL,
  `filial_id` int DEFAULT '0',
  `grupo_id` int DEFAULT NULL,
  `subgrupo_id` int NOT NULL,
  `subgrupo_descr` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `terminal`
--

CREATE TABLE `terminal` (
  `controle` int NOT NULL,
  `franquia` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `filial_id` int NOT NULL,
  `hostname` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `serial` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `so` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `iprede` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `titulo` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `situacao` int NOT NULL,
  `ativo` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `teste`
--

CREATE TABLE `teste` (
  `ctrlentrada` int NOT NULL,
  `controle` int NOT NULL,
  `fornecedor_id` int NOT NULL,
  `fornecedor_razao` varchar(300) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `transferencia_produtos`
--

CREATE TABLE `transferencia_produtos` (
  `franquia` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `controle` int NOT NULL,
  `filial_id` int NOT NULL,
  `num_fat` int NOT NULL,
  `user_id` int NOT NULL,
  `data` date DEFAULT NULL,
  `filial_destino` int DEFAULT '0',
  `recebido_por` int DEFAULT NULL,
  `recebido_em` date DEFAULT NULL,
  `motorista` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `prod_id` int NOT NULL,
  `prod_ean` varchar(15) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '0',
  `prod_descr` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `qtde` float DEFAULT NULL,
  `prod_und` varchar(5) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '-',
  `preco_unit` float DEFAULT NULL,
  `total` float DEFAULT NULL,
  `grupo_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `users`
--

CREATE TABLE `users` (
  `id` int UNSIGNED NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(254) NOT NULL,
  `activation_selector` varchar(255) DEFAULT NULL,
  `activation_code` varchar(255) DEFAULT NULL,
  `forgotten_password_selector` varchar(255) DEFAULT NULL,
  `forgotten_password_code` varchar(255) DEFAULT NULL,
  `forgotten_password_time` int UNSIGNED DEFAULT NULL,
  `remember_selector` varchar(255) DEFAULT NULL,
  `remember_code` varchar(255) DEFAULT NULL,
  `created_on` int UNSIGNED NOT NULL,
  `last_login` int UNSIGNED DEFAULT NULL,
  `active` tinyint UNSIGNED DEFAULT NULL,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `company` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `franquia` varchar(30) NOT NULL,
  `vendedor_id` int DEFAULT NULL,
  `pws` varchar(100) DEFAULT '0',
  `origem_fiscal` varchar(1) NOT NULL DEFAULT 'G',
  `receber_quit` int NOT NULL DEFAULT '1',
  `receber_apaga` int NOT NULL DEFAULT '1',
  `receber_rel` int NOT NULL DEFAULT '1',
  `receber_desliquida` int NOT NULL DEFAULT '1',
  `receber_lancar` int NOT NULL DEFAULT '1',
  `produto_l_preco` int DEFAULT '1',
  `produto_a_preco` int DEFAULT '1',
  `manutencao` int DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Estrutura para tabela `users_groups`
--

CREATE TABLE `users_groups` (
  `id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `group_id` mediumint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Estrutura para tabela `users_permissoes`
--

CREATE TABLE `users_permissoes` (
  `controle` int NOT NULL,
  `franquia` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `filial` int NOT NULL,
  `id` int NOT NULL,
  `produto_est_add` int DEFAULT NULL,
  `produto_est_edit` int DEFAULT NULL,
  `preco_altera` int DEFAULT NULL,
  `acessa_user` int DEFAULT NULL,
  `acessa_filial` int DEFAULT NULL,
  `apaga_venda` int DEFAULT NULL,
  `receber_index` int DEFAULT '0',
  `receber_baixar` int DEFAULT '0',
  `receber_baixar_outradata` int NOT NULL DEFAULT '0',
  `receber_desliq` int DEFAULT '0',
  `receber_apagar` int DEFAULT '0',
  `receber_desc_juros` int DEFAULT '0',
  `receber_disp_juros` int DEFAULT '0',
  `receber_altera` int DEFAULT '0',
  `receber_dashboard` int DEFAULT '1',
  `venda_limpa_tela` int DEFAULT '0',
  `fornecedor_index` int NOT NULL DEFAULT '0',
  `fornecedor_add` int NOT NULL DEFAULT '0',
  `fornecedor_edit` int NOT NULL DEFAULT '0',
  `fornecedor_del` int NOT NULL DEFAULT '0',
  `fornecedor_rel` int NOT NULL DEFAULT '0',
  `clientes_index` int NOT NULL DEFAULT '0',
  `clientes_add` int NOT NULL DEFAULT '0',
  `clientes_edit` int NOT NULL DEFAULT '0',
  `clientes_del` int NOT NULL DEFAULT '0',
  `clientes_rel` int NOT NULL DEFAULT '0',
  `vendedores_index` int NOT NULL DEFAULT '0',
  `vendedores_add` int NOT NULL DEFAULT '0',
  `vendedores_edit` int NOT NULL DEFAULT '0',
  `vendedores_del` int NOT NULL DEFAULT '0',
  `vendedores_rel` int NOT NULL DEFAULT '0',
  `produtos_index` int NOT NULL DEFAULT '0',
  `produtos_add` int NOT NULL DEFAULT '0',
  `produtos_edit` int NOT NULL DEFAULT '0',
  `produtos_del` int NOT NULL DEFAULT '0',
  `produtos_rel` int NOT NULL DEFAULT '0',
  `produtos_alt_estoque` int NOT NULL DEFAULT '0',
  `produtos_alt_preco` int NOT NULL DEFAULT '0',
  `grupos_index` int NOT NULL DEFAULT '0',
  `grupos_add` int NOT NULL DEFAULT '0',
  `grupos_edit` int NOT NULL DEFAULT '0',
  `grupos_del` int NOT NULL DEFAULT '0',
  `grupos_rel` int NOT NULL DEFAULT '0',
  `classe_index` int NOT NULL DEFAULT '0',
  `classe_add` int NOT NULL DEFAULT '0',
  `classe_edit` int NOT NULL DEFAULT '0',
  `classe_del` int NOT NULL DEFAULT '0',
  `classe_rel` int NOT NULL DEFAULT '0',
  `subgrupos_index` int NOT NULL DEFAULT '0',
  `subgrupos_add` int NOT NULL DEFAULT '0',
  `subgrupos_edit` int NOT NULL DEFAULT '0',
  `subgrupos_del` int NOT NULL DEFAULT '0',
  `subgrupos_rel` int NOT NULL DEFAULT '0',
  `marca_index` int NOT NULL DEFAULT '0',
  `marca_add` int NOT NULL DEFAULT '0',
  `marca_edit` int NOT NULL DEFAULT '0',
  `marca_del` int NOT NULL DEFAULT '0',
  `marca_rel` int NOT NULL DEFAULT '0',
  `caixa_index` int DEFAULT '0',
  `venda_pesq` int DEFAULT '0',
  `venda_del` int DEFAULT '0',
  `entrada_index` int NOT NULL DEFAULT '0',
  `fiscal_index` int NOT NULL DEFAULT '0',
  `lidesOperacional` char(1) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `vendas`
--

CREATE TABLE `vendas` (
  `controle` int NOT NULL,
  `franquia` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `filial_id` int NOT NULL,
  `num_fat` int DEFAULT NULL,
  `num_fat_filial` int DEFAULT '0',
  `dt_venda` date DEFAULT NULL,
  `horario` time DEFAULT NULL,
  `cliente_id` int DEFAULT NULL,
  `cliente_cpf_cnpj` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `cliente_nome` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `situacao` int DEFAULT NULL COMMENT '1= Ativo 0= Cancelada',
  `status_ccx` int DEFAULT NULL COMMENT 'aguarda autorização para caixa',
  `operador_digitacao` int DEFAULT NULL,
  `operador_ccx` int DEFAULT '0' COMMENT 'Operador do Caixa',
  `qtde_itens` int DEFAULT NULL,
  `centro_custo` int DEFAULT NULL,
  `num_nfce` int DEFAULT '0',
  `dt_nfce` date DEFAULT NULL,
  `num_nfe` int DEFAULT NULL,
  `dt_nfe` datetime DEFAULT NULL,
  `romaneio` int DEFAULT NULL,
  `dt_romaneio` date DEFAULT NULL,
  `total_prod` float DEFAULT '0',
  `total_adicionais` float DEFAULT '0',
  `total_desconto` float DEFAULT '0',
  `total_frete` float DEFAULT '0',
  `total_pagar` float DEFAULT '0',
  `dinheiro_recebido` float DEFAULT '0',
  `troco` float DEFAULT '0',
  `dinheiro` float DEFAULT '0',
  `compl_dinheiro` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '-',
  `cartao` float DEFAULT '0',
  `cartao_debito` double DEFAULT '0',
  `compl_cartao` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '-',
  `bancario` float DEFAULT NULL,
  `pix` float DEFAULT '0',
  `compl_pix` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '-',
  `deposito` float DEFAULT '0',
  `compl_deposito` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '-',
  `transferencia` float DEFAULT '0',
  `compl_transf` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '-',
  `tipo_bancario` varchar(10) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `vlr_duplicata` float DEFAULT '0',
  `ccusto_duplicata` int DEFAULT '0',
  `plano_duplicata` varchar(15) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `origem_fatura` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '1' COMMENT 'V. Interna / V. Internet / V. Externa',
  `tx_delivery` float DEFAULT '0',
  `tipo_crediario` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `vendedor_id` int DEFAULT NULL COMMENT 'Operador da Origem de Venda, Gera Comissão',
  `motivo_cancela` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `dt_cancela` datetime DEFAULT NULL,
  `operador_cancela` int DEFAULT NULL,
  `obs` varchar(400) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `hostname` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '-',
  `venda_comissionada` varchar(3) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `cliente_fidelidade` char(1) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `cliente_telefone` varchar(15) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `qtde_ICancelados` int DEFAULT NULL,
  `motivoSituacao` varchar(50) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `operadorSituacao` int DEFAULT NULL,
  `hash` varchar(100) COLLATE utf8mb3_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `vendas_canal`
--

CREATE TABLE `vendas_canal` (
  `franquia` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `controle` int NOT NULL,
  `canal_id` int NOT NULL,
  `descr_canal` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `comissao` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `vendas_cartao`
--

CREATE TABLE `vendas_cartao` (
  `franquia` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `filial_id` int NOT NULL,
  `controle` int NOT NULL,
  `num_fat` int NOT NULL,
  `num_fat_filial` int NOT NULL,
  `data` date NOT NULL,
  `vendedor_id` int NOT NULL,
  `cartao_id` int NOT NULL,
  `vlr` float NOT NULL,
  `situacao` int NOT NULL,
  `hostname` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '-'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `vendas_produtos`
--

CREATE TABLE `vendas_produtos` (
  `franquia` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `controle` int NOT NULL,
  `filial_id` int NOT NULL,
  `venda_id` int NOT NULL,
  `num_fat_filial` int DEFAULT '0',
  `dt_venda` date DEFAULT NULL,
  `cliente_id` int DEFAULT '0',
  `vendedor_id` int DEFAULT NULL,
  `prod_id` int NOT NULL,
  `prod_ean` varchar(15) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '0',
  `prod_descr` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `qtde` float DEFAULT NULL,
  `prod_und` varchar(5) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '-',
  `preco_unit` float DEFAULT NULL,
  `desconto` float DEFAULT NULL,
  `total` float DEFAULT NULL,
  `entrega` varchar(25) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `prod_adicional` float DEFAULT NULL,
  `grupo_id` int DEFAULT NULL,
  `dinheiro` float DEFAULT NULL,
  `cartao` float DEFAULT NULL,
  `cartao_debito` float DEFAULT '0',
  `pix` float DEFAULT NULL,
  `bancario` float DEFAULT '0',
  `duplicata` float DEFAULT NULL,
  `hostname` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '-',
  `situacao` int DEFAULT NULL,
  `motivoSituacao` varchar(50) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `operadorSituacao` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `vendedores`
--

CREATE TABLE `vendedores` (
  `controle` int NOT NULL,
  `franquia` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `filial_id` int DEFAULT NULL,
  `id` int DEFAULT NULL,
  `nome` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `pws` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '0',
  `supervisor` char(1) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'N',
  `apaga_item_pdv` char(1) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'N',
  `apaga_pdv` char(1) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'N',
  `acessa_ccx_rel` char(1) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'N',
  `ativo` int DEFAULT '1',
  `venda_desc_varejo` float DEFAULT '0',
  `venda_desc_atacado` float DEFAULT '0',
  `BAIXACTARECEBER` char(1) COLLATE utf8mb3_unicode_ci DEFAULT 'N',
  `ACESSA_CTA_RECEBER` char(1) COLLATE utf8mb3_unicode_ci DEFAULT 'N',
  `altera_fatura` char(1) COLLATE utf8mb3_unicode_ci DEFAULT 'N',
  `envia_notificacao` char(1) COLLATE utf8mb3_unicode_ci DEFAULT 'N'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `xml_recebidos`
--

CREATE TABLE `xml_recebidos` (
  `franquia` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `controle` int NOT NULL,
  `chave` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `emitente` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `dt_emissao` date DEFAULT NULL,
  `situacao` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `dt_recebido` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `user_recebido` int DEFAULT NULL,
  `path` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `caixa`
--
ALTER TABLE `caixa`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `cartao_bandeira`
--
ALTER TABLE `cartao_bandeira`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `carta_correcao_nfe`
--
ALTER TABLE `carta_correcao_nfe`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `centro_custo`
--
ALTER TABLE `centro_custo`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `classes_produtos`
--
ALTER TABLE `classes_produtos`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`controle`),
  ADD UNIQUE KEY `controle` (`controle`);

--
-- Índices de tabela `clientes_enderecos`
--
ALTER TABLE `clientes_enderecos`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `conta_corrente`
--
ALTER TABLE `conta_corrente`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `controle_conta`
--
ALTER TABLE `controle_conta`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `controle_pagar`
--
ALTER TABLE `controle_pagar`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `controle_receber`
--
ALTER TABLE `controle_receber`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `controle_receber_haver`
--
ALTER TABLE `controle_receber_haver`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `convenio`
--
ALTER TABLE `convenio`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `estoque`
--
ALTER TABLE `estoque`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `estoque_entradas`
--
ALTER TABLE `estoque_entradas`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `estoque_ent_itens`
--
ALTER TABLE `estoque_ent_itens`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `estoque_transferencia`
--
ALTER TABLE `estoque_transferencia`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `filial`
--
ALTER TABLE `filial`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `financeira`
--
ALTER TABLE `financeira`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `fonte_pagadora`
--
ALTER TABLE `fonte_pagadora`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `fornecedores`
--
ALTER TABLE `fornecedores`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `groups`
--
ALTER TABLE `groups`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `grupos_produtos`
--
ALTER TABLE `grupos_produtos`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `inutilizacao_nfe`
--
ALTER TABLE `inutilizacao_nfe`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `LidesOperacional`
--
ALTER TABLE `LidesOperacional`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `marca_produtos`
--
ALTER TABLE `marca_produtos`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `meios_pgto`
--
ALTER TABLE `meios_pgto`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `natureza`
--
ALTER TABLE `natureza`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `nfce`
--
ALTER TABLE `nfce`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `nfe_saida`
--
ALTER TABLE `nfe_saida`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `nfe_saida_msg`
--
ALTER TABLE `nfe_saida_msg`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `operador`
--
ALTER TABLE `operador`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `orcamento`
--
ALTER TABLE `orcamento`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `orcamento_produtos`
--
ALTER TABLE `orcamento_produtos`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `origem_vendas`
--
ALTER TABLE `origem_vendas`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `produtos`
--
ALTER TABLE `produtos`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `produtos_adicionais_food`
--
ALTER TABLE `produtos_adicionais_food`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `produtos_precos`
--
ALTER TABLE `produtos_precos`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `produtos_sabores_food`
--
ALTER TABLE `produtos_sabores_food`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `produtos_seriais`
--
ALTER TABLE `produtos_seriais`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `sangrias`
--
ALTER TABLE `sangrias`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `site_novidades`
--
ALTER TABLE `site_novidades`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `subgrupo_produtos`
--
ALTER TABLE `subgrupo_produtos`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `terminal`
--
ALTER TABLE `terminal`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `transferencia_produtos`
--
ALTER TABLE `transferencia_produtos`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uc_email` (`email`),
  ADD UNIQUE KEY `uc_activation_selector` (`activation_selector`),
  ADD UNIQUE KEY `uc_forgotten_password_selector` (`forgotten_password_selector`),
  ADD UNIQUE KEY `uc_remember_selector` (`remember_selector`);

--
-- Índices de tabela `users_groups`
--
ALTER TABLE `users_groups`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uc_users_groups` (`user_id`,`group_id`),
  ADD KEY `fk_users_groups_users1_idx` (`user_id`),
  ADD KEY `fk_users_groups_groups1_idx` (`group_id`);

--
-- Índices de tabela `users_permissoes`
--
ALTER TABLE `users_permissoes`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `vendas`
--
ALTER TABLE `vendas`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `vendas_canal`
--
ALTER TABLE `vendas_canal`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `vendas_cartao`
--
ALTER TABLE `vendas_cartao`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `vendas_produtos`
--
ALTER TABLE `vendas_produtos`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `vendedores`
--
ALTER TABLE `vendedores`
  ADD PRIMARY KEY (`controle`);

--
-- Índices de tabela `xml_recebidos`
--
ALTER TABLE `xml_recebidos`
  ADD PRIMARY KEY (`controle`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `caixa`
--
ALTER TABLE `caixa`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `cartao_bandeira`
--
ALTER TABLE `cartao_bandeira`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `carta_correcao_nfe`
--
ALTER TABLE `carta_correcao_nfe`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `centro_custo`
--
ALTER TABLE `centro_custo`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `classes_produtos`
--
ALTER TABLE `classes_produtos`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `clientes`
--
ALTER TABLE `clientes`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `clientes_enderecos`
--
ALTER TABLE `clientes_enderecos`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `conta_corrente`
--
ALTER TABLE `conta_corrente`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `controle_conta`
--
ALTER TABLE `controle_conta`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `controle_pagar`
--
ALTER TABLE `controle_pagar`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `controle_receber`
--
ALTER TABLE `controle_receber`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `controle_receber_haver`
--
ALTER TABLE `controle_receber_haver`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `convenio`
--
ALTER TABLE `convenio`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `estoque`
--
ALTER TABLE `estoque`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `estoque_entradas`
--
ALTER TABLE `estoque_entradas`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `estoque_ent_itens`
--
ALTER TABLE `estoque_ent_itens`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `estoque_transferencia`
--
ALTER TABLE `estoque_transferencia`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `filial`
--
ALTER TABLE `filial`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `financeira`
--
ALTER TABLE `financeira`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `fonte_pagadora`
--
ALTER TABLE `fonte_pagadora`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `fornecedores`
--
ALTER TABLE `fornecedores`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `groups`
--
ALTER TABLE `groups`
  MODIFY `id` mediumint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `grupos_produtos`
--
ALTER TABLE `grupos_produtos`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `inutilizacao_nfe`
--
ALTER TABLE `inutilizacao_nfe`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `LidesOperacional`
--
ALTER TABLE `LidesOperacional`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `marca_produtos`
--
ALTER TABLE `marca_produtos`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `meios_pgto`
--
ALTER TABLE `meios_pgto`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `natureza`
--
ALTER TABLE `natureza`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `nfce`
--
ALTER TABLE `nfce`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `nfe_saida`
--
ALTER TABLE `nfe_saida`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `nfe_saida_msg`
--
ALTER TABLE `nfe_saida_msg`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `operador`
--
ALTER TABLE `operador`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `orcamento`
--
ALTER TABLE `orcamento`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `orcamento_produtos`
--
ALTER TABLE `orcamento_produtos`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `origem_vendas`
--
ALTER TABLE `origem_vendas`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `produtos`
--
ALTER TABLE `produtos`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `produtos_adicionais_food`
--
ALTER TABLE `produtos_adicionais_food`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `produtos_precos`
--
ALTER TABLE `produtos_precos`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `produtos_sabores_food`
--
ALTER TABLE `produtos_sabores_food`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `produtos_seriais`
--
ALTER TABLE `produtos_seriais`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `sangrias`
--
ALTER TABLE `sangrias`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `site_novidades`
--
ALTER TABLE `site_novidades`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `subgrupo_produtos`
--
ALTER TABLE `subgrupo_produtos`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `terminal`
--
ALTER TABLE `terminal`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `transferencia_produtos`
--
ALTER TABLE `transferencia_produtos`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `users`
--
ALTER TABLE `users`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `users_groups`
--
ALTER TABLE `users_groups`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `users_permissoes`
--
ALTER TABLE `users_permissoes`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `vendas`
--
ALTER TABLE `vendas`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `vendas_canal`
--
ALTER TABLE `vendas_canal`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `vendas_cartao`
--
ALTER TABLE `vendas_cartao`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `vendas_produtos`
--
ALTER TABLE `vendas_produtos`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `vendedores`
--
ALTER TABLE `vendedores`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `xml_recebidos`
--
ALTER TABLE `xml_recebidos`
  MODIFY `controle` int NOT NULL AUTO_INCREMENT;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `users_groups`
--
ALTER TABLE `users_groups`
  ADD CONSTRAINT `fk_users_groups_groups1` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_users_groups_users1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
