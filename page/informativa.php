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

    .img {
        height: 300px;
        width: 100%;
        filter: brightness(.8);
    }

    .img img {
        height: 100px;
        object-fit: cover;

    }
</style>

<?php
?>

<main class="max-width" id="evento">
    <section class="top">
        <div>
            <h1>Lorem Ipsum</h1>
        </div>
    </section>
    <section class="img">
        <img src="https://www.norteenlinea.com/media/k2/items/cache/a212b4dea29bcdd29dfe614eb7947b75_XL.jpg" alt="" srcset="">
    </section>
    <section class="contenido">
        <p>
            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Nisl purus in mollis nunc sed id semper. Nullam eget felis eget nunc lobortis mattis aliquam. Commodo elit at imperdiet dui accumsan sit amet nulla. Id diam vel quam elementum pulvinar etiam. Faucibus vitae aliquet nec ullamcorper sit amet risus nullam. Faucibus a pellentesque sit amet porttitor. Sed ullamcorper morbi tincidunt ornare. Non quam lacus suspendisse faucibus interdum posuere lorem ipsum. Aliquam malesuada bibendum arcu vitae elementum curabitur vitae nunc sed. Est sit amet facilisis magna etiam tempor orci eu lobortis.</p>

        <p>Blandit aliquam etiam erat velit scelerisque. Lacus suspendisse faucibus interdum posuere. Accumsan lacus vel facilisis volutpat. Sit amet justo donec enim diam vulputate ut. Nisi vitae suscipit tellus mauris a diam maecenas sed. At tellus at urna condimentum mattis pellentesque id nibh tortor. At urna condimentum mattis pellentesque id. Sit amet commodo nulla facilisi nullam vehicula ipsum a arcu. Pharetra pharetra massa massa ultricies mi quis. Tempor nec feugiat nisl pretium fusce id velit ut. Diam sollicitudin tempor id eu nisl. Purus non enim praesent elementum facilisis leo vel fringilla. Gravida dictum fusce ut placerat orci. Tellus molestie nunc non blandit massa enim nec dui. Odio morbi quis commodo odio aenean. Scelerisque eu ultrices vitae auctor eu. Hendrerit gravida rutrum quisque non tellus. Elit scelerisque mauris pellentesque pulvinar pellentesque habitant morbi tristique senectus. At erat pellentesque adipiscing commodo. Senectus et netus et malesuada fames ac turpis egestas.</p>

        <p>Egestas fringilla phasellus faucibus scelerisque eleifend. A lacus vestibulum sed arcu non odio euismod lacinia at. Felis bibendum ut tristique et. Mattis enim ut tellus elementum sagittis vitae. Volutpat ac tincidunt vitae semper quis lectus nulla at volutpat. Augue eget arcu dictum varius duis at consectetur lorem donec. Feugiat nibh sed pulvinar proin gravida. Nibh sed pulvinar proin gravida hendrerit lectus a. Diam maecenas sed enim ut sem. Varius vel pharetra vel turpis. Ac turpis egestas integer eget. Elementum pulvinar etiam non quam. Venenatis urna cursus eget nunc scelerisque viverra mauris in aliquam. Cras semper auctor neque vitae tempus quam pellentesque nec nam. Massa sapien faucibus et molestie ac. Etiam non quam lacus suspendisse faucibus. Nec ullamcorper sit amet risus nullam eget felis eget nunc.</p>

        <p>Nulla facilisi cras fermentum odio eu feugiat pretium. Vulputate eu scelerisque felis imperdiet proin. Ultricies integer quis auctor elit sed vulputate mi. Imperdiet proin fermentum leo vel. Tempor orci dapibus ultrices in iaculis nunc sed. Nisi scelerisque eu ultrices vitae auctor eu augue. Ac odio tempor orci dapibus ultrices in iaculis nunc. Ac felis donec et odio pellentesque. Praesent tristique magna sit amet. At erat pellentesque adipiscing commodo elit at. Sed ullamcorper morbi tincidunt ornare massa eget egestas. Eget lorem dolor sed viverra ipsum nunc aliquet bibendum. Ultrices in iaculis nunc sed augue lacus viverra. Consectetur a erat nam at lectus urna duis convallis convallis. Neque viverra justo nec ultrices dui sapien. Bibendum neque egestas congue quisque egestas.</p>

        <p>Maecenas accumsan lacus vel facilisis volutpat est velit egestas. Facilisis volutpat est velit egestas dui id ornare. In pellentesque massa placerat duis ultricies lacus sed turpis tincidunt. Amet aliquam id diam maecenas ultricies mi eget. Egestas sed tempus urna et pharetra pharetra massa. Eget felis eget nunc lobortis mattis aliquam faucibus. Aliquet eget sit amet tellus cras adipiscing enim eu turpis. Varius morbi enim nunc faucibus a pellentesque sit amet porttitor. Non pulvinar neque laoreet suspendisse interdum consectetur libero id faucibus. Nunc aliquet bibendum enim facilisis gravida. Eget dolor morbi non arcu. Aliquam ultrices sagittis orci a scelerisque purus semper eget. Sociis natoque penatibus et magnis dis parturient montes.</p>
    </section>
</main>

<?php
include('./template/footer.php');
?>