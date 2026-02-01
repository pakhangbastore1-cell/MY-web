<?php
$site_name = getSetting($conn, 'site_name');
$support = getSetting($conn, 'support_link');
?>

<style>
    /* Smooth Footer Entry Animations */
    @keyframes footerSlideUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .footer-anim {
        opacity: 0;
        animation: footerSlideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
</style>

<!-- Footer Container -->
<div class="bg-black text-white pt-12 pb-28 px-6 mt-10 border-t border-gray-900 relative z-10">
    
    <!-- 1. Logo & Description -->
    <div class="text-center mb-10 footer-anim" style="animation-delay: 0ms;">
        <div class="flex items-center justify-center gap-3 mb-4">
            <div class="relative">
                <i class="fa-solid fa-bag-shopping text-3xl text-white"></i>
                <i class="fa-solid fa-gamepad absolute -bottom-1 -right-1 text-xs text-black bg-white rounded-full p-0.5"></i>
            </div>
            <h2 class="text-3xl font-bold tracking-tight"><?php echo $site_name; ?></h2>
        </div>
        <p class="text-gray-400 text-sm leading-relaxed max-w-lg mx-auto">
            Enjoy the experience of purchasing automatic game Top Up whenever and wherever you want. One of the most cheapest and fastest service.
        </p>
    </div>

    <!-- 2. Links Grid -->
    <div class="grid grid-cols-2 gap-8 max-w-4xl mx-auto mb-10">
        
        <!-- Quick Links -->
        <div class="footer-anim" style="animation-delay: 100ms;">
            <h3 class="font-bold text-lg mb-4 text-white">Quick Links</h3>
            <ul class="space-y-3 text-sm text-gray-400 font-medium">
                <li><a href="login.php" class="hover:text-white transition duration-300">Login</a></li>
                <li><a href="login.php" class="hover:text-white transition duration-300">Register</a></li>
                <li><a href="<?php echo $support; ?>" class="hover:text-white transition duration-300">Contact</a></li>
            </ul>
        </div>

        <!-- Important Links -->
        <div class="footer-anim" style="animation-delay: 200ms;">
            <h3 class="font-bold text-lg mb-4 text-white">Important Links</h3>
            <ul class="space-y-3 text-sm text-gray-400 font-medium">
                <li><a href="#" class="hover:text-white transition duration-300">Terms and conditions</a></li>
                <li><a href="#" class="hover:text-white transition duration-300">Privacy Policy</a></li>
                <li><a href="#" class="hover:text-white transition duration-300">Refund Policy</a></li>
            </ul>
        </div>
    </div>

    <!-- 4. Copyright -->
    <div class="border-t border-gray-900 pt-8 text-center footer-anim" style="animation-delay: 400ms;">
        <p class="text-xs text-gray-500">
            Copyright © <?php echo date('Y'); ?> <?php echo $site_name; ?>. All Rights Reserved.
        </p>
    </div>
</div>