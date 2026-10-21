/**
 * Miwako & Miwako A+ Vietnam - Core Interactive Behaviors
 * Handles Scroll Reveals, Consultation/Order Forms, Toasts, FAQ Accordions, and Gallery Lightbox.
 */

document.addEventListener('DOMContentLoaded', () => {
    initScrollReveal();
    initBookingForms();
    initFAQAccordions();
});

function initScrollReveal() {
    const elements = document.querySelectorAll('.reveal');
    if (!elements.length) return;

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
    );

    elements.forEach((el) => observer.observe(el));
}

function initBookingForms() {
    const forms = document.querySelectorAll('[data-miwako-booking-form]');
    forms.forEach((form) => {
        form.addEventListener('submit', (e) => {
            e.preventDefault();

            const parentName = form.querySelector('[name="parentName"]')?.value || '';
            const phone = form.querySelector('[name="phone"]')?.value || '';
            const childAge = form.querySelector('[name="childAge"]')?.value || '';
            const productInterest = form.querySelector('[name="productInterest"]')?.value || 'Miwako & Miwako A+';
            const concern = form.querySelector('[name="concern"]')?.value || '';
            const source = form.getAttribute('data-source') || window.location.pathname;

            if (!parentName.trim() || !phone.trim()) {
                window.showToast('Vui lòng nhập đầy đủ Họ tên và Số điện thoại liên hệ.', 'error');
                return;
            }

            if (window.miwakoDB) {
                window.miwakoDB.addBooking({
                    parentName,
                    phone,
                    childAge,
                    productInterest,
                    concern,
                    source
                });
            }

            const successBox = form.parentElement.querySelector('[data-booking-success]');
            if (successBox) {
                form.classList.add('hidden');
                successBox.classList.remove('hidden');
            } else {
                window.showToast('Đăng ký thành công! Chuyên viên Dinh dưỡng Miwako Việt Nam sẽ liên hệ sớm nhất.');
                form.reset();
            }
        });
    });
}

function initFAQAccordions() {
    const faqButtons = document.querySelectorAll('[data-faq-toggle]');
    faqButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const content = btn.nextElementSibling;
            const icon = btn.querySelector('[data-faq-icon]');
            const isOpen = !content.classList.contains('hidden');

            if (isOpen) {
                content.classList.add('hidden');
                if (icon) icon.style.transform = 'rotate(0deg)';
            } else {
                content.classList.remove('hidden');
                if (icon) icon.style.transform = 'rotate(180deg)';
            }
        });
    });
}

window.showToast = function (message, type = 'success') {
    let container = document.getElementById('miwako-toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'miwako-toast-container';
        container.className = 'fixed top-20 right-4 z-[10000] flex flex-col gap-2 max-w-sm w-full pointer-events-none';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    const bgClass = type === 'error' ? 'bg-red-800 text-white' : 'bg-[#0D3B2E] text-[#E8E286] border border-[#E8E286]/40';
    toast.className = `${bgClass} px-5 py-3.5 rounded-2xl shadow-2xl text-xs sm:text-sm font-bold flex items-center justify-between gap-3 pointer-events-auto transition-all duration-300`;
    toast.innerHTML = `
        <span>${message}</span>
        <button type="button" class="opacity-70 hover:opacity-100" onclick="this.parentElement.remove()">✕</button>
    `;

    container.appendChild(toast);
    setTimeout(() => {
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 300);
    }, 4200);
};
