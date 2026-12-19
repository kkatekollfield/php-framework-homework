# Задание 2. Установка Composer

## composer.json

```json
{
    "name": "kkatekollfield/composer-homework",
    "description": "Домашнее задание по Composer",
    "type": "project",
    "license": "MIT",
    "authors": [
        {
            "name": "Екатерина Окорочкова",
            "email": "kate.okorochkova@yandex.ru"
        }
    ],
    "require-dev": {
        "psr/log": "^3.0"
    }
}

## Задание со звездочкой

### В чем разница между composer.json и composer.lock?
- `composer.json` - описывает, какие пакеты нужны (диапазон версий), пишется вручную.
- `composer.lock` - фиксирует, какие именно версии установлены (точные номера), создается автоматически; нужен, чтобы у всех разработчиков были одинаковые версии пакетов.

### В чем разница между require-dev и require?
- `require` - пакеты, необходимые для работы приложения (попадают в production).
- `require-dev` - пакеты для разработки и тестирования (phpunit, анализаторы); в production не устанавливаются.

### В чем разница между composer install и composer update?
- `composer install` - устанавливает версии из `composer.lock`, не меняет lock-файл.
- `composer update` - пересчитывает зависимости по `composer.json`, обновляет пакеты до последних совместимых версий и перезаписывает `composer.lock`; это может привести к изменениям в поведении.