<?php 
require_once '../includes/auth_check.php'; 
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil - Sistema PDV</title>
    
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
                        <?php if ($_SESSION['role'] !== 'company_operator'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="fas fa-tachometer-alt"></i>
                                Dashboard
                            </a>
                        </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link" href="pdv.php">
                                <i class="fas fa-cash-register"></i>
                                PDV
                            </a>
                        </li>
                        <?php if ($_SESSION['role'] !== 'company_operator'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="products.php">
                                <i class="fas fa-box"></i>
                                Produtos
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="reports.php">
                                <i class="fas fa-chart-bar"></i>
                                Relatórios
                            </a>
                        </li>
                        <?php endif; ?>
                        <?php if ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'system_admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="users.php">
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
                        <?php endif; ?>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 main-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Meu Perfil</h1>
                </div>

                <div class="row">
                    <div class="col-lg-8">
                        <!-- Profile Information -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5><i class="fas fa-user me-2"></i>Informações do Perfil</h5>
                            </div>
                            <div class="card-body">
                                <form id="profile-form">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="full-name" class="form-label">Nome Completo *</label>
                                                <input type="text" class="form-control" id="full-name" name="full_name" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="username" class="form-label">Nome de Usuário *</label>
                                                <input type="text" class="form-control" id="username" name="username" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="email" class="form-label">Email *</label>
                                                <input type="email" class="form-control" id="email" name="email" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="company-name" class="form-label">Empresa</label>
                                                <input type="text" class="form-control" id="company-name" name="company_name" readonly>
                                                <small class="form-text text-muted">Somente administradores podem alterar a empresa</small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="role" class="form-label">Nível de Acesso</label>
                                                <input type="text" class="form-control" id="role" name="role" readonly>
                                                <small class="form-text text-muted">Somente administradores podem alterar o nível de acesso</small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <button type="submit" class="btn btn-primary me-2">
                                            <i class="fas fa-save me-2"></i>Salvar Alterações
                                        </button>
                                        <button type="button" class="btn btn-secondary" onclick="loadProfileData()">
                                            <i class="fas fa-undo me-2"></i>Cancelar
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Change Password -->
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="fas fa-key me-2"></i>Alterar Senha</h5>
                            </div>
                            <div class="card-body">
                                <form id="password-form">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="current-password" class="form-label">Senha Atual *</label>
                                                <input type="password" class="form-control" id="current-password" name="current_password" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="new-password" class="form-label">Nova Senha *</label>
                                                <input type="password" class="form-control" id="new-password" name="new_password" required minlength="6">
                                                <small class="form-text text-muted">Mínimo de 6 caracteres</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="confirm-password" class="form-label">Confirmar Nova Senha *</label>
                                                <input type="password" class="form-control" id="confirm-password" name="confirm_password" required minlength="6">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <button type="submit" class="btn btn-warning me-2">
                                            <i class="fas fa-key me-2"></i>Alterar Senha
                                        </button>
                                        <button type="reset" class="btn btn-secondary">
                                            <i class="fas fa-times me-2"></i>Limpar
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <!-- Account Summary -->
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="fas fa-info-circle me-2"></i>Resumo da Conta</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <strong>Último Acesso:</strong>
                                    <br>
                                    <span id="last-login" class="text-muted">Carregando...</span>
                                </div>
                                <div class="mb-3">
                                    <strong>Conta Criada em:</strong>
                                    <br>
                                    <span id="created-at" class="text-muted">Carregando...</span>
                                </div>
                                <div class="mb-3">
                                    <strong>Status da Conta:</strong>
                                    <br>
                                    <span class="badge bg-success">Ativa</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="../assets/js/config.js"></script>
    <script src="../assets/js/main.js"></script>
    
    <script>
    let currentUserData = null;

    // Load profile data on page load
    document.addEventListener('DOMContentLoaded', function() {
        loadProfileData();
    });

    async function loadProfileData() {
        try {
            const response = await fetch(apiUrl('profile.php'));
            const data = await response.json();

            if (data.success) {
                currentUserData = data.data;
                populateProfileForm(data.data);
            } else {
                pdvSystem.showAlert('danger', data.message);
            }
        } catch (error) {
            console.error('Error loading profile:', error);
            pdvSystem.showAlert('danger', 'Erro ao carregar perfil');
        }
    }

    function populateProfileForm(userData) {
        document.getElementById('full-name').value = userData.full_name || '';
        document.getElementById('username').value = userData.username || '';
        document.getElementById('email').value = userData.email || '';
        document.getElementById('company-name').value = userData.company_name || 'Não especificada';
        
        // Format role display
        let roleDisplay = '';
        switch(userData.role) {
            case 'system_admin':
                roleDisplay = 'Administrador do Sistema';
                break;
            case 'admin':
                roleDisplay = 'Administrador';
                break;
            case 'company_admin':
                roleDisplay = 'Administrador da Empresa';
                break;
            case 'company_operator':
                roleDisplay = 'Operador da Empresa';
                break;
            default:
                roleDisplay = userData.role;
        }
        document.getElementById('role').value = roleDisplay;

        // Update account summary
        if (userData.last_login) {
            document.getElementById('last-login').textContent = new Date(userData.last_login).toLocaleString('pt-BR');
        }
        if (userData.created_at) {
            document.getElementById('created-at').textContent = new Date(userData.created_at).toLocaleDateString('pt-BR');
        }
    }

    // Handle profile form submission
    document.getElementById('profile-form').addEventListener('submit', async function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const profileData = {
            full_name: formData.get('full_name'),
            username: formData.get('username'),
            email: formData.get('email')
        };

        try {
            const response = await fetch(apiUrl('profile.php'), {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(profileData)
            });

            const result = await response.json();

            if (result.success) {
                pdvSystem.showAlert('success', 'Perfil atualizado com sucesso!');
                loadProfileData(); // Reload data
            } else {
                pdvSystem.showAlert('danger', result.message);
            }
        } catch (error) {
            console.error('Error updating profile:', error);
            pdvSystem.showAlert('danger', 'Erro ao atualizar perfil');
        }
    });

    // Handle password form submission
    document.getElementById('password-form').addEventListener('submit', async function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const newPassword = formData.get('new_password');
        const confirmPassword = formData.get('confirm_password');

        if (newPassword !== confirmPassword) {
            pdvSystem.showAlert('danger', 'As senhas não coincidem');
            return;
        }

        const passwordData = {
            current_password: formData.get('current_password'),
            new_password: newPassword
        };

        try {
            const response = await fetch(apiUrl('profile.php?action=change_password'), {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(passwordData)
            });

            const result = await response.json();

            if (result.success) {
                pdvSystem.showAlert('success', 'Senha alterada com sucesso!');
                this.reset(); // Clear password form
            } else {
                pdvSystem.showAlert('danger', result.message);
            }
        } catch (error) {
            console.error('Error changing password:', error);
            pdvSystem.showAlert('danger', 'Erro ao alterar senha');
        }
    });
    </script>
</body>
</html>