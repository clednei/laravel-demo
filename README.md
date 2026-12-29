# Laravel Demo — API de tarefas

[![Testes](https://github.com/clednei/laravel-demo/actions/workflows/tests.yml/badge.svg?branch=main)](https://github.com/clednei/laravel-demo/actions/workflows/tests.yml)

Projeto independente de estudo, desenvolvido com apoio de IA. Demonstra CRUD, autenticação por token (Laravel Sanctum), validação de entrada, persistência relacional e isolamento de dados por usuário. Não utiliza dados nem código dos sistemas privados.

## Executar localmente

Este repositório contém os arquivos específicos da demonstração, para serem aplicados a uma instalação nova do Laravel 12 (PHP 8.2+, Composer e SQLite). Não copie sobre aplicações existentes.

```bash
composer create-project laravel/laravel tarefas "^12.0"
cd tarefas
php artisan install:api --no-interaction
# Na pasta tarefas, copie os diretórios app, routes, database e tests
# do repositório laravel-demo, preservando a estrutura.
php artisan migrate
php artisan test --filter=TaskApiTest
php artisan serve
```

O arquivo .env da instalação deve usar SQLite, com uma chave de aplicação gerada pelo instalador. Não versione o .env nem o banco.

## Endpoints

| Método | Caminho | Função |
| --- | --- | --- |
| POST | /api/register | Criar conta e token |
| POST | /api/login | Autenticar |
| GET | /api/tasks | Listar tarefas do usuário |
| POST | /api/tasks | Criar tarefa |
| GET | /api/tasks/{id} | Consultar tarefa |
| PATCH | /api/tasks/{id} | Atualizar tarefa |
| DELETE | /api/tasks/{id} | Excluir tarefa |
| POST | /api/logout | Revogar token atual |

Exemplo (dados fictícios; em ambiente local apenas):

```bash
curl -X POST http://localhost:8000/api/register -H 'Accept: application/json' -H 'Content-Type: application/json' -d '{"name":"Pessoa Demo","email":"demo@example.test","password":"senha-demo-123"}'
# Substitua TOKEN pelo token retornado:
curl -X POST http://localhost:8000/api/tasks -H 'Accept: application/json' -H 'Content-Type: application/json' -H 'Authorization: Bearer TOKEN' -d '{"title":"Estudar Laravel"}'
```

## Validação

Os testes de integração cobrem autenticação, validação, CRUD e isolamento entre usuários. A execução depende de PHP, Composer e das dependências do Laravel; valide localmente antes de usar como demonstração funcional. Projeto educacional, não destinado a produção.
