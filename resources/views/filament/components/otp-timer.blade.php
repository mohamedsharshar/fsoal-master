<div x-data="{
    minutes: 2,
    seconds: 0,
    timer: null,
    init() {
        this.startTimer();
    },
    startTimer() {
        this.timer = setInterval(() => {
            if (this.seconds > 0) {
                this.seconds--;
            } else if (this.minutes > 0) {
                this.minutes--;
                this.seconds = 59;
            } else {
                clearInterval(this.timer);
            }
        }, 1000);
    },
    get formattedTime() {
        return `${this.minutes.toString().padStart(2, '0')}:${this.seconds.toString().padStart(2, '0')}`;
    }
}">
    <div class="text-center font-mono">
        <span class="text-sm font-medium">الوقت المتبقي:</span>
        <span x-text="formattedTime" 
              :class="{ 'text-red-500': minutes === 0 && seconds < 30 }" 
              class="text-lg font-bold"></span>
    </div>
</div>