<?php include 'common/header.php'; ?>

<style>
    /* Custom Animations */
    @keyframes slideUpFade {
        from { opacity: 0; transform: translateY(30px) scale(0.95); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
    .game-card {
        opacity: 0; /* Hidden by default */
        animation: slideUpFade 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
    
    /* Shimmer Effect for Loading feel */
    .shimmer {
        position: relative;
        overflow: hidden;
    }
    .shimmer::after {
        content: '';
        position: absolute;
        top: 0; left: -100%;
        width: 50%; height: 100%;
        background: linear-gradient(to right, transparent, rgba(255,255,255,0.1), transparent);
        animation: shimmer 2s infinite;
    }
    @keyframes shimmer { 100% { left: 150%; } }
</style>

<!-- Slider Section -->
<div class="px-4 pt-4 fade-in">
    <div class="relative w-full h-44 md:h-64 rounded-3xl overflow-hidden shadow-2xl border border-slate-700 group">
        <?php
        $sliders = $conn->query("SELECT * FROM sliders");
        if($sliders && $sliders->num_rows > 0):
            while($s = $sliders->fetch_assoc()): ?>
                <img src="<?php echo $s['image']; ?>" class="slider-img absolute w-full h-full object-cover transition-transform duration-700 opacity-0 group-hover:scale-105">
            <?php endwhile;
        else: ?>
            <!-- Fallback Banner -->
            <div class="w-full h-full bg-gradient-to-r from-purple-900 to-slate-900 flex flex-col items-center justify-center text-center p-4 shimmer">
                <h2 class="text-2xl font-bold text-white mb-1 uppercase italic tracking-wider">Lightning Speed</h2>
                <p class="text-yellow-400 font-bold text-lg bg-black/30 px-3 py-1 rounded-lg">TOP-UP NOW</p>
            </div>
        <?php endif; ?>
        
        <!-- Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 to-transparent pointer-events-none"></div>
    </div>
</div>

<script>
    let slides = document.querySelectorAll('.slider-img');
    let currentSlide = 0;
    if(slides.length > 0) {
        slides[0].classList.remove('opacity-0');
        setInterval(() => {
            slides[currentSlide].classList.add('opacity-0');
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.remove('opacity-0');
        }, 3500);
    }
</script>

<!-- Game Shop Section -->
<div class="p-4 pb-24">
    <div class="flex items-center gap-2 mb-5 slide-up">
        <div class="w-1 h-6 bg-gradient-to-b from-orange-500 to-yellow-500 rounded-full"></div>
        <h2 class="text-xl font-bold text-white tracking-wide">Game Shop</h2>
        <i class="fa-solid fa-fire text-orange-500 animate-pulse"></i>
    </div>

    <!-- 3-Column Grid with Staggered Animation -->
    <div class="grid grid-cols-3 gap-3 md:gap-4">
        <?php
        $games = $conn->query("SELECT * FROM categories ORDER BY id DESC");
        $delay = 0; // Animation delay counter
        
        if($games && $games->num_rows > 0):
        while($g = $games->fetch_assoc()):
            $delay += 100; // Increase delay by 100ms for each card
        ?>
        <a href="game_detail.php?id=<?php echo $g['id']; ?>" 
           class="game-card block group relative" 
           style="animation-delay: <?php echo $delay; ?>ms;">
            
            <div class="bg-slate-800 p-2 rounded-2xl border border-slate-700/50 shadow-lg transition-all duration-300 group-hover:-translate-y-1 group-hover:shadow-purple-500/20 group-hover:border-purple-500/50 relative overflow-hidden">
                
                <!-- Image -->
                <div class="w-full aspect-square rounded-xl overflow-hidden mb-2 relative bg-slate-900">
                    <img src="<?php echo $g['image']; ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    
                    <!-- Shine Effect on Hover -->
                    <div class="absolute inset-0 bg-white/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>

                <!-- Text Info -->
                <div class="text-center relative z-10">
                    <h3 class="font-bold text-xs md:text-sm text-white truncate w-full tracking-wide"><?php echo $g['name']; ?></h3>
                    <p class="text-[10px] text-green-400 font-medium mt-0.5">Top Up</p>
                </div>

                <!-- Background Glow -->
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent opacity-60"></div>
            </div>
        </a>
        <?php endwhile; else: ?>
            <div class="col-span-3 text-center py-10 text-gray-500">
                <i class="fa-solid fa-ghost text-4xl mb-2 opacity-50"></i>
                <p>No games available yet.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'common/footer.php'; ?>
<?php include 'common/bottom.php'; ?>