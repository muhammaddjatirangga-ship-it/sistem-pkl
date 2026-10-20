@once
    <script>
        document.querySelectorAll('.stat-card').forEach(function (card) {
            card.addEventListener('click', function (e) {
                var rect = card.getBoundingClientRect();

                var size = Math.max(rect.width, rect.height) * 1.2;

                var x = (e.clientX ?? rect.left + rect.width / 2)
                    - rect.left
                    - size / 2;

                var y = (e.clientY ?? rect.top + rect.height / 2)
                    - rect.top
                    - size / 2;

                var ripple = document.createElement('span');

                ripple.className = 'stat-card-ripple';
                ripple.style.width = size + 'px';
                ripple.style.height = size + 'px';
                ripple.style.left = x + 'px';
                ripple.style.top = y + 'px';

                card.appendChild(ripple);

                ripple.addEventListener('animationend', function () {
                    ripple.remove();
                });
            });
        });
    </script>
@endonce
