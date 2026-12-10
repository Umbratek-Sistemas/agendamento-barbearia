# Sistema de Agendamento para Barbearia

Sistema web completo para barbearias: os clientes escolhem o serviço, veem os horários disponíveis, agendam online e recebem confirmação automática. O dono gerencia tudo por um painel administrativo (backoffice).

**Stack:** PHP 8.1+ · CodeIgniter 4.7.4 · MySQL/MariaDB · Bootstrap 5 · JavaScript puro (sem frameworks JS)

---

## Sumário

1. [Funcionalidades](#funcionalidades)
2. [Requisitos](#requisitos)
3. [Instalação local](#instalação-local)
4. [Dados de exemplo](#dados-de-exemplo)
5. [Acesso ao painel](#acesso-ao-painel)
6. [Configuração (.env)](#configuração-env)
7. [Publicação na Hostinger](#publicação-na-hostinger)
8. [Como funciona o agendamento](#como-funciona-o-agendamento)
9. [Rotas](#rotas)
10. [Banco de dados](#banco-de-dados)
11. [Estrutura de pastas](#estrutura-de-pastas)
12. [Problemas comuns](#problemas-comuns)
13. [Limitações e próximos passos](#limitações-e-próximos-passos)

---

## Funcionalidades

### Área pública (`/`)
- Escolha do serviço, com preço e duração.
- Escolha da data e dos **horários realmente livres**, calculados em tempo real.
- Formulário com nome, WhatsApp, e-mail (opcional) e observações.
- Página de sucesso com código do agendamento e botão **Confirmar via WhatsApp**.
- **E-mail automático** de confirmação (se o cliente informar e-mail).
- Proteção contra duplo agendamento: o horário é revalidado no momento da confirmação.

### Painel administrativo (`/admin`)
- **Dashboard:** agendamentos do dia, pendentes, faturamento do mês (concluídos) e serviços ativos.
- **Serviços:** cadastrar, editar, ativar/desativar, excluir; definir preço, duração e ordem de exibição.
- **Horários:** abrir/fechar cada dia da semana, definir expediente e intervalo de almoço; bloquear datas inteiras (feriados) ou faixas de horário.
- **Agendamentos:** lista com filtro por data e status; detalhes do cliente; ações de **confirmar**, **cancelar** e **concluir**; atalho para conversar com o cliente no WhatsApp.

### Serviços de exemplo (já cadastrados)

| Serviço | Preço | Duração |
|---|---|---|
| Corte de Cabelo | R$ 35,00 | 40 min |
| Barba | R$ 15,00 | 20 min |
| Sobrancelha | R$ 5,00 | 10 min |
| Pezinho | R$ 10,00 | 15 min |
| Pigmentação | R$ 15,00 | 20 min |
| Alisamento | R$ 35,00 | 45 min |
| Luzes com Corte | R$ 100,00 | 90 min |
| Platinado com Corte | R$ 130,00 | 120 min |

Tudo pode ser alterado depois em **Admin → Serviços**. As durações são sugestões iniciais.

### Horário de funcionamento padrão
Terça a sexta, 09h–19h, com almoço 12h–13h. Sábado, 09h–17h. Domingo e segunda fechados. Editável em **Admin → Horários**.

---

## Requisitos

- PHP **8.1 ou superior** com as extensões `intl`, `mbstring`, `mysqli` e `json`
- MySQL 5.7+ ou MariaDB 10.4+
- Apache com `mod_rewrite` (hospedagens compartilhadas como a Hostinger já têm)
- **Composer não é necessário**: o CodeIgniter (`system/`) e as duas dependências do núcleo (`laminas-escaper` e `psr/log`) já estão incluídos no projeto.

---

## Instalação local

```bash
# 1. Entre na pasta do projeto
cd barbearia

# 2. Crie o arquivo de ambiente
cp env .env
# edite o .env: app.baseURL e os dados do banco (veja a seção "Configuração")

# 3. Crie o banco (exemplo)
mysql -u root -p -e "CREATE DATABASE barbearia_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"

# 4. Crie as tabelas e os dados iniciais (serviços, horários e usuário admin)
php spark migrate --all
php spark db:seed DadosIniciaisSeeder

# 5. Suba o servidor de desenvolvimento
php spark serve
```

Acesse `http://localhost:8080/` (agendamento) e `http://localhost:8080/admin/login` (painel).

> **Sem terminal?** Importe o arquivo `sql/instalacao.sql` pelo phpMyAdmin. Ele cria as tabelas e insere os dados iniciais, equivalente aos passos 4 acima.

---

## Dados de exemplo

Para demonstrar o sistema com movimento, rode:

```bash
php spark db:seed DadosExemploSeeder
```

- Cria ~80 agendamentos fictícios entre 14 dias atrás e 10 dias à frente (sempre relativos a **hoje**), em vários status, e 2 bloqueios de horário.
- Respeita expediente, almoço e dias fechados, sem sobreposição.
- Pode ser rodado várias vezes: apaga os exemplos anteriores antes de recriar.
- Os exemplos são identificáveis: agendamentos com código `EX0001…` e bloqueios com motivo `[Exemplo] …`.

Para remover **somente** os exemplos (serviços, horários e admin são preservados):

```bash
php spark db:seed LimparExemplosSeeder
```

> Não deixe os dados de exemplo em um site com clientes reais.

---

## Acesso ao painel

| | |
|---|---|
| URL | `/admin/login` |
| E-mail | `admin@barbearia.com` |
| Senha | `admin123` |

**Troque a senha antes de publicar.** Gere o hash e atualize no banco:

```php
<?php echo password_hash('sua_nova_senha', PASSWORD_DEFAULT);
```

```sql
UPDATE usuarios SET senha = 'COLE_O_HASH_AQUI' WHERE email = 'admin@barbearia.com';
```

Para criar outro usuário, insira uma linha na tabela `usuarios` com a senha já em hash.

---

## Configuração (.env)

O arquivo `env` (sem ponto) é o modelo. Copie para `.env` e ajuste:

| Chave | Descrição |
|---|---|
| `CI_ENVIRONMENT` | `production` no site publicado. Use `development` localmente para ver erros detalhados. |
| `app.baseURL` | URL completa do site, **terminando com `/`** (ex: `https://seudominio.com.br/`). |
| `database.default.*` | Host, nome do banco, usuário e senha do MySQL. |
| `barbearia.nome` | Nome exibido no topo da página e nos e-mails. |
| `barbearia.whatsapp` | WhatsApp da barbearia, só números, com DDI e DDD (ex: `5513999999999`). |

### E-mail
Por padrão é usada a função `mail()` do PHP. Se os e-mails não chegarem ou caírem em spam, configure SMTP no `.env` (modelo comentado no arquivo `env`), por exemplo com uma conta de e-mail do seu domínio na Hostinger:

```
email.protocol   = 'smtp'
email.SMTPHost   = 'smtp.hostinger.com'
email.SMTPUser   = 'contato@seudominio.com.br'
email.SMTPPass   = 'sua_senha_de_email'
email.SMTPPort   = 465
email.SMTPCrypto = 'ssl'
```

### WhatsApp
Não usa a API oficial (paga e com aprovação). São usados links `wa.me`, que abrem a conversa com a mensagem pronta: o cliente confirma pela página de sucesso, e você fala com o cliente pela tela de detalhes do agendamento.

### Fuso horário
Configurado como `America/Sao_Paulo` em `app/Config/App.php` (`$appTimezone`). Altere se a barbearia estiver em outro fuso.

---

## Publicação na Hostinger

1. **Banco:** no hPanel, em *Bancos de dados MySQL*, crie banco e usuário e anote os dados.
2. **Arquivos:** envie todo o projeto pelo Gerenciador de Arquivos ou FTP.
3. **Document root:** aponte o domínio para a pasta **`public/`** do projeto (*Domínios → Gerenciar → Alterar Document Root*). Assim `app/`, `system/` e `.env` ficam fora do acesso público.
   - Se não for possível alterar o document root, coloque o conteúdo de `public/` em `public_html/` e o restante do projeto numa pasta acima dela, ajustando o caminho no `public/index.php` (`Paths.php`) conforme a documentação do CodeIgniter.
4. **`.env`:** renomeie `env` para `.env` e preencha `baseURL`, banco, nome e WhatsApp.
5. **Tabelas:** importe `sql/instalacao.sql` no phpMyAdmin (ou rode os comandos `spark` se tiver SSH).
6. **Permissões:** a pasta `writable/` e subpastas precisam de escrita (755 ou 775).
7. **Teste:** abra o site, faça um agendamento de teste e entre em `/admin/login`.
8. **Segurança:** troque a senha do admin e use HTTPS (SSL gratuito no hPanel).

---

## Como funciona o agendamento

1. O cliente escolhe um serviço (a duração dele define o tamanho do bloco de tempo).
2. Ao escolher a data, o navegador chama `GET /agendar/horarios`. O `AgendaService` gera horários de **15 em 15 minutos** dentro do expediente do dia e remove os que:
   - já passaram (no dia de hoje);
   - invadem o intervalo de almoço;
   - colidem com outro agendamento não cancelado;
   - colidem com um bloqueio (dia inteiro ou faixa de horário);
   - não comportam a duração do serviço antes do fechamento.
3. Ao confirmar, o servidor **revalida** o horário (evita que dois clientes reservem o mesmo slot), grava o agendamento como `pendente` com um código único e dispara o e-mail.
4. No painel, o dono confirma ou cancela. Cancelar libera o horário imediatamente.

**Status:** `pendente` → `confirmado` → `concluido`, ou `cancelado`. O faturamento do dashboard soma apenas os `concluido`.

O preço é gravado no agendamento no momento da reserva, então mudar o preço de um serviço depois **não altera** agendamentos antigos.

---

## Rotas

**Públicas**

| Método | Rota | Descrição |
|---|---|---|
| GET | `/` | Página de agendamento |
| GET | `/agendar/horarios?servico_id=&data=` | Horários livres (JSON) |
| POST | `/agendar/confirmar` | Cria o agendamento (JSON) |
| GET | `/agendamento/sucesso/{codigo}` | Página de sucesso |

**Admin** (exceto login, exigem sessão)

| Método | Rota | Descrição |
|---|---|---|
| GET/POST | `/admin/login` | Login |
| GET | `/admin/sair` | Logout |
| GET | `/admin` | Dashboard |
| GET | `/admin/servicos` · `/novo` · `/editar/{id}` | Lista e formulários de serviços |
| POST | `/admin/servicos/criar` · `/atualizar/{id}` · `/excluir/{id}` · `/status/{id}` | Ações de serviços |
| GET | `/admin/horarios` | Expediente e bloqueios |
| POST | `/admin/horarios/salvar` · `/bloquear` · `/bloqueio/excluir/{id}` | Ações de horários |
| GET | `/admin/agendamentos` · `/ver/{id}` | Lista (filtros `data`, `status`) e detalhe |
| POST | `/admin/agendamentos/confirmar/{id}` · `/cancelar/{id}` · `/concluir/{id}` | Mudança de status |

---

## Banco de dados

| Tabela | Conteúdo |
|---|---|
| `usuarios` | Administradores (senha em hash bcrypt) |
| `servicos` | Nome, descrição, preço, duração (min), ordem, ativo |
| `horarios_funcionamento` | Um registro por dia da semana (0=domingo … 6=sábado): abre, fecha, intervalo, ativo |
| `bloqueios_horario` | Data, dia inteiro ou faixa de horário, motivo |
| `agendamentos` | Cliente, serviço, data, início/fim, preço, status, código único |

Migrations em `app/Database/Migrations/`. Excluir um serviço que já tem agendamentos é bloqueado pelo banco (chave estrangeira); nesse caso, desative-o em vez de excluir.

---

## Estrutura de pastas

```
app/
  Config/Routes.php, Filters.php, App.php      rotas, filtro de login, fuso horário
  Controllers/Agendamento.php                  fluxo público
  Controllers/Admin/                           Auth, Dashboard, Servicos, Horarios, Agendamentos
  Filters/AdminAuthFilter.php                  protege /admin
  Libraries/AgendaService.php                  regra de horários disponíveis
  Models/                                      Servico, Agendamento, HorarioFuncionamento, BloqueioHorario, Usuario
  Database/Migrations/                         estrutura das tabelas
  Database/Seeds/                              DadosIniciais, DadosExemplo, LimparExemplos
  Views/publico/                               wizard de agendamento e página de sucesso
  Views/admin/                                 painel
  Views/emails/confirmacao.php                 e-mail de confirmação
public/                                        index.php, .htaccess (document root)
sql/instalacao.sql                             instalação via phpMyAdmin
system/, vendor/                               framework e dependências (já incluídos)
writable/                                      cache, logs, sessões (precisa de escrita)
env                                            modelo do .env
```

---

## Problemas comuns

**"Erro ao buscar horários" ao escolher a data**
Confirme que `app.baseURL` no `.env` bate com a URL que você está acessando (incluindo porta e a barra final). Abra o console do navegador (F12 → Network) e veja o status da chamada `agendar/horarios`.

**Erro 404 em todas as páginas, menos a inicial**
O `mod_rewrite` ou o `.htaccess` da pasta `public/` não está sendo aplicado. Confirme o document root e se o `.htaccess` foi enviado (arquivos com ponto às vezes ficam de fora no upload).

**Página em branco ou erro 500**
Defina `CI_ENVIRONMENT = development` temporariamente para ver o erro, ou consulte `writable/logs/`. Verifique também a versão do PHP (8.1+) e as extensões `intl` e `mbstring`.

**Não conecta ao banco**
Na Hostinger, o nome do banco e do usuário costumam ter prefixo (ex: `u123456789_barbearia`). Copie exatamente o que o hPanel mostra.

**Não aparecem horários em um dia**
O dia pode estar fechado em *Admin → Horários*, bloqueado, ou a duração do serviço não caber no expediente. Hoje, horários que já passaram não são oferecidos.

**E-mails não chegam**
Configure SMTP no `.env` (veja acima) e confira a pasta de spam. O erro de envio não impede o agendamento; ele é registrado em `writable/logs/`.

**Sessão do admin cai / não loga**
Verifique se `writable/session/` existe e tem permissão de escrita.

---

## Limitações e próximos passos

Pontos que **não** estão implementados e que valem considerar conforme a necessidade:

- Proteção CSRF dos formulários não está ativada (o filtro `csrf` pode ser habilitado em `app/Config/Filters.php`).
- Não há tela para trocar a senha nem para gerenciar vários usuários no painel.
- Não há cancelamento ou remarcação pelo próprio cliente (hoje ele combina com a barbearia pelo WhatsApp).
- Um único profissional/agenda: não há escolha de barbeiro nem agenda por funcionário.
- Mensagens de WhatsApp são links manuais, não envio automático.
- Não há limite de agendamentos por telefone nem proteção contra abuso (captcha).

---

Desenvolvido com CodeIgniter 4. Licença do framework: MIT.
