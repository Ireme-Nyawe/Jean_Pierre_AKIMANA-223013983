document.addEventListener('DOMContentLoaded', function () {
    var orderForm = document.getElementById('orderform');
    if (orderForm) {
        orderForm.addEventListener('submit', function (event) {
            event.preventDefault();
            var name = document.getElementById('name').value.trim();
            var phone = document.getElementById('phone').value.trim();
            var item = document.getElementById('menu-item') ? document.getElementById('menu-item').value : '';
            if (phone.length !== 10 || !/^\d+$/.test(phone)) {
                alert('Please enter a valid 10-digit phone number.');
                return;
            }
            if (!item) {
                alert('Please select a menu item for your order.');
                return;
            }
            alert('Thank you for your order, ' + name + '! Your ' + item + ' will arrive soon.');
            orderForm.reset();
        });
    }

    var contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function (event) {
            event.preventDefault();
            var email = document.getElementById('email').value.trim();
            var message = document.getElementById('message').value.trim();
            if (email.length === 0 || !email.includes('@')) {
                alert('Please enter a valid email address.');
                return;
            }
            if (message.length < 15) {
                alert('Please enter a longer message so we can help you better.');
                return;
            }
            alert('Thank you for reaching out! We will respond to ' + email + ' soon.');
            contactForm.reset();
        });
    }
});
