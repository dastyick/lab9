# Лабораторная работа №8 — Персональный сайт на MVC

Реструктуризация персонального сайта на основе шаблона MVC (PHP + Vue.js).

## Технологии

- **Backend**: PHP 8.2 (самописный MVC без готовых фреймворков)
- **Frontend**: Vue 3 + Vue Router + Pinia
- **Стили**: TailwindCSS
- **Контейнеризация**: Docker (Nginx + PHP-FPM)

## Структура проекта

```
Lab8/
├── backend/                 # PHP MVC Backend
│   ├── core/               # Ядро MVC
│   │   ├── Controller.php  # Базовый контроллер
│   │   └── Router.php      # Маршрутизатор
│   ├── models/             # Модели данных
│   │   ├── PhotoModel.php      # Фотоальбом (константы + циклы)
│   │   ├── InterestModel.php   # Интересы (константы + циклы)
│   │   ├── ContactModel.php    # Контактная форма
│   │   └── TestModel.php       # Тестирование
│   ├── controllers/        # Контроллеры
│   │   ├── AlbumController.php
│   │   ├── InterestsController.php
│   │   ├── ContactController.php
│   │   └── TestController.php
│   ├── validators/         # Валидация форм
│   │   ├── FormValidation.php          # Базовый класс валидации
│   │   ├── CustomFormValidation.php    # Специализированная валидация
│   │   └── ResultsVerification.php     # Проверка правильности ответов
│   ├── .htaccess
│   └── index.php           # Точка входа
├── frontend/               # Vue.js Frontend
│   ├── src/
│   │   ├── views/         # Страницы
│   │   ├── stores/        # Pinia хранилища
│   │   ├── router/        # Маршрутизация
│   │   └── assets/        # Стили и изображения
│   ├── public/            # Статические файлы
│   ├── package.json
│   └── vite.config.js
├── docker/                 # Docker конфигурация
│   ├── nginx/
│   │   └── default.conf
│   └── php/
│       └── Dockerfile
├── docker-compose.yml
├── .dockerignore
└── README.md
```

## Запуск

### Требования

- [Docker](https://www.docker.com/products/docker-desktop/)
- [Node.js](https://nodejs.org/) (для сборки frontend)

### 1. Сборка frontend

```bash
cd frontend
npm install
npm run build
```

### 2. Запуск Docker

```bash
docker compose up -d
```

### 3. Открыть браузер

- **Frontend**: http://localhost:8080
- **Backend API**: http://localhost:8080/backend/

### 4. Остановка

```bash
docker compose down
```

## API Endpoints

| Метод | Путь | Описание |
|-------|------|----------|
| `GET` | `/backend/album/photos` | Получить список фотографий |
| `GET` | `/backend/interests/categories` | Получить категории интересов |
| `POST` | `/backend/contact/send` | Отправить контактную форму |
| `POST` | `/backend/test/check` | Проверить ответы на тест |

## Задание

### Реализовано

1. **MVC архитектура** — самописная, без готовых решений
2. **Фотоальбом** — данные фото хранятся в константах модели `Photo`, вывод через циклы
3. **Мои интересы** — данные категорий и интересов в константах модели `Interest`, вывод через циклы
4. **FormValidation** — класс валидации с методами:
   - `isNotEmpty(data)` — проверка на пустоту
   - `isInteger(data)` — проверка на целое число
   - `isLess(data, value)` — проверка на минимум
   - `isGreater(data, value)` — проверка на максимум
   - `isEmail(data)` — проверка email
   - `SetRule(field_name, validator_name)` — добавление правила
   - `Validate(post_array)` — выполнение валидации
   - `ShowErrors()` — вывод ошибок в HTML
5. **CustomFormValidation** — дочерний класс для специализированной проверки формы «Тест по дисциплине»
6. **ResultsVerification** — дочерний класс для проверки правильности ответов (RadioButton, ComboBox, текст)
7. **Валидация форм** — «Контакт» и «Тест по дисциплине»
8. **История просмотров** — сессионная (память) и общая (cookies)

## Автор

Соценко Денис Алексеевич, ИС/б-23-1-о
