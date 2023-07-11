<?php include('templates/header.php') ?>

<style>
    main#evento>.contenido>p {
        margin: 20px 0 !important;
    }

    main#evento>.contenido>h2 {
        margin: 40px 0 !important;
    }

    .img {
        height: 300px;
        width: 100%;
    }

    .img img {
        height: 100px;
        filter: brightness(.2) !important;
        object-fit: cover;

    }
</style>

<?php
?>

<main class="max-width" id="evento">
    <section class="img">
        <img src="https://www.norteenlinea.com/media/k2/items/cache/a212b4dea29bcdd29dfe614eb7947b75_XL.jpg" alt="" srcset="">
        <div class="max-width">
            <h1>Lorem Ipsum</h1>
        </div>
    </section>
    <style>
        header.headerTransparente #cuenta svg {
            filter: invert(1);
        }

        #evento {
            margin-top: 0 !important;
        }

        #evento .img img {
            max-width: 100% !important;
            width: 100vw !important;
            height: 100%;
            border-radius: 0 !important;
            height: 100% !important;
            object-fit: cover !important;
            filter: brightness(.4);
        }

        .img {
            height: 300px !important;
            width: 100vw !important;
            max-width: 100%;
            border-radius: 0 !important;
            /* filter: brightness(.8) !important; */
            position: absolute !important;
            left: 0 !important;
            right: 0 !important;
            padding: 0 !important;
        }

        .img>div {
            position: absolute;
            bottom: 0;
            right: 0;
            left: 0;
            /* width: 100%; */
            margin-bottom: 20px;

        }

        .img>div h1 {
            margin: 0 20px;
            font-size: 50px !important;
            color: white;
        }


        @media (max-width: 1024px) {
            .img h1 {
                font-size: 40px !important;
                margin: 0 20px
            }
        }

        @media (max-width: 768px) {
            .img h1 {
                font-size: 30px !important;
            }
        }

        .contenido p {
            margin: 20px 0 50px 0 !important;
        }
    </style>
    <section class="contenido" style="margin-top: 300px;">

        <h2 style="margin: 20px 0">El verdadero lorem ipsum</h2>

        <p>
            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Nisl purus in mollis nunc sed id semper. Nullam eget felis eget nunc lobortis mattis aliquam. Commodo elit at imperdiet dui accumsan sit amet nulla. Id diam vel quam elementum pulvinar etiam. Faucibus vitae aliquet nec ullamcorper sit amet risus nullam. Faucibus a pellentesque sit amet porttitor. Sed ullamcorper morbi tincidunt ornare. Non quam lacus suspendisse faucibus interdum posuere lorem ipsum. Aliquam malesuada bibendum arcu vitae elementum curabitur vitae nunc sed. Est sit amet facilisis magna etiam tempor orci eu lobortis.</p>

        <h2 style="margin: 20px 0">¡Sapeeee!</h2>

        <p>Blandit aliquam etiam erat velit scelerisque. Lacus suspendisse faucibus interdum posuere. Accumsan lacus vel facilisis volutpat. Sit amet justo donec enim diam vulputate ut. Nisi vitae suscipit tellus mauris a diam maecenas sed. At tellus at urna condimentum mattis pellentesque id nibh tortor. At urna condimentum mattis pellentesque id. Sit amet commodo nulla facilisi nullam vehicula ipsum a arcu. Pharetra pharetra massa massa ultricies mi quis. Tempor nec feugiat nisl pretium fusce id velit ut. Diam sollicitudin tempor id eu nisl. Purus non enim praesent elementum facilisis leo vel fringilla. Gravida dictum fusce ut placerat orci. Tellus molestie nunc non blandit massa enim nec dui. Odio morbi quis commodo odio aenean. Scelerisque eu ultrices vitae auctor eu. Hendrerit gravida rutrum quisque non tellus. Elit scelerisque mauris pellentesque pulvinar pellentesque habitant morbi tristique senectus. At erat pellentesque adipiscing commodo. Senectus et netus et malesuada fames ac turpis egestas.</p>

        <h2 style="margin: 20px 0">Este sería un subtítulo ge-nial</h2>

        <p>Egestas fringilla phasellus faucibus scelerisque eleifend. A lacus vestibulum sed arcu non odio euismod lacinia at. Felis bibendum ut tristique et. Mattis enim ut tellus elementum sagittis vitae. Volutpat ac tincidunt vitae semper quis lectus nulla at volutpat. Augue eget arcu dictum varius duis at consectetur lorem donec. Feugiat nibh sed pulvinar proin gravida. Nibh sed pulvinar proin gravida hendrerit lectus a. Diam maecenas sed enim ut sem. Varius vel pharetra vel turpis. Ac turpis egestas integer eget. Elementum pulvinar etiam non quam. Venenatis urna cursus eget nunc scelerisque viverra mauris in aliquam. Cras semper auctor neque vitae tempus quam pellentesque nec nam. Massa sapien faucibus et molestie ac. Etiam non quam lacus suspendisse faucibus. Nec ullamcorper sit amet risus nullam eget felis eget nunc.</p>

        <h2 style="margin: 20px 0">Yo soy un loco que se dio cuenta</h2>

        <p>Nulla facilisi cras fermentum odio eu feugiat pretium. Vulputate eu scelerisque felis imperdiet proin. Ultricies integer quis auctor elit sed vulputate mi. Imperdiet proin fermentum leo vel. Tempor orci dapibus ultrices in iaculis nunc sed. Nisi scelerisque eu ultrices vitae auctor eu augue. Ac odio tempor orci dapibus ultrices in iaculis nunc. Ac felis donec et odio pellentesque. Praesent tristique magna sit amet. At erat pellentesque adipiscing commodo elit at. Sed ullamcorper morbi tincidunt ornare massa eget egestas. Eget lorem dolor sed viverra ipsum nunc aliquet bibendum. Ultrices in iaculis nunc sed augue lacus viverra. Consectetur a erat nam at lectus urna duis convallis convallis. Neque viverra justo nec ultrices dui sapien. Bibendum neque egestas congue quisque egestas.</p>

    </section>
</main>

<!-- <script>
    document.addEventListener('DOMContentLoaded', () => removerAnimacion());
</script> -->
<?php include("{$root}/public/templates/footer.php"); ?>