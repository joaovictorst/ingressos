# Ingressos

Plataforma de venda de ingressos para eventos, construída do zero como projeto de estudo
na trilha do Comitê de Arquitetura da Ipe Web.

O objetivo é entender cada camada de um sistema web, da requisição HTTP ao deploy,
sem framework na primeira fase e sem ajuda de inteligência artificial.

## Requisitos

- Git
- Docker com Docker Compose

O PHP, o Composer e o PHPUnit rodam dentro do container. Não é preciso instalar nada disso na máquina.

## Como subir

```bash
docker compose up -d --build
```

Acesse em http://localhost:8080.

## Como testar

Com os containers em execução:

```bash
docker compose exec app vendor/bin/phpunit
```

ou

```bash
composer test
```
para teste rápido

## Como usar PHPStan

```bash
composer stan
```

## Como conferir

```bash
curl -i localhost:8080/saude
```

Resposta esperada:

```json
{"status":"ok","message":"dev"}
```

Qualquer rota desconhecida retorna 404:

```json
{"error":"Not found"}
```

## Rotas

- `GET /` — página inicial
- `GET /saude` — status e versão da aplicação
- Qualquer outra rota retorna 404

## Pastas

- `docs/` — ADRs e diários de aprendizado
- `nginx/` — configuração do nginx
- `public/` — front controller (`index.php`)
- `src/` — lógica da aplicação
- `tests/` — testes com PHPUnit
