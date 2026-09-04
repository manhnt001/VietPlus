<?php
/**
 * The template for displaying the footer.
 *
 * Contains the body & html closing tags.
 *
 * @package HelloElementor
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) {
	if ( hello_elementor_display_header_footer() ) {
		if ( did_action( 'elementor/loaded' ) && hello_header_footer_experiment_active() ) {
			get_template_part( 'template-parts/dynamic-footer' );
		} else {
			get_template_part( 'template-parts/footer' );
		}
	}
}
?>
<style>
#back-to-top {
    position: fixed;
    bottom: 20px;
    right: 20px;
    opacity: 0;
    visibility: hidden;
    background: #F09218;
    color: #fff;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    cursor: pointer;
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
}
#back-to-top.show {
    opacity: 1;
    visibility: visible;
}
#back-to-top:hover {
    background: #df983c;
}
#back-to-top svg {
    margin-top: -2px; /* Dịch mũi tên lên 1 chút để cân bằng thị giác */
}

/* Custom CSS for Single Post Headings */
</style>

<div id="back-to-top" title="Lên đầu trang">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <path d="M18 15l-6-6-6 6"/>
    </svg>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    var backToTopButton = document.getElementById("back-to-top");
    
    window.addEventListener("scroll", function() {
        if (window.pageYOffset > 300) {
            backToTopButton.classList.add("show");
        } else {
            backToTopButton.classList.remove("show");
        }
    });
    
    backToTopButton.addEventListener("click", function() {
        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });
    });
});
</script>


<?php wp_footer(); ?>

<!-- AOS Animation Library -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
(function() {
    // Chỉ lấy các Widget trong phần nội dung chính (tránh đụng chạm layout gốc của Elementor)
    const widgets = document.querySelectorAll('.elementor-widget:not(.animated)');
    
    widgets.forEach((w, index) => {
        // Loại bỏ hoàn toàn hiệu ứng cho Header và Footer
        if (w.closest('header') || w.closest('footer') || w.closest('.elementor-location-header') || w.closest('.elementor-location-footer')) {
            return;
        }

        // Xử lý đặc biệt cho Widget HTML hoặc Text Editor (vì nội dung bên trong thường rất dài)
        if (w.classList.contains('elementor-widget-html') || w.classList.contains('elementor-widget-text-editor')) {
            // Lấy trực tiếp các thẻ văn bản/hình ảnh bên trong để tạo hiệu ứng lần lượt
            const innerElements = w.querySelectorAll('p, h2, h3, h4, h5, img, ul > li');
            
            if (innerElements.length > 0) {
                innerElements.forEach(inner => {
                    inner.setAttribute('data-aos', 'fade-up');
                    inner.setAttribute('data-aos-duration', '800'); 
                    inner.setAttribute('data-aos-once', 'true'); 
                });
                return; // Đã xử lý xong các thẻ con, bỏ qua khối bao ngoài
            }
            // Nếu đoạn HTML không chứa các thẻ trên (chỉ là div rỗng hoặc text trần), nó sẽ tự động chạy tiếp xuống dưới để bắt hiệu ứng cho cả khối
        }

        // Dùng duy nhất hiệu ứng 'fade-up' (lướt mượt từ dưới lên) cho mọi khối Elementor tiêu chuẩn
        w.setAttribute('data-aos', 'fade-up');
        w.setAttribute('data-aos-duration', '800'); 
        w.setAttribute('data-aos-once', 'true'); 
    });

    // Khởi tạo AOS
    setTimeout(function() {
        if (typeof AOS !== 'undefined') {
            AOS.init({
                offset: 50, // Cuộn xuống 50px là kích hoạt
                easing: 'ease-out-cubic', 
            });
            setTimeout(() => AOS.refresh(), 500);
        }
    }, 100);
})();
</script>



<script>
/**
 * Tùy chỉnh bản dịch GTranslate (Custom Dictionary)

 */
document.addEventListener("DOMContentLoaded", function() {
    // 1. TỪ ĐIỂN CỦA BẠN: Khai báo các từ bạn muốn đổi tại đây
    const customTranslations = {
        "en": {
            // Lưu ý: Đây là phần dành riêng cho giao diện Tiếng Anh.
            // Không để Tiếng Việt ở đây! 
        },
        "vi": {
            // Đây là phần dành cho giao diện Tiếng Việt. Hệ thống sẽ ép dịch sang Tiếng Việt ở đây.
            "OEM / Private Label": "Sản xuất gia công",
			"Our Capabilities": "Năng lực",
			"No. 75, Hai Au 2, Vinhomes Ocean Park, Gia Lam Commune, Hanoi, Vietnam": "Số 75, Hải Âu 2, Vinhome Ocean Park, Gia Lâm, Hà Nội"
        },
        "ja": {
            // Dành cho Tiếng Nhật
        }
    };

    // Biến lưu trữ interval để xoá khi đổi ngôn ngữ
    let translateInterval;
    let previousLang = null;

    // Hàm khôi phục lại văn bản gốc trước khi áp dụng ngôn ngữ mới
    function revertCustomTranslations() {
        let reverseDict = {};
        for (let lang in customTranslations) {
            for (let originalText in customTranslations[lang]) {
                let translatedText = customTranslations[lang][originalText];
                // Từ điển đảo ngược: Bản dịch -> Bản gốc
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
            
            // Xóa dấu vết để GTranslate có quyền dịch lại thẻ này
            if (n.parentElement) {
                n.parentElement.classList.remove('notranslate');
                n.parentElement.removeAttribute('data-custom-translated');
            }
        });
    }

    function applyCustomTranslations() {
        // Ưu tiên đọc ngôn ngữ đích từ Cookie của GTranslate (đây là cách chuẩn nhất vì nhiều khi GTranslate không đổi thẻ lang)
        let currentLang = document.documentElement.lang || "en";
        if (currentLang.includes('-')) currentLang = currentLang.split('-')[0];
        
        let match = document.cookie.match(/googtrans=\/[^\/]+\/(.*?)(;|$)/);
        if (match && match[1]) {
            currentLang = match[1];
        }

        // Nếu người dùng vừa đổi ngôn ngữ, tiến hành khôi phục bản gốc trước
        if (previousLang !== null && previousLang !== currentLang) {
            revertCustomTranslations();
        }
        previousLang = currentLang;

        if (!customTranslations[currentLang]) return;
        
        const dict = customTranslations[currentLang];

        // Hàm quét và thay thế
        function replaceNow() {
            const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, null, false);
            let node;
            let nodesToReplace = [];
            
            while (node = walker.nextNode()) {
                if (node.parentElement && (node.parentElement.tagName === 'SCRIPT' || node.parentElement.tagName === 'STYLE')) {
                    continue;
                }
                
                // Nếu thẻ đã có sẵn class notranslate (không phải do ta tự thêm), thì bỏ qua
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
                    // Mấu chốt: Thêm class notranslate vào thẻ cha để cấm GTranslate đè lại bản dịch của ta
                    if (n.parentElement) {
                        n.parentElement.classList.add('notranslate');
                        n.parentElement.setAttribute('data-custom-translated', 'true'); // Đánh dấu để gỡ ra khi đổi ngôn ngữ
                    }
                }
            });
        }

        // Chạy ngay lập tức
        replaceNow();
        
        // Chạy liên tục mỗi 300ms trong vòng 3 giây để CHẮC CHẮN đè được GTranslate (do GTranslate dịch ngầm khá chậm)
        if (translateInterval) clearInterval(translateInterval);
        let count = 0;
        translateInterval = setInterval(() => {
            replaceNow();
            count++;
            if (count > 10) clearInterval(translateInterval);
        }, 300);
    }

    // 2. Theo dõi khi GTranslate thực hiện dịch
    const htmlNode = document.documentElement;
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.attributeName === "lang" || mutation.attributeName === "class") {
                applyCustomTranslations();
            }
        });
    });

    observer.observe(htmlNode, { attributes: true });
    
    // 3. Chạy lần đầu khi load trang
    setTimeout(applyCustomTranslations, 500);
    setTimeout(applyCustomTranslations, 1500); // Back-up thêm 1 lần nữa
});
</script>

</body>
</html>
