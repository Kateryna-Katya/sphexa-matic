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
            <h1>Условия использования</h1>

            <p>
                Добро пожаловать на сайт <strong><?= $domainTitle ?></strong>! Настоящие Условия использования
                (далее — «Условия» или «Соглашение») представляют собой юридически
                обязывающий договор между вами (далее — «Пользователь») и администрацией <strong><?= $domainTitle ?></strong>
                (далее — «Компания», «мы», «нас»). Пожалуйста, внимательно
                ознакомьтесь с ними. Используя наш ресурс и любые связанные с ним
                технологические услуги, вы подтверждаете свое полное согласие с
                данными Условиями. Если вы не согласны, вы должны прекратить использование сайта.
            </p>

            <h2>1. Предмет Соглашения</h2>
            <p>
                Компания предоставляет Пользователю доступ к материалам сайта
                <strong><?= $fullDomain ?></strong>, включая, но не ограничиваясь: технические статьи в блоге, 
                кейсы по разработке AI-ассистентов, примеры программного кода и консультационные инструменты 
                автоматизации (далее — «Услуги»). Настоящее Соглашение регулирует взаимодействие Пользователя с платформой.
            </p>

            <h2>2. Обязанности и права Пользователя</h2>
            <p>
                Вы обязуетесь использовать сайт исключительно в законных целях. При использовании 
                платформы <strong><?= $domainTitle ?></strong> <strong>запрещается</strong>:
            </p>
            <ul>
                <li>
                    Публиковать или распространять информацию, которая нарушает авторские права, 
                    законодательство Германии или ЕС в сфере защиты данных.
                </li>
                <li>
                    Предпринимать любые действия (DDoS-атаки, инъекции кода), которые могут нарушить 
                    нормальную работу цифровой инфраструктуры <strong><?= $domainTitle ?></strong>.
                </li>
                <li>
                    Использовать автоматизированные системы (скреперы, боты) для массового сбора 
                    нашего контента или программного кода без письменного разрешения.
                </li>
                <li>
                    Предоставлять ложные данные при заполнении форм обратной связи для получения консультаций.
                </li>
            </ul>

            <h2>3. Интеллектуальная собственность</h2>
            <p>
                Весь контент на сайте <strong><?= $fullDomain ?></strong>, включая уникальные алгоритмы, 
                3D-визуализации, тексты и программный код (далее — «Контент»), является собственностью Компании. 
                Вам предоставляется ограниченная лицензия на личное использование Контента для самообразования. 
                Любое коммерческое использование или перепродажа материалов платформы <strong><?= $domainTitle ?></strong> 
                без разрешения правообладателя строго запрещены.
            </p>

            <h2>4. Ограничение ответственности</h2>
            <p>
                Услуги и материалы предоставляются по принципу «как есть» (as is). Ввиду экспериментальной 
                природы многих AI-технологий, мы не гарантируем, что программные решения, описанные в блоге, 
                будут работать безошибочно в вашей конкретной инфраструктуре.
            </p>
            <p>
                Компания не несет ответственности за любые убытки (включая потерю данных или прибыли), 
                возникшие в результате использования или невозможности использования методологий 
                <strong><?= $domainTitle ?></strong>. Это также касается внешних ресурсов и API сторонних 
                нейросетей, ссылки на которые могут быть размещены в блоге.
            </p>

            <h2>5. Изменения в Условиях</h2>
            <p>
                Мы оставляем за собой право обновлять настоящие Условия. Все изменения вступают в силу 
                с момента их публикации на <strong><?= $fullDomain ?></strong>. Ваше дальнейшее использование 
                ресурса означает автоматическое принятие новой редакции Условий.
            </p>

            <h2>6. Разрешение споров</h2>
            <p>
                Все разногласия стороны будут стремиться разрешить путем переговоров. В случае невозможности 
                достижения согласия, споры подлежат рассмотрению в соответствии с действующим законодательством 
                Германии по месту нахождения Оператора.
            </p>

            <h2>7. Контактная информация</h2>
            <p>
                Если у вас возникли вопросы по Условиям использования, пожалуйста, свяжитесь с нами:
                <br><br>
                Email: <a href="mailto:support@<?= $fullDomain ?>">support@<?= $fullDomain ?></a><br>
                Телефон: <a href="tel:+493069614536">+49 30 69614536</a>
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