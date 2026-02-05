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
            <h1>Политика обработки персональных данных</h1>

            <h2>1. Общие положения</h2>
            <p>
                Настоящая политика обработки персональных данных (далее —
                «Политика») определяет порядок и условия обработки персональных
                данных, предпринимаемые платформой <strong><?= $domainTitle ?></strong> (далее — «Оператор»), и
                устанавливает меры по обеспечению безопасности этих данных в соответствии с требованиями GDPR и законодательства Германии.
            </p>
            <p>
                1.1. Важнейшей целью и условием осуществления своей деятельности
                Оператор считает соблюдение прав и свобод человека при
                обработке его персональных данных, в том числе защиты прав на
                неприкосновенность частной жизни и профессиональную тайну.
            </p>
            <p>
                1.2. Настоящая Политика применяется ко всей информации, которую
                Оператор может получить о посетителях (далее — «Пользователи»)
                технологического блога <strong><?= $fullDomain ?></strong>.
            </p>

            <h2>2. Основные понятия</h2>
            <ul>
                <li>
                    <strong>Веб-сайт</strong> — совокупность графических материалов, программного кода и баз данных,
                    обеспечивающих доступ к информации об AI-технологиях по адресу 
                    <strong><?= $fullDomain ?></strong>.
                </li>
                <li><strong>Пользователь</strong> — любой посетитель данного веб-сайта.</li>
                <li>
                    <strong>Персональные данные</strong> — любая информация,
                    относящаяся прямо или косвенно к определенному Пользователю.
                </li>
                <li>
                    <strong>Обработка данных</strong> — любое действие, совершаемое с
                    использованием средств автоматизации (алгоритмов, скриптов) или без них с персональными данными.
                </li>
            </ul>

            <h2>3. Данные, которые мы обрабатываем</h2>
            <p>Оператор может обрабатывать следующие категории данных:</p>
            <ul>
                <li>
                    <strong>Данные, предоставляемые Пользователем:</strong>
                    <ul>
                        <li>Имя (для идентификации в системе поддержки);</li>
                        <li>Адрес электронной почты (для ответов на запросы);</li>
                        <li>Номер телефона (для консультаций по разработке ботов).</li>
                    </ul>
                </li>
                <li>
                    <strong>Технические данные (cookie):</strong>
                    <ul>
                        <li>
                            Сбор обезличенных данных о посетителях с помощью сервисов
                            статистики (Google Analytics) для оптимизации работы 3D-графики и скорости загрузки страниц.
                        </li>
                    </ul>
                </li>
            </ul>

            <h2>4. Цели обработки</h2>
            <ul>
                <li>
                    Предоставление доступа к учебным материалам и кейсам платформы <strong><?= $domainTitle ?></strong>.
                </li>
                <li>
                    Установление обратной связи для обсуждения технических заданий по разработке AI-ассистентов.
                </li>
                <li>
                    Направление уведомлений о новых технологиях автоматизации и обновлениях платформы.
                </li>
                <li>
                    Улучшение пользовательского опыта на основе анализа взаимодействия с интерфейсом.
                </li>
            </ul>

            <h2>5. Правовые основания</h2>
            <p>
                Оператор обрабатывает персональные данные только:
            </p>
            <ul>
                <li>
                    При наличии добровольного согласия, выраженного 
                    путем заполнения формы обратной связи на <strong><?= $domainTitle ?></strong>.
                </li>
                <li>
                    В целях исполнения обязательств по запросу Пользователя (предварительная консультация).
                </li>
            </ul>

            <h2>6. Хранение и безопасность данных</h2>
            <ul>
                <li>
                    Оператор применяет современные методы шифрования для 
                    защиты данных от неправомерного доступа.
                </li>
                <li>
                    Персональные данные никогда не передаются третьим лицам без явного согласия Пользователя, 
                    за исключением официальных запросов государственных органов Германии.
                </li>
                <li>
                    Срок обработки данных неограничен. Вы можете в любой момент отозвать согласие, направив 
                    письмо на <a href="mailto:support@<?= $fullDomain ?>">support@<?= $fullDomain ?></a>.
                </li>
            </ul>

            <h2>7. Заключительные положения</h2>
            <ul>
                <li>
                    Пользователь может получить разъяснения по любым вопросам, обратившись к 
                    Оператору по электронной почте 
                    <a href="mailto:support@<?= $fullDomain ?>">support@<?= $fullDomain ?></a>.
                </li>
                <li>
                    Актуальная версия Политики <strong><?= $domainTitle ?></strong> всегда доступна на этой странице. 
                    Предложение по обработке данных активно на территории Германии и стран ЕС.
                </li>
            </ul>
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