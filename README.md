# Tríade Digital
## Projeto 10 — Plataforma Unificada de Acompanhamento Escolar

Aplicação web acadêmica para apoiar o acompanhamento da rotina escolar, reunindo informações de estudantes, turmas, frequência, comunicados e indicadores em um único ambiente.

## Objetivo
Desenvolver uma plataforma web que facilite o registro e a consulta de informações escolares, apoie a identificação de situações que exigem acompanhamento e ofereça informações organizadas para os diferentes perfis da comunidade escolar.

## Tecnologias
- PHP 8.2 ou superior
- MySQL
- PDO para acesso ao banco de dados
- Arquitetura MVC
- HTML5, CSS3 e JavaScript
- Bootstrap
- Git e GitHub

## Escopo inicial (MVP)
- Autenticação e controle de acesso por perfil
- Cadastro e gerenciamento de estudantes
- Cadastro e gerenciamento de turmas
- Registro de frequência
- Identificação de alertas de faltas consecutivas
- Comunicados escolares
- Painel e relatórios básicos

Chat web e fórum integram a visão completa do produto e serão tratados em etapas posteriores ao núcleo inicial. Notificações push e integrações externas não fazem parte do MVP.

## Perfis previstos
- Professor
- Coordenação
- Direção
- Secretaria
- Gestão da Secretaria de Educação

Os níveis de acesso e as permissões serão detalhados nos requisitos e implementados gradualmente.

## Ambiente de desenvolvimento
O ambiente local inicial será XAMPP com PHP e MySQL. Dados utilizados durante o desenvolvimento acadêmico deverão ser fictícios. O uso de dados reais de estudantes dependerá da implementação e validação dos controles de segurança, privacidade, autorização e auditoria aplicáveis.

## Organização da equipe

**Grupo:** Paulo Bezerra Netto, Fabrício Melo e Hailton.

As atividades, decisões e entregas serão acompanhadas por meio do backlog e quadro Kanban versionados no GitHub.

## Marcos acadêmicos
- Marco 1 — 02/12/2026: Kanban/backlog com histórias por sprint e Story Points; repositório com README, CONTRIBUTING e GitFlow; ADR com justificativa e C4 simplificado; wireframes vinculados a personas e cenários.
- Marco 2 — 13/01/2027: CRUD executável local/dev; migrations e seeds; coleção Postman/Bruno ou Swagger OpenAPI funcional; relatório Burndown/Kanban com evidências reais de commits e PRs de todos os integrantes.
- Marco 3 — 17/02/2027: Aplicação integrada com regras avançadas e módulos funcionais pertinentes; pipeline automático de deploy staging/preview; relatório de testes com checklist dos critérios de aceite das histórias do MVP.
- Marco 4 — 17/03/2027: URL pública operacional em produção; vídeo/pitch de 3–5 minutos com BRD, solução, demonstração e impacto; README completo e manual de instalação/uso; relatório individual de atividades extensionistas com horas e contribuições.

## Planejamento

- [Cronograma de encontros e marcos](docs/cronograma-encontros.md)
- [Backlog inicial](docs/backlog-inicial.md)
- [Kanban do Marco 1](docs/kanban-marco-1.md)

- [Histórias de usuário e sprints](docs/historias-usuario-sprints.md)
- [Regras de contribuição e GitFlow](CONTRIBUTING.md)

## Status
Em 02/12/2026, os artefatos de planejamento do Marco 1 estão em adequação aos critérios detalhados na branch `dev`, aguardando validação docente. A implementação do código e do banco será iniciada no Marco 2.

## V0.1.0 — demonstração navegável
Requisitos validados conforme relato do grupo em 04/12/2026. Código inicial em desenvolvimento na branch feature/estrutura-inicial. [Instruções de execução](docs/execucao-v0.1.0.md). Dados fictícios; sem autenticação, banco ou persistência nesta versão.
