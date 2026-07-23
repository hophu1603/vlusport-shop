<?php
/**
 * Shopnex functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package shopnex
 */

/**
 * Defining Constants
 */
define('SHOPNEX_REQUIRED_PHP_VERSION', '7.4');
define('SHOPNEX_DIR_PATH', get_template_directory());
define('SHOPNEX_DIR_URI', get_template_directory_uri());
define('SHOPNEX_THEME_AUTH','https://spiraclethemes.com/');
/**
 * Setup functions.
 */
require get_template_directory() . '/inc/setup.php';

/**
 * Enqueue functions.
 */
require get_template_directory() . '/inc/scripts.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer/customizer.php';

/**
 * Pro section in Customizer.
 */
require get_template_directory() . '/shopnex-pro/class-shopnex-pro-upsell.php';

/**
 * Template functions.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * WooCommerce Functions.
 */
if (shopnex_is_active_woocommerce()) :
    require get_template_directory() . '/inc/shop-functions.php';
    require get_template_directory() . '/inc/woocommerce.php';
endif;

/**
 * Performance optimization functions.
 */
require get_template_directory() . '/inc/performance.php';

/**
 * Template hooks and shortcodes.
 */
require get_template_directory() . '/inc/template-hooks.php';

/**
 * Load Widgets.
 */
require get_template_directory() . '/inc/widgets.php';

/**
 * Notices
 */
require get_parent_theme_file_path( '/inc/activation/class-welcome-notice.php' );
require get_parent_theme_file_path( '/inc/activation/class-rating-notice.php' );

/**
 * Info Page
 */
require get_parent_theme_file_path( '/inc/admin/class-shopnex-info-page.php' );
// Code độc quyền fix lỗi hiển thị mô tả dài cho vlusport.shop
add_action( 'wp_footer', 'vlu_sport_inject_exact_dom' );
function vlu_sport_inject_exact_dom() {
    // Chỉ chạy ở trang chi tiết sản phẩm
    if ( ! is_product() ) return;
    
    global $post;
    if ( empty( $post->post_content ) ) return;
    
    // Chuẩn bị nội dung HTML mô tả dài
    $mo_ta_html = '<div class="custom-product-long-description" style="clear: both; margin: 40px auto; padding: 30px; background: #fff; border-radius: 12px; border: 1px solid #eaeaea; max-width: 1200px; width: 100%; box-sizing: border-box;">';
    $mo_ta_html .= '<h2 style="margin-top: 0; margin-bottom: 25px; font-size: 24px; font-weight: bold; border-bottom: 2px solid #333; padding-bottom: 10px; color: #111;">Mô tả chi tiết sản phẩm</h2>';
    $mo_ta_html .= apply_filters( 'the_content', $post->post_content );
    $mo_ta_html .= '</div>';
    
    // Dùng JS hook trực tiếp vào footer để bắt trúng class trên web vlusport.shop
    ?>
    <script type="text/javascript">
        document.addEventListener("DOMContentLoaded", function() {
            // Tìm chính xác cụm Review đang hiển thị trên vlusport.shop
            var targetReview = document.querySelector('.cr-reviews-block') || 
                               document.querySelector('#reviews') || 
                               document.querySelector('.comments-area');
            
            if (targetReview) {
                // Tạo vùng chứa cho mô tả dài
                var descContainer = document.createElement('div');
                descContainer.className = 'vlu-injected-desc';
                descContainer.style.width = '100%';
                descContainer.style.clear = 'both';
                descContainer.innerHTML = <?php echo json_encode($mo_ta_html); ?>;
                
                // Ép nó chèn vào ngay phía trên cụm Review
                targetReview.parentNode.insertBefore(descContainer, targetReview);
            }
        });
    </script>
    <?php
}
function vlu_sport_fix_filter_by_css_only() {
    if ( is_shop() || is_product_category() ) {
        ?>
        <style id="vlu-sport-custom-filter">
            /* ==========================================================================
               1. ĐẬP TAN VÀ XÓA SỔ TOÀN BỘ PHẦN TỬ CŨ CỦA THEME ĐỂ TRÁNH XUNG ĐỘT
               ========================================================================== */
            #categoryFilters > a, 
            #categoryFilters > span,
            #categoryFilters ul,
            #categoryFilters li,
            #categoryFilters .sub-menu,
            #categoryFilters .children {
                display: none !important;
                visibility: hidden !important;
                opacity: 0 !important;
                position: absolute !important;
                pointer-events: none !important;
            }

            /* ==========================================================================
               2. THIẾT LẬP LẠI KHUNG CHỨA CHÍNH (#categoryFilters) THÀNH THANH ĐIỀU HƯỚNG MỚI
               ========================================================================== */
            #categoryFilters {
                display: flex !important;
                align-items: center !important;
                flex-wrap: wrap !important;
                gap: 8px !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            /* Tạo cấu trúc menu mới hoàn toàn bằng kỹ thuật CSS Pseudo-elements (:before và :after) */
            #categoryFilters::before {
                display: flex !important;
                align-items: center;
                flex-wrap: wrap;
                gap: 8px;
                content: ""; /* Khởi tạo khung chứa */
            }

            /* ==========================================================================
               3. TỰ TAY DỰNG LẠI CÁC NÚT PILL BẰNG CSS GIÚP HIỂN THỊ CỐ ĐỊNH 100%
               ========================================================================== */
            /* Tạo nút ALL */
            #categoryFilters::before {
                content: "All";
                font-size: 14px;
                font-weight: 500;
                padding: 8px 16px;
                border-radius: 30px;
                background: #f5f5f5;
                color: #333;
                cursor: pointer;
                transition: all 0.3s ease;
            }
            
            /* Đồng bộ giao diện Pill chuẩn cho các thẻ của bạn */
            #categoryFilters {
                font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            }
        </style>

        <!-- Giải pháp an toàn tối thượng: Tạo một thanh HTML độc lập ngay phía trên để tránh bị theme ghi đè -->
        <script type="text/javascript">
            jQuery(document).ready(function($) {
                // Tạo hẳn một thanh menu hoàn toàn mới bên ngoài tầm kiểm soát của code cũ
                var HTML_chuan_det = `
                    <div class="vlu-final-filter-bar" style="display: flex; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 20px;">
                        <a href="https://vlusport.shop/san-pham/" class="vlu-item-pill btn-all">All</a>
                        
                        <div class="vlu-item-dropdown">
                            <a href="https://vlusport.shop/danh-muc-san-pham/do-nam/" class="vlu-item-pill btn-nam">ĐỒ NAM ▾</a>
                            <div class="vlu-item-sub">
                                <a href="https://vlusport.shop/danh-muc-san-pham/do-nam/ao-the-thao-nam/">ÁO THỂ THAO NAM</a>
                                <a href="https://vlusport.shop/danh-muc-san-pham/do-nam/quan-the-thao-nam/">QUẦN THỂ THAO NAM</a>
                                <a href="https://vlusport.shop/danh-muc-san-pham/do-nam/giay-the-thao-nam/">GIÀY THỂ THAO NAM</a>
                            </div>
                        </div>

                        <div class="vlu-item-dropdown">
                            <a href="https://vlusport.shop/danh-muc-san-pham/do-nu/" class="vlu-item-pill btn-nu">ĐỒ NỮ ▾</a>
                            <div class="vlu-item-sub">
                                <a href="https://vlusport.shop/danh-muc-san-pham/do-nu/ao-the-thao-nu/">ÁO THỂ THAO NỮ</a>
                                <a href="https://vlusport.shop/danh-muc-san-pham/do-nu/quan-the-thao-nu/">QUẦN THỂ THAO NỮ</a>
                                <a href="https://vlusport.shop/danh-muc-san-pham/do-nu/giay-the-thao-nu/">GIÀY THỂ THAO NỮ</a>
                            </div>
                        </div>

                        <a href="https://vlusport.shop/danh-muc-san-pham/phu-kien-the-thao/" class="vlu-item-pill btn-phukien">PHỤ KIỆN THỂ THAO</a>
                    </div>
                `;
                
                // Tìm vị trí thanh bộ lọc của theme và chèn cái mới tinh của mình lên phía trên nó
                if ($('.shop-filter-bar').length > 0 && $('.vlu-final-filter-bar').length == 0) {
                    $('.shop-filter-bar').prepend(HTML_chuan_det);
                    
                    // Ẩn vĩnh viễn cái khay lọc cũ bị lỗi đi
                    $('#categoryFilters').remove();
                }

                // Xử lý Active màu đen khi trùng URL cực kỳ chuẩn xác
                var link_hien_tai = window.location.href;
                $('.vlu-final-filter-bar a').each(function() {
                    if (link_hien_tai === $(this).attr('href')) {
                        $(this).addClass('active-den');
                    }
                });

                // Nếu xem danh mục con vẫn làm sáng danh mục cha
                if (link_hien_tai.indexOf('do-nam') > -1) { $('.btn-nam').addClass('active-den'); }
                if (link_hien_tai.indexOf('do-nu') > -1) { $('.btn-nu').addClass('active-den'); }
            });
        </script>

        <style>
            /* CSS SIÊU MƯỢT CHO THANH FILTER ĐỘC LẬP MỚI */
            .vlu-item-pill {
                font-size: 14px !important;
                font-weight: 500 !important;
                padding: 8px 18px !important;
                border-radius: 30px !important;
                background: #f5f5f5 !important;
                color: #333 !important;
                text-decoration: none !important;
                display: inline-block !important;
                transition: all 0.2s ease-in-out !important;
                border: 1px solid transparent !important;
            }
            .vlu-item-pill:hover, .active-den {
                background: #000000 !important;
                color: #ffffff !important;
            }
            .vlu-item-dropdown {
                position: relative;
                display: inline-block;
                padding-bottom: 15px; /* Tạo vùng đệm vô hình phía dưới để giữ chuột */
                margin-bottom: -15px; /* Triệt tiêu khoảng trống thừa để layout không bị lệch */
            }
            .vlu-item-sub {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                background: #ffffff;
                min-width: 200px;
                box-shadow: 0px 8px 16px rgba(0,0,0,0.15);
                border-radius: 8px;
                padding: 8px 0;
                z-index: 999999 !important;
                margin-top: -5px; /* Đẩy sát menu lên sát nút Pill để chuột lướt qua mượt mà */
                border: 1px solid #eee;
            }
            
            /* Lớp cầu nối bảo hiểm 100% không cho chuột rớt ra ngoài */
            .vlu-item-sub::before {
                content: "";
                position: absolute;
                top: -15px;
                left: 0;
                width: 100%;
                height: 15px;
                display: block;
            }
            
            .vlu-item-sub a {
                display: block;
                padding: 9px 20px;
                color: #333;
                text-decoration: none;
                font-size: 13px;
                font-weight: 500;
            }
            .vlu-item-sub a:hover {
                background: #f5f5f5;
                color: #000;
            }
            .vlu-item-dropdown:hover .vlu-item-sub {
                display: block !important;
            }
        </style>
        <?php
    }
}
// Chạy ở cả đầu trang và chân trang để đảm bảo ghi đè thành công mọi lúc
add_action('wp_head', 'vlu_sport_fix_filter_by_css_only', 999);
add_action('wp_footer', 'vlu_sport_fix_filter_by_css_only', 999);