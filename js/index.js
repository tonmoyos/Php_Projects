document.addEventListener('DOMContentLoaded', () => {
    const textContainer = document.querySelector('.textf');
    if (!textContainer) return;

    const items = Array.from(textContainer.querySelectorAll('h1, h3'));

    items.forEach((el, index) => {
        // প্রথম ও তৃতীয় লেখা বাম দিক থেকে এবং মাঝের লেখা ডান দিক থেকে আসবে
        const fromLeft = index % 2 === 0;
        const offsetX = fromLeft ? '-80px' : '80px';

        el.style.opacity = '0';
        el.style.transform = `translateX(${offsetX})`;
        el.style.transition = `transform 0.75s cubic-bezier(0.22, 1, 0.36, 1) ${index * 0.18}s, opacity 0.65s ease ${index * 0.18}s`;
    });

    // পরের ফ্রেমে স্মুথলি মূল পজিশনে নিয়ে আসা হবে
    requestAnimationFrame(() => {
        requestAnimationFrame(() => {
            items.forEach((el) => {
                el.style.opacity = '1';
                el.style.transform = 'translateX(0)';
            });
        });
    });
});