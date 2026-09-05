<?php
/**
 * Plugin Name: Translate
 * Description: Quản lý và dịch các từ vựng đặc thù không phụ thuộc vào GTranslate.
 * Version: 2.0.0
 * Author: MaiATech
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/* --- GTranslate Custom Settings --- */
add_action('admin_menu', 'gtranslate_custom_menu');
function gtranslate_custom_menu() {
    add_menu_page('GTranslate Custom', 'Translate', 'manage_options', 'gtranslate-custom', 'gtranslate_custom_page_html', 'dashicons-translation', 100);
}

function gtranslate_custom_page_html() {
    if (!current_user_can('manage_options')) return;
    
    // Code xử lý Save đã chuyển sang AJAX
    
    $dict = get_option('gtranslate_custom_dict', array());
    if (!is_array($dict)) $dict = array();
    
    ?>
    <div class="wrap" style="height: calc(100vh - 120px); display: flex; flex-direction: column; margin-bottom: 0;">
        <h1 style="flex-shrink: 0;">GTranslate Custom Dictionary</h1>
        
        <?php
        // 1. Lấy ID của các Trang (Page) nằm trong Menu
        $menu_items = get_posts(array(
            'post_type' => 'nav_menu_item',
            'posts_per_page' => -1,
            'post_status' => 'publish',
        ));
        $pages_in_menu = array();
        foreach ($menu_items as $item) {
            $object_type = get_post_meta($item->ID, '_menu_item_object', true);
            if ($object_type === 'page') {
                $object_id = get_post_meta($item->ID, '_menu_item_object_id', true);
                if ($object_id) $pages_in_menu[] = $object_id;
            }
        }
        $pages_in_menu = array_unique($pages_in_menu);

        // Lấy danh sách Page trong menu
        $menu_pages = empty($pages_in_menu) ? array() : get_posts(array(
            'post_type' => 'page',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'post__in' => $pages_in_menu
        ));

        // 2. Lấy danh sách Bài viết và Sản phẩm
        $other_posts = get_posts(array(
            'post_type' => array('post', 'product'),
            'post_status' => 'publish',
            'posts_per_page' => -1,
        ));

        // 3. Lấy danh sách Header, Footer từ Elementor
        $templates = get_posts(array(
            'post_type' => 'elementor_library',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'meta_query' => array(
                array(
                    'key' => '_elementor_template_type',
                    'value' => array('header', 'footer'),
                    'compare' => 'IN'
                )
            )
        ));

        // Gộp tất cả lại và sắp xếp theo tên
        $all_scan_items = array_merge($menu_pages, $templates, $other_posts);
        usort($all_scan_items, function($a, $b) {
            return strcmp($a->post_title, $b->post_title);
        });
        ?>
        <form id="gtranslate_form" method="post" action="" style="flex-grow: 1; display: flex; flex-direction: column; min-height: 0;">
            <div style="background: #fff; padding: 20px; border: 1px solid #ccd0d4; margin-bottom: 20px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); flex-shrink: 0;">
                <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 15px;">
                    <div>
                        <h3 style="margin-top: 0;">Bộ Lọc / Quét từ vựng (Scanner)</h3>
                        <p style="margin-bottom: 10px;">Chọn một trang hoặc nhập link để lọc các đoạn văn bản Tiếng Anh.</p>
                        
                        <div style="margin-bottom: 10px;">
                            <select id="scan_page_select" style="width: 300px; max-width: 100%;">
                                <option value="" data-type="url">-- Xem toàn bộ từ vựng (Tất cả) --</option>
                                <?php foreach ($all_scan_items as $p): ?>
                                    <option value="<?php echo esc_url(get_permalink($p->ID)); ?>" data-type="<?php echo esc_attr($p->post_type); ?>" data-id="<?php echo esc_attr($p->ID); ?>">
                                        <?php 
                                        $type_label = '';
                                        if ($p->post_type === 'elementor_library') {
                                            $type_label = 'Template';
                                        } elseif ($p->post_type === 'page') {
                                            $type_label = 'Trang';
                                        } elseif ($p->post_type === 'post') {
                                            $type_label = 'Bài viết';
                                        } elseif ($p->post_type === 'product') {
                                            $type_label = 'Sản phẩm';
                                        } else {
                                            $type_label = $p->post_type;
                                        }
                                        echo esc_html($p->post_title) . ' (' . $type_label . ')'; 
                                        ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div>
                            <input type="url" id="scan_url" placeholder="Hoặc nhập link trực tiếp (https://...)" style="width: 300px;">
                            <input type="hidden" id="scan_type" value="url">
                            <input type="hidden" id="scan_post_id" value="">
                            <button type="button" class="button" id="btn_scan_url">Quét URL</button>
                        </div>
                        <div id="scan_status" style="margin-top: 10px; color: #2271b1; font-weight: bold;"></div>
                    </div>
                    <div>
                        <?php submit_button('Lưu bản dịch', 'primary', 'submit_gtranslate_custom', false); ?>
                    </div>
                </div>
            </div>

            <div style="flex-grow: 1; overflow-y: auto; border: 1px solid #ccd0d4; background: #fff; min-height: 0;">
                <table class="wp-list-table widefat fixed striped" style="border: none; margin: 0;">
                <thead style="position: sticky; top: 0; z-index: 10; background: #f0f0f1; box-shadow: 0 1px 2px rgba(0,0,0,0.1);">
                    <tr>
                        <th style="width: 45%;">Văn bản gốc (Tiếng Anh)</th>
                        <th style="width: 45%;">Bản dịch (Tiếng Việt)</th>
                        <th style="width: 10%;">Hành động</th>
                    </tr>
                </thead>
                <tbody id="dict_table_body">
                    <?php if (empty($dict)): ?>
                        <tr class="dict-row">
                            <td><input type="text" name="gtranslate_dict[en][]" value="" style="width: 100%;"></td>
                            <td><input type="text" name="gtranslate_dict[vi][]" value="" style="width: 100%;"></td>
                            <td><button type="button" class="button btn-remove-row">Xóa</button></td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($dict as $en => $vi): ?>
                        <tr class="dict-row">
                            <td><input type="text" name="gtranslate_dict[en][]" value="<?php echo esc_attr($en); ?>" style="width: 100%;"></td>
                            <td><input type="text" name="gtranslate_dict[vi][]" value="<?php echo esc_attr($vi); ?>" style="width: 100%;"></td>
                            <td><button type="button" class="button btn-remove-row">Xóa</button></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3">
                            <button type="button" class="button" id="btn_add_row">+ Thêm từ mới</button>
                        </td>
                    </tr>
                </tfoot>
            </table>
            </div> <!-- Kết thúc scroll bảng -->
        </form>
    </div>

    <script>
    var gtranslate_current_dict = <?php echo json_encode($dict, JSON_UNESCAPED_UNICODE); ?>;
    
    jQuery(document).ready(function($) {
        // Thêm hàng mới
        $('#btn_add_row').on('click', function() {
            var html = '<tr class="dict-row">' +
                '<td><input type="text" name="gtranslate_dict[en][]" value="" style="width: 100%;"></td>' +
                '<td><input type="text" name="gtranslate_dict[vi][]" value="" style="width: 100%;"></td>' +
                '<td><button type="button" class="button btn-remove-row">Xóa</button></td>' +
                '</tr>';
            $('#dict_table_body').append(html);
        });

        // Xử lý Lưu bằng AJAX
        $('#gtranslate_form').on('submit', function(e) {
            e.preventDefault();
            var $btn = $('#submit_gtranslate_custom');
            $btn.prop('disabled', true).val('Đang lưu...');
            
            var formData = $(this).serialize();
            formData += '&action=gtranslate_save_dict';
            
            $.post(ajaxurl, formData, function(response) {
                $btn.prop('disabled', false).val('Lưu bản dịch');
                if (response.success) {
                    $('#scan_status').text('Đã lưu thành công!').css('color', 'green');
                    // Cập nhật biến JS nội bộ
                    if (response.data && response.data.new_dict) {
                        gtranslate_current_dict = response.data.new_dict;
                    }
                    setTimeout(function(){ 
                        $('#scan_status').text('').css('color', '#2271b1'); 
                    }, 3000);
                } else {
                    alert(response.data || 'Lỗi khi lưu');
                }
            });
        });

        // Xóa hàng bằng AJAX
        $(document).on('click', '.btn-remove-row', function() {
            var $row = $(this).closest('tr');
            var en_text = $row.find('input[name="gtranslate_dict[en][]"]').val();
            
            if (en_text && !confirm('Bạn có chắc muốn xóa vĩnh viễn từ "' + en_text + '" khỏi Database?')) {
                return;
            }
            
            if (en_text) {
                var $btn = $(this);
                $btn.prop('disabled', true).text('Đang xóa...');
                $.post(ajaxurl, {
                    action: 'gtranslate_delete_string',
                    en_text: en_text
                }, function(response) {
                    if (response.success) {
                        $row.remove();
                        delete gtranslate_current_dict[en_text];
                    } else {
                        alert(response.data || 'Lỗi khi xóa');
                        $btn.prop('disabled', false).text('Xóa');
                    }
                });
            } else {
                $row.remove();
            }
        });

        // Điền URL khi chọn trang từ danh sách
        $('#scan_page_select').on('change', function() {
            $('#scan_status').text('');

            var url = $(this).val();
            var type = $(this).find('option:selected').data('type');
            var id = $(this).find('option:selected').data('id');
            if (url) {
                $('#scan_url').val(url);
                $('#scan_type').val(type);
                $('#scan_post_id').val(id);
                // Tự động kích hoạt Quét khi đổi trang
                $('#btn_scan_url').trigger('click');
            } else {
                $('#scan_type').val('url');
                $('#scan_post_id').val('');
                // Nếu chọn "Xem tất cả", load lại trang
                window.location.href = window.location.href.split('?')[0] + '?page=gtranslate-custom';
            }
        });

        // Quét URL
        $('#btn_scan_url').on('click', function() {
            var url = $('#scan_url').val();
            var scan_type = $('#scan_type').val();
            var scan_post_id = $('#scan_post_id').val();
            if (!url) {
                alert('Vui lòng nhập URL!');
                return;
            }
            
            var $btn = $(this);
            var $status = $('#scan_status');
            
            $btn.prop('disabled', true);
            $status.text('Đang phân tích trang web... Vui lòng đợi.');

            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'gtranslate_scan_url',
                    scan_url: url,
                    scan_type: scan_type,
                    scan_post_id: scan_post_id
                },
                success: function(response) {
                    $btn.prop('disabled', false);
                    if (response.success && response.data) {
                        var texts = response.data;
                        var count = 0;
                        
                        // Xóa sạch bảng hiện tại để hiển thị theo bộ lọc
                        $('#dict_table_body').empty();

                        texts.forEach(function(txt) {
                            if (txt.trim() !== '') {
                                var existing_vi = gtranslate_current_dict[txt] ? gtranslate_current_dict[txt] : '';
                                var row_bg = existing_vi ? '' : 'background: #eefee8;';
                                var html = '<tr class="dict-row" style="' + row_bg + '">' +
                                    '<td><input type="text" name="gtranslate_dict[en][]" value="' + txt.replace(/"/g, '&quot;') + '" style="width: 100%;" readonly></td>' +
                                    '<td><input type="text" name="gtranslate_dict[vi][]" value="' + existing_vi.replace(/"/g, '&quot;') + '" placeholder="Nhập tiếng Việt..." style="width: 100%;"></td>' +
                                    '<td><button type="button" class="button btn-remove-row">Xóa</button></td>' +
                                    '</tr>';
                                $('#dict_table_body').append(html);
                                count++;
                            }
                        });
                        $status.text('Đã lọc ra ' + count + ' từ vựng trên trang này. (Nhớ dịch và ấn LƯU TẤT CẢ!)');
                    } else {
                        $status.text('Quét thất bại hoặc không tìm thấy văn bản nào.');
                    }
                },
                error: function() {
                    $btn.prop('disabled', false);
                    $status.text('Có lỗi xảy ra khi kết nối server.');
                }
            });
        });
    });
    </script>
    <?php
}

/* --- AJAX Handlers --- */
add_action('wp_ajax_gtranslate_save_dict', 'gtranslate_save_dict_handler');
function gtranslate_save_dict_handler() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Quyền truy cập bị từ chối.');
    }
    
    $dict = get_option('gtranslate_custom_dict', array());
    if (!is_array($dict)) $dict = array();
    
    $en_texts = isset($_POST['gtranslate_dict']['en']) ? $_POST['gtranslate_dict']['en'] : array();
    $vi_texts = isset($_POST['gtranslate_dict']['vi']) ? $_POST['gtranslate_dict']['vi'] : array();
    
    if (is_array($en_texts)) {
        for ($i = 0; $i < count($en_texts); $i++) {
            $en = sanitize_text_field(wp_unslash($en_texts[$i]));
            $vi = sanitize_text_field(wp_unslash($vi_texts[$i]));
            if (!empty($en)) {
                if (!empty($vi)) {
                    $dict[$en] = $vi; // Cập nhật/Thêm mới
                } else {
                    unset($dict[$en]); // Nhường cho GTranslate tự xử lý
                }
            }
        }
    }
    
    update_option('gtranslate_custom_dict', $dict);
    wp_send_json_success(array('new_dict' => $dict));
}

add_action('wp_ajax_gtranslate_delete_string', 'gtranslate_delete_string_handler');
function gtranslate_delete_string_handler() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Quyền truy cập bị từ chối.');
    }
    
    $en_text = isset($_POST['en_text']) ? wp_unslash($_POST['en_text']) : '';
    if (empty($en_text)) {
        wp_send_json_error('Từ khóa không hợp lệ.');
    }
    
    $dict = get_option('gtranslate_custom_dict', array());
    if (!is_array($dict)) $dict = array();
    
    if (isset($dict[$en_text])) {
        unset($dict[$en_text]);
        update_option('gtranslate_custom_dict', $dict);
        wp_send_json_success('Đã xóa thành công.');
    } else {
        wp_send_json_error('Không tìm thấy từ khóa này trong Database.');
    }
}

add_action('wp_ajax_gtranslate_scan_url', 'gtranslate_scan_url_handler');
function gtranslate_scan_url_handler() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Quyền truy cập bị từ chối.');
    }
    
    $url = isset($_POST['scan_url']) ? esc_url_raw($_POST['scan_url']) : '';
    if (empty($url)) {
        wp_send_json_error('URL không hợp lệ.');
    }
    
    $scan_type = isset($_POST['scan_type']) ? sanitize_text_field($_POST['scan_type']) : 'url';
    $scan_post_id = isset($_POST['scan_post_id']) ? intval($_POST['scan_post_id']) : 0;
    
    $html = '';
    if ($scan_type === 'elementor_library' && $scan_post_id > 0 && class_exists('\Elementor\Plugin')) {
        // Lấy mã HTML thuần túy của template Elementor (không bị dính layout theme/header/footer)
        $html = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display($scan_post_id);
        if (empty($html)) {
            wp_send_json_error('Template này không có nội dung.');
        }
    } else {
        // Fetch HTML thông thường
        $response = wp_remote_get($url, array('timeout' => 30, 'sslverify' => false));
        if (is_wp_error($response)) {
            wp_send_json_error('Không thể truy cập URL.');
        }
        
        $html = wp_remote_retrieve_body($response);
        if (empty($html)) {
            wp_send_json_error('Trang web trả về kết quả rỗng.');
        }
    }
    
    // Xóa bớt script/style để parse nhanh hơn
    $html = preg_replace('#<script(.*?)>(.*?)</script>#is', '', $html);
    $html = preg_replace('#<style(.*?)>(.*?)</style>#is', '', $html);
    
    $dom = new DOMDocument();
    @$dom->loadHTML('<?xml encoding="utf-8" ?>' . $html, LIBXML_NOERROR | LIBXML_NOWARNING);
    
    $xpath = new DOMXPath($dom);
    
    if ($scan_type === 'elementor_library') {
        // Nếu là Template Header/Footer, HTML đã được làm sạch, không cần loại trừ thẻ
        $query = '//text()[not(ancestor::script) and not(ancestor::style)]';
    } else {
        // Nếu là trang bình thường, loại bỏ header và footer để tránh lặp từ vựng
        $query = '//text()[not(ancestor::script) and not(ancestor::style) and not(ancestor::header) and not(ancestor::footer) and not(ancestor::*[contains(@class, "elementor-location-header")]) and not(ancestor::*[contains(@class, "elementor-location-footer")])]';
    }
    
    $nodes = $xpath->query($query);
    
    $texts = array();
    foreach ($nodes as $node) {
        $text = trim($node->nodeValue);
        // Bỏ qua các chuỗi quá ngắn hoặc chỉ là số/kí tự đặc biệt
        if (strlen($text) > 2 && preg_match('/[a-zA-Z]/', $text)) {
            // Chuẩn hóa khoảng trắng
            $text = preg_replace('/\s+/', ' ', $text);
            $texts[$text] = true;
        }
    }
    
    $result = array_keys($texts);
    // Sắp xếp theo chiều dài để xử lý hiển thị tốt hơn
    usort($result, function($a, $b) {
        return strlen($b) - strlen($a);
    });
    
    wp_send_json_success($result);
}

/* --- Parse and Output JS --- */
add_action('wp_footer', 'gtranslate_custom_dictionary_script', 999);
function gtranslate_custom_dictionary_script() {
    $dict = get_option('gtranslate_custom_dict', array());
    if (!is_array($dict)) $dict = array();
    
    // Phục vụ cơ chế cũ của đoạn Script JS (nó đọc JSON dưới dạng array[vi])
    $parsed_translations = array(
        'vi' => $dict,
        'en' => array()
    );
    
    if (empty($dict)) return;
    
    ?>
<script>
/**
 * Tùy chỉnh bản dịch GTranslate (Custom Dictionary) v2.0
 */
document.addEventListener("DOMContentLoaded", function() {
    const customTranslations = <?php echo json_encode($parsed_translations, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>;

    let translateInterval;
    let previousLang = null;

    function revertCustomTranslations() {
        let reverseDict = {};
        for (let lang in customTranslations) {
            for (let originalText in customTranslations[lang]) {
                let translatedText = customTranslations[lang][originalText];
                reverseDict[translatedText] = originalText;
            }
        }

        const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, null, false);
        let node;
        let nodesToReplace = [];
        
        while (node = walker.nextNode()) {
            if (node.parentElement && node.parentElement.hasAttribute('data-custom-translated')) {
                nodesToReplace.push(node);
            }
        }

        nodesToReplace.forEach(n => {
            let text = n.nodeValue;
            let modified = false;
            
            for (let translatedText in reverseDict) {
                if (text.includes(translatedText)) {
                    text = text.split(translatedText).join(reverseDict[translatedText]);
                    modified = true;
                }
            }
            
            if (modified) {
                n.nodeValue = text;
            }
            
            if (n.parentElement) {
                n.parentElement.classList.remove('notranslate');
                n.parentElement.removeAttribute('data-custom-translated');
            }
        });
    }

    function applyCustomTranslations() {
        let currentLang = document.documentElement.lang || "en";
        if (currentLang.includes('-')) currentLang = currentLang.split('-')[0];
        
        let match = document.cookie.match(/googtrans=\/[^\/]+\/(.*?)(;|$)/);
        if (match && match[1]) {
            currentLang = match[1];
        }

        if (previousLang !== null && previousLang !== currentLang) {
            revertCustomTranslations();
        }
        previousLang = currentLang;

        if (!customTranslations[currentLang]) return;
        
        const dict = customTranslations[currentLang];

        function replaceNow() {
            const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, null, false);
            let node;
            let nodesToReplace = [];
            
            while (node = walker.nextNode()) {
                if (node.parentElement && (node.parentElement.tagName === 'SCRIPT' || node.parentElement.tagName === 'STYLE')) {
                    continue;
                }
                
                if (node.parentElement && node.parentElement.classList.contains('notranslate') && !node.parentElement.hasAttribute('data-custom-translated')) {
                    continue;
                }
                
                nodesToReplace.push(node);
            }

            nodesToReplace.forEach(n => {
                let text = n.nodeValue;
                let modified = false;
                
                for (let googleText in dict) {
                    if (text.includes(googleText)) {
                        text = text.split(googleText).join(dict[googleText]);
                        modified = true;
                    }
                }
                
                if (modified) {
                    n.nodeValue = text;
                    if (n.parentElement) {
                        n.parentElement.classList.add('notranslate');
                        n.parentElement.setAttribute('data-custom-translated', 'true');
                    }
                }
            });
        }

        replaceNow();
        
        if (translateInterval) clearInterval(translateInterval);
        let count = 0;
        translateInterval = setInterval(() => {
            replaceNow();
            count++;
            if (count > 10) clearInterval(translateInterval);
        }, 300);
    }

    const htmlNode = document.documentElement;
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.attributeName === "lang" || mutation.attributeName === "class") {
                applyCustomTranslations();
            }
        });
    });

    observer.observe(htmlNode, { attributes: true });
    
    setTimeout(applyCustomTranslations, 500);
    setTimeout(applyCustomTranslations, 1500); 
});
</script>
    <?php
}
