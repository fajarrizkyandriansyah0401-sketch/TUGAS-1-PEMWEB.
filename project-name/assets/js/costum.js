/* ============================================
   CUSTOM JAVASCRIPT FOR PERSONAL HOME PAGE
   ============================================ */

// Wait for DOM to be fully loaded
$(document).ready(function() {
    
    // === PAGE TRANSITION ===
    $('body').fadeIn(300);
    
    // === TOAST NOTIFICATION SYSTEM ===
    window.showToast = function(message, type = 'success') {
        const icons = {
            success: 'fa-check-circle',
            error: 'fa-exclamation-circle',
            warning: 'fa-exclamation-triangle',
            info: 'fa-info-circle'
        };
        
        const colors = {
            success: '#27ae60',
            error: '#e74c3c',
            warning: '#f39c12',
            info: '#3498db'
        };
        
        const toastHTML = `
            <div class="toast-notification">
                <div class="alert alert-${type} alert-dismissible fade show" role="alert" style="background: linear-gradient(135deg, ${colors[type]}, ${colors[type]}dd);">
                    <i class="fas ${icons[type] || icons.success} me-2"></i>
                    <strong>${type.charAt(0).toUpperCase() + type.slice(1)}!</strong> ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        `;
        
        $('body').append(toastHTML);
        
        setTimeout(() => {
            $('.toast-notification').fadeOut(400, function() {
                $(this).remove();
            });
        }, 4000);
    };
    
    // === LOADING EFFECT ===
    window.showLoading = function(button) {
        const originalText = $(button).html();
        $(button).html('<span class="loading-spinner"></span> Loading...').prop('disabled', true);
        return originalText;
    };
    
    window.hideLoading = function(button, originalText) {
        $(button).html(originalText).prop('disabled', false);
    };
    
    // === BACK TO TOP ===
    if ($('#backToTop').length === 0) {
        $('body').append('<button id="backToTop" class="btn btn-primary"><i class="fas fa-arrow-up"></i></button>');
    }
    
    $(window).scroll(function() {
        if ($(this).scrollTop() > 300) {
            $('#backToTop').fadeIn(300);
        } else {
            $('#backToTop').fadeOut(300);
        }
    });
    
    $('#backToTop').click(function() {
        $('html, body').animate({ scrollTop: 0 }, 500);
    });
    
    // === FORM VALIDATION ===
    $(document).on('submit', 'form', function(e) {
        let isValid = true;
        const $form = $(this);
        
        $form.find('[required]').each(function() {
            const $field = $(this);
            const value = $field.val();
            
            if (!value || value.trim() === '') {
                $field.addClass('is-invalid');
                isValid = false;
                
                // Add shake animation
                $field.addClass('shake');
                setTimeout(() => $field.removeClass('shake'), 500);
            } else {
                $field.removeClass('is-invalid');
                
                // Email validation
                if ($field.attr('type') === 'email') {
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailRegex.test(value)) {
                        $field.addClass('is-invalid');
                        isValid = false;
                        showToast('Format email tidak valid!', 'error');
                    }
                }
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            showToast('Mohon lengkapi semua field yang diperlukan!', 'error');
        }
    });
    
    // Remove invalid class on input
    $(document).on('input', 'input, select, textarea', function() {
        $(this).removeClass('is-invalid');
    });
    
    // === ACTIVE NAVIGATION ===
    const currentPage = new URLSearchParams(window.location.search).get('page') || 'home';
    $('.nav-link').each(function() {
        const href = $(this).attr('href');
        if (href && href.includes(`page=${currentPage}`)) {
            $(this).addClass('active');
        }
    });
    
    // === SMOOTH SCROLL ===
    $(document).on('click', 'a[href^="#"]', function(e) {
        e.preventDefault();
        const target = $(this.hash);
        if (target.length) {
            $('html, body').animate({
                scrollTop: target.offset().top - 70
            }, 800);
        }
    });
    
    // === AUTO HIDE ALERTS ===
    setTimeout(() => {
        $('.alert-dismissible').alert('close');
    }, 5000);
    
    // === CARD HOVER EFFECT ===
    $('.card').each(function(index) {
        $(this).addClass('fade-in');
        $(this).attr('data-aos', 'fade-up');
        $(this).attr('data-aos-delay', index * 100);
    });
    
    // === TABLE ROW ANIMATION ===
    $('.table tbody tr').each(function(index) {
        $(this).css('animation', `slideInLeft ${0.05 * (index + 1)}s ease`);
    });
    
    // === SOCIAL CARD CLICK ===
    $(document).on('click', '.social-card', function() {
        const link = $(this).find('a').attr('href');
        if (link && link !== '#') {
            window.open(link, '_blank');
            showToast('Membuka link...', 'info');
        } else {
            showToast('Link akan segera tersedia!', 'warning');
        }
    });
    
    // === DELETE CONFIRMATION ===
    $(document).on('click', 'a[href*="delete"]', function(e) {
        const $row = $(this).closest('tr');
        const itemName = $row.find('td:eq(2)').text().trim() || 
                        $row.find('td:eq(1)').text().trim() || 
                        'data ini';
        
        if (!confirm(`⚠️ Peringatan!\n\nApakah Anda yakin ingin menghapus "${itemName}"?\n\nData yang dihapus tidak dapat dikembalikan!`)) {
            e.preventDefault();
        }
    });
    
    // === TOOLTIP INITIALIZATION ===
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // === POPOVER INITIALIZATION ===
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function(popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
    
    // === COPY TO CLIPBOARD ===
    window.copyToClipboard = function(text) {
        navigator.clipboard.writeText(text).then(() => {
            showToast('Teks berhasil disalin!', 'success');
        }).catch(() => {
            showToast('Gagal menyalin teks!', 'error');
        });
    };
    
    // === EXPORT TO CSV ===
    window.exportToCSV = function(tableId, filename = 'data.csv') {
        const table = document.querySelector(tableId);
        const rows = table.querySelectorAll('tr');
        const csv = [];
        
        rows.forEach(row => {
            const cols = row.querySelectorAll('td, th');
            const rowArray = [];
            cols.forEach(col => {
                let text = col.innerText.replace(/"/g, '""');
                rowArray.push('"' + text + '"');
            });
            csv.push(rowArray.join(','));
        });
        
        const blob = new Blob([csv.join('\n')], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        
        link.href = url;
        link.setAttribute('download', filename);
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
        
        showToast('Data berhasil diekspor!', 'success');
    };
    
    // === PRINT FUNCTION ===
    window.printTable = function(tableId, title = 'Data') {
        const printContent = document.querySelector(tableId).outerHTML;
        const printWindow = window.open('', '_blank');
        
        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>${title}</title>
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                <style>
                    body { padding: 20px; }
                    table { width: 100%; border-collapse: collapse; }
                    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                    th { background: #2c3e50; color: white; }
                    @media print {
                        body { margin: 0; padding: 15px; }
                        .no-print { display: none; }
                    }
                </style>
            </head>
            <body>
                <div class="container">
                    <h2 style="text-align:center; margin-bottom:20px;">${title}</h2>
                    ${printContent}
                    <p style="text-align:center; margin-top:20px; color:#666;">
                        Dicetak pada: ${new Date().toLocaleString()}
                    </p>
                </div>
                <script>
                    window.onload = function() {
                        window.print();
                        setTimeout(function() { window.close(); }, 500);
                    };
                <\/script>
            </body>
            </html>
        `);
        
        printWindow.document.close();
        showToast('Mempersiapkan halaman print...', 'info');
    };
    
    // === SEARCH FUNCTION ===
    window.searchData = function(inputId, baseUrl) {
        const searchValue = document.getElementById(inputId).value;
        window.location.href = `${baseUrl}&search=${encodeURIComponent(searchValue)}`;
    };
    
    // === RESET FORM ===
    window.resetForm = function(formId) {
        document.getElementById(formId).reset();
        showToast('Form telah direset', 'info');
    };
    
    // === CHARACTER COUNTER ===
    window.initCharCounter = function(textareaId, counterId, maxLength = 500) {
        const textarea = document.getElementById(textareaId);
        const counter = document.getElementById(counterId);
        
        if (textarea && counter) {
            textarea.addEventListener('input', function() {
                const count = this.value.length;
                counter.textContent = `${count}/${maxLength}`;
                
                if (count > maxLength) {
                    counter.classList.add('text-danger');
                    this.value = this.value.substring(0, maxLength);
                    counter.textContent = `${maxLength}/${maxLength}`;
                    showToast(`Maksimal ${maxLength} karakter!`, 'warning');
                } else {
                    counter.classList.remove('text-danger');
                }
            });
        }
    };
    
    // === DARK MODE TOGGLE ===
    window.toggleDarkMode = function() {
        $('body').toggleClass('dark-mode');
        const isDark = $('body').hasClass('dark-mode');
        localStorage.setItem('darkMode', isDark);
        showToast(`Mode ${isDark ? 'Gelap' : 'Terang'} diaktifkan`, 'info');
    };
    
    // Check saved dark mode
    if (localStorage.getItem('darkMode') === 'true') {
        $('body').addClass('dark-mode');
    }
    
    // === TYPING ANIMATION ===
    window.startTypingAnimation = function(elementId, texts, speed = 100) {
        let index = 0;
        let charIndex = 0;
        let isDeleting = false;
        const element = document.getElementById(elementId);
        
        if (!element) return;
        
        function type() {
            const currentText = texts[index];
            if (isDeleting) {
                element.textContent = currentText.substring(0, charIndex - 1);
                charIndex--;
            } else {
                element.textContent = currentText.substring(0, charIndex + 1);
                charIndex++;
            }
            
            if (!isDeleting && charIndex === currentText.length) {
                isDeleting = true;
                setTimeout(type, 2000);
            } else if (isDeleting && charIndex === 0) {
                isDeleting = false;
                index = (index + 1) % texts.length;
                setTimeout(type, 500);
            } else {
                setTimeout(type, isDeleting ? speed / 2 : speed);
            }
        }
        
        type();
    };
    
    // === SCROLL REVEAL ===
    const reveals = document.querySelectorAll('.reveal');
    
    function reveal() {
        reveals.forEach(element => {
            const windowHeight = window.innerHeight;
            const elementTop = element.getBoundingClientRect().top;
            const elementVisible = 150;
            
            if (elementTop < windowHeight - elementVisible) {
                element.classList.add('active');
            }
        });
    }
    
    $('.card, .social-card, .stat-card').addClass('reveal');
    window.addEventListener('scroll', reveal);
    reveal();
    
    // === FIX MODAL BACKDROP ===
    $(document).on('shown.bs.modal', '.modal', function() {
        $('body').addClass('modal-open');
    });
    
    $(document).on('hidden.bs.modal', '.modal', function() {
        $('body').removeClass('modal-open');
        $('.modal-backdrop').remove();
    });
    
    // === RESPONSIVE TABLE FIX ===
    function fixTableResponsive() {
        if ($(window).width() < 768) {
            $('.table-responsive').each(function() {
                if (!$(this).hasClass('manual-scroll')) {
                    $(this).addClass('manual-scroll');
                }
            });
        }
    }
    
    fixTableResponsive();
    $(window).resize(fixTableResponsive);
    
    // === PASSWORD TOGGLE ===
    window.togglePassword = function(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    };
    
    // === CONSOLE LOG ===
    console.log('%c✨ Personal Website Loaded Successfully! ✨', 'color: #3498db; font-size: 16px; font-weight: bold;');
    console.log('%cMade with ❤️ using Bootstrap 5', 'color: #27ae60; font-size: 12px;');
    
    // === ANALYTICS (Optional) ===
    if (typeof gtag !== 'undefined') {
        gtag('event', 'page_view', {
            'page_title': document.title,
            'page_location': window.location.href
        });
    }
});

// === ERROR HANDLING ===
window.addEventListener('error', function(e) {
    console.error('JavaScript Error:', e.message, e.filename, e.lineno);
    if (typeof showToast !== 'undefined') {
        // showToast('Terjadi kesalahan teknis. Silakan refresh halaman.', 'error');
    }
});

// === PERFORMANCE MONITORING ===
if (window.performance && window.performance.timing) {
    window.addEventListener('load', function() {
        const timing = window.performance.timing;
        const loadTime = timing.loadEventEnd - timing.navigationStart;
        console.log(`⏱️ Page load time: ${loadTime}ms`);
        
        if (loadTime > 3000) {
            console.warn('⚠️ Page load time is high! Consider optimizing.');
        }
    });
}

// === ADD SHAKE ANIMATION CSS ===
const style = document.createElement('style');
style.textContent = `
    .shake {
        animation: shake 0.5s ease-in-out;
    }
    
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }
    
    .reveal {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.6s ease;
    }
    
    .reveal.active {
        opacity: 1;
        transform: translateY(0);
    }
    
    .is-invalid {
        border-color: #e74c3c !important;
        animation: shake 0.3s ease;
    }
`;
document.head.appendChild(style);