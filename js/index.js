document.addEventListener("DOMContentLoaded", function () {
    let startTime = new Date().getTime();
    let endTime = startTime + (60 * 60 * 1000); // ساعة واحدة

    let countdownEl = document.getElementById("countdown");

    function updateTimer() {
        let now = new Date().getTime();
        let distance = endTime - now;

        if (distance <= 0) {
            countdownEl.innerHTML = `<h3 class="text-success fw-bold">⏰ انتهى الوقت!</h3>`;
            clearInterval(timer);
            return;
        }

        let days = Math.floor(distance / (1000 * 60 * 60 * 24));
        let hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        let seconds = Math.floor((distance % (1000 * 60)) / 1000);

        countdownEl.innerHTML = `
            <div class="d-flex justify-content-center gap-3">
                <div class="p-3 bg-dark text-white rounded-4 shadow">
                    <span class="d-block fs-2 fw-bold">${days}</span>
                    <small>أيام</small>
                </div>
                <div class="p-3 bg-primary text-white rounded-4 shadow">
                    <span class="d-block fs-2 fw-bold">${hours}</span>
                    <small>ساعات</small>
                </div>
                <div class="p-3 bg-success text-white rounded-4 shadow">
                    <span class="d-block fs-2 fw-bold">${minutes}</span>
                    <small>دقايق</small>
                </div>
                <div class="p-3 bg-danger text-white rounded-4 shadow">
                    <span class="d-block fs-2 fw-bold">${seconds}</span>
                    <small>ثواني</small>
                </div>
            </div>
        `;
    }

    let timer = setInterval(updateTimer, 1000);
    updateTimer();
});


    let timer = setInterval(updateTimer, 1000);
    updateTimer();


