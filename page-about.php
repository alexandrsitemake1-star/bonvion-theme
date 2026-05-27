<?php
/**
 * Template Name: О компании
 * Контент из Promax_О_нас_Контакты_v1.docx
 */
get_header();
?>

<section class="page-hero">
    <div class="container">
        <h1 class="page-hero-title"><?php esc_html_e( 'Инженерный интегратор промышленного оборудования из Китая', 'promax' ); ?></h1>
        <p class="page-hero-subtitle">
            <?php esc_html_e( 'С 2013 года мы находим, конфигурируем и поставляем промышленное оборудование из Китая для предприятий России, Казахстана, Японии и Африки. Не посредник — инженерный интегратор.', 'promax' ); ?>
        </p>
    </div>
</section>


<!-- Кто мы -->
<section class="page-content-section">
    <div class="container">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center;" class="about-intro-grid">
            <div>
                <h2 class="section-title"><?php esc_html_e( 'Кто мы', 'promax' ); ?></h2>
                <p style="color:#4A4A6A;margin-bottom:20px;line-height:1.75;">
                    <?php esc_html_e( 'Shanghai Promax Industrial Co., Ltd (上海洺上庚益实业有限公司) — шанхайская компания, специализирующаяся на поставках сложного промышленного оборудования из Китая под технические задания заказчика.', 'promax' ); ?>
                </p>
                <p style="color:#4A4A6A;margin-bottom:20px;line-height:1.75;">
                    <?php esc_html_e( 'Мы работаем на стыке инжиниринга и международной торговли. Наша задача — не просто найти поставщика, а разобраться в вашем техническом задании, подобрать оптимального производителя, проконтролировать качество на заводе и довести груз до таможенного оформления.', 'promax' ); ?>
                </p>
                <p style="color:#4A4A6A;line-height:1.75;">
                    <?php esc_html_e( 'Мы работаем из Шанхая — центра китайской производственной экспортной инфраструктуры. Это даёт прямой доступ к заводам, возможность проводить инспекции и оперативно решать вопросы с производителями на китайском языке.', 'promax' ); ?>
                </p>
            </div>
            <div>
                <img src="<?php echo get_template_directory_uri(); ?>/pic/office-shanghai.webp"
                     alt="<?php esc_attr_e( 'Офис Promax Industrial в Шанхае', 'promax' ); ?>"
                     style="width:100%;border-radius:4px;"
                     loading="lazy">
            </div>
        </div>
    </div>
</section>


<!-- Цифры -->
<section class="trust-stats">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number">2013</div>
                <div class="stat-label"><?php esc_html_e( 'год основания', 'promax' ); ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-number">3 МВт</div>
                <div class="stat-label"><?php esc_html_e( 'максимальная мощность ДГУ', 'promax' ); ?></div>
                <div class="stat-subnote"><?php esc_html_e( 'Флагман — Москва, 10 кВ', 'promax' ); ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-number">8 м</div>
                <div class="stat-label"><?php esc_html_e( 'ширина экструзионных линий', 'promax' ); ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-number">3+</div>
                <div class="stat-label"><?php esc_html_e( 'ключевых рынка', 'promax' ); ?></div>
                <div class="stat-subnote"><?php esc_html_e( 'Россия · Казахстан · Япония · Африка', 'promax' ); ?></div>
            </div>
        </div>
    </div>
</section>


<!-- 5 шагов работы -->
<section class="page-content-section">
    <div class="container">
        <h2 class="section-title"><?php esc_html_e( 'Как мы работаем', 'promax' ); ?></h2>
        <?php
        $steps = array(
            array(
                'n' => '01',
                'title' => __( 'Получаем техническое задание', 'promax' ),
                'text'  => __( 'Вы описываете задачу — требуемые параметры, условия эксплуатации, страну назначения, сроки. Мы уточняем детали.', 'promax' ),
            ),
            array(
                'n' => '02',
                'title' => __( 'Подбираем производителя', 'promax' ),
                'text'  => __( 'На основании ТЗ анализируем рынок китайских производителей, запрашиваем технические предложения, проверяем квалификацию завода.', 'promax' ),
            ),
            array(
                'n' => '03',
                'title' => __( 'Согласовываем конфигурацию', 'promax' ),
                'text'  => __( 'Предлагаем оптимальный вариант с обоснованием. При необходимости организуем видеосвязь с заводом.', 'promax' ),
            ),
            array(
                'n' => '04',
                'title' => __( 'Контролируем производство', 'promax' ),
                'text'  => __( 'Сопровождаем производственный процесс, организуем предотгрузочную инспекцию, проверяем соответствие ТЗ перед упаковкой.', 'promax' ),
            ),
            array(
                'n' => '05',
                'title' => __( 'Оформляем и отгружаем', 'promax' ),
                'text'  => __( 'Готовим полный пакет документации, организуем морскую или авиадоставку, сопровождаем таможенное оформление в стране назначения.', 'promax' ),
            ),
        );
        foreach ( $steps as $s ) : ?>
        <div style="display:flex;gap:28px;margin-bottom:32px;align-items:flex-start;">
            <div style="width:56px;height:56px;background:#1B3A5C;color:white;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:16px;flex-shrink:0;">
                <?php echo esc_html( $s['n'] ); ?>
            </div>
            <div>
                <h3 style="font-size:18px;font-weight:600;color:#1A1A2E;margin-bottom:8px;"><?php echo esc_html( $s['title'] ); ?></h3>
                <p style="color:#4A4A6A;line-height:1.7;"><?php echo esc_html( $s['text'] ); ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>


<!-- Преимущества -->
<section class="page-content-section bg-light">
    <div class="container">
        <h2 class="section-title"><?php esc_html_e( 'Почему Promax', 'promax' ); ?></h2>
        <div class="advantages-grid">
            <?php
            $adv = array(
                array( 'fa-map-marker-alt', __( 'Шанхай — не офшор', 'promax' ),         __( 'Мы находимся в Шанхае, в центре китайской производственной экосистемы. Прямой доступ к заводам, инспекции, переговоры на китайском языке.', 'promax' ) ),
                array( 'fa-cogs',           __( 'Инженерный подход', 'promax' ),          __( 'Мы читаем техническую документацию. Понимаем разницу между AGC150 и DSE8610, между HDPE и LLDPE, между IP23 и IP54. Это основа нашей работы.', 'promax' ) ),
                array( 'fa-shield-alt',     __( 'Ответственность за результат', 'promax' ),__( 'Мы несём ответственность за соответствие оборудования ТЗ. Не перекладываем её на завод-производитель.', 'promax' ) ),
                array( 'fa-file-alt',       __( 'Документация на русском', 'promax' ),    __( 'Все технические документы — руководства, схемы, паспорта — переводятся на русский язык перед отгрузкой.', 'promax' ) ),
                array( 'fa-language',       __( 'Мультиязычная команда', 'promax' ),      __( 'Русский, китайский, английский — переговоры с заводами ведём на китайском, с клиентами — на русском и английском.', 'promax' ) ),
                array( 'fa-check-circle',   __( 'Прозрачные условия', 'promax' ),         __( 'Фиксированная цена контракта. Никаких скрытых наценок после подписания. Условия оплаты — в контракте.', 'promax' ) ),
            );
            foreach ( $adv as $a ) : ?>
            <div class="advantage-card">
                <div class="advantage-icon"><i class="fas <?php echo esc_attr( $a[0] ); ?>" aria-hidden="true"></i></div>
                <h3 class="advantage-title"><?php echo esc_html( $a[1] ); ?></h3>
                <p class="advantage-text"><?php echo esc_html( $a[2] ); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>


<!-- CTA -->
<section class="cta-section">
    <div class="container">
        <div class="cta-wrapper">
            <h2 class="cta-title"><?php esc_html_e( 'Есть задача? Давайте обсудим.', 'promax' ); ?></h2>
            <p class="cta-subtitle">
                <?php esc_html_e( 'Опишите оборудование которое вам нужно. Мы изучим ТЗ и предложим решение в течение 24 часов.', 'promax' ); ?>
            </p>
            <div style="display:flex;gap:20px;justify-content:center;flex-wrap:wrap;">
                <a href="<?php echo esc_url( home_url( '/contacts/' ) ); ?>" class="btn btn-primary btn-large">
                    <?php esc_html_e( 'Отправить техническое задание', 'promax' ); ?>
                </a>
                <a href="https://wa.me/8613162599969" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-large">
                    <i class="fab fa-whatsapp" aria-hidden="true"></i>
                    WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>

<style>
@media (max-width: 768px) {
    .about-intro-grid { grid-template-columns: 1fr !important; }
}
</style>

<?php get_footer(); ?>
