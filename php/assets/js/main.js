document.addEventListener('DOMContentLoaded', () => {

    // --- 1. CONTACT MODAL LOGIC ---
    window.openContactModal = function () {
        const modal = new bootstrap.Modal(document.getElementById('contactModal'));
        modal.show();
    }

    // --- 2. CUSTOM CURSOR LOGIC ---
    const cursor = document.getElementById('custom-cursor');
    const ring = cursor.querySelector('.cursor-ring');
    const dot = cursor.querySelector('.cursor-dot');

    // Only active on desktop
    if (window.matchMedia("(min-width: 769px)").matches) {
        document.addEventListener('mousemove', (e) => {
            // Dot follows instantly
            dot.style.transform = `translate(${e.clientX - 4}px, ${e.clientY - 4}px)`;

            // Ring follows with slight delay (CSS transition handles smoothing)
            setTimeout(() => {
                ring.style.transform = `translate(${e.clientX - 16}px, ${e.clientY - 16}px)`;
            }, 50);
        });

        // Hover effects
        const interactiveElements = document.querySelectorAll('a, button, input');
        interactiveElements.forEach(el => {
            el.addEventListener('mouseenter', () => {
                ring.style.transform += ' scale(1.5)';
                ring.style.borderColor = '#00d4ff';
                ring.style.backgroundColor = 'rgba(0, 212, 255, 0.1)';
            });
            el.addEventListener('mouseleave', () => {
                // Reset scale but keep position (simple hack: remove inline scale transform if complex, 
                // but here likely easiest to just rely on next mousemove to reset helper or CSS class)
                ring.style.backgroundColor = 'transparent';
                // The scale reset happens naturally on next transform update or css class toggle
            });
        });
    } else {
        cursor.style.display = 'none';
    }

    // --- 3. CALCULATOR & CSS TANK LOGIC ---
    const roofInput = document.getElementById('roof-input');
    const rainInput = document.getElementById('rain-input');
    const roofVal = document.getElementById('roof-val');
    const rainVal = document.getElementById('rain-val');
    const savedVal = document.getElementById('saved-val');

    // 1. Define Tank Update Function (CSS Based)
    window.updateTankWaterLevel = function (pct) {
        // pct is 0 to 1
        const percent = Math.round(pct * 100);

        // Update Water Height
        const waterFill = document.getElementById('water-fill');
        if (waterFill) {
            waterFill.style.height = `${percent}%`;
        }

        // Update Text Label
        const label = document.getElementById('tank-pct');
        if (label) {
            if (window.gsap) {
                const obj = { val: parseInt(label.innerText) || 0 };
                gsap.to(obj, {
                    val: percent,
                    duration: 1,
                    ease: "power2.out",
                    onUpdate: () => label.innerText = Math.round(obj.val) + "%"
                });
            } else {
                label.innerText = percent + "%";
            }
        }
    };

    // 2. Define Calculator Logic
    function updateCalculator() {
        if (!roofInput || !rainInput) return;

        const area = parseInt(roofInput.value) || 0;
        const rain = parseInt(rainInput.value) || 0;

        if (roofVal) roofVal.innerText = area;
        if (rainVal) rainVal.innerText = rain;

        // Formula: Area * Rain * 0.085 (Efficiency)
        const saved = Math.round(area * rain * 0.085);
        if (savedVal) savedVal.innerText = saved.toLocaleString();

        // Update Tank
        const maxCapacity = 150000;
        const percentage = Math.min((saved / maxCapacity), 1);

        if (window.updateTankWaterLevel) {
            window.updateTankWaterLevel(percentage);
        }
    }

    // 3. Bind Events & Initialize
    if (roofInput && rainInput) {
        roofInput.addEventListener('input', updateCalculator);
        rainInput.addEventListener('input', updateCalculator);

        // Force initial update
        setTimeout(updateCalculator, 100);
    }

    // --- 5. IMAGE COMPARISON SLIDER ---
    const comparison = document.getElementById('image-comparison');
    if (comparison) {
        // Create inner HTML structure via JS to keep index.php clean
        const imgPath = "assets/images/filtration-system.jpg";
        comparison.innerHTML = `
          <!-- Clean Layer (Bottom) -->
          <div style="position:absolute; top:0; left:0; width:100%; height:100%; background:white;">
            <img src="${imgPath}" style="width:100%; height:100%; object-fit:cover; filter:brightness(1.1) contrast(1.1);">
            <span class="badge bg-success position-absolute top-0 end-0 m-4 fs-5">Filtered Clean Water</span>
          </div>
          <!-- Dirty Layer (Top, Clipped) -->
          <div id="dirty-layer" style="position:absolute; top:0; left:0; width:50%; height:100%; overflow:hidden; border-right: 3px solid white;">
             <div style="width: ${comparison.clientWidth}px; height:100%;">
                <img src="${imgPath}" style="width:100%; height:100%; object-fit:cover; filter: sepia(0.8) brightness(0.6) blur(1px) grayscale(0.4);">
             </div>
             <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-4 fs-5">Unfiltered Runoff</span>
          </div>
          <!-- Handle -->
          <div id="slider-handle" style="position:absolute; left:50%; top:50%; transform:translate(-50%, -50%); width:40px; height:40px; background:white; border-radius:50%; display:flex; align-items:center; justify-content:center; box-shadow:0 0 10px rgba(0,0,0,0.5); pointer-events:none;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="black" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7M12 5l7 7-7 7"/></svg>
          </div>
        `;

        const dirtyLayer = document.getElementById('dirty-layer');
        const dirtyImgDiv = dirtyLayer.querySelector('div'); // inner div to hold img stable
        const handle = document.getElementById('slider-handle');

        function moveSlider(e) {
            const rect = comparison.getBoundingClientRect();
            let x = (e.clientX || e.touches[0].clientX) - rect.left;
            x = Math.max(0, Math.min(x, rect.width));
            const percent = (x / rect.width) * 100;

            dirtyLayer.style.width = percent + "%";
            dirtyImgDiv.style.width = rect.width + "px"; // Keep image width fixed so it doesn't squish
            handle.style.left = percent + "%";
        }

        comparison.addEventListener('mousemove', moveSlider);
        comparison.addEventListener('touchmove', moveSlider);

        // Initial setup for img width inside dirty layer on resize
        window.addEventListener('resize', () => {
            dirtyImgDiv.style.width = comparison.clientWidth + "px";
        });
    }

    // --- 6. SERVICE FLOW ARROW (GSAP) ---
    const path = document.querySelector('#flow-path');
    if (path) {
        const length = path.getTotalLength();
        // Hide arrow initially
        path.style.strokeDasharray = length;
        path.style.strokeDashoffset = length;

        gsap.to(path, {
            strokeDashoffset: 0,
            ease: "none",
            scrollTrigger: {
                trigger: "#services",
                start: "top center",
                end: "bottom bottom",
                scrub: 1
            }
        });
    }

});
