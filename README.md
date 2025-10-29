# SGHSS – Sistema de Gestão Hospitalar e de Serviços de Saúde

## Sobre o Projeto

O **SGHSS** é um MVP de back‑end desenvolvido para o estudo de caso *VidaPlus* no Projeto Multidisciplinar Integrado de 2025 (trilha Back‑End).  O sistema foi construído com Laravel e utiliza arquitetura REST para centralizar operações essenciais de um ambiente de saúde: autenticação com perfis (administrador, profissional e paciente), cadastro e gestão de pacientes e profissionais, agendamento de consultas sem conflito de agenda, registro de prontuários, emissão de receitas e auditoria de configurações.  O código busca atender às diretrizes de segurança, privacidade e rastreabilidade (incluindo princípios da LGPD) e foi estruturado para evoluir de maneira incremental.

## Requisitos do Sistema

### Requisitos Funcionais

- **RF01 – Autenticar usuário:** login via e‑mail e senha com geração de token de acesso.
- **RF02 – Gerir usuários e perfis:** criar, editar e excluir contas de administradores, profissionais e pacientes.
- **RF03 – Cadastrar pacientes:** registrar dados cadastrais e consultar histórico do paciente.
- **RF04 – Cadastrar profissionais:** registrar dados cadastrais e especialidade.
- **RF05 – Agendar consultas (sem conflito):** permitir marcação de consultas sem sobreposição de horários.
- **RF06 – Gerir agenda:** listar, alterar e cancelar consultas de acordo com o perfil do usuário.
- **RF07 – Registrar prontuário:** associar diagnóstico e observações a uma consulta realizada pelo profissional autorizado.
- **RF08 – Emitir receitas:** gerar receitas vinculadas à consulta/paciente e permitir consulta posterior.
- **RF09 – Consultar histórico:** pacientes e profissionais podem acessar suas consultas, prontuários e receitas autorizados.
- **RF10 – Auditar ações:** registrar operações em log para rastreabilidade e acompanhamento de acessos.
- **RF11 – Gerenciar permissões:** aplicar políticas de acesso condizentes com o papel do usuário.
- **RF12 – Documentar API:** disponibilizar documentação das rotas para integração e testes (coleção Postman).

### Requisitos Não Funcionais

- **Segurança:** senha criptografada (hash), tokens com revogação, políticas e middleware de autorização.  Logs evitam dados sensíveis.
- **Privacidade/LGPD:** coleta mínima de dados, máscaras em logs e segregação por responsabilidades.
- **Desempenho:** listagens paginadas para evitar sobrecarga de consultas.
- **Confiabilidade:** tratamento uniforme de erros e respostas padronizadas.
- **Manutenibilidade:** organização em controllers enxutos, uso do padrão MVC e conformidade com a PSR‑12.
- **Auditabilidade:** todos os acessos críticos são gravados em tabela de logs.
- **Portabilidade:** usa SQLite no desenvolvimento (banco de arquivo) e migrações para fácil adaptação a outros SGBDs.

## Tecnologias Utilizadas

- **PHP 8.2** e **Laravel 12** – estrutura MVC, roteamento REST e Eloquent ORM.
- **Laravel Sanctum** – autenticação baseada em tokens para APIs.
- **SQLite** – banco de dados padrão para desenvolvimento local; pode ser trocado por PostgreSQL ou MySQL via `.env`.
- **Migrations & Seeds** – scripts de criação de tabela e popularização de dados; um *seeder* cria um usuário administrador padrão.
- **Postman** – utilizado para testar os endpoints e registrar evidências (coleção fornecida separadamente).

## Modelo de Dados

O sistema possui entidades centrais com relacionamentos 1:N:

- **users:** armazena administradores, profissionais e pacientes (campos: name, email, password, role).
- **pacientes e profissionais:** perfis detalhados vinculados a `users`.
- **consultas:** agenda com data, horário, status e chave estrangeira para paciente e profissional.
- **prontuarios:** histórico médico gerado após a consulta.
- **receitas:** prescrições associadas a uma consulta/paciente.
- **logs:** registro de ações dos usuários para auditoria.

## Instalação e Configuração

Estas instruções assumem que você possui **PHP ≥ 8.2**, **Composer** e **Node.js** instalados.  Para uso local com SQLite, siga os passos abaixo:

1. **Clone o repositório**:

   ```bash
   git clone https://github.com/GGarnize/sghss-api.git
   cd sghss-api
   ```

2. **Instale as dependências PHP**:

   ```bash
   composer install
   ```

3. **Copie o arquivo de ambiente e gere a chave da aplicação**:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Ajuste variáveis como `APP_NAME`, `APP_URL`, `DB_CONNECTION`, `DB_DATABASE` conforme necessário.  Para SQLite, mantenha `DB_CONNECTION=sqlite` e defina o caminho para o banco em `DB_DATABASE` (por exemplo, `database/database.sqlite`).

4. **Crie o banco de dados SQLite** (caso não exista):

   ```bash
   touch database/database.sqlite
   ```

5. **Execute as migrações**:

   ```bash
   php artisan migrate
   ```

6. **(Opcional) Popule dados iniciais com *seeders***:

   ```bash
   php artisan db:seed
   ```

   Esta ação cria um administrador padrão com e‑mail `admin@sghss.local` e senha `123456`.  Use esse usuário para acessar endpoints protegidos e criar novos registros.

7. **Compile os ativos (front‑end)** – se houver interface ou Vite configurado:

   ```bash
   npm install
   npm run build
   ```

8. **Inicie o servidor de desenvolvimento**:

   ```bash
   php artisan serve
   ```

   A API estará disponível em `http://localhost:8000`.  Todas as rotas de API têm o prefixo `/api`; por exemplo, `POST /api/login` para autenticação.  Gere um token usando as credenciais de usuário e inclua o cabeçalho `Authorization: Bearer {token}` nas chamadas subsequentes.

## Endpoints Principais

Os principais recursos estão disponíveis sob o prefixo `/api`.  A lista a seguir resume algumas rotas de interesse (detalhes completos podem ser consultados na coleção Postman ou nos arquivos de rotas):

| Método | Rota | Descrição | Permissão |
|-------:|------|-----------|-----------|
| `POST` | `/api/login` | Autentica usuário e retorna token + perfil | Todos |
| `POST` | `/api/pacientes` | Cadastra um novo paciente | Administrador |
| `GET`  | `/api/pacientes` | Lista pacientes paginados | Admin/Profissional |
| `POST` | `/api/profissionais` | Cadastra um profissional | Administrador |
| `POST` | `/api/consultas` | Agenda consulta sem conflito | Profissional/Admin |
| `GET`  | `/api/consultas` | Lista consultas do solicitante | Profissional/Paciente |
| `POST` | `/api/prontuarios` | Registra prontuário de consulta | Profissional responsável |
| `GET`  | `/api/receitas` | Lista receitas do paciente autenticado | Paciente |
| `GET`  | `/api/logs` | Consulta logs de auditoria | Administrador |

**Observação:** utilize o cabeçalho `Accept: application/json` para receber respostas JSON e verifique o código de status HTTP em cada chamada (200, 201, 401, 403, 409, 422 etc.).

## Testes e Evidências

Uma coleção do Postman acompanha o projeto (ver pasta `docs/` ou recursos fornecidos pelo curso).  Os cenários EV‑001 a EV‑010 cobrem autenticação, operações CRUD, validações de erro, conflito de agenda, autorização de prontuários/receitas e auditoria.  Para executar os testes:

1. Importe a coleção no Postman.
2. Configure a variável de ambiente `base_url` com o endereço em que a API está rodando (por exemplo, `http://localhost:8000`).
3. Execute os requests na ordem recomendada.  Os resultados esperados estão descritos nos apêndices do relatório de projeto.

## Contribuição

Contribuições são bem‑vindas!  Siga estas etapas para sugerir melhorias ou correções:

1. Fork deste repositório e crie uma *branch* para sua feature: `git checkout -b feature/descrição`.
2. Implemente as alterações seguindo o padrão de código PSR‑12 e adicione testes quando necessário.
3. Faça *commit* das mudanças e abra um *pull request* descrevendo o motivo e o contexto da contribuição.

## Licença

Este projeto segue a [Licença MIT](https://opensource.org/licenses/MIT).  Consulte o arquivo `LICENSE.md` para obter mais informações.
