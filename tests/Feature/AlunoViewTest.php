<?php

namespace Tests\Feature;

use App\Models\aluno;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlunoViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_pages_receive_student_data_and_the_correct_mode(): void
    {
        $aluno = aluno::create([
            'nome' => 'João Silva',
            'nome_responsavel' => 'Maria Silva',
            'rm' => '12345',
            'turma' => '5A',
            'numero_responsavel' => '11999999999',
        ]);

        $this->get('/alunos')
            ->assertOk()
            ->assertViewHas('isManagement', false)
            ->assertViewHas('dados', fn ($dados): bool => $dados->contains('id', $aluno->id))
            ->assertSee('João Silva');

        $this->get('/alunos-gestao')
            ->assertOk()
            ->assertViewHas('isManagement', true)
            ->assertViewHas('dados', fn ($dados): bool => $dados->contains('id', $aluno->id))
            ->assertSee('João Silva');
    }
}
