document.addEventListener('DOMContentLoaded', () => {

    /* ==========================================
       1. Sticky Header & Menu Highlight
       ========================================== */
    const header = document.getElementById('main-header');
    
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
        highlightNavLink();
    });

    // Active link highlighting on scroll
    const navLinks = document.querySelectorAll('.nav-link');
    const sections = document.querySelectorAll('section');

    function highlightNavLink() {
        let scrollPos = window.scrollY + 200;
        
        sections.forEach(section => {
            if (scrollPos >= section.offsetTop && scrollPos < (section.offsetTop + section.offsetHeight)) {
                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === `#${section.id}`) {
                        link.classList.add('active');
                    }
                });
            }
        });
    }

    /* ==========================================
       2. Mobile Responsive Navigation Menu
       ========================================== */
    const burgerMenu = document.getElementById('burger-menu');
    const navMenu = document.getElementById('nav-menu');

    burgerMenu.addEventListener('click', () => {
        burgerMenu.classList.toggle('active');
        navMenu.classList.toggle('active');
    });

    // Close menu when link is clicked
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            burgerMenu.classList.remove('active');
            navMenu.classList.remove('active');
        });
    });

    /* ==========================================
       3. Catalog Category Filtering
       ========================================== */
    const filterButtons = document.querySelectorAll('.filter-btn');
    const productCards = document.querySelectorAll('.product-card');

    filterButtons.forEach(button => {
        button.addEventListener('click', () => {
            // Remove active class from all buttons
            filterButtons.forEach(btn => btn.classList.remove('active'));
            // Add active class to current button
            button.classList.add('active');

            const filterValue = button.getAttribute('data-filter');

            productCards.forEach(card => {
                const category = card.getAttribute('data-category');
                if (filterValue === 'all' || category === filterValue) {
                    card.classList.remove('hide');
                    card.style.animation = 'fadeIn 0.4s ease forwards';
                } else {
                    card.classList.add('hide');
                }
            });
        });
    });

    /* ==========================================
       4. Interactive Blueprint Hotspot Details
       ========================================== */
    const hotspots = document.querySelectorAll('.hotspot-node');
    const techPanelContent = document.getElementById('tech-panel-content');

    const blueprintSpecs = {
        pneumatic: {
            title: "Double-Acting Cylinder",
            subtitle: "Clamping Actuator [Pneumatic]",
            desc: "High-endurance double-acting actuator. Provides high clamping force to secure the metal workpiece. Integrated with magnetic switches to feed position signals to the machine controller.",
            specs: {
                "Manufacturer": "SMC Pneumatics / Festo Germany",
                "Bore Diameter": "Ø50 mm x 100mm Stroke",
                "Holding Force": "1500 N at 6 Bar pressure",
                "Operating Fluid": "Filtered Lubricated / Dry Air",
                "Sensor Interface": "M8 3-Pin Inductive Sensors"
            }
        },
        clamp: {
            title: "FEA-Optimized Lever Clamp",
            subtitle: "High-Tensile Clamping Assembly",
            desc: "Translates linear pneumatic cylinder thrust into vertical clamping load. Engineered to eliminate deflection and structural flexing under high cutting loads from VMC milling spindles.",
            specs: {
                "Material": "EN24 Steel Alloy Plate",
                "Heat Treatment": "Gas Nitride Hardened to 52-55 HRC",
                "Pivot Pins": "Hardened and Precision Ground (g6)",
                "Clamping Speed": "0.3 seconds response cycle",
                "Repeatability": "Within ±0.01 mm clamping path"
            }
        },
        sensor: {
            title: "Inductive Depth Probe",
            subtitle: "Metrology & Poka-Yoke Sensor",
            desc: "Non-contact analog inductive distance probe that checks whether the workpiece has fully mated against the bottom tooling datum face. Prevents cycle start if workpiece is misaligned.",
            specs: {
                "Sensor Brand": "Keyence Corp / Balluff Germany",
                "Output Signal": "24V DC PNP (Analog 0-10V)",
                "Detect Range": "0.5 mm - 4.5 mm",
                "Resolution": "1.5 Microns (0.0015 mm)",
                "Protection Class": "IP67 Oil-Resistant Seal"
            }
        },
        stopper: {
            title: "Hardened Datum Block",
            subtitle: "Wear-Resistant Side Stopper",
            desc: "Precision reference datum block aligning the side geometry of the workpiece. Hardened to resist friction from loaded parts and maintain fixture centerline accuracy.",
            specs: {
                "Material": "OHNS (Oil Hardened Non-Shrinking Steel)",
                "Hardness Code": "Vacuum Quenched 58-60 HRC",
                "Flatness Limit": "Within 3 Microns (0.003 mm)",
                "Surface Polish": "Rotary Ground to Ra 0.4",
                "Fixing Method": "M10 Allen bolts with Ø10 Dowels"
            }
        },
        baseplate: {
            title: "Modular Base Plate",
            subtitle: "Fixture Substructure & Bed",
            desc: "The structural foundation of the fixture layout. Heavily stress-relieved to prevent molecular deformation over time. Ground on both faces to keep alignment bushes completely parallel.",
            specs: {
                "Material": "Graded Cast Iron (FG-260) / C45 Carbon",
                "Heat Treatment": "Thermal Stress Annealed 600°C",
                "Total Weight": "142 Kg solid block",
                "Grid System": "50mm pitch grid (M12 thread / Ø12 H7)",
                "Parallelism": "Within 0.02mm across full surface"
            }
        }
    };

    hotspots.forEach(node => {
        node.addEventListener('click', () => {
            const nodeKey = node.getAttribute('data-node');
            const data = blueprintSpecs[nodeKey];
            
            if (data) {
                // Highlight active hotspot visual
                hotspots.forEach(h => h.querySelector('.center-dot').style.fill = '');
                node.querySelector('.center-dot').style.fill = 'var(--cyan-accent)';
                
                // Construct spec table HTML
                let tableHtml = `<table class="tech-spec-table">`;
                for (const [key, value] of Object.entries(data.specs)) {
                    tableHtml += `
                        <tr>
                            <td>${key}</td>
                            <td>${value}</td>
                        </tr>
                    `;
                }
                tableHtml += `</table>`;

                // Update text details inside panel
                techPanelContent.innerHTML = `
                    <div style="animation: fadeIn 0.3s ease;">
                        <h4 class="loaded-spec-title">${data.title}</h4>
                        <div class="loaded-spec-subtitle">${data.subtitle}</div>
                        <p class="loaded-spec-desc">${data.desc}</p>
                        ${tableHtml}
                    </div>
                `;
            }
        });
    });

    /* ==========================================
       5. Multi-Step RFQ Wizard Form
       ========================================== */
    const rfqForm = document.getElementById('rfq-wizard');
    const steps = document.querySelectorAll('.form-step-content');
    const progressSteps = document.querySelectorAll('.progress-step');
    const nextButtons = document.querySelectorAll('.btn-next');
    const prevButtons = document.querySelectorAll('.btn-prev');
    const successOverlay = document.getElementById('rfq-success');
    const fileInput = document.getElementById('rfq-file');
    const fileLabel = document.querySelector('.file-info-label');
    const resetRfqBtn = document.getElementById('btn-reset-rfq');
    
    let currentStep = 1;

    // Show selected file name inside label
    if (fileInput) {
        fileInput.addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                const fileName = e.target.files[0].name;
                fileLabel.textContent = `Attached: ${fileName}`;
                fileLabel.style.color = 'var(--cyan-accent)';
            } else {
                fileLabel.textContent = 'PDF, STEP, IGS, DWG up to 25MB';
                fileLabel.style.color = '';
            }
        });
    }

    // Step navigator buttons
    nextButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            if (validateStep(currentStep)) {
                currentStep++;
                updateWizard();
            }
        });
    });

    prevButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            currentStep--;
            updateWizard();
        });
    });

    function updateWizard() {
        // Toggle steps visibility
        steps.forEach(step => {
            step.classList.remove('active');
            if (step.id === `step-${currentStep}`) {
                step.classList.add('active');
            }
        });

        // Toggle progress step highlight
        progressSteps.forEach(pStep => {
            const stepNum = parseInt(pStep.getAttribute('data-step'));
            if (stepNum <= currentStep) {
                pStep.classList.add('active');
            } else {
                pStep.classList.remove('active');
            }
        });
    }

    // Step validations before allowing next
    function validateStep(step) {
        let valid = true;
        
        if (step === 2) {
            const qtyInput = document.getElementById('rfq-quantity');
            if (!qtyInput.value || qtyInput.value < 1) {
                qtyInput.parentElement.classList.add('has-error');
                valid = false;
            } else {
                qtyInput.parentElement.classList.remove('has-error');
            }
        }
        
        if (step === 3) {
            const requiredFields = ['rfq-name', 'rfq-company', 'rfq-email', 'rfq-phone'];
            requiredFields.forEach(id => {
                const input = document.getElementById(id);
                if (!input.value.trim()) {
                    input.parentElement.classList.add('has-error');
                    valid = false;
                } else {
                    input.parentElement.classList.remove('has-error');
                    
                    // Simple email format check
                    if (id === 'rfq-email') {
                        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!emailRegex.test(input.value)) {
                            input.parentElement.classList.add('has-error');
                            valid = false;
                        }
                    }
                }
            });
        }
        
        return valid;
    }

    // Handle RFQ Form submission
    if (rfqForm) {
        rfqForm.addEventListener('submit', (e) => {
            e.preventDefault();
            
            if (validateStep(3)) {
                // Show success modal overlay
                successOverlay.classList.add('active');
            }
        });
    }

    // Reset RFQ form
    if (resetRfqBtn) {
        resetRfqBtn.addEventListener('click', () => {
            rfqForm.reset();
            currentStep = 1;
            updateWizard();
            successOverlay.classList.remove('active');
            fileLabel.textContent = 'PDF, STEP, IGS, DWG up to 25MB';
            fileLabel.style.color = '';
        });
    }

    /* ==========================================
       6. Dynamic Numerical Stats Counters
       ========================================== */
    const statCards = document.querySelectorAll('.stat-card');
    
    // Intersection Observer to trigger counter logic when in view
    const observerOptions = {
        threshold: 0.5,
        rootMargin: "0px 0px -50px 0px"
    };

    const counterObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const statNum = entry.target.querySelector('.stat-num');
                const targetVal = parseFloat(statNum.getAttribute('data-val'));
                animateCounter(statNum, targetVal);
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    statCards.forEach(card => {
        counterObserver.observe(card);
    });

    function animateCounter(element, target) {
        let count = 0;
        const duration = 1500; // 1.5 seconds animation
        const stepsCount = 60;
        const stepTime = duration / stepsCount;
        const stepVal = target / stepsCount;
        
        let timer = setInterval(() => {
            count += stepVal;
            if (count >= target) {
                clearInterval(timer);
                // Set precise final formatted text
                if (target === 5) {
                    element.textContent = "5μm";
                } else if (target === 180) {
                    element.textContent = "180+";
                } else if (target === 99) {
                    element.textContent = "99.8%";
                } else {
                    element.textContent = target;
                }
            } else {
                // Approximate intermediate text representation
                if (target === 5) {
                    element.textContent = count.toFixed(1) + "μm";
                } else if (target === 180) {
                    element.textContent = Math.floor(count) + "+";
                } else if (target === 99) {
                    element.textContent = count.toFixed(1) + "%";
                } else {
                    element.textContent = Math.floor(count);
                }
            }
        }, stepTime);
    }
});
