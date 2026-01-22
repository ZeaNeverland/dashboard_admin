import './bootstrap';

// ====================================
// THEME TOGGLE FUNCTIONALITY
// ====================================
document.addEventListener('DOMContentLoaded', function() {
    const themeToggle = document.getElementById('theme-toggle');
    const html = document.documentElement;
    const iconLight = document.getElementById('theme-icon-light');
    const iconDark = document.getElementById('theme-icon-dark');

    // Load saved theme
    const savedTheme = localStorage.getItem('theme') || 'light';
    if (savedTheme === 'dark') {
        html.classList.add('dark');
        if (iconLight && iconDark) {
            iconLight.classList.add('hidden');
            iconDark.classList.remove('hidden');
        }
    }

    // Toggle theme
    if (themeToggle) {
        themeToggle.addEventListener('click', function() {
            html.classList.toggle('dark');

            if (html.classList.contains('dark')) {
                localStorage.setItem('theme', 'dark');
                if (iconLight && iconDark) {
                    iconLight.classList.add('hidden');
                    iconDark.classList.remove('hidden');
                }
            } else {
                localStorage.setItem('theme', 'light');
                if (iconLight && iconDark) {
                    iconLight.classList.remove('hidden');
                    iconDark.classList.add('hidden');
                }
            }
        });
    }

    // ====================================
    // RIGHT SIDEBAR TOGGLE
    // ====================================
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const rightSidebar = document.querySelector('aside:last-of-type');

    if (sidebarToggle && rightSidebar) {
        let isOpen = true;

        sidebarToggle.addEventListener('click', function() {
            isOpen = !isOpen;

            if (isOpen) {
                rightSidebar.classList.remove('hidden');
                rightSidebar.style.transform = 'translateX(0)';
            } else {
                rightSidebar.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    rightSidebar.classList.add('hidden');
                }, 300);
            }
        });
    }

    // ====================================
    // FAVORITES/RECENTLY TABS
    // ====================================
    const tabButtons = document.querySelectorAll('.flex.mb-4.border-b button');

    tabButtons.forEach((button, index) => {
        button.addEventListener('click', function() {
            // Remove active state from all buttons
            tabButtons.forEach(btn => {
                btn.classList.remove('border-gray-900', 'dark:border-white', 'text-gray-700', 'dark:text-gray-300');
                btn.classList.add('text-gray-500', 'dark:text-gray-400');
                btn.style.borderBottomWidth = '0';
            });

            // Add active state to clicked button
            this.classList.remove('text-gray-500', 'dark:text-gray-400');
            this.classList.add('border-gray-900', 'dark:border-white', 'text-gray-700', 'dark:text-gray-300');
            this.style.borderBottomWidth = '2px';
        });
    });

    // ====================================
    // DROPDOWN FILTER ANIMATION
    // ====================================
    const filterSelect = document.querySelector('select');

    if (filterSelect) {
        filterSelect.addEventListener('change', function() {
            // Add loading animation
            this.style.opacity = '0.5';

            setTimeout(() => {
                this.style.opacity = '1';
                // Here you can add AJAX call to update dashboard data
                console.log('Filter changed to:', this.value);
            }, 300);
        });
    }

    // ====================================
    // CARD HOVER EFFECTS
    // ====================================
    const cards = document.querySelectorAll('.card-hover');

    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
            this.style.transition = 'all 0.3s ease';
        });

        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });

    // ====================================
    // ANIMATED NUMBER COUNTING
    // ====================================
    function animateNumber(element, start, end, duration) {
        const startTime = performance.now();
        const difference = end - start;

        function updateNumber(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);

            // Easing function for smooth animation
            const easeOutQuart = 1 - Math.pow(1 - progress, 4);
            const current = Math.floor(start + (difference * easeOutQuart));

            element.textContent = current.toLocaleString();

            if (progress < 1) {
                requestAnimationFrame(updateNumber);
            } else {
                element.textContent = end.toLocaleString();
            }
        }

        requestAnimationFrame(updateNumber);
    }

    // Animate numbers in stat cards
    const statNumbers = document.querySelectorAll('.card-hover .text-3xl');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const element = entry.target;
                const endValue = parseInt(element.textContent.replace(/,/g, ''));
                animateNumber(element, 0, endValue, 2000);
                observer.unobserve(element);
            }
        });
    }, { threshold: 0.5 });

    statNumbers.forEach(number => {
        observer.observe(number);
    });

    // ====================================
    // NOTIFICATION INTERACTIONS
    // ====================================
    const notifications = document.querySelectorAll('aside:last-of-type li');

    notifications.forEach(notification => {
        notification.addEventListener('click', function() {
            this.style.backgroundColor = 'rgba(59, 130, 246, 0.1)';

            setTimeout(() => {
                this.style.backgroundColor = '';
            }, 500);
        });
    });

    // ====================================
    // CONTACT LIST INTERACTIONS
    // ====================================
    const contacts = document.querySelectorAll('aside:last-of-type ul:last-of-type li');

    contacts.forEach(contact => {
        contact.addEventListener('click', function() {
            // Remove active state from all contacts
            contacts.forEach(c => {
                c.classList.remove('bg-blue-50', 'dark:bg-blue-900/20');
            });

            // Add active state to clicked contact
            this.classList.add('bg-blue-50', 'dark:bg-blue-900/20');

            console.log('Contact selected:', this.textContent.trim());
        });
    });

    // ====================================
    // SEARCH FUNCTIONALITY
    // ====================================
    const searchInput = document.querySelector('input[type="text"][placeholder="Search"]');

    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();

            if (searchTerm.length > 0) {
                console.log('Searching for:', searchTerm);
                // Here you can implement actual search functionality

                // Visual feedback
                this.style.borderColor = '#3B82F6';
            } else {
                this.style.borderColor = '';
            }
        });

        // Search on Enter key
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const searchTerm = this.value.trim();

                if (searchTerm) {
                    console.log('Executing search for:', searchTerm);
                    // Implement search logic here

                    // Show search results animation
                    document.body.style.cursor = 'wait';
                    setTimeout(() => {
                        document.body.style.cursor = '';
                        alert(`Search results for: ${searchTerm}`);
                    }, 500);
                }
            }
        });
    }

    // ====================================
    // SIDEBAR MENU INTERACTIONS
    // ====================================
    const menuItems = document.querySelectorAll('nav a');

    menuItems.forEach(item => {
        item.addEventListener('click', function(e) {
            // Don't prevent default for actual navigation

            // Add ripple effect
            const ripple = document.createElement('span');
            ripple.classList.add('ripple');

            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;

            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.style.position = 'absolute';

            this.style.position = 'relative';
            this.style.overflow = 'hidden';
            this.appendChild(ripple);

            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });

    // ====================================
    // ANIMATE NUMBERS ON LOAD
    // ====================================
    function animateValue(element, start, end, duration) {
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            const value = Math.floor(progress * (end - start) + start);
            element.textContent = value.toLocaleString();
            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        };
        window.requestAnimationFrame(step);
    }

    // ====================================
    // PROGRESS BAR ANIMATION
    // ====================================
    const progressBars = document.querySelectorAll('.progress-bar-animation');

    const observerOptions = {
        threshold: 0.5
    };

    const progressObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.width = entry.target.style.getPropertyValue('--progress-width') || '100%';
            }
        });
    }, observerOptions);

    progressBars.forEach(bar => {
        progressObserver.observe(bar);
    });

    // ====================================
    // SMOOTH SCROLL
    // ====================================
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // ====================================
    // KEYBOARD SHORTCUTS
    // ====================================
    document.addEventListener('keydown', function(e) {
        // Ctrl/Cmd + K for search
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            if (searchInput) {
                searchInput.focus();
            }
        }

        // Ctrl/Cmd + B for sidebar toggle
        if ((e.ctrlKey || e.metaKey) && e.key === 'b') {
            e.preventDefault();
            if (sidebarToggle) {
                sidebarToggle.click();
            }
        }

        // Ctrl/Cmd + D for dark mode toggle
        if ((e.ctrlKey || e.metaKey) && e.key === 'd') {
            e.preventDefault();
            if (themeToggle) {
                themeToggle.click();
            }
        }
    });

    // ====================================
    // REAL-TIME CLOCK (Optional)
    // ====================================
    function updateClock() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('en-US', {
            hour: '2-digit',
            minute: '2-digit'
        });

        const clockElement = document.getElementById('live-clock');
        if (clockElement) {
            clockElement.textContent = timeString;
        }
    }

    // Update clock every minute
    updateClock();
    setInterval(updateClock, 60000);

    // ====================================
    // CHART TOOLTIPS
    // ====================================

    // Total Users Chart Tooltip
    const chartPoints = document.querySelectorAll('.chart-point');
    const tooltip = document.getElementById('chart-tooltip');
    const tooltipMonth = document.getElementById('tooltip-month');
    const tooltipValue = document.getElementById('tooltip-value');

    if (chartPoints.length > 0 && tooltip) {
        chartPoints.forEach(point => {
            point.addEventListener('mouseenter', function(e) {
                const month = this.getAttribute('data-month');
                const value = this.getAttribute('data-value');

                tooltipMonth.textContent = month;
                tooltipValue.textContent = `Users: ${value}`;

                tooltip.classList.remove('hidden');

                // Position tooltip near the point
                const rect = this.getBoundingClientRect();
                const chartRect = document.getElementById('total-users-chart').getBoundingClientRect();
                tooltip.style.left = (rect.left - chartRect.left) + 'px';
                tooltip.style.top = (rect.top - chartRect.top - 40) + 'px';
            });

            point.addEventListener('mouseleave', function() {
                tooltip.classList.add('hidden');
            });
        });
    }

    // Bar Chart Tooltip
    const barHovers = document.querySelectorAll('.bar-hover');
    const barTooltip = document.getElementById('bar-tooltip');
    const barTooltipDevice = document.getElementById('bar-tooltip-device');
    const barTooltipValue = document.getElementById('bar-tooltip-value');

    if (barHovers.length > 0 && barTooltip) {
        barHovers.forEach(bar => {
            bar.addEventListener('mouseenter', function(e) {
                const device = this.getAttribute('data-device');
                const value = this.getAttribute('data-value');

                barTooltipDevice.textContent = device;
                barTooltipValue.textContent = `Users: ${value}`;

                barTooltip.classList.remove('hidden');

                // Highlight bar
                this.style.opacity = '0.7';
                this.style.transition = 'opacity 0.2s ease';

                // Position tooltip
                const rect = this.getBoundingClientRect();
                const chartRect = document.getElementById('device-chart').getBoundingClientRect();
                barTooltip.style.left = (rect.left - chartRect.left + rect.width / 2 - 40) + 'px';
                barTooltip.style.top = (rect.top - chartRect.top - 40) + 'px';
            });

            bar.addEventListener('mouseleave', function() {
                barTooltip.classList.add('hidden');
                this.style.opacity = '1';
            });
        });
    }

    // ====================================
    // TOAST NOTIFICATIONS
    // ====================================
    window.showToast = function(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg z-50 transform transition-all duration-300 translate-x-full ${
            type === 'success' ? 'bg-green-500' :
            type === 'error' ? 'bg-red-500' :
            type === 'warning' ? 'bg-yellow-500' :
            'bg-blue-500'
        } text-white`;
        toast.textContent = message;

        document.body.appendChild(toast);

        setTimeout(() => {
            toast.style.transform = 'translateX(0)';
        }, 100);

        setTimeout(() => {
            toast.style.transform = 'translateX(400px)';
            setTimeout(() => {
                toast.remove();
            }, 300);
        }, 3000);
    };

    // ====================================
    // LOADING STATE
    // ====================================
    window.showLoading = function() {
        const loader = document.createElement('div');
        loader.id = 'global-loader';
        loader.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
        loader.innerHTML = `
            <div class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-xl">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500"></div>
            </div>
        `;
        document.body.appendChild(loader);
    };

    window.hideLoading = function() {
        const loader = document.getElementById('global-loader');
        if (loader) {
            loader.remove();
        }
    };

    // ====================================
    // CONSOLE WELCOME MESSAGE
    // ====================================
    console.log('%c🚀 Dashboard Loaded Successfully!', 'color: #3B82F6; font-size: 16px; font-weight: bold;');
    console.log('%cKeyboard Shortcuts:', 'color: #10B981; font-size: 14px; font-weight: bold;');
    console.log('Ctrl/Cmd + K: Focus Search');
    console.log('Ctrl/Cmd + B: Toggle Sidebar');
    console.log('Ctrl/Cmd + D: Toggle Dark Mode');

    // ====================================
    // ANALYTICS PAGE SPECIFIC FUNCTIONS
    // ====================================

    // Analytics Number Animation
    const analyticsNumbers = document.querySelectorAll('.analytics-number');
    if (analyticsNumbers.length > 0) {
        const analyticsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const element = entry.target;
                    const endValue = parseInt(element.textContent.replace(/,/g, ''));
                    animateNumber(element, 0, endValue, 1500);
                    analyticsObserver.unobserve(element);
                }
            });
        }, { threshold: 0.5 });

        analyticsNumbers.forEach(number => {
            analyticsObserver.observe(number);
        });
    }

    // Analytics Line Chart Tooltip
    const analyticsPoints = document.querySelectorAll('.analytics-point');
    const analyticsTooltip = document.getElementById('analytics-tooltip');
    const analyticsTooltipMonth = document.getElementById('analytics-tooltip-month');
    const analyticsTooltipValue = document.getElementById('analytics-tooltip-value');

    if (analyticsPoints.length > 0 && analyticsTooltip) {
        analyticsPoints.forEach(point => {
            point.addEventListener('mouseenter', function(e) {
                const month = this.getAttribute('data-month');
                const value = this.getAttribute('data-value');

                analyticsTooltipMonth.textContent = month;
                analyticsTooltipValue.textContent = `Users: ${value}`;

                analyticsTooltip.classList.remove('hidden');

                // Animate point
                this.setAttribute('r', '10');
                this.style.filter = 'drop-shadow(0 0 8px rgba(139, 92, 246, 0.6))';

                // Position tooltip
                const rect = this.getBoundingClientRect();
                const chartRect = document.getElementById('users-line-chart').getBoundingClientRect();
                analyticsTooltip.style.left = (rect.left - chartRect.left - 30) + 'px';
                analyticsTooltip.style.top = (rect.top - chartRect.top - 50) + 'px';
            });

            point.addEventListener('mouseleave', function() {
                analyticsTooltip.classList.add('hidden');
                this.setAttribute('r', '6');
                this.style.filter = '';
            });
        });
    }

    // Device Bar Chart Tooltip
    const deviceBars = document.querySelectorAll('.device-bar');
    const deviceTooltip = document.getElementById('device-tooltip');
    const deviceTooltipName = document.getElementById('device-tooltip-name');
    const deviceTooltipValue = document.getElementById('device-tooltip-value');

    if (deviceBars.length > 0 && deviceTooltip) {
        deviceBars.forEach(bar => {
            const barGroup = bar.closest('.device-bar-group');

            barGroup.addEventListener('mouseenter', function(e) {
                const device = bar.getAttribute('data-device');
                const value = bar.getAttribute('data-value');

                deviceTooltipName.textContent = device;
                deviceTooltipValue.textContent = value;

                deviceTooltip.classList.remove('hidden');

                // Highlight bar
                bar.style.opacity = '0.8';
                bar.style.transform = 'scaleY(1.05)';
                bar.style.transition = 'all 0.3s ease';

                // Position tooltip
                const rect = barGroup.getBoundingClientRect();
                const chartRect = document.getElementById('device-bar-chart').getBoundingClientRect();
                deviceTooltip.style.left = (rect.left - chartRect.left + rect.width / 2 - 30) + 'px';
                deviceTooltip.style.top = '10px';
            });

            barGroup.addEventListener('mouseleave', function() {
                deviceTooltip.classList.add('hidden');
                bar.style.opacity = '1';
                bar.style.transform = 'scaleY(1)';
            });
        });
    }

    // Location Bar Animation
    const locationBars = document.querySelectorAll('.location-bar');
    if (locationBars.length > 0) {
        const locationObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const bar = entry.target;
                    const targetWidth = bar.getAttribute('data-width');

                    setTimeout(() => {
                        bar.style.width = targetWidth;
                        bar.style.transition = 'width 1s ease-out';
                    }, 300);

                    locationObserver.unobserve(bar);
                }
            });
        }, { threshold: 0.5 });

        locationBars.forEach(bar => {
            locationObserver.observe(bar);
        });
    }

    // Analytics Tabs
    const analyticsTabs = document.querySelectorAll('.analytics-tab');
    if (analyticsTabs.length > 0) {
        analyticsTabs.forEach(tab => {
            tab.addEventListener('click', function() {
                // Remove active from all tabs
                analyticsTabs.forEach(t => {
                    t.classList.remove('text-blue-600', 'dark:text-blue-400', 'border-b-2', 'border-blue-600', 'dark:border-blue-400');
                    t.classList.add('text-gray-500', 'dark:text-gray-400');
                });

                // Add active to clicked tab
                this.classList.remove('text-gray-500', 'dark:text-gray-400');
                this.classList.add('text-blue-600', 'dark:text-blue-400', 'border-b-2', 'border-blue-600', 'dark:border-blue-400');

                const tabName = this.getAttribute('data-tab');
                console.log('Switched to tab:', tabName);

                // Show toast notification
                if (window.showToast) {
                    showToast(`Switched to ${tabName} view`, 'info');
                }
            });
        });
    }

    // Analytics Period Filter
    const analyticsPeriod = document.getElementById('analytics-period');
    if (analyticsPeriod) {
        analyticsPeriod.addEventListener('change', function() {
            const period = this.value;
            console.log('Period changed to:', period);

            // Animate all analytics cards
            const analyticsCards = document.querySelectorAll('.analytics-card');
            analyticsCards.forEach((card, index) => {
                card.style.opacity = '0.5';
                card.style.transform = 'scale(0.95)';

                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'scale(1)';
                    card.style.transition = 'all 0.3s ease';
                }, index * 100);
            });

            if (window.showToast) {
                showToast(`Updated to ${period} view`, 'success');
            }
        });
    }

    // Project Row Click
    const projectRows = document.querySelectorAll('.project-row');
    if (projectRows.length > 0) {
        projectRows.forEach(row => {
            row.addEventListener('click', function() {
                // Remove highlight from all rows
                projectRows.forEach(r => {
                    r.classList.remove('bg-blue-50', 'dark:bg-blue-900/20');
                });

                // Highlight clicked row
                this.classList.add('bg-blue-50', 'dark:bg-blue-900/20');

                const manager = this.querySelector('span').textContent;
                console.log('Selected project:', manager);
            });
        });
    }
});

// ====================================
// EXPORT FUNCTIONS FOR GLOBAL USE
// ====================================
window.refreshDashboard = function() {
    showLoading();
    setTimeout(() => {
        location.reload();
    }, 1000);
};

window.exportData = function(format = 'csv') {
    console.log(`Exporting data as ${format}...`);
    showToast(`Exporting data as ${format.toUpperCase()}...`, 'info');
    // Implement actual export logic here
};
