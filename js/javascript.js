// افزودن محصول به سبد خرید
$('.add-to-cart').on('click', function (e) {
    e.preventDefault();

    // دریافت اطلاعات محصول
    var name = $(this).data('name');
    var price = $(this).data('price');
    var description = $(this).data('description');
    var image = $(this).data('image');

    // ساخت شیء محصول
    var product = {
        name: name,
        price: price,
        description: description,
        image: image,
        quantity: 1
    };

    // دریافت سبد خرید از localStorage
    var cart = JSON.parse(localStorage.getItem('cart')) || [];
    var productIndex = cart.findIndex(p => p.name === name);

    // بررسی و به‌روزرسانی سبد خرید
    if (productIndex !== -1) {
        cart[productIndex].quantity += 1; // افزایش تعداد محصول
    } else {
        cart.push(product); // افزودن محصول جدید
    }

    // ذخیره در localStorage
    localStorage.setItem('cart', JSON.stringify(cart));

    // به‌روزرسانی تعداد محصولات در آیکون چرخ خرید
    updateCartCount();

});

// به‌روزرسانی تعداد محصولات در آیکون چرخ خرید
function updateCartCount() {
    var cart = JSON.parse(localStorage.getItem('cart')) || [];
    var totalCount = cart.reduce((sum, product) => sum + product.quantity, 0);
    $('#cart-count').text(totalCount); // نمایش تعداد محصولات
}

// به‌روزرسانی محتوای سبد خرید
function updateCart() {
    var cart = JSON.parse(localStorage.getItem('cart')) || [];
    var cartItems = $('#cart-items');
    var totalPrice = 0;

    cartItems.empty(); // پاک کردن آیتم‌های قبلی سبد خرید

    cart.forEach(function (product, index) {
        var totalItemPrice = product.price * product.quantity;
        totalPrice += totalItemPrice;

        // ایجاد ردیف جدید برای هر محصول
        var row = `
            <tr class="text-center">
                <td class="product-remove">
                    <a href="#" class="remove-item" data-index="${index}">
                        <span class="icon-close"></span>
                    </a>
                </td>
                <td class="image-prod">
                    <img src="${product.image}" alt="${product.name}">
                </td>
                <td class="product-name">
                    <h3>${product.name}</h3>
                    <p>${product.description}</p>
                </td>
                <td class="price">${product.price} تومان</td>
                <td class="quantity">
                    <div class="quantity-wrapper">
                        <input type="number" class="quantity-value"  value="${product.quantity}" min="1" max="100" data-index="${index}">
                    </div>
                </td>
                <td class="total">${totalItemPrice} تومان</td>
            </tr>
        `;
        cartItems.append(row);
    });

    // نمایش مجموع قیمت
    $('#total-price').text(totalPrice + ' تومان');
    $('#final-price').text(totalPrice + ' تومان');
}

// تغییر تعداد با ورودی
$(document).on('change', '.quantity-value', function () {
    var index = $(this).data('index');
    var newQuantity = parseInt($(this).val());
    var cart = JSON.parse(localStorage.getItem('cart')) || [];

    if (newQuantity > 0) {
        cart[index].quantity = newQuantity;
    } else {
        cart[index].quantity = 1;
    }

    // ذخیره تغییرات در localStorage
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCart(); // به‌روزرسانی صفحه سبد خرید
});


// حذف آیتم از سبد خرید
$(document).on('click', '.remove-item', function (e) {
    e.preventDefault();
    var index = $(this).data('index');
    var cart = JSON.parse(localStorage.getItem('cart')) || [];
    cart.splice(index, 1); // حذف آیتم از سبد خرید

    // ذخیره تغییرات جدید در localStorage
    localStorage.setItem('cart', JSON.stringify(cart));

    // بروزرسانی صفحه سبد خرید
    updateCart();
    updateCartCount(); // به‌روزرسانی تعداد محصولات در آیکون چرخ خرید
});

// تغییر تعداد محصول در سبد خرید
$(document).on('change', '.quantity', function () {
    var index = $(this).data('index');
    var newQuantity = parseInt($(this).val());
    var cart = JSON.parse(localStorage.getItem('cart')) || [];

    if (newQuantity > 0) {
        cart[index].quantity = newQuantity; // تغییر تعداد محصول
    } else {
        cart[index].quantity = 1; // جلوگیری از مقدار صفر یا منفی
    }

    // ذخیره تغییرات در localStorage
    localStorage.setItem('cart', JSON.stringify(cart));

    // بروزرسانی صفحه سبد خرید
    updateCart();
    updateCartCount(); // به‌روزرسانی تعداد محصولات در آیکون چرخ خرید
});

// به‌روزرسانی تعداد محصولات هنگام بارگذاری صفحه
$(document).ready(function () {
    updateCartCount();
    updateCart(); // در صورت نیاز به نمایش سبد خرید
});