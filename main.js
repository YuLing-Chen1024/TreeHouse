$(document).ready(function () {
    $('.InfoEdit').on('click', function () {
        $('.UserInfoList input').removeAttr('readonly');

        const originalPayment = $('#OriginalPayment').val();
        $('#PaymentInfo').val(originalPayment);
    });
    $('.AccountName').on('click', function () {
        const btnText = $(this).text().trim();

        if (btnText === '登入') {
            window.location.href = 'Login.php';
        }
    });
    $(".SearchIcon").on("click", function (e) {
        const loginStatus = $('.AccountName').text().trim();
        if (loginStatus === '登入') {
            e.preventDefault();
            alert('請先登入才能預定！');
            window.location.href = 'Login.php';
        }
        else {
            const form = $(this).closest("form").get(0);
            if (form.checkValidity()) {
                form.submit();
            } else {
                form.reportValidity();
            }
        }
    });
    $('#checkin').on('change', function () {
        const checkinVal = $(this).val();
        const checkinDate = new Date(checkinVal);
        checkinDate.setDate(checkinDate.getDate() + 1);

        // 格式化
        const year = checkinDate.getFullYear();
        const month = String(checkinDate.getMonth() + 1).padStart(2, '0');
        const day = String(checkinDate.getDate()).padStart(2, '0');
        const minCheckout = `${year}-${month}-${day}`;

        $('#checkout').attr('min', minCheckout);
    });

    // $('.order_Item_seeDetailbtn').on('click', function () {
    //     const $icon = $(this).find('.seeDetailbtn_Icon');
    //     const $detail = $(this).closest('.order_Item').find('.order_Item_Detail');

    //     const currentTransform = $icon.css('transform');

    //     const isRotated180 = currentTransform === 'matrix(-1, 0, 0, -1, 0, 0)';

    //     if (isRotated180) {
    //         $icon.css('transform', 'rotate(0deg)');
    //         $detail.fadeOut(200);
    //     } else {
    //         $icon.css('transform', 'rotate(180deg)');
    //         $detail.fadeIn(200);
    //     }
    // });


    $('.order_Item_seeDetailbtn').off('click').on('click', function () {
        const $detail = $(this).closest('.order_Item').find('.order_Item_Detail');
        const $btn = $(this);

        // 停止當前動畫，避免連點時錯誤
        $detail.stop(true, true);

        // 再根據目前 display 判斷
        if ($detail.css('display') === 'block') {
            $detail.fadeOut(200);
            $btn.text('管理或取消訂單');
        } else {
            $detail.fadeIn(200);
            $btn.text('隱藏詳細訂單');
        }
    });



    $('.Cancelbtn').click(function () {
        const orderId = $(this).data('id');
        $('#hotel_order_id').val(orderId);
        $('#cancelOrderForm').submit();

    });
    $("#checkindate").flatpickr({
        minDate: "today",
        mode: "range",
        dateFormat: "Y-m-d",
        onClose: function (selectedDates, dateStr, instance) {
        if (dateStr.includes(" to ")) {
            document.getElementById("searchForm").submit();
        }
        }
    });

    //   $('.ShowHotel').each(function () {
    //     const $showHotel = $(this);
    //     const $container = $showHotel.find('.ShowHotel_list');
    //     const $prevBtn = $showHotel.find('.prev-btn');
    //     const $nextBtn = $showHotel.find('.next-btn');

    //     $prevBtn.on('click', function () {
    //       $container.animate({ scrollLeft: '-=300' }, 400);
    //     });

    //     $nextBtn.on('click', function () {
    //       $container.animate({ scrollLeft: '+=300' }, 400);
    //     });
    //   });

});