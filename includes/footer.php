</div> <!-- End of .container -->

    <footer style="margin-top: 50px; padding: 30px 0; border-top: 1px solid #ddd; text-align: center; color: #7f8c8d;">
        <p>&copy; <?php echo date('Y'); ?> <strong>UniRide Transit Systems</strong></p>
        <p style="font-size: 0.8rem;">University Bus Management Solution | Supertype/Subtype Subsystem</p>
    </footer>

    <!-- Load custom JS -->
    <script src="../assets/js/script.js"></script>
    
    <script>
        // Inline helper to highlight active nav link
        document.querySelectorAll('nav a').forEach(link => {
            if (link.href === window.location.href) {
                link.style.color = '#ff5722';
            }
        });
    </script>
</body>
</html>