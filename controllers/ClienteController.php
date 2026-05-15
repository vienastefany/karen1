<?php
require_once __DIR__ . '/../model/Cliente.php';

class ClienteController{
    private Cliente $model;

    public function __construct(){
        $this->model = new Cliente();
    }

    public function listar(): array{
        return $this->model->listar();
    }

    public function obtener(int $id): ?array{
        return $this->model->buscarPorId($id);
    }

    public function guardar(array $data): array{
        $validacion = $this->validar($data);
        if($validacion !== ''){
            return ['ok' => false, 'mensaje' => $validacion];
        }

        $id = (int)($data['id_cliente'] ?? 0);
        $ok = $id > 0 ? $this->model->actualizar($id, $data) : $this->model->registrar($data);
        return [
            'ok' => $ok,
            'mensaje' => $ok ? 'Cliente guardado correctamente.' : 'No se pudo guardar los datos del cliente.'
        ];
    }

    public function eliminar(int $id): array{
        if($id <= 0){
            return ['ok' => false, 'mensaje' => 'Seleccione un cliente válido.'];
        }

        $ok = $this->model->eliminar($id);
        return [
            'ok' => $ok,
            'mensaje' => $ok ? 'Cliente eliminado correctamente.' : 'No se pudo eliminar el cliente.'
        ];
    }

    public function contar(): int{
        return $this->model->contar();
    }

    private function validar(array $data): string{
        // Validación adaptada al campo único 'nombre' de tu tabla clientes
        if(trim((string)($data['nombre'] ?? '')) === ''){
            return 'El campo nombre completo es obligatorio.';
        }
        if(trim((string)($data['telefono'] ?? '')) === ''){
            return 'El campo teléfono es obligatorio.';
        }
        return '';
    }
}
?>
