<?php

$fullDomain = strtolower($_SERVER['HTTP_HOST'] ?? '');
$fullDomain = explode(':', $fullDomain)[0];

$parts = explode('.', $fullDomain);
$domainSlug = count($parts) >= 2
        ? $parts[count($parts) - 2]
        : $fullDomain;

$domainTitle = ucwords(str_replace('-', ' ', $domainSlug));

?>


<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $domainTitle ?> — Разработка AI-ботов и автоматизация</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='8' fill='%236366F1'/><path d='M16 7L23.7942 11.5V20.5L16 25L8.20577 20.5V11.5L16 7Z' stroke='white' stroke-width='2.5' stroke-linejoin='round'/><circle cx='16' cy='16' r='3' fill='white'/></svg>" type="image/svg+xml">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="header">
        <div class="container header__container">
            <a href="./#hero" class="logo">
                <span class="logo__icon"></span>
                <span class="logo__text"><?= $domainTitle ?></span>
            </a>
            
            <nav class="nav" id="main-nav">
                <ul class="nav__list">
                    <li><a href="./#hero" class="nav__link">Главная</a></li>
                    <li><a href="./#about" class="nav__link">О блоге</a></li>
                    <li><a href="./#features" class="nav__link">Технологии</a></li>
                    <li><a href="./#innovations" class="nav__link">Инновации</a></li>
                    <li><a href="./#blog" class="nav__link">Практики</a></li>
                </ul>
            </nav>

            <div class="header__actions">
                <a href="./#contact" class="btn btn--primary">Связаться</a>
                <button class="menu-toggle" aria-label="Toggle Menu">
                    <span></span>
                </button>
            </div>
        </div>
    </header>

    <main>
    <section class="pages">
        <div class="container">
            <h1>Политика конфиденциальности</h1>

            <p>
                Настоящая Политика конфиденциальности распространяется на персональные данные,
                предоставляемые клиентами и пользователями <strong><?= $domainTitle ?></strong>, как для получения 
                консультаций по разработке AI-решений, так и для иных взаимодействий в цифровом 
                формате, включая участие в технических вебинарах, чтение блога и использование инструментов автоматизации.
            </p>

            <p>
                <strong><?= $domainTitle ?></strong> оставляет за собой право вносить изменения и дополнения
                в действующие положения Политики конфиденциальности. Новые редакции будут иметь приоритет над текущими. 
                Обратите внимание, что наши материалы могут содержать ссылки на сторонние ресурсы (например, GitHub или документацию API), 
                которые имеют свои собственные правила. В таких случаях <strong><?= $domainTitle ?></strong> не несет ответственности за соблюдение 
                конфиденциальности сторонними компаниями.
            </p>

            <h2>Порядок сбора, хранения и уничтожения персональных данных</h2>
            <p>
                <strong><?= $domainTitle ?></strong> собирает персональные данные исключительно с согласия
                пользователя для предоставления качественного контента: доступа к обучающим материалам, 
                получения технических отчетов и консультаций по внедрению ботов. Для 
                предотвращения утечек информации мы применяем современные методы шифрования и протоколы безопасности.
            </p>

            <p>
                Максимальный срок хранения персональных данных составляет 75
                лет. В стандартных случаях данные хранятся до момента завершения деятельности проекта 
                или до получения официального отзыва согласия от пользователя.
            </p>

            <p>
                Уничтожение или обезличивание данных производится в случае достижения целей обработки 
                или по обоснованному запросу пользователя, чтобы исключить их дальнейшее использование.
            </p>

            <p>
                <strong><?= $domainTitle ?></strong> классифицирует собираемые данные следующим образом:
            </p>

            <h2>Техническая информация:</h2>
            <ul>
                <li>Время доступа и IP-адрес устройства;</li>
                <li>Источники перехода на ресурс <strong><?= $fullDomain ?></strong>;</li>
                <li>История посещенных страниц блога;</li>
                <li>Взаимодействие с интерактивными AI-моделями и рекламными блоками;</li>
                <li>Иная техническая информация, передаваемая браузером (тип ОС, версия ПО);</li>
                <li>Номер телефона (при совершении звонка по контактам проекта).</li>
            </ul>

            <p>
                При заполнении форм обратной связи мы собираем данные, необходимые для 
                персонализации ответов по вашим запросам в сфере автоматизации:
            </p>
            <ul>
                <li>Имя пользователя;</li>
                <li>Контактный E-mail и номер телефона;</li>
            </ul>

            <h2>Информация о действиях пользователя:</h2>
            <ul>
                <li>Сведения о запросах на разработку AI-ассистентов;</li>
                <li>Данные о подписках на обновления блога;</li>
                <li>Сведения о пройденных обучающих модулях или приобретенных консультациях;</li>
                <li>Информация о произведенных расчетах, предусмотренная действующим законодательством.</li>
            </ul>

            <h2>Цели обработки данных:</h2>
            <ul>
                <li>Предоставление технической поддержки и экспертных консультаций;</li>
                <li>Учет предпочтений при создании новых гайдов по разработке ботов;</li>
                <li>Информирование об инновациях в сфере ИИ, скидках и акциях через email;</li>
                <li>Обеспечение оперативной обратной связи.</li>
            </ul>

            <h2>
                <strong><?= $domainTitle ?></strong> не передает данные третьим лицам, за исключением:
            </h2>
            <ul>
                <li>Получения прямого согласия со стороны пользователя;</li>
                <li>Официальных запросов государственных органов Германии в рамках закона;</li>
                <li>Случаев реструктуризации или слияния компании.</li>
            </ul>

            <h2>Использование файлов cookie</h2>
            <p>
                Cookie-файлы позволяют нам анализировать трафик и сохранять ваши предпочтения 
                (например, выбранную тему или язык), чтобы сделать использование <strong><?= $fullDomain ?></strong> 
                максимально комфортным. Вы можете в любое время ограничить использование Cookies в настройках своего браузера.
            </p>

            <h2>Ваши права</h2>
            <p>
                Если вы хотите актуализировать свои данные или полностью прекратить их обработку в нашей системе, 
                пожалуйста, направьте запрос команде <strong><?= $domainTitle ?></strong> по адресу: 
                <br>
                <a href="mailto:support@<?= $fullDomain ?>">support@<?= $fullDomain ?></a>.
            </p>
        </div>
    </section>
</main>




    <footer class="footer">
        <div class="container">
            <div class="footer__grid">
                <div class="footer__col">
                    <a href="./#hero" class="logo footer__logo">
                        <span class="logo__text"><?= $domainTitle ?></span>
                    </a>
                    <p class="footer__tagline">Технологии нового поколения для автоматизации вашего будущего.</p>
                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Навигация</h4>
                    <ul class="footer__links">
                        <li><a href="./#about">О блоге</a></li>
                        <li><a href="./#features">Технологии</a></li>
                        <li><a href="./#innovations">Инновации</a></li>
                        <li><a href="./#blog">Практики ИИ</a></li>
                    </ul>
                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Юридическая информация</h4>
                    <ul class="footer__links">
                        <li><a href="./privacy.php">Privacy Policy</a></li>
                        <li><a href="./terms.php">Terms of Service</a></li>
                        <li><a href="./cookies.php">Cookies Policy</a></li>
                        <li><a href="./return.php">Refund Policy</a></li>
                        <li><a href="./disclaimer.php">Disclaimer</a></li>
                        <li><a href="./contact.php">Contact Us</a></li>
                        <li><a href="./personal-data-policy.php">Personal Data Policy</a></li>
                    </ul>
                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Контакты</h4>
                    <ul class="footer__contact-list">
                        <li>
                            <i data-lucide="phone" class="icon-sm"></i>
                            <a href="tel:+493069614536">+49 30 69614536</a>
                        </li>
                        <li>
                            <i data-lucide="mail" class="icon-sm"></i>
                            <a href="mailto:hello@<?= $fullDomain ?>">hello@<?= $fullDomain ?></a>
                        </li>
                        <li>
                            <i data-lucide="map-pin" class="icon-sm"></i>
                            <span>Friedrichstraße 176-179, 10117 Berlin, Germany</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="footer__bottom">
                <p>&copy; 2026 <?= $domainTitle ?>. Платформа уже доступна в Европе.</p>
            </div>
        </div>
    </footer>
    <div class="cookie-popup" id="cookie-popup">
        <div class="cookie-popup__content">
            <div class="cookie-popup__icon"><i data-lucide="cookie"></i></div>
            <p>Этот сайт использует cookies для улучшения работы. Подробнее — в нашей <a href="./cookies.php">Cookie политике</a>.</p>
            <button class="btn btn--primary btn--sm" id="cookie-accept">Принять</button>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/0.157.0/three.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="script.js"></script>
</body>
</html>