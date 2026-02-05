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
            <h1>Политика использования файлов cookie</h1>

            <p>
                Добро пожаловать на платформу <strong><?= $domainTitle ?></strong>! Чтобы улучшить ваш опыт 
                взаимодействия с нашим блогом, обеспечить корректную работу интерактивных 3D-визуализаций и 
                анализировать активность пользователей в сфере AI-технологий, мы используем файлы cookie и 
                схожие технологии. Настоящая политика объясняет, как мы применяем эти инструменты и как вы можете ими управлять.
            </p>

            <h2>Что такое файлы cookie?</h2>
            <p>
                Файл cookie — это небольшой текстовый файл, который веб-сайт сохраняет на вашем устройстве 
                (компьютере, планшете или смартфоне) при посещении. Это позволяет платформе 
                <strong><?= $domainTitle ?></strong> "запоминать" ваши предпочтения (например, язык интерфейса, 
                выбор темы или параметры отображения контента) в течение определенного времени, чтобы вам 
                не приходилось настраивать их повторно при каждом визите.
            </p>

            <h2>Какие типы файлов cookie мы используем?</h2>
            <p>
                Мы классифицируем файлы cookie на сайте <strong><?= $fullDomain ?></strong> по следующим категориям:
            </p>
            <ul>
                <li>
                    <strong>Строго необходимые файлы cookie:</strong> Эти файлы критически важны для 
                    работы сайта, включая систему навигации и доступ к защищенным разделам. Без них работа 
                    скриптов и форм обратной связи на <strong><?= $domainTitle ?></strong> будет невозможна.
                </li>
                <li>
                    <strong>Аналитические файлы cookie:</strong> Мы используем их для сбора анонимной 
                    статистики о том, как читатели взаимодействуют с нашими статьями о разработке ботов. 
                    Это помогает нам оптимизировать производительность сайта.
                </li>
                <li>
                    <strong>Функциональные файлы cookie:</strong> Позволяют сайту запоминать ваш выбор 
                    и предоставлять более персонализированный контент в рамках обучения работе с нейросетями.
                </li>
                <li>
                    <strong>Маркетинговые файлы cookie:</strong> Помогают нам показывать вам релевантные 
                    предложения по автоматизации бизнеса, которые соответствуют вашим технологическим интересам.
                </li>
            </ul>

            <h2>Зачем мы используем файлы cookie?</h2>
            <p>Основные цели на сайте <strong><?= $domainTitle ?></strong>:</p>
            <ul>
                <li>Обеспечение безопасности и стабильной работы интерфейса.</li>
                <li>Анализ интереса к различным типам AI-ассистентов для улучшения контента.</li>
                <li>Корректное отображение сложных анимаций (Three.js и GSAP).</li>
                <li>Предоставление экспертной поддержки через формы обратной связи.</li>
            </ul>

            <h2>Ваш выбор и управление</h2>
            <p>
                Вы имеете полный контроль над данными. Вы можете в любой момент изменить настройки в браузере 
                или очистить кэш. Обратите внимание: отключение строго необходимых cookie может привести к 
                тому, что интерактивные элементы блога (например, 3D-фоны) могут отображаться некорректно.
            </p>

            <h2>Файлы cookie третьих сторон</h2>
            <p>
                На страницах <strong><?= $domainTitle ?></strong> могут использоваться внешние сервисы: 
                Google Analytics для статистики, а также библиотеки визуализаций (Three.js, Lucide). 
                Предложение активно только в странах ЕС, и мы соблюдаем стандарты GDPR при работе с данными.
            </p>

            <h2>Обновления политики</h2>
            <p>
                Мы можем обновлять эту Политику в соответствии с изменениями в законодательстве Германии или ЕС. 
                Продолжение использования сайта <strong><?= $domainTitle ?></strong> означает ваше согласие с текущей редакцией.
            </p>

            <h2>Контактная информация</h2>
            <p>
                Если у вас возникли вопросы по использованию файлов cookie, пожалуйста, свяжитесь с нашей технической поддержкой:
                <br><br>
                <strong>Email:</strong> <a href="mailto:support@<?= $fullDomain ?>">support@<?= $fullDomain ?></a><br>
                <strong>Телефон:</strong> <a href="tel:+493069614536">+49 30 69614536</a><br>
                <strong>Адрес:</strong> Friedrichstraße 176-179, 10117 Berlin, Germany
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