<?php 
require_once '../includes/auth_check.php';

// Verificar se é admin do sistema
if (!hasRole('system_admin') && !hasRole('admin')) {
    header('Location: dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Usuários - Sistema PDV</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="users.php">
                                <i class="fas fa-users"></i>
                                Usuários
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="companies.php">
                                <i class="fas fa-building"></i>
                                Empresas
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 main-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Gerenciar Usuários</h1>
                </div>

                <!-- Alert area -->
                <div id="alert-container"></div>


                <!-- Users Section -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5><i class="fas fa-users me-2"></i>Usuários por Empresa</h5>
                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
                                    <i class="fas fa-user-plus"></i> Novo Usuário
                                </button>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="company-filter" class="form-label">Filtrar por Empresa:</label>
                                    <select class="form-select" id="company-filter">
                                        <option value="">Todas as empresas</option>
                                    </select>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover" id="users-table">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Nome</th>
                                                <th>Usuário</th>
                                                <th>E-mail</th>
                                                <th>Empresa</th>
                                                <th>Nível</th>
                                                <th>Status</th>
                                                <th>Ações</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="8" class="text-center">
                                                    <div class="spinner-border text-primary" role="status">
                                                        <span class="visually-hidden">Carregando...</span>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>


    <!-- Add User Modal -->
    <div class="modal fade" id="addUserModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Novo Usuário</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="add-user-form">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="user-company" class="form-label">Empresa *</label>
                            <select class="form-select" id="user-company" name="company_id" required>
                                <option value="">Selecione uma empresa</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="user-full-name" class="form-label">Nome Completo *</label>
                            <input type="text" class="form-control" id="user-full-name" name="full_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="user-username" class="form-label">Nome de Usuário *</label>
                            <input type="text" class="form-control" id="user-username" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="user-email" class="form-label">E-mail</label>
                            <input type="email" class="form-control" id="user-email" name="email">
                        </div>
                        <div class="mb-3">
                            <label for="user-password" class="form-label">Senha *</label>
                            <input type="password" class="form-control" id="user-password" name="password" required>
                        </div>
                        <div class="mb-3">
                            <label for="user-role" class="form-label">Nível de Acesso *</label>
                            <select class="form-select" id="user-role" name="role" required>
                                <option value="">Selecione o nível</option>
                                <option value="company_admin">Administrador da Empresa</option>
                                <option value="company_operator">Operador da Empresa</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Salvar Usuário</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="../assets/js/config.js"></script>
    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/users.js"></script>

</body>
</html>