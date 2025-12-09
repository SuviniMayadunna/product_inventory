        </div>
    </div>
    
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Main JS -->
    <script src="assets/js/main.js"></script>
    
    <script>
        // Logout functionality
        document.getElementById('logoutBtn')?.addEventListener('click', async function(e) {
            e.preventDefault();
            
            if (confirm('Are you sure you want to logout?')) {
                Utils.showLoader();
                const result = await API.users.logout();
                
                if (result.success) {
                    window.location.href = 'login.php';
                } else {
                    Utils.hideLoader();
                    Utils.showToast('Logout failed', 'danger');
                }
            }
        });
    </script>
    
    <?php if (isset($extraJS)) echo $extraJS; ?>
</body>
</html>
