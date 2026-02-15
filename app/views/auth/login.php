<?php 
$title = 'Вход для администраторов';
require_once '../app/views/layouts/header.php'; 
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Вход в систему</h4>
                </div>
                <div class="card-body">
                    <?php 
                    $message = Security::getMessage();
                    if ($message): 
                    ?>
                        <div class="alert alert-<?= $message['type'] ?> alert-dismissible fade show">
                            <?= Security::sanitizeOutput($message['text']) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_GET['error']) && $_GET['error'] === 'timeout'): ?>
                        <div class="alert alert-warning alert-dismissible fade show">
                            Сессия истекла. Пожалуйста, войдите снова.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form action="/auth/authenticate" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                        
                        <div class="mb-3">
                            <label for="username" class="form-label">Имя пользователя</label>
                            <input type="text" 
                                   class="form-control" 
                                   id="username" 
                                   name="username" 
                                   required 
                                   autofocus
                                   autocomplete="username">
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">Пароль</label>
                            <input type="password" 
                                   class="form-control" 
                                   id="password" 
                                   name="password" 
                                   required
                                   autocomplete="current-password">
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Войти</button>
                        </div>
                    </form>

                    <hr>
                    
                    <div class="text-center">
                        <a href="/" class="btn btn-link">← Вернуться на главную</a>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-body bg-light">
                    <small class="text-muted">
                        <strong>Тестовый доступ:</strong><br>
                        Логин: admin<br>
                        Пароль: password
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>
