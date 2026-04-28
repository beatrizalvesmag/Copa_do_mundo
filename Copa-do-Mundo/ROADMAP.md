#  Roadmap do Projeto - [Copa do mundo]


## Camada: Banco de Dados
- [x] Configuração do ambiente (MySQL/PostgreSQL)
- [x] Criação do Schema inicial
- [x] Script de criação das tabelas principais
- [ ] Implementação de triggers ou procedures
- [ ] Migrations de ajuste de campos

## Camada: Models (Negócio e Dados)
- [x] Definição da estrutura da Model de Usuário
- [x] Validação básica de campos obrigatórios
- [ ] Implementação da lógica de autenticação (Login)
- [ ] Relacionamento entre as Models (Ex: Post possui Usuário)
- [ ] Métodos de filtragem avançada de dados

##🎨 Camada: Views (Interface)
- [x] Estrutura HTML base (Layout principal)
- [x] CSS/Estilização básica da Home
- [ ] Criação do formulário de cadastro de itens
- [ ] Página de perfil do usuário
- [ ] Implementação de feedback visual (Mensagens de erro/sucesso)

## ⚙️ Camada: Controllers (Lógica de Controle)
- [x] Rotas básicas configuradas
- [x] Controller de exibição da Home
- [ ] Lógica para salvar dados do formulário no banco
- [ ] Middlewares de proteção de rotas (Acesso restrito)
- [ ] Lógica para exclusão e edição de registros (CRUD)

---

## 🚀 Próximos Passos (Geral)
- [ ] Refatoração de código para melhor performance
- [ ] Deploy inicial em ambiente de teste
- [ ] Documentação final da API/Rotas