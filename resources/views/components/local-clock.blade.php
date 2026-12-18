<span
    x-data="{
        time: new Intl.DateTimeFormat('en-GB', {
            timeZone: 'Asia/Jakarta',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        }).format(new Date()),
        init() {
            setInterval(() => {
                this.time = new Intl.DateTimeFormat('en-GB', {
                    timeZone: 'Asia/Jakarta',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false
                }).format(new Date());
            }, 1000);
        }
    }"
    {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 font-mono text-[12px] text-[var(--muted)] tabular-nums']) }}
>
    <span x-text="time">00:00:00</span>
    <span>WIB</span>
</span>
