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


</body>
</html>
