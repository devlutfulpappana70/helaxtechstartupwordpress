<?php
$footer_copyright = helax_option('footer_copyright');
?>

<footer class="site-footer default-footer">
    <div class="footer__copyright gradient-bg">
        <div class="container">
            <div class="footer__copyright-text text-center">
                <?php if(!empty($footer_copyright)){echo esc_html($footer_copyright);}else{ esc_html_e( '© Helax 2023 | All Right Reserved', 'helax' );}?>
            </div>
        </div>
    </div>
</footer>