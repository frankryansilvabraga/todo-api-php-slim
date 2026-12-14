<?php

declare(strict_types=1);

use App\TaskRepository;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\App;

return function (App $app, TaskRepository $tasks): void {
    $json = function (Response $response, mixed $data, int $status = 200): Response {
        $response->getBody()->write(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));

        return $response->withHeader('Content-Type', 'application/json; charset=utf-8')->withStatus($status);
    };

    // Retorna [dados, null] ou [null, mensagem de erro].
    // Exigir JSON impede que formulários de outros sites gravem na API.
    $input = function (Request $request): array {
        if (!str_starts_with(strtolower($request->getHeaderLine('Content-Type')), 'application/json')) {
            return [null, 'Envie Content-Type: application/json'];
        }

        $data = json_decode((string) $request->getBody(), true);
        if (!is_array($data)) {
            return [null, 'JSON inválido'];
        }

        if (array_key_exists('title', $data)) {
            $title = is_string($data['title']) ? trim($data['title']) : '';
            if (!preg_match('/^.{1,200}$/us', $title)) {
                return [null, 'title deve ter de 1 a 200 caracteres'];
            }
            $data['title'] = $title;
        }

        if (array_key_exists('done', $data) && !is_bool($data['done'])) {
            return [null, 'done deve ser true ou false'];
        }

        return [$data, null];
    };

    $app->get('/', function (Request $request, Response $response): Response {
        $response->getBody()->write(file_get_contents(__DIR__ . '/../public/app.html'));

        return $response->withHeader('Content-Type', 'text/html; charset=utf-8');
    });

    $app->get('/api/tasks', function (Request $request, Response $response) use ($tasks, $json): Response {
        $done = match ($request->getQueryParams()['done'] ?? null) {
            'true', '1' => true,
            'false', '0' => false,
            default => null,
        };

        return $json($response, $tasks->all($done));
    });

    $app->get('/api/tasks/{id:[0-9]+}', function (Request $request, Response $response, array $args) use ($tasks, $json): Response {
        $task = $tasks->find((int) $args['id']);

        return $task ? $json($response, $task) : $json($response, ['error' => 'Tarefa não encontrada'], 404);
    });

    $app->post('/api/tasks', function (Request $request, Response $response) use ($tasks, $json, $input): Response {
        [$data, $error] = $input($request);
        if ($error !== null) {
            return $json($response, ['error' => $error], 422);
        }
        if (!isset($data['title'])) {
            return $json($response, ['error' => 'title é obrigatório'], 422);
        }

        return $json($response, $tasks->create($data['title'], $data['done'] ?? false), 201);
    });

    $app->patch('/api/tasks/{id:[0-9]+}', function (Request $request, Response $response, array $args) use ($tasks, $json, $input): Response {
        [$data, $error] = $input($request);
        if ($error !== null) {
            return $json($response, ['error' => $error], 422);
        }
        $task = $tasks->update((int) $args['id'], $data['title'] ?? null, $data['done'] ?? null);

        return $task ? $json($response, $task) : $json($response, ['error' => 'Tarefa não encontrada'], 404);
    });

    $app->delete('/api/tasks/{id:[0-9]+}', function (Request $request, Response $response, array $args) use ($tasks, $json): Response {
        return $tasks->delete((int) $args['id'])
            ? $response->withStatus(204)
            : $json($response, ['error' => 'Tarefa não encontrada'], 404);
    });
};
