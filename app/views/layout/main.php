<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title><?= $title ?? "ScoutTrack" ?></title>
        <link rel="stylesheet" href="../public/assets/style.css">
    </head>
    <body>
        <?php require "header.php"; ?>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <?php if (isset($_SESSION['success'])): ?>
        
        <script>
        Swal.fire({
        toast: true,
        position: 'bottom',
        icon: 'success',
        title: '<?= $_SESSION['success']; ?>',
        showConfirmButton: false,
        timer: 2000,
        timerProgressBar: false,
        background: '#f0fff448', 
        color: '#0b1057ff',      
        width: '260px',
        padding: '8px',
        iconColor: '#180a53e1', 
        });
        </script>
        
        <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        
        <div class="container">
            <?php require $viewFile; ?>
        </div>
        
        <?php require "footer.php"; ?>
        
        <!-- JQUERY -->
         <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
         
         <script>
         $(document).on('click', '.btn-delete', function(e){
            e.preventDefault();
            let url = $(this).attr('href');
            Swal.fire({
            title: "Yakin ingin menghapus?",
            text: "Data yang dihapus tidak bisa dikembalikan!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Ya, hapus!",
            cancelButtonText: "Batal"
        })
        .then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
        });
        </script>
        
        <script>
        const burger = document.getElementById("burger");
        const dropdown = document.getElementById("burgerDropdown");
        const desktopMenu = document.getElementById("desktopMenu");
        
        // CLONE MENU DESKTOP KE DROPDOWN (sekali saja)
            if (desktopMenu && dropdown && dropdown.innerHTML.trim() === "") {
                const links = desktopMenu.querySelectorAll("a");
                links.forEach(link => {
                const clone = link.cloneNode(true);
                dropdown.appendChild(clone);
            });
        }
        
        // toggle dropdown
            burger?.addEventListener("click", (e) => {
            e.stopPropagation();
            dropdown.style.display =
            dropdown.style.display === "block" ? "none" : "block";
        });
        
        // klik luar nutup
            document.addEventListener("click", () => {
            dropdown.style.display = "none";
        });

        // profile dropdown desktop
            function toggleProfile() {
            const box = document.getElementById("profileBox");
            if (box) {
                box.style.display = box.style.display === "block" ? "none" : "block";
            }
        }
</script>
</body>
</html>
