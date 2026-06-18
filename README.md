# Projeto Simples Symfony

Aplicação desenvolvida utilizando PHP, Symfony e Doctrine ORM para cadastro e consulta de cidadãos brasileiros.

## Tecnologias Utilizadas

* PHP 8.2
* Symfony 7
* Doctrine ORM
* SQLite
* Twig
* Bootstrap 5
* PHPUnit

## Funcionalidades

* Cadastro de cidadãos
* Validação automática de CPF
* Pesquisa por nome
* Pesquisa por CPF
* Bloqueio de CPF inválido
* Bloqueio de CPF duplicado
* Testes automatizados

## Arquitetura

O projeto foi organizado seguindo separação de responsabilidades:

### Controllers

Responsáveis por receber as requisições HTTP e coordenar o fluxo da aplicação.

* CitizenController

### Services

Responsáveis pelas regras de negócio.

* CitizenService
* CpfValidatorService

### Repository

Responsável pelo acesso aos dados.

* CitizenRepository

### Entity

Representação dos dados persistidos.

* Citizen

### Form

Responsável pela definição do formulário.

* CitizenType

### Tests

Testes automatizados utilizando PHPUnit.

* CpfValidatorServiceTest
* CitizenControllerTest

## Decisões Técnicas

### Symfony

Foi escolhido por ser uma das tecnologias citadas nos diferenciais da vaga e por oferecer uma estrutura robusta para aplicações web.

### SQLite

Foi utilizado SQLite para simplificar a execução e avaliação do projeto, eliminando a necessidade de configuração de um servidor de banco de dados externo.

### Camada de Serviço

As regras de negócio foram concentradas na camada Service para manter os Controllers enxutos e facilitar manutenção e testes.

### Validação de CPF

A validação do CPF foi isolada em um serviço específico para permitir reutilização e testes unitários independentes.

## Como Executar o Projeto

### 1. Clonar o repositório

```bash
git clone https://github.com/IsaacEickstaedt/desafio-gesuas.git
cd desafio-gesuas
```

### 2. Instalar as dependências

```bash
composer install
```

### 3. Executar as migrations

Crie a estrutura do banco de dados:

```bash
php bin/console doctrine:migrations:migrate
```

Quando solicitado, responda:

```text
yes
```

### 4. Iniciar a aplicação

Utilizando Symfony CLI:

```bash
symfony server:start
```

ou utilizando o servidor embutido do PHP:

```bash
php -S localhost:8000 -t public
```

### 5. Acessar a aplicação

Abra o navegador:

```text
http://localhost:8000
```

## Executando os Testes

```bash
php bin/phpunit
```

Resultado esperado:

```text
OK (...)
```

## Melhorias Futuras

* Busca assíncrona (AJAX)
* API REST
* Dockerização da aplicação
* Ampliação da cobertura de testes
* Paginação dos resultados

## Autor

Isaac Eickstaedt
