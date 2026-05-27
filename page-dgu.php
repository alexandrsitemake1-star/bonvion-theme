<?php
/**
 * Template Name: Генераторы (ДГУ)
 * page-dgu.php — Страница дизельных генераторных установок
 * Контент из Promax_Контент_ДГУ_v2.docx
 */
get_header();
?>

<!-- Hero -->
<section class="page-hero" style="background-image:url('<?php echo get_template_directory_uri(); ?>/pic/01-dgu-factory-rows.webp');background-size:cover;background-position:center;position:relative;">
    <div style="position:absolute;inset:0;background:linear-gradient(135deg,rgba(13,27,42,0.88) 0%,rgba(27,58,92,0.75) 100%);"></div>
    <div class="container" style="position:relative;z-index:1;">
        <h1 class="page-hero-title">
            <?php esc_html_e( 'Дизельные генераторные установки из Китая — от 20 кВт до 3 МВт', 'promax' ); ?>
        </h1>
        <p class="page-hero-subtitle">
            <?php esc_html_e( 'Поставляем ДГУ под технические задания промышленных предприятий. Двигатели Weichai, Jichai, DeKe. Контейнерное, открытое, высоковольтное исполнение. Цены FOB Шанхай — прозрачно и без скрытых наценок.', 'promax' ); ?>
        </p>
        <div class="hero-buttons" style="justify-content:flex-start;">
            <a href="<?php echo esc_url( home_url( '/contacts/' ) ); ?>#contact-form" class="btn btn-primary btn-large">
                <?php esc_html_e( 'Получить КП за 24 часа', 'promax' ); ?>
            </a>
            <a href="<?php echo esc_url( home_url( '/contacts/' ) ); ?>" class="btn btn-outline btn-large">
                <?php esc_html_e( 'Отправить техническое задание', 'promax' ); ?>
            </a>
        </div>
    </div>
</section>


<!-- Блок статистики -->
<section class="trust-stats">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number">3 МВт</div>
                <div class="stat-label"><?php esc_html_e( 'Максимальная мощность', 'promax' ); ?></div>
                <div class="stat-subnote"><?php esc_html_e( 'Высоковольтная ДГУ 10 кВ, Москва', 'promax' ); ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-number">10+</div>
                <div class="stat-label"><?php esc_html_e( 'лет поставок из Китая', 'promax' ); ?></div>
                <div class="stat-subnote"><?php esc_html_e( 'Promax Industrial с 2013 года', 'promax' ); ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-number">3</div>
                <div class="stat-label"><?php esc_html_e( 'ключевых производителя', 'promax' ); ?></div>
                <div class="stat-subnote">Weichai · Jichai · DeKe</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">110+</div>
                <div class="stat-label"><?php esc_html_e( 'стран экспорта Weichai', 'promax' ); ?></div>
                <div class="stat-subnote"><?php esc_html_e( '5000+ сервисных центров', 'promax' ); ?></div>
            </div>
        </div>
    </div>
</section>


<!-- Линейка продуктов -->
<section class="page-content-section">
    <div class="container">
        <h2 class="section-title"><?php esc_html_e( 'Линейка продуктов', 'promax' ); ?></h2>
        <div class="products-grid">

            <!-- Открытые ДГУ -->
            <article class="product-card">
                <div class="product-card-image">
                    <img src="<?php echo get_template_directory_uri(); ?>/pic/dgu-ats-orange.webp"
                         alt="<?php esc_attr_e( 'Открытая дизельная генераторная установка', 'promax' ); ?>"
                         loading="lazy">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title"><?php esc_html_e( 'Открытые ДГУ · 20–1000 кВт', 'promax' ); ?></h3>
                    <p class="product-card-text">
                        <?php esc_html_e( 'Для установки в машинных залах и подготовленных помещениях. Рамная конструкция, открытый доступ к обслуживанию. Двигатели Weichai и Jichai. Напряжение 400 В (трёхфазное), частота 50 Гц. Комплектация: АВР, АКБ, топливный бак в раме, панель управления DSE или аналог.', 'promax' ); ?>
                    </p>
                    <div class="product-card-params">20 кВт — 1 000 кВт · 400 В · 50 Гц</div>
                    <div class="product-card-applications">
                        <?php esc_html_e( 'Применение: промышленные объекты · горнодобыча · строительство · сельское хозяйство', 'promax' ); ?>
                    </div>
                </div>
            </article>

            <!-- Контейнерные ДГУ -->
            <article class="product-card">
                <div class="product-card-image">
                    <img src="<?php echo get_template_directory_uri(); ?>/pic/dgu-container.jpg"
                         alt="<?php esc_attr_e( 'Контейнерная дизельная генераторная установка', 'promax' ); ?>"
                         loading="lazy">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title"><?php esc_html_e( 'Контейнерные ДГУ · 100–2500 кВт', 'promax' ); ?></h3>
                    <p class="product-card-text">
                        <?php esc_html_e( 'Все компоненты — двигатель, альтернатор, радиатор, глушитель, топливный бак, панель управления — внутри морского контейнера 20-ft или 40-ft HC. Готов к эксплуатации сразу после доставки. Теплоизоляция, вентиляция, освещение в комплекте.', 'promax' ); ?>
                    </p>
                    <div class="product-card-params">100 кВт — 2 500 кВт · 20-ft / 40-ft HC</div>
                    <div class="product-card-applications">
                        <?php esc_html_e( 'Применение: вахтовые посёлки · нефтегаз · удалённые площадки · экспортные проекты', 'promax' ); ?>
                    </div>
                </div>
            </article>

            <!-- Высоковольтные ДГУ -->
            <article class="product-card">
                <div class="product-card-image">
                    <img src="<?php echo get_template_directory_uri(); ?>/pic/04-dgu-warehouse.webp"
                         alt="<?php esc_attr_e( 'Высоковольтная дизельная генераторная установка 10 кВ', 'promax' ); ?>"
                         loading="lazy">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title"><?php esc_html_e( 'Высоковольтные ДГУ · 1000–3500 кВт · 6,3/10,5 кВ', 'promax' ); ?></h3>
                    <p class="product-card-text">
                        <?php esc_html_e( 'Для крупных промышленных объектов с высоковольтными сетями. Выходное напряжение 6,3 кВ или 10,5 кВ. Встроенный понижающий трансформатор и высоковольтные ячейки KYN28A-12. Синхронизация нескольких ДГУ в параллельную работу.', 'promax' ); ?>
                    </p>
                    <div class="product-card-params">1 000 кВт — 3 500 кВт · 6,3 / 10,5 кВ</div>
                    <div class="product-card-applications">
                        <?php esc_html_e( 'Применение: горнодобывающие предприятия · металлургия · нефтехимия · энергетика', 'promax' ); ?>
                    </div>
                </div>
            </article>

        </div>
    </div>
</section>


<!-- Технические характеристики флагмана -->
<section class="page-content-section bg-light">
    <div class="container">
        <h2 class="section-title"><?php esc_html_e( 'Технические характеристики — флагман 3000 кВт', 'promax' ); ?></h2>
        <p style="color:#4A4A6A;margin-bottom:32px;font-size:15px;">
            <?php esc_html_e( 'Данные из реального контракта JSH20251105. Используется как демонстрация максимальных возможностей.', 'promax' ); ?>
        </p>
        <div style="overflow-x:auto;">
        <table class="specs-table">
            <thead>
                <tr>
                    <th><?php esc_html_e( 'Параметр', 'promax' ); ?></th>
                    <th><?php esc_html_e( 'Значение', 'promax' ); ?></th>
                    <th><?php esc_html_e( 'Примечание', 'promax' ); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php
                $specs = array(
                    array( __( 'Номинальная мощность', 'promax' ),   '3 000 кВт',  __( 'Основной режим работы', 'promax' ) ),
                    array( __( 'Резервная мощность', 'promax' ),     '3 300 кВт',  __( 'Кратковременный режим', 'promax' ) ),
                    array( __( 'Выходное напряжение', 'promax' ),    '10 000 В',   __( 'Высоковольтное исполнение', 'promax' ) ),
                    array( __( 'Частота', 'promax' ),                '50 Гц',      __( 'Трёхфазное', 'promax' ) ),
                    array( __( 'Двигатель — объём', 'promax' ),      '≥ 87,5 л',   __( '16-цилиндровый V-образный', 'promax' ) ),
                    array( __( 'Наддув', 'promax' ),                 __( 'Турбонаддув', 'promax' ), __( 'Электронный регулятор ECU', 'promax' ) ),
                    array( __( 'Охлаждение', 'promax' ),             __( 'Жидкостное', 'promax' ),  __( 'Радиатор на крыше контейнера', 'promax' ) ),
                    array( __( 'Альтернатор', 'promax' ),            __( 'Бесщёточный, PMG', 'promax' ), __( 'Класс изоляции H, IP23', 'promax' ) ),
                    array( __( 'Точность напряжения', 'promax' ),    '± 1,0 %',    __( 'Автоматический AVR', 'promax' ) ),
                    array( __( 'Контейнер', 'promax' ),              '40-ft HC',   '12 192 × 2 438 × 2 896 мм' ),
                    array( __( 'Топливный бак', 'promax' ),          '4 000 л',    __( 'С 300-л маслобаком', 'promax' ) ),
                    array( __( 'Панель управления', 'promax' ),      'AGC150 / DSE 8610 MKII', __( 'Удалённый мониторинг, синхронизация', 'promax' ) ),
                    array( __( 'Интерфейсы', 'promax' ),             'USB, RS485, Ethernet', __( 'Интеграция с SCADA', 'promax' ) ),
                );
                foreach ( $specs as $row ) : ?>
                <tr>
                    <td style="font-weight:600;color:#1A1A2E;"><?php echo esc_html( $row[0] ); ?></td>
                    <td><?php echo esc_html( $row[1] ); ?></td>
                    <td style="color:#999;font-size:13px;"><?php echo esc_html( $row[2] ); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </div>
</section>


<!-- Почему Promax — 6 преимуществ -->
<section class="page-content-section">
    <div class="container">
        <h2 class="section-title"><?php esc_html_e( 'Почему выбирают Promax', 'promax' ); ?></h2>
        <div class="advantages-grid">
            <?php
            $advantages = array(
                array(
                    'icon'  => 'fa-handshake',
                    'title' => __( 'Прямые контракты с заводами', 'promax' ),
                    'text'  => __( 'Работаем напрямую с Weichai, Jichai и DeKe. Без посредников — реальная заводская цена и гарантия подлинности двигателей.', 'promax' ),
                ),
                array(
                    'icon'  => 'fa-sliders-h',
                    'title' => __( 'Конфигурация под ваше ТЗ', 'promax' ),
                    'text'  => __( 'Мощность, напряжение, исполнение, автоматика, топливная система — всё подбирается под ваш объект. Не склад — делаем под вас.', 'promax' ),
                ),
                array(
                    'icon'  => 'fa-bolt',
                    'title' => __( 'Высоковольтные проекты до 3,5 МВт', 'promax' ),
                    'text'  => __( 'Опыт поставки высоковольтных комплексов 6,3/10,5 кВ с трансформаторами и КРУ. Референс — объект в Москве, 3000 кВт.', 'promax' ),
                ),
                array(
                    'icon'  => 'fa-box',
                    'title' => __( 'Контейнерное исполнение 40-ft HC', 'promax' ),
                    'text'  => __( 'Все компоненты внутри морского контейнера — готов к работе после доставки. Без фундамента и строительных работ.', 'promax' ),
                ),
                array(
                    'icon'  => 'fa-file-alt',
                    'title' => __( 'Полный пакет документации на русском', 'promax' ),
                    'text'  => __( 'Руководство по эксплуатации, протоколы заводских испытаний, паспорта компонентов, однолинейные схемы, кабельный журнал.', 'promax' ),
                ),
                array(
                    'icon'  => 'fa-tools',
                    'title' => __( 'Сервисная сеть Weichai в СНГ', 'promax' ),
                    'text'  => __( '5 000+ авторизованных сервисных центров в Китае, 500+ за рубежом. Моторесурс до первого ремонта — от 20 000 моточасов.', 'promax' ),
                ),
            );
            foreach ( $advantages as $a ) : ?>
            <div class="advantage-card">
                <div class="advantage-icon"><i class="fas <?php echo esc_attr( $a['icon'] ); ?>" aria-hidden="true"></i></div>
                <h3 class="advantage-title"><?php echo esc_html( $a['title'] ); ?></h3>
                <p class="advantage-text"><?php echo esc_html( $a['text'] ); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>


<!-- CTA блок -->
<section class="cta-section" id="contact-form">
    <div class="container">
        <div class="cta-wrapper">
            <h2 class="cta-title"><?php esc_html_e( 'Есть техническое задание? Получите КП за 24 часа.', 'promax' ); ?></h2>
            <p class="cta-subtitle">
                <?php esc_html_e( 'Опишите вашу задачу — мощность, исполнение, условия площадки. Наш инженер подберёт конфигурацию и пришлёт коммерческое предложение.', 'promax' ); ?>
            </p>
            <div class="cta-form">
                <div id="contact-form-response"></div>
                <form id="promax-contact-form" novalidate>
                    <?php wp_nonce_field( 'promax_contact_nonce', 'nonce' ); ?>
                    <input type="hidden" name="source" value="dgu-page-cta">
                    <div class="form-row">
                        <input type="text"  name="name"    placeholder="<?php esc_attr_e( 'Имя *', 'promax' ); ?>"    required autocomplete="given-name">
                        <input type="text"  name="company" placeholder="<?php esc_attr_e( 'Компания *', 'promax' ); ?>" autocomplete="organization">
                    </div>
                    <div class="form-row">
                        <input type="tel"   name="phone"   placeholder="<?php esc_attr_e( 'Телефон / WhatsApp *', 'promax' ); ?>" required autocomplete="tel">
                        <input type="email" name="email"   placeholder="<?php esc_attr_e( 'Email', 'promax' ); ?>"   autocomplete="email">
                    </div>
                    <div class="form-group">
                        <textarea name="message" rows="4" placeholder="<?php esc_attr_e( 'Требуемая мощность, исполнение (открытое/контейнерное/высоковольтное), страна назначения, сроки...', 'promax' ); ?>"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-large btn-block">
                        <?php esc_html_e( 'Получить коммерческое предложение', 'promax' ); ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
