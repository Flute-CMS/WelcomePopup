# WelcomePopup

`WelcomePopup` добавляет на сайт приветственный попап, который можно показать пользователю один раз — как “онбординг” с шагами или как информационную карточку. Удобно для первых визитов, объяснения ключевых фич, анонсов и важных уведомлений — с гибкими настройками показа и управлением из админки.

**Возможности:**

- **2 режима**:  
  - **Steps** — пошаговый онбординг (несколько экранов).  
  - **Info** — один экран с заголовком/контентом/иконкой/цветом и кнопкой.
- **Показ “один раз”**: модуль запоминает просмотр через cookie и кэш (для авторизованных — дополнительно по пользователю).
- **Гибкая видимость**: отдельно для **гостей** и **авторизованных** пользователей.
- **Админ-панель управления**: список попапов, включение/выключение, сортировка, предпросмотр, управление шагами.
- **Сортировка**: порядок попапов и шагов (sort_order).
- **Закрытие по UX**: клик по подложке, кнопка закрытия, `Esc`, а также завершение на последнем шаге.

---

`WelcomePopup` adds a welcome popup that can be shown once — either as a multi-step onboarding flow or as a single “info” card. It’s great for first-visit onboarding, feature highlights, announcements, and important notices, with flexible visibility rules and full admin control.

**Features:**

- **Two modes**:  
  - **Steps** — multi-step onboarding screens.  
  - **Info** — single screen with title/content/icon/color and an action button.
- **Show-once logic**: remembers “seen” state via cookies + cache (with per-user tracking for logged-in users).
- **Visibility controls**: separate toggles for **guests** and **logged-in** users.
- **Admin management**: popup list, enable/disable, ordering, preview, step management.
- **Ordering**: popups and steps support `sort_order`.
- **Polished closing UX**: backdrop click, close button, `Esc`, and finish behavior on the last step.

## Installation

Download the latest release and install it via the Flute CMS admin panel.

Current version: **1.0.0**

## Authors

- Flames

## Links

- [Flute CMS](https://flute-cms.com)
- [Module page](https://flute-cms.com/market/WelcomePopup)
