<?php
declare(strict_types=1);
final class DemoData {
    public static function get(): array {
        return [
            'alunos'=>[
                ['nome'=>'Aluno fictício A','matricula'=>'2026001','turma'=>'6º A','faltas'=>3],
                ['nome'=>'Aluno fictício B','matricula'=>'2026002','turma'=>'6º A','faltas'=>0],
                ['nome'=>'Aluno fictício C','matricula'=>'2026003','turma'=>'7º B','faltas'=>1],
                ['nome'=>'Aluno fictício D','matricula'=>'2026004','turma'=>'7º B','faltas'=>0],
            ],
            'turmas'=>['6º A','7º B'],
            'comunicados'=>[['titulo'=>'Reunião escolar (exemplo)','destino'=>'Toda a escola','leitura'=>'2 de 4']],
        ];
    }
}
