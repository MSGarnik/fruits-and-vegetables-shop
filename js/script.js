
//admin
$('.sale').hide();

$('.saleCheck').change(function () {
    if ($(this).is(':checked')) {
        $('.sale').show();
    } else {
        $('.sale').hide();
        $('input[name="saleValue"]').val(0);
    }
});


//user
$('.bi-suit-heart-fill').click(function() {
    if ($(this).hasClass('text-dark')) {
        $(this).removeClass('text-dark').addClass('text-danger');
    } else {
        $(this).addClass('text-dark').removeClass('text-danger');
    }
});

$('.animation').hover(
    function() {
        $(this).css({
            'transform': 'perspective(370px) scale3d(1.2, 1.2, 1.2) rotateX(15deg) rotateY(-15deg)',
            'transition': 'transform 0.5s ease-in-out'
        });
    },
    function() {
        $(this).css({
            'transform': 'none',
            'transition': 'transform 0.5s ease-in-out'
        });
    }
);


let qash = 0.0;

function calculatePrice(element, increment) {
    let inp = parseFloat(element.closest('.container').find('.inp').val());
    let price = parseFloat(element.closest('.card').find('.price').text());
    let sale = parseFloat(element.closest('.card').data('sale'));

    if (isNaN(inp) || isNaN(price)) {
        console.error('Input or price is not a number:', inp, price);
        return;
    }

    inp = (inp + increment).toFixed(1);
    let finalPrice = sale > 0 ? (price * (1 - sale / 100)) * inp : price * inp;
    finalPrice = Math.round(finalPrice);
    element.closest('.container').find('.inp').val(inp);
    element.closest('.card').find('.gin').text(finalPrice.toFixed(1) + ' Dram');

    qash = inp; 
}

$('.plus').on('click', function () {
    calculatePrice($(this), 1);
});

$('.minus').on('click', function () {
    if ($(this).closest('.container').find('.inp').val() > 0.9) {
        calculatePrice($(this), -1);
    }
});

$('.plusG').on('click', function () {
    calculatePrice($(this), 0.1);
});

$('.minusG').on('click', function () {
    if ($(this).closest('.container').find('.inp').val() > 0.0) {
        calculatePrice($(this), -0.1);
    }
});

$('.href').on('click', function(event){
    event.preventDefault();

    let gin = parseFloat($(this).closest('.card').find('.price').text());
    let zexch = parseFloat($(this).closest('.card').data('sale'));

    if (isNaN(qash) || isNaN(gin) || qash == 0) {
        console.error('Input, price, or sale is not a number:', qash, gin);
        return;
    }

    let arjeq = zexch > 0 ? (gin * (1 - zexch / 100)) * qash : gin * qash;
    
    let href = $(this).attr('href');
    let addHref ="&qash="+ qash + "&arjeq=" + arjeq.toFixed(1);
    let newHref = href + addHref;
    console.log(newHref);
    $(this).attr('href', newHref);
    window.location.href = newHref;
});

$('.like-button').on('click', function(e) {
    e.preventDefault(); // Предотвращаем переход по ссылке

    var button = $(this);
    var productId = button.data('id');

    $.ajax({
        url: 'like.php',
        type: 'GET',
        data: {
            id: productId,
            action: 'like'
        },
        success: function(response) {
            console.log(response); // Выводим ответ сервера в консоль
            var icon = button.find('i');
            if (icon.hasClass('text-dark')) {
                icon.removeClass('text-dark').addClass('text-danger');
            } else {
                icon.removeClass('text-danger').addClass('text-dark');
            }
        },
        error: function() {
            alert('Ошибка при обновлении лайка');
        }
    });
});