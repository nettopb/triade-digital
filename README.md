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

- **Responsável:** Paulo Bezerra Netto.
- **Segundo integrante indicado:** Fabrício Melo.

As atividades, decisões e entregas serão acompanhadas por meio do backlog e quadro Kanban versionados no GitHub.

## Marcos acadêmicos
- Marco 1 — 02/12/2026: planejamento, repositório, ADR e wireframes.
- Marco 2 — 13/01/2027: primeiro CRUD funcional, banco de dados estruturado, documentação da API e acompanhamento da sprint.
- Marco 3 — 17/02/2027: aplicação integrada, regras avançadas, pipeline de deploy e testes de aceitação.
- Marco 4 — 17/03/2027: publicação em nuvem, demonstração, manuais e documentação final.

## Planejamento

- [Cronograma de encontros e marcos](docs/cronograma-encontros.md)
- [Backlog inicial](docs/backlog-inicial.md)
- [Kanban do Marco 1](docs/kanban-marco-1.md)

## Status
Em 02/12/2026, os artefatos de planejamento do Marco 1 estão elaborados na branch `dev`, aguardando validação docente. A implementação do código e do banco será iniciada no Marco 2.
