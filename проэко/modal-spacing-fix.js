function fixModalSpacing() {
    const allDescriptions = document.querySelectorAll('.modal-description, [class*="description"], .service-modal-body > div:first-child');
    allDescriptions.forEach(desc => {
        desc.style.setProperty('display', 'none', 'important');
    });

    const allGrids = document.querySelectorAll('.subservices-grid, [class*="subservices"], [class*="grid"], .service-modal-body > div:nth-child(2)');
    allGrids.forEach(grid => {
        grid.style.setProperty('margin', '0', 'important');
        grid.style.setProperty('margin-top', '0', 'important');
        grid.style.setProperty('padding-top', '0', 'important');
    });

    const modalBodies = document.querySelectorAll('.service-modal-body');
    modalBodies.forEach(body => {
        body.style.setProperty('padding', '10px 20px', 'important');

        const children = body.children;
        for (let i = 0; i < children.length; i++) {
            children[i].style.setProperty('margin-top', '0', 'important');
            children[i].style.setProperty('margin-bottom', '0', 'important');
            children[i].style.setProperty('padding-top', '0', 'important');
            if (i > 0) {
                children[i].style.setProperty('margin-top', '0', 'important');
            }
        }
    });

    // Скрываем элементы описания по их стилям
    const elementsWithBackground = document.querySelectorAll('.service-modal [style*="background"], .service-modal [style*="border-left"]');
    elementsWithBackground.forEach(el => {
        if (el.style.background && el.style.background.includes('#f8fafc')) {
            el.style.setProperty('display', 'none', 'important');
    
        }
        if (el.style.borderLeft && el.style.borderLeft.includes('#10b981')) {
            el.style.setProperty('display', 'none', 'important');

        }
    });

    // Скрываем все параграфы в модальных окнах
    const modalParagraphs = document.querySelectorAll('.service-modal p, .service-modal-body p');
    modalParagraphs.forEach(p => {
        p.style.setProperty('display', 'none', 'important');
     
    });

    // Показываем только сетки подуслуг
    const subservicesGrids = document.querySelectorAll('.subservices-grid');
    subservicesGrids.forEach(grid => {
        grid.style.setProperty('display', 'grid', 'important');
        grid.style.setProperty('margin-top', '0', 'important');
       
    });
}

// Применяем исправления при загрузке страницы
document.addEventListener('DOMContentLoaded', function () {
   
    fixModalSpacing();

    // Применяем исправления каждые 500мс в течение первых 5 секунд
    let attempts = 0;
    const maxAttempts = 10;
    const interval = setInterval(() => {
        attempts++;
        fixModalSpacing();

        if (attempts >= maxAttempts) {
            clearInterval(interval);
           
        }
    }, 500);
});

// Применяем исправления при изменении DOM
const observer = new MutationObserver(function (mutations) {
    mutations.forEach(function (mutation) {
        if (mutation.type === 'childList') {
            // Проверяем, добавились ли модальные окна
            mutation.addedNodes.forEach(function (node) {
                if (node.nodeType === 1) { // Element node
                    if (node.classList && (node.classList.contains('service-modal') ||
                        node.querySelector && node.querySelector('.service-modal'))) {
                     
                        setTimeout(fixModalSpacing, 100);
                    }
                }
            });
        }
    });
});

// Наблюдаем за изменениями в body
observer.observe(document.body, {
    childList: true,
    subtree: true
});

// Экспортируем функцию для использования в других скриптах
window.fixModalSpacing = fixModalSpacing;
