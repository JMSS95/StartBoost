<?php
// Verificar se é contabilista
if (!isset($_SESSION['contabilista']) || !$_SESSION['contabilista']) {
    return; // No mostrar se no for contabilista
}

require_once __DIR__ . '/../../config/connection.php';

// Obtém o ID do utilizador atualmente autenticado (contabilista)
$user_id = $_SESSION['user_id'] ?? null;

// Inicializa variáveis
$empresas = []; // Lista de empresas acessíveis
$empresaAtual = ['nome' => 'Sem Empresa', 'id' => null]; // Valor padrão caso não haja empresa selecionada

// Só prossegue se o utilizador estiver autenticado
if ($user_id) {

    // Neste exemplo, o contabilista tem acesso a TODAS as empresas.
    // Em versões futuras, poderia-se limitar por empresa associada ao user_id.

    $query = $conn->prepare("
        SELECT id, nome_empresa, nif_empresa
        FROM empresas
        ORDER BY nome_empresa
    ");
    $query->execute();
    $result = $query->get_result();

    // Converte o resultado em array associativo
    while($row = $result->fetch_assoc()) {
        $empresas[] = $row;
    }

    // Verifica se há uma empresa atualmente selecionada na sessão
    if (isset($_SESSION['empresa_id'])) {
        // Se existir, tenta encontrá-la na lista de empresas obtidas
        foreach ($empresas as $emp) {
            if ($emp['id'] == $_SESSION['empresa_id']) {
                // Define a empresa atual com base na sessão
                $empresaAtual = [
                    'nome' => $emp['nome_empresa'],
                    'id' => $emp['id']
                ];
                break;
            }
        }
    }

    // Caso não haja empresa selecionada na sessão:
    // define automaticamente a primeira da lista como padrão
    elseif (count($empresas) > 0) {
        $empresaAtual = [
            'nome' => $empresas[0]['nome_empresa'],
            'id' => $empresas[0]['id']
        ];

        // Atualiza a sessão com a empresa padrão
        $_SESSION['empresa_id'] = $empresas[0]['id'];
        $_SESSION['nome_empresa'] = $empresas[0]['nome_empresa'];
    }
}
?>

<link rel="stylesheet" href="assets/css/components/empresa-selector.css?v=1.0">

<div class="nav-item dropdown" id="empresa-selector-container">
  <a href="#" class="nav-link d-flex align-items-center" data-bs-toggle="dropdown" aria-label="Selecionar empresa" aria-expanded="false">
    <span class="avatar avatar-sm avatar-empresa-selector">
      <?php echo strtoupper(substr($empresaAtual['nome'], 0, 1)); ?>
    </span>
    <div class="d-none d-md-block ps-2">
      <div class="small text-muted">Empresa</div>
      <div class="fw-bold" id="empresa-nome-display"><?php echo htmlspecialchars($empresaAtual['nome']); ?></div>
    </div>
    <i class="ti ti-chevron-down ms-2"></i>
  </a>

  <div class="dropdown-menu empresa-selector-dropdown">
    <div class="dropdown-header">
      <strong>Selecionar Empresa</strong>
      <small class="text-muted"><?php echo count($empresas); ?> empresa<?php echo count($empresas) > 1 ? 's' : ''; ?> disponvel<?php echo count($empresas) > 1 ? 'eis' : ''; ?></small>
    </div>

    <?php if (count($empresas) > 0) : ?>
        <?php foreach ($empresas as $empresa) : ?>
        <a href="#"
           class="dropdown-item empresa-option <?php echo $empresa['id'] == $empresaAtual['id'] ? 'active' : ''; ?>"
           data-empresa-id="<?php echo $empresa['id']; ?>"
           data-empresa-nome="<?php echo htmlspecialchars($empresa['nome_empresa']); ?>">
          <div class="d-flex align-items-center">
            <span class="avatar avatar-sm avatar-empresa-selector me-2">
              <?php echo strtoupper(substr($empresa['nome_empresa'], 0, 1)); ?>
            </span>
            <div class="flex-fill">
              <div class="fw-semibold"><?php echo htmlspecialchars($empresa['nome_empresa']); ?></div>
              <div class="text-muted small">NIF: <?php echo $empresa['nif_empresa']; ?></div>
            </div>
            <?php if ($empresa['id'] == $empresaAtual['id']) : ?>
              <i class="ti ti-circle text-green"></i>
            <?php endif; ?>
          </div>
        </a>
        <?php endforeach; ?>
    <?php else : ?>
      <div class="dropdown-item text-muted disabled">
        <i class="ti ti-circle me-2"></i>
        Nenhuma empresa associada
      </div>
    <?php endif; ?>
  </div>
</div>
