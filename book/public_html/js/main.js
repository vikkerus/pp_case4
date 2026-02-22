// Основной JavaScript файл

document.addEventListener('DOMContentLoaded', function() {
    console.log('Сайт загружен');

    // Обработка формы аренды/покупки на странице книги
    const rentForm = document.querySelector('form[action="/rent"]');
    if (rentForm) {
        const typeRadios = document.querySelectorAll('input[name="type"]');
        const rentOptions = document.getElementById('rent-options');
        
        if (typeRadios && rentOptions) {
            typeRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    if (this.value === 'rent') {
                        rentOptions.style.display = 'block';
                        // Добавляем required для duration, если выбран rent
                        document.querySelectorAll('input[name="duration"]').forEach(opt => {
                            opt.required = true;
                        });
                    } else {
                        rentOptions.style.display = 'none';
                        document.querySelectorAll('input[name="duration"]').forEach(opt => {
                            opt.required = false;
                        });
                    }
                });
            });
        }
    }

    // Подтверждение удаления (если будет использоваться в админке)
    const deleteLinks = document.querySelectorAll('.delete-link');
    deleteLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (!confirm('Вы уверены, что хотите удалить?')) {
                e.preventDefault();
            }
        });
    });

    // Автоматическое скрытие сообщений об ошибках/успехе через 5 секунд
    const alerts = document.querySelectorAll('.error, .success');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });
});