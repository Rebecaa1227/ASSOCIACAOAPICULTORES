# Associação de Apicultores — Projeto de Demonstração

Este repositório contém uma aplicação Laravel demonstrativa com CRUDs para Apicultores, Colmeias e Produtos.

Principais recursos implementados:
- Layout base em `resources/views/layouts/app.blade.php` (Bootstrap 5)
- CRUDs: Apicultores, Colmeias, Produtos (listagem, busca, criação, edição, exclusão)
- Uploads: foto do Apicultor e imagem do Produto (salvos em `storage/app/public`)
- Relacionamentos: Apicultor 1:1 Endereço, Apicultor 1:N Colmeias
- Relatório em PDF (usando `barryvdh/laravel-dompdf` quando instalado)
- Factories e Seeders para popular dados de demonstração
- Testes Feature básicos para Apicultor

## Instalação (Windows / PowerShell)

1. Instale dependências (na raiz do projeto):

```powershell
composer install
```

2. Configure o `.env` (DB, APP_URL, etc.) e gere a chave:

```powershell
copy .env.example .env
php artisan key:generate
```

3. Crie o link de storage para arquivos públicos:

```powershell
php artisan storage:link
```

4. Rode migrations e seeders:

```powershell
php artisan migrate --seed
```

5. (Opcional) Para gerar o PDF exportável, instale o pacote:

```powershell
composer require barryvdh/laravel-dompdf
```

Após instalar, você pode acessar: `/apicultores/relatorio/pdf` para baixar o PDF.

## Rodando os testes

```powershell
php artisan test
```

ou com phpunit diretamente:

```powershell
vendor\bin\phpunit --testsuite=Feature
```

## Apresentação (5-10 minutos)

Roteiro sugerido:
1. Apresentação dos alunos (30s)
2. Mostrar a interface: navegação, lista de Apicultores, Produtos e Colmeias (1:30)
3. Demonstrar criação de um Apicultor com foto e endereço (1:00)
4. Demonstrar criação de Produto e upload de imagem (1:00)
5. Mostrar relacionamentos funcionando (ex.: ver colmeias de um apicultor) (1:00)
6. Gerar relatório em PDF e baixar (1:00)
7. Explicar rapidamente a organização do código (models, controllers, requests, views) e como rodar (1:30)

## Observações e próximas melhorias
- Melhorar autenticação/autorizações (middleware `auth`)
- Adicionar tratamento de erros mais detalhado e logs
- Implementar uploads assíncronos e redimensionamento de imagens
<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
