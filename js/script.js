// script.js - Общие функции для всего сайта

document.addEventListener('DOMContentLoaded', function() {
    
    // 1. Активное меню (подсветка текущей страницы)
    const currentPage = window.location.pathname.split('/').pop() || 'index.html';
    const navLinks = document.querySelectorAll('.nav-link');
    
    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href === currentPage || 
            (currentPage === '' && href === 'index.html') ||
            (currentPage === 'schedule.php' && href === 'schedule.php')) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });

    // 2. Бургер-меню
    const burger = document.querySelector('.burger');
    const navList = document.querySelector('.nav-list');
    
    if (burger && navList) {
        burger.addEventListener('click', function() {
            navList.classList.toggle('active');
            const spans = burger.querySelectorAll('span');
            if (navList.classList.contains('active')) {
                spans[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
                spans[1].style.opacity = '0';
                spans[2].style.transform = 'rotate(-45deg) translate(7px, -6px)';
            } else {
                spans[0].style.transform = 'none';
                spans[1].style.opacity = '1';
                spans[2].style.transform = 'none';
            }
        });
    }

    // 3. Плавное появление карточек
    const cards = document.querySelectorAll('.card, .news-card');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });
    
    cards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(card);
    });

    // 4. Валидация формы на странице контактов
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            let isValid = true;
            const name = document.getElementById('name');
            const email = document.getElementById('email');
            const message = document.getElementById('message');
            const emailPattern = /^[^\s@]+@([^\s@.,]+\.)+[^\s@.,]{2,}$/;
            
            if (name.value.trim() === '') {
                showError(name, 'Введите ваше имя');
                isValid = false;
            } else {
                clearError(name);
            }
            
            if (email.value.trim() === '') {
                showError(email, 'Введите ваш email');
                isValid = false;
            } else if (!emailPattern.test(email.value)) {
                showError(email, 'Введите корректный email');
                isValid = false;
            } else {
                clearError(email);
            }
            
            if (message.value.trim() === '') {
                showError(message, 'Введите сообщение');
                isValid = false;
            } else {
                clearError(message);
            }
            
            if (isValid) {
                alert('Спасибо! Ваше сообщение отправлено. Мы свяжемся с вами в ближайшее время.');
                contactForm.reset();
            }
        });
    }
    
    function showError(input, text) {
        const formGroup = input.closest('.form-group');
        let error = formGroup.querySelector('.error-message');
        if (!error) {
            error = document.createElement('div');
            error.className = 'error-message';
            error.style.color = '#dc3545';
            error.style.fontSize = '12px';
            error.style.marginTop = '5px';
            formGroup.appendChild(error);
        }
        error.textContent = text;
        input.style.borderColor = '#dc3545';
    }
    
    function clearError(input) {
        const formGroup = input.closest('.form-group');
        const error = formGroup.querySelector('.error-message');
        if (error) error.remove();
        input.style.borderColor = '#ddd';
    }
});