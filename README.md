# Lab 00 — Servidor local com Docker: PHP + MySQL

Infraestrutura local para estudar DevOps: um container PHP/Apache e um
container MySQL, orquestrados pelo Docker Compose, iniciados pelo terminal Linux.

## Arquitetura

```
Navegador/curl ── http://localhost:8080 ──> [app: PHP 8.4 + Apache]
                                                  │ PDO (rede interna do Compose)
                                                  ▼
                                            [db: MySQL 8.4] ── volume db_data
Sua máquina ── 127.0.0.1:3307 ─────────────> [db] (para cliente SQL, opcional)
```

Pontos de aprendizado:
- O PHP acessa o banco pelo nome do serviço `db`, não por `localhost`.
  Dentro do container, `localhost` é o próprio container.
- `depends_on` com `condition: service_healthy`: a app só sobe quando o
  MySQL responde ao healthcheck, não apenas quando o container existe.
  O healthcheck usa `-h 127.0.0.1` (TCP), não `localhost` (socket Unix):
  pelo socket, o ping responde até no servidor temporário que roda o
  `init.sql`, e a app subiria antes do banco real aceitar conexão.
- Os dados vivem no volume `db_data`: `docker compose down` para tudo sem
  apagar o banco; `docker compose down -v` apaga os dados também.
- `./src` é montado no container para editar PHP sem rebuild (desenvolvimento).
  A imagem também copia `src/` no build, como seria em produção.
- `db/init.sql` roda só na primeira criação do volume.

## Passo 0 — conferir se o Docker já está instalado

```bash
docker --version
docker compose version
docker ps
```

Se `docker ps` der erro de permissão, seu usuário ainda não está no grupo
`docker` (ou o serviço não está rodando). Me cole a saída exata que eu te
passo o ajuste certo para a sua distribuição — não saia colando comando de
instalação de site aleatório.

## Subir o ambiente

```bash
cd ~/Documentos/lab-00-infra-local-php-mysql   # ajuste para onde você extraiu
cp .env.example .env                            # senhas só de laboratório local
docker compose up --build
```

Deixe esse terminal aberto na primeira vez para ver os logs. Em outro terminal:

```bash
curl http://localhost:8080
docker compose ps
docker compose logs -f app
```

Ou abra http://localhost:8080 no navegador. Deve aparecer PHP conectado
ao MySQL e a tabela de clientes com 2 registros.

## Comandos do dia a dia

```bash
docker compose up -d        # sobe em segundo plano
docker compose ps           # estado e healthcheck dos containers
docker compose logs -f      # logs dos dois serviços
docker compose exec app bash
docker compose exec db sh -c 'mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"'
docker compose down         # para e remove containers, mantém os dados
docker compose down -v      # para e APAGA os dados do banco local
```

Com `make` instalado, os atalhos são `make start`, `make ps`, `make logs`,
`make stop` e `make db-shell`.

## Testes para fazer e me mostrar

1. `docker compose ps` com os dois serviços `healthy`/`running`.
2. `curl http://localhost:8080` ou print da página no navegador.
3. Dentro do MySQL: `SELECT * FROM clientes;`
4. Pare com `docker compose down`, suba de novo e confirme que os dados
   continuam lá (é o volume trabalhando).

## Segurança

As senhas deste lab são de laboratório local e o MySQL só escuta em
`127.0.0.1`. Nunca reutilize essas senhas, nunca exponha a porta do banco
para a internet e nunca commite o arquivo `.env`.

## Problemas comuns

### `permission denied` no socket do Docker em um terminal novo
O grupo `docker` só vale para sessões abertas depois da alteração. Rode
`newgrp docker` nesse terminal ou faça logout/login para valer em tudo.
Confira com `id` (o grupo `docker` precisa aparecer) e
`getent group docker` (seu usuário precisa estar listado).

### PHP: `Failed opening required '/var/www/html/index.php' (Permission denied)`
A pasta `src/` é montada do host no container, e o Apache roda como
`www-data`. Se os arquivos estiverem sem leitura para "outros" (ex.: 660),
o PHP não consegue abrir. Corrija no host, sem rebuild:

```bash
chmod -R a+rX src db
curl http://localhost:8080
```

### Acentos quebrados (Pão virando PÃ£o)
É desencontro de charset na cadeia arquivo → MySQL → PHP → navegador.
O `init.sql` declara `SET NAMES utf8mb4;` e o PHP envia
`Content-Type: text/html; charset=UTF-8`. Se os dados já foram gravados
quebrados, corrigir o arquivo não conserta o volume existente: recrie o
volume do lab (`docker compose down -v && docker compose up --build`)
ou atualize os registros manualmente.


## Segredos e publicação (v5 — pronto para GitHub)

Nenhuma senha tem valor padrão no código. Antes de subir, crie o `.env` local
(que fica fora do Git):

```bash
cp .env.example .env
# edite o .env e troque as senhas de exemplo
docker compose up -d --build
```

Sem `DB_PASSWORD`/`DB_ROOT_PASSWORD` no `.env`, o Compose para com erro
claro em vez de subir com senha conhecida.

> **Atenção ao volume já criado:** o MySQL só lê `MYSQL_PASSWORD` na primeira
> inicialização do volume. Se o seu volume atual foi criado com a senha de
> laboratório anterior, mantenha essa mesma senha no seu `.env` local
> (sem commitar) para não quebrar a conexão — ou faça o teste de
> persistência primeiro e só depois recrie o volume (`docker compose down -v`)
> já com senhas novas.
