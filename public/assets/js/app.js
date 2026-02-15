document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.getElementById('searchForm');
    const searchInput = document.getElementById('searchInput');
    const resultsDiv = document.getElementById('results');

    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            performSearch();
        });

        // Поиск при вводе (с задержкой)
        let searchTimeout;
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                if (searchInput.value.length >= 2) {
                    performSearch();
                } else if (searchInput.value.length === 0) {
                    resultsDiv.innerHTML = '';
                }
            }, 300);
        });
    }

    function performSearch() {
        const query = searchInput.value.trim();

        if (query.length < 2) {
            resultsDiv.innerHTML = '<div class="alert alert-warning">Введите минимум 2 символа</div>';
            return;
        }

        resultsDiv.innerHTML = '<div class="text-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Загрузка...</span></div></div>';

        const xhr = new XMLHttpRequest();
        xhr.open('POST', '/search', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4) {
                if (xhr.status === 200) {
                    try {
                        const data = JSON.parse(xhr.responseText);
                        if (data.success) {
                            displayResults(data.books, data.count);
                        } else {
                            resultsDiv.innerHTML = '<div class="alert alert-danger">' + data.message + '</div>';
                        }
                    } catch (e) {
                        console.error('Ошибка парсинга JSON:', e);
                        resultsDiv.innerHTML = '<div class="alert alert-danger">Ошибка обработки ответа от сервера</div>';
                    }
                } else {
                    console.error('Ошибка HTTP:', xhr.status);
                    resultsDiv.innerHTML = '<div class="alert alert-danger">Произошла ошибка при поиске (код: ' + xhr.status + ')</div>';
                }
            }
        };

        xhr.onerror = function() {
            console.error('Ошибка сети');
            resultsDiv.innerHTML = '<div class="alert alert-danger">Ошибка сети. Проверьте подключение к интернету</div>';
        };

        xhr.ontimeout = function() {
            console.error('Таймаут запроса');
            resultsDiv.innerHTML = '<div class="alert alert-danger">Время ожидания ответа от сервера истекло</div>';
        };

        xhr.timeout = 10000;
        xhr.send('query=' + encodeURIComponent(query));
    }

    function displayResults(books, count) {
        if (count === 0) {
            resultsDiv.innerHTML = '<div class="alert alert-info">Книги не найдены</div>';
            return;
        }

        let html = '<div class="alert alert-success">Найдено книг: ' + count + '</div>';
        html += '<div class="list-group">';

        books.forEach(book => {
            html += `
                <div class="list-group-item list-group-item-action">
                    <div class="d-flex w-100 justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <h5 class="mb-1">${escapeHtml(book.title)}</h5>
                            <p class="mb-1"><strong>Автор:</strong> ${escapeHtml(book.author_name)}</p>
                            <small class="text-muted">Добавлено: ${formatDate(book.created_at)}</small>
                        </div>
                        <div class="text-end ms-3">
                            <span class="badge bg-primary">
                                <i class="bi bi-book"></i> ${book.readers_count} Читателей
                            </span>
                        </div>
                    </div>
                </div>
            `;
        });

        html += '</div>';
        resultsDiv.innerHTML = html;
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('ru-RU', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    }
});
