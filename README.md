# TaskManagement

Sistema de gerenciamento de tarefas

## Instalação

### 1. Clonar o repositório

``` bash
git clone https://github.com/KaikeRenan/TaskManagement.git
```

Acesse a pasta do projeto:

``` bash
cd TaskManagement
```

### 2. Configurar as variáveis de ambiente

Copie o arquivo `.env.example` para `.env`.

**Linux:**

``` bash
cp .env.example .env
```

**Windows PowerShell:**

``` powershell
Copy-Item .env.example .env
```

As principais configurações do banco de dados são:

``` env
DB_CONNECTION=pgsql
DB_HOST=postgres
DB_PORT=5432
DB_DATABASE=taskmanagement
DB_USERNAME=taskmanagement
DB_PASSWORD=secret
```

O endereço **postgres** corresponde ao nome do serviço definido no Docker
Compose. Não altere para **localhost** na configuração utilizada pelo
Laravel dentro do container.

### 3. Construir e iniciar os containers

``` bash
docker compose up -d --build
```

Esse comando constrói a imagem da aplicação e inicia os serviços.

### 4. Instalar as dependências

``` bash
docker compose exec app composer install
```

### 5. Gerar a chave da aplicação

``` bash
docker compose exec app php artisan key:generate
```

### 6. Executar as migrations

``` bash
docker compose exec app php artisan migrate
```

### 7. Acessar a aplicação

Após concluir a instalação, acesse:

http://localhost:8000

## Docker

O ambiente utiliza três serviços principais:

| Serviço  | Descrição                     | Porta          |
| -------- | ----------------------------- | -------------- |
| app      | Aplicação Laravel com PHP-FPM | 9000 (interna) |
| nginx    | Servidor web                  | 8000           |
| postgres | Banco de dados PostgreSQL     | 5432           |

### Iniciar os containers

``` bash
docker compose up -d
```

### Parar os containers

``` bash
docker compose stop
```

### Reiniciar os containers

``` bash
docker compose restart
```

### Encerrar os containers

``` bash
docker compose down
```

Esse comando não remove o volume persistente do PostgreSQL.

**Atenção:** evite utilizar `docker compose down -v`, pois esse comando
remove os volumes e pode apagar os dados do banco.

### Verificar o status dos containers

``` bash
docker compose ps
```

### Visualizar os logs

Todos os serviços:

``` bash
docker compose logs -f
```

Somente a aplicação:

``` bash
docker compose logs -f app
```

Somente o Nginx:

``` bash
docker compose logs -f nginx
```

Somente o PostgreSQL:

``` bash
docker compose logs -f postgres
```

## Comandos Laravel

Os comandos Artisan devem ser executados dentro do container **app**.

### Executar migrations

``` bash
docker compose exec app php artisan migrate
```

### Consultar o status das migrations

``` bash
docker compose exec app php artisan migrate:status
```

### Reverter a última migration

``` bash
docker compose exec app php artisan migrate:rollback
```

### Limpar os caches

``` bash
docker compose exec app php artisan optimize:clear
```

### Criar um controller

``` bash
docker compose exec app php artisan make:controller NomeController
```

### Criar um model

``` bash
docker compose exec app php artisan make:model NomeModel
```

### Criar uma migration

``` bash
docker compose exec app php artisan make:migration nome_da_migration
```

## Composer

Para executar comandos do Composer, utilize o container **app**.

### Instalar dependências

``` bash
docker compose exec app composer install
```

### Atualizar dependências

``` bash
docker compose exec app composer update
```

### Validar o composer.json

``` bash
docker compose exec app composer validate
```

### Verificar vulnerabilidades

``` bash
docker compose exec app composer audit
```
