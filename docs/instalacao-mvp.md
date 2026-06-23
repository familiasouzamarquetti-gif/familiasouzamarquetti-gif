# Instalacao do MVP

Este MVP foi criado em PHP sem dependencias externas para facilitar a execucao em servidor municipal Apache/PHP.

## Requisitos

- Apache com PHP 7.4 ou superior. Recomenda-se PHP 8.1+ quando possivel.
- Extensao `pdo_mysql` habilitada.
- MySQL 5.7+/8 ou MariaDB 10.3+.
- Permissao de escrita para sessoes PHP e, futuramente, para anexos protegidos.

## Passos

1. Criar banco MySQL/MariaDB:

```sql
create database regulacao;
```

2. Executar o schema:

```bash
mysql -u usuario -p regulacao < database/schema.sql
```

3. Copiar o arquivo de ambiente:

```bash
cp .env.example .env
```

4. Ajustar as credenciais do MySQL em `.env`.

5. Apontar o Apache para a pasta `public` ou acessar:

```text
http://servidor/regulacao/public/index.php
```

6. Criar o primeiro administrador:

```text
http://servidor/regulacao/public/index.php/setup
```

7. Entrar no sistema:

```text
http://servidor/regulacao/public/index.php/login
```

## Diagnostico comum

Se a tela mostrar:

```text
could not find driver
```

O PHP do Apache esta sem o driver MySQL. Em servidores Ubuntu/Debian, a correcao normalmente e instalar/habilitar o pacote equivalente a `php-mysql` e reiniciar o Apache. A versao exata do pacote deve acompanhar a versao do PHP instalada no servidor.

## Primeiro fluxo para teste

1. Cadastrar um paciente.
2. Abrir uma solicitacao para consulta/exame.
3. Conferir a solicitacao na lista.
4. Conferir a posicao inicial em `Fila unica`.

## Proximas implementacoes

- CRUD da rede municipal: unidades, prestadores, profissionais, especialidades e procedimentos.
- Painel do regulador com acoes de autorizar, devolver, negar, reclassificar e agendar.
- Upload protegido de anexos.
- Agenda de vagas.
- Relatorios exportaveis.
- Logs de auditoria por evento.
