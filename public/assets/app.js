document.addEventListener('DOMContentLoaded', function() {
    const timerDisplay = document.getElementById('quiz-timer');
    if (timerDisplay) {
        let durationMinutes = parseInt(timerDisplay.getAttribute('data-minutes'));
        let timeRemaining = durationMinutes * 60;
        
        const updateTimer = () => {
            let minutes = Math.floor(timeRemaining / 60);
            let seconds = timeRemaining % 60;
            
            // Pad with zero
            minutes = minutes < 10 ? '0' + minutes : minutes;
            seconds = seconds < 10 ? '0' + seconds : seconds;
            
            timerDisplay.textContent = `${minutes}:${seconds}`;
            
            if (timeRemaining <= 0) {
                clearInterval(timerInterval);
                alert("Time is up! Submitting your quiz now.");
                document.getElementById('quiz-form').submit();
            }
            timeRemaining--;
        };
        
        // Initial call
        updateTimer();
        const timerInterval = setInterval(updateTimer, 1000);
    }
});
