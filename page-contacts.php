<?php
/**
 * Template Name: Контакты
 */
get_header();
?>

<section class="page-hero">
    <div class="container">
        <h1 class="page-hero-title"><?php esc_html_e( 'Свяжитесь с нами', 'promax' ); ?></h1>
        <p class="page-hero-subtitle">Shanghai Promax Industrial Co., Ltd</p>
    </div>
</section>

<section class="page-content-section">
    <div class="container">
        <div class="contacts-grid">

            <!-- Контактная информация -->
            <div>
                <h2 class="section-title"><?php esc_html_e( 'Контактная информация', 'promax' ); ?></h2>
                <ul class="contact-info-list">
                    <li>
                        <i class="fas fa-phone" aria-hidden="true"></i>
                        <div>
                            <span class="contact-label"><?php esc_html_e( 'Телефон', 'promax' ); ?></span>
                            <span class="contact-value"><a href="tel:+862168911117">+86 21 6891 1117</a></span>
                        </div>
                    </li>
                    <li>
                        <i class="fas fa-envelope" aria-hidden="true"></i>
                        <div>
                            <span class="contact-label">Email</span>
                            <span class="contact-value"><a href="mailto:info@promax-industrial.com">info@promax-industrial.com</a></span>
                        </div>
                    </li>
                    <li>
                        <i class="fab fa-whatsapp" aria-hidden="true"></i>
                        <div>
                            <span class="contact-label">WhatsApp</span>
                            <span class="contact-value">
                                <a href="https://wa.me/8613162599969" target="_blank" rel="noopener noreferrer">
                                    +86 131 6259 9969
                                </a>
                            </span>
                        </div>
                    </li>
                    <li>
                        <i class="fab fa-weixin" aria-hidden="true"></i>
                        <div>
                            <span class="contact-label">WeChat</span>
                            <span class="contact-value">promax_industrial</span>
                        </div>
                    </li>
                    <li>
                        <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                        <div>
                            <span class="contact-label"><?php esc_html_e( 'Адрес', 'promax' ); ?></span>
                            <span class="contact-value">
                                <?php esc_html_e( 'Шанхай, СЭЗ Линган, ул. Хаоюй, д.919, корп.12, эт.3', 'promax' ); ?><br>
                                上海自由贸易试验区临港新片区浩宇路919号12幢3层
                            </span>
                        </div>
                    </li>
                    <li>
                        <i class="fab fa-linkedin" aria-hidden="true"></i>
                        <div>
                            <span class="contact-label">LinkedIn</span>
                            <span class="contact-value">
                                <a href="https://linkedin.com/company/promax-industrial" target="_blank" rel="noopener noreferrer">
                                    linkedin.com/company/promax-industrial
                                </a>
                            </span>
                        </div>
                    </li>
                </ul>

                <div style="margin-top:32px;padding:24px;background:#F4F6F9;border-radius:6px;">
                    <p style="font-size:14px;color:#4A4A6A;line-height:1.6;">
                        <strong style="color:#1A1A2E;"><?php esc_html_e( 'Время работы:', 'promax' ); ?></strong><br>
                        <?php esc_html_e( 'Пн–Пт, 09:00–18:00 (время Шанхая, UTC+8)', 'promax' ); ?>
                    </p>
                </div>
            </div>

            <!-- Форма -->
            <div>
                <h2 class="section-title"><?php esc_html_e( 'Отправить запрос', 'promax' ); ?></h2>
                <div style="background:#F4F6F9;padding:40px;border-radius:6px;">
                    <div id="contact-form-response"></div>
                    <form id="promax-contact-form" novalidate>
                        <?php wp_nonce_field( 'promax_contact_nonce', 'nonce' ); ?>
                        <input type="hidden" name="source" value="contacts-page">
                        <div style="margin-bottom:16px;">
                            <input type="text"
                                   name="name"
                                   placeholder="<?php esc_attr_e( 'Имя *', 'promax' ); ?>"
                                   required
                                   autocomplete="given-name"
                                   style="width:100%;padding:14px 18px;border:1px solid #dde3eb;background:white;font-size:15px;font-family:inherit;">
                        </div>
                        <div style="margin-bottom:16px;">
                            <input type="text"
                                   name="company"
                                   placeholder="<?php esc_attr_e( 'Компания', 'promax' ); ?>"
                                   autocomplete="organization"
                                   style="width:100%;padding:14px 18px;border:1px solid #dde3eb;background:white;font-size:15px;font-family:inherit;">
                        </div>
                        <div style="margin-bottom:16px;">
                            <input type="tel"
                                   name="phone"
                                   placeholder="<?php esc_attr_e( 'Телефон / WhatsApp *', 'promax' ); ?>"
                                   required
                                   autocomplete="tel"
                                   style="width:100%;padding:14px 18px;border:1px solid #dde3eb;background:white;font-size:15px;font-family:inherit;">
                        </div>
                        <div style="margin-bottom:16px;">
                            <input type="email"
                                   name="email"
                                   placeholder="<?php esc_attr_e( 'Email', 'promax' ); ?>"
                                   autocomplete="email"
                                   style="width:100%;padding:14px 18px;border:1px solid #dde3eb;background:white;font-size:15px;font-family:inherit;">
                        </div>
                        <div style="margin-bottom:20px;">
                            <textarea name="message"
                                      rows="5"
                                      placeholder="<?php esc_attr_e( 'Опишите вашу задачу: оборудование, технические требования, страна назначения, сроки...', 'promax' ); ?>"
                                      style="width:100%;padding:14px 18px;border:1px solid #dde3eb;background:white;font-size:15px;font-family:inherit;resize:vertical;"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-large btn-block">
                            <?php esc_html_e( 'Отправить запрос', 'promax' ); ?>
                        </button>
                        <p style="margin-top:12px;font-size:12px;color:#4A4A6A;text-align:center;">
                            <?php
                            printf(
                                wp_kses( __( 'Нажимая кнопку, вы соглашаетесь с <a href="%s" style="color:#C8952A;">Политикой конфиденциальности</a>.', 'promax' ), array( 'a' => array( 'href' => array(), 'style' => array() ) ) ),
                                esc_url( home_url( '/privacy/' ) )
                            );
                            ?>
                        </p>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

<?php get_footer(); ?>
