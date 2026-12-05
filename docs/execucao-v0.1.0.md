# Execução da V0.1.0
Requisitos validados pelo docente conforme relato do grupo. A demonstração visual foi solicitada adicionalmente. Esta versão não representa autenticação, CRUD persistente, API ou banco implementados.
No XAMPP, clone a branch feature/estrutura-inicial em htdocs/triade-digital, inicie Apache e abra http://localhost/triade-digital/public/. Alternativamente, na raiz do projeto, execute php -S localhost:8000 -t public e abra http://localhost:8000.
Bootstrap usa CDN; o CSS local mantém a estrutura básica sem internet.
Teste manual: abrir entrada, acessar demonstração, navegar pelos nove módulos, pesquisar aluno, desmarcar presença e simular registro, verificar alerta fictício. Não inserir dados reais. Em produção futura, configurar DocumentRoot exclusivamente em public.
Próxima etapa: migrations, seeds, PDO, autenticação e autorização no servidor. Não publicar a demonstração como sistema real.
