# Sistema de Agendamento para Barbearia

Sistema completo de agendamento online + backoffice administrativo, feito em **PHP 8+, CodeIgniter 4.7.4, MySQL, Bootstrap 5 e JavaScript puro**, pronto para publicar na Hostinger (hospedagem compartilhada).

## O que o sistema faz

**Página pública (`/`)**
- Cliente escolhe o serviço, vê os horários realmente disponíveis (calculados em tempo real, sem conflitos), preenche seus dados e confirma o agendamento.
- Depois de confirmar, recebe uma tela de sucesso com o código do agendamento e um botão para confirmar via WhatsApp.
- Se o cliente informar e-mail, recebe automaticamente um e-mail de confirmação.

**Backoffice (`/admin`)**
- Login protegido (`/admin/login`).
- Dashboard com agendamentos do dia, pendentes e faturamento do mês.
- Cadastro e edição de serviços e preços.
- Configuração dos horários de funcionamento por dia da semana (com intervalo de almoço opcional) e bloqueios de datas/feriados.
- Lista de todos os agendamentos, com filtro por data/status, e ações para confirmar, cancelar ou marcar como concluído.

## Serviços já cadastrados (seed)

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

Você pode editar preços, duração e adicionar/remover serviços em **Admin > Serviços**.

## Horário de funcionamento padrão (seed)

Terça a sábado, 09h–19h, com intervalo de almoço 12h–13h (sábado até 17h, sem intervalo). Domingo e segunda fechados. Tudo isso é editável em **Admin > Horários**.

## Login padrão do admin

- **E-mail:** `admin@barbearia.com`
- **Senha:** `admin123`

**Troque essa senha assim que publicar o site** (veja a seção "Trocar a senha do admin" abaixo).

---

## Como publicar na Hostinger

### 1. Criar o banco de dados
No hPanel: **Bancos de dados > Bancos de dados MySQL** → crie um banco, um usuário e anote host/usuário/senha/nome do banco.

### 2. Enviar os arquivos
Envie **todo o conteúdo** deste projeto para o servidor (via Gerenciador de Arquivos do hPanel ou FTP), preferencialmente numa pasta fora do `public_html`, e aponte o domínio para a pasta `public/` do projeto (no hPanel: **Domínios > Gerenciar > Alterar Document Root** para `.../public`). Isso é importante por segurança — o restante do projeto (`app/`, `system/`, etc.) não deve ficar acessível publicamente.

Se preferir simplicidade e não puder alterar o document root, copie o conteúdo da pasta `public/` para dentro de `public_html/` e o restante do projeto (`app`, `system`, `writable`, etc.) para uma pasta **acima** de `public_html`, ajustando o `public/index.php` conforme a documentação do CodeIgniter (`FCPATH`/`../app`).

### 3. Configurar o `.env`
Renomeie o arquivo `env` (sem ponto) para `.env` e edite:
- `app.baseURL` → a URL do seu site
- `database.default.*` → dados do banco criado no passo 1
- `barbearia.nome` e `barbearia.whatsapp` → nome da barbearia e WhatsApp para receber os agendamentos

### 4. Criar as tabelas
Duas opções:

**Opção A — via terminal (SSH), se disponível no seu plano:**
```bash
php spark migrate --all
php spark db:seed DadosIniciaisSeeder
```

**Opção B — sem terminal (phpMyAdmin):**
Importe o arquivo `sql/instalacao.sql` (está na raiz do projeto) pelo phpMyAdmin do banco criado. Ele já cria todas as tabelas e insere os serviços, horários e o usuário admin padrão.

### 5. Permissões
Garanta que a pasta `writable/` (e suas subpastas) tenha permissão de escrita (geralmente 755, mas se der erro tente 775) — o CodeIgniter usa ela para cache, sessões e logs.

### 6. Testar
Acesse seu domínio: a página de agendamento deve aparecer. Acesse `/admin/login` para entrar no backoffice.

---

## Trocar a senha do admin

Gere um hash da nova senha (pode rodar isso em qualquer PHP, inclusive localmente):
```php
<?php echo password_hash('sua_nova_senha', PASSWORD_DEFAULT);
```
Copie o resultado e atualize no phpMyAdmin:
```sql
UPDATE usuarios SET senha = 'COLE_O_HASH_AQUI' WHERE email = 'admin@barbearia.com';
```

## Sobre o envio de e-mail

Por padrão o sistema usa a função `mail()` do PHP, que funciona na Hostinger sem configuração adicional. Se os e-mails caírem em spam ou não chegarem, configure SMTP no `.env` (há um modelo comentado no próprio arquivo `env`) usando uma conta de e-mail do seu domínio (ex: Titan Email da Hostinger).

## Sobre a integração com WhatsApp

O sistema não usa a API oficial do WhatsApp Business (que é paga e exige aprovação). Em vez disso, usa links `wa.me`, que abrem uma conversa já com uma mensagem pronta — tanto para o cliente confirmar o agendamento quanto para você, no painel, falar diretamente com o cliente a partir da tela de detalhes do agendamento.

## Estrutura do projeto

```
app/Controllers/Agendamento.php        → fluxo público de agendamento
app/Controllers/Admin/                 → backoffice (Auth, Dashboard, Servicos, Horarios, Agendamentos)
app/Libraries/AgendaService.php        → cálculo dos horários disponíveis (regra de negócio central)
app/Models/                            → ServicoModel, AgendamentoModel, HorarioFuncionamentoModel, BloqueioHorarioModel, UsuarioModel
app/Views/publico/                     → wizard de agendamento e página de sucesso
app/Views/admin/                       → telas do painel administrativo
app/Views/emails/confirmacao.php       → template do e-mail de confirmação
app/Database/Migrations/               → estrutura das tabelas
app/Database/Seeds/DadosIniciaisSeeder.php → dados iniciais (serviços, horários, admin)
sql/instalacao.sql                     → alternativa de instalação via phpMyAdmin
```

## Observação técnica sobre o `vendor/`

Este projeto usa a distribuição "framework" do CodeIgniter 4 (que já inclui a pasta `system/`, sem precisar de Composer para funcionar). As únicas duas dependências externas do núcleo (`laminas/laminas-escaper` e `psr/log`) já estão incluídas na pasta `vendor/` com um autoload mínimo — não é necessário rodar `composer install` para o site funcionar. Se preferir, você pode rodar `composer install` no servidor para gerar o autoload oficial do Composer; o projeto continua funcionando normalmente de qualquer uma das duas formas.
