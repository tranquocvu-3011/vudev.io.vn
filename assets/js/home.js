document.addEventListener('DOMContentLoaded', () => {
    /* =========================================================
       1. HIỆU ỨNG TẠO HẠT ÁNH SÁNG KHI DI CHUỘT (PARTICLE EFFECT)
       ========================================================= */
    const hoverElements = document.querySelectorAll('.hero-cta, .hero-btn-secondary');

    hoverElements.forEach(btn => {
        let throttleTimer;
        btn.addEventListener('mousemove', (e) => {
            // Giới hạn số lượng hạt sinh ra (throttle) để mượt mà
            if (!throttleTimer) {
                // Tạo 1-3 hạt mỗi lần di chuột qua
                const numParticles = Math.floor(Math.random() * 3) + 1;
                for (let i = 0; i < numParticles; i++) {
                    createParticle(e);
                }
                throttleTimer = setTimeout(() => { throttleTimer = null; }, 40); // 40ms = ~25 khung hình/giây hạt sinh ra
            }
        });
    });

    function createParticle(e) {
        const particle = document.createElement('span');
        particle.classList.add('btn-particle');
        
        // Random kích cỡ từ 4px đến 12px
        const size = Math.random() * 8 + 4; 
        particle.style.width = `${size}px`;
        particle.style.height = `${size}px`;
        
        // Xuất hiện ngay tại đầu con trỏ
        particle.style.left = `${e.pageX - size/2}px`;
        particle.style.top = `${e.pageY - size/2}px`;

        // Tọa độ văng ra 4 hướng tự do (Bán kính 80px)
        const tx = (Math.random() - 0.5) * 160; 
        const ty = (Math.random() - 0.5) * 160; 
        particle.style.setProperty('--tx', `${tx}px`);
        particle.style.setProperty('--ty', `${ty}px`);

        // Bộ sưu tập màu sắc Cyberpunk / Vaporwave cho hạt
        const colors = ['#0ea5e9', '#a855f7', '#ec4899', '#ffffff', '#f59e0b'];
        const randomColor = colors[Math.floor(Math.random() * colors.length)];
        
        particle.style.background = `radial-gradient(circle, ${randomColor} 20%, transparent 80%)`;
        particle.style.boxShadow = `0 0 ${size * 2}px ${randomColor}`;

        // Thêm hạt thẳng vào thẻ body để tự do bay lơ lửng, không sợ bị cắt bởi button
        document.body.appendChild(particle);

        // Chu kỳ sống của hạt là 0.8s
        setTimeout(() => {
            particle.remove();
        }, 800);
    }

    /* =========================================================
       2. HIỆU ỨNG TEXT GLOW 3D (TILT EFFECT) CHO TIÊU ĐỀ
       ========================================================= */
    const title = document.querySelector('.hero-title');
    if(title) {
        title.addEventListener('mousemove', (e) => {
            const rect = title.getBoundingClientRect();
            // Lấy tọa độ chuột dựa trên tâm của Text
            const x = e.clientX - rect.left - rect.width / 2;
            const y = e.clientY - rect.top - rect.height / 2;
            
            // Xoay trục theo hướng đối nghịch với góc trỏ chuột
            const rotateX = (y / rect.height) * -15; // Phản chiếu lực dọc max 15 độ
            const rotateY = (x / rect.width) * 15;   // Phản chiếu lực ngang max 15 độ
            
            // Áp dụng bóng đổ trượt ngược lại ánh sáng để tạo 3D Depth
            title.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(1.05)`;
            title.style.textShadow = `${-x * 0.1}px ${-y * 0.1}px 30px rgba(168, 85, 247, 0.4)`;
        });
        
        // Trả về bình thường khi rút chuột
        title.addEventListener('mouseleave', () => {
            title.style.transform = `perspective(1000px) rotateX(0deg) rotateY(0deg) scale(1)`;
            title.style.textShadow = 'none';
        });
    }

    /* =========================================================
       3. HIỆU ỨNG TIA SÁNG RỌI & QUẢ CẦU ĐUỔI CHUỘT VÙNG TRỐNG
       ========================================================= */
    const hero = document.querySelector('.hero');
    const heroGlow = document.querySelector('.hero-glow');
    
    if(hero && heroGlow) {
        let mouseX = window.innerWidth / 2;
        let mouseY = window.innerHeight / 2;
        let glowX = mouseX;
        let glowY = mouseY;
        
        hero.addEventListener('mousemove', (e) => {
            // Lấy tọa độ tuyệt đối để nhử Quả Cầu
            mouseX = e.clientX;
            mouseY = e.clientY;
            
            // Tính tọa độ tương đối trong thẻ .hero dành cho tia rọi CSS
            const rect = hero.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            hero.style.setProperty('--mouse-x', `${x}px`);
            hero.style.setProperty('--mouse-y', `${y}px`);
        });

        // Hàm nội suy (Lerp) giúp quả cầu chạy theo một cách "lười biếng" cực mượt
        function animateHoverGlow() {
            glowX += (mouseX - glowX) * 0.04;
            glowY += (mouseY - glowY) * 0.04;
            
            heroGlow.style.left = `${glowX}px`;
            heroGlow.style.top = `${glowY}px`;
            
            requestAnimationFrame(animateHoverGlow);
        }
        
        animateHoverGlow();
    }

    /* =========================================================
       4. TECH SWARM PHYSICS ENGINE (HỆ SINH THÁI BOUNCING)
       ========================================================= */
    const swarmContainer = document.getElementById('techSwarm');
    if (swarmContainer) {
        const nodes = document.querySelectorAll('.tech-node');
        const centerNode = document.getElementById('techCenter');

        let containerWidth = swarmContainer.clientWidth;
        let containerHeight = swarmContainer.clientHeight;
        
        window.addEventListener('resize', () => {
            containerWidth = swarmContainer.clientWidth;
            containerHeight = swarmContainer.clientHeight;
            updateCenter();
        });

        let centerData = { x: 0, y: 0, radius: 0 };
        function updateCenter() {
            centerData.x = containerWidth / 2;
            centerData.y = containerHeight / 2;
            // Bán kính va chạm của cục VUDEV ở giữa (Tăng thêm 10px Aura)
            centerData.radius = (centerNode.clientWidth / 2) + 10; 
        }
        updateCenter();

        // Khởi tạo các Node Vật lý
        const physicsNodes = [];
        nodes.forEach((el) => {
            const radius = el.clientWidth / 2;
            
            // Spawn ngẫu nhiên nhưng phải nằm gọn trong hộp và không đè lên Center
            let valid = false;
            let x, y;
            let attempts = 0;
            while (!valid && attempts < 500) {
                x = radius + Math.random() * (containerWidth - radius * 2);
                y = radius + Math.random() * (containerHeight - radius * 2);
                
                // Check khoảng cách tới VUDEV Center
                const distCenter = Math.hypot(x - centerData.x, y - centerData.y);
                if (distCenter > centerData.radius + radius + 15) {
                    valid = true;
                    // Check khoảng cách tới các hạt khác đã Spawn
                    for (let j = 0; j < physicsNodes.length; j++) {
                        const other = physicsNodes[j];
                        if (Math.hypot(x - other.x, y - other.y) < radius + other.radius + 15) {
                            valid = false;
                            break;
                        }
                    }
                }
                attempts++;
            }

            // Vận tốc Vector ngẫu nhiên (-1 đến 1)
            let vx = (Math.random() - 0.5) * 2;
            let vy = (Math.random() - 0.5) * 2;
            // Gia tốc tối thiểu để tránh bị lừ đừ
            if (Math.abs(vx) < 0.3) vx += 0.5 * Math.sign(vx || 1);
            if (Math.abs(vy) < 0.3) vy += 0.5 * Math.sign(vy || 1);

            // Sự kiện rê chuột đóng băng tốc độ dành riêng cho Desktop
            el.addEventListener('mouseenter', () => {
                if (window.innerWidth > 768) el.dataset.freeze = "true";
            });
            el.addEventListener('mouseleave', () => {
                if (window.innerWidth > 768) el.dataset.freeze = "false";
            });

            // Sự kiện chạm trên điện thoại (Mobile): Nhấn cái dừng 3s rồi chạy tiếp
            let freezeTimer = null;
            el.addEventListener('touchstart', (e) => {
                if (window.innerWidth <= 768) {
                    el.dataset.freeze = "true";
                    el.classList.add('mobile-active');
                    
                    clearTimeout(freezeTimer);
                    freezeTimer = setTimeout(() => {
                        el.dataset.freeze = "false";
                        el.classList.remove('mobile-active');
                        
                        // Cắt ngang CSS Hover gốc của trình duyệt Mobile để biểu tượng thu nhỏ lại ngay
                        el.style.pointerEvents = 'none';
                        setTimeout(() => el.style.pointerEvents = 'auto', 100);
                    }, 3000);
                }
            }, {passive: true});

            physicsNodes.push({
                el: el,
                x: x,
                y: y,
                vx: vx * 0.9, // Tốc độ trôi bồng bềnh nhẹ nhàng
                vy: vy * 0.9,
                radius: radius
            });
        });

        // Thuật toán va chạm đàn hồi 2D (Elastic Collision)
        function resolveCollision(a, b) {
            const dx = a.x - b.x;
            const dy = a.y - b.y;
            const dist = Math.hypot(dx, dy);
            const minDist = a.radius + b.radius;

            if (dist < minDist) {
                // Đẩy ra xa nhau để rã Overlap
                const overlap = minDist - dist;
                const nx = dx / dist;
                const ny = dy / dist;

                a.x += nx * overlap / 2;
                a.y += ny * overlap / 2;
                b.x -= nx * overlap / 2;
                b.y -= ny * overlap / 2;

                // Truyền lực động lượng (Swap Velocity)
                const dotProduct = (a.vx - b.vx) * nx + (a.vy - b.vy) * ny;
                if (dotProduct < 0) {
                    a.vx -= dotProduct * nx;
                    a.vy -= dotProduct * ny;
                    b.vx += dotProduct * nx;
                    b.vy += dotProduct * ny;
                }
            }
        }

        function engineLoop() {
            physicsNodes.forEach(node => {
                // Chỉ bay ngang dọc nếu không bị Focus
                if (node.el.dataset.freeze !== "true") {
                    node.x += node.vx;
                    node.y += node.vy;

                    // Dội tường (Khung hình container)
                    if (node.x - node.radius < 0) {
                        node.x = node.radius;
                        node.vx *= -1;
                    } else if (node.x + node.radius > containerWidth) {
                        node.x = containerWidth - node.radius;
                        node.vx *= -1;
                    }

                    if (node.y - node.radius < 0) {
                        node.y = node.radius;
                        node.vy *= -1;
                    } else if (node.y + node.radius > containerHeight) {
                        node.y = containerHeight - node.radius;
                        node.vy *= -1;
                    }
                }
            });

            // Va chạm giữa các hạt với nhau (KHÔNG BAO GIỜ ĐÈ NHAU)
            for (let i = 0; i < physicsNodes.length; i++) {
                for (let j = i + 1; j < physicsNodes.length; j++) {
                    resolveCollision(physicsNodes[i], physicsNodes[j]);
                }
            }

            // Va chạm dội ngược lại tâm VUDEV Center
            physicsNodes.forEach(node => {
                const dx = node.x - centerData.x;
                const dy = node.y - centerData.y;
                const dist = Math.hypot(dx, dy);
                const minDist = node.radius + centerData.radius;

                if (dist < minDist) {
                    const overlap = minDist - dist;
                    const nx = dx / dist;
                    const ny = dy / dist;
                    
                    // Đẩy dội ra
                    node.x += nx * overlap;
                    node.y += ny * overlap;

                    // Phản lực dội lại mạnh hơn đôi chút
                    const dotProduct = node.vx * nx + node.vy * ny;
                    if (dotProduct < 0) {
                        node.vx -= 2 * dotProduct * nx;
                        node.vy -= 2 * dotProduct * ny;
                    }
                }
            });

            // Render tọa độ CSS Translate
            physicsNodes.forEach(node => {
                node.el.style.transform = `translate(${node.x - node.radius}px, ${node.y - node.radius}px)`;
            });

            requestAnimationFrame(engineLoop);
        }
        
        // Kích hoạt Engine
        requestAnimationFrame(engineLoop);
    }

    /* =========================================================
       5. KIM ĐỒNG HỒ NĂNG LƯỢNG (CLOCK HAND ROTATION)
       ========================================================= */
    const clockHand = document.getElementById('clock-hand');
    const factorCards = document.querySelectorAll('.factor-card');

    if (clockHand && factorCards.length > 0) {
        let currentAngle = 270; // Bắt đầu ở đỉnh 12h (Card 12 tương ứng góc 270 độ)
        let tickingInterval;
        let activeIndex = 11; // Vị trí Card 12 trong mảng là 11 (Vị trí 12h)

        function rotateHandTo(targetAngle) {
            // Tính khoảng cách góc ngắn nhất (Shortest Path Rotation)
            let diff = targetAngle - (currentAngle % 360);
            if (diff > 180) diff -= 360;
            else if (diff <= -180) diff += 360;
            
            currentAngle += diff;
            
            // Bơm nhịp đập ánh sáng khi kim xoay/đổi mục tiêu
            clockHand.classList.remove('pulse-beam');
            void clockHand.offsetWidth; // Reflow
            clockHand.classList.add('pulse-beam');

            // Kích hoạt Trạng Thái Active cho Thẻ Đang Được ngắm tới (Sync Active)
            factorCards.forEach((c, i) => {
                if (i === activeIndex) {
                    c.classList.add('active');
                } else {
                    c.classList.remove('active');
                }
            });

            // Gây Xung Chấn nhịp đập năng lượng cho Lõi Trung Tâm (Orb Pulse)
            const factorsOrb = document.getElementById('factors-logo');
            if (factorsOrb) {
                factorsOrb.classList.remove('orb-flash');
                void factorsOrb.offsetWidth;
                factorsOrb.classList.add('orb-flash');
            }
            
            // Xoay kim đồng hồ tới tọa độ độ C mới
            clockHand.style.transform = `translateY(-50%) rotate(${currentAngle}deg)`;
        }

        function startTicking() {
            clearInterval(tickingInterval);
            tickingInterval = setInterval(() => {
                // Tự động di chuyển tới Card tiếp theo (Bánh xe xoay 0-11)
                activeIndex = (activeIndex + 1) % 12;
                const cardNumber = activeIndex + 1;
                const targetAngle = -90 + cardNumber * 30; // Trùng công thức CSS
                
                rotateHandTo(targetAngle);
            }, 2000); // Kim đồng hồ đếm 2 giây 1 nhịp
        }

        factorCards.forEach((card, index) => {
            const cardNumber = index + 1;
            const targetAngle = -90 + cardNumber * 30;
            
            card.addEventListener('mouseenter', () => {
                // Đã xóa lệnh return trên Mobile. Mobile giờ chạy y hệt Desktop!
                clearInterval(tickingInterval); // Tạm dừng đồng hồ tự động khi bị Can thiệp (Hover)
                activeIndex = index;
                rotateHandTo(targetAngle);
            });
            
            card.addEventListener('mouseleave', () => {
                startTicking(); // Tiếp tục chạy kim hệ thống khi rút chuột ra
            });
        });

        // Bắt đầu kích hoạt đồng hồ kim tự động khi load trang
        setTimeout(startTicking, 1000); // Nghỉ 1s trước khi tick nhịp đầu tiên
    }

    /* =========================================================
       6. HỆ THỐNG TAB BẢNG GIÁ DỊCH VỤ (PRICING SWITCHER)
       ========================================================= */
    const pricingTabs = document.querySelectorAll('.tab-btn');
    const pricingGrids = document.querySelectorAll('.pricing-grid');

    if (pricingTabs.length > 0 && pricingGrids.length > 0) {
        pricingTabs.forEach(tab => {
            tab.addEventListener('click', () => {
                // Remove active status trên tất cả Tabs
                pricingTabs.forEach(t => t.classList.remove('active'));
                // Add active status cho Tab hiện tại
                tab.classList.add('active');

                // Ẩn lập tức mọi Grid Bảng giá
                pricingGrids.forEach(grid => {
                    grid.style.display = 'none';
                    grid.classList.remove('active-grid');
                });

                // Bật hiển thị Grid mục tiêu
                const targetId = tab.getAttribute('data-target');
                const targetGrid = document.getElementById(targetId);
                
                if (targetGrid) {
                    targetGrid.style.display = 'grid'; // Maintain CSS Grid specs
                    targetGrid.classList.add('active-grid');
                    
                    // Kích hoạt lại Keyframe Animation bằng kỹ thuật Reflow
                    targetGrid.style.animation = 'none';
                    void targetGrid.offsetWidth; // Force Reflow
                    targetGrid.style.animation = 'fadeIn 0.5s cubic-bezier(0.16, 1, 0.3, 1)';
                }
            });
        });
    }

    /* =========================================================
       7. HIỆU ỨNG TƯƠNG TÁC KÍNH (INTERACTIVE 3D SPOTLIGHT)
       ========================================================= */
    const hangingBoards = document.querySelectorAll('.hanging-board-wrapper');
    
    if (hangingBoards.length > 0) {
        hangingBoards.forEach(wrapper => {
            const board = wrapper.querySelector('.hanging-board');
            
            if (!board) return;

            wrapper.addEventListener('mousemove', (e) => {
                // Tracking Chuột để tạo Phản Sáng (Spotlight) trên Mặt Kính
                const rect = board.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                board.style.setProperty('--mouse-x', `${x}px`);
                board.style.setProperty('--mouse-y', `${y}px`);
                
                // Tính toán góc nghiêng Parallax 3D (±10 độ)
                // Lồng bên ngoài có Pivot trên cùng, nên ta nghiêng thẻ bên trong để mượt mà nhất
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                const rotateX = ((y - centerY) / centerY) * -10; // Càng xuống dưới thẻ càng ngửa lên
                const rotateY = ((x - centerX) / centerX) * 10;  // Sang phải thẻ lệch phải
                
                board.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.02, 1.02, 1.02)`;
            });

            wrapper.addEventListener('mouseleave', () => {
                // Xóa góc nghiêng, trả về mặc định để Animation "Gió lắc" (Swing) tự vận hành
                board.style.transform = `perspective(1000px) rotateX(0) rotateY(0) scale3d(1, 1, 1)`;
                
                // Đẩy vầng sáng Spotlight ra ngoài vùng hiển thị để giấu đi
                board.style.setProperty('--mouse-x', `-1000px`);
                board.style.setProperty('--mouse-y', `-1000px`);
            });
        });
    }

    /* =========================================================
       8. HIỆU ỨNG TƯƠNG TÁC MAC OS WINDOW (PORTFOLIO PARALLAX)
       ========================================================= */
    const portfolioCards = document.querySelectorAll('.portfolio-card');
    
    if (portfolioCards.length > 0) {
        portfolioCards.forEach(card => {
            const macWindow = card.querySelector('.mac-window');
            if (!macWindow) return;

            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                // Nghiêng cửa sổ Mac Nhẹ Nhàng theo tọa độ Chuột (Khoảng ±8 độ)
                const rotateX = ((y - centerY) / centerY) * -8;
                const rotateY = ((x - centerX) / centerX) * 8;
                
                macWindow.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(1.02)`;
            });

            card.addEventListener('mouseleave', () => {
                // Xóa góc nghiêng khi chuột trả ra vùng ngoài Thẻ Dự Án
                macWindow.style.transform = `rotateX(0deg) rotateY(0deg) scale(1)`;
            });
        });
    }
});
