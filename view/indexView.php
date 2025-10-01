<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Форма с поиском</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-info bg-opacity-25 min-vh-100">

<nav class="navbar bg-black shadow-sm px-4">
    <div class="container-fluid justify-content-between">
        <a href="index.php" class="btn btn-light">🏠 Главная</a>
        <form class="d-flex" method="POST">
            <input class="form-control me-2" type="search" name="search" placeholder="Поиск" aria-label="Поиск">
            <button class="btn btn-outline-primary" type="submit">Найти</button>
        </form>
    </div>
</nav>

<div class="container mt-5">
<h1 class="text-center mb-4">Мой блог</h1>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body">
                    <h4 class="card-title mb-4 text-center">Введите данные</h4>

                    <form action="" method="POST">
                        <div class="mb-3">
                            <label for="name" class="form-label">Имя</label>
                            <input type="text" name="name" class="form-control" id="name" placeholder="Введите ваше имя" required>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Текст</label>
                            <textarea name="message" class="form-control" id="message" rows="4" placeholder="Введите сообщение" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Отправить</button>
                    </form>

                    <?php if ($searchResult !== null): ?>
                      <div class="p-3 mb-3 rounded bg-warning-subtle border border-warning">
                        <h3 class="mt-4">Результаты поиска:</h3>
                        <?php if ($searchResult): ?>
                            <ul class="list-group">
                                <?php foreach ($searchResult as $msg): ?>
                                    <li class="list-group-item">
                                        <strong class="text-success">👤 <?= htmlspecialchars($_POST['search']) ?></strong><br>
                                        <span class="text-dark">📝 <?= htmlspecialchars($msg['message']) ?></span><br>
                                        <small class="text-muted">🕒 <?= $msg['created_at'] ?></small>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <div class="alert alert-warning mt-2" role="alert">
                                Пользователь не найден или у него нет сообщений.
                            </div>
                        <?php endif; ?>
                        </div> 
                    <?php else: ?>
                        <h3 class="mt-4">Последние записи:</h3>
                        <ul class="list-group">
                            <?php foreach ($allMessages as $msg): ?>
                                <li class="list-group-item">
                                    <strong class="text-primary">👤 <?= htmlspecialchars($msg['name']) ?></strong><br>
                                    <span class="text-dark">📝 <?= htmlspecialchars($msg['message']) ?></span><br>
                                    <small class="text-muted">🕒 <?= $msg['created_at'] ?></small>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>