<?php

declare(strict_types=1);

require __DIR__ . '/../src/TaskRepository.php';

$repo = new App\TaskRepository(new PDO('sqlite::memory:'));

function check(bool $ok, string $name): void
{
    echo ($ok ? 'OK    ' : 'FALHA ') . $name . PHP_EOL;
    if (!$ok) {
        exit(1);
    }
}

$task = $repo->create('Estudar Slim');
check($task['title'] === 'Estudar Slim' && $task['done'] === false, 'cria tarefa');
check(count($repo->all()) === 1, 'lista tarefas');
check($repo->update($task['id'], null, true)['done'] === true, 'marca como concluída');
check($repo->find($task['id'])['title'] === 'Estudar Slim', 'mantém o título');
check(count($repo->all(false)) === 0, 'filtra pendentes');
check($repo->update(999, 'x', null) === null, 'tarefa inexistente');
check($repo->delete($task['id']) && $repo->find($task['id']) === null, 'exclui tarefa');
