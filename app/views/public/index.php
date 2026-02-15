<?php 
$title = 'Поиск книг';
require_once '../app/views/layouts/header.php'; 
?>

<div class="container mt-5">
    <?php if (isset($_GET['message']) && $_GET['message'] === 'logged_out'): ?>
        <div class="alert alert-success alert-dismissible fade show">
            Вы успешно вышли из системы
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Поиск книг в библиотеке</h4>
                </div>
                <div class="card-body">
                    <form id="searchForm">
                        <div class="input-group mb-3">
                            <input type="text" 
                                   id="searchInput" 
                                   class="form-control form-control-lg" 
                                   placeholder="Введите название книги или автора..." 
                                   autofocus>
                            <button class="btn btn-primary btn-lg" type="submit">
                                Искать
                            </button>
                        </div>
                    </form>
                    
                    <div id="results"></div>
                    
                    <div class="text-muted mt-3">
                        <small>Подсказка: введите хотя бы 2 символа для поиска</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>
