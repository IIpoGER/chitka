// Анимация появления элементов при скролле
document.addEventListener('DOMContentLoaded', function() {
    // Настройка слайдера (только если он есть на странице)
    const mainSlider = document.getElementById('mainSlider');
    if (mainSlider) {
        const carousel = new bootstrap.Carousel(mainSlider, {
            interval: 5000,
            wrap: true
        });
    }
    
    // Анимация появления элементов
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, observerOptions);
    
    // Наблюдаем за элементами с анимацией
    document.querySelectorAll('.fade-in, .slide-up').forEach(el => {
        observer.observe(el);
    });
    
    // Задержка для последовательного появления карточек статистики
    document.querySelectorAll('.slide-up').forEach((card, index) => {
        card.style.transitionDelay = `${index * 0.2}s`;
    });
    
    // Инициализация всех всплывающих окон
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
    
    // Инициализация всех подсказок
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});