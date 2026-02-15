<?php 
$title = 'Панель управления';
require_once '../app/views/layouts/header.php'; 
?>

<div class="container-fluid mt-4">
    <?php 
    $message = Security::getMessage();
    if ($message): 
    ?>
        <div class="alert alert-<?= $message['type'] ?> alert-dismissible fade show">
            <?= Security::sanitizeOutput($message['text']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- Авторы -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Авторы (<?= count($authors) ?>)</h5>
                </div>
                <div class="card-body">
                    <form action="/admin/author/add" method="POST" class="mb-3">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                        <div class="input-group">
                            <input type="text" 
                                   name="name" 
                                   class="form-control" 
                                   placeholder="Имя автора" 
                                   required
                                   minlength="2"
                                   maxlength="255">
                            <button type="submit" class="btn btn-success">Добавить</button>
                        </div>
                    </form>
                    
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th width="60">ID</th>
                                    <th>Имя</th>
                                    <th width="120">Действия</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($authors as $author): ?>
                                <tr>
                                    <td><?= $author['id'] ?></td>
                                    <td><?= Security::sanitizeOutput($author['name']) ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-warning" 
                                                onclick="editAuthor(<?= $author['id'] ?>, '<?= htmlspecialchars($author['name'], ENT_QUOTES) ?>')"
                                                title="Редактировать">
                                            Ред.
                                        </button>
                                        <form action="/admin/author/delete" method="POST" style="display:inline;">
                                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                            <input type="hidden" name="id" value="<?= $author['id'] ?>">
                                            <button type="submit" 
                                                    class="btn btn-sm btn-danger" 
                                                    onclick="return confirm('Удалить автора &quot;<?= htmlspecialchars($author['name']) ?>&quot;?')"
                                                    title="Удалить">
                                                Удал.
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if (empty($authors)): ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Авторы не найдены</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Книги -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Книги (<?= count($books) ?>)</h5>
                </div>
                <div class="card-body">
                    <form action="/admin/book/add" method="POST" class="mb-3">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                        <div class="row g-2">
                            <div class="col-md-5">
                                <input type="text" 
                                       name="title" 
                                       class="form-control" 
                                       placeholder="Название книги" 
                                       required
                                       minlength="1"
                                       maxlength="500">
                            </div>
                            <div class="col-md-5">
                                <select name="author_id" class="form-control" required>
                                    <option value="">Выберите автора</option>
                                    <?php foreach ($authors as $author): ?>
                                    <option value="<?= $author['id'] ?>"><?= Security::sanitizeOutput($author['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-success w-100">Добавить</button>
                            </div>
                        </div>
                    </form>
                    
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th width="60">ID</th>
                                    <th>Название</th>
                                    <th>Автор</th>
                                    <th width="100">Читателей</th>
                                    <th width="150">Действия</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($books as $book): ?>
                                <tr>
                                    <td><?= $book['id'] ?></td>
                                    <td><?= Security::sanitizeOutput($book['title']) ?></td>
                                    <td><?= Security::sanitizeOutput($book['author_name']) ?></td>
                                    <td>
                                        <span class="badge bg-primary" title="Количество прочтений">
                                            <?= $book['readers_count'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-warning" 
                                                onclick="editBook(<?= $book['id'] ?>, '<?= htmlspecialchars($book['title'], ENT_QUOTES) ?>', <?= $book['author_id'] ?>)"
                                                title="Редактировать">
                                            Ред.
                                        </button>
                                        <form action="/admin/book/delete" method="POST" style="display:inline;">
                                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                            <input type="hidden" name="id" value="<?= $book['id'] ?>">
                                            <button type="submit" 
                                                    class="btn btn-sm btn-danger" 
                                                    onclick="return confirm('Удалить книгу &quot;<?= htmlspecialchars($book['title']) ?>&quot;?')"
                                                    title="Удалить">
                                                Удал.
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if (empty($books)): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Книги не найдены</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Модальное окно для редактирования автора -->
<div class="modal fade" id="editAuthorModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Редактировать автора</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="/admin/author/update" method="POST">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                <div class="modal-body">
                    <input type="hidden" name="id" id="editAuthorId">
                    <div class="mb-3">
                        <label class="form-label">Имя автора</label>
                        <input type="text" 
                               name="name" 
                               id="editAuthorName" 
                               class="form-control" 
                               required
                               minlength="2"
                               maxlength="255">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                    <button type="submit" class="btn btn-primary">Сохранить</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Модальное окно для редактирования книги -->
<div class="modal fade" id="editBookModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Редактировать книгу</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="/admin/book/update" method="POST">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                <div class="modal-body">
                    <input type="hidden" name="id" id="editBookId">
                    <div class="mb-3">
                        <label class="form-label">Название</label>
                        <input type="text" 
                               name="title" 
                               id="editBookTitle" 
                               class="form-control" 
                               required
                               minlength="1"
                               maxlength="500">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Автор</label>
                        <select name="author_id" id="editBookAuthor" class="form-control" required>
                            <?php foreach ($authors as $author): ?>
                            <option value="<?= $author['id'] ?>"><?= Security::sanitizeOutput($author['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                    <button type="submit" class="btn btn-primary">Сохранить</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editAuthor(id, name) {
    document.getElementById('editAuthorId').value = id;
    document.getElementById('editAuthorName').value = name;
    new bootstrap.Modal(document.getElementById('editAuthorModal')).show();
}

function editBook(id, title, authorId) {
    document.getElementById('editBookId').value = id;
    document.getElementById('editBookTitle').value = title;
    document.getElementById('editBookAuthor').value = authorId;
    new bootstrap.Modal(document.getElementById('editBookModal')).show();
}
</script>

<?php require_once '../app/views/layouts/footer.php'; ?>
