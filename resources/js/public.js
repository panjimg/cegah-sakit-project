const themeToggle = document.querySelector('#theme-toggle');

themeToggle?.addEventListener('click', () => {
    const isDark = document.documentElement.classList.toggle('dark');
    localStorage.setItem('theme', isDark ? 'dark' : 'light');
});

document.querySelectorAll('.share-button').forEach((button) => {
    button.addEventListener('click', async () => {
        const shareData = {
            title: button.dataset.shareTitle || document.title,
            url: window.location.href,
        };

        if (navigator.share) {
            try {
                await navigator.share(shareData);
                return;
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
            }
        }

        if (navigator.clipboard?.writeText) {
            await navigator.clipboard.writeText(shareData.url);
            button.textContent = 'Tautan disalin';
        } else {
            window.prompt('Salin tautan ini:', shareData.url);
        }
    });
});

const bmiForm = document.querySelector('#bmi-form');

bmiForm?.addEventListener('submit', (event) => {
    event.preventDefault();

    const weight = Number(document.querySelector('#weight').value);
    const heightInMeters = Number(document.querySelector('#height').value) / 100;
    const result = document.querySelector('#bmi-result');

    if (!Number.isFinite(weight) || !Number.isFinite(heightInMeters) || weight <= 0 || heightInMeters <= 0) {
        result.textContent = 'Masukkan berat dan tinggi badan yang valid.';
    } else {
        const bmi = weight / (heightInMeters * heightInMeters);
        const category = bmi < 18.5 ? 'di bawah rentang umum' : bmi < 25 ? 'dalam rentang umum' : bmi < 30 ? 'di atas rentang umum' : 'jauh di atas rentang umum';
        result.textContent = `BMI Anda ${bmi.toFixed(1)} (${category}). Hasil ini bukan diagnosis.`;
    }

    result.classList.remove('hidden');
});
