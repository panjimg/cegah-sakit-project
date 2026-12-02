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

document.querySelectorAll('[data-toc-section]').forEach((section) => {
    section.dataset.observer = 'true';
});

const tocLinks = document.querySelectorAll('[data-toc-link]');
if (tocLinks.length) {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            tocLinks.forEach((link) => {
                link.classList.toggle('bg-teal-50', link.getAttribute('href') === `#${entry.target.id}`);
                link.classList.toggle('text-teal-800', link.getAttribute('href') === `#${entry.target.id}`);
            });
        });
    }, { rootMargin: '-25% 0px -65% 0px' });

    document.querySelectorAll('[data-toc-section]').forEach((section) => observer.observe(section));
}

document.querySelectorAll('.prevention-check input[type="checkbox"]').forEach((checkbox) => {
    checkbox.addEventListener('change', () => {
        const label = checkbox.closest('.prevention-check');
        label?.classList.toggle('border-teal-600', checkbox.checked);
        label?.classList.toggle('bg-teal-50', checkbox.checked);
    });
});

document.querySelectorAll('.quiz-option input[type="radio"]').forEach((radio) => {
    radio.addEventListener('change', () => {
        const fieldset = radio.closest('fieldset');
        fieldset?.querySelectorAll('.quiz-option').forEach((label) => label.classList.remove('border-teal-600', 'bg-teal-50'));
        radio.closest('.quiz-option')?.classList.add('border-teal-600', 'bg-teal-50');

        const quizForm = radio.closest('form');
        const progress = document.querySelector('#quiz-progress');
        if (quizForm && progress) {
            const fieldsets = quizForm.querySelectorAll('fieldset');
            const answered = [...fieldsets].filter((item) => item.querySelector('input[type="radio"]:checked')).length;
            const percentage = fieldsets.length ? Math.round((answered / fieldsets.length) * 100) : 0;
            progress.style.width = `${percentage}%`;
            progress.setAttribute('aria-valuenow', String(percentage));
        }
    });
});
