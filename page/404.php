<?php

include("./admin/config/db.php");
include('./template/header.php');
include("./admin/config/fechaEspanol.php");

?>

<script>
    document.removeEventListener("scroll", animacionHeader);

    document.addEventListener("DOMContentLoaded", () => {
        header.classList.remove("headerTransparente");
        header.classList.add("headerClaro");
        logo.src = "img/dibujo2Negro.png"

    });
</script>

<style>
    p {
        margin: 20px 0;
    }
</style>

<?php
?>

<section class="miguel" style="margin-top: 140px; text-align: center; font-size: 25px;">
    <div>
        <h1>No amigo no funciona</h1>
    </div>
</section>


<?php
include('./template/footer.php');
?>