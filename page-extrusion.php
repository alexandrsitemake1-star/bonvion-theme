<?php
/**
 * Template Name: Экструзионные линии
 * page-extrusion.php — контент из Promax_Content_Extrusion_v4.docx
 */
get_header();
?>

<!-- Hero -->
<section class="page-hero" style="background-image:url('<?php echo get_template_directory_uri(); ?>/pic/03-extrusion-line.webp');background-size:cover;background-position:center;position:relative;">
    <div style="position:absolute;inset:0;background:linear-gradient(135deg,rgba(13,27,42,0.88) 0%,rgba(27,58,92,0.75) 100%);"></div>
    <div class="container" style="position:relative;z-index:1;">
        <h1 class="page-hero-title">
            <?php esc_html_e( 'Экструзионные линии для производства геомембран и агроплёнки — до 8 метров шириной', 'promax' ); ?>
        </h1>
        <p class="page-hero-subtitle">
            <?php esc_html_e( 'Выдувные и плоскощелевые линии для широкоформатных геомембран и агроплёнки. Ширина полотна до 8 м, толщина 0,05–3,0 мм, пятислойная коэкструзия. Поставки в Россию и СНГ с 2016 года.', 'promax' ); ?>
        </p>
        <div class="hero-buttons" style="justify-content:flex-start;">
            <a href="<?php echo esc_url( home_url( '/contacts/' ) ); ?>#contact-form" class="btn btn-primary btn-large">
                <?php esc_html_e( 'Получить техническое предложение', 'promax' ); ?>
            </a>
            <a href="<?php echo esc_url( home_url( '/contacts/' ) ); ?>" class="btn btn-outline btn-large">
                <?php esc_html_e( 'Отправить техническое задание', 'promax' ); ?>
            </a>
        </div>
    </div>
</section>


<!-- Статистика -->
<section class="trust-stats">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number">8 м</div>
                <div class="stat-label"><?php esc_html_e( 'максимальная ширина', 'promax' ); ?></div>
                <div class="stat-subnote"><?php esc_html_e( 'Геомембрана и агроплёнка', 'promax' ); ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-number">0,05–3,0</div>
                <div class="stat-label"><?php esc_html_e( 'мм — диапазон толщин', 'promax' ); ?></div>
                <div class="stat-subnote"><?php esc_html_e( 'От агроплёнки до толстой геомембраны', 'promax' ); ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-number">3–5</div>
                <div class="stat-label"><?php esc_html_e( 'слоёв коэкструзии', 'promax' ); ?></div>
                <div class="stat-subnote"><?php esc_html_e( 'До 5 слоёв в флагмане 5FM5500', 'promax' ); ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-number">2016</div>
                <div class="stat-label"><?php esc_html_e( 'год первой поставки', 'promax' ); ?></div>
                <div class="stat-subnote"><?php esc_html_e( 'Россия и Казахстан — реализованные поставки', 'promax' ); ?></div>
            </div>
        </div>
    </div>
</section>


<!-- Три карточки продуктов -->
<section class="page-content-section">
    <div class="container">
        <h2 class="section-title"><?php esc_html_e( 'Конфигурации линий', 'promax' ); ?></h2>
        <div class="products-grid">

            <!-- 3FM4500 -->
            <article class="product-card">
                <div class="product-card-image">
                    <img src="<?php echo get_template_directory_uri(); ?>/pic/case-04-extrusion-kazakhstan.webp"
                         alt="<?php esc_attr_e( 'Трёхслойная экструзионная линия для геомембраны', 'promax' ); ?>"
                         loading="lazy">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title"><?php esc_html_e( 'Трёхслойная выдувная линия · 3FM4500', 'promax' ); ?></h3>
                    <p class="product-card-text">
                        <?php esc_html_e( 'Стартовая конфигурация для производителей геомембраны. Три параллельных экструдера — несущий слой HDPE, функциональный и поверхностный. Ширина полотна 4–8 м, производительность 900–1 000 кг/ч. Линия этой модели в 2016 году поставлена в Саратовскую область — производит геомембрану для полигонов и гидротехнических объектов.', 'promax' ); ?>
                    </p>
                    <div class="product-card-params">
                        <?php esc_html_e( 'Ширина 4–8 м · Толщина 0,1–2,5 мм · 900–1 000 кг/ч', 'promax' ); ?>
                    </div>
                    <div class="product-card-applications">
                        <?php esc_html_e( 'Полигоны ТКО · Водохранилища · Пруды · Каналы · Тоннели', 'promax' ); ?>
                    </div>
                </div>
            </article>

            <!-- 5FM5500 -->
            <article class="product-card">
                <div class="product-card-image">
                    <img src="<?php echo get_template_directory_uri(); ?>/pic/extrusion-line.jpg"
                         alt="<?php esc_attr_e( 'Пятислойная коэкструзионная линия 5FM5500', 'promax' ); ?>"
                         loading="lazy">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title"><?php esc_html_e( 'Пятислойная коэкструзионная линия · 5FM5500', 'promax' ); ?></h3>
                    <p class="product-card-text">
                        <?php esc_html_e( 'Флагманская конфигурация. Пять экструдеров, пятислойная коэкструзионная голова ⌀2200 мм, система азотного напыления для текстурирования, машина флексографской печати. На одной линии — два продукта: геомембрана 7–8 м и агроплёнка до 18 м. Поставлена тому же клиенту в Саратовской области в 2024 году.', 'promax' ); ?>
                    </p>
                    <div class="product-card-params">
                        <?php esc_html_e( 'Геомембрана 7–8 м · Агроплёнка до 18 м · до 1 200 кг/ч · 5 слоёв', 'promax' ); ?>
                    </div>
                    <div class="product-card-applications">
                        <?php esc_html_e( 'Геомембрана: полигоны ТКО · хвостохранилища · нефтегаз | Агроплёнка: мульчирование · укрытие', 'promax' ); ?>
                    </div>
                </div>
            </article>

            <!-- Текстурирование -->
            <article class="product-card">
                <div class="product-card-image" style="background:linear-gradient(135deg,#0D1B2A,#1B3A5C);display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-layer-group" style="font-size:64px;color:#C8952A;"></i>
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title"><?php esc_html_e( 'Текстурирование в линии — опция', 'promax' ); ?></h3>
                    <p class="product-card-text">
                        <?php esc_html_e( 'Текстура создаётся методом азотного напыления и является частью структуры материала — не покрытием. Рельефный рисунок увеличивает коэффициент трения с грунтом в 2–3 раза, позволяя монтировать геомембрану на откосах до 45° без анкерного крепления. Одно- или двустороннее.', 'promax' ); ?>
                    </p>
                    <div class="product-card-params">
                        <?php esc_html_e( 'Ширина до 8 м · Толщина 0,5–3,0 мм · Коэф. трения ≥ 0,4', 'promax' ); ?>
                    </div>
                    <div class="product-card-applications">
                        <?php esc_html_e( 'Крутые откосы · Хвостохранилища · Полигоны ТКО · Горнодобывающие объекты', 'promax' ); ?>
                    </div>
                </div>
            </article>

        </div>
    </div>
</section>


<!-- Таблица технических характеристик -->
<section class="page-content-section bg-light">
    <div class="container">
        <h2 class="section-title"><?php esc_html_e( 'Технические характеристики линий Promax', 'promax' ); ?></h2>
        <div style="overflow-x:auto;">
        <table class="specs-table">
            <thead>
                <tr>
                    <th><?php esc_html_e( 'Параметр', 'promax' ); ?></th>
                    <th><?php esc_html_e( '3FM4500 (трёхслойная)', 'promax' ); ?></th>
                    <th><?php esc_html_e( '5FM5500 (пятислойная)', 'promax' ); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php
                $specs = array(
                    array( __( 'Ширина полотна', 'promax' ),      '4 000–8 000 мм',      '7 000–8 000 мм (геомембрана) / до 18 000 мм (агроплёнка)' ),
                    array( __( 'Толщина', 'promax' ),             '0,1–2,5 мм',           '0,05–0,15 мм (агроплёнка) / 0,5–2,5 мм (геомембрана)' ),
                    array( __( 'Количество слоёв', 'promax' ),    '3',                   '5' ),
                    array( __( 'Производительность', 'promax' ),  '900–1 000 кг/ч',      __( 'до 1 200 кг/ч', 'promax' ) ),
                    array( __( 'Текстурирование', 'promax' ),     __( 'Опция (одностороннее)', 'promax' ), __( 'Опция (одно- и двустороннее)', 'promax' ) ),
                    array( __( 'Флексопечать', 'promax' ),        '—',                   __( 'Опция (до 400 мм ширины печати)', 'promax' ) ),
                    array( __( 'Азотный узел', 'promax' ),        '—',                   __( 'В комплекте', 'promax' ) ),
                    array( __( 'ПЛК управление', 'promax' ),      'Siemens S7-200',      'Siemens S7-200 Smart, русифицирован' ),
                );
                foreach ( $specs as $row ) : ?>
                <tr>
                    <td style="font-weight:600;color:#1A1A2E;"><?php echo esc_html( $row[0] ); ?></td>
                    <td><?php echo esc_html( $row[1] ); ?></td>
                    <td><?php echo esc_html( $row[2] ); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </div>
</section>


<!-- CTA -->
<section class="cta-section" id="contact-form">
    <div class="container">
        <div class="cta-wrapper">
            <h2 class="cta-title"><?php esc_html_e( 'Подобрать линию под ваше производство', 'promax' ); ?></h2>
            <p class="cta-subtitle">
                <?php esc_html_e( 'Укажите требуемый продукт (геомембрана/агроплёнка), ширину и производительность — мы подготовим техническое предложение.', 'promax' ); ?>
            </p>
            <div class="cta-form">
                <div id="contact-form-response"></div>
                <form id="promax-contact-form" novalidate>
                    <?php wp_nonce_field( 'promax_contact_nonce', 'nonce' ); ?>
                    <input type="hidden" name="source" value="extrusion-page-cta">
                    <div class="form-row">
                        <input type="text"  name="name"    placeholder="<?php esc_attr_e( 'Имя *', 'promax' ); ?>"    required autocomplete="given-name">
                        <input type="text"  name="company" placeholder="<?php esc_attr_e( 'Компания', 'promax' ); ?>"  autocomplete="organization">
                    </div>
                    <div class="form-row">
                        <input type="tel"   name="phone"   placeholder="<?php esc_attr_e( 'Телефон / WhatsApp *', 'promax' ); ?>" required autocomplete="tel">
                        <input type="email" name="email"   placeholder="<?php esc_attr_e( 'Email', 'promax' ); ?>"    autocomplete="email">
                    </div>
                    <div class="form-group">
                        <textarea name="message" rows="4" placeholder="<?php esc_attr_e( 'Продукт (геомембрана HDPE/LLDPE / агроплёнка), ширина, толщина, производительность, страна назначения...', 'promax' ); ?>"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-large btn-block">
                        <?php esc_html_e( 'Получить техническое предложение', 'promax' ); ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
