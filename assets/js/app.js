$(document).ready(function () {
    // Bắt sự kiện click vào nút "Add to cart"
    var addToCartButtons = document.querySelectorAll('.btn-cart');
    addToCartButtons.forEach(function (button) {
        button.addEventListener('click', addToCart);
    });

    function addToCart(event) {
        // Lấy ID sản phẩm từ thuộc tính data-id của phần tử cha
        var productId = event.target.closest('.product-wrap').getAttribute('data-id');

        // Gửi yêu cầu AJAX để thêm sản phẩm vào giỏ hàng
        var xhr = new XMLHttpRequest();
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4 && xhr.status === 200) {
                // Xử lý phản hồi từ máy chủ (server response)
                var response = JSON.parse(xhr.responseText);
                if (response.success) {
                    alert('Sản phẩm đã được thêm vào giỏ hàng');
                }
            }
        };
        xhr.open('POST', 'change_cart.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.send('product_id=' + encodeURIComponent(productId));
    }

    tinymce.init({
        selector: 'textarea',
        plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount',
        toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat',
    });

    $('.slider-image').each(function () {
        let img_path = './assets/img/slider/' + $(this).data('image');
        $(this).css('background-image', 'url(' + img_path + ')');
    });

    $('.owl-carousel').owlCarousel({
        loop: true,
        autoplay: true,
        autoplayTimeout: 6000,
        autoplaySpeed: 1000,
        responsive: {
            0: {
                items: 1
            }
        }
    });


    $('.products-img').each(function () {
        let img_path = './assets/img/products/' + $(this).data('img');
        $(this).css('background-image', 'url(' + img_path + ')');
    });
    $('.products-img').on('click', function (e) {
        if (!e.target.closest('.btn-primary')) {
            window.location.replace('./product_detail.php?id=' + $(this).data('id'));
        }
    });
    $('.products-name').on('click', function (e) {
        if (!e.target.closest('.btn-primary')) {
            window.location.replace('./product_detail.php?id=' + $(this).data('id'));
        }
    });

    // Page product detail
    $('.product-detail-image').css('background-image', 'url(' + './assets/img/products/' + $('.product-detail-image').data('img') + ')');


    $('.news__item-img').each(function () {
        let img_path = './assets/img/news/' + $(this).data('img');
        $(this).css('background-image', 'url(' + img_path + ')');
    });

    function coloring_stars() {
        var label_inp_need_checked = $(this);
        let id_input = $(this).attr('for');
        var prevLabels = label_inp_need_checked.prevAll('label');
        $('.product-feedback__rating label').css('color', 'grey');
        prevLabels.each(function () {
            $(this).css('color', 'yellow');
        });
        label_inp_need_checked.css('color', 'yellow');
        $('#' + id_input).prop('checked', true);
    }

    $('.product-feedback__rating label').on('mouseenter', coloring_stars);
});
