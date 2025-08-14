create database loja_tenis;
use loja_tenis;
 
create table cliente (
    id_cliente int auto_increment primary key,
    nome_cliente varchar(100) not null,
    email_cliente varchar(100) not null unique,
    senha_cliente varchar(255) not null,
    telefone_cliente varchar(20),
    endereco_cliente text not null,
    status_cliente varchar(20) not null default 'ativo',
    obs_cliente text
);
 
create table categoria (
    id_categoria int auto_increment primary key,
    nome_categoria varchar(100) not null unique,
    descricao_categoria text,
    status_categoria varchar(20) not null default 'ativo',
    obs_categoria text
);
 
create table produto (
    id_produto int auto_increment primary key,
    nome_produto varchar(100) not null,
    descricao_produto text,
    preco_produto decimal(10,2) not null,
    estoque_produto int not null default 0,
    foto_produto varchar(255),
    id_categoria_produto int not null,
    status_produto varchar(20) not null default 'ativo',
    obs_produto text,
    foreign key (id_categoria_produto) references categoria(id_categoria)
);
 
create table pedido (
    id_pedido int auto_increment primary key,
    id_cliente_pedido int not null,
    id_produto_pedido int not null,
    data_pedido_pedido datetime not null default current_timestamp,
    quantidade_pedido int not null default 1,
    valor_total_pedido decimal(10,2) not null,
    status_pedido varchar(20) not null default 'ativo',
    obs_pedido text,
    foreign key (id_cliente_pedido) references cliente(id_cliente),
    foreign key (id_produto_pedido) references produto(id_produto)
);


select * from cliente
select * from categoria
select * from produto
select * from pedido


ALTER TABLE cliente ADD tipo_cliente VARCHAR(20) NOT NULL DEFAULT 'cliente';

INSERT INTO cliente (
    nome_cliente,
    email_cliente,
    senha_cliente,
    telefone_cliente,
    endereco_cliente,
    tipo_cliente
) VALUES (
    'Kaua Admin',
    'kaua@admin.com',
    '123456',
    '11999999999',
    'Rua dos Administradores, 42',
    'admin'
);

INSERT INTO categoria (nome_categoria) VALUES
('Nike'),
('Adidas'),
('Puma'),
('Reebok'),
('New Balance'),
('Asics'),
('Vans'),
('Converse'),
('Fila'),
('Under Armour');

INSERT INTO categoria (nome_categoria) VALUES
('Infantil');

ALTER TABLE pedido
ADD f]ENUM('debito', 'credito', 'pix') NOT NULL DEFAULT 'pix';

INSERT INTO categoria (nome_categoria) VALUES
('Mizuno');
INSERT INTO categoria (nome_categoria) VALUES
('Skechers');
INSERT INTO categoria (nome_categoria) VALUES
('Mulheres');