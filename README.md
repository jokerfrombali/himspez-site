# ХимСпец — WordPress-сайт (himspez.ru)

Демо (статическая выгрузка): https://jokerfrombali.github.io/himspez-site/

- `himspez-theme/` — тема WordPress без плагинов
- `himspez-import.xml` — импорт WXR: 565 страниц каталога + 155 черновиков справочника
- `docs/` — статическая копия сайта для GitHub Pages (форма КП и поиск в ней не работают — нужен живой WordPress)
- `build_site.py` — генерация XML; `static_export.py` — генерация `docs/` с локального WP

Установка на WordPress: активировать тему, постоянные ссылки `/%postname%/`, Инструменты → Импорт → WordPress → `himspez-import.xml`, затем Внешний вид → Настроить → «Контакты ХимСпец».

Фото в `himspez-theme/assets/photos/` — стоковые (Pexels), замените на реальные.
