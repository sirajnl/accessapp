<?php if (isset($_SESSION['user_id'])): ?>
    </div> <!-- End Main Content -->
    </div> <!-- End App Container -->
<?php endif; ?>

<script>
    // Simple JS for interactivity
    document.addEventListener('DOMContentLoaded', function () {
        // Confirm delete
        const deleteLinks = document.querySelectorAll('.delete-confirm');
        deleteLinks.forEach(link => {
            link.addEventListener('click', function (e) {
                if (!confirm('Are you sure you want to delete this item?')) {
                    e.preventDefault();
                }
            });
        });
    });
</script>
</body>

</html>