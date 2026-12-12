<?php
declare(strict_types=1);
namespace App\Controller;
use App\Http\Request;
use App\Http\Response;
use App\Exception\ValidationException;
use App\Exception\NotFoundException;
use PDO;
final class PlanoController {
    public function __construct(private PDO $pdo) {}
    public function index(): Response {
        return Response::json(['data'=>$this->pdo->query('SELECT * FROM planos ORDER BY nome,id')->fetchAll()]);
    }
    public static function validar(array $dados): array {
        $nome = is_string($dados['nome'] ?? null) ? trim($dados['nome']) : '';
        $vel = filter_var($dados['velocidade'] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1,'max_range'=>10000]]);
        $upload = filter_var($dados['upload'] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1,'max_range'=>10000]]);
        $preco = $dados['mensalidade'] ?? '';
        $status = $dados['status'] ?? '';
        $erros = [];
        if (mb_strlen($nome)<3 || mb_strlen($nome)>80) $erros['nome']='Nome deve ter de 3 a 80 caracteres.';
        if ($upload===false) $erros['upload']='Informe um upload inteiro entre 1 e 10000.';
        if ($vel===false) $erros['velocidade']='Informe uma velocidade inteira entre 1 e 10000.';
        if (!is_scalar($preco) || !preg_match('/^\d{1,6}(\.\d{1,2})?$/D',(string)$preco) || (float)$preco<=0) $erros['mensalidade']='Informe um valor positivo com até duas casas decimais.';
        if (!in_array($status,['ativo','inativo'],true)) $erros['status']='Status inválido.';
        if ($erros) throw new ValidationException($erros);
        return ['nome'=>$nome,'velocidade'=>$vel,'upload'=>$upload,'mensalidade'=>$preco,'status'=>$status];
    }
    public function store(Request $request): Response {
        $dados=self::validar($request->json());
        $this->pdo->prepare('INSERT INTO planos (nome,velocidade,upload,mensalidade,status) VALUES (:nome,:velocidade,:upload,:mensalidade,:status)')->execute($dados);
        return Response::json(['data'=>['id'=>(int)$this->pdo->lastInsertId()]+$dados],201);
    }
    public function update(Request $request,int $id): Response {
        $dados=self::validar($request->json());
        $stmt=$this->pdo->prepare('UPDATE planos SET nome=:nome,velocidade=:velocidade,upload=:upload,mensalidade=:mensalidade,status=:status WHERE id=:id');
        $stmt->execute($dados+['id'=>$id]);
        if (!$stmt->rowCount()) throw new NotFoundException('Plano não encontrado.');
        return Response::json(['data'=>['id'=>$id]+$dados]);
    }
    public function destroy(int $id): Response {
        $stmt=$this->pdo->prepare('DELETE FROM planos WHERE id=:id');
        $stmt->execute(['id'=>$id]);
        if (!$stmt->rowCount()) throw new NotFoundException('Plano não encontrado.');
        return Response::noContent();
    }
}
