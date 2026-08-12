<?php

    class AlertaControler {

        private PDO $pdo;

        public function __construct(PDO $pdo) {
            $this->pdo = $pdo;
        }

        public function listar(): void {

        $stmt = $this->pdo->query("SELECT * FROM alertas ORDER BY criado_em DESC");
        $alertas = $stmt->fetchAll();
        echo json_encode(['sucesso' => true, 'dados' => $alertas]);
            
        }
        
        public function criar(): void {

            $body = json_decode(file_get_contents('php://input'), true) ?? [];

            $rawCodigo = $body['codigo_ativo'] ?? $body['ticker'] ?? [];
            $rawPreco = $body['preco_alvo'] ?? $body['preco'] ?? [];
            $rawTipo = $body['tipo'] ?? $body['tipo'] ?? 'COMPRA';

            if (empty($rawCodigo) || empty($rawPreco) || empty($rawTipo)) {
                http_response_code(400);
                echo json_encode([
                    'sucesso' => false, 
                    'mensagem' => 'Preencha o código ativo e o preço alvo válido'
                ]);
                return;
            }

            $codigoAtivo = strtoupper(trim($rawCodigo));
            $precoAlvo = (float)$rawPreco;
            $tipoAlerta = strtoupper(trim($rawTipo));

            if (!in_array($tipoAlerta, ['COMPRA', 'VENDA'])) {
                $tipoAlerta = 'COMPRA';
            }

            $sql = "INSERT INTO alertas (codigo_ativo, preco_alvo, tipo) VALUES (:codigo_ativo, :preco_alvo, :tipo_alerta, 'PENDENTE')";

            try {

                $stmt = $this->pdo->prepare($sql);
                $sucesso = $stmt->execute([
                    ':codigo_ativo' => $codigoAtivo,
                    ':preco_alvo' => $precoAlvo,
                    ':tipo_alerta' => $tipoAlerta
                ]);

                if ($sucesso) {
                    http_response_code(201);
                    echo json_encode([
                        'sucesso' => true,
                        'mensagem' => 'Alerta cadastrado com sucesso',
                        'id' => $this->pdo->lastInsertId()
                    ]);
                } else {
                    http_response_code(500);
                    echo json_encode([
                        'sucesso' => false,
                        'mensagem' => 'Erro ao salvar o alerta'
                    ]);

            }} catch (\PDOException $e) {
                http_response_code(500);
                echo json_encode([
                    'sucesso' => false,
                    'mensagem' => 'Erro no banco de dados' . $e->getMessage(),
                ]);

                }

            }   

        public function deletar(int $id): void {
            if ($id <= 0) {
                http_response_code(400);
                echo json_encode([
                    'sucesso' => false,
                    'mensagem' => 'ID de alerta inválido'
                ]);
                return;
            }

            try {
                $stmt = $this->pdo->prepare("DELETE FROM alertas WHERE id = :id");
                $stmt->execute([':id' => $id]);

                if ($stmt->rowCount() > 0) {
                    echo json_encode([
                        'sucesso' => true,
                        'mensagem' => 'Alerta removido com sucesso'
                    ]);
                } else {
                    http_response_code(404);
                    echo json_encode([
                        'sucesso' => false,
                        'mensagem' => 'Alerta não encontrado'
                    ]);
                }
            } catch (\PDOException $e) {
                http_response_code(500);
                echo json_encode([
                    'sucesso' => false,
                    'mensagem' => 'Erro ao excluir o alerta: ' . $e->getMessage()
                ]);
            }
        }

        }

?>