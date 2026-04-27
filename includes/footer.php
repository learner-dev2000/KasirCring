        </main>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>


<script>
document.addEventListener('DOMContentLoaded', function () {
    var toastElList = [].slice.call(document.querySelectorAll('.toast'))
    var toastList = toastElList.map(function (toastEl) {
        return new bootstrap.Toast(toastEl, { delay: 3000 })
    });
    toastList.forEach(toast => toast.show());

    // Real-time Clock
    function updateClock() {
        var now = new Date();
        var options = { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' };
        var clockElement = document.getElementById('realtime-clock');
        if(clockElement) {
            clockElement.innerText = now.toLocaleDateString('id-ID', options).replace(/\./g, ':');
        }
    }
    setInterval(updateClock, 1000);
    updateClock();
});
</script>

</body>
</html>
