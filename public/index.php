<?php

declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\View;

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');

if ($scriptDir !== '' && $scriptDir !== '/' && strpos($path, $scriptDir) === 0) {
    $path = substr($path, strlen($scriptDir)) ?: '/';
}

if (strpos($path, '/index.php') === 0) {
    $path = substr($path, strlen('/index.php')) ?: '/';
}

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

function redirect(string $path): void
{
    $base = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
    header('Location: ' . ($base === '' ? '' : $base) . '/index.php' . $path);
    exit;
}

function require_login(): void
{
    if (!Auth::hasUsers()) {
        redirect('/setup');
    }

    if (!Auth::check()) {
        redirect('/login');
    }
}

function post_data(): array
{
    if (!Csrf::check($_POST['_token'] ?? null)) {
        http_response_code(419);
        echo 'Sessao expirada. Volte e tente novamente.';
        exit;
    }

    return $_POST;
}

function json_response(array $payload, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function csrf_header_check(): void
{
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!Csrf::check($token)) {
        json_response(['ok' => false, 'message' => 'Sessao expirada. Atualize a pagina e tente novamente.'], 419);
    }
}

function solicitacoes_regulador(PDO $db, array $filters): array
{
    $where = [];
    $params = [];
    $scope = (string) ($filters['scope'] ?? '');

    $q = trim((string) ($filters['q'] ?? ''));
    if ($q !== '') {
        $digits = preg_replace('/\D+/', '', $q);
        $where[] = '(lower(p.nome) like :q_nome or s.numero like :numero or p.cpf like :cpf or p.cns like :cns or lower(s.especialidade_nome) like :q_especialidade or lower(s.procedimento_nome) like :q_procedimento)';
        $params['q_nome'] = '%' . strtolower($q) . '%';
        $params['q_especialidade'] = '%' . strtolower($q) . '%';
        $params['q_procedimento'] = '%' . strtolower($q) . '%';
        $params['numero'] = '%' . $q . '%';
        $params['cpf'] = '%' . $digits . '%';
        $params['cns'] = '%' . $digits . '%';
    }

    if (!empty($filters['status'])) {
        $where[] = 's.status = :status';
        $params['status'] = $filters['status'];
    } elseif ($scope === 'trabalho') {
        $where[] = "s.status in ('solicitado','em_analise','pendente')";
    } elseif ($scope === 'processados') {
        $where[] = "s.status in ('autorizado','agendado','atendido','faltou','cancelado','negado')";
    }

    foreach (['prioridade_atual', 'tipo'] as $field) {
        if (!empty($filters[$field])) {
            $where[] = "s.{$field} = :{$field}";
            $params[$field] = $filters[$field];
        }
    }

    if (!empty($filters['unidade'])) {
        $where[] = 'lower(s.unidade_solicitante_texto) like :unidade';
        $params['unidade'] = '%' . strtolower((string) $filters['unidade']) . '%';
    }

    if (!empty($filters['data_inicio'])) {
        $where[] = 'date(s.criado_em) >= :data_inicio';
        $params['data_inicio'] = $filters['data_inicio'];
    }

    if (!empty($filters['data_fim'])) {
        $where[] = 'date(s.criado_em) <= :data_fim';
        $params['data_fim'] = $filters['data_fim'];
    }

    $whereSql = $where ? 'where ' . implode(' and ', $where) : '';

    $sql = "select s.*, p.nome as paciente_nome, p.cpf, p.cns, p.data_nascimento, p.telefone_principal,
            timestampdiff(day, s.criado_em, now()) as dias_espera
        from solicitacoes s
        join pacientes p on p.id = s.paciente_id
        {$whereSql}
        order by
            case s.prioridade_atual
                when 'muito_urgente' then 1
                when 'urgencia' then 2
                when 'prioridade' then 3
                else 4
            end,
            s.criado_em asc
        limit 150";

    $stmt = $db->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll();
}

function log_auditoria(PDO $db, string $acao, string $entidade, string $entidadeId, ?array $antes = null, ?array $depois = null): void
{
    $stmt = $db->prepare(
        'insert into logs_auditoria
        (usuario_id, acao, entidade, entidade_id, ip, user_agent, dados_anteriores_json, dados_novos_json)
        values
        (:usuario_id, :acao, :entidade, :entidade_id, :ip, :user_agent, :antes, :depois)'
    );
    $stmt->execute([
        'usuario_id' => Auth::user()['id'] ?? null,
        'acao' => $acao,
        'entidade' => $entidade,
        'entidade_id' => $entidadeId,
        'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
        'antes' => $antes ? json_encode($antes, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
        'depois' => $depois ? json_encode($depois, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
    ]);
}

function solicitacao_somente_consulta(string $status): bool
{
    return in_array($status, ['autorizado', 'agendado', 'atendido', 'faltou', 'cancelado', 'negado'], true);
}

function storage_anexos_path(): string
{
    $path = dirname(__DIR__) . '/storage/app/anexos';
    if (!is_dir($path)) {
        mkdir($path, 0775, true);
    }

    return $path;
}

function sanitize_filename(string $filename): string
{
    $filename = preg_replace('/[^A-Za-z0-9._-]+/', '_', $filename);
    return trim((string) $filename, '._') ?: 'arquivo';
}

try {
    $db = Database::connection();
} catch (Throwable $exception) {
    View::render('errors/database', [
        'title' => 'Configurar banco de dados',
        'message' => $exception->getMessage(),
    ]);
    exit;
}

if ($path === '/login' && $method === 'GET') {
    if (!Auth::hasUsers()) {
        redirect('/setup');
    }

    View::render('auth/login', ['title' => 'Entrar']);
    exit;
}

if ($path === '/login' && $method === 'POST') {
    $data = post_data();

    if (Auth::attempt((string) ($data['email'] ?? ''), (string) ($data['password'] ?? ''))) {
        redirect('/');
    }

    View::render('auth/login', [
        'title' => 'Entrar',
        'error' => 'Usuario ou senha invalidos.',
    ]);
    exit;
}

if ($path === '/logout' && $method === 'POST') {
    post_data();
    Auth::logout();
    redirect('/login');
}

if ($path === '/setup' && $method === 'GET') {
    if (Auth::hasUsers()) {
        redirect('/login');
    }

    View::render('auth/setup', ['title' => 'Criar administrador']);
    exit;
}

if ($path === '/setup' && $method === 'POST') {
    if (Auth::hasUsers()) {
        redirect('/login');
    }

    $data = post_data();
    Auth::createAdmin(
        trim((string) ($data['name'] ?? '')),
        trim((string) ($data['email'] ?? '')),
        (string) ($data['password'] ?? '')
    );
    redirect('/login');
}

require_login();

if ($path === '/prontuario' && $method === 'GET') {
    View::render('prontuario/index', [
        'title' => 'Prontuario',
    ]);
    exit;
}

if ($path === '/api/prontuario/pacientes' && $method === 'GET') {
    $q = trim((string) ($_GET['q'] ?? ''));
    $params = [];
    $where = '';

    if ($q !== '') {
        $digits = preg_replace('/\D+/', '', $q);
        $where = 'where lower(nome) like :nome or cpf like :cpf or cns like :cns or lower(nome_mae) like :mae';
        $params = [
            'nome' => '%' . strtolower($q) . '%',
            'cpf' => '%' . $digits . '%',
            'cns' => '%' . $digits . '%',
            'mae' => '%' . strtolower($q) . '%',
        ];
    }

    $stmt = $db->prepare("select id, nome, cpf, cns, data_nascimento, telefone_principal, unidade_referencia_texto, equipe_esf from pacientes {$where} order by nome limit 30");
    $stmt->execute($params);

    json_response(['ok' => true, 'items' => $stmt->fetchAll()]);
}

if (preg_match('#^/prontuario/pacientes/(\d+)$#', $path, $matches) && $method === 'GET') {
    $pacienteId = (int) $matches[1];
    $stmt = $db->prepare('select * from pacientes where id = :id limit 1');
    $stmt->execute(['id' => $pacienteId]);
    $paciente = $stmt->fetch();

    if (!$paciente) {
        http_response_code(404);
        View::render('errors/404', ['title' => 'Paciente nao encontrado']);
        exit;
    }

    $atendimentos = $db->prepare(
        'select a.*, s.subjetivo, s.avaliacao, s.plano
        from atendimentos a
        left join atendimento_soap s on s.atendimento_id = a.id
        where a.paciente_id = :id
        order by a.data_inicio desc
        limit 20'
    );
    $atendimentos->execute(['id' => $pacienteId]);

    $sinais = $db->prepare('select * from sinais_vitais where paciente_id = :id order by registrado_em desc limit 1');
    $sinais->execute(['id' => $pacienteId]);

    $antropometria = $db->prepare('select * from antropometria where paciente_id = :id order by registrado_em desc limit 1');
    $antropometria->execute(['id' => $pacienteId]);

    $alergias = $db->prepare('select * from alergias where paciente_id = :id and ativo = 1 order by agente');
    $alergias->execute(['id' => $pacienteId]);

    $condicoes = $db->prepare('select * from condicoes_cronicas where paciente_id = :id and ativo = 1 order by tipo, descricao');
    $condicoes->execute(['id' => $pacienteId]);

    $solicitacoes = $db->prepare('select * from solicitacoes where paciente_id = :id order by criado_em desc limit 20');
    $solicitacoes->execute(['id' => $pacienteId]);

    $log = $db->prepare('insert into logs_prontuario (usuario_id, paciente_id, acao, ip, user_agent) values (:usuario_id, :paciente_id, :acao, :ip, :user_agent)');
    $log->execute([
        'usuario_id' => Auth::user()['id'] ?? null,
        'paciente_id' => $pacienteId,
        'acao' => 'visualizar_resumo_clinico',
        'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
    ]);

    View::render('prontuario/resumo', [
        'title' => 'Resumo clinico',
        'paciente' => $paciente,
        'atendimentos' => $atendimentos->fetchAll(),
        'ultimoSinal' => $sinais->fetch(),
        'ultimaAntropometria' => $antropometria->fetch(),
        'alergias' => $alergias->fetchAll(),
        'condicoes' => $condicoes->fetchAll(),
        'solicitacoes' => $solicitacoes->fetchAll(),
    ]);
    exit;
}

if (preg_match('#^/prontuario/pacientes/(\d+)/atendimento-aps$#', $path, $matches) && $method === 'GET') {
    $stmt = $db->prepare('select * from pacientes where id = :id limit 1');
    $stmt->execute(['id' => (int) $matches[1]]);
    $paciente = $stmt->fetch();

    if (!$paciente) {
        http_response_code(404);
        View::render('errors/404', ['title' => 'Paciente nao encontrado']);
        exit;
    }

    View::render('prontuario/atendimento_aps', [
        'title' => 'Atendimento APS',
        'paciente' => $paciente,
    ]);
    exit;
}

if ($path === '/prontuario/atendimentos' && $method === 'POST') {
    $data = post_data();
    $pacienteId = (int) ($data['paciente_id'] ?? 0);

    $stmt = $db->prepare('select * from pacientes where id = :id limit 1');
    $stmt->execute(['id' => $pacienteId]);
    $paciente = $stmt->fetch();

    if (!$paciente) {
        http_response_code(404);
        View::render('errors/404', ['title' => 'Paciente nao encontrado']);
        exit;
    }

    $db->beginTransaction();

    try {
        $atendimento = $db->prepare(
            'insert into atendimentos
            (paciente_id, origem, tipo, status, queixa_principal, ciap_codigo, cid_codigo, criado_por)
            values
            (:paciente_id, :origem, :tipo, :status, :queixa, :ciap, :cid, :usuario)'
        );
        $atendimento->execute([
            'paciente_id' => $pacienteId,
            'origem' => 'aps',
            'tipo' => (string) ($data['tipo_atendimento'] ?? 'consulta_aps'),
            'status' => 'finalizado',
            'queixa' => trim((string) ($data['queixa_principal'] ?? '')),
            'ciap' => strtoupper(trim((string) ($data['ciap_codigo'] ?? ''))) ?: null,
            'cid' => strtoupper(trim((string) ($data['cid_codigo'] ?? ''))) ?: null,
            'usuario' => Auth::user()['id'] ?? null,
        ]);
        $atendimentoId = (int) $db->lastInsertId();

        $soap = $db->prepare(
            'insert into atendimento_soap
            (atendimento_id, subjetivo, objetivo, avaliacao, plano, assinado_em, assinado_por)
            values
            (:atendimento_id, :subjetivo, :objetivo, :avaliacao, :plano, current_timestamp, :usuario)'
        );
        $soap->execute([
            'atendimento_id' => $atendimentoId,
            'subjetivo' => trim((string) ($data['subjetivo'] ?? '')),
            'objetivo' => trim((string) ($data['objetivo'] ?? '')),
            'avaliacao' => trim((string) ($data['avaliacao'] ?? '')),
            'plano' => trim((string) ($data['plano'] ?? '')),
            'usuario' => Auth::user()['id'] ?? null,
        ]);

        $hasVitals = array_filter([
            $data['pressao_sistolica'] ?? '',
            $data['pressao_diastolica'] ?? '',
            $data['frequencia_cardiaca'] ?? '',
            $data['temperatura'] ?? '',
            $data['saturacao'] ?? '',
            $data['glicemia'] ?? '',
        ], static fn($value): bool => trim((string) $value) !== '');

        if ($hasVitals) {
            $vitals = $db->prepare(
                'insert into sinais_vitais
                (atendimento_id, paciente_id, pressao_sistolica, pressao_diastolica, frequencia_cardiaca, frequencia_respiratoria, temperatura, saturacao, glicemia, dor_escala, registrado_por)
                values
                (:atendimento_id, :paciente_id, :ps, :pd, :fc, :fr, :temp, :sat, :glicemia, :dor, :usuario)'
            );
            $vitals->execute([
                'atendimento_id' => $atendimentoId,
                'paciente_id' => $pacienteId,
                'ps' => $data['pressao_sistolica'] !== '' ? (int) $data['pressao_sistolica'] : null,
                'pd' => $data['pressao_diastolica'] !== '' ? (int) $data['pressao_diastolica'] : null,
                'fc' => $data['frequencia_cardiaca'] !== '' ? (int) $data['frequencia_cardiaca'] : null,
                'fr' => $data['frequencia_respiratoria'] !== '' ? (int) $data['frequencia_respiratoria'] : null,
                'temp' => $data['temperatura'] !== '' ? (float) str_replace(',', '.', (string) $data['temperatura']) : null,
                'sat' => $data['saturacao'] !== '' ? (int) $data['saturacao'] : null,
                'glicemia' => $data['glicemia'] !== '' ? (int) $data['glicemia'] : null,
                'dor' => $data['dor_escala'] !== '' ? (int) $data['dor_escala'] : null,
                'usuario' => Auth::user()['id'] ?? null,
            ]);
        }

        $hasAnthro = array_filter([
            $data['peso'] ?? '',
            $data['altura'] ?? '',
            $data['perimetro_cefalico'] ?? '',
            $data['circunferencia_abdominal'] ?? '',
        ], static fn($value): bool => trim((string) $value) !== '');

        if ($hasAnthro) {
            $peso = $data['peso'] !== '' ? (float) str_replace(',', '.', (string) $data['peso']) : null;
            $altura = $data['altura'] !== '' ? (float) str_replace(',', '.', (string) $data['altura']) : null;
            $imc = ($peso && $altura && $altura > 0) ? round($peso / ($altura * $altura), 2) : null;
            $anthro = $db->prepare(
                'insert into antropometria
                (atendimento_id, paciente_id, peso, altura, imc, perimetro_cefalico, circunferencia_abdominal, registrado_por)
                values
                (:atendimento_id, :paciente_id, :peso, :altura, :imc, :pc, :ca, :usuario)'
            );
            $anthro->execute([
                'atendimento_id' => $atendimentoId,
                'paciente_id' => $pacienteId,
                'peso' => $peso,
                'altura' => $altura,
                'imc' => $imc,
                'pc' => $data['perimetro_cefalico'] !== '' ? (float) str_replace(',', '.', (string) $data['perimetro_cefalico']) : null,
                'ca' => $data['circunferencia_abdominal'] !== '' ? (float) str_replace(',', '.', (string) $data['circunferencia_abdominal']) : null,
                'usuario' => Auth::user()['id'] ?? null,
            ]);
        }

        if (!empty($data['gerar_regulacao'])) {
            $numero = 'REG-' . date('YmdHis') . '-' . random_int(100, 999);
            $especialidade = trim((string) ($data['encaminhamento_especialidade'] ?? ''));
            $procedimento = trim((string) ($data['encaminhamento_procedimento'] ?? ''));
            $prioridade = (string) ($data['encaminhamento_prioridade'] ?? 'rotina');
            $justificativa = trim((string) ($data['encaminhamento_justificativa'] ?? ''));
            $resumo = trim((string) ($data['avaliacao'] ?? '')) . "\n\nPlano/justificativa: " . trim((string) ($data['plano'] ?? '')) . "\n\nEncaminhamento: " . $justificativa;

            $solicitacao = $db->prepare(
                'insert into solicitacoes
                (numero, paciente_id, tipo, especialidade_nome, procedimento_nome, cid, resumo_clinico, prioridade_atual, status, unidade_solicitante_texto, profissional_solicitante_texto, criado_por)
                values
                (:numero, :paciente_id, :tipo, :especialidade, :procedimento, :cid, :resumo, :prioridade, :status, :unidade, :profissional, :usuario)'
            );
            $solicitacao->execute([
                'numero' => $numero,
                'paciente_id' => $pacienteId,
                'tipo' => $procedimento !== '' ? 'procedimento' : 'consulta',
                'especialidade' => $especialidade,
                'procedimento' => $procedimento,
                'cid' => strtoupper(trim((string) ($data['cid_codigo'] ?? ''))) ?: null,
                'resumo' => $resumo,
                'prioridade' => $prioridade,
                'status' => 'solicitado',
                'unidade' => trim((string) ($data['unidade_solicitante_texto'] ?? $paciente['unidade_referencia_texto'] ?? '')),
                'profissional' => Auth::user()['nome'] ?? 'Profissional da APS',
                'usuario' => Auth::user()['id'] ?? null,
            ]);
            $solicitacaoId = (int) $db->lastInsertId();

            $encaminhamento = $db->prepare(
                'insert into encaminhamentos
                (atendimento_id, paciente_id, solicitacao_regulacao_id, destino_tipo, destino_descricao, justificativa, prioridade_sugerida, status, criado_por)
                values
                (:atendimento_id, :paciente_id, :solicitacao_id, :destino_tipo, :destino, :justificativa, :prioridade, :status, :usuario)'
            );
            $encaminhamento->execute([
                'atendimento_id' => $atendimentoId,
                'paciente_id' => $pacienteId,
                'solicitacao_id' => $solicitacaoId,
                'destino_tipo' => $procedimento !== '' ? 'procedimento' : 'especialidade',
                'destino' => $especialidade ?: $procedimento,
                'justificativa' => $justificativa,
                'prioridade' => $prioridade,
                'status' => 'enviado_regulacao',
                'usuario' => Auth::user()['id'] ?? null,
            ]);

            $history = $db->prepare('insert into solicitacao_historico (solicitacao_id, status_novo, prioridade_nova, observacao, usuario_id) values (:id, :status, :prioridade, :observacao, :usuario)');
            $history->execute([
                'id' => $solicitacaoId,
                'status' => 'solicitado',
                'prioridade' => $prioridade,
                'observacao' => 'Solicitacao gerada automaticamente a partir do atendimento APS/SOAP.',
                'usuario' => Auth::user()['id'] ?? null,
            ]);
        }

        $log = $db->prepare('insert into logs_prontuario (usuario_id, paciente_id, atendimento_id, acao, ip, user_agent) values (:usuario_id, :paciente_id, :atendimento_id, :acao, :ip, :user_agent)');
        $log->execute([
            'usuario_id' => Auth::user()['id'] ?? null,
            'paciente_id' => $pacienteId,
            'atendimento_id' => $atendimentoId,
            'acao' => 'registrar_atendimento_aps',
            'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
        ]);

        $db->commit();
    } catch (Throwable $exception) {
        $db->rollBack();
        throw $exception;
    }

    redirect('/prontuario/pacientes/' . $pacienteId);
}

if ($path === '/regulador' && $method === 'GET') {
    $stats = [
        'novas' => (int) $db->query("select count(*) from solicitacoes where status = 'solicitado'")->fetchColumn(),
        'analise' => (int) $db->query("select count(*) from solicitacoes where status = 'em_analise'")->fetchColumn(),
        'pendentes' => (int) $db->query("select count(*) from solicitacoes where status = 'pendente'")->fetchColumn(),
        'urgentes' => (int) $db->query("select count(*) from solicitacoes where prioridade_atual in ('urgencia','muito_urgente') and status not in ('atendido','cancelado','negado')")->fetchColumn(),
    ];

    View::render('regulador/index', [
        'title' => 'Painel do regulador',
        'stats' => $stats,
    ]);
    exit;
}

if ($path === '/regulacao/consulta' && $method === 'GET') {
    $stats = [
        'autorizadas' => (int) $db->query("select count(*) from solicitacoes where status = 'autorizado'")->fetchColumn(),
        'agendadas' => (int) $db->query("select count(*) from solicitacoes where status = 'agendado'")->fetchColumn(),
        'encerradas' => (int) $db->query("select count(*) from solicitacoes where status in ('atendido','faltou','cancelado','negado')")->fetchColumn(),
        'total' => (int) $db->query("select count(*) from solicitacoes where status in ('autorizado','agendado','atendido','faltou','cancelado','negado')")->fetchColumn(),
    ];

    View::render('regulador/consulta', [
        'title' => 'Consulta de processos regulados',
        'stats' => $stats,
    ]);
    exit;
}

if ($path === '/api/regulador/solicitacoes' && $method === 'GET') {
    $itens = solicitacoes_regulador($db, $_GET);
    json_response(['ok' => true, 'items' => $itens]);
}

if (preg_match('#^/api/regulador/solicitacoes/(\d+)$#', $path, $matches) && $method === 'GET') {
    $stmt = $db->prepare(
        'select s.*, p.nome as paciente_nome, p.cpf, p.cns, p.data_nascimento, p.nome_mae,
            p.telefone_principal, p.unidade_referencia_texto, p.equipe_esf, p.microarea,
            timestampdiff(day, s.criado_em, now()) as dias_espera
        from solicitacoes s
        join pacientes p on p.id = s.paciente_id
        where s.id = :id
        limit 1'
    );
    $stmt->execute(['id' => (int) $matches[1]]);
    $solicitacao = $stmt->fetch();

    if (!$solicitacao) {
        json_response(['ok' => false, 'message' => 'Solicitacao nao encontrada.'], 404);
    }

    $history = $db->prepare(
        'select h.*, u.nome as usuario_nome
        from solicitacao_historico h
        left join usuarios u on u.id = h.usuario_id
        where h.solicitacao_id = :id
        order by h.criado_em desc
        limit 30'
    );
    $history->execute(['id' => (int) $matches[1]]);

    $agendamento = $db->prepare(
        'select *
        from agendamentos
        where solicitacao_id = :id
        order by criado_em desc
        limit 1'
    );
    $agendamento->execute(['id' => (int) $matches[1]]);

    $anexos = $db->prepare(
        'select a.*, u.nome as usuario_nome
        from solicitacao_anexos a
        left join usuarios u on u.id = a.enviado_por
        where a.solicitacao_id = :id
        order by a.criado_em desc'
    );
    $anexos->execute(['id' => (int) $matches[1]]);
    $anexosItems = array_map(static function (array $anexo): array {
        $anexo['download_url'] = url_path('/anexos/' . $anexo['id'] . '/download');
        return $anexo;
    }, $anexos->fetchAll());

    json_response([
        'ok' => true,
        'item' => $solicitacao,
        'history' => $history->fetchAll(),
        'agendamento' => $agendamento->fetch() ?: null,
        'anexos' => $anexosItems,
        'readonly' => solicitacao_somente_consulta((string) $solicitacao['status']),
    ]);
}

if (preg_match('#^/api/regulador/solicitacoes/(\d+)/anexos$#', $path, $matches) && $method === 'POST') {
    csrf_header_check();

    $solicitacaoId = (int) $matches[1];
    $tipo = (string) ($_POST['tipo'] ?? '');
    $allowedTypes = ['pedido_externo', 'resultado_externo', 'laudo_externo', 'documento_externo', 'imagem_externa'];

    if (!in_array($tipo, $allowedTypes, true)) {
        json_response(['ok' => false, 'message' => 'Tipo de anexo externo invalido.'], 422);
    }

    $stmt = $db->prepare('select id, status from solicitacoes where id = :id limit 1');
    $stmt->execute(['id' => $solicitacaoId]);
    $solicitacao = $stmt->fetch();

    if (!$solicitacao) {
        json_response(['ok' => false, 'message' => 'Solicitacao nao encontrada.'], 404);
    }

    if (empty($_FILES['arquivo']) || !is_uploaded_file($_FILES['arquivo']['tmp_name'])) {
        json_response(['ok' => false, 'message' => 'Selecione um arquivo externo para anexar.'], 422);
    }

    $file = $_FILES['arquivo'];
    if (($file['size'] ?? 0) > 10 * 1024 * 1024) {
        json_response(['ok' => false, 'message' => 'O arquivo deve ter no maximo 10 MB.'], 422);
    }

    $finfo = function_exists('finfo_open') ? finfo_open(FILEINFO_MIME_TYPE) : null;
    $mime = $finfo ? (string) finfo_file($finfo, $file['tmp_name']) : (string) ($file['type'] ?? '');
    if ($finfo) {
        finfo_close($finfo);
    }

    $allowedMimes = [
        'application/pdf' => 'pdf',
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
    ];

    if (!isset($allowedMimes[$mime])) {
        json_response(['ok' => false, 'message' => 'Formato permitido: PDF, JPG ou PNG.'], 422);
    }

    $dir = storage_anexos_path() . '/solicitacoes/' . $solicitacaoId;
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }

    $original = sanitize_filename((string) ($file['name'] ?? 'arquivo'));
    $targetName = date('YmdHis') . '_' . bin2hex(random_bytes(6)) . '_' . $original;
    $target = $dir . '/' . $targetName;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        json_response(['ok' => false, 'message' => 'Nao foi possivel gravar o anexo.'], 500);
    }

    $relative = 'solicitacoes/' . $solicitacaoId . '/' . $targetName;
    $insert = $db->prepare(
        'insert into solicitacao_anexos
        (solicitacao_id, tipo, nome_arquivo, caminho_arquivo, mime_type, tamanho_bytes, enviado_por)
        values
        (:solicitacao_id, :tipo, :nome, :caminho, :mime, :tamanho, :usuario)'
    );
    $insert->execute([
        'solicitacao_id' => $solicitacaoId,
        'tipo' => $tipo,
        'nome' => $original,
        'caminho' => $relative,
        'mime' => $mime,
        'tamanho' => (int) $file['size'],
        'usuario' => Auth::user()['id'] ?? null,
    ]);

    log_auditoria($db, 'upload_anexo_externo', 'solicitacao_anexos', (string) $db->lastInsertId(), null, [
        'solicitacao_id' => $solicitacaoId,
        'tipo' => $tipo,
        'nome_arquivo' => $original,
    ]);

    json_response(['ok' => true, 'message' => 'Anexo externo registrado com sucesso.']);
}

if (preg_match('#^/anexos/(\d+)/download$#', $path, $matches) && $method === 'GET') {
    $stmt = $db->prepare('select * from solicitacao_anexos where id = :id limit 1');
    $stmt->execute(['id' => (int) $matches[1]]);
    $anexo = $stmt->fetch();

    if (!$anexo) {
        http_response_code(404);
        echo 'Anexo nao encontrado.';
        exit;
    }

    $file = storage_anexos_path() . '/' . $anexo['caminho_arquivo'];
    if (!is_file($file)) {
        http_response_code(404);
        echo 'Arquivo nao encontrado.';
        exit;
    }

    log_auditoria($db, 'download_anexo_externo', 'solicitacao_anexos', (string) $anexo['id'], null, [
        'solicitacao_id' => $anexo['solicitacao_id'],
        'nome_arquivo' => $anexo['nome_arquivo'],
    ]);

    header('Content-Type: ' . ($anexo['mime_type'] ?: 'application/octet-stream'));
    header('Content-Length: ' . filesize($file));
    header('Content-Disposition: attachment; filename="' . sanitize_filename((string) $anexo['nome_arquivo']) . '"');
    readfile($file);
    exit;
}

if ($path === '/api/regulador/acao' && $method === 'POST') {
    csrf_header_check();

    $payload = json_decode(file_get_contents('php://input') ?: '[]', true);
    if (!is_array($payload)) {
        json_response(['ok' => false, 'message' => 'Dados invalidos.'], 422);
    }

    $id = (int) ($payload['id'] ?? 0);
    $acao = (string) ($payload['acao'] ?? '');
    $justificativa = trim((string) ($payload['justificativa'] ?? ''));
    $novaPrioridade = (string) ($payload['prioridade'] ?? '');
    $agendamentoPayload = is_array($payload['agendamento'] ?? null) ? $payload['agendamento'] : [];

    $actions = [
        'analisar' => ['status' => 'em_analise', 'label' => 'Solicitacao colocada em analise.'],
        'autorizar' => ['status' => 'autorizado', 'label' => 'Solicitacao autorizada.'],
        'devolver' => ['status' => 'pendente', 'label' => 'Solicitacao devolvida com pendencia.'],
        'negar' => ['status' => 'negado', 'label' => 'Solicitacao negada.'],
        'agendar' => ['status' => 'agendado', 'label' => 'Solicitacao marcada como agendada.'],
        'atendido' => ['status' => 'atendido', 'label' => 'Atendimento registrado.'],
        'faltou' => ['status' => 'faltou', 'label' => 'Falta registrada.'],
        'cancelar' => ['status' => 'cancelado', 'label' => 'Solicitacao cancelada.'],
        'reclassificar' => ['status' => null, 'label' => 'Prioridade reclassificada.'],
    ];

    if (!$id || !isset($actions[$acao])) {
        json_response(['ok' => false, 'message' => 'Acao invalida.'], 422);
    }

    if ($justificativa === '') {
        json_response(['ok' => false, 'message' => 'Informe a justificativa antes de confirmar.'], 422);
    }

    if ($acao === 'reclassificar' && !in_array($novaPrioridade, ['rotina', 'prioridade', 'urgencia', 'muito_urgente'], true)) {
        json_response(['ok' => false, 'message' => 'Selecione a nova prioridade.'], 422);
    }

    if ($acao === 'agendar') {
        $dataAgendada = trim((string) ($agendamentoPayload['data'] ?? ''));
        $horaAgendada = trim((string) ($agendamentoPayload['hora'] ?? ''));

        if ($dataAgendada === '' || $horaAgendada === '') {
            json_response(['ok' => false, 'message' => 'Informe data e hora do agendamento.'], 422);
        }

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dataAgendada) || !preg_match('/^\d{2}:\d{2}$/', $horaAgendada)) {
            json_response(['ok' => false, 'message' => 'Data ou hora do agendamento invalida.'], 422);
        }
    }

    $stmt = $db->prepare('select * from solicitacoes where id = :id limit 1');
    $stmt->execute(['id' => $id]);
    $before = $stmt->fetch();

    if (!$before) {
        json_response(['ok' => false, 'message' => 'Solicitacao nao encontrada.'], 404);
    }

    if (solicitacao_somente_consulta((string) $before['status'])) {
        json_response([
            'ok' => false,
            'message' => 'Esta solicitacao ja foi processada pela regulacao e esta disponivel apenas para consulta.',
        ], 409);
    }

    $novoStatus = $actions[$acao]['status'] ?? $before['status'];
    $prioridadeFinal = $acao === 'reclassificar' ? $novaPrioridade : ($novaPrioridade ?: $before['prioridade_atual']);

    if ($acao !== 'reclassificar' && $novaPrioridade && $novaPrioridade !== $before['prioridade_atual']) {
        $prioridadeFinal = $novaPrioridade;
    }

    $update = $db->prepare(
        'update solicitacoes
        set status = :status, prioridade_atual = :prioridade, atualizado_em = current_timestamp
        where id = :id'
    );
    $update->execute([
        'status' => $novoStatus,
        'prioridade' => $prioridadeFinal,
        'id' => $id,
    ]);

    if ($acao === 'agendar') {
        $dataHora = $agendamentoPayload['data'] . ' ' . $agendamentoPayload['hora'] . ':00';
        $observacaoAgendamento = trim(implode("\n", array_filter([
            'Local/prestador: ' . trim((string) ($agendamentoPayload['local'] ?? '')),
            'Profissional: ' . trim((string) ($agendamentoPayload['profissional'] ?? '')),
            'Contato/confirmacao: ' . trim((string) ($agendamentoPayload['contato'] ?? '')),
            'Observacao: ' . trim((string) ($agendamentoPayload['observacao'] ?? '')),
        ], static fn(string $line): bool => trim(substr($line, strpos($line, ':') + 1)) !== '')));

        $agenda = $db->prepare(
            'insert into agendamentos
            (solicitacao_id, paciente_id, status, data_hora_agendada, canal_confirmacao, observacao, criado_por)
            values
            (:solicitacao_id, :paciente_id, :status, :data_hora, :canal, :observacao, :usuario)'
        );
        $agenda->execute([
            'solicitacao_id' => $id,
            'paciente_id' => (int) $before['paciente_id'],
            'status' => 'agendado',
            'data_hora' => $dataHora,
            'canal' => trim((string) ($agendamentoPayload['canal'] ?? '')),
            'observacao' => $observacaoAgendamento,
            'usuario' => Auth::user()['id'] ?? null,
        ]);
    }

    $history = $db->prepare(
        'insert into solicitacao_historico
        (solicitacao_id, status_anterior, status_novo, prioridade_anterior, prioridade_nova, observacao, usuario_id)
        values
        (:solicitacao_id, :status_anterior, :status_novo, :prioridade_anterior, :prioridade_nova, :observacao, :usuario_id)'
    );
    $history->execute([
        'solicitacao_id' => $id,
        'status_anterior' => $before['status'],
        'status_novo' => $novoStatus,
        'prioridade_anterior' => $before['prioridade_atual'],
        'prioridade_nova' => $prioridadeFinal,
        'observacao' => $actions[$acao]['label'] . ' ' . $justificativa,
        'usuario_id' => Auth::user()['id'] ?? null,
    ]);

    $stmt = $db->prepare('select * from solicitacoes where id = :id limit 1');
    $stmt->execute(['id' => $id]);
    $after = $stmt->fetch();

    log_auditoria($db, 'regulacao_' . $acao, 'solicitacoes', (string) $id, $before, $after);

    json_response([
        'ok' => true,
        'message' => $actions[$acao]['label'],
        'item' => $after,
    ]);
}

if ($path === '/' && $method === 'GET') {
    $stats = [
        'pacientes' => (int) $db->query('select count(*) from pacientes')->fetchColumn(),
        'solicitacoes' => (int) $db->query('select count(*) from solicitacoes')->fetchColumn(),
        'pendentes' => (int) $db->query("select count(*) from solicitacoes where status in ('solicitado','em_analise','pendente')")->fetchColumn(),
        'agendadas' => (int) $db->query("select count(*) from solicitacoes where status = 'agendado'")->fetchColumn(),
    ];

    View::render('dashboard', [
        'title' => 'Painel',
        'stats' => $stats,
    ]);
    exit;
}

if ($path === '/pacientes' && $method === 'GET') {
    $q = trim((string) ($_GET['q'] ?? ''));
    $params = [];
    $where = '';

    if ($q !== '') {
        $where = 'where lower(nome) like :q or cpf like :cpf or cns like :cns';
        $digits = preg_replace('/\D+/', '', $q);
        $params = [
            'q' => '%' . strtolower($q) . '%',
            'cpf' => '%' . $digits . '%',
            'cns' => '%' . $digits . '%',
        ];
    }

    $stmt = $db->prepare("select * from pacientes {$where} order by nome limit 100");
    $stmt->execute($params);

    View::render('pacientes/index', [
        'title' => 'Pacientes',
        'pacientes' => $stmt->fetchAll(),
        'q' => $q,
    ]);
    exit;
}

if ($path === '/pacientes/novo' && $method === 'GET') {
    View::render('pacientes/form', [
        'title' => 'Novo paciente',
        'paciente' => [],
    ]);
    exit;
}

if ($path === '/pacientes' && $method === 'POST') {
    $data = post_data();
    $cpf = preg_replace('/\D+/', '', (string) ($data['cpf'] ?? '')) ?: null;
    $cns = preg_replace('/\D+/', '', (string) ($data['cns'] ?? '')) ?: null;

    $duplicate = null;
    if ($cpf || $cns) {
        if ($cpf && $cns) {
            $stmt = $db->prepare('select id, nome from pacientes where cpf = :cpf or cns = :cns limit 1');
            $stmt->execute(['cpf' => $cpf, 'cns' => $cns]);
        } elseif ($cpf) {
            $stmt = $db->prepare('select id, nome from pacientes where cpf = :cpf limit 1');
            $stmt->execute(['cpf' => $cpf]);
        } else {
            $stmt = $db->prepare('select id, nome from pacientes where cns = :cns limit 1');
            $stmt->execute(['cns' => $cns]);
        }
        $duplicate = $stmt->fetch();
    }

    if ($duplicate) {
        View::render('pacientes/form', [
            'title' => 'Novo paciente',
            'paciente' => $data,
            'error' => 'Possivel duplicidade encontrada: ' . $duplicate['nome'] . ' (ID ' . $duplicate['id'] . ').',
        ]);
        exit;
    }

    $stmt = $db->prepare(
        'insert into pacientes
        (nome, cpf, cns, data_nascimento, sexo, nome_mae, telefone_principal, endereco_logradouro, bairro, municipio, uf, unidade_referencia_texto, equipe_esf, microarea)
        values
        (:nome, :cpf, :cns, :data_nascimento, :sexo, :nome_mae, :telefone_principal, :endereco_logradouro, :bairro, :municipio, :uf, :unidade_referencia_texto, :equipe_esf, :microarea)'
    );
    $stmt->execute([
        'nome' => trim((string) ($data['nome'] ?? '')),
        'cpf' => $cpf,
        'cns' => $cns,
        'data_nascimento' => $data['data_nascimento'] ?: null,
        'sexo' => $data['sexo'] ?: null,
        'nome_mae' => trim((string) ($data['nome_mae'] ?? '')),
        'telefone_principal' => trim((string) ($data['telefone_principal'] ?? '')),
        'endereco_logradouro' => trim((string) ($data['endereco_logradouro'] ?? '')),
        'bairro' => trim((string) ($data['bairro'] ?? '')),
        'municipio' => trim((string) ($data['municipio'] ?? '')),
        'uf' => strtoupper(trim((string) ($data['uf'] ?? 'MG'))),
        'unidade_referencia_texto' => trim((string) ($data['unidade_referencia_texto'] ?? '')),
        'equipe_esf' => trim((string) ($data['equipe_esf'] ?? '')),
        'microarea' => trim((string) ($data['microarea'] ?? '')),
    ]);

    redirect('/pacientes');
}

if ($path === '/solicitacoes' && $method === 'GET') {
    $stmt = $db->query(
        'select s.*, p.nome as paciente_nome
        from solicitacoes s
        join pacientes p on p.id = s.paciente_id
        order by s.criado_em desc
        limit 100'
    );

    View::render('solicitacoes/index', [
        'title' => 'Solicitacoes',
        'solicitacoes' => $stmt->fetchAll(),
    ]);
    exit;
}

if ($path === '/solicitacoes/nova' && $method === 'GET') {
    $pacientes = $db->query('select id, nome, cpf, cns from pacientes order by nome limit 300')->fetchAll();

    View::render('solicitacoes/form', [
        'title' => 'Nova solicitacao',
        'pacientes' => $pacientes,
    ]);
    exit;
}

if ($path === '/solicitacoes' && $method === 'POST') {
    $data = post_data();
    $numero = 'REG-' . date('YmdHis') . '-' . random_int(100, 999);

    $stmt = $db->prepare(
        'insert into solicitacoes
        (numero, paciente_id, tipo, especialidade_nome, procedimento_nome, cid, resumo_clinico, prioridade_atual, status, unidade_solicitante_texto, profissional_solicitante_texto, criado_por)
        values
        (:numero, :paciente_id, :tipo, :especialidade_nome, :procedimento_nome, :cid, :resumo_clinico, :prioridade_atual, :status, :unidade_solicitante_texto, :profissional_solicitante_texto, :criado_por)'
    );
    $stmt->execute([
        'numero' => $numero,
        'paciente_id' => (int) ($data['paciente_id'] ?? 0),
        'tipo' => $data['tipo'] ?? 'consulta',
        'especialidade_nome' => trim((string) ($data['especialidade_nome'] ?? '')),
        'procedimento_nome' => trim((string) ($data['procedimento_nome'] ?? '')),
        'cid' => strtoupper(trim((string) ($data['cid'] ?? ''))),
        'resumo_clinico' => trim((string) ($data['resumo_clinico'] ?? '')),
        'prioridade_atual' => $data['prioridade_atual'] ?? 'rotina',
        'status' => 'solicitado',
        'unidade_solicitante_texto' => trim((string) ($data['unidade_solicitante_texto'] ?? '')),
        'profissional_solicitante_texto' => trim((string) ($data['profissional_solicitante_texto'] ?? '')),
        'criado_por' => Auth::user()['id'] ?? null,
    ]);

    $solicitacaoId = (int) $db->lastInsertId();
    $history = $db->prepare('insert into solicitacao_historico (solicitacao_id, status_novo, prioridade_nova, observacao, usuario_id) values (:id, :status, :prioridade, :observacao, :usuario)');
    $history->execute([
        'id' => $solicitacaoId,
        'status' => 'solicitado',
        'prioridade' => $data['prioridade_atual'] ?? 'rotina',
        'observacao' => 'Solicitacao aberta pela unidade solicitante.',
        'usuario' => Auth::user()['id'] ?? null,
    ]);

    redirect('/solicitacoes');
}

if ($path === '/fila' && $method === 'GET') {
    $stmt = $db->query(
        "select s.*, p.nome as paciente_nome
        from solicitacoes s
        join pacientes p on p.id = s.paciente_id
        where s.status in ('solicitado','em_analise','pendente','autorizado')
        order by
            coalesce(nullif(s.especialidade_nome, ''), s.procedimento_nome),
            case s.prioridade_atual
                when 'muito_urgente' then 1
                when 'urgencia' then 2
                when 'prioridade' then 3
                else 4
            end,
            s.criado_em asc"
    );
    $itens = $stmt->fetchAll();
    $positions = [];

    foreach ($itens as &$item) {
        $key = $item['especialidade_nome'] ?: $item['procedimento_nome'];
        $positions[$key] = ($positions[$key] ?? 0) + 1;
        $item['posicao'] = $positions[$key];
    }
    unset($item);

    View::render('fila/index', [
        'title' => 'Fila unica',
        'itens' => $itens,
    ]);
    exit;
}

http_response_code(404);
View::render('errors/404', ['title' => 'Pagina nao encontrada']);
