# SportTrack
**Вебзастосунок для обліку та планування спортивних тренувань**

## Функціональність
- Додавання тренувань із назвою, типом, датою та тривалістю.
- Облік підходів, повторень і нотаток.
- Валідація введених даних.
- Перегляд останніх 10 тренувань на окремій сторінці.
- Зберігання даних у базі SQLite.

## Технології
Laravel 12, PHP 8.2+, SQLite, Blade.

## Встановлення та запуск
Потрібні PHP 8.2+, Composer та розширення PHP для SQLite.
1. `composer install`
2. Скопіюйте `.env.example` у `.env`.
3. Створіть порожній файл `database/database.sqlite`.
4. `php artisan key:generate`
5. `php artisan migrate`
6. `php artisan serve`
7. Відкрийте `http://127.0.0.1:8000/trainings`.

## Реалізовані вимоги завдання
| Вимога | Реалізація |
|---|---|
| Route | `routes/web.php`, `/trainings` |
| Controller | `TrainingController` |
| Validator | `TrainingValidator` |
| Request | `StoreTrainingRequest` |
| Service | `TrainingService` |
| Table | `trainings` |
| Migration | `create_trainings_table` |
| Окрема сторінка | `resources/views/trainings/index.blade.php` |
| Останні 10 записів | `TrainingService::latestTen()` |

**Примітка:** ZIP містить вихідний код застосунку. Папка `vendor` (залежності Laravel) не включається; вона створюється командою `composer install` у середовищі з PHP та Composer.
