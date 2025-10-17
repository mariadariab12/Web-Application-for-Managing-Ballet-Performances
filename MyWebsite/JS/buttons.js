// Script pentru a trimite cererea AJAX
document.addEventListener('DOMContentLoaded', function () {
    const buttons = document.querySelectorAll('.query-btn');
    const resultContainer = document.getElementById('result-container');

    buttons.forEach(button => {
        button.addEventListener('click', function () {
            const query = this.getAttribute('data-query');

            // Creăm o cerere AJAX
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'load_results.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onload = function () {
                if (xhr.status === 200) {
                    resultContainer.innerHTML = xhr.responseText;
                }
            };
            xhr.send('query=' + encodeURIComponent(query));
        });
    });
});
