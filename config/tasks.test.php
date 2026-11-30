<?php

/**
 * Config usada apenas pelos testes em tests/. Nunca carregada em produção.
 *
 * Herda as tarefas reais de config/tasks.php e acrescenta fixtures que
 * não devem rodar em produção (ex.: tarefa_com_erro, que sempre falha e
 * geraria entradas de "falha" em logs.jsonl a cada execução agendada).
 *
 * Uso: em tests/*.php, troque
 *     require __DIR__ . '/config/tasks.php';
 * por
 *     require __DIR__ . '/config/tasks.test.php';
 */

$config = require __DIR__ . '/tasks.php';

$config['tasks']['tarefa_com_erro'] = [
    'description' => 'Sempre lança exceção (fixture de teste para retentativas).',
    'frequency'   => ['type' => 'interval', 'minutes' => 2],
    'max_retries' => 3,
];

return $config;