<?php
namespace App\Core;

use App\Models\Book;
use App\Models\Transaction;

class App
{
    protected $session;
    protected $routes = [];
    protected $pdo;
    protected $bookModel;
    protected $transactionModel;

    public function __construct($pdo)
    {
        file_put_contents(\DEBUG_LOG, date('Y-m-d H:i:s') . " APP CONSTRUCT\n", FILE_APPEND);
        $this->pdo = $pdo;
        $this->session = new Session();
        $this->bookModel = new Book($pdo);
        $this->transactionModel = new Transaction($pdo);
        $this->loadRoutes();
    }

    public function run()
    {
        file_put_contents(\DEBUG_LOG, date('Y-m-d H:i:s') . " APP RUN\n", FILE_APPEND);
        $method = $_SERVER['REQUEST_METHOD'];
        $request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $request_uri = trim($request_uri, '/');
        file_put_contents(\DEBUG_LOG, date('Y-m-d H:i:s') . " URI: '$request_uri', METHOD: $method\n", FILE_APPEND);

        // POST-обработка
        if ($method === 'POST') {
            if ($request_uri === 'login') {
                $this->handleLoginPost();
                return;
            } elseif ($request_uri === 'register') {
                $this->handleRegisterPost();
                return;
            } elseif ($request_uri === 'rent') {
                $this->handleRentPost();
                return;
            }
        }

        // GET-маршруты
        if (empty($request_uri)) {
            $this->renderHome();
            return;
        }

        // Маршрут для отдельной книги: /book/123
        if (preg_match('#^book/(\d+)$#', $request_uri, $matches)) {
            $this->renderBook($matches[1]);
            return;
        }

        $methodHandler = $this->getRouteHandler($request_uri);
        if ($methodHandler) {
            $this->$methodHandler();
        } else {
            $this->render404();
        }
    }

    protected function loadRoutes()
    {
        $this->routes = [
            '' => 'renderHome',
            'about' => 'renderAbout',
            'contact' => 'renderContact',
            'catalog' => 'renderCatalog',
            'login' => 'renderLogin',
            'register' => 'renderRegister',
            'profile' => 'renderProfile',
            'logout' => 'renderLogout',
        ];
    }

    protected function getRouteHandler($uri)
    {
        $path = explode('?', $uri)[0];
        $path = explode('/', $path)[0];
        return $this->routes[$path] ?? null;
    }

    // ================= МЕТОДЫ РЕНДЕРИНГА =================

    protected function renderHome()
    {
        file_put_contents(\DEBUG_LOG, date('Y-m-d H:i:s') . " RENDER HOME\n", FILE_APPEND);
        $this->renderView('home', [
            'title' => 'Главная страница',
            'content' => 'Добро пожаловать на наш сайт!'
        ]);
    }

    protected function renderAbout()
    {
        $this->renderView('about', [
            'title' => 'О нас',
            'content' => 'Информация о нашей компании.'
        ]);
    }

    protected function renderContact()
    {
        $this->renderView('contact', [
            'title' => 'Контакты',
            'content' => 'Наши контактные данные.'
        ]);
    }

    protected function renderCatalog()
    {
        $sort = $_GET['sort'] ?? 'title';
        $books = $this->bookModel->getAll($sort);
        $this->renderView('catalog', [
            'title' => 'Каталог книг',
            'books' => $books,
            'current_sort' => $sort
        ]);
    }

    protected function renderBook($id)
    {
        $book = $this->bookModel->getById($id);
        if (!$book) {
            $this->render404();
            return;
        }
        $this->renderView('book', [
            'title' => $book['title'],
            'book' => $book
        ]);
    }

    protected function renderLogin()
    {
        $this->renderView('login', [
            'title' => 'Вход',
            'content' => 'Введите свои данные'
        ]);
    }

    protected function renderRegister()
    {
        $this->renderView('register', [
            'title' => 'Регистрация',
            'content' => 'Создайте аккаунт'
        ]);
    }

    protected function renderProfile()
    {
         if (!isset($_SESSION['user_id'])) {
        header('Location: /login');
        exit;
        }
        // Получаем транзакции пользователя с названиями книг
        $stmt = $this->pdo->prepare("
            SELECT t.*, b.title as book_title 
            FROM transactions t 
            LEFT JOIN books b ON t.book_id = b.id 
            WHERE t.user_id = ? 
            ORDER BY t.created_at DESC
        ");
        $stmt->execute([$_SESSION['user_id']]);
        $transactions = $stmt->fetchAll();

        $this->renderView('profile', [
            'title' => 'Мой профиль',
            'transactions' => $transactions
        ]);
    }

    protected function renderLogout()
    {
        session_destroy();
        header('Location: /');
        exit;
    }

    protected function render404()
    {
        http_response_code(404);
        $this->renderView('404', [
            'title' => 'Страница не найдена',
            'content' => 'Запрошенная страница не существует.'
        ]);
    }

    // ================= ОБРАБОТКА POST =================

    protected function handleLoginPost()
    {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        if (empty($username) || empty($password)) {
            $this->renderView('login', ['title' => 'Вход', 'content' => '', 'error' => 'Заполните все поля']);
            return;
        }
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_role'] = $user['role'];
            header('Location: /');
            exit;
        } else {
            $this->renderView('login', ['title' => 'Вход', 'content' => '', 'error' => 'Неверные данные']);
        }
    }

    protected function handleRegisterPost()
    {
        $username = $_POST['username'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if (empty($username) || empty($email) || empty($password) || empty($confirm)) {
            $this->renderView('register', ['title' => 'Регистрация', 'content' => '', 'error' => 'Заполните все поля']);
            return;
        }
        if ($password !== $confirm) {
            $this->renderView('register', ['title' => 'Регистрация', 'content' => '', 'error' => 'Пароли не совпадают']);
            return;
        }
        $stmt = $this->pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            $this->renderView('register', ['title' => 'Регистрация', 'content' => '', 'error' => 'Имя или email уже заняты']);
            return;
        }
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $insert = $this->pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'user')");
        if ($insert->execute([$username, $email, $hash])) {
            $userId = $this->pdo->lastInsertId();
            $_SESSION['user_id'] = $userId;
            $_SESSION['user_role'] = 'user';
            header('Location: /');
            exit;
        } else {
            $this->renderView('register', ['title' => 'Регистрация', 'content' => '', 'error' => 'Ошибка БД']);
        }
    }

    protected function handleRentPost()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        $book_id = $_POST['book_id'] ?? 0;
        $type = $_POST['type'] ?? ''; // purchase или rent
        $duration = $_POST['duration'] ?? null;

        $book = $this->bookModel->getById($book_id);
        if (!$book || !$book['available']) {
            $this->renderView('error', ['title' => 'Ошибка', 'content' => 'Книга недоступна']);
            return;
        }

        if ($type === 'purchase') {
            $amount = $book['price'];
            $duration = null;
        } elseif ($type === 'rent') {
            if (!in_array($duration, ['2weeks', 'month', '3months'])) {
                $this->renderView('error', ['title' => 'Ошибка', 'content' => 'Неверный срок аренды']);
                return;
            }
            $amount = $book['rent_price_' . $duration];
        } else {
            $this->renderView('error', ['title' => 'Ошибка', 'content' => 'Неверный тип операции']);
            return;
        }

        $success = $this->transactionModel->create($_SESSION['user_id'], $book_id, $type, $duration, $amount);
        if ($success) {
            header('Location: /profile');
            exit;
        } else {
            $this->renderView('error', ['title' => 'Ошибка', 'content' => 'Не удалось оформить операцию']);
        }
    }

    // ================= ОСТАЛЬНЫЕ МЕТОДЫ =================

    protected function renderView($view, $data = [])
    {
        file_put_contents(\DEBUG_LOG, date('Y-m-d H:i:s') . " RENDER VIEW: $view\n", FILE_APPEND);
        extract($data);
        
        // Начинаем буферизацию вывода, чтобы перехватить содержимое представления
        ob_start();
        $view_file = APP_PATH . "/views/{$view}.php";
        if (file_exists($view_file)) {
            require $view_file;
        } else {
            // Если файл представления не найден, используем простой вывод
            echo "<h1>" . htmlspecialchars($title ?? 'Страница') . "</h1>";
            echo "<p>" . htmlspecialchars($content ?? '') . "</p>";
        }
        $content = ob_get_clean(); // сохраняем вывод представления в переменную
        
        // Теперь подключаем layout, в котором будет доступна переменная $content
        $layout_file = APP_PATH . "/views/layout.php";
        if (file_exists($layout_file)) {
            require $layout_file;
        } else {
            // Если layout не найден, просто выводим контент (запасной вариант)
            echo $content;
        }
    }

    protected function renderSimpleView($title, $content)
    {
        ?>
        <!DOCTYPE html>
        <html lang="ru">
        <head>
            <meta charset="UTF-8">
            <title><?= htmlspecialchars($title) ?> | Book Project</title>
            <link rel="stylesheet" href="/css/style.css">
        </head>
        <body>
            <header>
                <nav>
                    <a href="/">Главная</a>
                    <a href="/catalog">Каталог</a>
                    <a href="/about">О нас</a>
                    <a href="/contact">Контакты</a>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="/profile">Профиль</a>
                        <a href="/logout">Выход</a>
                    <?php else: ?>
                        <a href="/login">Вход</a>
                        <a href="/register">Регистрация</a>
                    <?php endif; ?>
                </nav>
            </header>
            <main>
                <h1><?= htmlspecialchars($title) ?></h1>
                <div><?= $content ?></div>
            </main>
            <footer>
                <p>&copy; <?= date('Y') ?> Book Project</p>
            </footer>
        </body>
        </html>
        <?php
    }
}