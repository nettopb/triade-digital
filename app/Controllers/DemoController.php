<?php
declare(strict_types=1);
require_once __DIR__.'/../Models/DemoData.php';
final class DemoController {
    public function show(string $page): void {
        $pages = ['login'=>'Entrar','dashboard'=>'Dashboard','alunos'=>'Alunos','turmas'=>'Turmas','frequencia'=>'Diário de classe','comunicados'=>'Comunicados','alertas'=>'Alertas','relatorios'=>'Relatórios','chat'=>'Chat','forum'=>'Fórum'];
        if (!isset($pages[$page])) { http_response_code(404); echo 'Página não encontrada'; return; }
        $data = DemoData::get();
        $title = $pages[$page];
        $escape = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
        require __DIR__.'/../Views/layouts/main.php';
    }
}
