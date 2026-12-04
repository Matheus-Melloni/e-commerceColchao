create database colchoes;
use colchoes;


create table endereco (
    codigo int primary key not null auto_increment,
    logradouro varchar(120) not null,
    numero int not null,
    complemento varchar(150),
    bairro varchar(100) not null,
    cidade varchar(100) not null,
    estado varchar(100) not null,
    pais varchar(100) not null,
    cep bigint not null
) engine=innodb;


create table cliente (
    codigo int primary key not null auto_increment,
    nome varchar(150) not null,
    cpf bigint not null,
    telefone varchar(17) not null,
    dtNascimento date not null,
    email varchar(150) not null,
    senha varchar(255) not null,
    tipo varchar(20) not null default 'cliente',
    endereco_codigo int not null
) engine=innodb;


create table categoria (
    codigo int primary key not null auto_increment,
    nome varchar(100) not null,
    imagem varchar(255) not null
) engine=innodb;


create table tamanho (
    codigo int primary key not null auto_increment,
    nome varchar(50) not null
) engine=innodb;


create table produto (
    codigo int primary key not null auto_increment,
    nome varchar(150) not null,
    descricaoCurta varchar(300) not null,
    descricaoCompleta text not null,
    medidas varchar(150) not null,
    materiais varchar(255) not null,
    preco decimal(10,2) not null,
    precoOferta decimal(10,2),
    estoque int not null,
    emOferta boolean not null,
    recomendado boolean not null,
    categoria_codigo int not null,
    tamanho_codigo int
) engine=innodb;


create table produto_imagem (
    codigo int primary key not null auto_increment,
    caminhoImagem varchar(255) not null,
    principal boolean not null,
    produto_codigo int not null
) engine=innodb;


create table banner (
    codigo int primary key not null auto_increment,
    titulo varchar(150) not null,
    caminhoImagem varchar(255) not null,
    ativo boolean not null
) engine=innodb;


create table pedido (
    codigo int primary key not null auto_increment,
    dataPedido datetime not null,
    valorTotal decimal(10,2) not null,
    valorFrete decimal(10,2) not null,
    formaPagamento varchar(50) not null,
    statusPedido varchar(50) not null,
    cliente_codigo int not null,
    endereco_codigo int not null
) engine=innodb;


create table item_pedido (
    codigo int primary key not null auto_increment,
    quantidade int not null,
    precoUnitario decimal(10,2) not null,
    pedido_codigo int not null,
    produto_codigo int not null
) engine=innodb;


create table carrinho (
    codigo int primary key not null auto_increment,
    quantidade int not null,
    dataAdicionado datetime not null,
    cliente_codigo int not null,
    produto_codigo int not null
) engine=innodb;



alter table cliente
add constraint fk_cliente_endereco
foreign key (endereco_codigo)
references endereco(codigo);


alter table produto
add constraint fk_produto_categoria
foreign key (categoria_codigo)
references categoria(codigo);


alter table produto
add constraint fk_produto_tamanho
foreign key (tamanho_codigo)
references tamanho(codigo);


alter table produto_imagem
add constraint fk_imagem_produto
foreign key (produto_codigo)
references produto(codigo);


alter table pedido
add constraint fk_pedido_cliente
foreign key (cliente_codigo)
references cliente(codigo);


alter table pedido
add constraint fk_pedido_endereco
foreign key (endereco_codigo)
references endereco(codigo);


alter table item_pedido
add constraint fk_item_pedido
foreign key (pedido_codigo)
references pedido(codigo);


alter table item_pedido
add constraint fk_item_produto
foreign key (produto_codigo)
references produto(codigo);


alter table carrinho
add constraint fk_carrinho_cliente
foreign key (cliente_codigo)
references cliente(codigo);


alter table carrinho
add constraint fk_carrinho_produto
foreign key (produto_codigo)
references produto(codigo);