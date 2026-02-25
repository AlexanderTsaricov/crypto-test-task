# Crypto Balance Module (Laravel)

Модуль для учёта крипто-баланса пользователя.

## Возможности
- Зачисление средств
- Списание средств
- Уникальные номера транзакций
- Проверка рисков (недостаточный баланс)
- Авторизация через Sanctum

## Установка
composer install  
cp .env.example .env  
php artisan key:generate  
php artisan migrate  

## Запуск
php artisan serve
