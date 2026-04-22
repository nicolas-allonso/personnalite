DROP DATABASE IF EXISTS personnalite;

CREATE DATABASE personnalite;

USE personnalite;

CREATE TABLE usuarios (
	id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(500) NOT NULL,
    birthday DATE NOT NULL,
    data_criacao TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    permissao ENUM('usuario', 'admin') DEFAULT 'usuario'
);

CREATE TABLE projeto (
	id_projeto INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    descricao VARCHAR(500),
    data_criacao TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(100) NOT NULL,
    id_usuario INT,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
);

CREATE TABLE posts (
	id_post INT AUTO_INCREMENT PRIMARY KEY,
    conteudo VARCHAR(500) NOT NULL,
    data_post TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    likes INT NOT NULL DEFAULT 0,
    reposts INT NOT NULL DEFAULT 0,
    id_usuario INT,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
);

CREATE TABLE produto (
	id_produto INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL UNIQUE,
    preco DECIMAL(10,2) NOT NULL,
    estoque INT NOT NULL,
    descricao VARCHAR(500)
);

CREATE TABLE carrinho (
	id_carrinho INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT UNIQUE,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
);

CREATE TABLE carrinho_item (
	id_item INT AUTO_INCREMENT PRIMARY KEY,
	id_carrinho INT,
	id_produto INT,
	qtd INT NOT NULL,
	valor_unitario DECIMAL(10,2),
	FOREIGN KEY (id_carrinho) REFERENCES carrinho(id_carrinho) ON DELETE CASCADE,
	FOREIGN KEY (id_produto) REFERENCES produto(id_produto) ON DELETE CASCADE
);

CREATE TABLE pedido (
    id_pedido INT AUTO_INCREMENT PRIMARY KEY,
    data_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10,2),
    status ENUM('pendente','pago','cancelado','concluido') DEFAULT 'pendente',
    id_usuario INT,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
);

CREATE TABLE pedido_item (
    id_item_pedido INT AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT,
    id_produto INT,
    qtd INT NOT NULL,
    valor_unitario DECIMAL(10,2),
    FOREIGN KEY (id_pedido) REFERENCES pedido(id_pedido) ON DELETE CASCADE,
    FOREIGN KEY (id_produto) REFERENCES produto(id_produto) ON DELETE CASCADE
);

CREATE TABLE pagamento (
	id_pagamento INT AUTO_INCREMENT PRIMARY KEY,
    preco_total DECIMAL(10,2) NOT NULL,
    forma VARCHAR(50) NOT NULL,
    status ENUM('pendente','aprovado','recusado') DEFAULT 'pendente',
    id_pedido INT,
    FOREIGN KEY (id_pedido) REFERENCES pedido(id_pedido) ON DELETE CASCADE
);

CREATE TABLE carteira (
	id_carteira INT AUTO_INCREMENT PRIMARY KEY,
    dinheiro DECIMAL(10, 2) NOT NULL DEFAULT 0,
    id_usuario INT UNIQUE,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
);

INSERT INTO usuarios (id_usuario, username, email, password, birthday, data_criacao, permissao) VALUES
(10, 'Renato123', 'renato333@gmail.com', '$2y$10$ym6y9IOzyfsEchRm.VFbwuhmpxQ.gTYtYjkT.9xlDVE8Ny.AW644y', '2000-05-08', '2025-11-09 18:01:38', 'admin'),
(11, 'Gabriel123', 'gabriel123@gmail.com', '$2y$10$RwlV6TOGUTt9QfnvUpSRV.qK58Be9tXZTBL6ZbxrL5rRmBYs.Vcdq', '1995-04-27', '2025-11-09 18:02:19', 'usuario'),
(12, 'mariana', 'mariana@gmail.com', '$2y$10$aoB./2kRYloM2cybtVf7guGXNPy8B8x5XOtMcQFdyzptWDOPENtea', '1995-09-24', '2025-11-09 18:03:07', 'usuario'),
(13, 'Arnaldo_Silva', 'arnaldo_silva@gmail.com', '$2y$10$YkVarPAZ.fc9AGYM0YA16Ou37ZqfrMjy7OHMRVder6/5OSsUq7Okm', '2009-09-30', '2025-11-09 18:03:29', 'admin'),
(14, 'Pedrinho123', 'pedrinho123@gmail.com', '$2y$10$Yqe2urDQnbUMJR.aVGF2HOS6Zoic4GMWTWq76WZdHUR/OonPyT.hG', '2025-11-04', '2025-11-09 18:03:50', 'usuario');

INSERT INTO carteira (id_carteira, dinheiro, id_usuario) VALUES 
(1, '0', 10),
(2, '150.32', 11),
(3, '12', 12),
(4, '0', 13),
(5, '35', 14);

INSERT INTO posts (id_post, conteudo, data_post, likes, reposts, id_usuario) VALUES
(33, 'Estou pensando em uma coisa...', '2025-11-09 18:10:47', 0, 0, 11),
(34, 'Que dia mais lindo!', '2025-11-09 18:12:00', 0, 0, 14),
(35, 'Amo pensar...', '2025-11-09 18:12:06', 0, 0, 14),
(36, 'Sou administrador!', '2025-11-09 18:13:16', 0, 0, 10);

INSERT INTO projeto (id_projeto, titulo, descricao, data_criacao, status, id_usuario) VALUES
(10, 'Projeto Renato123', 'Projeto do Renato123', '2025-11-09 18:13:39', 'Privado', 10),
(11, 'Projeto Pedrinho123', 'Pedrinho123 projetinho.', '2025-11-09 18:14:04', 'Completo', 14);

INSERT INTO pedido (id_pedido, data_pedido, total, status, id_usuario) VALUES
(12, '2025-11-09 18:10:20', 130.00, 'pago', 11);

INSERT INTO pagamento (id_pagamento, preco_total, forma, status, id_pedido) VALUES
(12, 130.00, 'Pix', 'aprovado', 12);
