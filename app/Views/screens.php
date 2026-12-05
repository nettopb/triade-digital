<?php switch ($page): case 'login': ?>
<section class="panel"><h2>Plataforma Unificada de Acompanhamento Escolar</h2><p>Explore a interface demonstrativa. Nenhuma credencial é solicitada nesta versão.</p><a class="btn btn-primary" href="?page=dashboard">Acessar demonstração</a></section>
<?php break; case 'dashboard': ?>
<div class="metrics"><?php foreach (['Alunos'=>count($data['alunos']),'Turmas'=>count($data['turmas']),'Alertas'=>count(array_filter($data['alunos'],fn($a)=>$a['faltas']>=3))] as $label=>$value): ?><section class="panel"><h2><?= $escape($label) ?></h2><strong class="metric"><?= $value ?></strong></section><?php endforeach; ?></div><section class="panel"><h2>Acompanhamento escolar</h2><p>Consulte a frequência e os alertas de risco de evasão.</p><a href="?page=alertas">Consultar alertas</a></section>
<?php break; case 'alunos': ?>
<section class="panel"><label for="busca">Pesquisar aluno</label><input class="form-control" id="busca" type="search" placeholder="Nome ou matrícula"><div class="table-responsive"><table class="table" id="alunos"><thead><tr><th>Nome</th><th>Matrícula</th><th>Turma</th></tr></thead><tbody><?php foreach($data['alunos'] as $a): ?><tr><td><?= $escape($a['nome']) ?></td><td><?= $escape($a['matricula']) ?></td><td><?= $escape($a['turma']) ?></td></tr><?php endforeach; ?></tbody></table></div><details><summary>Prévia do cadastro</summary><label>Nome <input class="form-control" disabled></label><label>Matrícula <input class="form-control" disabled></label><p>Cadastro disponível após integração com banco.</p></details></section>
<?php break; case 'turmas': ?>
<?php foreach($data['turmas'] as $turma): ?><section class="panel"><h2><?= $escape($turma) ?></h2><?php foreach($data['alunos'] as $a): if($a['turma']===$turma): ?><p><?= $escape($a['nome']) ?></p><?php endif; endforeach; ?></section><?php endforeach; ?>
<?php break; case 'frequencia': ?>
<section class="panel"><h2>Chamada demonstrativa — 6º A</h2><p>Todos presentes por padrão. Desmarque os ausentes.</p><form id="chamada"><?php foreach($data['alunos'] as $a): if($a['turma']==='6º A'): ?><label class="check"><input type="checkbox" checked> <?= $escape($a['nome']) ?> — presente</label><?php endif; endforeach; ?><button class="btn btn-primary" type="submit">Simular registro</button><p id="resultado" role="status"></p></form></section>
<?php break; case 'alertas': ?>
<section class="panel"><h2>Risco de evasão — três faltas consecutivas</h2><?php foreach($data['alunos'] as $a): if($a['faltas']>=3): ?><p><?= $escape($a['nome']) ?> — <?= $a['faltas'] ?> faltas consecutivas (simulação)</p><?php endif; endforeach; ?></section>
<?php break; case 'comunicados': ?>
<section class="panel"><?php foreach($data['comunicados'] as $c): ?><h2><?= $escape($c['titulo']) ?></h2><p>Destino: <?= $escape($c['destino']) ?> | Leituras: <?= $escape($c['leitura']) ?></p><?php endforeach; ?><details><summary>Prévia de publicação</summary><label>Título <input class="form-control" disabled></label><label>Mensagem <textarea class="form-control" disabled></textarea></label></details></section>
<?php break; case 'relatorios': ?>
<section class="panel"><h2>Indicadores demonstrativos</h2><p>Alunos: <?= count($data['alunos']) ?> | Turmas: <?= count($data['turmas']) ?></p><p>Filtros e exportação serão implementados após integração.</p></section>
<?php break; case 'chat': ?>
<section class="panel"><h2>Atendimento institucional</h2><p>Nosso horário de atendimento é das 09h às 10h e das 14h às 15h. Por favor, entre em contato durante esse período.</p><label>Mensagem <textarea class="form-control" disabled></textarea></label><p>Envio indisponível nesta demonstração.</p></section>
<?php break; case 'forum': ?>
<section class="panel"><h2>Orientação de estudos</h2><p>Discussão fictícia: revisão de matemática.</p><p>Participação mediante convite e autorização; moderação pelo responsável pela discussão. Interações ainda indisponíveis.</p></section>
<?php endswitch; ?>
